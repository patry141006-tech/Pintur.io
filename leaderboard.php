<?php
require_once 'config/session.php';
require_once 'config/store.php';
requireLogin();

$code = $_SESSION['room'] ?? '';
$state = readRoomState($code);
$players = is_array($state) ? array_values($state['players'] ?? []) : [];
$soyHost = isHost();
$estaEnLobby = is_array($state) && ($state['status'] ?? '') === 'lobby';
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
  <div id="snow-container" class="snow-container" aria-hidden="true"></div>
  <nav class="top-navbar">
    <a href="index.php" class="nav-brand"><span class="nav-brand-text">Pintur<span class="accent">.io</span></span></a>
    <div class="nav-stockings" aria-hidden="true">
      <span class="stocking-item swing-slow">🎄</span>
      <span class="stocking-item swing-fast">🎁</span>
      <span class="stocking-item swing-slow">🧦</span>
    </div>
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
          <li<?= ($player['id'] ?? '') === ($_SESSION['player_id'] ?? '') ? ' class="is-current-player"' : '' ?>>
            <span class="player-avatar"><?= htmlspecialchars($player['avatar'] ?? '🎨') ?></span>
            <strong><?= ($index + 1) ?>. <?= htmlspecialchars($player['nick']) ?></strong>
            <?php if (($player['id'] ?? '') === ($_SESSION['player_id'] ?? '')): ?><span class="you-badge">Tú</span><?php endif; ?>
            <span class="host-badge"><?= (int) ($player['score'] ?? 0) ?> pts</span>
          </li>
        <?php endforeach; ?>
      </ol>
      <button id="return-to-lobby" class="btn-enter" type="button" data-is-host="<?= $soyHost ? 'true' : 'false' ?>" data-lobby-ready="<?= $estaEnLobby ? 'true' : 'false' ?>"<?= !$soyHost && !$estaEnLobby ? ' disabled' : '' ?>>Volver al lobby</button>
      <p id="leaderboard-waiting" class="lobby-help"<?= $soyHost || $estaEnLobby ? ' hidden' : '' ?>>Esperando a que el anfitrión prepare otra partida...</p>
      <form action="api/leave_room.php" method="POST">
        <button type="submit" class="btn-salir">Salir de la sala</button>
      </form>
      <p id="leaderboard-message" class="lobby-message"></p>
    </section>
  </main>
  <script src="assets/js/leaderboard.js"></script>
  <script src="assets/js/snow.js"></script>
</body>
</html>
