<?php
require_once '../config/session.php';
require_once '../config/store.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nick = trim($_POST['nick'] ?? '');
    $avatar = $_POST['avatar'] ?? '🎨';
    $isHost = isset($_POST['is_host']) && $_POST['is_host'] === '1';

    if (strlen($nick) < 2 || strlen($nick) > 15) {
        header('Location: ../index.php?error=El nick debe tener entre 2 y 15 caracteres');
        exit;
    }

    $state = readRoomState();
    $playerId = uniqid('player_');

    $state['players'][$playerId] = [
        'id' => $playerId,
        'nick' => $nick,
        'avatar' => $avatar,
        'is_host' => $isHost,
        'score' => 0,
        'last_seen' => time()
    ];

    writeRoomState($state);

    $_SESSION['player_id'] = $playerId;
    $_SESSION['nick'] = $nick;
    $_SESSION['is_host'] = $isHost;

    header('Location: ../lobby.php');
    exit;
}