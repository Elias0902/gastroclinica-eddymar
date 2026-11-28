// Binance P2P USDT/VES (CriptoYa) y BCV (DolarApi).
(() => {
    const series = [
        { key: 'binance', id: 'binance_value', url: 'https://criptoya.com/api/binancep2p/usdt/ves/5', cacheMs: 5 * 60 * 1000, source: 'CriptoYa', unit: 'Bs/USDT' },
        { key: 'oficial', id: 'dolar_value', url: 'https://ve.dolarapi.com/v1/dolares/oficial', cacheMs: 3 * 60 * 60 * 1000, source: 'DolarApi', unit: 'Bs/$' },
    ];
    const formatter = new Intl.NumberFormat('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    function readCache(seriesItem) {
        try {
            const saved = JSON.parse(localStorage.getItem('gastroclinica_tasa_' + seriesItem.key) || 'null');
            if (saved && Number.isFinite(saved.price) && saved.price > 0 && Date.now() - saved.fetchedAt < seriesItem.cacheMs) return saved;
        } catch {}
        return null;
    }

    function display(seriesItem, price, updatedAt) {
        const element = document.getElementById(seriesItem.id);
        if (!element) return;
        element.textContent = price === null ? 'N/D' : formatter.format(price) + ' ' + seriesItem.unit;
        element.title = price === null ? 'No se pudo consultar ' + seriesItem.source : 'Fuente: ' + seriesItem.source + (updatedAt ? ' · Actualización: ' + updatedAt : '');
    }

    async function loadSeries(seriesItem) {
        const cached = readCache(seriesItem);
        if (cached) {
            display(seriesItem, cached.price, cached.updatedAt);
            return;
        }
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 7000);
        try {
            const response = await fetch(seriesItem.url, { signal: controller.signal });
            if (!response.ok) throw new Error('HTTP ' + response.status);
            const data = await response.json();
            const price = Number(seriesItem.key === 'binance' ? data.ask : (data.promedio ?? data.precio));
            if (!Number.isFinite(price) || price <= 0) throw new Error('Cotización no válida');
            const updatedAt = seriesItem.key === 'binance' && Number(data.time) > 0
                ? new Date(Number(data.time) * 1000).toLocaleString('es-VE', { timeZone: 'America/Caracas' })
                : (typeof data.fechaActualizacion === 'string' ? data.fechaActualizacion : '');
            display(seriesItem, price, updatedAt);
            try { localStorage.setItem('gastroclinica_tasa_' + seriesItem.key, JSON.stringify({ price, updatedAt, fetchedAt: Date.now() })); } catch {}
        } catch {
            display(seriesItem, null, '');
        } finally {
            clearTimeout(timeout);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        series.forEach(loadSeries);
    });
})();
