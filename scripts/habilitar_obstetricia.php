<?php
if (PHP_SAPI !== 'cli') {http_response_code(404);exit;}
require dirname(__DIR__).'/vendor/autoload.php';
require dirname(__DIR__).'/config/config.php';
$db=new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO,DB_PORT_NEGOCIO,DB_NAME_NEGOCIO),DB_USER_NEGOCIO,DB_PASS_NEGOCIO,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$db->exec(file_get_contents(dirname(__DIR__).'/bd/negocioBD/15_obstetricia.sql'));
if (in_array('--demo',$argv,true)) {
    if (!$db->query('SELECT MIN(id_persona) FROM profesionales')->fetchColumn()) throw new RuntimeException('Registra un profesional antes de cargar DEMO.');
    $db->exec(file_get_contents(dirname(__DIR__).'/bd/negocioBD/16_demo_obstetricia.sql'));
    $modelo=new App\Natys\Models\EmbarazoClinica($db);
    $filas=$db->query("SELECT o.* FROM datos_obstetricos_estudio o JOIN estudios es ON es.id_estudio=o.id_estudio JOIN embarazos e ON e.id_embarazo=o.id_embarazo JOIN personas p ON p.id_persona=e.id_paciente WHERE p.tipo_documento='DEMO' AND p.numero_documento='OB-001' AND es.observaciones IN ('[DEMO OB] Eco 1','[DEMO OB] Eco 2') AND o.id_informe IS NULL")->fetchAll(PDO::FETCH_ASSOC);
    foreach($filas as $fila) $modelo->guardar('eco',$fila,(int)$fila['id_dato'],(int)$fila['id_embarazo']);
}
echo 'Obstetricia habilitada.',PHP_EOL;
