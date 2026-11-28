/**
 * dashboard_reportes.js
 * Funciones de reporte del Dashboard — Larense C.A. Natys
 *
 * Dependencias globales esperadas:
 *   - Swal        (SweetAlert2)
 *   - Chart       (Chart.js)
 *   - html2canvas (ya cargado en dashboardView.php)
 *   - jsPDF       (window.jspdf.jsPDF)
 *   - _dashData   (objeto con datos PHP serializados)
 *   - _meses      (array con nombres de meses abreviados)
 *
 * Todas las funciones son globales (sin módulos ni IIFE).
 * Layout: gráfico izquierda (col-6) + tabla derecha (col-6), sin scroll vertical.
 */

// ─── Inyección de estilos ────────────────────────────────────────────────────
(function() {
    var s = document.createElement('style');
    s.textContent = [
        /* Popup tamaño adaptable, sin scroll horizontal */
        '.swal-report-popup { max-height: 92vh !important; overflow-y: auto !important; overflow-x: hidden !important; }',
        '.swal-report-popup .swal2-html-container { overflow-y: visible; overflow-x: hidden; padding: 4px 12px; }',
        '.swal-report-popup .row { margin:0; flex-wrap:nowrap; }',
        '.swal-report-popup .col-6 { width:50%; padding:0 4px; }',

        /* Dark mode: Kaiadmin usa body[data-background-color="dark"] o body.dark-mode */
        'body.dark-mode .swal-report-popup, body[data-background-color="dark"] .swal-report-popup { background: #1a2035 !important; color: #ccc !important; }',
        'body.dark-mode .swal-report-popup .swal2-title, body[data-background-color="dark"] .swal-report-popup .swal2-title { color: #fff !important; }',
        'body.dark-mode .swal-report-popup .swal2-close, body[data-background-color="dark"] .swal-report-popup .swal2-close { color: #aaa !important; }',
        'body.dark-mode .swal-report-popup .swal2-html-container, body[data-background-color="dark"] .swal-report-popup .swal2-html-container { color: #ccc !important; }',
        'body.dark-mode .swal-report-popup .table, body[data-background-color="dark"] .swal-report-popup .table { color: #ccc !important; --bs-table-bg: transparent; }',
        'body.dark-mode .swal-report-popup .rpt-chart-box, body[data-background-color="dark"] .swal-report-popup .rpt-chart-box { background: #1a2035 !important; }',
        'body.dark-mode .swal-report-popup .rpt-scroll-box, body[data-background-color="dark"] .swal-report-popup .rpt-scroll-box { background: transparent !important; }',
        'body.dark-mode .swal-report-popup thead tr, body[data-background-color="dark"] .swal-report-popup thead tr { background: #1a2035 !important; color: #fff !important; }',
        'body.dark-mode .swal-report-popup .rpt-tfoot td, body[data-background-color="dark"] .swal-report-popup .rpt-tfoot td { background: #1a2035 !important; color: #aaa !important; border-top-color: rgba(255,255,255,0.15) !important; }',
        'body.dark-mode .swal-report-popup .rpt-table td, body[data-background-color="dark"] .swal-report-popup .rpt-table td { border-bottom-color: rgba(255,255,255,0.06); }',
        'body.dark-mode .swal-report-popup .text-muted, body[data-background-color="dark"] .swal-report-popup .text-muted { color: #888 !important; }',
        'body.dark-mode .swal-report-popup .rpt-export-bar, body[data-background-color="dark"] .swal-report-popup .rpt-export-bar { background: rgba(255,255,255,0.05) !important; border-top-color: rgba(255,255,255,0.1) !important; }',
        'body.dark-mode .swal2-backdrop-show, body[data-background-color="dark"] .swal2-backdrop-show { background: rgba(0,0,0,0.7) !important; }',
        /* Canvas y contenedor transparentes en dark mode para que no tape el fondo */
        'body.dark-mode .swal-report-popup .rpt-chart-box canvas, body[data-background-color="dark"] .swal-report-popup canvas { background: transparent !important; }',

        /* Tabla minimal style */
        '.rpt-table th { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.04em; font-weight: 600; padding: 5px 7px; border: none; white-space: nowrap; }',
        '.rpt-table td { font-size: 0.82rem; padding: 5px 7px; border: none; border-bottom: 1px solid rgba(0,0,0,0.06); }',
        '.rpt-tfoot td, .rpt-tfoot th { font-weight: 700; border-top: 2px solid rgba(0,0,0,0.1) !important; background: transparent !important; border-bottom: none !important; }',

        /* Export bar al pie */
        '.rpt-export-bar { display:flex; justify-content:flex-end; gap:8px; padding: 8px 0 0 0; margin-top: 8px; border-top: 1px solid rgba(0,0,0,0.08); }',
        '.rpt-btn-pdf { font-size:0.78rem; padding:4px 12px; color:#fff; background:#cc1d1d; border:none; border-radius:4px; cursor:pointer; }',
        '.rpt-btn-pdf:hover { background:#a81717; }'
    ].join('\n');
    document.head.appendChild(s);
})();

// ─── Variable compartida para destruir chart anterior ───────────────────────
var _reportChart = null;

/**
 * Destruye el chart guardado en _reportChart si existe.
 */
function _destroyReportChart() {
    if (_reportChart) {
        try { _reportChart.destroy(); } catch (e) {}
        _reportChart = null;
    }
}

// ─── Paleta de colores ───────────────────────────────────────────────────────
var _COLORS = {
    rojo:      '#cc1d1d',
    azul:      '#17a2b8',
    verde:     '#28a745',
    amarillo:  '#ffc107',
    morado:    '#6f42c1',
    naranja:   '#fd7e14',
    gris:      '#6c757d',
    danger:    '#dc3545',
    success:   '#28a745',
    info:      '#17a2b8',
    warning:   '#ffc107',
    secondary: '#6c757d'
};

