<?php
namespace App\Natys\Models;

use PDO;
use Throwable;

/** Bandeja personal y avisos generales autorizados. */
class BandejaNotificacionesClinica
{
    private PDO $db;
    public function __construct()
    {
        require_once dirname(__DIR__, 2) . '/config/config.php';
        $this->db = new PDO(natysMariaDbDsn(DB_HOST_SECURITY, DB_PORT_SECURITY, DB_NAME_SECURITY), DB_USER_SECURITY, DB_PASS_SECURITY,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
    }
    public function listar(int $usuario, int $pagina = 1): array
    {
        $pagina = max(1, $pagina);
        $rol = $this->rol($usuario);
        $personales = $this->db->prepare("SELECT CONCAT('p:', id_notificaciones) id, fecha_notificacion fecha, titulo, descripcion_notificacion descripcion, tipo, enlace, leido FROM notificaciones WHERE id_usuario = ? AND status = 1");
        $personales->execute([$usuario]);
        $items = $personales->fetchAll(PDO::FETCH_ASSOC);
        try {
            $generales = $this->db->prepare("SELECT CONCAT('g:', g.id_notificacion_general) id, g.fecha_evento fecha, g.titulo, g.descripcion, g.accion tipo, g.enlace, IF(l.id_usuario IS NULL, 0, 1) leido FROM notificaciones_generales g LEFT JOIN notificaciones_generales_leidas l ON l.id_notificacion_general = g.id_notificacion_general AND l.id_usuario = :leido_usuario WHERE g.status = 1 AND (g.alcance = 'global' OR (g.alcance = 'rol' AND g.id_rol_destino = :rol) OR (g.alcance = 'modulo' AND EXISTS (SELECT 1 FROM accesos a JOIN permisos p ON p.id_permisos = a.id_permiso WHERE a.id_rol = :rol_acceso AND a.id_modulo = g.id_modulo_destino AND a.status = 1 AND p.nombre_permiso = 'Consultar'))) ORDER BY g.fecha_evento DESC LIMIT 500");
            $generales->execute(['leido_usuario' => $usuario, 'rol' => $rol, 'rol_acceso' => $rol]);
            $items = array_merge($items, $generales->fetchAll(PDO::FETCH_ASSOC));
        } catch (Throwable $e) {
            // La tabla general es opcional hasta importar 04_notificaciones_generales.sql.
        }
        usort($items, fn($a, $b) => strcmp((string) $b['fecha'], (string) $a['fecha']));
        return ['data' => array_slice($items, ($pagina - 1) * 10, 10), 'total' => count($items), 'no_leidas' => count(array_filter($items, fn($item) => !(bool) $item['leido'])), 'pagina' => $pagina, 'paginas' => max(1, (int) ceil(count($items) / 10))];
    }
    public function marcarLeida(int $usuario, string $id): void
    {
        if (!preg_match('/\A([pg]):([1-9][0-9]*)\z/', $id, $partes)) throw new \InvalidArgumentException('Aviso inválido');
        if ($partes[1] === 'p') {
            $stmt = $this->db->prepare('UPDATE notificaciones SET leido = 1 WHERE id_notificaciones = ? AND id_usuario = ? AND status = 1');
            $stmt->execute([(int) $partes[2], $usuario]);
            return;
        }
        $rol = $this->rol($usuario);
        $stmt = $this->db->prepare("INSERT IGNORE INTO notificaciones_generales_leidas (id_notificacion_general, id_usuario) SELECT g.id_notificacion_general, :usuario_insertar FROM notificaciones_generales g WHERE g.id_notificacion_general = :id AND g.status = 1 AND (g.alcance = 'global' OR (g.alcance = 'rol' AND g.id_rol_destino = :rol) OR (g.alcance = 'modulo' AND EXISTS (SELECT 1 FROM accesos a JOIN permisos p ON p.id_permisos = a.id_permiso WHERE a.id_rol = :rol_acceso AND a.id_modulo = g.id_modulo_destino AND a.status = 1 AND p.nombre_permiso = 'Consultar')))");
        $stmt->execute(['usuario_insertar' => $usuario, 'id' => (int) $partes[2], 'rol' => $rol, 'rol_acceso' => $rol]);
    }
    private function rol(int $usuario): int
    {
        $stmt = $this->db->prepare('SELECT id_rol_usuario FROM usuarios WHERE id_usuario = ? AND status = 1');
        $stmt->execute([$usuario]);
        return (int) $stmt->fetchColumn();
    }
}
