<?php
// app/helpers.php

/**
 * Démarrage sécurisé de la session PHP
 */
function start_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Protection contre les failles XSS (Escape output)
 */
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Enregistre un message flash temporaire en session
 */
function set_flash(string $type, string $message): void {
    start_session();
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message
    ];
}

/**
 * Récupère et supprime le message flash
 */
function get_flash(): ?array {
    start_session();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}