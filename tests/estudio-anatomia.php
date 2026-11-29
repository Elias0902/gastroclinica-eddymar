<?php
require dirname(__DIR__) . '/vendor/autoload.php';

use App\Natys\Models\GestionClinica;

// En MariaDB los nombres se resuelven a tablas TEMPORARY exclusivas de esta conexión.
if (in_array('--mariadb', $argv, true)) {
    require_once dirname(__DIR__) . '/config/config.php';
    $db = new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO), DB_USER_NEGOCIO, DB_PASS_NEGOCIO, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    foreach (['estudios','estructuras_anatomicas','hallazgos_estudio','mediciones_hallazgo'] as $tabla) {
        $db->exec("CREATE TEMPORARY TABLE prueba_$tabla LIKE $tabla");
        $db->exec("CREATE TEMPORARY TABLE $tabla LIKE prueba_$tabla");
    }
} else {
    $db = new PDO('sqlite::memory:');
    $db->exec('CREATE TABLE estudios (id_estudio INTEGER PRIMARY KEY, id_consulta INTEGER, id_tipo_estudio INTEGER, fecha_estudio TEXT, estado TEXT, observaciones TEXT);
        CREATE TABLE estructuras_anatomicas (id_estructura INTEGER PRIMARY KEY, nombre TEXT UNIQUE);
        CREATE TABLE hallazgos_estudio (id_hallazgo INTEGER PRIMARY KEY, id_estudio INTEGER, id_estructura INTEGER, lateralidad TEXT NOT NULL, descripcion TEXT NOT NULL);
        CREATE TABLE mediciones_hallazgo (id_medicion INTEGER PRIMARY KEY, id_hallazgo INTEGER, nombre TEXT, valor NUMERIC NOT NULL, unidad TEXT)');
}
$db->exec("INSERT INTO estructuras_anatomicas (nombre) VALUES ('Utero'),('Cervix'),('Endometrio'),('Ovario')");
$modelo = new GestionClinica($db);
$call = fn($accion, $campos = [], $id = 0) => $modelo->manejarAccion($accion, ['modulo'=>'estudios','campos'=>$campos,'id'=>$id]);
function check($condition, $message) { if (!$condition) throw new RuntimeException($message); }
$base = ['id_consulta'=>1,'id_tipo_estudio'=>1,'fecha_estudio'=>'2026-01-01T12:00','estado'=>'realizado'];
$m = fn($nombre, $valor) => compact('nombre','valor');
$g = fn($estructura, $lateralidad, $medidas, $descripcion = '') => compact('estructura','lateralidad','medidas','descripcion');
$tres = [$m('Longitudinal','5,12'),$m('Transverso','0'),$m('Anteroposterior','3.001')];
$grupos = [$g('Utero','no_aplica',$tres),$g('Endometrio','no_aplica',[],'Lineal'),$g('Cervix','no_aplica',[$m('Longitud','2.1')]),$g('Ovario','izquierda',[],'No visto'),$g('Ovario','derecha',array_slice($tres, 0, 2))];
$con = fn($grupos) => $base + ['mediciones_estudio_json'=>json_encode($grupos)];
$r = $call('registrar', $con($grupos));
check($r['status'], $r['msj']);
$id = $r['id'];
$get = fn() => $call('obtener', [], $id)['data'];
$datos = $get();
$leidos = json_decode($datos['mediciones_estudio_json'], true);
check(count($leidos) === 5 && $leidos[1]['descripcion'] === 'Lineal' && !$leidos[3]['medidas'], 'Referencias');
check(count($leidos[4]['medidas']) === 2 && (float)$leidos[0]['medidas'][0]['valor'] === 5.12 && (float)$leidos[0]['medidas'][1]['valor'] === 0.0, 'Medidas parciales, cero y coma');
$malos = $leidos;
$malos[0]['descripcion'] = 'Cambio revertido';
$malos[4]['medidas'][0]['valor'] = '-0.1';
check(!$call('modificar', $con($malos), $id)['status'] && $get() === $datos, 'Negativo o guardado parcial');
$leidos[4]['medidas'][0]['valor'] = '';
$leidos[4]['medidas'][] = $m('Anteroposterior','0.35');
check($call('modificar', $con([$leidos[4]]) + ['revision_anatomia'=>$datos['revision_anatomia']], $id)['status'], 'Corrección');
$despues = json_decode($get()['mediciones_estudio_json'], true);
check(array_column($despues[4]['medidas'],'nombre') === ['Transverso','Anteroposterior'] && $despues[0] === $leidos[0], 'Modificación sin duplicar ni borrar otros hallazgos');
check(!$call('modificar', $con($leidos) + ['revision_anatomia'=>$datos['revision_anatomia']], $id)['status'], 'Edición desactualizada');
check($call('registrar', $base)['status'] && $call('registrar', $con([]))['status'], 'Estudio sin medidas');
$otro = $call('registrar', $base)['id'];
check(!$call('modificar', $con([$leidos[0]]), $otro)['status'], 'Hallazgo de otro estudio');
echo 'OK: alta, reapertura, referencias, medidas parciales, negativos, corrección y aislamiento.', PHP_EOL;
