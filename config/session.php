<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/store.php';

function isLoggedIn(): bool {
    return isset($_SESSION['player_id']) && !empty($_SESSION['nick']);
}

function isHost(): bool {
    $playerId = $_SESSION['player_id'] ?? '';
    $code = $_SESSION['room'] ?? '';
    if (!is_string($playerId) || !is_string($code) || $playerId === '' || $code === '') {
        return false;
    }

    $state = readRoomState($code);
    return is_array($state) && ($state['players'][$playerId]['is_host'] ?? false) === true;
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}