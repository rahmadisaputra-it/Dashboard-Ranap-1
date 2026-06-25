export function initClock() {
    const el = document.getElementById('topbar-clock');
    if (!el) return;

    const update = () => {
        el.textContent = new Date().toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
        });
    };

    update();
    setInterval(update, 1000);
}
