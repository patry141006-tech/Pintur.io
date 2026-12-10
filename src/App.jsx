import React, { useState } from 'react';
import HomeScreen from './components/HomeScreen';

export default function App() {
  const [currentUser, setCurrentUser] = useState(null);
  const [screen, setScreen] = useState('HOME'); // 'HOME' | 'LOBBY' | 'GAME'

  const handleJoinLobby = (playerData) => {
    setCurrentUser(playerData);
    setScreen('LOBBY');
    
    // Aquí conectarías con tu backend (ej. socket.emit('join_lobby', playerData))
    console.log('Jugador conectado a la sala de espera:', playerData);
  };

  return (
    <main>
      {screen === 'HOME' && <HomeScreen onJoinLobby={handleJoinLobby} />}

      {screen === 'LOBBY' && (
        <div style={{ padding: '2rem', textAlign: 'center' }}>
          <h2>Sala de Espera</h2>
          <p>
            Bienvenido, {currentUser.avatar} <strong>{currentUser.nick}</strong>
          </p>
          {currentUser.isAdmin ? (
            <button>Iniciar Partida (Control Anfitrión)</button>
          ) : (
            <p>Esperando a que el anfitrión inicie la partida...</p>
          )}
        </div>
      )}
    </main>
  );
}