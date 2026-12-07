<?php
require_once __DIR__ . '/../includes/outils.php';

/*
 * Vérification du pseudo et du mot de passe, puis ouverture de la session.
 * Codes d'erreur renvoyés à session.php :
 *   3  : pseudo ou mot de passe vide
 *   4  : compte inexistant, mauvais mot de passe ou profil non validé
 *   99 : erreur de connexion à la base ou erreur SQL
 */

if (empty($_POST['pseudo']) || empty($_POST['mdp'])) {
    header("Location: session.php?erreur=3");
    exit();
}
$id = $_POST['pseudo'];
$mdp = $_POST['mdp'];

$mysqli = connexion();
if ($mysqli->connect_errno) {
    header("Location: session.php?erreur=99");
    exit();
}

// Requête préparée : le pseudo n'est jamais collé dans le SQL
$stmt = $mysqli->prepare(
    "SELECT c.cpt_pseudo, c.cpt_mot_de_passe, p.pfl_valide, p.pfl_statut
     FROM t_compte_cpt c LEFT JOIN t_profil_pfl p ON p.cpt_pseudo = c.cpt_pseudo
     WHERE c.cpt_pseudo = ?"
);
if (!$stmt) {
    header("Location: session.php?erreur=99");
    exit();
}
$stmt->bind_param('s', $id);
$stmt->execute();
$compte = $stmt->get_result()->fetch_assoc();

// Mot de passe : password_verify() pour les comptes récents.
// Les anciens comptes encore en MD5 sont acceptés une dernière fois puis convertis automatiquement.
$motDePasseOk = false;
if ($compte) {
    $empreinte = $compte['cpt_mot_de_passe'];
    if (password_verify($mdp, $empreinte)) {
        $motDePasseOk = true;
    } elseif (strlen($empreinte) === 32 && hash_equals($empreinte, md5($mdp))) {
        $motDePasseOk = true;
        $nouvelle = password_hash($mdp, PASSWORD_DEFAULT);
        $maj = $mysqli->prepare('UPDATE t_compte_cpt SET cpt_mot_de_passe = ? WHERE cpt_pseudo = ?');
        $maj->bind_param('ss', $nouvelle, $id);
        $maj->execute();
    }
}

if (!$motDePasseOk) {
    header("Location: session.php?erreur=4");
    exit();
}

$gestionnaire = est_gestionnaire($mysqli, $compte['cpt_pseudo']);

// Le gestionnaire (compte de t_presentation_pre) entre toujours avec le rôle administrateur.
// Les autres comptes doivent avoir un profil validé (V).
if (!$gestionnaire && $compte['pfl_valide'] !== 'V') {
    header("Location: session.php?erreur=4");
    exit();
}

session_regenerate_id(true);
$_SESSION['pseudo'] = $compte['cpt_pseudo'];
$_SESSION['role'] = $gestionnaire ? 'A' : $compte['pfl_statut'];   // 'A' administrateur ou 'R' responsable

$mysqli->close();
header("Location: admin_accueil.php");
exit();
