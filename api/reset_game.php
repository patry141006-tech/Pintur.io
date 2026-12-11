<?php
require_once __DIR__ . '/../config/api.php';

apiRequireMethod('POST');
$current = apiCurrentPlayer();
apiRequireHost($current['player']);


$result = updateRoom($current['code'], function (&$state) {
    foreach ($state['players'] as &$player) {
        $player['score'] = 0;
    }
    unset($player);

    $state = array_merge(defaultRoomState(), [
        'players' => $state['players'],
        'status' => 'lobby',
    ]);
    return true;
});

if ($result !== true) {
    apiFail('No se pudo reiniciar la partida', 500);
}

apiJson(['ok' => true, 'status' => 'lobby']);