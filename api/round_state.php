<?php
require_once __DIR__ . '/../config/api.php';

apiRequireMethod('GET');
$current = apiCurrentPlayer();
$words = apiLoadWords();
if ($words === false) {
    apiFail('No se pudieron cargar las palabras del juego', 500);
}


$result = updateRoom($current['code'], function (&$state) use ($words) {
    if (($state['status'] ?? '') === 'playing' &&
        !empty($state['round_ends_at']) && time() > (int) $state['round_ends_at']) {
        apiFinishRound($state);
    }

    if (($state['status'] ?? '') === 'round_complete' &&
        !empty($state['round_complete_at']) && time() >= (int) $state['round_complete_at'] + 5) {
        if (!apiPrepareRound($state, (int) $state['round'] + 1, $words)) {
            return false;
        }
    }

    return $state;
});

if (!is_array($result)) {
    apiFail('No se pudo obtener el estado de la ronda', 500);
}

$isDrawer = ($result['drawer_id'] ?? null) === $current['player_id'];
$chatMessages = $result['chat_messages'] ?? [];
if (!is_array($chatMessages)) {
    $chatMessages = [];
}
$chatMessages = array_values(array_map(function (array $message): array {
    return [
        'nick' => (string) ($message['nick'] ?? ''),
        'text' => (string) ($message['text'] ?? ''),
        'created_at' => (int) ($message['created_at'] ?? 0),
    ];
}, array_filter($chatMessages, 'is_array')));
$payload = [
    'status' => $result['status'],
    'round' => (int) ($result['round'] ?? 0),
    'total_rounds' => (int) ($result['total_rounds'] ?? count($result['players'])),
    'round_ends_at' => $result['round_ends_at'] ?? null,
    'drawer_id' => $result['drawer_id'] ?? null,
    'players' => apiPlayerList($result['players']),
    'guessed' => array_keys($result['guessed'] ?? []),
    'canvas' => $result['canvas'] ?? [],
    'chat_messages' => $chatMessages,
];

if ($isDrawer) {
    if (($result['status'] ?? '') === 'choosing_word') {
        $payload['word_options'] = $result['word_options'] ?? [];
    } else {
        $payload['word'] = $result['word'] ?? null;
    }
}

apiJson($payload);