/** Detecta si el tema activo es oscuro (Kaiadmin). */
function _isDark() {
    return document.body.getAttribute('data-background-color') === 'dark';
}

/**
 * Parchea los defaults globales de Chart.js para modo oscuro.
 * Llamar ANTES de cada new Chart(...).
 */
function _patchChartDefaults() {
    if (typeof Chart === 'undefined') return;
    if (_isDark()) {
        Chart.defaults.color          = '#bbb';
        Chart.defaults.borderColor    = 'rgba(255,255,255,0.1)';
        // Forzar fondo del canvas transparente via beforeDraw
        Chart.register({
            id: 'darkCanvasBg',
            beforeDraw: function(chart) {
                var ctx = chart.ctx;
                ctx.save();
                ctx.globalCompositeOperation = 'destination-over';
                ctx.fillStyle = 'transparent';
                ctx.fillRect(0, 0, chart.width, chart.height);
                ctx.restore();
            }
        });
    } else {
        Chart.defaults.color          = '#666';
        Chart.defaults.borderColor    = 'rgba(0,0,0,0.1)';
        try { Chart.unregister({ id: 'darkCanvasBg' }); } catch(e) {}
    }
}

/** Restaura los defaults de Chart.js al cerrar el popup. */
function _resetChartDefaults() {
    if (typeof Chart === 'undefined') return;
    Chart.defaults.color       = '#666';
    Chart.defaults.borderColor = 'rgba(0,0,0,0.1)';
}

/**
 * Color por nombre de rol.
 */
function _colorPorRol(rol) {
    var r = (rol || '').toLowerCase();
    if (r.includes('admin') || r.includes('super')) return _COLORS.danger;
    if (r.includes('vendedor'))                       return _COLORS.success;
    if (r.includes('repartidor'))                     return _COLORS.info;
    return _COLORS.secondary;
}

// ─── Export PDF ──────────────────────────────────────────────────────────────
/**
 * Captura el .swal2-html-container del popup activo y genera un PDF A4
 * con header corporativo rojo, igual al módulo de reportes estadísticos.
 * @param {string} titulo    - título del reporte
 * @param {string} subtitulo - subtítulo / fecha descriptiva
 */
async function _exportarReportePDF(titulo, subtitulo) {
    var btn = document.getElementById('btnRptPDF');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>PDF...'; }

    try {
        var container = document.querySelector('.swal-report-popup .swal2-html-container');
        if (!container) throw new Error('Contenedor no encontrado');

        await new Promise(function(r) { setTimeout(r, 300); });

        var tempDiv = document.createElement('div');
        tempDiv.style.cssText = 'position:absolute;top:-9999px;left:-9999px;background:#fff;width:210mm;font-family:Arial,sans-serif;';

        /* Header corporativo */
        tempDiv.innerHTML =
            '<div style="background:linear-gradient(135deg,#cc1d1d,#8b1515);color:white;padding:15px 20px;display:flex;justify-content:space-between;align-items:center;">' +
                '<div style="display:flex;align-items:center;gap:14px;">' +
                    '<div style="font-size:28px;font-weight:900;">N</div>' +
                    '<div>' +
                        '<div style="font-size:17px;font-weight:bold;">La Larense de Alimentos C.A.</div>' +
                        '<div style="font-size:11px;opacity:.85;">Natys · Sistema de Gestión</div>' +
                    '</div>' +
                '</div>' +
                '<div style="text-align:right;font-size:10px;opacity:.9;">' +
                    '<div>RIF: J-12345678-0</div>' +
                    '<div>Barquisimeto, Estado Lara</div>' +
                '</div>' +
            '</div>' +
            '<div style="text-align:center;padding:16px 20px 8px;">' +
                '<h2 style="color:#2c3e50;font-size:18px;margin:0 0 4px;">' + (titulo || 'Reporte Dashboard') + '</h2>' +
                '<p style="color:#7f8c8d;font-size:11px;margin:0;">' + (subtitulo || new Date().toLocaleDateString('es-VE', { year: 'numeric', month: 'long', day: 'numeric' })) + '</p>' +
                '<div style="width:40px;height:3px;background:#cc1d1d;margin:8px auto 0;"></div>' +
            '</div>';

        /* Clonar contenido — convertir canvas a img */
        var clone = container.cloneNode(true);
        var exportBar = clone.querySelector('.rpt-export-bar');
        if (exportBar) exportBar.style.display = 'none';

        var canvases     = container.querySelectorAll('canvas');
        var cloneCanvases = clone.querySelectorAll('canvas');
        for (var i = 0; i < canvases.length; i++) {
            if (canvases[i].width > 0) {
                var imgData = canvases[i].toDataURL('image/png');
                var img     = document.createElement('img');
                img.src     = imgData;
                img.style.cssText = 'width:100%;height:auto;display:block;';
                if (cloneCanvases[i] && cloneCanvases[i].parentNode) {
                    cloneCanvases[i].parentNode.replaceChild(img, cloneCanvases[i]);
                }
            }
        }
        clone.style.padding = '0 20px 16px';
        tempDiv.appendChild(clone);

        /* Footer */
        var footer = document.createElement('div');
        footer.style.cssText = 'margin-top:20px;padding:8px 20px;background:#f8f9fa;border-top:2px solid #cc1d1d;font-size:9px;color:#888;display:flex;justify-content:space-between;';
        footer.innerHTML = '<span>Generado: ' + new Date().toLocaleString() + '</span><span>La Larense de Alimentos C.A. — Natys</span><span>Documento confidencial</span>';
        tempDiv.appendChild(footer);

        document.body.appendChild(tempDiv);
        await new Promise(function(r) { setTimeout(r, 400); });

        var canvas = await html2canvas(tempDiv, { scale: 2, backgroundColor: '#ffffff', logging: false, useCORS: true });
        document.body.removeChild(tempDiv);

        var imgD  = canvas.toDataURL('image/png');
        var jspdf = window.jspdf;
        var pdf   = new jspdf.jsPDF({ orientation: 'p', unit: 'mm', format: 'a4' });
        var pW    = 190;
        var pH    = (canvas.height * pW) / canvas.width;
        var pageH = 277;
        var y     = 10;
        var rem   = pH;
        pdf.addImage(imgD, 'PNG', 10, y, pW, pH);
        rem -= pageH;
        while (rem > 0) {
            pdf.addPage();
            y = 10 - (pH - rem);
            pdf.addImage(imgD, 'PNG', 10, y, pW, pH);
            rem -= pageH;
        }
        pdf.save('dashboard_' + titulo.toLowerCase().replace(/\s+/g, '_') + '_' + new Date().toISOString().slice(0, 10) + '.pdf');

        /* Toast éxito */
        var toast = document.createElement('div');
        toast.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;padding:10px 18px;border-radius:8px;font-size:13px;background:#d4edda;color:#155724;border-left:4px solid #28a745;box-shadow:0 4px 12px rgba(0,0,0,.15);';
        toast.innerHTML = '<i class="fas fa-check-circle me-2"></i>PDF generado correctamente';
        document.body.appendChild(toast);
        setTimeout(function() { if (toast.parentNode) toast.remove(); }, 3000);

    } catch (err) {
        console.error('Error PDF:', err);
        alert('Error al generar PDF: ' + err.message);
    } finally {
        if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fas fa-file-pdf me-1"></i>Exportar PDF'; }
    }
}

