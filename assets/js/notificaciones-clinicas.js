(() => {
    async function refresh() {
        try {
            const response = await fetch('index.php?url=notificaciones_clinica&action=resumen', { credentials: 'same-origin', cache: 'no-store' });
            if (!response.ok) return;
            const data = await response.json();
            const badge = document.getElementById('clinic-notification-count');
            const preview = document.getElementById('clinic-notification-preview');
            if (badge) badge.textContent = Number(data.no_leidas) > 0 ? String(data.no_leidas) : '';
            if (preview) preview.textContent = data.recientes?.[0]?.titulo || 'No hay avisos recientes.';
        } catch (_) {}
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', refresh, { once: true }); else refresh();
    setInterval(refresh, 60000);
})();
