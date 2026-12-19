// Stub game: cerita-interaktif (Segera Hadir)
// Fase berikutnya akan mengganti file ini dengan implementasi game penuh.

document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('game-root');
    if (!root) return;

    if (window.GameScore) {
        window.GameScore.setTimer('--:--');
        window.GameScore.setScore(0);
    }

    const btn = root.querySelector('[data-soon-notify]');
    if (btn) {
        btn.addEventListener('click', () => {
            btn.textContent = 'Siap dimainkan di fase berikutnya';
            btn.disabled = true;
            btn.classList.add('opacity-80');
        });
    }
});