// ─── Barra de export HTML ────────────────────────────────────────────────────
function _exportBarHTML() {
    return '<div class="rpt-export-bar">' +
        '<button id="btnRptPDF" class="rpt-btn-pdf"><i class="fas fa-file-pdf me-1"></i>Exportar PDF</button>' +
    '</div>';
}

// ════════════════════════════════════════════════════════════════════════════
// 1. reporteUsuariosOnline
//    Doughnut chart (izq) + tabla por rol (der).
// ════════════════════════════════════════════════════════════════════════════
function reporteUsuariosOnline() {
    var data = (typeof _dashData !== 'undefined' && _dashData.usuariosPorRol) ? _dashData.usuariosPorRol : [];

    if (!data || data.length === 0) {
        Swal.fire({ icon: 'info', title: 'Sin datos', text: 'No hay información de roles de usuarios disponible.', confirmButtonColor: _COLORS.rojo });
        return;
    }

    var labels  = data.map(function(r) { return r.rol; });
    var valores = data.map(function(r) { return parseInt(r.total) || 0; });
    var colores = data.map(function(r) { return _colorPorRol(r.rol); });
    var total   = valores.reduce(function(a, b) { return a + b; }, 0) || 1;

    var filas = data.map(function(r, i) {
        var pct = ((valores[i] / total) * 100).toFixed(1);
        return '<tr>' +
            '<td><span class="badge" style="background:' + colores[i] + '">' + r.rol + '</span></td>' +
            '<td class="text-end fw-bold">' + valores[i] + '</td>' +
            '<td class="text-end">' + pct + '%</td>' +
            '</tr>';
    }).join('');

    var tablaHTML =
        '<table class="table table-sm rpt-table mb-0">' +
            '<thead><tr style="border-bottom:2px solid #cc1d1d;position:sticky;top:0;background:#fff;">' +
                '<th>Rol</th><th class="text-end">Cantidad</th><th class="text-end">%</th>' +
            '</tr></thead>' +
            '<tbody>' + filas + '</tbody>' +
            '<tfoot><tr class="rpt-tfoot">' +
                '<td>Total</td><td class="text-end">' + total + '</td><td class="text-end">100%</td>' +
            '</tr></tfoot>' +
        '</table>';

    Swal.fire({
        title: '<i class="fas fa-users-cog me-2" style="color:' + _COLORS.rojo + '"></i>Distribución de Usuarios por Rol',
        html:
            '<div class="row g-2 align-items-start">' +
                '<div class="col-6">' +
                    '<div class="rpt-chart-box" style="background:#f8f9fa;border-radius:8px;padding:10px;height:270px;">' +
                        '<canvas id="chartUsuariosRol" style="height:100%;"></canvas>' +
                    '</div>' +
                '</div>' +
                '<div class="col-6">' +
                    '<div class="rpt-scroll-box" style="height:270px;overflow-y:auto;">' +
                        tablaHTML +
                    '</div>' +
                '</div>' +
            '</div>' +
            _exportBarHTML(),
        width: 720,
        scrollbarPadding: false,
        customClass: { popup: 'swal-report-popup' },
        showConfirmButton: false,
        showCloseButton: true,
        didOpen: function() {
            _patchChartDefaults();
            _destroyReportChart();
            var canvas = document.getElementById('chartUsuariosRol');
            if (!canvas) return;

            _reportChart = new Chart(canvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: valores,
                        backgroundColor: colores,
                        borderColor: '#fff',
                        borderWidth: 2,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 10 } },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    var pct = ((ctx.parsed / total) * 100).toFixed(1);
                                    return ' ' + ctx.label + ': ' + ctx.parsed + ' (' + pct + '%)';
                                }
                            }
                        }
                    },
                    cutout: '55%'
                }
            });

            document.getElementById('btnRptPDF').onclick = function() {
                _exportarReportePDF('Usuarios por Rol', 'Distribución de usuarios según rol en el sistema');
            };
        },
        willClose: function() { _destroyReportChart(); _resetChartDefaults(); }
    });
}

