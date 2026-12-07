<?php
require_once __DIR__ . '/../includes/outils.php';

/* Suppression d'une sélection et de ses associations (administrateur ou responsable) */
exiger_connexion(['A', 'R'], '../connexion/session.php');
csrf_verifier();

if (!isset($_POST['catsel']) || !ctype_digit($_POST['catsel'])) {
    echo "Erreur : identifiant de sélection invalide.";
    exit();
}
$sel_id = (int) $_POST['catsel'];

$mysqli = connexion();
if ($mysqli->connect_errno) {
    echo "Erreur : problème de connexion à la base.";
    exit();
}

// Les deux suppressions réussissent ensemble ou pas du tout
$mysqli->begin_transaction();
$assoc = $mysqli->prepare("DELETE FROM t_association WHERE sel_id = ?");
$assoc->bind_param('i', $sel_id);
$sel = $mysqli->prepare("DELETE FROM t_selection_sel WHERE sel_id = ?");
$sel->bind_param('i', $sel_id);

if ($assoc->execute() && $sel->execute()) {
    $mysqli->commit();
} else {
    $mysqli->rollback();
    echo "Erreur : la suppression a échoué.";
    exit();
}

$mysqli->close();
header("Location: responsable.php");
exit();
