<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/store.php';

function apiJson($data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function apiFail(string $message, int $status = 400): void {
    apiJson(['error' => $message], $status);
}

function apiRequireMethod(string $method): void {
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: ' . $method);
        apiFail('Método no permitido', 405);
    }
}

function apiInput(): array {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') === false) {
        return $_POST;
    }

    $raw = file_get_contents('php://input');
    $input = json_decode($raw, true);
    if (!is_array($input)) {
        apiFail('El cuerpo JSON no es válido');
    }

    return $input;
}

function apiCurrentPlayer(): array {
    $playerId = $_SESSION['player_id'] ?? '';
    $code = $_SESSION['room'] ?? '';
    if (!is_string($playerId) || $playerId === '' || !is_string($code)) {
        apiFail('Inicia sesión para continuar', 401);
    }

    $state = readRoomState($code);
    if (!is_array($state) || !isset($state['players'][$playerId])) {
        apiFail('No se encontró tu jugador en la sala', 401);
    }

    return [
        'code' => $code,
        'player_id' => $playerId,
        'player' => $state['players'][$playerId],
        'state' => $state,
    ];
}

function apiRequireHost(array $player): void {
    if (($player['is_host'] ?? false) !== true) {
        apiFail('Solo el anfitrión puede realizar esta acción', 403);
    }
}

function apiLoadWords() {
    $path = __DIR__ . '/../data/words.json';
    $contents = file_get_contents($path);
    if ($contents === false) {
        return false;
    }

    $data = json_decode($contents, true);
    if (!isset($data['words']) || !is_array($data['words'])) {
        return false;
    }

    $words = array_values(array_filter($data['words'], function ($word) {
        return is_string($word) && trim($word) !== '';
    }));

    return count($words) > 0 ? $words : false;
}

function apiPrepareRound(array &$state, int $round, array $words): bool {
    $playerIds = array_keys($state['players']);
    if (count($playerIds) < 2) {
        return false;
    }
    if ($round === 1 || empty($state['total_rounds'])) {
        $state['total_rounds'] = count($playerIds);
    }
    if ($round > (int) $state['total_rounds']) {
        $state['status'] = 'finished';
        $state['drawer_id'] = null;
        $state['word'] = null;
        $state['word_options'] = [];
        return true;
    }

    $drawerIndex = ($round - 1) % count($playerIds);
    shuffle($words);
    $state['status'] = 'choosing_word';
    $state['round'] = $round;
    $state['drawer_id'] = $playerIds[$drawerIndex];
    $state['word'] = null;
    $state['word_options'] = array_slice($words, 0, min(3, count($words)));
    $state['canvas'] = [];
    $state['guessed'] = [];
    $state['round_started_at'] = null;
    $state['round_ends_at'] = null;
    $state['round_complete_at'] = null;

    return true;
}

function apiFinishRound(array &$state): void {
    $state['status'] = 'round_complete';
    $state['round_complete_at'] = time();
    $state['word_options'] = [];
}

function apiPlayerList(array $players): array {
    $result = [];
    foreach ($players as $player) {
        $result[] = [
            'id' => $player['id'],
            'nick' => $player['nick'],
            'avatar' => $player['avatar'] ?? '🎨',
            'is_host' => ($player['is_host'] ?? false) === true,
            'score' => (int) ($player['score'] ?? 0),
        ];
    }
    return $result;
}
