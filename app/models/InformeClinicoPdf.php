<?php
namespace App\Natys\Models;
use PDO;
class InformeClinicoPdf {
    private PDO $db;
    public function __construct(?PDO $db = null) {
        if ($db !== null) { $this->db = $db; return; }
        require_once dirname(__DIR__, 2) . '/config/config.php';
        $this->db = new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO), DB_USER_NEGOCIO, DB_PASS_NEGOCIO, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
    }
    private function all(string $sql, int $id): array {
        $stmt = $this->db->prepare($sql); $stmt->execute(['id' => $id]); return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function datos(int $id): ?array {
        $rows = $this->all('SELECT i.id_informe, i.tipo, i.id_consulta, c.id_paciente, c.id_cita, c.fecha_atencion, c.estado AS estado_consulta, c.motivo, c.notas, CONCAT(pr.nombres, " ", pr.apellidos) AS profesional, pe.nombres, pe.apellidos, pe.tipo_documento, pe.numero_documento, pe.fecha_nacimiento, pe.telefono, pe.correo, pe.direccion, p.numero_historia, p.ocupacion, p.sexo, p.edad_menarquia, p.edad_menopausia, p.observaciones_administrativas, ev.altura_cm, ev.peso_kg, ev.tension_sistolica, ev.tension_diastolica, ev.fecha_ultima_menstruacion, ev.gestas, ev.partos, ev.cesareas, ev.abortos, ev.antecedentes_ginecologicos, ev.antecedentes_obstetricos, ev.observaciones AS evaluacion_observaciones, vi.id_version, vi.numero_version, vi.estado, vi.fecha_creacion, vi.fecha_emision, vi.conclusion, vi.recomendaciones FROM informes i JOIN consultas c ON c.id_consulta = i.id_consulta JOIN personas pr ON pr.id_persona = c.id_profesional JOIN pacientes p ON p.id_persona = c.id_paciente JOIN personas pe ON pe.id_persona = p.id_persona LEFT JOIN evaluaciones_consulta ev ON ev.id_consulta = c.id_consulta JOIN versiones_informe vi ON vi.id_informe = i.id_informe WHERE i.id_informe = :id ORDER BY vi.numero_version DESC LIMIT 1', $id);
        if (!$rows) return null;
        $informe = $rows[0];
        $paciente = (int) $informe['id_paciente'];
        $consulta = (int) $informe['id_consulta'];
        $historia = $this->all('SELECT h.fecha, h.titulo, h.contenido, CONCAT(pe.nombres, " ", pe.apellidos) AS profesional FROM entradas_historia h JOIN personas pe ON pe.id_persona = h.id_profesional WHERE h.id_paciente = :id AND h.activo = 1 ORDER BY h.fecha, h.id_entrada', $paciente);
        $cita = $informe['id_cita'] ? ($this->all('SELECT inicio, fin, estado, motivo, observaciones FROM citas WHERE id_cita = :id', (int) $informe['id_cita'])[0] ?? null) : null;
        $representantes = $this->all('SELECT pe.nombres, pe.apellidos, pe.tipo_documento, pe.numero_documento, pe.telefono, pe.correo, rp.parentesco_o_vinculo, rp.fecha_inicio, rp.fecha_fin, rp.observaciones FROM representantes_paciente rp JOIN personas pe ON pe.id_persona = rp.id_representante WHERE rp.id_paciente = :id ORDER BY rp.id_representacion', $paciente);
        $alergias = $this->all('SELECT sustancia, reaccion, gravedad, estado, observaciones FROM alergias WHERE id_paciente = :id ORDER BY id_alergia', $paciente);
        $antecedentes = $this->all('SELECT categoria, descripcion, fecha_inicio, fecha_fin, observaciones FROM antecedentes WHERE id_paciente = :id ORDER BY id_antecedente', $paciente);
        // Alcance explícito: los estudios vinculados; si no hay selección, toda la consulta.
        $alcance = 'e.id_consulta = :id AND e.activo = 1 AND (NOT EXISTS (SELECT 1 FROM informes_estudios ie WHERE ie.id_informe = ' . $id . ') OR EXISTS (SELECT 1 FROM informes_estudios ie WHERE ie.id_informe = ' . $id . ' AND ie.id_estudio = e.id_estudio))';
        $estudios = $this->all('SELECT e.id_estudio, e.fecha_estudio, e.estado, e.observaciones, te.nombre FROM estudios e JOIN tipos_estudio te ON te.id_tipo_estudio = e.id_tipo_estudio WHERE ' . $alcance . ' ORDER BY e.fecha_estudio, e.id_estudio', $consulta);
        foreach ($estudios as &$estudio) {
            $estudio['hallazgos'] = $this->all('SELECT h.id_hallazgo, a.nombre, h.lateralidad, h.descripcion FROM hallazgos_estudio h JOIN estructuras_anatomicas a ON a.id_estructura = h.id_estructura WHERE h.id_estudio = :id ORDER BY h.id_hallazgo', (int) $estudio['id_estudio']);
            foreach ($estudio['hallazgos'] as &$hallazgo) {
                $hallazgo['mediciones'] = $this->all('SELECT nombre, valor, unidad FROM mediciones_hallazgo WHERE id_hallazgo = :id ORDER BY id_medicion', (int) $hallazgo['id_hallazgo']);
            }
            unset($hallazgo);
        }
        unset($estudio);
        $prescripciones = $this->all('SELECT pr.fecha_prescripcion, pr.observaciones, m.nombre, m.presentacion, d.indicacion, d.dosis, d.via_administracion, d.frecuencia, d.duracion FROM prescripciones pr LEFT JOIN detalle_prescripcion d ON d.id_prescripcion = pr.id_prescripcion LEFT JOIN medicamentos m ON m.id_medicamento = d.id_medicamento WHERE pr.id_consulta = :id ORDER BY pr.fecha_prescripcion, d.id_detalle', $consulta);
        $secciones = $this->all('SELECT titulo, contenido FROM secciones_informe WHERE id_version = :id ORDER BY orden', (int) $informe['id_version']);
        $diagnosticos = $this->all('SELECT descripcion FROM diagnosticos_informe WHERE id_version = :id ORDER BY orden', (int) $informe['id_version']);
        $imagenes = $this->all('SELECT im.descripcion, im.ruta_almacenamiento, e.id_estudio, e.fecha_estudio, te.nombre AS estudio FROM imagenes_estudio im JOIN estudios e ON e.id_estudio = im.id_estudio JOIN tipos_estudio te ON te.id_tipo_estudio = e.id_tipo_estudio WHERE ' . $alcance . ' AND im.activo = 1 ORDER BY e.fecha_estudio, im.id_imagen', $consulta);
        $raiz = realpath(dirname(__DIR__, 2) . '/storage');
        foreach ($imagenes as &$imagen) {
            $ruta = (string) $imagen['ruta_almacenamiento'];
            $archivo = preg_match('#\A/?storage/[a-zA-Z0-9_./-]+\.(jpg|jpeg|png|webp)\z#i', $ruta) ? realpath(dirname(__DIR__, 2) . '/' . ltrim($ruta, '/')) : false;
            $imagen['archivo'] = $raiz && $archivo && str_starts_with($archivo, $raiz . DIRECTORY_SEPARATOR) && is_file($archivo) && getimagesize($archivo) !== false ? $archivo : null;
            unset($imagen['ruta_almacenamiento']);
        }
        unset($imagen);
        return compact('informe', 'historia', 'cita', 'representantes', 'alergias', 'antecedentes', 'estudios', 'prescripciones', 'secciones', 'diagnosticos', 'imagenes');
    }
}