// ════════════════════════════════════════════════════════════════════════════
// 2. reporteEstadisticasUsuarios
//    Line chart pedidos/mes (izq) + tabla con diferencia mensual (der).
// ════════════════════════════════════════════════════════════════════════════
function reporteEstadisticasUsuarios() {
    var meses      = (typeof _meses !== 'undefined') ? _meses : ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
    var rawPedidos = (typeof _dashData !== 'undefined' && _dashData.pedidosPorMes) ? _dashData.pedidosPorMes : [];

    var valores = [];
    for (var i = 0; i < 12; i++) { valores.push(parseInt(rawPedidos[i]) || 0); }

    var maxVal     = Math.max.apply(null, valores);
    var maxIdx     = valores.indexOf(maxVal);
    var totalAnual = valores.reduce(function(a, b) { return a + b; }, 0);

    var filas = meses.map(function(mes, i) {
        var v    = valores[i];
        var prev = i > 0 ? valores[i - 1] : null;
        var diff = '<span class="text-muted">—</span>';
        if (prev !== null) {
            var delta = v - prev;
            if (delta > 0)      diff = '<span class="text-success">↑+' + delta + '</span>';
            else if (delta < 0) diff = '<span class="text-danger">↓' + delta + '</span>';
        }
        var rowStyle = (i === maxIdx) ? 'background:#fff3cd;font-weight:600;' : '';
        return '<tr style="' + rowStyle + '">' +
            '<td>' + mes + (i === maxIdx ? ' <span class="badge bg-warning text-dark" style="font-size:0.65rem;">Pico</span>' : '') + '</td>' +
            '<td class="text-end">' + v + '</td>' +
            '<td class="text-end">' + diff + '</td>' +
            '</tr>';
    }).join('');

    var tablaHTML =
        '<table class="table table-sm rpt-table mb-0">' +
            '<thead><tr style="border-bottom:2px solid #cc1d1d;position:sticky;top:0;background:#fff;">' +
                '<th>Mes</th><th class="text-end">Pedidos</th><th class="text-end">Dif.</th>' +
            '</tr></thead>' +
            '<tbody>' + filas + '</tbody>' +
            '<tfoot><tr class="rpt-tfoot">' +
                '<td>Total</td><td class="text-end">' + totalAnual + '</td><td></td>' +
            '</tr></tfoot>' +
        '</table>';

    Swal.fire({
        title: '<i class="fas fa-chart-line me-2" style="color:' + _COLORS.rojo + '"></i>Pedidos Mensuales',
        html:
            '<div class="row g-2 align-items-start">' +
                '<div class="col-6">' +
                    '<div class="rpt-chart-box" style="background:#f8f9fa;border-radius:8px;padding:10px;height:270px;">' +
                        '<canvas id="chartPedidosMes" style="height:100%;"></canvas>' +
                    '</div>' +
                '</div>' +
                '<div class="col-6">' +
                    '<div class="rpt-scroll-box" style="height:270px;overflow-y:auto;">' +
                        tablaHTML +
                    '</div>' +
                '</div>' +
            '</div>' +
            _exportBarHTML(),
        width: 720,
        scrollbarPadding: false,
        customClass: { popup: 'swal-report-popup' },
        showConfirmButton: false,
        showCloseButton: true,
        didOpen: function() {
            _patchChartDefaults();
            _destroyReportChart();
            var canvas = document.getElementById('chartPedidosMes');
            if (!canvas) return;

            var ptColors = valores.map(function(v, i) {
                return i === maxIdx ? _COLORS.rojo : 'rgba(204,29,29,0.6)';
            });

            _reportChart = new Chart(canvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: meses,
                    datasets: [{
                        label: 'Pedidos',
                        data: valores,
                        borderColor: _COLORS.rojo,
                        backgroundColor: 'rgba(204,29,29,0.1)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: ptColors,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { mode: 'index', intersect: false }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, color: '#888' }, grid: { color: 'rgba(0,0,0,0.05)' } },
                        x: { ticks: { color: '#888' }, grid: { display: false } }
                    }
                }
            });

            document.getElementById('btnRptPDF').onclick = function() {
                _exportarReportePDF('Pedidos Mensuales', 'Distribución de pedidos por mes del año en curso');
            };
        },
        willClose: function() { _destroyReportChart(); _resetChartDefaults(); }
    });
}

