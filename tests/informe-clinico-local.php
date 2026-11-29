<?php
// Verificación de lectura en MariaDB local; no modifica registros clínicos.
require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/lib/fpdf.php';
require dirname(__DIR__) . '/app/utils/PlantillaInformeClinico.php';
require dirname(__DIR__) . '/app/utils/PlantillaHistoriaClinica.php';
use App\Natys\Models\InformeClinicoPdf;
use App\Natys\Models\DetallePacienteClinico;
use App\Natys\Models\ListadoNegocioClinico;
use App\Natys\utils\PlantillaInformeClinico;

$datos = (new InformeClinicoPdf())->datos(6);
if (!$datos) throw new RuntimeException('Informe #6 no encontrado');
$perfil = (new DetallePacienteClinico())->perfil((int) $datos['informe']['id_paciente']);
if (!array_key_exists('sexo', $perfil['paciente']) || !array_key_exists('ocupacion', $perfil['paciente']) || !is_int($perfil['paciente']['edad'])) throw new RuntimeException('Ficha incompleta');
foreach (['activos','inactivos','todos'] as $filtro) {
    $historia = (new ListadoNegocioClinico())->manejarAccion('consultar', ['modulo'=>'historia','filtro'=>$filtro]);
    if (!$historia['status']) throw new RuntimeException('No se pudo consultar la historia: ' . $filtro);
}
$pdf = new PlantillaInformeClinico('P','mm','Letter');
$pdf->generar($datos);
$dir = dirname(__DIR__) . '/output/pdf';
if (!is_dir($dir)) mkdir($dir,0775,true);
$pdf->Output('F', $dir . '/Informe-clinico-6-completo.pdf');
$historiaPdf = new \App\Natys\utils\PlantillaHistoriaClinica('P','mm','Letter');
$historiaPdf->generarHistoria($perfil);
$historiaPdf->Output('F', $dir . '/Historia-clinica-' . $datos['informe']['id_paciente'] . '.pdf');
foreach (['activos','inactivos','todos'] as $filtro) {
    $anotaciones = (new ListadoNegocioClinico())->manejarAccion('consultar', ['modulo'=>'anotaciones_historia','filtro'=>$filtro]);
    if (!$anotaciones['status']) throw new RuntimeException('No se pudo consultar anotaciones');
}
echo 'OK: datos de informe #6, edad, sexo, ocupación, filtros de historia y PDF con ', $pdf->PageNo(), ' páginas.', PHP_EOL;
echo 'OK: historia independiente con ', count($perfil['consultas']), ' atención(es) y ', $historiaPdf->PageNo(), ' páginas.', PHP_EOL;
