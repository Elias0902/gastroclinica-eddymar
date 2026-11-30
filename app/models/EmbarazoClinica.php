<?php
namespace App\Natys\Models;

use PDO;
use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

final class EmbarazoClinica
{
    private PDO $db;
    public const FINES = ['en_curso','parto','cesarea','aborto','ectopico','perdida'];
    public const RIESGOS = ['bajo','medio','alto'];
    public const PRESENTACIONES = ['cefalica','podalica','transversa','no_determinada'];
    public const EDEMAS = ['ausente','leve','moderado','severo','no_evaluado'];
    public const ESTUDIOS = ['Ecosonograma obstétrico','Perfil biofísico fetal','Doppler fetal','Cardiotocografía','Ecografía morfológica'];
    public const TABLAS = ['embarazo'=>['embarazos','id_embarazo'], 'control'=>['controles_prenatales','id_control'], 'eco'=>['datos_obstetricos_estudio','id_dato']];

    public function __construct(?PDO $db = null)
    {
        require_once dirname(__DIR__,2) . '/config/config.php';
        $this->db = $db ?? new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO,DB_PORT_NEGOCIO,DB_NAME_NEGOCIO),DB_USER_NEGOCIO,DB_PASS_NEGOCIO,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_TIMEOUT=>3]);
    }

    private function q(string $sql, array $args = []): \PDOStatement
    {
        $q=$this->db->prepare($sql); $q->execute($args); return $q;
    }

    public static function fecha(string $valor): DateTimeImmutable
    {
        $f=DateTimeImmutable::createFromFormat('!Y-m-d',$valor,new DateTimeZone('America/Caracas'));
        if (!$f || $f->format('Y-m-d') !== $valor) throw new InvalidArgumentException('Fecha inválida.');
        return $f;
    }

    public static function calculos(array $embarazo, ?string $fecha = null, ?float $peso = null, ?float $talla = null): array
    {
        $referencia=self::fecha($fecha ?? (new DateTimeImmutable('now',new DateTimeZone('America/Caracas')))->format('Y-m-d'));
        $fpp=null; $semanas=null; $dias=null;
        if (!empty($embarazo['fum'])) {
            $fum=self::fecha($embarazo['fum']);
            $fpp=$fum->modify('+280 days')->format('Y-m-d');
            if ($referencia >= $fum) {
                $distancia=(int)$fum->diff($referencia)->format('%a');
                $semanas=intdiv($distancia,7); $dias=$distancia%7;
            }
        }
        $altura=$talla ?? ($embarazo['talla_cm'] ?? null);
        $imc=$peso !== null && $peso > 0 && $altura > 0 ? round($peso/(($altura/100)**2),2) : null;
        $ganancia=$peso !== null && isset($embarazo['peso_previo_kg']) ? round($peso-$embarazo['peso_previo_kg'],2) : null;
        return compact('fpp','semanas','dias','imc','ganancia');
    }

    /** Metadatos de formulario y validación compartidos exclusivamente por obstetricia. */
    public static function campos(string $tipo): array
    {
        return match ($tipo) {
            'embarazo'=>[
                'id_paciente'=>['Paciente','pacientes',true], 'fum'=>['FUM','date'],
                'fecha_inicio_control'=>['Inicio del control','date',true],
                'fecha_fin'=>['Finalización','date'], 'tipo_fin'=>['Estado / desenlace',self::FINES,true],
                'gestas'=>['Gestas','entero'], 'partos'=>['Partos','entero'], 'cesareas'=>['Cesáreas','entero'], 'abortos'=>['Abortos','entero'],
                'peso_previo_kg'=>['Peso previo al embarazo (kg)','decimal'], 'talla_cm'=>['Talla materna (cm)','decimal'],
                'riesgo'=>['Riesgo registrado por la doctora',self::RIESGOS], 'motivo_riesgo'=>['Motivo del riesgo / criterios aplicados','textarea'],
                'observaciones'=>['Observaciones','textarea'], 'activo'=>['Registro',['1','0'],true],
            ],
            'control'=>[
                'id_consulta'=>['Consulta vinculada','consultas',true],
                'eg_semanas'=>['EG semanas (vacío para calcular por FUM)','entero'], 'eg_dias'=>['EG días','entero'],
                'peso_kg'=>['Peso (kg)','decimal'],'talla_cm'=>['Talla (cm)','decimal'],
                'ta_sistolica'=>['TA sistólica (mmHg)','entero'],'ta_diastolica'=>['TA diastólica (mmHg)','entero'],
                'altura_uterina_cm'=>['Altura uterina (cm)','decimal'],'presentacion'=>['Presentación',self::PRESENTACIONES],
                'fcf'=>['Frecuencia cardíaca fetal (lpm)','entero'],'movimientos_fetales'=>['Movimientos fetales',['1','0']],
                'edema'=>['Edema',self::EDEMAS],'observaciones'=>['Observaciones','textarea'],
            ],
            'eco'=>[
                'id_estudio'=>['Estudio vinculado','estudios',true],
                'eg_semanas'=>['EG estimada (semanas)','entero'],'eg_dias'=>['EG estimada (días)','entero'],
                'peso_fetal_g'=>['Peso fetal estimado (g)','decimal'],'presentacion'=>['Presentación',self::PRESENTACIONES],
                'placenta_localizacion'=>['Localización placentaria','text'],'placenta_grado'=>['Grado placentario','text'],
                'liquido_amniotico'=>['Líquido amniótico','text'],'ila_cm'=>['ILA (cm)','decimal'],
                'fcf'=>['Frecuencia cardíaca fetal (lpm)','entero'],
                'doppler_umbilical'=>['Doppler umbilical','textarea'],'doppler_cerebral'=>['Doppler cerebral','textarea'],
                'observaciones'=>['Descripción / evaluación fetal','textarea'],
                'conclusion'=>['Conclusiones (una por línea)','textarea'],'recomendaciones'=>['Recomendaciones','textarea'],
            ],
            default=>throw new InvalidArgumentException('Formulario inválido.'),
        };
    }

    private function validar(string $tipo,array $entrada): array
    {
        $d=[];
        foreach (self::campos($tipo) as $clave=>[$etiqueta,$formato]) {
            $v=$entrada[$clave] ?? '';
            if (!is_scalar($v)) throw new InvalidArgumentException('Revisa '.$etiqueta);
            $v=trim((string)$v);
            if ($v==='') {
                if (self::campos($tipo)[$clave][2] ?? false) throw new InvalidArgumentException('Completa '.$etiqueta);
                $d[$clave]=null; continue;
            }
            if (mb_strlen($v)>($formato==='textarea'?10000:150)) throw new InvalidArgumentException('Texto demasiado largo en '.$etiqueta);
            if (is_array($formato) && !in_array($v,$formato,true)) throw new InvalidArgumentException('Opción inválida en '.$etiqueta);
            if ($formato==='date') self::fecha($v);
            if (in_array($formato,['entero','pacientes','consultas','estudios'],true) && (!ctype_digit($v) || (float)$v>65535 && $formato==='entero')) throw new InvalidArgumentException('Número inválido en '.$etiqueta);
            if ($formato==='decimal' && (!preg_match('/^\d{1,5}(?:\.\d{1,2})?$/D',$v) || (float)$v<0 || (float)$v==0 && in_array($clave,['peso_kg','peso_previo_kg','talla_cm','peso_fetal_g'],true))) throw new InvalidArgumentException('Revisa la medida en '.$etiqueta);
            $d[$clave]=$v;
        }
        if (isset($d['eg_dias']) && (int)$d['eg_dias']>6) throw new InvalidArgumentException('EG días debe estar entre 0 y 6.');
        if (isset($d['eg_dias']) && !isset($d['eg_semanas'])) throw new InvalidArgumentException('Completa las semanas de la EG.');
        if (isset($d['eg_semanas'])) $d['eg_dias'] ??= '0';
        if ($tipo==='control' && (isset($d['ta_sistolica']) !== isset($d['ta_diastolica']))) throw new InvalidArgumentException('Completa ambos valores de tensión arterial.');
        return $d;
    }

    public function embarazo(int $id,bool $bloqueo=false): array
    {
        $e=$this->q('SELECT e.*,pe.nombres,pe.apellidos,pe.numero_documento,pe.tipo_documento,pe.fecha_nacimiento,p.numero_historia FROM embarazos e JOIN pacientes p ON p.id_persona=e.id_paciente JOIN personas pe ON pe.id_persona=p.id_persona WHERE e.id_embarazo=?'.($bloqueo?' FOR UPDATE':''),[$id])->fetch(PDO::FETCH_ASSOC);
        if (!$e) throw new InvalidArgumentException('Embarazo no encontrado.');
        return $e;
    }

    public function guardar(string $tipo,array $entrada,int $id=0,int $embarazo=0): int
    {
        $d=$this->validar($tipo,$entrada);
        [$tabla,$pk]=self::TABLAS[$tipo];
        $this->db->beginTransaction();
        try {
            $previo=null;
            if ($id>0) {
                $previo=$this->q("SELECT * FROM $tabla WHERE $pk=? FOR UPDATE",[$id])->fetch(PDO::FETCH_ASSOC);
                if (!$previo || (string)$previo['version'] !== (string)($entrada['version']??'')) throw new InvalidArgumentException('El registro cambió. Vuelve a abrirlo.');
                if ($tipo!=='embarazo' && (int)$previo['id_embarazo']!==$embarazo) throw new InvalidArgumentException('El registro pertenece a otro embarazo.');
            }
            if ($tipo==='embarazo') {
                if ($previo && $previo['id_paciente'] != $d['id_paciente']) throw new InvalidArgumentException('La paciente del embarazo no puede cambiarse.');
                if (!$this->q('SELECT id_persona FROM pacientes WHERE id_persona=?',[$d['id_paciente']])->fetchColumn()) throw new InvalidArgumentException('Paciente inválida.');
                if (($d['tipo_fin']==='en_curso') !== ($d['fecha_fin']===null)) throw new InvalidArgumentException('Registra la fecha de finalización para un embarazo finalizado.');
                if ($d['fum'] && $d['fum']>$d['fecha_inicio_control'] || $d['fecha_fin'] && $d['fecha_fin']<$d['fecha_inicio_control']) throw new InvalidArgumentException('Revisa el orden de las fechas.');
                if ($id) {
                    $fechas=$this->q('SELECT c.fecha_atencion fecha FROM controles_prenatales p JOIN consultas c ON c.id_consulta=p.id_consulta WHERE p.id_embarazo=? UNION ALL SELECT es.fecha_estudio FROM datos_obstetricos_estudio o JOIN estudios es ON es.id_estudio=o.id_estudio WHERE o.id_embarazo=?',[$id,$id])->fetchAll(PDO::FETCH_COLUMN);
                    foreach ($fechas as $fecha) {
                        $fecha=substr($fecha,0,10);
                        if ($fecha<($d['fum']??$d['fecha_inicio_control']) || $d['fecha_fin'] && $fecha>$d['fecha_fin']) throw new InvalidArgumentException('Las fechas deben incluir los controles y estudios ya vinculados.');
                    }
                }
                $d['fpp']=self::calculos($d)['fpp'];
            } else {
                $e=$this->embarazo($embarazo,true);
                if (!$e['activo']) throw new InvalidArgumentException('Activa el embarazo para modificar sus registros.');
                $d['id_embarazo']=$embarazo;
                $relacion=$tipo==='control'
                    ? $this->q("SELECT id_paciente,fecha_atencion fecha FROM consultas WHERE id_consulta=? AND activo=1 AND estado <> 'anulada' FOR UPDATE",[$d['id_consulta']])->fetch(PDO::FETCH_ASSOC)
                    : $this->q("SELECT c.id_paciente,e.fecha_estudio fecha,e.id_consulta FROM estudios e JOIN consultas c ON c.id_consulta=e.id_consulta WHERE e.id_estudio=? AND e.activo=1 AND c.activo=1 AND c.estado <> 'anulada' AND e.estado <> 'anulado' FOR UPDATE",[$d['id_estudio']])->fetch(PDO::FETCH_ASSOC);
                if (!$relacion || $relacion['id_paciente']!=$e['id_paciente']) throw new InvalidArgumentException('Selecciona una atención de esta paciente.');
                $fecha=substr($relacion['fecha'],0,10);
                $claveRelacion=$tipo==='control'?'id_consulta':'id_estudio';
                if ($this->q("SELECT 1 FROM $tabla WHERE $claveRelacion=? AND $pk<>?",[$d[$claveRelacion],$id])->fetchColumn()) throw new InvalidArgumentException('La atención ya está vinculada a un registro obstétrico.');
                if ($fecha<($e['fum']??$e['fecha_inicio_control']) || $e['fecha_fin'] && $fecha>$e['fecha_fin']) throw new InvalidArgumentException('La atención está fuera de las fechas del embarazo.');
                if ($tipo==='control' && $d['eg_semanas']===null) {
                    $c=self::calculos($e,$fecha); $d['eg_semanas']=$c['semanas']; $d['eg_dias']=$c['dias'];
                }
                if ($tipo==='eco') {
                    $nombre=$this->q('SELECT t.nombre FROM estudios es JOIN tipos_estudio t ON t.id_tipo_estudio=es.id_tipo_estudio WHERE es.id_estudio=?',[$d['id_estudio']])->fetchColumn();
                    if (!in_array($nombre,self::ESTUDIOS,true)) throw new InvalidArgumentException('Selecciona un estudio del catálogo obstétrico.');
                    $d['id_informe']=$this->informe($d,$e,$relacion,$previo['id_informe']??null);
                }
            }
            if ($id>0) {
                $d['version']=(int)$previo['version']+1;
                $set=implode(',',array_map(static fn($c)=>"$c=? ",array_keys($d)));
                $this->q("UPDATE $tabla SET $set WHERE $pk=?",array_merge(array_values($d),[$id]));
            } else {
                $cols=implode(',',array_keys($d));$marks=implode(',',array_fill(0,count($d),'?'));
                $this->q("INSERT INTO $tabla ($cols) VALUES ($marks)",array_values($d));$id=(int)$this->db->lastInsertId();
            }
            $this->db->commit(); return $id;
        } catch (\Throwable $e) { $this->db->rollBack(); throw $e; }
    }

    private function informe(array $d,array $e,array $relacion,?int $id): int
    {
        if (!$id) {
            $this->q("INSERT INTO informes (id_consulta,tipo) VALUES (?,'Informe obstétrico')",[$relacion['id_consulta']]);$id=(int)$this->db->lastInsertId();
            $this->q('INSERT INTO informes_estudios (id_informe,id_estudio,id_consulta) VALUES (?,?,?)',[$id,$d['id_estudio'],$relacion['id_consulta']]);
        } elseif (!$this->q('SELECT 1 FROM informes_estudios WHERE id_informe=? AND id_estudio=? AND id_consulta=?',[$id,$d['id_estudio'],$relacion['id_consulta']])->fetchColumn()) {
            throw new InvalidArgumentException('El estudio vinculado a este informe no puede cambiarse.');
        }
        $v=$this->q('SELECT * FROM versiones_informe WHERE id_informe=? ORDER BY numero_version DESC LIMIT 1 FOR UPDATE',[$id])->fetch(PDO::FETCH_ASSOC);
        if (!$v || $v['estado']!=='borrador') {
            $this->q("INSERT INTO versiones_informe (id_informe,numero_version,estado,recomendaciones) VALUES (?,?,'borrador',?)",[$id,($v['numero_version']??0)+1,$d['recomendaciones']]);
            $version=(int)$this->db->lastInsertId();
        } else {
            $version=(int)$v['id_version'];
            $this->q('UPDATE versiones_informe SET recomendaciones=? WHERE id_version=?',[$d['recomendaciones'],$version]);
            $this->q('DELETE FROM secciones_informe WHERE id_version=?',[$version]);
            $this->q('DELETE FROM diagnosticos_informe WHERE id_version=?',[$version]);
        }
        $resumen=static function(array $labels,array $fila): string {
            $lineas=[];foreach($labels as $k=>$titulo) if(isset($fila[$k]) && $fila[$k]!=='') $lineas[]=$titulo.': '.$fila[$k];
            return implode("\n",$lineas);
        };
        $secciones=[
            'Identificación del embarazo'=>$resumen(['id_embarazo'=>'Embarazo','fum'=>'FUM','fpp'=>'FPP'],$e),
            'Datos maternos'=>$resumen(['riesgo'=>'Riesgo registrado','gestas'=>'Gestas','partos'=>'Partos','cesareas'=>'Cesáreas','abortos'=>'Abortos'],$e),
            'Evaluación fetal'=>$resumen(['eg_semanas'=>'EG semanas','eg_dias'=>'EG días','peso_fetal_g'=>'Peso fetal estimado (g)','presentacion'=>'Presentación','fcf'=>'FCF (lpm)','observaciones'=>'Descripción'],$d),
            'Placenta y líquido'=>$resumen(['placenta_localizacion'=>'Placenta','placenta_grado'=>'Grado','liquido_amniotico'=>'Líquido','ila_cm'=>'ILA (cm)'],$d),
            'Doppler'=>$resumen(['doppler_umbilical'=>'Umbilical','doppler_cerebral'=>'Cerebral'],$d),
            'Recomendaciones'=>$d['recomendaciones'],
        ];
        $orden=0;
        foreach($secciones as $titulo=>$texto) if($texto) $this->q('INSERT INTO secciones_informe (id_version,orden,titulo,contenido) VALUES (?,?,?,?)',[$version,++$orden,$titulo,$texto]);
        foreach(array_filter(array_map('trim',preg_split('/\R/u',$d['conclusion']??''))) as $n=>$texto) $this->q('INSERT INTO diagnosticos_informe (id_version,orden,descripcion) VALUES (?,?,?)',[$version,$n+1,$texto]);
        return $id;
    }

    public function listado(): array
    {
        return $this->q("SELECT e.*,CONCAT(p.nombres,' ',p.apellidos) paciente FROM embarazos e JOIN personas p ON p.id_persona=e.id_paciente ORDER BY e.activo DESC,e.fecha_inicio_control DESC,e.id_embarazo DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function opciones(string $tipo,?array $e): array
    {
        if ($tipo==='embarazo') return $this->q("SELECT p.id_persona id,CONCAT(pe.nombres,' ',pe.apellidos,' · ',COALESCE(p.numero_historia,'')) nombre FROM pacientes p JOIN personas pe ON pe.id_persona=p.id_persona ORDER BY pe.apellidos")->fetchAll(PDO::FETCH_ASSOC);
        if ($tipo==='control') return $this->q("SELECT id_consulta id,CONCAT('#',id_consulta,' · ',fecha_atencion) nombre FROM consultas WHERE id_paciente=? AND activo=1 AND estado<>'anulada' ORDER BY fecha_atencion DESC",[$e['id_paciente']])->fetchAll(PDO::FETCH_ASSOC);
        $opciones=$this->q("SELECT es.id_estudio id,t.nombre tipo,CONCAT('#',es.id_estudio,' · ',t.nombre,' · ',es.fecha_estudio) nombre FROM estudios es JOIN consultas c ON c.id_consulta=es.id_consulta JOIN tipos_estudio t ON t.id_tipo_estudio=es.id_tipo_estudio WHERE c.id_paciente=? AND es.activo=1 AND c.activo=1 AND es.estado<>'anulado' ORDER BY es.fecha_estudio DESC",[$e['id_paciente']])->fetchAll(PDO::FETCH_ASSOC);
        return array_values(array_filter($opciones,static fn($r)=>in_array($r['tipo'],self::ESTUDIOS,true)));
    }

    public function obtener(string $tipo,int $id,int $embarazo): array
    {
        [$tabla,$pk]=self::TABLAS[$tipo]??throw new InvalidArgumentException('Formulario inválido.');
        $r=$this->q("SELECT * FROM $tabla WHERE $pk=?",[$id])->fetch(PDO::FETCH_ASSOC);
        if(!$r || $tipo!=='embarazo' && (int)$r['id_embarazo']!==$embarazo) throw new InvalidArgumentException('Registro no encontrado.');
        return $r;
    }

    public function historia(int $id): array
    {
        $e=$this->embarazo($id);$eventos=[];
        $controles=$this->q('SELECT p.*,c.fecha_atencion fecha FROM controles_prenatales p JOIN consultas c ON c.id_consulta=p.id_consulta WHERE p.id_embarazo=? ORDER BY c.fecha_atencion',[$id])->fetchAll(PDO::FETCH_ASSOC);
        foreach($controles as $c) $eventos[]=['tipo'=>'control','fecha'=>$c['fecha'],'datos'=>$c,'calculos'=>self::calculos($e,substr($c['fecha'],0,10),isset($c['peso_kg'])?(float)$c['peso_kg']:null,isset($c['talla_cm'])?(float)$c['talla_cm']:null)];
        foreach($this->q('SELECT o.*,es.fecha_estudio fecha FROM datos_obstetricos_estudio o JOIN estudios es ON es.id_estudio=o.id_estudio WHERE o.id_embarazo=?',[$id])->fetchAll(PDO::FETCH_ASSOC) as $o) $eventos[]=['tipo'=>'eco','fecha'=>$o['fecha'],'datos'=>$o];
        $docs=$this->q('SELECT d.* FROM documentos_embarazo de JOIN documentos_clinicos d ON d.id_documento=de.id_documento WHERE de.id_embarazo=? ORDER BY d.id_documento',[$id])->fetchAll(PDO::FETCH_ASSOC);
        usort($eventos,static fn($a,$b)=>strcmp($a['fecha'],$b['fecha']));
        return ['embarazo'=>$e,'eventos'=>$eventos,'documentos'=>$docs,'calculos'=>self::calculos($e,$e['fecha_fin']??null)];
    }

    public function constancia(int $embarazo,int $consulta,string $contenido): int
    {
        $e=$this->embarazo($embarazo);
        if (!$e['activo'] || trim($contenido)==='' || mb_strlen($contenido)>10000) throw new InvalidArgumentException('Completa el texto de la constancia.');
        $this->db->beginTransaction();
        try {
            if (!$this->q("SELECT id_consulta FROM consultas WHERE id_consulta=? AND id_paciente=? AND activo=1 AND estado<>'anulada' FOR UPDATE",[$consulta,$e['id_paciente']])->fetchColumn()) throw new InvalidArgumentException('Selecciona una consulta de la paciente.');
            $this->q("INSERT INTO documentos_clinicos (id_consulta,tipo,contenido,estado) VALUES (?,'constancia_embarazo',?,'borrador')",[$consulta,trim($contenido)]);
            $id=(int)$this->db->lastInsertId();
            $this->q('INSERT INTO documentos_embarazo (id_documento,id_embarazo) VALUES (?,?)',[$id,$embarazo]);
            $this->db->commit();return $id;
        } catch (\Throwable $ex) {$this->db->rollBack();throw $ex;}
    }

    public function documento(int $embarazo,int $documento): array
    {
        $d=$this->q("SELECT d.* FROM documentos_clinicos d JOIN documentos_embarazo de ON de.id_documento=d.id_documento WHERE de.id_embarazo=? AND d.id_documento=? AND d.tipo='constancia_embarazo'",[$embarazo,$documento])->fetch(PDO::FETCH_ASSOC);
        if (!$d) throw new InvalidArgumentException('Constancia no encontrada.');
        return $d;
    }

    public function emitir(int $embarazo,string $tipo,int $id): void
    {
        $this->db->beginTransaction();
        try {
            if ($tipo==='constancia') {
                $d=$this->documento($embarazo,$id);
                $r=$this->q("UPDATE documentos_clinicos SET estado='emitido',fecha_emision=? WHERE id_documento=? AND estado='borrador'",[(new DateTimeImmutable('now',new DateTimeZone('America/Caracas')))->format('Y-m-d H:i:s'),$d['id_documento']]);
                if ($r->rowCount()!==1) throw new InvalidArgumentException('Solo se emiten constancias en borrador.');
            } else {
                $o=$this->obtener('eco',$id,$embarazo);
                $v=$this->q("SELECT v.* FROM versiones_informe v JOIN informes_estudios ie ON ie.id_informe=v.id_informe JOIN estudios es ON es.id_estudio=ie.id_estudio WHERE v.id_informe=? AND es.estado='realizado' AND es.activo=1 ORDER BY numero_version DESC LIMIT 1 FOR UPDATE",[$o['id_informe']])->fetch(PDO::FETCH_ASSOC);
                if (!$v || $v['estado']!=='borrador' || !$this->q('SELECT 1 FROM diagnosticos_informe WHERE id_version=? LIMIT 1',[$v['id_version']])->fetchColumn()) throw new InvalidArgumentException('Completa la conclusión y realiza el estudio antes de emitir.');
                $this->q("UPDATE versiones_informe SET estado='emitido',fecha_emision=? WHERE id_version=?",[(new DateTimeImmutable('now',new DateTimeZone('America/Caracas')))->format('Y-m-d H:i:s'),$v['id_version']]);
            }
            $this->db->commit();
        } catch(\Throwable $e) {$this->db->rollBack();throw $e;}
    }
}
