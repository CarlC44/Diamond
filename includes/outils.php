<?php
/*
 * Fichier inclus en tout premier par chaque page.
 * - lit les identifiants de la base dans config.php (fichier non publié sur GitHub)
 * - démarre la session et la mise en tampon (les redirections header() marchent partout)
 * - fournit quelques fonctions de sécurité
 */

ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$fichierConfig = __DIR__ . '/../config.php';
if (!file_exists($fichierConfig)) {
    http_response_code(500);
    exit('Configuration manquante : copiez config.example.php en config.php.');
}
require_once $fichierConfig;

// Le code du projet teste lui-même le résultat des requêtes (== false) : on garde ce fonctionnement.
mysqli_report(MYSQLI_REPORT_OFF);

/** Ouvre une connexion à la base avec les identifiants de config.php. */
function connexion(): mysqli
{
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$mysqli->connect_errno) {
        $mysqli->set_charset('utf8mb4');
    }
    return $mysqli;
}

/** Échappe un texte avant de l'afficher dans la page (protection XSS). */
function e($texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

/** Le gestionnaire du site est le compte enregistré dans t_presentation_pre. */
function est_gestionnaire(mysqli $mysqli, string $pseudo): bool
{
    $stmt = $mysqli->prepare('SELECT 1 FROM t_presentation_pre WHERE cpt_pseudo = ?');
    $stmt->bind_param('s', $pseudo);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

/** Jeton anti-falsification (CSRF) à mettre dans chaque formulaire qui modifie la base. */
function csrf_jeton(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_champ(): string
{
    return "<input type='hidden' name='csrf' value='" . csrf_jeton() . "'>";
}

function csrf_verifier(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(csrf_jeton(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Requête refusée.');
    }
}

/**
 * À appeler en haut de chaque page réservée : vérifie la session, le rôle,
 * et relit le profil en base (un compte désactivé perd l'accès tout de suite).
 */
function exiger_connexion(array $rolesAutorises, string $pageConnexion): void
{
    if (empty($_SESSION['pseudo']) || empty($_SESSION['role'])) {
        header('Location: ' . $pageConnexion);
        exit();
    }
    $mysqli = connexion();
    if ($mysqli->connect_errno) {
        exit('Le service est momentanément indisponible.');
    }
    $pseudo = $_SESSION['pseudo'];
    if (!est_gestionnaire($mysqli, $pseudo)) {
        $stmt = $mysqli->prepare('SELECT pfl_valide FROM t_profil_pfl WHERE cpt_pseudo = ?');
        $stmt->bind_param('s', $pseudo);
        $stmt->execute();
        $profil = $stmt->get_result()->fetch_assoc();
        if (!$profil || $profil['pfl_valide'] !== 'V') {
            $_SESSION = [];
            header('Location: ' . $pageConnexion . '?erreur=4');
            exit();
        }
    }
    $mysqli->close();
    if (!in_array($_SESSION['role'], $rolesAutorises, true)) {
        header('Location: ' . $pageConnexion);
        exit();
    }
}