// ════════════════════════════════════════════════════════════════════════════
// 3. reporteCategoriasClientes
//    Horizontal bar (izq) + tabla categorías (der).
// ════════════════════════════════════════════════════════════════════════════
function reporteCategoriasClientes() {
    var data = (typeof _dashData !== 'undefined' && _dashData.categoriasClientes) ? _dashData.categoriasClientes : [];

    if (!data || data.length === 0) {
        Swal.fire({
            title: '<i class="fas fa-tags me-2" style="color:' + _COLORS.rojo + '"></i>Categorías de Clientes',
            html: '<div class="alert alert-info mt-3"><i class="fas fa-info-circle me-2"></i>Sin categorías registradas</div>',
            width: 500, showConfirmButton: false, showCloseButton: true
        });
        return;
    }

    var labels  = data.map(function(c) { return c.categoria; });
    var valores = data.map(function(c) { return parseInt(c.total_clientes) || 0; });
    var colores = data.map(function(c) {
        return (c.color_config && c.color_config.bg) ? c.color_config.bg : _COLORS.rojo;
    });
    var total = valores.reduce(function(a, b) { return a + b; }, 0) || 1;

    var filas = data.map(function(c, i) {
        var pct       = ((valores[i] / total) * 100).toFixed(1);
        var textColor = (labels[i].toLowerCase() === 'oro') ? '#000' : '#fff';
        return '<tr>' +
            '<td><span class="badge" style="background:' + colores[i] + ';color:' + textColor + '">' + labels[i] + '</span></td>' +
            '<td class="text-end fw-bold">' + valores[i] + '</td>' +
            '<td class="text-end">' + pct + '%</td>' +
            '</tr>';
    }).join('');

    var tablaHTML =
        '<table class="table table-sm rpt-table mb-0">' +
            '<thead><tr style="border-bottom:2px solid #cc1d1d;position:sticky;top:0;background:#fff;">' +
                '<th>Categoría</th><th class="text-end">Clientes</th><th class="text-end">%</th>' +
            '</tr></thead>' +
            '<tbody>' + filas + '</tbody>' +
            '<tfoot><tr class="rpt-tfoot">' +
                '<td>Total</td><td class="text-end">' + total + '</td><td class="text-end">100%</td>' +
            '</tr></tfoot>' +
        '</table>';

    Swal.fire({
        title: '<i class="fas fa-tags me-2" style="color:' + _COLORS.rojo + '"></i>Categorías de Clientes',
        html:
            '<div class="row g-2 align-items-start">' +
                '<div class="col-6">' +
                    '<div class="rpt-chart-box" style="background:#f8f9fa;border-radius:8px;padding:10px;height:270px;">' +
                        '<canvas id="chartCatClientes" style="height:100%;"></canvas>' +
                    '</div>' +
                '</div>' +
                '<div class="col-6">' +
                    '<div class="rpt-scroll-box" style="height:270px;overflow-y:auto;">' +
                        tablaHTML +
                    '</div>' +
                '</div>' +
            '</div>' +
            _exportBarHTML(),
        width: 720,
        scrollbarPadding: false,
        customClass: { popup: 'swal-report-popup' },
        showConfirmButton: false,
        showCloseButton: true,
        didOpen: function() {
            _patchChartDefaults();
            _destroyReportChart();
            var canvas = document.getElementById('chartCatClientes');
            if (!canvas) return;

            _reportChart = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Clientes',
                        data: valores,
                        backgroundColor: colores,
                        borderColor: colores,
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    var pct = ((ctx.parsed.x / total) * 100).toFixed(1);
                                    return ' ' + ctx.parsed.x + ' clientes (' + pct + '%)';
                                }
                            }
                        }
                    },
                    scales: {
                        x: { beginAtZero: true, ticks: { stepSize: 1, color: '#888' }, grid: { color: 'rgba(0,0,0,0.05)' } },
                        y: { ticks: { color: '#555' }, grid: { display: false } }
                    }
                }
            });

            document.getElementById('btnRptPDF').onclick = function() {
                _exportarReportePDF('Categorías de Clientes', 'Distribución de clientes por categoría');
            };
        },
        willClose: function() { _destroyReportChart(); _resetChartDefaults(); }
    });
}

// ════════════════════════════════════════════════════════════════════════════
// 4. reporteGalletaMasVendida
//    Doughnut producto top (izq) + tarjeta de métricas (der).
// ════════════════════════════════════════════════════════════════════════════
function reporteGalletaMasVendida() {
    var g = (typeof _dashData !== 'undefined' && _dashData.galletaTop) ? _dashData.galletaTop : null;

    if (!g || !g.nombre) {
        Swal.fire({ icon: 'info', title: 'Sin datos', text: 'No hay información del producto más vendido.', confirmButtonColor: _COLORS.rojo });
        return;
    }

    var unidades  = parseInt(g.unidades) || 0;
    var ingresos  = parseFloat(g.ingresos) || 0;
    var variacion = g.variacion || '+0%';
    var varNum    = parseFloat(variacion) || 0;
    var varClass  = varNum >= 0 ? 'success' : 'danger';
    var varIcon   = varNum >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';

    var metricasHTML =
        '<div style="height:270px;overflow-y:auto;display:flex;flex-direction:column;justify-content:center;">' +
            '<div style="background:#fff8f8;border-left:4px solid #cc1d1d;border-radius:6px;padding:14px 12px;">' +
                '<h6 class="fw-bold mb-1" style="font-size:0.95rem;">' + (g.nombre || '—') + '</h6>' +
                '<p class="text-muted mb-3" style="font-size:0.78rem;">' + (g.categoria || '—') + '</p>' +
                '<div class="row text-center g-1">' +
                    '<div class="col-4">' +
                        '<div class="fw-bold text-success" style="font-size:1.1rem;">' + unidades.toLocaleString() + '</div>' +
                        '<small class="text-muted">Unidades</small>' +
                    '</div>' +
                    '<div class="col-4">' +
                        '<div class="fw-bold text-primary" style="font-size:1.1rem;">$' + ingresos.toFixed(2) + '</div>' +
                        '<small class="text-muted">Ingresos</small>' +
                    '</div>' +
                    '<div class="col-4">' +
                        '<div class="fw-bold text-' + varClass + '" style="font-size:1.1rem;">' +
                            '<i class="fas ' + varIcon + ' me-1"></i>' + variacion +
                        '</div>' +
                        '<small class="text-muted">vs mes ant.</small>' +
                    '</div>' +
                '</div>' +
            '</div>' +
        '</div>';

    Swal.fire({
        title: '<i class="fas fa-cookie-bite me-2" style="color:' + _COLORS.rojo + '"></i>Producto Más Vendido',
        html:
            '<div class="row g-2 align-items-start">' +
                '<div class="col-6">' +
                    '<div class="rpt-chart-box" style="background:#f8f9fa;border-radius:8px;padding:10px;height:270px;">' +
                        '<canvas id="chartGalletaTop" style="height:100%;"></canvas>' +
                    '</div>' +
                '</div>' +
                '<div class="col-6">' +
                    metricasHTML +
                '</div>' +
            '</div>' +
            _exportBarHTML(),
        width: 720,
        scrollbarPadding: false,
        customClass: { popup: 'swal-report-popup' },
        showConfirmButton: false,
        showCloseButton: true,
        didOpen: function() {
            _patchChartDefaults();
            _destroyReportChart();
            var canvas = document.getElementById('chartGalletaTop');
            if (!canvas) return;

            var resto = Math.max(unidades * 0.4, 1);
            _reportChart = new Chart(canvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: [g.nombre, 'Otros productos'],
                    datasets: [{
                        data: [unidades, resto],
                        backgroundColor: [_COLORS.rojo, '#e8e8e8'],
                        borderColor: ['#fff', '#fff'],
                        borderWidth: 2,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 10 } },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) { return ' ' + ctx.label + ': ' + ctx.parsed + ' uds'; }
                            }
                        }
                    }
                }
            });

            document.getElementById('btnRptPDF').onclick = function() {
                _exportarReportePDF('Producto Más Vendido', 'Análisis del producto líder en ventas');
            };
        },
        willClose: function() { _destroyReportChart(); _resetChartDefaults(); }
    });
}

