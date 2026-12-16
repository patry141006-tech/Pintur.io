<?php
require_once 'config/session.php';
requireLogin();
$code = $_SESSION['room'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pintur.io - Partida</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/game.css">
</head>
<body>
  <div id="snow-container" class="snow-container" aria-hidden="true"></div>
  <nav class="top-navbar">
    <a href="index.php" class="nav-brand" aria-label="Pintur.io">
      <span class="nav-brand-text">Pintur<span class="accent">.io</span></span>
    </a>
    <span class="room-code">Partida</span>
    <button id="cancel-game" class="cancel-game" type="button" hidden>Cancelar partida</button>
    <div class="nav-stockings" aria-hidden="true">
      <span class="stocking-item swing-slow">🎄</span>
      <span class="stocking-item swing-fast">🎁</span>
      <span class="stocking-item swing-slow">🧦</span>
    </div>
  </nav>
  <main class="game-layout">
    <aside class="players-panel">
      <h2>Jugadores</h2>
      <ul id="players"></ul>
    </aside>
    <section class="play-area">
      <header class="round-header">
        <div>
          <span id="round-label">Ronda</span>
          <h1 id="game-status">Conectando...</h1>
        </div>
        <div id="timer" class="timer">--</div>
      </header>
      <div id="word-options" class="word-options" aria-label="Elige una palabra"></div>
      <canvas id="drawing-canvas" width="900" height="560" aria-label="Lienzo de dibujo"></canvas>
      <div id="drawer-tools" class="drawer-tools" hidden>
        <label>Color <input id="brush-color" type="color" value="#18181b"></label>
        <label>Grosor <input id="brush-width" type="range" min="2" max="20" value="5"></label>
        <button id="eraser-tool" type="button" aria-pressed="false">Goma</button>
        <button id="undo-canvas" type="button" disabled>Deshacer</button>
        <button id="clear-canvas" type="button">Limpiar</button>
      </div>
    </section>
    <aside class="guess-panel">
      <h2>Chat de respuestas</h2>
      <ul id="guess-log" aria-label="Respuestas incorrectas" aria-live="polite"></ul>
      <form id="guess-form" hidden>
        <input id="guess-input" name="guess" maxlength="80" autocomplete="off" placeholder="Escribe tu respuesta">
        <button type="submit">Enviar</button>
      </form>
      <p id="game-message" role="status"></p>
    </aside>
  </main>
  <script>window.PINTUR_PLAYER_ID = <?= json_encode($_SESSION['player_id'] ?? '') ?>;</script>
  <script src="assets/js/canvas.js"></script>
  <script src="assets/js/game.js"></script>
  <script src="assets/js/snow.js"></script>
</body>
</html>
