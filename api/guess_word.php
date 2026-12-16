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
    if (!empty($state['round_ends_at']) && time() > (int) $state['round_ends_at']) {
        apiFinishRound($state);
        return 'La ronda ha terminado';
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
        if (!isset($state['chat_messages']) || !is_array($state['chat_messages'])) {
            $state['chat_messages'] = [];
        }
        $state['chat_messages'][] = [
            'nick' => (string) ($current['player']['nick'] ?? ''),
            'text' => $guess,
            'created_at' => time(),
        ];
        if (count($state['chat_messages']) > 200) {
            $state['chat_messages'] = array_slice($state['chat_messages'], -200);
        }
        return ['correct' => false];
    }

    $elapsedSeconds = max(0, time() - (int) ($state['round_started_at'] ?? time()));
    if ($elapsedSeconds <= 15) {
        $scoreAwarded = 100;
    } elseif ($elapsedSeconds <= 30) {
        $scoreAwarded = 80;
    } elseif ($elapsedSeconds <= 45) {
        $scoreAwarded = 60;
    } elseif ($elapsedSeconds <= 60) {
        $scoreAwarded = 40;
    } elseif ($elapsedSeconds <= 75) {
        $scoreAwarded = 25;
    } elseif ($elapsedSeconds <= 90) {
        $scoreAwarded = 10;
    } else {
        $scoreAwarded = 0;
    }

    $drawerBonusAwarded = count($state['guessed']) === 0;
    $state['guessed'][$current['player_id']] = true;
    $state['players'][$current['player_id']]['score'] =
        (int) ($state['players'][$current['player_id']]['score'] ?? 0) + $scoreAwarded;

    if ($drawerBonusAwarded) {
        $drawerId = $state['drawer_id'];
        $state['players'][$drawerId]['score'] =
            (int) ($state['players'][$drawerId]['score'] ?? 0) + 50;
    }

    $eligiblePlayers = count($state['players']) - 1;
    if (count($state['guessed']) >= $eligiblePlayers) {
        apiFinishRound($state);
    }

    return [
        'correct' => true,
        'score_awarded' => $scoreAwarded,
        'drawer_bonus_awarded' => $drawerBonusAwarded,
    ];
});

if (is_string($result)) {
    apiFail($result, 409);
}
if (!is_array($result)) {
    apiFail('No se pudo registrar la respuesta', 409);
}

apiJson($result);