import React, { useState, useEffect } from 'react';
import '../styles/HomeScreen.css';

const AVATARES = ['🎨', '🖌️', '🖍️', '✏️', '👾', '🦊', '🐸', '🤖'];

export default function HomeScreen({ onJoinLobby }) {
  const [nickname, setNickname] = useState('');
  const [selectedAvatar, setSelectedAvatar] = useState(AVATARES[0]);
  const [error, setError] = useState('');
  const [showRules, setShowRules] = useState(false);
  const [isAdmin, setIsAdmin] = useState(false);

  // Comprueba si el dispositivo actual es el del organizador (ej: url/?admin=true)
  useEffect(() => {
    const params = new URLSearchParams(window.location.search);
    if (params.get('admin') === 'true') {
      setIsAdmin(true);
    }
  }, []);

  const handleSubmit = (e) => {
    e.preventDefault();
    const cleanNick = nickname.trim();

    if (!cleanNick) {
      setError('¡Necesitas escribir un nick para entrar!');
      return;
    }

    if (cleanNick.length < 2 || cleanNick.length > 15) {
      setError('El nick debe tener entre 2 y 15 caracteres.');
      return;
    }

    setError('');

    // Objeto jugador listo para enviar al servidor (Socket.io / API)
    const playerData = {
      nick: cleanNick,
      avatar: selectedAvatar,
      isAdmin: isAdmin,
      score: 0,
      isReady: true
    };

    // Llama a la función padre para conectar con el servidor y pasar a la Sala de Espera
    onJoinLobby(playerData);
  };

  return (
    <div className="home-container">
      <div className="home-card">
        <header className="home-header">
          <div className="logo-badge">2DAW EDITION</div>
          <h1 className="game-title">
            Pintur<span>.io</span>
          </h1>
          <p className="game-subtitle">Dibuja rápido, adivina antes que nadie</p>
        </header>

        {isAdmin && (
          <div className="admin-banner">
            👑 Modo Anfitrión / Organizador activo
          </div>
        )}

        <form onSubmit={handleSubmit} className="join-form">
          <div className="avatar-selector">
            <label>Elige tu icono:</label>
            <div className="avatar-grid">
              {AVATARES.map((avatar) => (
                <button
                  type="button"
                  key={avatar}
                  className={`avatar-btn ${selectedAvatar === avatar ? 'active' : ''}`}
                  onClick={() => setSelectedAvatar(avatar)}
                >
                  {avatar}
                </button>
              ))}
            </div>
          </div>

          <div className="input-group">
            <label htmlFor="nickname">Tu Nickname</label>
            <input
              id="nickname"
              type="text"
              placeholder="Ej: PatryDev, Xavi99..."
              value={nickname}
              onChange={(e) => setNickname(e.target.value)}
              maxLength={15}
              autoComplete="off"
              autoFocus
            />
            {error && <span className="error-msg">{error}</span>}
          </div>

          <button type="submit" className="btn-play">
            Entrar a la Sala de Espera 🚀
          </button>
        </form>

        <div className="home-footer">
          <button
            type="button"
            className="btn-rules"
            onClick={() => setShowRules(!showRules)}
          >
            {showRules ? 'Ocultar reglas ▲' : '📜 Ver reglas del juego ▼'}
          </button>

          {showRules && (
            <div className="rules-box">
              <ul>
                <li>⏱️ Cada turno dura <strong>90 segundos</strong>.</li>
                <li>🚫 <strong>Prohibido</strong> escribir letras, números o hablar.</li>
                <li>⚡ Acierta en 0–15 s: <strong>100 pts</strong>; 16–30 s: <strong>80 pts</strong>; 31–45 s: <strong>60 pts</strong>.</li>
                <li>⏱️ Acierta en 46–60 s: <strong>40 pts</strong>; 61–75 s: <strong>25 pts</strong>; 76–90 s: <strong>10 pts</strong>.</li>
                <li>❌ Si no aciertas, ganas <strong>0 puntos</strong>. Si adivinan la palabra, el dibujante gana <strong>50 pts</strong>.</li>
                <li>🔄 Se jugarán <strong>2 vueltas completas</strong> por jugador.</li>
              </ul>
            </div>
          )}
        </div>
      </div>

      <footer className="credits">
        Proyecto 2DAW · Patricia, Xavi, Fran, Héctor O., Vanesa
      </footer>
    </div>
  );
}