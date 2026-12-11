(function () {
  const resetButton = document.getElementById('reset-game');
  const message = document.getElementById('leaderboard-message');
  if (!resetButton) return;

  resetButton.addEventListener('click', async () => {
    resetButton.disabled = true;
    try {
      const response = await fetch('api/reset_game.php', { method: 'POST' });
      const data = await response.json();
      if (!response.ok) throw new Error(data.error || 'No se pudo reiniciar');
      window.location.href = 'lobby.php';
    } catch (error) {
      message.textContent = error.message;
      resetButton.disabled = false;
    }
  });
})();