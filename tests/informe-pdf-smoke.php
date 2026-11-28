<?php
require dirname(__DIR__) . '/lib/fpdf.php';
require dirname(__DIR__) . '/app/utils/PlantillaInformeClinico.php';
$pdf = new \App\Natys\utils\PlantillaInformeClinico('P','mm','Letter');
$pdf->generar([
    'informe' => ['id_informe'=>1,'tipo'=>'Ecosonograma transvaginal','id_consulta'=>1,'fecha_atencion'=>'2026-11-23','motivo'=>'Control ginecológico','nombres'=>'Paciente','apellidos'=>'de prueba','tipo_documento'=>'CI','numero_documento'=>'12345678','fecha_nacimiento'=>'1990-01-01','numero_historia'=>'HC-001','gestas'=>1,'cesareas'=>0,'abortos'=>0,'id_version'=>1,'numero_version'=>1,'estado'=>'emitido','fecha_emision'=>'2026-11-23','conclusion'=>'Hallazgos descritos en las secciones.','recomendaciones'=>'Control posterior.'],
    'secciones' => [['titulo'=>'Vejiga','contenido'=>'Paredes sin alteraciones observadas.'],['titulo'=>'Útero','contenido'=>'Descripción clínica de ejemplo para verificar el diseño del documento.']],
    'diagnosticos' => [['descripcion'=>'Diagnóstico de prueba']],
    'imagenes' => [],
]);
$destino = dirname(__DIR__) . '/tmp/pdfs/informe-clinico-prueba.pdf';
if (!is_dir(dirname($destino))) mkdir(dirname($destino), 0775, true);
$pdf->Output('F', $destino);
echo $destino, PHP_EOL;
$resumen = new \App\Natys\utils\PlantillaInformeClinico('P','mm','Letter');
$resumen->generarResumen(true, ['actividad'=>['consultas'=>12,'estudios'=>5,'informes'=>4],'cobrado_hoy'=>25,'cobrado_mes'=>120,'saldo'=>40]);
$resumen->Output('F', dirname(__DIR__) . '/tmp/pdfs/reporte-general-prueba.pdf');
$estadistico = new \App\Natys\utils\PlantillaInformeClinico('P','mm','Letter');
$estadistico->generarResumen(false, ['nuevos'=>[['etiqueta'=>'Nuevos','total'=>3]],'edades'=>[['etiqueta'=>'30 a 39','total'=>5]],'diagnosticos'=>[['etiqueta'=>'Control','total'=>2]],'metodos'=>[['etiqueta'=>'Efectivo','total'=>25]],'horas'=>12,'tasa_informes'=>80]);
$estadistico->Output('F', dirname(__DIR__) . '/tmp/pdfs/reporte-estadistico-prueba.pdf');
$modulos = ['pacientes' => ['titulo'=>'Pacientes','total'=>2,'estados'=>[['etiqueta'=>'Activo','total'=>2]],'recientes'=>[['etiqueta'=>'Paciente de prueba','fecha'=>'2026-11-28']],'tendencia'=>[['etiqueta'=>'2026-11','total'=>2]]]];
$individual = new \App\Natys\utils\PlantillaInformeClinico('P','mm','Letter');
$individual->generarModulos(true, $modulos, null);
$individual->Output('F', dirname(__DIR__) . '/tmp/pdfs/reporte-modulo-prueba.pdf');
$todos = new \App\Natys\utils\PlantillaInformeClinico('P','mm','Letter');
$todos->generarModulos(false, $modulos, ['actividad'=>['consultas'=>2,'estudios'=>1,'informes'=>1],'cobrado_mes'=>25,'saldo'=>5]);
$todos->Output('F', dirname(__DIR__) . '/tmp/pdfs/reporte-todos-prueba.pdf');
