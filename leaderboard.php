<?php
require_once 'config/session.php';
require_once 'config/store.php';
requireLogin();

$code = $_SESSION['room'] ?? '';
$state = readRoomState($code);
$players = is_array($state) ? array_values($state['players'] ?? []) : [];
usort($players, function ($a, $b) {
    return (int) ($b['score'] ?? 0) <=> (int) ($a['score'] ?? 0);
});
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pintur.io - Clasificación</title>
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/lobby.css">
</head>
<body>
  <nav class="top-navbar">
    <a href="index.php" class="nav-brand"><span class="nav-brand-text">Pintur<span class="accent">.io</span></span></a>
  </nav>
  <main class="lobby">
    <section class="lobby-card">
      <div class="lobby-heading">
        <span class="lobby-eyebrow">Partida finalizada</span>
        <h1>Clasificación</h1>
        <?php if (isset($players[0])): ?>
          <p>🏆 Ganador: <strong><?= htmlspecialchars($players[0]['nick']) ?></strong></p>
        <?php endif; ?>
      </div>
      <ol class="lista-jugadores">
        <?php foreach ($players as $index => $player): ?>
          <li>
            <span class="player-avatar"><?= htmlspecialchars($player['avatar'] ?? '🎨') ?></span>
            <strong><?= ($index + 1) ?>. <?= htmlspecialchars($player['nick']) ?></strong>
            <span class="host-badge"><?= (int) ($player['score'] ?? 0) ?> pts</span>
          </li>
        <?php endforeach; ?>
      </ol>
      <?php if (isHost()): ?>
        <button id="reset-game" class="btn-enter" type="button">Volver al lobby</button>
      <?php else: ?>
        <p class="lobby-help">Esperando a que el anfitrión prepare otra partida...</p>
        <a href="lobby.php" class="btn-enter">Volver al lobby</a>
      <?php endif; ?>
      <p id="leaderboard-message" class="lobby-message"></p>
    </section>
  </main>
  <script src="assets/js/leaderboard.js"></script>
</body>
</html>
