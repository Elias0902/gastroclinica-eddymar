/**
 * Reportes estadísticos — panel por módulo con fetch AJAX + Chart.js
 * Endpoint: index.php?url=reportes_estadisticos&action=modulo&modulo={id}
 */

const ESTADISTICOS_CHART_COLORS = [
    '#cc1d1d',
    '#8b1515',
    '#e85a5a',
    '#d46a6a',
    '#a81818',
    '#f0a0a0',
    '#6b1010',
    '#ff6b6b',
];

const ESTADISTICOS_SECCIONES = [
    {
        badge: 'SEG',
        badgeClass: 'estadisticos-seccion-badge',
        title: 'Seguridad, acceso y permisos',
        modulos: [
            { id: 'login', name: 'Iniciar sesión', icon: 'fa-sign-in-alt', desc: 'Actividad de acceso en bitácora.' },
            { id: 'registro', name: 'Clientes registrados', icon: 'fa-user-plus', desc: 'Altas y segmentación de clientes.' },
            { id: 'recuperar', name: 'Recuperar contraseña', icon: 'fa-key', desc: 'Eventos relacionados con recuperación.' },
            { id: 'roles', name: 'Gestionar roles', icon: 'fa-user-shield', desc: 'Distribución de roles en el sistema.' },
            { id: 'permisos', name: 'Gestionar permisos', icon: 'fa-lock-open', desc: 'Asignación de permisos por módulo.' },
        ],
    },
    {
        badge: 'INV',
        badgeClass: 'estadisticos-seccion-badge',
        title: 'Inventario y producción',
        modulos: [
            { id: 'categorias', name: 'Categorías', icon: 'fa-tags', desc: 'Distribución del catálogo por categoría.' },
            { id: 'productos', name: 'Productos', icon: 'fa-cookie-bite', desc: 'Stock y niveles de inventario.' },
            { id: 'materia_prima', name: 'Materia prima', icon: 'fa-seedling', desc: 'Existencia de insumos.' },
            { id: 'producciones', name: 'Producciones', icon: 'fa-industry', desc: 'Lotes y rendimiento productivo.' },
            { id: 'proveedores', name: 'Proveedores', icon: 'fa-truck', desc: 'Cartera de proveedores activos.' },
        ],
    },
    {
        badge: 'OPS',
        badgeClass: 'estadisticos-seccion-badge',
        title: 'Logística y finanzas',
        modulos: [
            { id: 'promociones', name: 'Promociones', icon: 'fa-percent', desc: 'Ofertas y descuentos vigentes.' },
            { id: 'pedidos', name: 'Pedidos', icon: 'fa-receipt', desc: 'Órdenes de venta y montos.' },
            { id: 'compras', name: 'Compras', icon: 'fa-cart-shopping', desc: 'Abastecimiento y egresos.' },
            { id: 'cuenta_cobrar', name: 'Cuentas por cobrar', icon: 'fa-file-invoice-dollar', desc: 'Saldos pendientes de clientes.' },
            { id: 'cuenta_pagar', name: 'Cuentas por pagar', icon: 'fa-money-check-dollar', desc: 'Obligaciones con proveedores.' },
        ],
    },
    {
        badge: 'ADM',
        badgeClass: 'estadisticos-seccion-badge',
        title: 'Administración comercial y pagos',
        modulos: [
            { id: 'tasa', name: 'Tasa cambiaria', icon: 'fa-chart-line', desc: 'Histórico de tasa Bs/$.' },
            { id: 'tipo_cliente', name: 'Tipos de cliente', icon: 'fa-users-gear', desc: 'Plazos y días de crédito.' },
            { id: 'cliente', name: 'Clientes', icon: 'fa-users', desc: 'Estados y segmentación.' },
            { id: 'pagos', name: 'Pagos', icon: 'fa-cash-register', desc: 'Flujo de caja y abonos.' },
            { id: 'reportes', name: 'Resumen general', icon: 'fa-file-chart-column', desc: 'Indicadores consolidados.' },
        ],
    },
    {
        badge: 'SYS',
        badgeClass: 'estadisticos-seccion-badge',
        title: 'Operaciones y auditoría',
        modulos: [
            { id: 'entrega', name: 'Entregas', icon: 'fa-box', desc: 'Estado logístico de despachos.' },
            { id: 'usuario', name: 'Usuarios', icon: 'fa-user-gear', desc: 'Personal y roles asignados.' },
            { id: 'bitacora', name: 'Bitácora', icon: 'fa-clock-rotate-left', desc: 'Trazabilidad de operaciones.' },
            { id: 'notificaciones', name: 'Notificaciones', icon: 'fa-bell', desc: 'Alertas del sistema.' },
            { id: 'ia', name: 'Analítica avanzada', icon: 'fa-brain', desc: 'Vista consolidada de indicadores.' },
        ],
    },
];

