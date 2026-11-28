<?php
// Inventario de la propuesta recibida. Solo vista: ningún valor simulado.
$bloquesDashboard = [
    'Alertas y pendientes' => [
        'Pacientes en espera hoy', 'Consultas de hoy sin informe', 'Resultados de laboratorio pendientes de recibir',
        'Reposos y constancias por vencer (≤3 días)', 'Cuentas por cobrar vencidas', 'Cuentas por pagar vencidas',
        'Pedidos sin entrega', 'Stock crítico', 'Materia prima bajo mínimo', 'Camiones en mantenimiento',
        'Intentos fallidos / usuarios bloqueados', 'Último respaldo exitoso',
    ],
    'Actividad clínica' => [
        'Pacientes atendidos hoy', 'Pacientes atendidos este mes', 'Pacientes nuevos vs. recurrentes (mes)',
        'Ecosonogramas realizados (mes)', 'Colposcopias realizadas (mes)', 'Informes médicos emitidos (mes)',
        'Tiempo promedio de consulta a informe', 'Tasa de informes completados',
        'Top 5 diagnósticos del mes', 'Distribución por tipo de estudio', 'Pacientes por grupo etario',
        'Tratamientos prescritos (mes)', 'Medicamentos más prescritos (top 5)',
    ],
    'Actividad comercial' => [
        'Ventas del día (monto)', 'Ventas del mes (monto)', 'N.º de pedidos del mes', 'Ticket promedio', 'Cobrado hoy / mes',
        'Saldo pendiente total por cobrar', 'Saldo pendiente total por pagar', 'Compras del mes (monto)',
        'Productos más vendidos (top 5)', 'Clientes nuevos vs. recurrentes', 'Conversión de carrito a pedido',
        'Promociones activas y su impacto',
    ],
    'Operaciones y logística' => [
        'Entregas programadas hoy', 'Entregas retrasadas', 'Entregas completadas (mes)',
        'Cumplimiento de entregas (%)', 'Camiones disponibles / en ruta / inactivos', 'Producciones del mes',
        'Materia prima consumida (mes)', 'Rotación de inventario',
    ],
    'Finanzas y tesorería' => [
        'Ingresos del mes', 'Egresos del mes', 'Flujo neto del mes', 'Cuentas por cobrar totales',
        'Cuentas por pagar totales', 'Antigüedad de cartera (aging)', 'Tasa de morosidad (%)',
        'Tasa del día actual (moneda)', 'Pagos por método (mes)', 'Días promedio de cobro',
    ],
    'Seguridad y sistema' => [
        'Usuarios activos hoy', 'Acciones auditadas hoy', 'Errores / accesos denegados (24 h)',
        'Estado del último respaldo', 'Próximo respaldo programado',
        'Consultas IA del mes', 'Notificaciones no leídas (usuario actual)',
    ],
    'Tendencias' => [
        'Ventas vs. compras (últimos 6 meses)', 'Consultas por mes (12 meses)', 'Ingresos vs. egresos (6 meses)',
        'Cartera vencida vs. corriente (mes)', 'Distribución de pacientes por tipo',
        'Embudo carrito → pedido → pago → entrega', 'Ocupación de camiones (mes)', 'Top 10 productos / diagnósticos (mes)',
    ],
];
$metricasClinicas = [
    'Consultas de hoy sin informe', 'Reposos y constancias por vencer (≤3 días)',
    'Pacientes atendidos hoy', 'Pacientes atendidos este mes', 'Pacientes nuevos vs. recurrentes (mes)',
    'Ecosonogramas realizados (mes)', 'Colposcopias realizadas (mes)', 'Informes médicos emitidos (mes)',
    'Tiempo promedio de consulta a informe', 'Tasa de informes completados',
    'Top 5 diagnósticos del mes', 'Distribución por tipo de estudio', 'Pacientes por grupo etario',
    'Tratamientos prescritos (mes)', 'Medicamentos más prescritos (top 5)', 'Consultas por mes (12 meses)',
];
$metricasSeguridad = [
    'Intentos fallidos / usuarios bloqueados', 'Usuarios activos hoy', 'Acciones auditadas hoy',
    'Errores / accesos denegados (24 h)', 'Notificaciones no leídas (usuario actual)',
];
$metricasPorDefinir = ['Pacientes en espera hoy', 'Resultados de laboratorio pendientes de recibir', 'Último respaldo exitoso',
    'Estado del último respaldo', 'Próximo respaldo programado', 'Consultas IA del mes',
    'Distribución de pacientes por tipo', 'Top 10 productos / diagnósticos (mes)'];
