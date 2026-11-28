<?php
require dirname(__DIR__) . '/config/config.php';
require dirname(__DIR__) . '/lib/fpdf.php';
require dirname(__DIR__) . '/app/utils/PlantillaInformeClinico.php';
require dirname(__DIR__) . '/app/models/ReportesPorModuloClinica.php';
require dirname(__DIR__) . '/app/models/DashboardMetricasClinica.php';

use App\Natys\Models\DashboardMetricasClinica;
use App\Natys\Models\ReportesPorModuloClinica;
use App\Natys\utils\PlantillaInformeClinico;

$negocio = new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO), DB_USER_NEGOCIO, DB_PASS_NEGOCIO, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
$seguridad = new PDO(natysMariaDbDsn(DB_HOST_SECURITY, DB_PORT_SECURITY, DB_NAME_SECURITY), DB_USER_SECURITY, DB_PASS_SECURITY, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
$hoy = new DateTimeImmutable('today', new DateTimeZone('America/Caracas'));
$desde = $hoy->modify('first day of this month')->format('Y-m-d');
$hasta = $hoy->format('Y-m-d');
$inicio = $desde . ' 00:00:00';
$fin = $hoy->modify('+1 day')->format('Y-m-d H:i:s');
$datos = DashboardMetricasClinica::consultar($negocio, $inicio, $fin, $hoy->format('Y-m-d H:i:s'), $fin, true);
$modulos = ReportesPorModuloClinica::consultar($negocio, $seguridad, 'todos', $inicio, $fin);
$fallos = array_keys(array_filter($modulos, static fn($dato) => isset($dato['error'])));
if ($fallos) throw new RuntimeException('Módulos con errores: ' . implode(', ', $fallos));
$pdf = new PlantillaInformeClinico('P','mm','Letter');
$pdf->generarGraficos('todos', $datos, $modulos, $desde, $hasta);
$salida = $pdf->Output('S');
if (!str_starts_with($salida, '%PDF-')) throw new RuntimeException('Salida PDF inválida');
if (getenv('REPORTES_PDF_MUESTRA') === '1') {
    $directorio = dirname(__DIR__) . '/tmp/pdfs';
    if (!is_dir($directorio)) mkdir($directorio, 0775, true);
    file_put_contents($directorio . '/reporte-estadistico-tabla.pdf', $salida);
}
echo 'PDF estadístico completo válido; módulos: ', count($modulos), '; bytes: ', strlen($salida), PHP_EOL;
foreach (['nuevos', 'edades', 'diagnosticos', 'metodos', 'modulos'] as $clave) {
    $pdf = new PlantillaInformeClinico('P','mm','Letter');
    $pdf->generarGraficos($clave, $datos, $modulos, $desde, $hasta);
    if (!str_starts_with($pdf->Output('S'), '%PDF-')) throw new RuntimeException('Gráfico PDF inválido: ' . $clave);
    echo 'Gráfico ', $clave, ': ', count($datos[$clave] ?? ($clave === 'modulos' ? $modulos : [])), ' filas', PHP_EOL;
}
$modulosGenerales = ReportesPorModuloClinica::consultar($negocio, $seguridad, 'todos', $inicio, $fin, true);
$fallos = array_keys(array_filter($modulosGenerales, static fn($dato) => isset($dato['error'])));
if ($fallos) throw new RuntimeException('Tablas con errores: ' . implode(', ', $fallos));
foreach ($modulosGenerales as $clave => $modulo) {
    if (count($modulo['filas']) !== $modulo['total']) throw new RuntimeException('Filas incompletas en ' . $clave);
}
$pdf = new PlantillaInformeClinico('P','mm','Letter');
$pdf->generarModulos(true, $modulosGenerales, $datos, $desde, $hasta);
if (!str_starts_with($pdf->Output('S'), '%PDF-')) throw new RuntimeException('PDF general inválido');
echo 'PDF general completo válido', PHP_EOL;
$pdf = new PlantillaInformeClinico('P','mm','Letter');
$pdf->generarModulos(true, ['pacientes' => $modulosGenerales['pacientes']], null, $desde, $hasta);
$pdfPacientes = $pdf->Output('S');
if (!str_starts_with($pdfPacientes, '%PDF-')) throw new RuntimeException('PDF individual inválido');
if (getenv('REPORTES_PDF_MUESTRA') === '1') {
    $directorio = dirname(__DIR__) . '/tmp/pdfs';
    if (!is_dir($directorio)) mkdir($directorio, 0775, true);
    file_put_contents($directorio . '/reporte-pacientes-tabla.pdf', $pdfPacientes);
}
echo 'PDF individual de pacientes válido', PHP_EOL;
foreach (['consultas', 'estudios', 'informes', 'cobrado', 'saldo'] as $clave) {
    $pdf = new PlantillaInformeClinico('P','mm','Letter');
    $pdf->generarIndicador($clave, $datos, $desde, $hasta);
    if (!str_starts_with($pdf->Output('S'), '%PDF-')) throw new RuntimeException('Indicador PDF inválido: ' . $clave);
}
echo 'Cinco indicadores individuales válidos', PHP_EOL;
$largas = [];
for ($i = 1; $i <= 120; $i++) {
    $largas[] = ['c0' => 'CI ' . $i, 'c1' => 'Paciente con nombre largo de verificación ' . $i, 'c2' => '0412-000-00-00', 'c3' => 'HC-' . $i, 'c4' => $hoy->format('Y-m-d H:i:s')];
}
$pdf = new PlantillaInformeClinico('P','mm','Letter');
$pdf->generarModulos(true, ['pacientes' => [
    'titulo' => 'Pacientes', 'total' => count($largas), 'columnas' => ['Documento','Paciente','Teléfono','Historia','Registro'], 'filas' => $largas, 'sinFecha' => false,
]], null, $desde, $hasta);
if ($pdf->PageNo() < 2 || !str_starts_with($pdf->Output('S'), '%PDF-')) throw new RuntimeException('Paginación de tablas inválida');
echo 'Paginación de tabla larga válida: ', $pdf->PageNo(), ' páginas', PHP_EOL;
