<?php
require_once __DIR__ . '/../app/helpers.php';
start_session();

// Réinitialiser le tableau de session
$_SESSION = [];

// Détruire le cookie de session sur le navigateur s'il existe
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Détruire la session
session_destroy();

// Démarrer une nouvelle session temporaire pour le message flash
start_session();
set_flash('ok', 'Vous avez été déconnecté avec succès.');
header('Location: login.php');
exit;