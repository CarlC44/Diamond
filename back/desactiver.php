<?php
require_once __DIR__ . '/../includes/outils.php';

/* Activation / désactivation d'un profil (réservé à l'administrateur) */
exiger_connexion(['A'], '../connexion/session.php');
csrf_verifier();

if (!isset($_POST['pseudo']) || empty($_POST['pseudo'])) {
    echo "Erreur : aucun pseudo sélectionné.";
    exit();
}
$pseudo_choisi = $_POST['pseudo'];

$mysqli = connexion();
if ($mysqli->connect_errno) {
    echo "Erreur : problème de connexion à la base.";
    exit();
}

// On ne peut pas désactiver son propre compte
if ($pseudo_choisi === $_SESSION['pseudo']) {
    header("Location: administrateur.php");
    exit();
}

$stmt = $mysqli->prepare("SELECT pfl_valide FROM t_profil_pfl WHERE cpt_pseudo = ?");
$stmt->bind_param('s', $pseudo_choisi);
$stmt->execute();
$ligne = $stmt->get_result()->fetch_assoc();

if ($ligne) {
    // V -> D ou D -> V
    $nouvelEtat = ($ligne['pfl_valide'] == 'V') ? 'D' : 'V';
    $maj = $mysqli->prepare("UPDATE t_profil_pfl SET pfl_valide = ? WHERE cpt_pseudo = ?");
    $maj->bind_param('ss', $nouvelEtat, $pseudo_choisi);
    if (!$maj->execute()) {
        echo "Erreur : la mise à jour a échoué.";
        exit();
    }
}

$mysqli->close();
header("Location: administrateur.php");
exit();
