<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['player_id']) && !empty($_SESSION['nick']);
}

function isHost(): bool {
    return isset($_SESSION['is_host']) && $_SESSION['is_host'] === true;
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}