// ════════════════════════════════════════════════════════════════════════════
// 5. reporteRolesPermisos
//    Horizontal bar roles (izq) + tabla roles/permisos (der).
// ════════════════════════════════════════════════════════════════════════════
function reporteRolesPermisos() {
    var rolesData = (typeof _dashData !== 'undefined' && _dashData.usuariosPorRol) ? _dashData.usuariosPorRol : [];

    var rolesDefinicion = [
        { rol: 'Administrador', permisos: 'Control Total',       icono: 'fa-user-shield',   color: _COLORS.danger  },
        { rol: 'Superusuario',  permisos: 'Sistema',             icono: 'fa-crown',         color: _COLORS.rojo    },
        { rol: 'Vendedor',      permisos: 'Ventas y Pagos',      icono: 'fa-shopping-cart', color: _COLORS.success },
        { rol: 'Repartidor',    permisos: 'Entregas',            icono: 'fa-truck',         color: _COLORS.info    }
    ];

    var rolCantidades = {};
    rolesData.forEach(function(r) { rolCantidades[r.rol.toLowerCase()] = parseInt(r.total) || 0; });

    var labels  = rolesDefinicion.map(function(r) { return r.rol; });
    var valores = rolesDefinicion.map(function(r) {
        var key = r.rol.toLowerCase();
        var found = 0;
        Object.keys(rolCantidades).forEach(function(k) {
            if (k.includes(key) || key.includes(k)) found = rolCantidades[k];
        });
        if (rolCantidades[key] !== undefined) found = rolCantidades[key];
        return found;
    });
    var colores = rolesDefinicion.map(function(r) { return r.color; });

    var filas = rolesDefinicion.map(function(r, i) {
        return '<tr>' +
            '<td>' +
                '<span class="badge" style="background:' + r.color + ';font-size:.72rem;">' +
                    '<i class="fas ' + r.icono + ' me-1"></i>' + r.rol +
                '</span>' +
            '</td>' +
            '<td style="font-size:0.8rem;">' + r.permisos + '</td>' +
            '<td class="text-end fw-bold">' + valores[i] + '</td>' +
            '</tr>';
    }).join('');

    var tablaHTML =
        '<table class="table table-sm rpt-table mb-0">' +
            '<thead><tr style="border-bottom:2px solid #cc1d1d;position:sticky;top:0;background:#fff;">' +
                '<th>Rol</th><th>Permisos</th><th class="text-end">Usuarios</th>' +
            '</tr></thead>' +
            '<tbody>' + filas + '</tbody>' +
        '</table>';

    Swal.fire({
        title: '<i class="fas fa-shield-alt me-2" style="color:' + _COLORS.rojo + '"></i>Roles y Permisos del Sistema',
        html:
            '<div class="row g-2 align-items-start">' +
                '<div class="col-6">' +
                    '<div class="rpt-chart-box" style="background:#f8f9fa;border-radius:8px;padding:10px;height:270px;">' +
                        '<canvas id="chartRoles" style="height:100%;"></canvas>' +
                    '</div>' +
                '</div>' +
                '<div class="col-6">' +
                    '<div class="rpt-scroll-box" style="height:270px;overflow-y:auto;">' +
                        tablaHTML +
                    '</div>' +
                '</div>' +
            '</div>' +
            _exportBarHTML(),
        width: 720,
        scrollbarPadding: false,
        customClass: { popup: 'swal-report-popup' },
        showConfirmButton: false,
        showCloseButton: true,
        didOpen: function() {
            _patchChartDefaults();
            _destroyReportChart();
            var canvas = document.getElementById('chartRoles');
            if (!canvas) return;

            _reportChart = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Usuarios',
                        data: valores,
                        backgroundColor: colores,
                        borderColor: colores,
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: { label: function(ctx) { return ' ' + ctx.parsed.x + ' usuarios'; } }
                        }
                    },
                    scales: {
                        x: { beginAtZero: true, ticks: { stepSize: 1, color: '#888' }, grid: { color: 'rgba(0,0,0,0.05)' } },
                        y: { ticks: { color: '#555' }, grid: { display: false } }
                    }
                }
            });

            document.getElementById('btnRptPDF').onclick = function() {
                _exportarReportePDF('Roles y Permisos', 'Distribución de usuarios por rol en el sistema');
            };
        },
        willClose: function() { _destroyReportChart(); _resetChartDefaults(); }
    });
}

