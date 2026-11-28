<?php
namespace App\Natys\Models;

use PDO;

/** Indicadores clínicos y financieros para un rango de fechas. */
class DashboardMetricasClinica
{
    public static function consultar(PDO $db, string $inicio, string $fin, string $hoy, string $manana, bool $saldoDelPeriodo = false): array
    {
        $query = static function (string $sql, array $params = []) use ($db): array {
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        };
        $mes = ['inicio' => $inicio, 'fin' => $fin];
        $nuevos = $query("SELECT IF(primera >= :inicio, 'Nuevos', 'Recurrentes') etiqueta, COUNT(*) total FROM (SELECT id_paciente, MIN(fecha_atencion) primera FROM consultas WHERE estado <> 'anulada' GROUP BY id_paciente) x WHERE EXISTS (SELECT 1 FROM consultas c WHERE c.id_paciente = x.id_paciente AND c.fecha_atencion >= :inicio_mes AND c.fecha_atencion < :fin AND c.estado <> 'anulada') GROUP BY etiqueta", ['inicio' => $inicio, 'inicio_mes' => $inicio, 'fin' => $fin]);
        $edades = $query("SELECT CASE WHEN TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) < 18 THEN 'Menores de 18' WHEN TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) < 30 THEN '18 a 29' WHEN TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) < 40 THEN '30 a 39' WHEN TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) < 50 THEN '40 a 49' ELSE '50 o más' END etiqueta, COUNT(*) total FROM pacientes p JOIN personas pe ON pe.id_persona = p.id_persona WHERE pe.fecha_nacimiento IS NOT NULL AND pe.activo = 1 GROUP BY etiqueta ORDER BY MIN(TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()))", []);
        $diagnosticos = $query("SELECT d.descripcion etiqueta, COUNT(*) total FROM diagnosticos_informe d JOIN versiones_informe vi ON vi.id_version = d.id_version WHERE vi.estado = 'emitido' AND vi.fecha_emision >= :inicio AND vi.fecha_emision < :fin GROUP BY d.descripcion ORDER BY total DESC, d.descripcion LIMIT 5", $mes);
        $informes = $query("SELECT COUNT(DISTINCT c.id_consulta) consultas, COUNT(DISTINCT CASE WHEN vi.estado = 'emitido' THEN c.id_consulta END) completos, AVG(CASE WHEN vi.estado = 'emitido' THEN TIMESTAMPDIFF(HOUR, c.fecha_atencion, vi.fecha_emision) END) horas FROM consultas c LEFT JOIN informes i ON i.id_consulta = c.id_consulta LEFT JOIN versiones_informe vi ON vi.id_informe = i.id_informe WHERE c.fecha_atencion >= :inicio AND c.fecha_atencion < :fin AND c.estado <> 'anulada'", $mes)[0];
        $montoCol = in_array('monto_usd', $db->query('SHOW COLUMNS FROM pagos_paciente')->fetchAll(PDO::FETCH_COLUMN), true) ? 'monto_usd' : 'monto';
        $pagos = $query("SELECT COALESCE(SUM(CASE WHEN fecha_pago >= :hoy AND fecha_pago < :manana THEN $montoCol ELSE 0 END), 0) hoy, COALESCE(SUM($montoCol), 0) mes FROM pagos_paciente WHERE fecha_pago >= :inicio AND fecha_pago < :fin AND estado = 'confirmado' AND moneda = 'USD'", ['hoy' => $hoy, 'manana' => $manana] + $mes)[0];
        $metodos = $query("SELECT m.nombre etiqueta, SUM(p.$montoCol) total FROM pagos_paciente p JOIN metodos_pago_clinica m ON m.id_metodo = p.id_metodo WHERE p.fecha_pago >= :inicio AND p.fecha_pago < :fin AND p.estado = 'confirmado' AND p.moneda = 'USD' GROUP BY m.id_metodo, m.nombre ORDER BY total DESC", $mes);
        $precioCol = in_array('precio_unitario_usd', $db->query('SHOW COLUMNS FROM cargos_paciente')->fetchAll(PDO::FETCH_COLUMN), true) ? 'precio_unitario_usd' : 'precio_unitario';
        $aplicadoCol = in_array('monto_usd', $db->query('SHOW COLUMNS FROM aplicaciones_pago')->fetchAll(PDO::FETCH_COLUMN), true) ? 'monto_usd' : 'monto_aplicado';
        $saldo = $query("SELECT COALESCE(SUM(GREATEST(0, c.cantidad * c.$precioCol - COALESCE((SELECT SUM(a.$aplicadoCol) FROM aplicaciones_pago a JOIN pagos_paciente p ON p.id_pago = a.id_pago WHERE a.id_cargo = c.id_cargo AND p.estado = 'confirmado'), 0))),0) total FROM cargos_paciente c WHERE c.estado = 'vigente' AND c.moneda = 'USD'" . ($saldoDelPeriodo ? ' AND c.fecha_cargo >= :inicio AND c.fecha_cargo < :fin' : ''), $saldoDelPeriodo ? $mes : [])[0];
        return ['nuevos' => $nuevos, 'edades' => $edades, 'diagnosticos' => $diagnosticos, 'horas' => $informes['horas'] === null ? null : round((float) $informes['horas'], 1), 'tasa_informes' => (int) $informes['consultas'] > 0 ? round(100 * (int) $informes['completos'] / (int) $informes['consultas'], 1) : null, 'cobrado_hoy' => (float) $pagos['hoy'], 'cobrado_mes' => (float) $pagos['mes'], 'saldo' => (float) $saldo['total'], 'metodos' => $metodos];
    }
}
