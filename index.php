<?php
require_once 'config/session.php';

if (isLoggedIn()) {
    header('Location: lobby.php');
    exit;
}

$esAnfitrion = (isset($_GET['host']) &&$_GET['host'] === '1') || (isset($_GET['admin']) &&$_GET['admin'] === '1');
$error =$_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pintur.io - ¡Dibuja, adivina y gana!</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/base.css">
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

    <!-- Contenido principal morado -->
    <main class="hero-wrapper">
        <!-- Figuras decorativas sutiles de fondo -->
        <div class="bg-shape shape-circle"></div>
        <div class="bg-shape shape-square"></div>

        <div class="hero-content">
            <!-- Píldora superior -->
            <div class="top-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#FF8A3D" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3l1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3L12 3z"/>
                </svg>
                <span>¡Dibuja, adivina y gana!</span>
            </div>

            <!-- Logo central grande -->
            <div class="hero-logo">
                <svg width="38" height="38" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="24" cy="7" r="4.5" fill="#FF731D"/>
                    <path d="M18.5 12.5C13.5 12.5 8 17.5 8 23.5C8 27.5 10.5 30 13.5 30C16 30 17.5 27.8 19.5 26C21.5 24.2 24.5 23.5 25.5 20.5C26.5 17.5 23.5 12.5 18.5 12.5Z" fill="#FFFFFF"/>
                </svg>
                <span class="hero-logo-text">Pintur<span class="accent">.io</span></span>
            </div>

            <!-- Titular principal -->
            <h1 class="hero-title">
                Que empiece la 
                <span class="highlight-word">
                    diversión
                    <svg class="underline-curve" viewBox="0 0 180 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 8.5C55 2.5 125 2.5 177 8.5" stroke="#FF731D" stroke-width="4.5" stroke-linecap="round"/>
                    </svg>
                </span>
            </h1>

            <p class="hero-subtitle">
                El juego de dibujo para compartir risas y descubrir al artista que llevas dentro.
            </p>

            <?php if ($esAnfitrion): ?>
                <div class="host-notice">👑 Modo Anfitrión activo</div>
            <?php endif; ?>

            <!-- Tarjeta blanca del formulario -->
            <section class="nick-card">
                <span class="step-label">PASO 1 DE 1</span>
                <h2 class="card-heading">¿Cómo te llamamos?</h2>
                <p class="card-subtext">Elige el nick que verán los demás jugadores.</p>

                <?php if ($error): ?>
                    <div class="error-alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="api/join_room.php" method="POST" class="nick-form">
                    <input type="hidden" name="is_host" value="<?= $esAnfitrion ? '1' : '0' ?>">

                    <label for="nick" class="input-label">Tu nick</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <input 
                            type="text" 
                            id="nick" 
                            name="nick" 
                            placeholder="Escribe tu nick..." 
                            minlength="2" 
                            maxlength="16" 
                            autocomplete="off" 
                            required 
                            autofocus
                        >
                        <span id="char-counter" class="char-counter">0/16</span>
                    </div>

                    <button type="submit" class="btn-enter">
                        <span>Entrar a la sala</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </button>
                </form>

                <p class="card-footer-note">Sin registro. Solo entra y juega.</p>
            </section>
        </div>
    </main>

    <script>
        const nickInput = document.getElementById('nick');
        const charCounter = document.getElementById('char-counter');

        nickInput.addEventListener('input', () => {
            charCounter.textContent = `${nickInput.value.length}/16`;
        });
    </script>
</body>
</html>