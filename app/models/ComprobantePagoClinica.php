<?php
namespace App\Natys\Models;

use PDO;

final class ComprobantePagoClinica
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        require_once dirname(__DIR__, 2) . '/config/config.php';
        $this->db = $db ?? new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO), DB_USER_NEGOCIO, DB_PASS_NEGOCIO, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
    }

    private function columna(string $tabla, string $preferida, string $anterior): string
    {
        $sql = 'SHOW COLUMNS FROM ' . $tabla . ' LIKE ' . $this->db->quote($preferida);
        return $this->db->query($sql)->fetch() ? $preferida : $anterior;
    }

    public function datos(int $id): ?array
    {
        $monto = $this->columna('pagos_paciente', 'monto_usd', 'monto');
        $aplicado = $this->columna('aplicaciones_pago', 'monto_usd', 'monto_aplicado');
        $consulta = $this->db->prepare("SELECT p.id_pago, p.fecha_pago, p.$monto AS monto, p.moneda, p.referencia, p.observaciones, p.estado, pe.nombres, pe.apellidos, pe.tipo_documento, pe.numero_documento, pa.numero_historia, mp.nombre AS metodo FROM pagos_paciente p JOIN personas pe ON pe.id_persona=p.id_paciente JOIN pacientes pa ON pa.id_persona=p.id_paciente JOIN metodos_pago_clinica mp ON mp.id_metodo=p.id_metodo WHERE p.id_pago=?");
        $consulta->execute([$id]);
        $pago = $consulta->fetch(PDO::FETCH_ASSOC);
        if (!$pago) return null;
        $consulta = $this->db->prepare("SELECT c.id_cargo, c.concepto, a.$aplicado AS monto FROM aplicaciones_pago a JOIN cargos_paciente c ON c.id_cargo=a.id_cargo WHERE a.id_pago=? ORDER BY c.id_cargo");
        $consulta->execute([$id]);
        $aplicaciones = $consulta->fetchAll(PDO::FETCH_ASSOC);
        $consulta = $this->db->prepare('SELECT ruta FROM comprobantes_pago_clinica WHERE id_pago=?');
        $consulta->execute([$id]);
        $ruta = $consulta->fetchColumn();
        $archivo = null;
        if ($ruta && preg_match('#^storage/clinica/comprobantes/[a-f0-9]{32}\.jpg$#', $ruta)) {
            $posible = dirname(__DIR__, 2) . '/' . $ruta;
            if (is_file($posible)) $archivo = $posible;
        }
        return compact('pago', 'aplicaciones', 'archivo');
    }

    public function guardarImagen(int $id, array $archivo): void
    {
        if (($archivo['error'] ?? -1) !== UPLOAD_ERR_OK || ($archivo['size'] ?? 0) > 8 * 1024 * 1024 || !is_uploaded_file($archivo['tmp_name'] ?? '')) throw new \InvalidArgumentException('La imagen debe pesar menos de 8 MB.');
        $datos = @getimagesize($archivo['tmp_name']);
        if (!$datos || !in_array($datos['mime'], ['image/jpeg','image/png','image/webp'], true)) throw new \InvalidArgumentException('Usa una imagen JPG, PNG o WebP.');
        $origen = match ($datos['mime']) { 'image/jpeg' => imagecreatefromjpeg($archivo['tmp_name']), 'image/png' => imagecreatefrompng($archivo['tmp_name']), default => imagecreatefromwebp($archivo['tmp_name']) };
        if (!$origen) throw new \InvalidArgumentException('No se pudo leer la imagen.');
        $escala = min(1, 1600 / max($datos[0], $datos[1]));
        $ancho = max(1, (int) round($datos[0] * $escala));
        $alto = max(1, (int) round($datos[1] * $escala));
        $reducida = imagescale($origen, $ancho, $alto);
        imagedestroy($origen);
        if (!$reducida) throw new \InvalidArgumentException('No se pudo optimizar la imagen.');
        $ruta = 'storage/clinica/comprobantes/' . bin2hex(random_bytes(16)) . '.jpg';
        $destino = dirname(__DIR__, 2) . '/' . $ruta;
        if (!is_dir(dirname($destino))) mkdir(dirname($destino), 0750, true);
        $guardada = imagejpeg($reducida, $destino, 78);
        imagedestroy($reducida);
        if (!$guardada) throw new \RuntimeException('No se pudo escribir la imagen optimizada.');
        try {
            $consulta = $this->db->prepare('INSERT INTO comprobantes_pago_clinica (id_pago,ruta,tipo_mime) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE ruta=VALUES(ruta), tipo_mime=VALUES(tipo_mime)');
            $consulta->execute([$id, $ruta, 'image/jpeg']);
        } catch (\Throwable $e) { unlink($destino); throw $e; }
    }
}
