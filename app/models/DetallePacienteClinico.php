<?php
namespace App\Natys\Models;

use PDO;

/** Datos de una sola paciente; conserva separados los registros clínicos históricos. */
class DetallePacienteClinico
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        if ($db !== null) { $this->db = $db; return; }
        require_once dirname(__DIR__, 2) . '/config/config.php';
        $this->db = new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO), DB_USER_NEGOCIO, DB_PASS_NEGOCIO,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
    }

    private function todos(string $sql, int $id): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function perfil(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT pe.id_persona, pe.nombres, pe.apellidos, pe.tipo_documento, pe.numero_documento, pe.fecha_nacimiento, pe.telefono, pe.correo, pe.direccion, pe.activo, p.numero_historia, p.ocupacion, p.sexo, p.edad_menarquia, p.edad_menopausia, p.observaciones_administrativas FROM pacientes p JOIN personas pe ON pe.id_persona = p.id_persona WHERE p.id_persona = :id');
        $stmt->execute(['id' => $id]);
        $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$paciente) return null;
        $paciente['edad'] = null;
        if ($paciente['fecha_nacimiento']) {
            $nacimiento = new \DateTimeImmutable($paciente['fecha_nacimiento']);
            $hoy = new \DateTimeImmutable('today', new \DateTimeZone('America/Caracas'));
            if ($nacimiento <= $hoy) $paciente['edad'] = $nacimiento->diff($hoy)->y;
        }
        $representantes = $this->todos('SELECT r.nombres, r.apellidos, r.tipo_documento, r.numero_documento, r.telefono, r.correo, rp.parentesco_o_vinculo, rp.observaciones FROM representantes_paciente rp JOIN personas r ON r.id_persona = rp.id_representante WHERE rp.id_paciente = :id AND (rp.fecha_fin IS NULL OR rp.fecha_fin >= CURDATE()) ORDER BY rp.id_representacion DESC', $id);
        $alergias = $this->todos('SELECT sustancia, reaccion, gravedad, estado, observaciones FROM alergias WHERE id_paciente = :id ORDER BY id_alergia DESC', $id);
        $antecedentes = $this->todos('SELECT categoria, descripcion, fecha_inicio, fecha_fin, observaciones FROM antecedentes WHERE id_paciente = :id ORDER BY id_antecedente DESC', $id);
        $consultas = $this->todos('SELECT c.id_consulta, c.id_profesional, c.fecha_atencion, c.estado, c.motivo, c.notas, c.referido_por, c.diagnostico_clinico, c.recomendaciones, c.proxima_cita, c.procedimiento_proxima_visita, CONCAT(pr.nombres, " ", pr.apellidos) AS profesional, ev.altura_cm, ev.peso_kg, ev.tension_sistolica, ev.tension_diastolica, ev.gestas, ev.partos, ev.cesareas, ev.abortos, ev.fecha_ultima_menstruacion, ev.antecedentes_ginecologicos, ev.antecedentes_obstetricos, ev.examen_fisico, ev.observaciones AS evaluacion FROM consultas c JOIN personas pr ON pr.id_persona = c.id_profesional LEFT JOIN evaluaciones_consulta ev ON ev.id_consulta = c.id_consulta WHERE c.id_paciente = :id AND c.activo = 1 ORDER BY c.fecha_atencion DESC, c.id_consulta DESC', $id);
        foreach ($consultas as &$consulta) {
            $consultaId = (int) $consulta['id_consulta'];
            $consulta['estudios'] = $this->todos('SELECT e.id_estudio, e.fecha_estudio, e.estado, e.observaciones, te.nombre FROM estudios e JOIN tipos_estudio te ON te.id_tipo_estudio = e.id_tipo_estudio WHERE e.id_consulta = :id AND e.activo = 1 ORDER BY e.fecha_estudio, e.id_estudio', $consultaId);
            foreach ($consulta['estudios'] as &$estudio) {
                $estudio['hallazgos'] = $this->todos('SELECT h.id_hallazgo, a.nombre, h.lateralidad, h.descripcion FROM hallazgos_estudio h JOIN estructuras_anatomicas a ON a.id_estructura = h.id_estructura WHERE h.id_estudio = :id ORDER BY h.id_hallazgo', (int) $estudio['id_estudio']);
                foreach ($estudio['hallazgos'] as &$hallazgo) $hallazgo['mediciones'] = $this->todos('SELECT nombre, valor, unidad FROM mediciones_hallazgo WHERE id_hallazgo = :id ORDER BY id_medicion', (int) $hallazgo['id_hallazgo']);
                unset($hallazgo);
            }
            unset($estudio);
            $consulta['informes'] = $this->todos('SELECT i.id_informe, i.tipo, vi.id_version, vi.numero_version, vi.estado, vi.conclusion, vi.recomendaciones, vi.fecha_emision FROM informes i JOIN versiones_informe vi ON vi.id_informe = i.id_informe WHERE i.id_consulta = :id AND i.activo = 1 AND vi.numero_version = (SELECT MAX(v.numero_version) FROM versiones_informe v WHERE v.id_informe = i.id_informe) ORDER BY i.id_informe', $consultaId);
            foreach ($consulta['informes'] as &$informe) {
                $informe['secciones'] = $this->todos('SELECT titulo, contenido FROM secciones_informe WHERE id_version = :id ORDER BY orden', (int) $informe['id_version']);
                $informe['diagnosticos'] = $this->todos('SELECT descripcion FROM diagnosticos_informe WHERE id_version = :id ORDER BY orden', (int) $informe['id_version']);
            }
            unset($informe);
            $consulta['prescripciones'] = $this->todos('SELECT pr.fecha_prescripcion, pr.observaciones, m.nombre, m.presentacion, d.indicacion, d.dosis, d.via_administracion, d.frecuencia, d.duracion FROM prescripciones pr LEFT JOIN detalle_prescripcion d ON d.id_prescripcion = pr.id_prescripcion LEFT JOIN medicamentos m ON m.id_medicamento = d.id_medicamento WHERE pr.id_consulta = :id AND pr.activo = 1 ORDER BY pr.fecha_prescripcion, d.id_detalle', $consultaId);
        }
        unset($consulta);
        $imagenes = $this->todos('SELECT im.id_imagen, im.id_estudio, im.descripcion, im.fecha_registro, im.ruta_almacenamiento, te.nombre AS tipo_estudio, e.fecha_estudio FROM imagenes_estudio im JOIN estudios e ON e.id_estudio = im.id_estudio JOIN consultas c ON c.id_consulta = e.id_consulta JOIN tipos_estudio te ON te.id_tipo_estudio = e.id_tipo_estudio WHERE c.id_paciente = :id AND c.activo = 1 AND e.activo = 1 AND im.activo = 1 ORDER BY im.fecha_registro DESC, im.id_imagen DESC', $id);
        foreach ($imagenes as &$imagen) {
            $imagen['disponible'] = $this->archivoLocal((string) $imagen['ruta_almacenamiento']) !== null;
            $imagen['url'] = $imagen['disponible'] ? 'index.php?url=detalle_paciente_clinica&action=imagen&id=' . (int) $imagen['id_imagen'] : null;
            unset($imagen['ruta_almacenamiento']);
        }
        unset($imagen);
        $historia = $this->todos('SELECT h.fecha, h.titulo, h.contenido, CONCAT(pe.nombres, " ", pe.apellidos) AS profesional FROM entradas_historia h JOIN personas pe ON pe.id_persona = h.id_profesional WHERE h.id_paciente = :id AND h.activo = 1 ORDER BY h.fecha DESC, h.id_entrada DESC', $id);
        $citas = $this->todos('SELECT ci.id_cita, ci.inicio, ci.fin, ci.estado, ci.motivo, ci.observaciones, CONCAT(pe.nombres, " ", pe.apellidos) AS profesional FROM citas ci JOIN personas pe ON pe.id_persona = ci.id_profesional WHERE ci.id_paciente = :id AND ci.activo = 1 ORDER BY ci.inicio DESC, ci.id_cita DESC', $id);
        return compact('paciente', 'representantes', 'alergias', 'antecedentes', 'historia', 'consultas', 'imagenes', 'citas');
    }

    public function imagen(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT ruta_almacenamiento FROM imagenes_estudio WHERE id_imagen = :id AND activo = 1');
        $stmt->execute(['id' => $id]);
        $ruta = $stmt->fetchColumn();
        if (!is_string($ruta)) return null;
        $archivo = $this->archivoLocal($ruta);
        if ($archivo === null) return null;
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($archivo);
        return in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true) ? ['archivo' => $archivo, 'mime' => $mime] : null;
    }

    private function archivoLocal(string $ruta): ?string
    {
        if (!preg_match('#\A/?storage/[a-zA-Z0-9_./-]+\.(?:jpg|jpeg|png|webp)\z#i', $ruta)) return null;
        $raiz = realpath(dirname(__DIR__, 2) . '/storage');
        $archivo = realpath(dirname(__DIR__, 2) . '/' . ltrim($ruta, '/'));
        return $raiz && $archivo && str_starts_with($archivo, $raiz . DIRECTORY_SEPARATOR) && is_file($archivo) ? $archivo : null;
    }
}
