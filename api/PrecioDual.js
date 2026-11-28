// Formato único para importes USD y su equivalente BCV.
(function (root) {
    'use strict';
    const locale = new Intl.NumberFormat('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const usdLocale = new Intl.NumberFormat('es-VE', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
    const storageKey = 'gastroclinica_moneda_visual';
    let monedaVisual = 'USD';
    try { monedaVisual = root.localStorage?.getItem(storageKey) === 'VES' ? 'VES' : 'USD'; } catch (_) {}
    function valid(value, allowZero = true) {
        const number = Number(value);
        return value !== null && value !== '' && Number.isFinite(number) && (allowZero ? number >= 0 : number > 0) ? number : null;
    }
    function convertir(montoUsd, tasaBcv) {
        const usd = valid(montoUsd);
        const tasa = valid(tasaBcv, false);
        if (usd === null || tasa === null) return null;
        return Math.round((usd * tasa + Number.EPSILON) * 100) / 100;
    }
    function formatearPrecioDual(montoUsd, tasaBcv) {
        const usd = valid(montoUsd);
        if (usd === null) return 'Importe no disponible';
        const precio = locale.format(usd) + ' USD';
        const tasa = valid(tasaBcv, false);
        if (tasa === null) return precio + ' · tasa no disponible';
        return precio + ' = ' + locale.format(usd) + ' × ' + locale.format(tasa) + ' Bs/$ = ' + locale.format(convertir(usd, tasa)) + ' Bs';
    }
    function formatearPrecio(montoUsd, tasaBcv, moneda = 'USD') {
        const usd = valid(montoUsd);
        if (usd === null) return 'Importe no disponible';
        if (moneda !== 'VES') return usdLocale.format(usd) + ' USD';
        const convertido = convertir(usd, tasaBcv);
        return convertido === null ? usdLocale.format(usd) + ' USD · tasa no disponible' : locale.format(convertido) + ' Bs';
    }
    function sumarUsd(montos) { return montos.reduce((total, monto) => total + (valid(monto) ?? 0), 0); }
    function cambiarMoneda(moneda) {
        monedaVisual = moneda === 'VES' ? 'VES' : 'USD';
        try { root.localStorage?.setItem(storageKey, monedaVisual); } catch (_) {}
        render();
    }
    function render() {
        if (!root.document) return;
        const snapshot = root.GastroTasaBCV?.getSnapshot() ?? {};
        root.document.querySelectorAll('[data-precio-usd]').forEach(element => {
            element.textContent = formatearPrecio(element.dataset.precioUsd, snapshot.tasa_bcv ?? null, monedaVisual);
            element.title = snapshot.desactualizada && monedaVisual === 'VES' ? 'Se usa la última tasa BCV conocida' : '';
        });
        root.document.querySelectorAll('[data-moneda-visual]').forEach(button => {
            const activo = button.dataset.monedaVisual === monedaVisual;
            button.setAttribute('aria-pressed', String(activo));
            button.classList.toggle('is-active', activo);
        });
    }
    const api = { convertir, formatearPrecioDual, formatearPrecio, sumarUsd, cambiarMoneda, render };
    root.PrecioDual = api;
    if (typeof module !== 'undefined' && module.exports) module.exports = api;
    if (root.document) {
        root.document.addEventListener('click', event => {
            const button = event.target.closest?.('[data-moneda-visual]');
            if (button) cambiarMoneda(button.dataset.monedaVisual);
        });
        if (root.document.readyState === 'loading') root.document.addEventListener('DOMContentLoaded', render, { once: true }); else render();
        root.addEventListener('gastro:bcv', render);
    }
})(typeof window !== 'undefined' ? window : globalThis);