// ════════════════════════════════════════════════════════════════════════════
// 6. reporteVentasCategorias
//    Bar chart vertical por categoría (izq) + tabla con barra de progreso (der).
// ════════════════════════════════════════════════════════════════════════════
function reporteVentasCategorias() {
    var data = (typeof _dashData !== 'undefined' && _dashData.ventasCat) ? _dashData.ventasCat : [];

    if (!data || data.length === 0) {
        Swal.fire({ icon: 'info', title: 'Sin datos', text: 'No hay ventas por categoría registradas.', confirmButtonColor: _COLORS.rojo });
        return;
    }

    var paletaHex = [_COLORS.rojo, _COLORS.azul, _COLORS.verde, _COLORS.amarillo, _COLORS.morado, _COLORS.naranja];
    var labels    = data.map(function(c) { return c.categoria; });
    var valores   = data.map(function(c) { return parseInt(c.total) || 0; });
    var colores   = data.map(function(c, i) { return paletaHex[i % paletaHex.length]; });
    var maxVal    = Math.max.apply(null, valores) || 1;

    var filas = data.map(function(c, i) {
        var pct = ((valores[i] / maxVal) * 100).toFixed(1);
        return '<tr>' +
            '<td class="text-muted">' + (i + 1) + '</td>' +
            '<td><span class="badge" style="background:' + colores[i] + '">' + labels[i] + '</span></td>' +
            '<td class="text-end fw-bold">' + valores[i].toLocaleString() + '</td>' +
            '<td>' +
                '<div class="progress" style="height:5px;">' +
                    '<div class="progress-bar" style="width:' + pct + '%;background:' + colores[i] + ';"></div>' +
                '</div>' +
                '<small class="text-muted" style="font-size:0.7rem;">' + pct + '%</small>' +
            '</td>' +
            '</tr>';
    }).join('');

    var tablaHTML =
        '<table class="table table-sm rpt-table mb-0">' +
            '<thead><tr style="border-bottom:2px solid #cc1d1d;position:sticky;top:0;background:#fff;">' +
                '<th>#</th><th>Categoría</th><th class="text-end">Uds.</th><th>% vs Mayor</th>' +
            '</tr></thead>' +
            '<tbody>' + filas + '</tbody>' +
        '</table>';

    Swal.fire({
        title: '<i class="fas fa-chart-bar me-2" style="color:' + _COLORS.rojo + '"></i>Ventas por Categoría',
        html:
            '<div class="row g-2 align-items-start">' +
                '<div class="col-6">' +
                    '<div class="rpt-chart-box" style="background:#f8f9fa;border-radius:8px;padding:10px;height:270px;">' +
                        '<canvas id="chartVentasCat" style="height:100%;"></canvas>' +
                    '</div>' +
                '</div>' +
                '<div class="col-6">' +
                    '<div class="rpt-scroll-box" style="height:270px;overflow-y:auto;">' +
                        tablaHTML +
                    '</div>' +
                '</div>' +
            '</div>' +
            _exportBarHTML(),
        width: 720,
        scrollbarPadding: false,
        customClass: { popup: 'swal-report-popup' },
        showConfirmButton: false,
        showCloseButton: true,
        didOpen: function() {
            _patchChartDefaults();
            _destroyReportChart();
            var canvas = document.getElementById('chartVentasCat');
            if (!canvas) return;

            _reportChart = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Unidades vendidas',
                        data: valores,
                        backgroundColor: colores,
                        borderColor: colores,
                        borderWidth: 1,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: { label: function(ctx) { return ' ' + ctx.parsed.y + ' unidades'; } }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, color: '#888' }, grid: { color: 'rgba(0,0,0,0.05)' } },
                        x: { ticks: { color: '#555' }, grid: { display: false } }
                    }
                }
            });

            document.getElementById('btnRptPDF').onclick = function() {
                _exportarReportePDF('Ventas por Categoría', 'Unidades vendidas agrupadas por categoría de producto');
            };
        },
        willClose: function() { _destroyReportChart(); _resetChartDefaults(); }
    });
}

// ════════════════════════════════════════════════════════════════════════════
// 7. reportePedidosDireccion
//    Horizontal bar top 8 direcciones (izq) + tabla completa (der).
// ════════════════════════════════════════════════════════════════════════════
function reportePedidosDireccion() {
    var rawData = (typeof _dashData !== 'undefined' && _dashData.pedidosPorDir) ? _dashData.pedidosPorDir : [];
    var data    = rawData.slice(0, 8);

    if (!data || data.length === 0) {
        Swal.fire({ icon: 'info', title: 'Sin datos', text: 'No hay pedidos por dirección registrados.', confirmButtonColor: _COLORS.rojo });
        return;
    }

    var labels  = data.map(function(d) { return d.direccion; });
    var valores = data.map(function(d) { return parseInt(d.total) || 0; });
    var total   = valores.reduce(function(a, b) { return a + b; }, 0) || 1;

    var colores = valores.map(function(v, i) {
        if (i === 0) return _COLORS.rojo;
        var opacity = Math.max(0.35, 1 - i * 0.1);
        return 'rgba(23,162,184,' + opacity + ')';
    });

    var filas = data.map(function(d, i) {
        var pct      = ((valores[i] / total) * 100).toFixed(1);
        var rowStyle = (i === 0) ? 'background:#fff3cd;font-weight:600;' : '';
        var badge    = (i === 0) ? ' <span class="badge bg-warning text-dark ms-1" style="font-size:0.65rem;">#1</span>' : '';
        return '<tr style="' + rowStyle + '">' +
            '<td class="text-muted">' + (i + 1) + '</td>' +
            '<td>' + d.direccion + badge + '</td>' +
            '<td class="text-end fw-bold">' + d.total + '</td>' +
            '<td class="text-end">' + pct + '%</td>' +
            '</tr>';
    }).join('');

    var tablaHTML =
        '<table class="table table-sm rpt-table mb-0">' +
            '<thead><tr style="border-bottom:2px solid #cc1d1d;position:sticky;top:0;background:#fff;">' +
                '<th>#</th><th>Dirección</th><th class="text-end">Pedidos</th><th class="text-end">%</th>' +
            '</tr></thead>' +
            '<tbody>' + filas + '</tbody>' +
            '<tfoot><tr class="rpt-tfoot">' +
                '<td colspan="2">Total</td><td class="text-end">' + total + '</td><td class="text-end">100%</td>' +
            '</tr></tfoot>' +
        '</table>';

    Swal.fire({
        title: '<i class="fas fa-map-marker-alt me-2" style="color:' + _COLORS.rojo + '"></i>Pedidos por Dirección (Top 8)',
        html:
            '<div class="row g-2 align-items-start">' +
                '<div class="col-6">' +
                    '<div class="rpt-chart-box" style="background:#f8f9fa;border-radius:8px;padding:10px;height:270px;">' +
                        '<canvas id="chartPedidosDir" style="height:100%;"></canvas>' +
                    '</div>' +
                '</div>' +
                '<div class="col-6">' +
                    '<div class="rpt-scroll-box" style="height:270px;overflow-y:auto;">' +
                        tablaHTML +
                    '</div>' +
                '</div>' +
            '</div>' +
            _exportBarHTML(),
        width: 720,
        scrollbarPadding: false,
        customClass: { popup: 'swal-report-popup' },
        showConfirmButton: false,
        showCloseButton: true,
        didOpen: function() {
            _patchChartDefaults();
            _destroyReportChart();
            var canvas = document.getElementById('chartPedidosDir');
            if (!canvas) return;

            _reportChart = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pedidos',
                        data: valores,
                        backgroundColor: colores,
                        borderColor: colores,
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    var pct = ((ctx.parsed.x / total) * 100).toFixed(1);
                                    return ' ' + ctx.parsed.x + ' pedidos (' + pct + '%)';
                                }
                            }
                        }
                    },
                    scales: {
                        x: { beginAtZero: true, ticks: { stepSize: 1, color: '#888' }, grid: { color: 'rgba(0,0,0,0.05)' } },
                        y: { ticks: { color: '#555', font: { size: 10 } }, grid: { display: false } }
                    }
                }
            });

            document.getElementById('btnRptPDF').onclick = function() {
                _exportarReportePDF('Pedidos por Dirección', 'Top 8 direcciones con mayor volumen de pedidos');
            };
        },
        willClose: function() { _destroyReportChart(); _resetChartDefaults(); }
    });
}

