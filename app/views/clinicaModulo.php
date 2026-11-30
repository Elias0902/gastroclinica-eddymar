<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['s_usuario'])) {
    if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php') {
        header('Location: index.php?url=autenticator');
    } else {
        http_response_code(403);
    }
    exit();
}
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
$gruposClinicos = [
    'Inicio' => [
        'dashboard' => ['Dashboard', 'Resumen de la clínica', 'Vista'],
    ],
    'Catálogos clínicos' => [
        'pacientes' => ['Pacientes', 'Registro de pacientes y representantes', 'Catálogo'],
        'profesionales' => ['Profesionales', 'Personal de salud', 'Catálogo'],
        'tipos_estudio' => ['Tipos de estudio', 'Clases de estudios disponibles', 'Catálogo'],
        'medicamentos' => ['Medicamentos', 'Catálogo de medicamentos', 'Catálogo'],
    ],
    'Atención clínica · transaccionales' => [
        'citas' => ['Citas', 'Agenda de atención', 'Transaccional'],
        'consultas' => ['Consultas', 'Atenciones y evaluaciones', 'Transaccional'],
        'estudios' => ['Estudios', 'Ecosonogramas y colposcopias', 'Transaccional'],
        'informes' => ['Informes', 'Informes médicos y de estudios', 'Transaccional'],
        'imagenes' => ['Imágenes de estudios', 'Imágenes asociadas a estudios', 'Transaccional'],
        'prescripciones' => ['Prescripciones', 'Tratamientos e indicaciones', 'Transaccional'],
        'documentos' => ['Reposos y constancias', 'Documentos clínicos', 'Transaccional'],
    ],
    'Consulta clínica' => [
        'historia' => ['Historia clínica', 'Identificación, antecedentes, atenciones, estudios y seguimiento de cada paciente', 'Clínica'],
        'anotaciones_historia' => ['Anotaciones de historia', 'Registro y corrección de anotaciones adicionales de la historia clínica', 'Clínica'],
    ],
    'Obstetricia' => [
        'embarazos_clinica' => ['Embarazos', 'Seguimiento prenatal, estudios obstétricos y constancias', 'Obstetricia'],
    ],
    'Administración y finanzas' => [
        'billetera_clinica' => ['Billetera', 'Entradas, salidas y gastos de la clínica', 'Finanzas'],
        'cobros_clinica' => ['Cobros y saldos', 'Estado de pago de los cargos de cada paciente', 'Finanzas'],
        'cargos_clinica' => ['Cargos a pacientes', 'Servicios y conceptos facturados', 'Finanzas'],
        'pagos_clinica' => ['Pagos de pacientes', 'Recibos y métodos de pago', 'Finanzas'],
        'servicios_clinica' => ['Servicios y tarifas', 'Catálogo de prestaciones y precios de referencia', 'Catálogo'],
        'metodos_pago_clinica' => ['Métodos de pago', 'Formas de cobro disponibles', 'Catálogo'],
        'insumos_clinica' => ['Insumos y stock', 'Existencias y mínimos para reposición', 'Inventario'],
        'movimientos_insumo_clinica' => ['Movimientos de insumos', 'Entradas, consumos, ajustes y devoluciones', 'Inventario'],
        'compras_insumos_clinica' => ['Compras de insumos', 'Compras registradas a proveedores', 'Inventario'],
        'proveedores_clinica' => ['Proveedores clínicos', 'Datos de proveedores de insumos', 'Catálogo'],
    ],
    'Reportes' => [
        'reportes_generales_clinica' => ['Reportes generales', 'Actividad clínica y documentos', 'Vista'],
        'reportes_estadisticos_clinica' => ['Reportes estadísticos', 'Tendencias e indicadores', 'Vista'],
    ],
    'Seguridad y sistema' => [
        'seguridad_clinica' => ['Seguridad', 'Control de acceso y auditoría', 'Vista'],
        'usuarios_clinica' => ['Usuarios', 'Cuentas de acceso al sistema', 'Seguridad'],
        'roles_clinica' => ['Roles', 'Perfiles de acceso', 'Seguridad'],
        'permisos_clinica' => ['Permisos', 'Acciones permitidas por módulo', 'Seguridad'],
        'modulos_clinica' => ['Módulos', 'Registro de módulos del sistema', 'Seguridad'],
        'accesos_clinica' => ['Accesos', 'Asignación de permisos a roles', 'Seguridad'],
        'bitacora_clinica' => ['Bitácora', 'Registro de acciones del sistema', 'Transaccional'],
        'notificaciones_clinica' => ['Notificaciones', 'Avisos del sistema', 'Transaccional'],
    ],
];
$modulosClinicos = array_merge(...array_values($gruposClinicos));
$modulosClinicos['mi_perfil_clinica'] = ['Mi perfil', 'Resumen de tu cuenta', 'Perfil'];
$modulosClinicos['datos_personales_clinica'] = ['Datos personales', 'Información de tu cuenta', 'Perfil'];
$modulosClinicos['ejemplo_tipografia_clinica'] = ['Ejemplo tipográfico', 'Tarjeta y formulario de paciente', 'Diseño'];
$modulosClinicos['perfil_paciente_clinica'] = ['Perfil de paciente', 'Ficha personal y galería clínica', 'Paciente'];
$rutaClinica = $_GET['url'] ?? 'dashboard';
if (!isset($modulosClinicos[$rutaClinica])) {
    http_response_code(404);
    return;
}
[$tituloClinico, $descripcionClinica, $tipoClinico] = $modulosClinicos[$rutaClinica];
$esVistaListado = !in_array($rutaClinica, ['dashboard', 'ejemplo_tipografia_clinica', 'mi_perfil_clinica', 'datos_personales_clinica', 'perfil_paciente_clinica'], true);
$nombreUsuario = (string) ($_SESSION['s_usuario']['nombre_usuario'] ?? 'Usuario');
$correoUsuario = (string) ($_SESSION['s_usuario']['email_usuario'] ?? '');
$rolUsuario = (string) ($_SESSION['s_usuario']['rol_usuario'] ?? 'No disponible');
$ultimoAcceso = 'No disponible';
if ($rutaClinica === 'mi_perfil_clinica' && !empty($_SESSION['s_usuario']['id_usuario'])) {
    $perfilModel = new \App\Natys\Models\Perfil();
    $resultadoUltimoAcceso = $perfilModel->manejarAccion('ultimo_acceso', json_encode([
        'id' => $_SESSION['s_usuario']['id_usuario'],
    ]));
    if (is_array($resultadoUltimoAcceso)
        && !empty($resultadoUltimoAcceso['status'])
        && !empty($resultadoUltimoAcceso['fecha_ultimo_acceso'])) {
        $timestampUltimoAcceso = strtotime($resultadoUltimoAcceso['fecha_ultimo_acceso']);
        if ($timestampUltimoAcceso !== false) {
            $ultimoAcceso = date('Y-m-d h:i:s A', $timestampUltimoAcceso);
        }
    }
}
$datosDashboardClinico = null;
$errorDashboardClinico = null;
if ($rutaClinica === 'dashboard') {
    require_once dirname(__DIR__, 2) . '/config/config.php';
    try {
        $conexionDashboard = new PDO(
            natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO),
            DB_USER_NEGOCIO,
            DB_PASS_NEGOCIO,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $zonaHorariaDashboard = new DateTimeZone('America/Caracas');
        $hoyDashboard = new DateTimeImmutable('today', $zonaHorariaDashboard);
        $inicioHoy = $hoyDashboard->format('Y-m-d H:i:s');
        $finHoy = $hoyDashboard->modify('+1 day')->format('Y-m-d H:i:s');
        $inicioMes = $hoyDashboard->modify('first day of this month')->format('Y-m-d H:i:s');
        $finMes = $hoyDashboard->modify('first day of next month')->format('Y-m-d H:i:s');
        $inicioGrafica = $hoyDashboard->modify('first day of this month')->modify('-11 months');
        $finGrafica = $hoyDashboard->modify('first day of next month');

        $consultaResumen = $conexionDashboard->prepare("
            SELECT
                (SELECT COUNT(DISTINCT c.id_paciente)
                 FROM citas c
                 WHERE c.inicio >= :citas_inicio AND c.inicio < :citas_fin
                   AND c.estado IN ('programada', 'confirmada')) AS pacientes_en_espera_hoy,
                (SELECT COUNT(*)
                 FROM consultas c
                 WHERE c.fecha_atencion >= :consultas_inicio AND c.fecha_atencion < :consultas_fin
                   AND c.estado <> 'anulada'
                   AND NOT EXISTS (
                       SELECT 1
                       FROM informes i
                       INNER JOIN versiones_informe vi ON vi.id_informe = i.id_informe
                       WHERE i.id_consulta = c.id_consulta AND vi.estado = 'emitido'
                   )) AS consultas_sin_informe_hoy,
                (SELECT COUNT(DISTINCT c.id_paciente)
                 FROM consultas c
                 WHERE c.fecha_atencion >= :atendidas_inicio AND c.fecha_atencion < :atendidas_fin
                   AND c.estado = 'finalizada') AS pacientes_atendidos_hoy,
                (SELECT COUNT(*)
                 FROM estudios e
                 INNER JOIN tipos_estudio te ON te.id_tipo_estudio = e.id_tipo_estudio
                 WHERE e.fecha_estudio >= :ecos_inicio AND e.fecha_estudio < :ecos_fin
                   AND e.estado = 'realizado'
                   AND (LOWER(te.nombre) LIKE '%eco%' OR LOWER(te.nombre) LIKE '%ultra%')) AS ecosonogramas_mes,
                (SELECT COUNT(*)
                 FROM estudios e
                 INNER JOIN tipos_estudio te ON te.id_tipo_estudio = e.id_tipo_estudio
                 WHERE e.fecha_estudio >= :colpos_inicio AND e.fecha_estudio < :colpos_fin
                   AND e.estado = 'realizado'
                   AND LOWER(te.nombre) LIKE '%colposcopia%') AS colposcopias_mes,
                (SELECT COUNT(DISTINCT i.id_informe)
                 FROM informes i
                 INNER JOIN versiones_informe vi ON vi.id_informe = i.id_informe
                 WHERE vi.fecha_emision >= :informes_inicio AND vi.fecha_emision < :informes_fin
                   AND vi.estado = 'emitido'
                   AND REPLACE(LOWER(i.tipo), 'é', 'e') LIKE '%medico%') AS informes_medicos_emitidos_mes
        ");
        $consultaResumen->execute([
            ':citas_inicio' => $inicioHoy,
            ':citas_fin' => $finHoy,
            ':consultas_inicio' => $inicioHoy,
            ':consultas_fin' => $finHoy,
            ':atendidas_inicio' => $inicioHoy,
            ':atendidas_fin' => $finHoy,
            ':ecos_inicio' => $inicioMes,
            ':ecos_fin' => $finMes,
            ':colpos_inicio' => $inicioMes,
            ':colpos_fin' => $finMes,
            ':informes_inicio' => $inicioMes,
            ':informes_fin' => $finMes,
        ]);
        $resumenDashboard = $consultaResumen->fetch(PDO::FETCH_ASSOC);
        if ($resumenDashboard === false) {
            throw new RuntimeException('No se pudo obtener el resumen clínico.');
        }

        $consultaMeses = $conexionDashboard->prepare("
            SELECT DATE_FORMAT(fecha_atencion, '%Y-%m') AS mes, COUNT(*) AS total
            FROM consultas
            WHERE fecha_atencion >= :inicio AND fecha_atencion < :fin
              AND estado <> 'anulada'
            GROUP BY DATE_FORMAT(fecha_atencion, '%Y-%m')
        ");
        $consultaMeses->execute([
            ':inicio' => $inicioGrafica->format('Y-m-d H:i:s'),
            ':fin' => $finGrafica->format('Y-m-d H:i:s'),
        ]);
        $totalesPorMes = [];
        foreach ($consultaMeses->fetchAll(PDO::FETCH_ASSOC) as $filaMes) {
            $totalesPorMes[$filaMes['mes']] = (int) $filaMes['total'];
        }

        $etiquetasMeses = [];
        $valoresMeses = [];
        for ($indiceMes = 0; $indiceMes < 12; $indiceMes++) {
            $mesDashboard = $inicioGrafica->modify("+{$indiceMes} months");
            $claveMes = $mesDashboard->format('Y-m');
            $etiquetasMeses[] = $mesDashboard->format('m/Y');
            $valoresMeses[] = $totalesPorMes[$claveMes] ?? 0;
        }

        $consultaEstudios = $conexionDashboard->prepare("
            SELECT te.nombre AS tipo, COUNT(*) AS total
            FROM estudios e
            INNER JOIN tipos_estudio te ON te.id_tipo_estudio = e.id_tipo_estudio
            WHERE e.fecha_estudio >= :inicio AND e.fecha_estudio < :fin
              AND e.estado <> 'anulado'
            GROUP BY te.id_tipo_estudio, te.nombre
            ORDER BY total DESC, te.nombre
        ");
        $consultaEstudios->execute([
            ':inicio' => $inicioGrafica->format('Y-m-d H:i:s'),
            ':fin' => $finGrafica->format('Y-m-d H:i:s'),
        ]);
        $filasEstudios = $consultaEstudios->fetchAll(PDO::FETCH_ASSOC);

        $datosDashboardClinico = [
            'resumen' => array_map('intval', $resumenDashboard),
            'consultas_por_mes' => [
                'labels' => $etiquetasMeses,
                'values' => $valoresMeses,
            ],
            'estudios_por_tipo' => [
                'labels' => array_column($filasEstudios, 'tipo'),
                'values' => array_map('intval', array_column($filasEstudios, 'total')),
            ],
        ];
        try {
            $datosDashboardClinico['ocho_metricas'] = \App\Natys\Models\DashboardMetricasClinica::consultar($conexionDashboard, $inicioMes, $finMes, $inicioHoy, $finHoy);
        } catch (Throwable $errorMetricas) {
            error_log('Métricas adicionales: ' . $errorMetricas->getMessage());
            $datosDashboardClinico['ocho_metricas'] = null;
        }
    } catch (PDOException $e) {
        error_log('Error al cargar dashboard clínico: ' . $e->getMessage());
        $errorDashboardClinico = 'Verifica que la base de datos clínica esté conectada y tenga las tablas necesarias.';
    } catch (RuntimeException $e) {
        error_log('Error al cargar dashboard clínico: ' . $e->getMessage());
        $errorDashboardClinico = 'No se pudieron obtener los indicadores clínicos.';
    }
}
$avatarUsuario = (string) ($_SESSION['s_usuario']['img_usuario'] ?? '');
if (!preg_match('#\Aassets/img/perfiles/[a-zA-Z0-9._-]+\z#', $avatarUsuario)
    || !is_file(dirname(__DIR__, 2) . '/' . $avatarUsuario)) {
    $avatarUsuario = 'assets/img/perfiles/default.png';
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($tituloClinico, ENT_QUOTES, 'UTF-8') ?> | Gastroclínica Eddymar</title>
    <script src="assets/js/theme-critical.js?v=2"></script>
    <link rel="icon" href="assets/img/gastroclinica/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/stylesModules/clinica-base.css">
    <?php if (in_array($rutaClinica, ['dashboard', 'reportes_generales_clinica', 'reportes_estadisticos_clinica'], true)): ?><link rel="stylesheet" href="assets/css/stylesModules/dashboard-clinico.css"><?php endif; ?>
    <?php if (in_array($rutaClinica, ['mi_perfil_clinica', 'datos_personales_clinica', 'perfil_paciente_clinica'], true)): ?><link rel="stylesheet" href="assets/css/stylesModules/perfil-clinico.css"><?php endif; ?>
    <link rel="stylesheet" href="assets/css/stylesModules/clinica-shell.css">
    <link rel="stylesheet" href="assets/css/stylesModules/clinica-typography.css">
    <link rel="stylesheet" href="assets/css/stylesModules/clinica-tablas.css">
    <?php if ($rutaClinica==='billetera_clinica'): ?><link rel="stylesheet" href="assets/css/driver/driver.css"><link rel="stylesheet" href="assets/css/stylesModules/billetera.css"><script src="assets/js/driver/driver.js" defer></script><script src="assets/js/billetera-clinica.js" defer></script><?php endif; ?>
    <?php if ($rutaClinica==='embarazos_clinica'): ?><link rel="stylesheet" href="assets/css/stylesModules/obstetricia.css"><?php endif; ?>
    <link rel="stylesheet" href="assets/css/tablas-moviles.css">
    <script src="assets/js/tablas-moviles.js" defer></script>
    <?php if (in_array($rutaClinica, ['pacientes', 'historia', 'imagenes'], true)): ?><link rel="stylesheet" href="assets/css/stylesModules/detalle-clinico.css"><?php endif; ?>
</head>
<body>
<div class="clinic-layout">
    <aside class="clinic-sidebar">
        <a class="clinic-brand" href="index.php?url=dashboard"><img src="assets/img/gastroclinica/logo.png" alt="" width="68" height="68"><span>Dra. Eddymar<br>Pérez Martos</span></a>
        <nav aria-label="Módulos del sistema">
            <?php foreach ($gruposClinicos as $grupo => $modulos): ?>
                <?php if ($grupo === 'Inicio'): ?>
                    <?php foreach ($modulos as $ruta => [$nombre]): ?>
                        <a class="clinic-nav-link <?= $ruta === $rutaClinica ? 'active' : '' ?>" href="index.php?url=<?= urlencode($ruta) ?>" <?= $ruta === $rutaClinica ? 'aria-current="page"' : '' ?>><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <details class="clinic-nav-group" <?= array_key_exists($rutaClinica, $modulos) ? 'open' : '' ?>>
                        <summary class="clinic-nav-heading"><?= htmlspecialchars($grupo, ENT_QUOTES, 'UTF-8') ?></summary>
                        <div class="clinic-nav-items">
                            <?php foreach ($modulos as $ruta => [$nombre]): ?>
                                <?php if ($grupo === 'Administración y finanzas' && !in_array($ruta, ['pagos_clinica','cargos_clinica','billetera_clinica'], true)) continue; ?>
                                <a class="clinic-nav-link <?= $ruta === $rutaClinica ? 'active' : '' ?>" href="index.php?url=<?= urlencode($ruta) ?>" <?= $ruta === $rutaClinica ? 'aria-current="page"' : '' ?>><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></a>
                            <?php endforeach; ?>
                        </div>
                    </details>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <form class="clinic-logout-form" method="post" action="index.php?url=autenticator&action=cerrar"><button class="clinic-exit" type="submit">Cerrar sesión</button></form>
    </aside>
    <main class="clinic-main">
        <header class="clinic-topbar">
            <div class="clinic-top-left"><a class="clinic-top-brand" href="index.php?url=dashboard"><img src="assets/img/gastroclinica/logo.png" alt="" width="38" height="38"><span>Gastroclínica Eddymar</span></a></div>
            <div class="clinic-top-actions">
                <div class="clinic-rates" aria-label="Tasas de referencia"><span>Binance USDT <strong id="binance_value" aria-live="polite">— Bs/USDT</strong><a class="clinic-rates-credit" href="https://criptoya.com/ve" target="_blank" rel="noopener noreferrer" aria-label="Fuente de Binance USDT: CriptoYa" title="Fuente: CriptoYa">ⓘ</a></span><i aria-hidden="true"></i><span>BCV <strong id="dolar_value" aria-live="polite">— Bs/$</strong></span><a class="clinic-rates-credit" href="https://dolarapi.com/" target="_blank" rel="noopener noreferrer" aria-label="Fuente de BCV: DolarApi" title="Fuente: DolarApi">ⓘ</a></div>
                <details class="clinic-popover clinic-notifications"><summary class="clinic-icon-button" aria-label="Notificaciones" title="Notificaciones"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg><span id="clinic-notification-count" aria-live="polite"></span></summary><div class="clinic-popover-panel"><strong>Notificaciones</strong><p id="clinic-notification-preview">Consulta los avisos de tu cuenta.</p><a href="index.php?url=notificaciones_clinica">Ver notificaciones</a></div></details>
                <button class="clinic-icon-button clinic-theme-button" type="button" aria-label="Activar modo oscuro" title="Cambiar modo claro u oscuro"><span class="theme-icon" aria-hidden="true">☾</span></button>
                <details class="clinic-popover clinic-profile"><summary class="clinic-profile-trigger"><img src="<?= htmlspecialchars($avatarUsuario, ENT_QUOTES, 'UTF-8') ?>" alt="" width="38" height="38"><span class="clinic-profile-identity"><strong><?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($correoUsuario, ENT_QUOTES, 'UTF-8') ?></small></span><span class="clinic-profile-chevron" aria-hidden="true">⌄</span></summary><div class="clinic-popover-panel"><a href="index.php?url=mi_perfil_clinica">Mi perfil</a><a href="index.php?url=datos_personales_clinica">Datos personales</a><form method="post" action="index.php?url=autenticator&action=cerrar"><button type="submit">Cerrar sesión</button></form></div></details>
            </div>
        </header>
        <section class="clinic-content <?= $rutaClinica === 'dashboard' ? 'clinic-content-dashboard' : '' ?> <?= in_array($rutaClinica, ['mi_perfil_clinica', 'datos_personales_clinica', 'perfil_paciente_clinica'], true) ? 'clinic-content-profile' : '' ?> <?= $esVistaListado ? 'clinic-content-list' : '' ?>">
            <?php if ($rutaClinica === 'dashboard'): ?>
                <script src="assets/js/plugin/chart.js/chart.min.js" defer></script>
                <?php require __DIR__ . '/partials/dashboardClinico.php'; ?>
            <?php elseif ($rutaClinica === 'ejemplo_tipografia_clinica'): ?>
                <?php require __DIR__ . '/partials/ejemploTipografiaClinica.php'; ?>
            <?php elseif (in_array($rutaClinica, ['mi_perfil_clinica', 'datos_personales_clinica', 'perfil_paciente_clinica'], true)): ?>
                <?php require __DIR__ . '/partials/perfilClinico.php'; ?>
            <?php elseif (in_array($rutaClinica, ['reportes_generales_clinica', 'reportes_estadisticos_clinica'], true)): ?>
                <?php require __DIR__ . '/partials/reportesClinicos.php'; ?>
            <?php elseif ($rutaClinica === 'notificaciones_clinica'): ?>
                <?php require __DIR__ . '/partials/notificacionesClinicas.php'; ?>
            <?php elseif ($rutaClinica === 'embarazos_clinica'): ?>
                <?php require __DIR__ . '/partials/obstetriciaClinica.php'; ?>
            <?php elseif (!empty($esModuloFinanzas)): ?>
                <?php require __DIR__ . '/partials/finanzasModulo.php'; ?>
            <?php else: ?>
                <?php require __DIR__ . '/partials/tablaModuloClinico.php'; ?>
            <?php endif; ?>
        </section>
    </main>
</div>
<script src="assets/js/theme-manager.js?v=2" defer></script>
<script src="assets/js/clinica-shell.js" defer></script>
<script src="assets/js/clinica-formularios.js" defer></script>
<script src="api/DolarApi.js" defer></script>
<script src="api/PrecioDual.js" defer></script>
<script src="assets/js/notificaciones-clinicas.js" defer></script>
<?php if (in_array($rutaClinica, ['pacientes', 'historia', 'imagenes'], true)): ?><script src="assets/js/detalle-clinico.js" defer></script><?php endif; ?>
</body>
</html>
