<?php
require_once __DIR__ . '/../config/api.php';

apiRequireMethod('GET');
$current = apiCurrentPlayer();
$state = readRoomState($current['code']);
if (!is_array($state)) {
    apiFail('No se encontró la sala', 404);
}


apiJson([
    'status' => $state['status'] ?? 'lobby',
    'round' => (int) ($state['round'] ?? 0),
    'players' => apiPlayerList($state['players']),
]);