// ════════════════════════════════════════════════════════════════════════════
// 8. reporteTransacciones
//    Solo tabla (col-12) con scroll — sin gráfico.
// ════════════════════════════════════════════════════════════════════════════
function reporteTransacciones() {
    var pagos = (typeof _dashData !== 'undefined' && _dashData.pagosRecientes) ? _dashData.pagosRecientes : [];

    if (!pagos || pagos.length === 0) {
        Swal.fire({ icon: 'info', title: 'Sin datos', text: 'No hay transacciones registradas.', confirmButtonColor: _COLORS.rojo });
        return;
    }

    var totalMonto = pagos.reduce(function(acc, p) {
        return acc + parseFloat(p.monto_pago || p.monto || 0);
    }, 0);

    var filas = pagos.map(function(p, i) {
        var idPago = p.id_pago  || p.pago  || (i + 1);
        var fecha  = p.fecha_pago || p.fecha || '';
        var monto  = parseFloat(p.monto_pago || p.monto || 0);
        var estado = p.nombre_estado || 'Completado';

        var fechaFmt = '—';
        if (fecha) {
            try {
                var d = new Date(fecha);
                fechaFmt = d.toLocaleDateString('es-VE', { day: '2-digit', month: 'short', year: 'numeric' }) +
                           ' ' + d.toLocaleTimeString('es-VE', { hour: '2-digit', minute: '2-digit' });
            } catch (e) { fechaFmt = fecha; }
        }

        var esCompletado = /completado|aprobado/i.test(estado);
        var esPendiente  = /pendiente/i.test(estado);
        var badgeClass   = esCompletado ? 'bg-success' : esPendiente ? 'bg-warning text-dark' : 'bg-secondary';
        var icono        = esCompletado ? 'fa-check-circle text-success' : 'fa-clock text-warning';

        return '<tr>' +
            '<td class="text-muted">' + (i + 1) + '</td>' +
            '<td><i class="fas ' + icono + ' me-2"></i>Pago #' + idPago + '</td>' +
            '<td>' + fechaFmt + '</td>' +
            '<td class="text-end fw-bold">$' + monto.toFixed(2) + '</td>' +
            '<td class="text-end"><span class="badge ' + badgeClass + '">' + estado + '</span></td>' +
            '</tr>';
    }).join('');

    Swal.fire({
        title: '<i class="fas fa-receipt me-2" style="color:' + _COLORS.rojo + '"></i>Historial de Transacciones',
        html:
            '<div class="d-flex justify-content-between align-items-center mb-2 px-1">' +
                '<span class="text-muted" style="font-size:0.82rem;">' + pagos.length + ' transacciones</span>' +
                '<span class="fw-bold" style="color:' + _COLORS.rojo + ';font-size:0.9rem;">Total: $' + totalMonto.toFixed(2) + '</span>' +
            '</div>' +
            '<div class="col-12">' +
                '<div style="height:320px;overflow-y:auto;">' +
                    '<table class="table table-sm rpt-table table-hover mb-0">' +
                        '<thead><tr style="border-bottom:2px solid #cc1d1d;position:sticky;top:0;background:#fff;">' +
                            '<th>#</th><th>Pago</th><th>Fecha</th>' +
                            '<th class="text-end">Monto</th><th class="text-end">Estado</th>' +
                        '</tr></thead>' +
                        '<tbody>' + filas + '</tbody>' +
                        '<tfoot><tr class="rpt-tfoot">' +
                            '<td colspan="3" class="text-end">Total:</td>' +
                            '<td class="text-end" style="color:' + _COLORS.rojo + ';">$' + totalMonto.toFixed(2) + '</td>' +
                            '<td></td>' +
                        '</tr></tfoot>' +
                    '</table>' +
                '</div>' +
            '</div>' +
            _exportBarHTML(),
        width: 720,
        scrollbarPadding: false,
        customClass: { popup: 'swal-report-popup' },
        showConfirmButton: false,
        showCloseButton: true,
        didOpen: function() {
            document.getElementById('btnRptPDF').onclick = function() {
                _exportarReportePDF('Historial de Transacciones', 'Registro de pagos y transacciones recientes');
            };
        },
        willClose: function() { _destroyReportChart(); _resetChartDefaults(); }
    });
}
