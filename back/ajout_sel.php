<?php
require_once __DIR__ . '/../includes/outils.php';

/* Ajout d'une sélection (administrateur ou responsable) */
exiger_connexion(['A', 'R'], '../connexion/session.php');
csrf_verifier();

if (!isset($_POST['sel_intitule']) || trim($_POST['sel_intitule']) === '' || !isset($_POST['sel_texte'])) {
    header("Location: responsable.php?erreur=56");
    exit();
}
$sel_intitule = trim($_POST['sel_intitule']);
$sel_texte = trim($_POST['sel_texte']);

if (mb_strlen($sel_intitule) > 150 || mb_strlen($sel_texte) > 300) {
    header("Location: responsable.php?erreur=57");
    exit();
}

$mysqli = connexion();
if ($mysqli->connect_errno) {
    echo "Erreur : problème de connexion à la base.";
    exit();
}

$stmt = $mysqli->prepare(
    "INSERT INTO t_selection_sel (sel_intitule, sel_texte, sel_statut, sel_date, cpt_pseudo)
     VALUES (?, ?, 'A', CURRENT_DATE(), ?)"
);
$stmt->bind_param('sss', $sel_intitule, $sel_texte, $_SESSION['pseudo']);
if (!$stmt->execute()) {
    echo "Erreur : l'ajout de la sélection a échoué.";
    exit();
}

$mysqli->close();
header("Location: responsable.php");
exit();