let chartModuloActual = null;
let modalEstadisticas = null;
let moduloAbierto = null;

document.addEventListener('DOMContentLoaded', function () {
    renderizarSeccionesModulos();

    var modalEl = document.getElementById('modalEstadisticasModulo');
    if (modalEl) {
        modalEstadisticas = new bootstrap.Modal(modalEl);
    }

    var periodoEl = document.getElementById('periodo');
    if (periodoEl) periodoEl.addEventListener('change', aplicarPeriodoRapido);

    var aplicarEl = document.getElementById('aplicarFiltrosGlobales');
    if (aplicarEl) aplicarEl.addEventListener('click', function () {
        if (moduloAbierto) {
            abrirEstadisticasModulo(moduloAbierto.id, moduloAbierto.name, moduloAbierto.icon);
        }
    });

    if (modalEl) modalEl.addEventListener('hidden.bs.modal', function () {
        if (chartModuloActual) {
            chartModuloActual.destroy();
            chartModuloActual = null;
        }
        moduloAbierto = null;
    });
});

function renderizarSeccionesModulos() {
    const contenedor = document.getElementById('estadisticos-secciones');
    if (!contenedor) return;

    let html = '';
    ESTADISTICOS_SECCIONES.forEach(function (seccion) {
        html += `
            <section class="estadisticos-seccion">
                <div class="estadisticos-seccion-header">
                    <span class="estadisticos-seccion-badge ${seccion.badgeClass}">${seccion.badge}</span>
                    <h3 class="estadisticos-seccion-title">${seccion.title}</h3>
                </div>
                <div class="row g-3">
        `;
        seccion.modulos.forEach(function (mod) {
            html += `
                <div class="col-12 col-sm-6 col-xl-4 col-xxl">
                    <article class="estadisticos-modulo-card">
                        <div class="estadisticos-modulo-body">
                            <div class="d-flex align-items-start gap-3">
                                <div class="estadisticos-modulo-icon">
                                    <i class="fa-solid ${mod.icon}"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <h4 class="estadisticos-modulo-name">${mod.name}</h4>
                                    <p class="estadisticos-modulo-desc">${mod.desc}</p>
                                </div>
                            </div>
                        </div>
                        <div class="estadisticos-modulo-footer">
                            <button type="button" class="estadisticos-modulo-btn"
                                data-modulo-id="${mod.id}"
                                data-modulo-name="${mod.name}"
                                data-modulo-icon="${mod.icon}">
                                <span>Ver estadísticas</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </article>
                </div>
            `;
        });
        html += '</div></section>';
    });
    contenedor.innerHTML = html;

    contenedor.querySelectorAll('.estadisticos-modulo-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            abrirEstadisticasModulo(
                this.dataset.moduloId,
                this.dataset.moduloName,
                this.dataset.moduloIcon
            );
        });
    });
}

function obtenerFiltrosFecha() {
    return {
        fecha_desde: document.getElementById('fecha_desde').value,
        fecha_hasta: document.getElementById('fecha_hasta').value,
    };
}

function aplicarPeriodoRapido() {
    const hoy = new Date();
    let desde = '';
    let hasta = hoy.toISOString().split('T')[0];

    switch (document.getElementById('periodo').value) {
        case 'hoy':
            desde = hasta;
            break;
        case 'semana': {
            const inicio = new Date(hoy);
            inicio.setDate(hoy.getDate() - hoy.getDay());
            desde = inicio.toISOString().split('T')[0];
            break;
        }
        case 'mes':
            desde = new Date(hoy.getFullYear(), hoy.getMonth(), 1).toISOString().split('T')[0];
            break;
        case 'trimestre':
            desde = new Date(hoy.getFullYear(), hoy.getMonth() - 2, 1).toISOString().split('T')[0];
            break;
        case 'anio':
            desde = new Date(hoy.getFullYear(), 0, 1).toISOString().split('T')[0];
            break;
        default:
            return;
    }

    document.getElementById('fecha_desde').value = desde;
    document.getElementById('fecha_hasta').value = hasta;
}

