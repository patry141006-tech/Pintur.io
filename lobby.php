<?php
require_once 'config/session.php';
require_once 'config/store.php';
requireLogin();
$code = $_SESSION['room'] ?? '';
$estado = readRoomState($code);
if (!is_array($estado)) {
    header('Location: index.php?error='.urlencode('No se encontró la sala'));
    exit;
}
if (($estado['status'] ?? 'lobby') === 'finished') {
    header('Location: leaderboard.php');
    exit;
}
if (($estado['status'] ?? 'lobby') !== 'lobby') {
    header('Location: game.php');
    exit;
}
$jugadores = $estado['players'] ?? [];
$soyHost = !empty($jugadores[$_SESSION['player_id']]['is_host']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pintur.io - Sala de espera</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/lobby.css?v=2">
</head>
<body>
    <div id="snow-container" class="snow-container" aria-hidden="true"></div>
    <!-- Barra superior blanca -->
    <nav class="top-navbar">
        <a href="index.php" class="nav-brand">
            <svg class="brand-icon" width="26" height="26" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="24" cy="7" r="4.5" fill="#FF731D"/>
                <path d="M18.5 12.5C13.5 12.5 8 17.5 8 23.5C8 27.5 10.5 30 13.5 30C16 30 17.5 27.8 19.5 26C21.5 24.2 24.5 23.5 25.5 20.5C26.5 17.5 23.5 12.5 18.5 12.5Z" fill="#3B1E7A"/>
            </svg>
            <span class="nav-brand-text">Pintur<span class="accent">.io</span></span>
        </a>
        <div class="nav-stockings" aria-hidden="true">
            <span class="stocking-item swing-slow">🎄</span>
            <span class="stocking-item swing-fast">🎁</span>
            <span class="stocking-item swing-slow">🧦</span>
        </div>
    </nav>
    <main class="lobby">
      <section class="lobby-card">
        <div class="lobby-heading">
          <span class="lobby-eyebrow">Partida en curso</span>
          <h1>Preparando la partida</h1>
          <p>Hola, <strong><?php echo htmlspecialchars($_SESSION['nick']); ?></strong></p>
        </div>
        <h2>Jugadores <span id="player-count"><?php echo count($jugadores); ?></span></h2>
        <ul id="lobby-players" class="lista-jugadores">
          <?php foreach ($jugadores as $jugadorId => $j) { ?>
            <li<?= $jugadorId === $_SESSION['player_id'] ? ' class="is-current-player"' : '' ?>>
              <span class="player-avatar"><?php echo htmlspecialchars($j['avatar']); ?></span>
              <strong><?php echo htmlspecialchars($j['nick']); ?></strong>
              <?php if ($jugadorId === $_SESSION['player_id']) { ?><span class="you-badge">Tú</span><?php } ?>
              <?php if (!empty($j['is_host'])) { ?><span class="host-badge">Anfitrión</span><?php } ?>
            </li>
          <?php } ?>
        </ul>
        <div id="lobby-message" class="lobby-message" role="status"></div>
        <button id="start-game" class="btn-enter" type="button"<?= $soyHost ? '' : ' hidden' ?>>Iniciar partida</button>
        <p id="host-help" class="lobby-help"<?= $soyHost ? '' : ' hidden' ?>>Necesitas al menos 2 jugadores.</p>
        <p id="waiting-help" class="lobby-help"<?= $soyHost ? ' hidden' : '' ?>>Esperando a que el anfitrión empiece...</p>
        <form action="api/leave_room.php" method="POST">
          <button type="submit" class="btn-salir">Salir de la sala</button>
        </form>
      </section>
</main>    
    <script>window.PINTUR_PLAYER_ID = <?= json_encode($_SESSION['player_id']) ?>;</script>
    <script src="assets/js/lobby.js"></script>
    <script src="assets/js/snow.js"></script>
</body>
</html>