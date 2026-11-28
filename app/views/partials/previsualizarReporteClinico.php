<?php
$general = $ruta === 'reportes_generales_clinica';
$titulosGrafico = ['todos' => 'Todos los gráficos', 'nuevos' => 'Pacientes nuevos vs. recurrentes', 'edades' => 'Grupos etarios', 'diagnosticos' => 'Diagnósticos frecuentes', 'metodos' => 'Pagos por método', 'modulos' => 'Registros por módulo'];
$titulosIndicador = ['consultas' => 'Consultas', 'estudios' => 'Estudios realizados', 'informes' => 'Informes emitidos', 'cobrado' => 'Cobrado en el período', 'saldo' => 'Saldo pendiente'];
$titulo = $graficoReporte !== '' ? $titulosGrafico[$graficoReporte] : ($indicadorReporte !== '' ? $titulosIndicador[$indicadorReporte] : ($moduloReporte === 'todos' ? 'Todos los módulos' : \App\Natys\Models\ReportesPorModuloClinica::definiciones()[$moduloReporte][0]));
$parametros = ['url' => $ruta, 'modulo' => $moduloReporte, 'desde' => $desdeReporte, 'hasta' => $hastaReporte, 'action' => 'pdf'];
if ($graficoReporte !== '') $parametros['grafico'] = $graficoReporte;
if ($indicadorReporte !== '') $parametros['indicador'] = $indicadorReporte;
$archivo = 'index.php?' . http_build_query($parametros, '', '&', PHP_QUERY_RFC3986);
$volver = 'index.php?' . http_build_query(['url' => $ruta, 'modulo' => $moduloReporte, 'desde' => $desdeReporte, 'hasta' => $hastaReporte], '', '&', PHP_QUERY_RFC3986);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Previsualizar <?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        body{margin:0;font:16px Inter,Arial,sans-serif;background:#f8eef3;color:#402637}
        header{display:flex;justify-content:space-between;align-items:center;gap:1rem;padding:.8rem 1.2rem;background:#fff;border-bottom:2px solid #d4af37}
        header strong{color:#a3185b}nav{display:flex;gap:.5rem;flex-wrap:wrap}
        a{display:inline-block;padding:.6rem .8rem;border:1px solid #a3185b;border-radius:.5rem;color:#a3185b;text-decoration:none;font-weight:600}
        a.primary{background:#a3185b;color:#fff}iframe{display:block;width:100%;height:calc(100vh - 75px);border:0}
        @media(max-width:650px){header{align-items:start;flex-direction:column}iframe{height:calc(100vh - 130px)}}
    </style>
</head>
<body>
    <header><strong>Vista previa · <?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($desdeReporte, ENT_QUOTES, 'UTF-8') ?> al <?= htmlspecialchars($hastaReporte, ENT_QUOTES, 'UTF-8') ?></strong>
        <nav><a href="<?= htmlspecialchars($volver, ENT_QUOTES, 'UTF-8') ?>">Volver a reportes</a><a class="primary" href="<?= htmlspecialchars($archivo . '&descargar=1', ENT_QUOTES, 'UTF-8') ?>">Descargar PDF</a></nav>
    </header>
    <iframe src="<?= htmlspecialchars($archivo, ENT_QUOTES, 'UTF-8') ?>" title="Previsualización del PDF"></iframe>
</body>
</html>
