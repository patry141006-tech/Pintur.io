<?php
require_once __DIR__ . '/../config/api.php';

apiRequireMethod('POST');
$current = apiCurrentPlayer();
$input = apiInput();
$word = $input['word'] ?? null;
if (!is_string($word) || trim($word) === '') {
    apiFail('Selecciona una palabra');
}
$word = trim($word);


$result = updateRoom($current['code'], function (&$state) use ($current, $word) {
    if (($state['status'] ?? '') !== 'choosing_word' || ($state['drawer_id'] ?? null) !== $current['player_id']) {
        return 'No puedes elegir una palabra ahora';
    }
    if (!in_array($word, $state['word_options'] ?? [], true)) {
        return 'La palabra no está entre las opciones';
    }

    $state['word'] = $word;
    $state['word_options'] = [];
    $state['status'] = 'playing';
    $state['round_started_at'] = time();
    $state['round_ends_at'] = $state['round_started_at'] + 90;
    $state['round_complete_at'] = null;
    return true;
});

if ($result !== true) {
    apiFail(is_string($result) ? $result : 'No se pudo iniciar la ronda', 409);
}

apiJson(['ok' => true, 'status' => 'playing']);