async function abrirEstadisticasModulo(id, nombre, icono) {
    moduloAbierto = { id: id, name: nombre, icon: icono };

    document.getElementById('modalTitle').textContent = nombre;
    document.getElementById('modalSubtitle').textContent = 'Consultando métricas del módulo...';
    document.getElementById('modalIcon').className = 'fa-solid ' + icono;
    document.getElementById('modalLoading').classList.remove('d-none');
    document.getElementById('modalContent').classList.add('d-none');
    document.getElementById('modalError').classList.add('d-none');

    modalEstadisticas.show();

    const filtros = obtenerFiltrosFecha();
    const params = new URLSearchParams({
        url: 'reportes_estadisticos',
        action: 'modulo',
        modulo: id,
        fecha_desde: filtros.fecha_desde,
        fecha_hasta: filtros.fecha_hasta,
    });

    try {
        const response = await fetch('index.php?' + params.toString());
        const data = await response.json();

        if (!data.status) {
            throw new Error(data.msj || 'No se pudieron cargar las estadísticas.');
        }

        document.getElementById('modalSubtitle').textContent =
            'Métricas procesadas para ' + nombre + ' (' + filtros.fecha_desde + ' — ' + filtros.fecha_hasta + ').';

        renderizarKpis(data.kpis || []);
        renderizarTabla(data.table || [], data.thCol1, data.thCol2);
        document.getElementById('chartTitle').textContent = data.chartLabel || 'Comportamiento estadístico';
        renderizarGrafico(data);

        document.getElementById('modalLoading').classList.add('d-none');
        document.getElementById('modalContent').classList.remove('d-none');
    } catch (error) {
        console.error(error);
        document.getElementById('modalLoading').classList.add('d-none');
        const errBox = document.getElementById('modalError');
        errBox.textContent = error.message || 'Error de conexión al cargar estadísticas.';
        errBox.classList.remove('d-none');
    }
}

function renderizarKpis(kpis) {
    const contenedor = document.getElementById('modalKpis');
    if (!kpis.length) {
        contenedor.innerHTML = '<div class="col-12"><p class="text-muted small mb-0">Sin KPIs para este módulo.</p></div>';
        return;
    }
    contenedor.innerHTML = kpis.map(function (k) {
        return `
            <div class="col-md-4">
                <div class="estadisticos-kpi-card">
                    <span class="estadisticos-kpi-label">${k.t}</span>
                    <span class="estadisticos-kpi-value">${k.v}</span>
                </div>
            </div>
        `;
    }).join('');
}

function renderizarTabla(filas, th1, th2) {
    document.getElementById('thCol1').textContent = th1 || 'Indicador';
    document.getElementById('thCol2').textContent = th2 || 'Valor';
    const tbody = document.getElementById('modalTableBody');

    if (!filas.length) {
        tbody.innerHTML = '<tr><td colspan="2" class="text-center estadisticos-table-empty py-3">Sin datos para mostrar</td></tr>';
        return;
    }

    tbody.innerHTML = filas.map(function (row) {
        return `
            <tr>
                <td class="fw-medium">${row[0]}</td>
                <td class="text-end font-monospace">${row[1]}</td>
            </tr>
        `;
    }).join('');
}

function esModoOscuroActivo() {
    return document.documentElement.classList.contains('dark-mode') ||
        document.body.classList.contains('dark-mode') ||
        document.documentElement.getAttribute('data-theme') === 'dark';
}

function obtenerColoresGrafico() {
    const oscuro = esModoOscuroActivo();
    return {
        texto: oscuro ? '#e7e9f0' : '#6b7280',
        grid: oscuro ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.06)',
        fillLinea: oscuro ? 'rgba(204, 29, 29, 0.25)' : 'rgba(204, 29, 29, 0.15)',
    };
}

function renderizarGrafico(data) {
    const ctx = document.getElementById('canvasChartModulo').getContext('2d');
    if (chartModuloActual) {
        chartModuloActual.destroy();
    }

    const tipo = data.chartType === 'doughnut' ? 'doughnut' : data.chartType;
    const esCircular = tipo === 'doughnut' || tipo === 'pie' || tipo === 'radar';
    const colores = ESTADISTICOS_CHART_COLORS;
    const tema = obtenerColoresGrafico();

    chartModuloActual = new Chart(ctx, {
        type: tipo,
        data: {
            labels: data.labels || [],
            datasets: [{
                label: data.chartLabel || 'Métricas',
                data: data.values || [],
                backgroundColor: esCircular ? colores : tema.fillLinea,
                borderColor: esCircular ? colores : '#cc1d1d',
                borderWidth: 2,
                fill: tipo === 'line',
                tension: 0.35,
                pointBackgroundColor: '#cc1d1d',
                pointBorderColor: esModoOscuroActivo() ? '#1a1f2e' : '#fff',
                pointHoverBackgroundColor: '#8b1515',
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: esCircular || tipo === 'radar',
                    position: 'bottom',
                    labels: { color: tema.texto },
                },
            },
            scales: esCircular ? {} : {
                x: {
                    ticks: { color: tema.texto },
                    grid: { color: tema.grid },
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: tema.texto },
                    grid: { color: tema.grid },
                },
            },
        },
    });
}
