<?php
// app/auth.php
require_once __DIR__ . '/helpers.php';

/**
 * Vérifie si l'utilisateur est connecté, sinon le redirige vers login.php
 */
function require_auth(): void {
    start_session();
    if (!isset($_SESSION['user_id'])) {
        set_flash('error', 'Veuillez vous connecter pour accéder à cette page.');
        header('Location: login.php');
        exit;
    }
}

/**
 * Vérifie si l'utilisateur est actuellement connecté
 */
function is_logged_in(): bool {
    start_session();
    return isset($_SESSION['user_id']);
}