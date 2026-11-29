<?php
require dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/app/utils/ContenidoInforme.php';

use App\Natys\Models\GestionClinica;
use App\Natys\utils\ContenidoInforme;

// Base efímera: ninguna paciente ni informe real se modifica.
$db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$db->sqliteCreateFunction('CURDATE', static fn() => '2026-11-28');
$db->exec('CREATE TABLE informes (id_informe INTEGER PRIMARY KEY AUTOINCREMENT, id_consulta INTEGER, tipo TEXT);
CREATE TABLE versiones_informe (id_version INTEGER PRIMARY KEY AUTOINCREMENT, id_informe INTEGER, numero_version INTEGER, estado TEXT, conclusion TEXT, recomendaciones TEXT);
CREATE TABLE secciones_informe (id_seccion INTEGER PRIMARY KEY AUTOINCREMENT, id_version INTEGER, orden INTEGER, titulo TEXT, contenido TEXT, UNIQUE(id_version,orden));
CREATE TABLE diagnosticos_informe (id_diagnostico INTEGER PRIMARY KEY AUTOINCREMENT, id_version INTEGER, orden INTEGER, descripcion TEXT);
CREATE TABLE entradas_historia (id_entrada INTEGER PRIMARY KEY AUTOINCREMENT, id_paciente INTEGER, id_profesional INTEGER, fecha TEXT, titulo TEXT, contenido TEXT, activo INTEGER DEFAULT 1);
CREATE TABLE personas (id_persona INTEGER PRIMARY KEY AUTOINCREMENT, nombres TEXT, apellidos TEXT, tipo_documento TEXT, numero_documento TEXT, fecha_nacimiento TEXT, telefono TEXT, correo TEXT, direccion TEXT);
CREATE TABLE pacientes (id_persona INTEGER PRIMARY KEY, numero_historia TEXT, ocupacion TEXT, sexo TEXT, edad_menarquia INTEGER, edad_menopausia INTEGER, observaciones_administrativas TEXT);
CREATE TABLE representantes_paciente (id_representacion INTEGER PRIMARY KEY, id_paciente INTEGER, id_representante INTEGER, parentesco_o_vinculo TEXT, fecha_fin TEXT);');
$db->exec('CREATE TABLE consultas (id_consulta INTEGER PRIMARY KEY AUTOINCREMENT, id_paciente INTEGER, id_profesional INTEGER, id_cita INTEGER, fecha_atencion TEXT, estado TEXT, motivo TEXT, notas TEXT, referido_por TEXT, diagnostico_clinico TEXT, recomendaciones TEXT, proxima_cita TEXT);
CREATE TABLE evaluaciones_consulta (id_consulta INTEGER PRIMARY KEY, altura_cm NUMERIC, peso_kg NUMERIC, tension_sistolica INTEGER, tension_diastolica INTEGER, fecha_ultima_menstruacion TEXT, gestas INTEGER, partos INTEGER, cesareas INTEGER, abortos INTEGER, antecedentes_ginecologicos TEXT, antecedentes_obstetricos TEXT, examen_fisico TEXT, observaciones TEXT);');
$db->exec('ALTER TABLE informes ADD activo INTEGER DEFAULT 1;
ALTER TABLE consultas ADD activo INTEGER DEFAULT 1;
ALTER TABLE versiones_informe ADD fecha_emision TEXT;
CREATE TABLE estudios (id_estudio INTEGER PRIMARY KEY, id_consulta INTEGER, activo INTEGER DEFAULT 1, estado TEXT);
CREATE TABLE informes_estudios (id_informe INTEGER, id_estudio INTEGER);');
$gestion = new GestionClinica($db);
$check = static function ($condition, string $message): void { if (!$condition) throw new RuntimeException($message); };
$usar = static function ($accion, $modulo, $campos = [], $id = 0, $valor = null) use ($gestion, $check) {
    $r = $gestion->manejarAccion($accion, compact('modulo','campos','id','valor'));
    $check(!empty($r['status']), $r['msj'] ?? 'Operación fallida'); return $r;
};
$campos = ['id_consulta'=>'1','tipo'=>'Ecosonograma','vejiga'=>'Descripción de prueba','utero'=>'Descripción uterina','diagnosticos_texto'=>"Primero\nSegundo",'conclusion'=>'Conclusión de prueba','mediciones_json'=>json_encode([
    ['nombre'=>'Medida baja','unidad'=>'mm','valor'=>1,'minimo'=>2,'maximo'=>4],
    ['nombre'=>'Medida límite','unidad'=>'mm','valor'=>2,'minimo'=>2,'maximo'=>4],
    ['nombre'=>'Medida alta','unidad'=>'mm','valor'=>5,'minimo'=>2,'maximo'=>4],
])];
$id = $usar('registrar','informes',$campos)['id'];
$leido = $usar('obtener','informes',[], $id)['data'];
$check($leido['vejiga'] === $campos['vejiga'] && $leido['diagnosticos_texto'] === $campos['diagnosticos_texto'], 'No se recuperó el contenido');
$m = ContenidoInforme::mediciones($leido['mediciones_json']);
$check(array_map([ContenidoInforme::class,'estado'], $m) === ['Bajo','En rango','Alto'], 'Comparación incorrecta');
$check(ContenidoInforme::estado(['valor'=>5]) === 'Sin referencia completa', 'Clasificó sin referencia');
$check(ContenidoInforme::estado(['valor'=>3,'minimo'=>2]) === 'Sin referencia completa', 'Clasificó un rango incompleto');
$v1 = $db->query('SELECT id_version FROM versiones_informe')->fetchColumn();
$db->exec("INSERT INTO secciones_informe (id_version,orden,titulo,contenido) VALUES ($v1,90,'Sección previa personalizada','Conservar'); UPDATE versiones_informe SET estado='emitido'");
$antes = $db->query("SELECT * FROM secciones_informe WHERE id_version=$v1 ORDER BY orden")->fetchAll();
$campos['vejiga'] = 'Descripción corregida';
$usar('modificar','informes',$campos,$id);
$check((int) $db->query('SELECT COUNT(*) FROM versiones_informe')->fetchColumn() === 2, 'No creó una versión nueva');
$check($antes === $db->query("SELECT * FROM secciones_informe WHERE id_version=$v1 ORDER BY orden")->fetchAll(), 'Modificó la versión emitida');
$check((int) $db->query("SELECT COUNT(*) FROM secciones_informe WHERE titulo='Sección previa personalizada'")->fetchColumn() === 2, 'Perdió una sección previa');
$campos['diagnosticos_texto'] = ''; $campos['mediciones_json'] = '';
$usar('modificar','informes',$campos,$id);
$check((int) $db->query('SELECT COUNT(*) FROM versiones_informe')->fetchColumn() === 2, 'Duplicó el borrador');
$malos = $campos; $malos['mediciones_json'] = '[{"nombre":"X","unidad":"mm","valor":3,"minimo":8,"maximo":2}]';
$check(!$gestion->manejarAccion('modificar',['modulo'=>'informes','id'=>$id,'campos'=>$malos])['status'], 'Aceptó límites invertidos');
$nota = ['id_paciente'=>'1','id_profesional'=>'2','fecha'=>'2026-11-23T09:30','titulo'=>'Evolución','contenido'=>'Contenido clínico de prueba'];
$entrada = $usar('registrar','anotaciones_historia',$nota)['id']; $nota['contenido'] = 'Corregido';
$usar('modificar','anotaciones_historia',$nota,$entrada);
$check($usar('obtener','anotaciones_historia',[],$entrada)['data']['contenido'] === 'Corregido', 'No editó la historia');
$usar('estado','anotaciones_historia',[],$entrada,0);
$check((int) $db->query('SELECT activo FROM entradas_historia')->fetchColumn() === 0, 'No inactivó');
$usar('estado','anotaciones_historia',[],$entrada,1);
$check((int) $db->query('SELECT activo FROM entradas_historia')->fetchColumn() === 1, 'No restauró');
$paciente = ['nombres'=>'Paciente','apellidos'=>'Prueba','fecha_nacimiento'=>'1965-08-21','ocupacion'=>'Docente','sexo'=>'femenino'];
$persona = $usar('registrar','pacientes',$paciente)['id'];
$ficha = $usar('obtener','pacientes',[],$persona)['data'];
$check($ficha['ocupacion'] === 'Docente' && $ficha['sexo'] === 'femenino', 'Faltan sexo u ocupación');
$atencion = ['id_paciente'=>(string)$persona,'id_profesional'=>'2','fecha_atencion'=>'2026-11-23T09:30','estado'=>'finalizada','motivo'=>'Motivo de prueba','referido_por'=>'Profesional remitente de prueba','antecedentes_ginecologicos'=>'Antecedente ginecológico de prueba','antecedentes_obstetricos'=>'Antecedente obstétrico de prueba','partos'=>'0','examen_fisico'=>'Examen de prueba','diagnostico_clinico'=>'Diagnóstico de prueba','recomendaciones'=>'Recomendaciones de prueba','proxima_cita'=>'2026-12-23T09:30'];
$consultaId = $usar('registrar','consultas',$atencion)['id'];
$leida = $usar('obtener','consultas',[],$consultaId)['data'];
foreach (['referido_por','antecedentes_ginecologicos','antecedentes_obstetricos','examen_fisico','diagnostico_clinico','recomendaciones','partos'] as $campo) $check((string)$leida[$campo] === $atencion[$campo], 'Campo de historia perdido: ' . $campo);
$atencion['examen_fisico'] = 'Examen corregido'; $usar('modificar','consultas',$atencion,$consultaId);
$check($usar('obtener','consultas',[],$consultaId)['data']['examen_fisico'] === 'Examen corregido', 'No editó el examen físico');
$atencion['proxima_cita'] = '2026-11-22T09:30';
$check(!$gestion->manejarAccion('registrar',['modulo'=>'consultas','campos'=>$atencion])['status'], 'Aceptó seguimiento anterior a la consulta');
$check(!$gestion->manejarAccion('emitir',['modulo'=>'informes','id'=>$id])['status'], 'Emitió sin estudio realizado');
$db->exec("INSERT INTO estudios (id_estudio,id_consulta,estado) VALUES (1,$consultaId,'realizado'); UPDATE versiones_informe SET conclusion=NULL WHERE numero_version=2");
$check(!$gestion->manejarAccion('emitir',['modulo'=>'informes','id'=>$id])['status'], 'Emitió sin conclusión');
$db->exec("UPDATE versiones_informe SET conclusion='Conclusión revisada' WHERE numero_version=2");
$emitido = $gestion->manejarAccion('emitir',['modulo'=>'informes','id'=>$id]);
$check($emitido['status'], 'No pudo emitir la versión revisada');
$check($db->query('SELECT fecha_emision FROM versiones_informe WHERE numero_version=2')->fetchColumn() !== false, 'No registró la fecha de emisión');
$check(!$gestion->manejarAccion('emitir',['modulo'=>'informes','id'=>$id])['status'], 'Emitió dos veces la misma versión');
echo 'OK: contenido, referencias, versiones emitidas, CRUD de historia, sexo y ocupación.', PHP_EOL;
