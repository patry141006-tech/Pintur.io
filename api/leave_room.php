<?php

require_once '../config/session.php';
require_once '../config/store.php';

$id = $_SESSION['player_id'] ?? '';
$code = $_SESSION['room'] ?? '';

if ($id !== '' && $code !== '') {
    updateRoom($code, function (&$state) use ($id) {
        $eraHost = !empty($state['players'][$id]['is_host']);
        unset($state['players'][$id]);

        // Si no queda nadie, la sala vuelve a empezar de cero
        if (count($state['players']) === 0) {
            $state = defaultRoomState();

            return true;
        }
        // Si se va el anfitrión, el siguiente pasa a serlo
        if ($eraHost) {
            $primero = array_key_first($state['players']);
            $state['players'][$primero]['is_host'] = true;
        }

        return true;
    });
}

session_destroy();
header('Location: ../index.php');
exit;
