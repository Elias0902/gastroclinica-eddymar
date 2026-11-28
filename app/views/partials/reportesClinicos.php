<?php
$general = $rutaClinica === 'reportes_generales_clinica';
$urlReporte = static function (array $extra = []) use ($rutaClinica, $desdeReporte, $hastaReporte): string {
    return 'index.php?' . http_build_query(array_merge(['url' => $rutaClinica, 'desde' => $desdeReporte, 'hasta' => $hastaReporte], $extra), '', '&', PHP_QUERY_RFC3986);
};
$esc = static fn($valor): string => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
?>
<div class="dashboard-view clinic-reports-view">
    <div class="dashboard-intro">
        <div><p class="clinic-eyebrow">Reportes · <?= $esc($desdeReporte) ?> al <?= $esc($hastaReporte) ?></p><h1><?= $general ? 'Reportes generales' : 'Reportes estadísticos' ?></h1><p><?= $general ? 'Actividad, documentos e ingresos del período seleccionado.' : 'Distribuciones y tendencias de la atención clínica.' ?></p></div>
        <?php if (!$errorReportes): ?><div class="clinic-report-actions">
            <a class="clinic-report-action" href="<?= $esc($urlReporte(['modulo' => 'todos', 'grafico' => $general ? null : 'todos', 'action' => 'preview'])) ?>" target="_blank" rel="noopener">Previsualizar todo</a>
            <a class="clinic-report-action clinic-report-action-primary" href="<?= $esc($urlReporte(['modulo' => 'todos', 'grafico' => $general ? null : 'todos', 'action' => 'pdf', 'descargar' => 1])) ?>">Descargar todo</a>
        </div><?php endif; ?>
    </div>
    <nav class="clinic-finance-nav" aria-label="Tipos de reporte">
        <a href="index.php?url=reportes_generales_clinica" <?= $general ? 'aria-current="page"' : '' ?>>Generales</a>
        <a href="index.php?url=reportes_estadisticos_clinica" <?= !$general ? 'aria-current="page"' : '' ?>>Estadísticos</a>
        <a href="index.php?url=informes">Informes de pacientes</a>
        <?php if ($general): ?><div class="clinic-currency-toggle" role="group" aria-label="Mostrar importes en"><button type="button" data-moneda-visual="USD" aria-pressed="true">USD</button><button type="button" data-moneda-visual="VES" aria-pressed="false">Bs</button></div><?php endif; ?>
    </nav>
    <form class="clinic-report-select" method="get" action="index.php">
        <input type="hidden" name="url" value="<?= $esc($rutaClinica) ?>">
        <label for="report-from">Desde</label><input id="report-from" type="date" name="desde" value="<?= $esc($desdeReporte) ?>" required>
        <label for="report-to">Hasta</label><input id="report-to" type="date" name="hasta" value="<?= $esc($hastaReporte) ?>" required>
        <label for="report-module">Módulo</label><select id="report-module" name="modulo"><option value="todos">Todos los módulos</option>
        <?php foreach (\App\Natys\Models\ReportesPorModuloClinica::definiciones() as $claveModulo => $definicion): ?><option value="<?= $esc($claveModulo) ?>" <?= $moduloReporte === $claveModulo ? 'selected' : '' ?>><?= $esc($definicion[0]) ?></option><?php endforeach; ?>
        </select><button type="submit" class="clinic-register-button">Aplicar filtros</button>
    </form>
    <?php if ($errorReportes): ?><div class="dashboard-notice dashboard-notice-error" role="alert"><?= $esc($errorReportes) ?></div><?php else: ?>
        <?php if ($datosReportes === null): ?><div class="dashboard-notice" role="status">El resumen del período no está disponible. Puedes consultar y exportar los reportes por módulo.</div><?php endif; ?>
        <?php if ($general && $datosReportes !== null): ?>
            <section class="dashboard-extra-grid" aria-label="Resumen general">
                <?php foreach ([
                    'consultas' => ['Consultas', $datosReportes['actividad']['consultas'], 'Atenciones'],
                    'estudios' => ['Estudios realizados', $datosReportes['actividad']['estudios'], 'Estudios'],
                    'informes' => ['Informes emitidos', $datosReportes['actividad']['informes'], 'Documentos'],
                    'cobrado' => ['Cobrado en el período', $datosReportes['cobrado_mes'], 'Pagos confirmados'],
                    'saldo' => ['Saldo pendiente', $datosReportes['saldo'], 'Cargos del período'],
                ] as $clave => [$titulo, $valor, $descripcion]): ?>
                    <article class="dashboard-chart-card dashboard-extra-number clinic-report-highlight">
                        <h2><?= $esc($titulo) ?></h2><strong <?= in_array($clave, ['cobrado','saldo'], true) ? 'data-precio-usd="' . $esc($valor) . '"' : '' ?>><?= $esc($valor) ?><?= in_array($clave, ['cobrado','saldo'], true) ? ' USD' : '' ?></strong><small><?= $esc($descripcion) ?></small>
                        <div class="clinic-report-actions"><a class="clinic-report-action" href="<?= $esc($urlReporte(['indicador' => $clave, 'action' => 'preview'])) ?>" target="_blank" rel="noopener">Previsualizar</a><a class="clinic-report-action clinic-report-action-primary" href="<?= $esc($urlReporte(['indicador' => $clave, 'action' => 'pdf', 'descargar' => 1])) ?>">Descargar</a></div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php elseif (!$general): ?>
            <section class="dashboard-extra-grid" aria-label="Distribuciones estadísticas">
                <?php foreach (['nuevos' => 'Pacientes nuevos vs. recurrentes', 'edades' => 'Grupos etarios', 'diagnosticos' => 'Diagnósticos frecuentes', 'metodos' => 'Pagos por método'] as $clave => $titulo): ?>
                    <article class="dashboard-chart-card clinic-report-highlight"><div class="dashboard-chart-heading"><h2><?= $esc($titulo) ?></h2></div>
                        <div class="chart-canvas chart-canvas-ring"><?php if (!empty($datosReportes[$clave])): ?><canvas id="reporte-<?= $esc($clave) ?>" aria-label="<?= $esc($titulo) ?>"></canvas><?php else: ?><p>Sin datos para este período.</p><?php endif; ?></div>
                        <div class="clinic-report-actions"><a class="clinic-report-action" href="<?= $esc($urlReporte(['grafico' => $clave, 'action' => 'preview'])) ?>" target="_blank" rel="noopener">Previsualizar</a><a class="clinic-report-action clinic-report-action-primary" href="<?= $esc($urlReporte(['grafico' => $clave, 'action' => 'pdf', 'descargar' => 1])) ?>">Descargar</a></div>
                    </article>
                <?php endforeach; ?>
            </section>
            <script id="reportes-clinicos-data" type="application/json"><?= json_encode($datosReportes ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
        <?php endif; ?>
        <section class="clinic-report-modules" aria-label="Reportes por módulo"><div class="dashboard-heading"><h2><?= $moduloReporte === 'todos' ? 'Un reporte por módulo' : 'Detalle del módulo' ?></h2></div>
            <?php if (!$general): ?><article class="dashboard-chart-card clinic-report-overview clinic-report-highlight"><div class="dashboard-chart-heading"><h2><?= $moduloReporte === 'todos' ? 'Registros por módulo' : 'Distribución del módulo' ?></h2></div><div class="chart-canvas"><canvas id="reporte-modulos" aria-label="Distribución de registros"></canvas></div>
                <div class="clinic-report-actions"><a class="clinic-report-action" href="<?= $esc($urlReporte(['modulo' => $moduloReporte, 'grafico' => 'modulos', 'action' => 'preview'])) ?>" target="_blank" rel="noopener">Previsualizar</a><a class="clinic-report-action clinic-report-action-primary" href="<?= $esc($urlReporte(['modulo' => $moduloReporte, 'grafico' => 'modulos', 'action' => 'pdf', 'descargar' => 1])) ?>">Descargar</a></div>
            </article><script id="reportes-modulos-data" type="application/json"><?= json_encode($modulosReportados, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script><?php endif; ?>
            <div class="clinic-report-grid"><?php foreach ($modulosReportados as $claveModulo => $detalleModulo): ?><article class="dashboard-chart-card clinic-report-card clinic-report-highlight">
                <h3><?= $esc($detalleModulo['titulo']) ?></h3>
                <?php if (isset($detalleModulo['error'])): ?><p><?= $esc($detalleModulo['error']) ?></p><?php else: ?><strong><?= (int) $detalleModulo['total'] ?></strong><small>registros <?= !empty($detalleModulo['sinFecha']) ? '· histórico completo' : '· período seleccionado' ?></small><?php if (!$general): ?><ul><?php foreach (array_slice($detalleModulo['estados'], 0, 4) as $estado): ?><li><?= $esc($estado['etiqueta'] ?? 'Sin estado') ?>: <?= (int) $estado['total'] ?></li><?php endforeach; ?></ul><?php endif; ?><?php endif; ?>
                <div class="clinic-report-actions"><a class="clinic-report-action" href="<?= $esc($urlReporte(['modulo' => $claveModulo, 'action' => 'preview'])) ?>" target="_blank" rel="noopener">Previsualizar</a><a class="clinic-report-action clinic-report-action-primary" href="<?= $esc($urlReporte(['modulo' => $claveModulo, 'action' => 'pdf', 'descargar' => 1])) ?>">Descargar</a></div>
            </article><?php endforeach; ?></div>
        </section>
    <?php endif; ?>
</div>
<?php if (!$general && !$errorReportes): ?><script src="assets/js/plugin/chart.js/chart.min.js" defer></script><script src="assets/js/reportes-clinicos.js" defer></script><?php endif; ?>
