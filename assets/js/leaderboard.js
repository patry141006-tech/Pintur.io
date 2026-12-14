(function () {
  const returnButton = document.getElementById('return-to-lobby');
  const waitingMessage = document.getElementById('leaderboard-waiting');
  const message = document.getElementById('leaderboard-message');
  let isHost = returnButton.dataset.isHost === 'true';
  let isLobby = returnButton.dataset.lobbyReady === 'true';
  let requestPending = false;

  returnButton.addEventListener('click', async () => {
    if (isLobby) {
      window.location.href = 'lobby.php';
      return;
    }
    if (!isHost || requestPending) return;

    requestPending = true;
    returnButton.disabled = true;
    try {
      const response = await fetch('api/reset_game.php', { method: 'POST' });
      const data = await response.json();
      if (!response.ok) throw new Error(data.error || 'No se pudo reiniciar');
      window.location.href = 'lobby.php';
    } catch (error) {
      message.textContent = error.message;
      requestPending = false;
      returnButton.disabled = !isHost && !isLobby;
    }
  });

  async function refreshLeaderboard() {
    try {
      const response = await fetch('api/lobby_status.php', { cache: 'no-store' });
      const data = await response.json();
      if (!response.ok) throw new Error(data.error || 'No se pudo actualizar la sala');

      isHost = data.is_host === true;
      isLobby = data.status === 'lobby';
      returnButton.disabled = requestPending || (!isHost && !isLobby);
      if (waitingMessage) waitingMessage.hidden = isHost || isLobby;
    } catch (error) {
      if (message) message.textContent = error.message;
    }
  }

  refreshLeaderboard();
  setInterval(refreshLeaderboard, 2500);
})();