<?php
require_once 'config/session.php';
require_once 'config/store.php';
requireLogin();
$estado = readRoomState();

if (!empty($estado['started'])) {
    header('Location: game.php');
    exit;
}
$yoListo = !empty($estado['players'][$_SESSION['player_id']]['ready']);
$jugadores = $estado['players'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="3">
    <title>Pintur.io - Sala de espera</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/lobby.css">
</head>
<body>
    <!-- Barra superior blanca -->
    <nav class="top-navbar">
        <a href="index.php" class="nav-brand">
            <svg class="brand-icon" width="26" height="26" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="24" cy="7" r="4.5" fill="#FF731D"/>
                <path d="M18.5 12.5C13.5 12.5 8 17.5 8 23.5C8 27.5 10.5 30 13.5 30C16 30 17.5 27.8 19.5 26C21.5 24.2 24.5 23.5 25.5 20.5C26.5 17.5 23.5 12.5 18.5 12.5Z" fill="#3B1E7A"/>
            </svg>
            <span class="nav-brand-text">Pintur<span class="accent">.io</span></span>
        </a>
    </nav>

<!-- Sala de espera-->
    <main class="lobby">
  <h1>Sala de espera</h1>
  <p>Hola, <?php echo htmlspecialchars($_SESSION['nick']); ?></p>
  <h2>Jugadores (<?php echo count($jugadores); ?>)</h2>
  <ul class="lista-jugadores">
    <?php foreach ($jugadores as $j) { ?>
      <li>
        <?php echo htmlspecialchars($j['avatar']); ?>
        <?php echo htmlspecialchars($j['nick']); ?>
        <?php if ($j['is_host']) { ?> 👑<?php } ?>
        <?php if (!empty($j['ready'])) { ?> ✅<?php } ?>
      </li>
    <?php } ?>
  </ul>

  <!-- Botones -->
  <div class="botones-lobby">
  <form action="api/toggle_ready.php" method="POST">
    <button type="submit" class="btn-enter">
      <?php echo $yoListo ? 'Ya no estoy listo' : '¡Estoy listo!'; ?>
    </button>
  </form>
  <form action="api/leave_room.php" method="POST">
    <button type="submit" class="btn-salir">Salir</button>
  </form>
</div>
  <p>La partida empieza cuando todos estén listos (mínimo 2).</p>
</main>   
</body>
</html>