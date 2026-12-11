<?php
require_once __DIR__ . '/../config/api.php';

apiRequireMethod('POST');
$current = apiCurrentPlayer();
apiRequireHost($current['player']);
$words = apiLoadWords();
if ($words === false) {
    apiFail('No se pudieron cargar las palabras del juego', 500);
}


$result = updateRoom($current['code'], function (&$state) use ($words) {
    if (($state['status'] ?? '') !== 'lobby') {
        return 'La partida ya ha empezado';
    }
    if (count($state['players']) < 2) {
        return 'Se necesitan al menos dos jugadores';
    }
    if (!apiPrepareRound($state, 1, $words)) {
        return 'No se pudo preparar la ronda';
    }

    return true;
});

if ($result !== true) {
    apiFail(is_string($result) ? $result : 'No se pudo iniciar la partida', 409);
}

apiJson(['ok' => true, 'status' => 'choosing_word', 'round' => 1]);