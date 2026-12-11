<?php
function roomPath(string $code): ?string {
    if (!preg_match('/^[A-Z0-9]{4}$/', $code)) {
        return null;
    }

    return __DIR__ . '/../data/rooms/' . $code . '.json';
}

function defaultRoomState(): array {
    return [
        'players' => [],
        'status' => 'lobby',
        'round' => 0,
        'drawer_id' => null,
        'word' => null,
        'word_options' => [],
        'canvas' => [],
        'guessed' => [],
    ];
}

function decodeRoomState(string $raw) {
    if ($raw === '') {
        return defaultRoomState();
    }

    $state = json_decode($raw, true);
    if (!is_array($state) || !isset($state['players']) || !is_array($state['players'])) {
        return false;
    }

    return $state;
}

function readRoomState(string $code) {
    $path = roomPath($code);
    if ($path === null || !is_file($path)) {
        return false;
    }

    $fp = fopen($path, 'rb');
    if (!$fp) {
        return false;
    }
    if (!flock($fp, LOCK_SH)) {
        fclose($fp);
        return false;
    }

    $raw = stream_get_contents($fp);
    if ($raw === false) {
        flock($fp, LOCK_UN);
        fclose($fp);
        return false;
    }

    $state = decodeRoomState($raw);
    flock($fp, LOCK_UN);
    fclose($fp);

    return $state;
}

function updateRoom(string $code, callable $fn) {
    $path = roomPath($code);
    if ($path === null) {
        return false;
    }

    $directory = dirname($path);
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        return false;
    }

    $fp = fopen($path, 'c+');
    if (!$fp) {
        return false;
    }
    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }

    $raw = stream_get_contents($fp);
    if ($raw === false) {
        flock($fp, LOCK_UN);
        fclose($fp);
        return false;
    }
    $state = decodeRoomState($raw);
    if ($state === false) {
        flock($fp, LOCK_UN);
        fclose($fp);
        return false;
    }

    $result = $fn($state);
    $json = json_encode($state, JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        flock($fp, LOCK_UN);
        fclose($fp);
        return false;
    }

    ftruncate($fp, 0);
    rewind($fp);
    $written = fwrite($fp, $json);
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    return $written === strlen($json) ? $result : false;
}