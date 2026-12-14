<?php
require_once 'config/session.php';

if (isLoggedIn()) {
    header('Location: lobby.php');
    exit;
}

$esAnfitrion = (isset($_GET['host']) && $_GET['host'] === '1') || (isset($_GET['admin']) && $_GET['admin'] === '1');
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pintur.io - Edición Navidad</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/base.css?v=xmas3">
</head>
<body>
    <!-- Contenedor de copos de nieve cayendo -->
    <div id="snow-container" class="snow-container" aria-hidden="true"></div>

    <!-- Barra superior blanca con calcetines navideños colgando -->
    <nav class="top-navbar">
        <a href="index.php" class="nav-brand">
            <svg class="brand-icon" width="26" height="26" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="24" cy="7" r="4.5" fill="#FF731D"/>
                <path d="M18.5 12.5C13.5 12.5 8 17.5 8 23.5C8 27.5 10.5 30 13.5 30C16 30 17.5 27.8 19.5 26C21.5 24.2 24.5 23.5 25.5 20.5C26.5 17.5 23.5 12.5 18.5 12.5Z" fill="#3B1E7A"/>
            </svg>
            <span class="nav-brand-text">Pintur<span class="accent">.io</span></span>
        </a>

        <!-- Calcetines navideños decorativos -->
        <div class="nav-stockings" aria-hidden="true">
            <svg class="stocking-item swing-slow" width="28" height="34" viewBox="0 0 36 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M16 2C16 0.9 16.9 0 18 0C19.1 0 20 0.9 20 2V5H16V2Z" fill="#F59E0B"/>
                <rect x="11" y="4" width="16" height="7" rx="3.5" fill="#FFFFFF" stroke="#E5E7EB" stroke-width="1"/>
                <path d="M13 11H25V24C25 27.5 22.8 30.2 19.5 31.5L13.5 34C10.2 35.3 6.5 33.4 5.5 30C4.5 26.8 6.5 23.5 9.8 22.3L13 21V11Z" fill="#EF4444"/>
                <path d="M10.2 22.2C6.8 23.4 4.6 26.8 5.6 30C6.3 32.3 8.3 33.9 10.6 34.3L12.5 26.5L10.2 22.2Z" fill="#B91C1C"/>
            </svg>
            <svg class="stocking-item swing-fast" width="24" height="30" viewBox="0 0 36 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="11" y="4" width="16" height="7" rx="3.5" fill="#FFFFFF" stroke="#E5E7EB" stroke-width="1"/>
                <path d="M13 11H25V24C25 27.5 22.8 30.2 19.5 31.5L13.5 34C10.2 35.3 6.5 33.4 5.5 30C4.5 26.8 6.5 23.5 9.8 22.3L13 21V11Z" fill="#16A34A"/>
                <circle cx="19" cy="18" r="2" fill="#FACC15"/>
                <circle cx="16" cy="24" r="2" fill="#EF4444"/>
            </svg>
        </div>
    </nav>

    <!-- Contenido principal morado -->
    <main class="hero-wrapper">
        <div class="bg-shape shape-circle"></div>
        <div class="bg-shape shape-square"></div>

        <div class="hero-content">
            <div class="top-pill">
                <span>❄️</span>
                <span>¡Especial Navidad · Dibuja y gana!</span>
                <span>🎄</span>
            </div>

            <!-- Logo central grande con Gorro de Papá Noel -->
            <div class="hero-logo">
                <div class="logo-hat-wrapper">
                    <svg class="santa-hat" width="42" height="36" viewBox="0 0 48 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 26C11 14 21 6 33 8C38 9 42 13 43 18C38 15 33 15 29 18L26 26H10Z" fill="#EF4444"/>
                        <path d="M29 18C33 15 38 15 43 18C42 14 39 11 35 9C33 12 31 15 29 18Z" fill="#DC2626"/>
                        <circle cx="43" cy="19" r="4.5" fill="#FFFFFF"/>
                        <rect x="6" y="23" width="24" height="7.5" rx="3.75" transform="rotate(-8 6 23)" fill="#FFFFFF"/>
                    </svg>

                    <svg width="38" height="38" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="24" cy="7" r="4.5" fill="#FF731D"/>
                        <path d="M18.5 12.5C13.5 12.5 8 17.5 8 23.5C8 27.5 10.5 30 13.5 30C16 30 17.5 27.8 19.5 26C21.5 24.2 24.5 23.5 25.5 20.5C26.5 17.5 23.5 12.5 18.5 12.5Z" fill="#FFFFFF"/>
                    </svg>
                </div>
                <span class="hero-logo-text">Pintur<span class="accent">.io</span></span>
            </div>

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
                <div class="host-notice">🎅 Modo Anfitrión activo</div>
            <?php endif; ?>

            <!-- Tarjeta blanca del formulario con muérdago -->
            <section class="nick-card">
                <svg class="card-mistletoe" width="54" height="46" viewBox="0 0 64 54" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M34 14C26 8 14 10 8 18C14 20 18 24 16 30C24 28 31 22 34 14Z" fill="#15803D"/>
                    <path d="M34 14C24 15 16 18 8 18" stroke="#86EFAC" stroke-width="1.2" stroke-linecap="round"/>
                    <path d="M36 15C44 10 55 14 59 23C53 24 49 27 50 33C42 30 37 23 36 15Z" fill="#16A34A"/>
                    <path d="M36 15C45 17 52 21 59 23" stroke="#86EFAC" stroke-width="1.2" stroke-linecap="round"/>
                    <path d="M35 12C31 7 25 8 27 13C29 15 33 14 35 12Z" fill="#EF4444"/>
                    <path d="M35 12C39 7 45 8 43 13C41 15 37 14 35 12Z" fill="#DC2626"/>
                    <circle cx="32" cy="18" r="3.5" fill="#EF4444"/>
                    <circle cx="38" cy="19" r="3.5" fill="#DC2626"/>
                    <circle cx="35" cy="23" r="3.5" fill="#B91C1C"/>
                    <circle cx="31" cy="17" r="1" fill="#FCA5A5"/>
                    <circle cx="37" cy="18" r="1" fill="#FCA5A5"/>
                </svg>

                <h2 class="card-heading">¿Cómo te llamamos?</h2>
                <p class="card-subtext">Elige tu avatar y el nick que verán los demás.</p>

                <?php if ($error): ?>
                    <div class="error-alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="api/join_room.php" method="POST" class="º-form" novalidate>
                    <input type="hidden" name="is_host" value="<?= $esAnfitrion ? '1' : '0' ?>">

                    <!-- Selector visual de icono/avatar -->
                    <div class="avatar-picker-block">
                        <div class="avatar-header-row">
                            <span class="input-label">Elige tu avatar</span>
                            <span class="selected-avatar-tag">Seleccionado: <strong id="selected-avatar-preview">🎅</strong></span>
                        </div>

                        <div class="avatar-grid" role="radiogroup" aria-label="Elige tu avatar">
                            <?php 
                            $avatares = [
                                ['icon' => '🎅', 'label' => 'Papá Noel'],
                                ['icon' => '⛄', 'label' => 'Muñeco de nieve'],
                                ['icon' => '🦌', 'label' => 'Reno'],
                                ['icon' => '🧝', 'label' => 'Elfo'],
                                ['icon' => '🎨', 'label' => 'Paleta'],
                                ['icon' => '🖌️', 'label' => 'Pincel'],
                                ['icon' => '🦊', 'label' => 'Zorro'],
                                ['icon' => '🤖', 'label' => 'Robot']
                            ];
                            foreach ($avatares as $index => $av): ?>
                                <label class="avatar-option" title="<?= $av['label'] ?>">
                                    <input 
                                        type="radio" 
                                        name="avatar" 
                                        value="<?= $av['icon'] ?>" 
                                        <?= $index === 0 ? 'checked' : '' ?>
                                    >
                                    <span class="avatar-tile"><?= $av['icon'] ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Campo de Nickname -->
                    <label for="nick" class="input-label">Tu nick</label>
                    <div class="input-wrapper">
                        <span id="input-avatar-badge" class="input-avatar-badge" aria-hidden="true">🎅</span>
                        <input 
                            type="text" 
                            id="nick" 
                            name="nick" 
                            placeholder="Escribe tu nick..." 
                            maxlength="16" 
                            autocomplete="off" 
                            aria-describedby="nick-error"
                            autofocus
                        >
                        <span id="char-counter" class="char-counter">0/16</span>
                    </div>
                    <p id="nick-error" class="error-alert" role="alert" hidden></p>

                    <button type="submit" class="btn-enter">
                        <span>Entrar a la sala</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </button>
                </form>
            </section>
        </div>
    </main>

    <script>
        // Contador de caracteres en vivo
        const nickInput = document.getElementById('nick');
        const charCounter = document.getElementById('char-counter');
        const nickError = document.getElementById('nick-error');
        const nickForm = nickInput.closest('form');

        nickInput.addEventListener('input', () => {
            charCounter.textContent = `${nickInput.value.length}/16`;
            nickError.hidden = true;
            nickInput.removeAttribute('aria-invalid');
        });

        nickForm.addEventListener('submit', (event) => {
            const nick = nickInput.value.trim();
            if (nick.length < 2 || nick.length > 16) {
                event.preventDefault();
                nickError.textContent = nick.length === 0
                    ? 'Escribe tu nick para entrar a la sala.'
                    : 'El nick debe tener entre 2 y 16 caracteres.';
                nickError.hidden = false;
                nickInput.setAttribute('aria-invalid', 'true');
                nickInput.focus();
            }
        });

        // Actualizar vista previa del avatar seleccionado (arriba y dentro del input)
        const avatarRadios = document.querySelectorAll('input[name="avatar"]');
        const avatarPreviewEl = document.getElementById('selected-avatar-preview');
        const inputAvatarBadgeEl = document.getElementById('input-avatar-badge');

        avatarRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                if (radio.checked) {
                    avatarPreviewEl.textContent = radio.value;
                    inputAvatarBadgeEl.textContent = radio.value;
                }
            });
        });

        // Copos de nieve cayendo en el fondo
        const snowContainer = document.getElementById('snow-container');
        const totalFlakes = 32;

        for (let i = 0; i < totalFlakes; i++) {
            const flake = document.createElement('span');
            flake.className = 'snowflake';
            flake.textContent = i % 3 === 0 ? '❄' : '•';

            const size = (Math.random() * 10 + 8).toFixed(1);
            const left = (Math.random() * 100).toFixed(2);
            const duration = (Math.random() * 7 + 6).toFixed(2);
            const delay = (Math.random() * -12).toFixed(2);
            const opacity = (Math.random() * 0.55 + 0.25).toFixed(2);

            flake.style.left = `${left}%`;
            flake.style.fontSize = `${size}px`;
            flake.style.animationDuration = `${duration}s`;
            flake.style.animationDelay = `${delay}s`;
            flake.style.opacity = opacity;

            snowContainer.appendChild(flake);
        }
    </script>
</body>
</html>