$prioridadAlta = [1, 2, 3, 5, 6, 7, 8, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20,
    26, 27, 28, 29, 30, 31, 32, 38, 39, 41, 42, 46, 47, 48, 49, 50, 51, 52, 53,
    56, 57, 58, 59, 62, 63, 64, 65, 66];
$totalMetricas = array_sum(array_map('count', $bloquesDashboard));
$numeroMetrica = 0;
$metricasDeDistribucion = [15, 21, 22, 23, 25, 34, 35, 37, 42, 51, 54, 67, 70];
$metricasDePorcentaje = [20, 36, 41, 52];
$resumenDashboard = $datosDashboardClinico['resumen'] ?? [];
$indicadoresPrincipales = [
    ['Pacientes en espera hoy', 'pacientes_en_espera_hoy', 'Hoy', 'Citas programadas o confirmadas'],
    ['Consultas de hoy sin informe', 'consultas_sin_informe_hoy', 'Hoy', 'Sin informe emitido'],
    ['Pacientes atendidos hoy', 'pacientes_atendidos_hoy', 'Hoy', 'Consultas finalizadas'],
    ['Ecosonogramas realizados', 'ecosonogramas_mes', 'Este mes', 'Estudios completados'],
    ['Colposcopias realizadas', 'colposcopias_mes', 'Este mes', 'Estudios completados'],
    ['Informes médicos emitidos', 'informes_medicos_emitidos_mes', 'Este mes', 'Informes emitidos'],
];
$idsBloques = ['alertas', 'clinica', 'comercial', 'operaciones', 'finanzas', 'seguridad', 'tendencias'];
$numeroBloque = 0;
?>
<div class="dashboard-view">
    <div class="dashboard-intro">
        <div>
            <p class="clinic-eyebrow">Panel clínico</p>
            <h1>Resumen de la clínica</h1>
            <p>Una vista clara de la atención, los informes y las tareas de hoy.</p>
        </div>
        <span class="dashboard-date">Hoy · <?= htmlspecialchars((new DateTimeImmutable('now', new DateTimeZone('America/Caracas')))->format('d/m/Y')) ?></span>
    </div>
    <?php if ($errorDashboardClinico !== null): ?>
        <div class="dashboard-notice dashboard-notice-error" role="alert">
            <strong>No se pudieron cargar los datos clínicos.</strong> <?= htmlspecialchars($errorDashboardClinico, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php else: ?>
        <div class="dashboard-notice" role="status">
            <strong>Datos clínicos conectados.</strong> Los indicadores y gráficos principales muestran registros de pacientes, citas, consultas, estudios e informes. Los indicadores de otras áreas siguen pendientes de conexión.
        </div>
    <?php endif; ?>
    <section class="dashboard-summary" aria-label="Indicadores principales">
        <?php foreach ($indicadoresPrincipales as $indice => [$indicador, $claveMetrica, $periodo, $descripcionMetrica]):
            $valorMetrica = $resumenDashboard[$claveMetrica] ?? null;
        ?>
            <article class="summary-card summary-card-<?= $indice % 3 ?>">
                <div class="summary-card-top"><span class="summary-icon" aria-hidden="true"><?= str_pad((string) ($indice + 1), 2, '0', STR_PAD_LEFT) ?></span><span class="summary-period"><?= htmlspecialchars($periodo, ENT_QUOTES, 'UTF-8') ?></span></div>
                <p><?= htmlspecialchars($indicador, ENT_QUOTES, 'UTF-8') ?></p>
                <strong aria-label="<?= $valorMetrica === null ? 'Dato no disponible' : 'Total ' . (int) $valorMetrica ?>"><?= $valorMetrica === null ? '—' : (int) $valorMetrica ?></strong>
                <small><?= htmlspecialchars($valorMetrica === null ? 'Dato no disponible' : $descripcionMetrica, ENT_QUOTES, 'UTF-8') ?></small>
            </article>
        <?php endforeach; ?>
    </section>
    <section class="dashboard-chart-overview" aria-label="Gráficos clínicos principales">
        <article class="dashboard-chart-card dashboard-chart-main"><div class="dashboard-chart-heading"><div><p class="clinic-eyebrow">Tendencia clínica</p><h2>Consultas por mes</h2></div><span>Últimos 12 meses</span></div><div class="chart-canvas chart-canvas-bars"><canvas id="consultasPorMes" role="img" aria-label="Consultas registradas por mes durante los últimos 12 meses">Gráfico de consultas no disponible.</canvas></div></article>
        <article class="dashboard-chart-card"><div class="dashboard-chart-heading"><div><p class="clinic-eyebrow">Estudios</p><h2>Tipos de estudio</h2></div><span>Últimos 12 meses</span></div><div class="chart-canvas chart-canvas-ring"><canvas id="estudiosPorTipo" role="img" aria-label="Distribución de estudios por tipo durante los últimos 12 meses">Gráfico de estudios no disponible.</canvas></div></article>
    </section>
    <?php if ($datosDashboardClinico !== null): ?>
        <script id="dashboard-clinical-data" type="application/json"><?= json_encode([
            'consultasPorMes' => $datosDashboardClinico['consultas_por_mes'],
            'estudiosPorTipo' => $datosDashboardClinico['estudios_por_tipo'],
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <?php endif; ?>
    <div class="dashboard-heading"><div><p class="clinic-eyebrow">Inventario completo</p><h2><?= $totalMetricas ?> indicadores propuestos</h2><p>Organizados por área para conectar y validar uno a uno. <span class="metric-priority" aria-hidden="true">★</span> Imprescindible según la propuesta.</p></div></div>
    <nav class="dashboard-section-index" aria-label="Secciones del dashboard">
        <?php foreach (array_keys($bloquesDashboard) as $indiceBloque => $nombreBloque): ?><a href="#dashboard-<?= $idsBloques[$indiceBloque] ?>"><?= htmlspecialchars($nombreBloque, ENT_QUOTES, 'UTF-8') ?></a><?php endforeach; ?>
    </nav>
    <div class="dashboard-filter" role="group" aria-label="Filtrar indicadores">
        <button type="button" class="active" data-filter="todos" aria-pressed="true">Todos</button>
        <button type="button" data-filter="clinica" aria-pressed="false">Clínica</button>
        <button type="button" data-filter="seguridad" aria-pressed="false">Seguridad</button>
        <button type="button" data-filter="pendiente" aria-pressed="false">Por definir</button>
        <button type="button" data-filter="comercial" aria-pressed="false">Comercial</button>
    </div>
    <div class="dashboard-blocks">
        <?php foreach ($bloquesDashboard as $bloque => $metricas): ?>
            <section class="metric-block <?= $numeroBloque === 0 ? 'metric-block-alerts' : '' ?>" id="dashboard-<?= $idsBloques[$numeroBloque] ?>" aria-label="<?= htmlspecialchars($bloque) ?>">
                <div class="metric-block-title"><h3><?= htmlspecialchars($bloque) ?></h3><span><?= count($metricas) ?> indicadores</span></div>
                <div class="metric-grid">
                    <?php foreach ($metricas as $metrica):
                        $numeroMetrica++;
                        $categoria = in_array($metrica, $metricasClinicas, true) ? 'clinica'
                            : (in_array($metrica, $metricasSeguridad, true) ? 'seguridad'
                            : (in_array($metrica, $metricasPorDefinir, true) ? 'pendiente' : 'comercial'));
                        $estado = $categoria === 'comercial' ? 'Fuera del alcance clínico actual'
                            : ($categoria === 'pendiente' ? 'Requiere definición' : 'Pendiente de conexión');
                        $tipoVisual = $bloque === 'Tendencias' ? 'Gráfico' : (in_array($numeroMetrica, $metricasDeDistribucion, true) ? 'Distribución' : (in_array($numeroMetrica, $metricasDePorcentaje, true) ? 'Porcentaje' : 'Indicador'));
                    ?>
                        <article class="metric-row <?= $bloque === 'Tendencias' ? 'metric-chart' : '' ?>" data-category="<?= $categoria ?>">
                            <div class="metric-card-top"><span class="metric-kind"><?= $tipoVisual ?></span><?php if (in_array($numeroMetrica, $prioridadAlta, true)): ?><span class="metric-priority" title="Imprescindible" aria-label="Imprescindible">★</span><?php endif; ?></div>
                            <h4><span class="metric-number"><?= $numeroMetrica ?>.</span> <?= htmlspecialchars($metrica) ?></h4>
                            <?php if ($bloque === 'Tendencias'): ?>
                                <div class="chart-empty" role="img" aria-label="Gráfico pendiente de datos">Gráfico pendiente de datos</div>
                            <?php elseif (in_array($numeroMetrica, $metricasDeDistribucion, true)): ?>
                                <div class="metric-list-empty" aria-label="Distribución pendiente de datos"><span></span><span></span><span></span><small>Sin datos</small></div>
                            <?php else: ?>
                                <div class="metric-value"><strong aria-label="Sin dato">—</strong><span><?= $tipoVisual === 'Porcentaje' ? 'Por calcular' : 'Sin cálculo' ?></span></div>
                            <?php endif; ?>
                            <span class="metric-status <?= $categoria ?>"><?= htmlspecialchars($estado) ?></span>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php $numeroBloque++; ?>
        <?php endforeach; ?>
    </div>
</div>
<script src="assets/js/dashboard-clinico.js" defer></script>
