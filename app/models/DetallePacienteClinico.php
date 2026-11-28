<?php
namespace App\Natys\Models;

use PDO;

/** Datos de una sola paciente; conserva separados los registros clínicos históricos. */
class DetallePacienteClinico
{
    private PDO $db;

    public function __construct()
    {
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
        $stmt = $this->db->prepare('SELECT pe.id_persona, pe.nombres, pe.apellidos, pe.tipo_documento, pe.numero_documento, pe.fecha_nacimiento, pe.telefono, pe.correo, pe.direccion, pe.activo, p.numero_historia, p.edad_menarquia, p.edad_menopausia, p.observaciones_administrativas FROM pacientes p JOIN personas pe ON pe.id_persona = p.id_persona WHERE p.id_persona = :id');
        $stmt->execute(['id' => $id]);
        $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$paciente) return null;
        $representantes = $this->todos('SELECT r.nombres, r.apellidos, r.tipo_documento, r.numero_documento, r.telefono, r.correo, rp.parentesco_o_vinculo, rp.observaciones FROM representantes_paciente rp JOIN personas r ON r.id_persona = rp.id_representante WHERE rp.id_paciente = :id AND (rp.fecha_fin IS NULL OR rp.fecha_fin >= CURDATE()) ORDER BY rp.id_representacion DESC', $id);
        $alergias = $this->todos('SELECT sustancia, reaccion, gravedad, estado, observaciones FROM alergias WHERE id_paciente = :id ORDER BY id_alergia DESC', $id);
        $antecedentes = $this->todos('SELECT categoria, descripcion, fecha_inicio, fecha_fin, observaciones FROM antecedentes WHERE id_paciente = :id ORDER BY id_antecedente DESC', $id);
        $consultas = $this->todos('SELECT c.id_consulta, c.fecha_atencion, c.estado, c.motivo, c.notas, ev.gestas, ev.cesareas, ev.abortos, ev.fecha_ultima_menstruacion, ev.observaciones AS evaluacion FROM consultas c LEFT JOIN evaluaciones_consulta ev ON ev.id_consulta = c.id_consulta WHERE c.id_paciente = :id ORDER BY c.fecha_atencion DESC LIMIT 20', $id);
        $imagenes = $this->todos('SELECT im.id_imagen, im.id_estudio, im.descripcion, im.fecha_registro, im.ruta_almacenamiento, te.nombre AS tipo_estudio, e.fecha_estudio FROM imagenes_estudio im JOIN estudios e ON e.id_estudio = im.id_estudio JOIN consultas c ON c.id_consulta = e.id_consulta JOIN tipos_estudio te ON te.id_tipo_estudio = e.id_tipo_estudio WHERE c.id_paciente = :id AND im.activo = 1 ORDER BY im.fecha_registro DESC, im.id_imagen DESC', $id);
        foreach ($imagenes as &$imagen) {
            $imagen['disponible'] = $this->archivoLocal((string) $imagen['ruta_almacenamiento']) !== null;
            $imagen['url'] = $imagen['disponible'] ? 'index.php?url=detalle_paciente_clinica&action=imagen&id=' . (int) $imagen['id_imagen'] : null;
            unset($imagen['ruta_almacenamiento']);
        }
        unset($imagen);
        return compact('paciente', 'representantes', 'alergias', 'antecedentes', 'consultas', 'imagenes');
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
