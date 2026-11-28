// Tasa BCV compartida; Binance se presenta solo como referencia.
(() => {
    const listeners = new Set();
    const cacheKey = 'gastroclinica_bcv';
    const formatter = new Intl.NumberFormat('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    let state = { tasa_bcv: null, fecha_actualizacion: null, fuente: 'DolarApi / BCV', desactualizada: false };
    function publish(next) {
        state = { ...state, ...next };
        listeners.forEach(listener => listener(state));
        window.dispatchEvent(new CustomEvent('gastro:bcv', { detail: state }));
        const element = document.getElementById('dolar_value');
        if (element) {
            element.textContent = state.tasa_bcv ? formatter.format(state.tasa_bcv) + ' Bs/$' : 'N/D';
            element.title = state.desactualizada ? 'Última tasa conocida; la fuente no respondió' : 'Tasa BCV actualizada';
        }
    }
    try {
        const saved = JSON.parse(localStorage.getItem(cacheKey) || 'null');
        if (Number(saved?.tasa_bcv) > 0) publish({ ...saved, desactualizada: true });
    } catch (_) {}
    async function refresh() {
        try {
            const response = await fetch('https://ve.dolarapi.com/v1/dolares/oficial', { cache: 'no-store' });
            if (!response.ok) throw new Error('BCV no disponible');
            const data = await response.json();
            const tasa = Number(data.promedio ?? data.precio);
            if (!Number.isFinite(tasa) || tasa <= 0) throw new Error('Tasa inválida');
            const next = { tasa_bcv: tasa, fecha_actualizacion: data.fechaActualizacion ?? new Date().toISOString(), fuente: 'DolarApi / BCV', desactualizada: false };
            try { localStorage.setItem(cacheKey, JSON.stringify(next)); } catch (_) {}
            publish(next);
        } catch (_) { publish({ desactualizada: true }); }
    }
    window.GastroTasaBCV = { getSnapshot: () => ({ ...state }), subscribe(listener) { listeners.add(listener); listener(state); return () => listeners.delete(listener); }, refresh };
    async function loadBinance() {
        const element = document.getElementById('binance_value');
        if (!element) return;
        try {
            const response = await fetch('https://criptoya.com/api/binancep2p/usdt/ves/5');
            if (!response.ok) throw new Error('Binance no disponible');
            const data = await response.json();
            const value = Number(data.ask);
            if (!Number.isFinite(value) || value <= 0) throw new Error('Precio inválido');
            element.textContent = formatter.format(value) + ' Bs/USDT';
        } catch (_) { element.textContent = 'N/D'; }
    }
    function start() { publish({}); refresh(); loadBinance(); setInterval(refresh, 30 * 60 * 1000); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true }); else start();
})();
