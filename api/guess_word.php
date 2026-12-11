<?php
require_once __DIR__ . '/../config/api.php';

apiRequireMethod('POST');
$current = apiCurrentPlayer();
$input = apiInput();
$guess = $input['guess'] ?? null;
if (!is_string($guess)) {
    apiFail('La palabra debe ser texto');
}
$guess = trim($guess);
if ($guess === '' || mb_strlen($guess) > 80) {
    apiFail('La palabra debe tener entre 1 y 80 caracteres');
}


$result = updateRoom($current['code'], function (&$state) use ($current, $guess) {
    if (($state['status'] ?? '') !== 'playing') {
        return 'No hay una ronda en curso';
    }
    if (($state['drawer_id'] ?? null) === $current['player_id']) {
        return 'Quien dibuja no puede adivinar';
    }
    if (isset($state['guessed'][$current['player_id']])) {
        return 'Ya has acertado esta ronda';
    }

    $normalize = function (string $word): string {
        $word = preg_replace('/\s+/u', ' ', trim($word));
        return mb_strtolower($word, 'UTF-8');
    };
    if ($normalize($guess) !== $normalize((string) ($state['word'] ?? ''))) {
        return ['correct' => false];
    }

    $state['guessed'][$current['player_id']] = true;
    $state['players'][$current['player_id']]['score'] =
        (int) ($state['players'][$current['player_id']]['score'] ?? 0) + 100;

    $eligiblePlayers = count($state['players']) - 1;
    if (count($state['guessed']) >= $eligiblePlayers) {
        $drawerId = $state['drawer_id'];
        $state['players'][$drawerId]['score'] =
            (int) ($state['players'][$drawerId]['score'] ?? 0) + 50;
        apiFinishRound($state);
    }

    return ['correct' => true, 'score_awarded' => 100];
});

if (is_string($result)) {
    apiFail($result, 409);
}
if (!is_array($result)) {
    apiFail('No se pudo registrar la respuesta', 409);
}

apiJson($result);