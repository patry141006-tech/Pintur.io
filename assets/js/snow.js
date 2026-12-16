(function () {
  const snowContainer = document.getElementById('snow-container');
  if (!snowContainer) return;

  for (let i = 0; i < 32; i++) {
    const flake = document.createElement('span');
    flake.className = 'snowflake';
    flake.textContent = i % 3 === 0 ? '❄' : '•';
    flake.style.left = `${(Math.random() * 100).toFixed(2)}%`;
    flake.style.fontSize = `${(Math.random() * 10 + 8).toFixed(1)}px`;
    flake.style.animationDuration = `${(Math.random() * 7 + 6).toFixed(2)}s`;
    flake.style.animationDelay = `${(Math.random() * -12).toFixed(2)}s`;
    flake.style.opacity = (Math.random() * 0.55 + 0.25).toFixed(2);
    snowContainer.appendChild(flake);
  }
})();
