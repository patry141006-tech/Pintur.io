<?php

require_once '../config/session.php';
require_once '../config/store.php';
requireLogin();

$estado = readRoomState();
$id = $_SESSION['player_id'];

if (isset($estado['players'][$id])) {
    // Si estaba listo pasa a no listo, y al revés
    $actual = $estado['players'][$id]['ready'] ?? false;
    $estado['players'][$id]['ready'] = !$actual;

    // ¿Están todos listos? (mínimo 2 jugadores)
    $todos = count($estado['players']) >= 2;
    foreach ($estado['players'] as $p) {
        if (empty($p['ready'])) {
            $todos = false;
        }
    }
    if ($todos) {
        $estado['started'] = true;
    }
    writeRoomState($estado);
}

header('Location: ../lobby.php');
exit;
