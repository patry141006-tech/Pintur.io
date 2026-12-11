(function () {
  const startButton = document.getElementById('start-game');
  const message = document.getElementById('lobby-message');

  async function refreshLobby() {
    try {
      const response = await fetch('api/lobby_status.php', { cache: 'no-store' });
      const data = await response.json();
      if (!response.ok) throw new Error(data.error || 'No se pudo actualizar la sala');
      if (data.status !== 'lobby') {
        window.location.href = data.status === 'finished' ? 'leaderboard.php' : 'game.php';
      }
    } catch (error) {
      if (message) message.textContent = error.message;
    }
  }

  if (startButton) {
    startButton.addEventListener('click', async () => {
      startButton.disabled = true;
      try {
        const response = await fetch('api/start_game.php', { method: 'POST' });
        const data = await response.json();
        if (!response.ok) throw new Error(data.error || 'No se pudo iniciar la partida');
        window.location.href = 'game.php';
      } catch (error) {
        message.textContent = error.message;
        startButton.disabled = false;
      }
    });
  }

  setInterval(refreshLobby, 2500);
})();