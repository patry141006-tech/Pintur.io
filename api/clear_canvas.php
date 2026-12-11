<?php
require_once __DIR__ . '/../config/api.php';

apiRequireMethod('POST');
$current = apiCurrentPlayer();

$result = updateRoom($current['code'], function (&$state) use ($current) {
    if (($state['status'] ?? '') !== 'playing' || ($state['drawer_id'] ?? null) !== $current['player_id']) {
        return 'Solo quien dibuja puede limpiar el lienzo';
    }

    $state['canvas'] = [];
    return true;
});

if ($result !== true) {
    apiFail(is_string($result) ? $result : 'No se pudo limpiar el lienzo', 409);
}


apiJson(['ok' => true]);