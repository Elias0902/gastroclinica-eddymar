<?php
namespace App\Natys\Models;
use PDO;
class InformeClinicoPdf {
    private PDO $db;
    public function __construct() {
        require_once dirname(__DIR__, 2) . '/config/config.php';
        $this->db = new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO), DB_USER_NEGOCIO, DB_PASS_NEGOCIO, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
    }
    private function all(string $sql, int $id): array {
        $stmt = $this->db->prepare($sql); $stmt->execute(['id' => $id]); return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function datos(int $id): ?array {
        $rows = $this->all('SELECT i.id_informe, i.tipo, i.id_consulta, c.fecha_atencion, c.motivo, pe.nombres, pe.apellidos, pe.tipo_documento, pe.numero_documento, pe.fecha_nacimiento, p.numero_historia, ev.gestas, ev.cesareas, ev.abortos, vi.id_version, vi.numero_version, vi.estado, vi.fecha_emision, vi.conclusion, vi.recomendaciones FROM informes i JOIN consultas c ON c.id_consulta = i.id_consulta JOIN pacientes p ON p.id_persona = c.id_paciente JOIN personas pe ON pe.id_persona = p.id_persona LEFT JOIN evaluaciones_consulta ev ON ev.id_consulta = c.id_consulta JOIN versiones_informe vi ON vi.id_informe = i.id_informe WHERE i.id_informe = :id ORDER BY vi.numero_version DESC LIMIT 1', $id);
        if (!$rows) return null;
        $informe = $rows[0];
        $secciones = $this->all('SELECT titulo, contenido FROM secciones_informe WHERE id_version = :id ORDER BY orden', (int) $informe['id_version']);
        $diagnosticos = $this->all('SELECT descripcion FROM diagnosticos_informe WHERE id_version = :id ORDER BY orden', (int) $informe['id_version']);
        $imagenes = $this->all('SELECT im.descripcion, im.ruta_almacenamiento, te.nombre AS estudio FROM imagenes_estudio im JOIN estudios e ON e.id_estudio = im.id_estudio JOIN tipos_estudio te ON te.id_tipo_estudio = e.id_tipo_estudio WHERE e.id_consulta = :id AND im.activo = 1 ORDER BY e.fecha_estudio, im.id_imagen', (int) $informe['id_consulta']);
        $raiz = realpath(dirname(__DIR__, 2) . '/storage');
        foreach ($imagenes as &$imagen) {
            $ruta = (string) $imagen['ruta_almacenamiento'];
            $archivo = preg_match('#\A/?storage/[a-zA-Z0-9_./-]+\.(jpg|jpeg|png|webp)\z#i', $ruta) ? realpath(dirname(__DIR__, 2) . '/' . ltrim($ruta, '/')) : false;
            $imagen['archivo'] = $raiz && $archivo && str_starts_with($archivo, $raiz . DIRECTORY_SEPARATOR) && is_file($archivo) && getimagesize($archivo) !== false ? $archivo : null;
            unset($imagen['ruta_almacenamiento']);
        }
        return compact('informe', 'secciones', 'diagnosticos', 'imagenes');
    }
}
