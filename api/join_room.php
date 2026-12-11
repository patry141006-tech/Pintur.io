<?php
require_once '../config/session.php';
require_once '../config/store.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

const AVATARS = ['🎨', '🖌️', '🎅', '⛄', '🦌', '🧝', '🦊', '🤖'];

function fail(string $msg) {
    header('Location: ../index.php?error=' . urlencode($msg));
    exit;
}

$nick   = trim($_POST['nick'] ?? '');
$avatar = in_array($_POST['avatar'] ?? '', AVATARS, true) ? $_POST['avatar'] : '🎨';
$code   = strtoupper(trim($_POST['room'] ?? ''));

if (mb_strlen($nick) < 2 || mb_strlen($nick) > 15) {
    fail('El nick debe tener entre 2 y 15 caracteres');
}
if (!preg_match('/^[A-Z0-9]{4}$/', $code)) {
    fail('Código de sala no válido');
}

$playerId = 'player_' . bin2hex(random_bytes(8));

$isHost = false;
$ok = updateRoom($code, function (&$state) use ($playerId, $nick, $avatar, &$isHost) {
    if ($state['status'] !== 'lobby') return 'La partida ya ha empezado';
    if (count($state['players']) >= 8) return 'Sala llena';

    foreach ($state['players'] as $p) {
        if (mb_strtolower($p['nick']) === mb_strtolower($nick)) return 'Ese nick ya está en uso';
    }

    $isHost = count($state['players']) === 0;
    $state['players'][$playerId] = [
        'id' => $playerId,
        'nick' => $nick,
        'avatar' => $avatar,
        'is_host' => $isHost,
        'score' => 0,
        'last_seen' => time(),
    ];

    
    return true;
});

if ($ok !== true) fail(is_string($ok) ? $ok : 'No se pudo entrar a la sala');

session_regenerate_id(true);
$_SESSION['player_id'] = $playerId;
$_SESSION['room'] = $code;
$_SESSION['nick'] = $nick;
$_SESSION['is_host'] = $isHost;

header('Location: ../lobby.php');