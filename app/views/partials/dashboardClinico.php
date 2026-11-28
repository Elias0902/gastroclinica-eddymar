<?php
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
    <?php $ocho = $datosDashboardClinico['ocho_metricas'] ?? null; ?>
    <div class="dashboard-heading"><div><p class="clinic-eyebrow">Actividad y finanzas</p><h2>Indicadores para la doctora</h2><p>Datos del mes actual; el saldo incluye todos los cargos vigentes.</p></div></div>
    <section class="dashboard-extra-grid" aria-label="Ocho indicadores clínicos y financieros">
        <?php foreach ([['07','Pacientes nuevos vs. recurrentes','nuevos','doughnut'],['08','Pacientes por grupo etario','edades','pie'],['09','Top 5 diagnósticos','diagnosticos','bar'],['14','Pagos por método','metodos','pie']] as [$numero,$titulo,$clave,$tipo]): ?>
            <article class="dashboard-chart-card"><div class="dashboard-chart-heading"><div><p class="clinic-eyebrow"><?= $numero ?> · Mes actual</p><h2><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></h2></div></div><div class="chart-canvas chart-canvas-ring"><?php if ($ocho !== null && !empty($ocho[$clave])): ?><canvas id="dashboard-extra-<?= $clave ?>" role="img" aria-label="<?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?>"></canvas><?php else: ?><p>Sin datos para este período.</p><?php endif; ?></div></article>
        <?php endforeach; ?>
        <article class="dashboard-chart-card dashboard-extra-number"><p class="clinic-eyebrow">10 · Eficiencia</p><h2>Tiempo promedio consulta → informe</h2><strong><?= $ocho !== null && $ocho['horas'] !== null ? htmlspecialchars((string) $ocho['horas'], ENT_QUOTES, 'UTF-8') . ' h' : '—' ?></strong><small>Consultas de este mes con informe emitido</small></article>
        <article class="dashboard-chart-card dashboard-extra-number"><p class="clinic-eyebrow">11 · Documentación</p><h2>Tasa de informes completados</h2><strong><?= $ocho !== null && $ocho['tasa_informes'] !== null ? htmlspecialchars((string) $ocho['tasa_informes'], ENT_QUOTES, 'UTF-8') . '%' : '—' ?></strong><progress max="100" value="<?= $ocho !== null ? (float) ($ocho['tasa_informes'] ?? 0) : 0 ?>" aria-label="Porcentaje de informes completados"></progress></article>
        <article class="dashboard-chart-card dashboard-extra-number"><p class="clinic-eyebrow">12 · Ingresos</p><h2>Cobrado hoy / mes</h2><?php if ($ocho !== null): ?><p>Hoy: <strong data-precio-usd="<?= $ocho['cobrado_hoy'] ?>"><?= $ocho['cobrado_hoy'] ?> USD</strong></p><p>Mes: <strong data-precio-usd="<?= $ocho['cobrado_mes'] ?>"><?= $ocho['cobrado_mes'] ?> USD</strong></p><?php else: ?><strong>—</strong><?php endif; ?><small>Pagos confirmados en USD</small></article>
        <article class="dashboard-chart-card dashboard-extra-number"><p class="clinic-eyebrow">13 · Cartera</p><h2>Saldo pendiente por cobrar</h2><?php if ($ocho !== null): ?><strong data-precio-usd="<?= $ocho['saldo'] ?>"><?= $ocho['saldo'] ?> USD</strong><?php else: ?><strong>—</strong><?php endif; ?><small>No hay fecha de vencimiento para separar vencido y corriente.</small></article>
    </section>
    <?php if ($ocho !== null): ?><script id="dashboard-extra-data" type="application/json"><?= json_encode($ocho, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script><?php endif; ?>
</div>
<script src="assets/js/dashboard-clinico.js" defer></script>
