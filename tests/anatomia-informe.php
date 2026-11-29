<?php
require dirname(__DIR__) . '/lib/fpdf.php';
require dirname(__DIR__) . '/app/utils/PlantillaInformeClinico.php';

use App\Natys\utils\PlantillaInformeClinico;

$medida = static fn($nombre, $valor) => compact('nombre','valor') + ['unidad'=>'cm'];
$organo = static fn($nombre, $lateralidad, $mediciones) => compact('nombre','lateralidad','mediciones') + ['descripcion'=>''];
$estudio = ['id_estudio'=>8, 'nombre'=>'Ecosonograma transvaginal', 'estado'=>'realizado', 'fecha_estudio'=>'2026-01-02',
    'observaciones'=>'Utero en AVF. Ovario derecho visible, ovario izquierdo no visto.',
    'hallazgos'=>[
        $organo('Ovario','derecha',[$medida('Medida 1','1.420'),$medida('Medida 2','0.700')]),
        $organo('Utero','no_aplica',[$medida('Transverso uterino','2.4'),$medida('Longitudinal','5.1')]),
    ]];
$datos = ['informe'=>['tipo'=>'Ecosonograma','id_informe'=>8,'numero_version'=>1,'nombres'=>'Prueba','apellidos'=>'PDF','estado'=>'borrador','conclusion'=>'CONCLUSION_FINAL'],
    'estudios'=>[$estudio], 'secciones'=>[['titulo'=>'Vejiga','contenido'=>'Paredes descritas.'], ['titulo'=>'Ecosonograma transvaginal · conclusión','contenido'=>'CONCLUSION_ECO']], 'diagnosticos'=>[['descripcion'=>'DIAGNOSTICO_1']]];
$pdf = new PlantillaInformeClinico('P','mm','Letter');
$pdf->SetCompression(false);
$pdf->generar($datos);
$bytes = $pdf->Output('S');
$pos = 0;
foreach (['VEJIGA','Paredes descritas.','ÚTERO','en AVF','Long.: 5,1 cm × Transv.: 2,4 cm','OVARIO DERECHO','visible','1,42 cm × 0,7 cm','OVARIO IZQUIERDO','no visto.', 'CONCLUSIÓN','CONCLUSION_ECO','CONCLUSION_FINAL','DIAGNOSTICO_1'] as $orden) {
    $indice = strpos($bytes, iconv('UTF-8','Windows-1252',$orden), $pos);
    if ($indice === false) throw new RuntimeException("Falta o está fuera de orden: $orden");
    $pos = $indice + 1;
}
$estudio['observaciones'] = 'Útero de aspecto descrito. No se descarta otra alteración.';
$bloques = \App\Natys\utils\AnatomiaInforme::bloques($estudio, []);
if (end($bloques)['descripcion'] !== $estudio['observaciones']) throw new RuntimeException('Se perdió el contexto de una nota libre.');
echo "OK: descripción, ejes parciales, medidas sin eje y conclusión en orden.\n";
