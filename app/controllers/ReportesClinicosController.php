<?php
namespace App\Natys\Controllers;

use App\Natys\Models\DashboardMetricasClinica;
use App\Natys\Models\ReportesPorModuloClinica;
use PDO;

class ReportesClinicosController {
    public function __construct() {
        if (empty($_SESSION['s_usuario'])) { header('Location: index.php?url=autenticator'); return; }
        if (strcasecmp((string) ($_SESSION['s_usuario']['rol_usuario'] ?? ''), 'Superusuario') !== 0) { http_response_code(403); require 'app/views/error/403.php'; return; }
        $ruta = (string) ($_GET['url'] ?? '');
        if (!in_array($ruta, ['reportes_generales_clinica','reportes_estadisticos_clinica'], true)) { http_response_code(404); return; }
        $moduloReporte = (string) ($_GET['modulo'] ?? 'todos');
        if ($moduloReporte !== 'todos' && !array_key_exists($moduloReporte, ReportesPorModuloClinica::definiciones())) { http_response_code(400); echo 'Módulo de reporte inválido.'; return; }
        $graficoReporte = (string) ($_GET['grafico'] ?? '');
        if ($graficoReporte !== '' && ($ruta !== 'reportes_estadisticos_clinica' || !in_array($graficoReporte, ['todos', 'nuevos', 'edades', 'diagnosticos', 'metodos', 'modulos'], true))) { http_response_code(400); echo 'Gráfico de reporte inválido.'; return; }
        $indicadorReporte = (string) ($_GET['indicador'] ?? '');
        if ($indicadorReporte !== '' && ($ruta !== 'reportes_generales_clinica' || !in_array($indicadorReporte, ['consultas', 'estudios', 'informes', 'cobrado', 'saldo'], true))) { http_response_code(400); echo 'Indicador de reporte inválido.'; return; }
        $zona = new \DateTimeZone('America/Caracas');
        $hoy = new \DateTimeImmutable('today', $zona);
        $desdeReporte = (string) ($_GET['desde'] ?? $hoy->modify('first day of this month')->format('Y-m-d'));
        $hastaReporte = (string) ($_GET['hasta'] ?? $hoy->format('Y-m-d'));
        $leerFecha = static function (string $valor) use ($zona): ?\DateTimeImmutable {
            $fecha = \DateTimeImmutable::createFromFormat('!Y-m-d', $valor, $zona);
            return $fecha !== false && $fecha->format('Y-m-d') === $valor ? $fecha : null;
        };
        $desdeFecha = $leerFecha($desdeReporte); $hastaFecha = $leerFecha($hastaReporte);
        if ($desdeFecha === null || $hastaFecha === null || $desdeFecha > $hastaFecha) { http_response_code(400); echo 'Rango de fechas inválido.'; return; }
        $inicio = $desdeFecha->format('Y-m-d H:i:s');
        $fin = $hastaFecha->modify('+1 day')->format('Y-m-d H:i:s');
        $accionReporte = (string) ($_GET['action'] ?? '');
        if (!in_array($accionReporte, ['', 'preview', 'pdf'], true)) { http_response_code(400); return; }
        if ($accionReporte === 'preview') { require 'app/views/partials/previsualizarReporteClinico.php'; return; }
        require_once dirname(__DIR__, 2) . '/config/config.php';
        $datosReportes = null; $errorReportes = null;
        try {
            $db = new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO), DB_USER_NEGOCIO, DB_PASS_NEGOCIO, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
            try {
                $datosReportes = DashboardMetricasClinica::consultar($db, $inicio, $fin, $hoy->format('Y-m-d H:i:s'), $hoy->modify('+1 day')->format('Y-m-d H:i:s'), true);
                $stmt = $db->prepare("SELECT (SELECT COUNT(*) FROM consultas WHERE fecha_atencion >= :ci AND fecha_atencion < :cf AND estado <> 'anulada') consultas, (SELECT COUNT(*) FROM estudios WHERE fecha_estudio >= :ei AND fecha_estudio < :ef AND estado = 'realizado') estudios, (SELECT COUNT(*) FROM versiones_informe WHERE fecha_emision >= :ii AND fecha_emision < :ifin AND estado = 'emitido') informes");
                $stmt->execute(['ci'=>$inicio,'cf'=>$fin,'ei'=>$inicio,'ef'=>$fin,'ii'=>$inicio,'ifin'=>$fin]);
                $datosReportes['actividad'] = $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (\Throwable $e) { error_log('Resumen de reportes: ' . $e->getMessage()); $datosReportes = null; }
            try {
                $seguridad = new PDO(natysMariaDbDsn(DB_HOST_SECURITY, DB_PORT_SECURITY, DB_NAME_SECURITY), DB_USER_SECURITY, DB_PASS_SECURITY, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
            } catch (\Throwable $e) { $seguridad = null; error_log('Reportes de seguridad: ' . $e->getMessage()); }
            $modulosReportados = ReportesPorModuloClinica::consultar($db, $seguridad, $moduloReporte, $inicio, $fin, $accionReporte === 'pdf' && $ruta === 'reportes_generales_clinica' && $indicadorReporte === '');
            if ($accionReporte === 'pdf') {
                require_once dirname(__DIR__, 2) . '/lib/fpdf.php';
                require_once dirname(__DIR__) . '/utils/PlantillaInformeClinico.php';
                $pdf = new \App\Natys\utils\PlantillaInformeClinico('P','mm','Letter');
                if ($graficoReporte !== '') {
                    $pdf->generarGraficos($graficoReporte, $datosReportes ?? [], $modulosReportados, $desdeReporte, $hastaReporte);
                } elseif ($indicadorReporte !== '') {
                    $pdf->generarIndicador($indicadorReporte, $datosReportes ?? [], $desdeReporte, $hastaReporte);
                } else {
                    $pdf->generarModulos($ruta === 'reportes_generales_clinica', $modulosReportados, $moduloReporte === 'todos' ? $datosReportes : null, $desdeReporte, $hastaReporte);
                }
                header('Cache-Control: private, no-store');
                $nombreArchivo = ($ruta === 'reportes_generales_clinica' ? 'Reporte-general-' : 'Reporte-estadistico-') . ($graficoReporte !== '' ? 'grafico-' . $graficoReporte : ($indicadorReporte !== '' ? 'indicador-' . $indicadorReporte : $moduloReporte)) . '-' . $hoy->format('Y-m') . '.pdf';
                $pdf->Output(($_GET['descargar'] ?? '') === '1' ? 'D' : 'I', $nombreArchivo);
                return;
            }
        } catch (\Throwable $e) { error_log('Reportes clínicos: ' . $e->getMessage()); if ($accionReporte === 'pdf') { http_response_code(503); echo 'No se pudo generar el PDF. Consulta el registro de errores del servidor.'; return; } $errorReportes = 'No se pudieron cargar los datos de reportes.'; }
        require 'app/views/clinicaModulo.php';
    }
}
