(function () {
  const startButton = document.getElementById("start-game");
  const message = document.getElementById("lobby-message");
  const playersList = document.getElementById("lobby-players");
  const playerCount = document.getElementById("player-count");
  let isHost = startButton && !startButton.hidden;

  function renderPlayers(players) {
    if (!playersList) return;
    playersList.replaceChildren();
    (players || []).forEach((player) => {
      const item = document.createElement("li");
      if (player.id === window.PINTUR_PLAYER_ID)
        item.classList.add("is-current-player");

      const avatar = document.createElement("span");
      avatar.className = "player-avatar";
      avatar.textContent = player.avatar;
      item.appendChild(avatar);

      const nick = document.createElement("strong");
      nick.textContent = player.nick;
      item.appendChild(nick);

      if (player.id === window.PINTUR_PLAYER_ID) {
        const you = document.createElement("span");
        you.className = "you-badge";
        you.textContent = "Tú";
        item.appendChild(you);
      }
      if (player.is_host) {
        const host = document.createElement("span");
        host.className = "host-badge";
        host.textContent = "Anfitrión";
        item.appendChild(host);
      }
      playersList.appendChild(item);
    });
    if (playerCount) playerCount.textContent = `${(players || []).length}/8`;
  }

  async function refreshLobby() {
    try {
      const response = await fetch("api/lobby_status.php", {
        cache: "no-store",
      });
      const data = await response.json();
      if (!response.ok)
        throw new Error(data.error || "No se pudo actualizar la sala");
      renderPlayers(data.players);
      isHost = data.is_host === true;
      if (startButton) startButton.hidden = !isHost;
      const hostHelp = document.getElementById("host-help");
      const waitingHelp = document.getElementById("waiting-help");
      if (hostHelp) hostHelp.hidden = !isHost;
      if (waitingHelp) waitingHelp.hidden = isHost;
      if (data.status !== "lobby") {
        window.location.href =
          data.status === "finished" ? "leaderboard.php" : "game.php";
      }
    } catch (error) {
      if (message) message.textContent = error.message;
    }
  }

  if (startButton) {
    startButton.addEventListener("click", async () => {
      if (!isHost) return;
      startButton.disabled = true;
      try {
        const response = await fetch("api/start_game.php", { method: "POST" });
        const data = await response.json();
        if (!response.ok)
          throw new Error(data.error || "No se pudo iniciar la partida");
        window.location.href = "game.php";
      } catch (error) {
        message.textContent = error.message;
        startButton.disabled = false;
      }
    });
  }

  setInterval(refreshLobby, 2500);
})();
