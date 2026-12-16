(function () {
  const canvas = document.getElementById('drawing-canvas');
  const drawerTools = document.getElementById('drawer-tools');
  const colorInput = document.getElementById('brush-color');
  const widthInput = document.getElementById('brush-width');
  const eraserButton = document.getElementById('eraser-tool');
  const undoButton = document.getElementById('undo-canvas');
  const guessForm = document.getElementById('guess-form');
  const guessInput = document.getElementById('guess-input');
  const guessLog = document.getElementById('guess-log');
  const options = document.getElementById('word-options');
  const message = document.getElementById('game-message');
  const cancelGameButton = document.getElementById('cancel-game');
  const drawing = new window.PinturCanvas(canvas, false);
  let lastCanvas = [];
  let lastChatSnapshot = null;
  let eraserEnabled = false;
  let pendingStrokeRequests = 0;
  let isDrawer = false;

  function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, (char) =>
      ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]));
  }

  async function post(url, body) {
    const response = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(body || {})
    });
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'La acción no pudo completarse');
    return data;
  }

  function renderPlayers(players, drawerId) {
    document.getElementById('players').innerHTML = (players || []).map((player) => `
      <li class="${player.id === window.PINTUR_PLAYER_ID ? 'is-current-player' : ''}${player.id === drawerId ? ' is-drawer' : ''}">
        <span class="avatar">${escapeHtml(player.avatar)}</span>
        <span class="player-name">
          ${escapeHtml(player.nick)}
          ${player.id === window.PINTUR_PLAYER_ID ? '<small class="player-badge you-badge">Tú</small>' : ''}
          ${player.id === drawerId ? '<small class="player-badge drawer-badge">Dibujante</small>' : ''}
        </span>
        <span class="score">${player.score}</span>
      </li>
    `).join('');
  }

  function renderChat(messages) {
    const snapshot = JSON.stringify(messages || []);
    if (snapshot === lastChatSnapshot) return;
    lastChatSnapshot = snapshot;
    guessLog.textContent = '';
    (messages || []).forEach((chatMessage) => {
      const item = document.createElement('li');
      item.textContent = `${chatMessage.nick}: ${chatMessage.text}`;
      guessLog.appendChild(item);
    });
    guessLog.scrollTop = guessLog.scrollHeight;
  }

  function setEraserEnabled(enabled) {
    eraserEnabled = enabled;
    drawing.setEraserEnabled(enabled);
    eraserButton.setAttribute('aria-pressed', String(enabled));
    eraserButton.textContent = enabled ? 'Goma activada' : 'Goma';
  }

  async function refresh() {
    try {
      const response = await fetch('api/round_state.php', { cache: 'no-store' });
      const data = await response.json();
      if (!response.ok) throw new Error(data.error || 'No se pudo cargar la partida');
      if (data.status === 'finished') { window.location.href = 'leaderboard.php'; return; }
      if (data.status === 'lobby') { window.location.href = 'lobby.php'; return; }

      renderPlayers(data.players, data.drawer_id);
      renderChat(data.chat_messages);
      const currentPlayer = (data.players || []).find((player) => player.id === window.PINTUR_PLAYER_ID);
      cancelGameButton.hidden = !currentPlayer || !currentPlayer.is_host;
      isDrawer = data.drawer_id === window.PINTUR_PLAYER_ID;
      document.getElementById('round-label').textContent = `Ronda ${data.round || 0} de ${data.total_rounds || (data.players || []).length}`;

      if (data.status === 'choosing_word') {
        document.getElementById('game-status').textContent = isDrawer ? 'Elige una palabra' : 'El dibujante está eligiendo';
      } else if (data.status === 'playing') {
        document.getElementById('game-status').textContent = isDrawer ? `Dibuja: ${data.word || ''}` : 'Adivina la palabra';
      } else if (data.status === 'round_complete') {
        document.getElementById('game-status').textContent = 'Ronda terminada';
      }

      options.innerHTML = '';
      options.hidden = !isDrawer || data.status !== 'choosing_word';
      if (isDrawer && data.status === 'choosing_word') {
        (data.word_options || []).forEach((word) => {
          const button = document.createElement('button');
          button.type = 'button';
          button.textContent = word;
          button.addEventListener('click', async () => {
            try { await post('api/select_word.php', { word }); }
            catch (error) { message.textContent = error.message; }
          });
          options.appendChild(button);
        });
      }

      const drawerActive = isDrawer && data.status === 'playing';
      drawing.setEnabled(drawerActive);
      drawerTools.hidden = !drawerActive;
      undoButton.disabled = !drawerActive || pendingStrokeRequests > 0 || !(data.canvas || []).length;
      if (!drawerActive && eraserEnabled) setEraserEnabled(false);
      guessForm.hidden = drawerActive || data.status !== 'playing';

      if (JSON.stringify(lastCanvas) !== JSON.stringify(data.canvas || [])) {
        lastCanvas = data.canvas || [];
        drawing.redraw(lastCanvas);
      }
      const timer = document.getElementById('timer');
      if (data.round_ends_at) {
        const seconds = Math.max(0, Math.ceil(data.round_ends_at - Date.now() / 1000));
        timer.textContent = seconds;
      } else {
        timer.textContent = '--';
      }
      message.textContent = '';
    } catch (error) {
      message.textContent = error.message;
    }
  }

  drawing.setStyle(colorInput.value, Number(widthInput.value));
  colorInput.addEventListener('change', () => drawing.setStyle(colorInput.value, Number(widthInput.value)));
  widthInput.addEventListener('change', () => drawing.setStyle(colorInput.value, Number(widthInput.value)));
  eraserButton.addEventListener('click', () => setEraserEnabled(!eraserEnabled));
  cancelGameButton.addEventListener('click', async () => {
    if (!window.confirm('¿Cancelar la partida y regresar a todos al lobby?')) return;

    cancelGameButton.disabled = true;
    try {
      await post('api/reset_game.php');
      window.location.href = 'lobby.php';
    } catch (error) {
      message.textContent = error.message;
      cancelGameButton.disabled = false;
    }
  });
  document.getElementById('clear-canvas').addEventListener('click', async () => {
    try {
      await post('api/clear_canvas.php');
      lastCanvas = [];
      drawing.clear();
      undoButton.disabled = true;
    }
    catch (error) { message.textContent = error.message; }
  });
  undoButton.addEventListener('click', async () => {
    undoButton.disabled = true;
    try {
      const data = await post('api/undo_stroke.php');
      lastCanvas = data.canvas || [];
      drawing.redraw(lastCanvas);
      undoButton.disabled = !lastCanvas.length;
      message.textContent = 'Último trazo deshecho.';
    } catch (error) {
      message.textContent = error.message;
    }
  });
  window.addEventListener('pintur:stroke', (event) => {
    pendingStrokeRequests += 1;
    undoButton.disabled = true;
    post('api/draw_stroke.php', { stroke: event.detail })
      .catch((error) => { message.textContent = error.message; })
      .finally(() => { pendingStrokeRequests -= 1; });
  });
  guessForm.onsubmit = async (event) => {
    event.preventDefault();
    try {
      const guess = guessInput.value.trim();
      if (!guess) return;
      const data = await post('api/guess_word.php', { guess });
      guessInput.value = '';
      message.textContent = data.correct
        ? `¡Correcto! +${data.score_awarded} puntos${data.drawer_bonus_awarded ? ' El dibujante gana +50 puntos.' : ''}`
        : '';
    } catch (error) {
      message.textContent = error.message;
    }
  };
  refresh();
  setInterval(refresh, 1000);
})();