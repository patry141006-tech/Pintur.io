<?php
require_once __DIR__ . '/../config/api.php';

apiRequireMethod('POST');
$current = apiCurrentPlayer();

$result = updateRoom($current['code'], function (&$state) use ($current) {
    if (($state['status'] ?? '') !== 'playing' || ($state['drawer_id'] ?? null) !== $current['player_id']) {
        return 'Solo quien dibuja puede deshacer un trazo';
    }
    if (empty($state['canvas']) || !is_array($state['canvas'])) {
        return 'No hay trazos para deshacer';
    }

    array_pop($state['canvas']);
    return $state['canvas'];
});

if (is_string($result)) {
    apiFail($result, 409);
}
if (!is_array($result)) {
    apiFail('No se pudo deshacer el trazo', 409);
}

apiJson(['ok' => true, 'canvas' => $result]);
