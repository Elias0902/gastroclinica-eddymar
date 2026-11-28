<?php

namespace App\Natys\Models;

use PDO;

/** Lectura de cobros, pagos y existencias del esquema de negocio. */
class ListadoFinanzasClinica extends ListadoClinico
{
    private array $columnas = [];

    public function manejarAccion($action, $datos = null): array
    {
        try {
            $db = $this->conexion();
            foreach (['servicios_clinica', 'cargos_paciente', 'pagos_paciente', 'detalle_compra_insumos'] as $tabla) {
                $this->columnas[$tabla] = $db->query('SHOW COLUMNS FROM ' . $tabla)->fetchAll(PDO::FETCH_COLUMN);
            }
        } catch (\PDOException $e) {
            return $this->errorConsulta($e);
        }
        return parent::manejarAccion($action, $datos);
    }

    private function columna(string $tabla, string $nueva, string $anterior): string
    {
        return in_array($nueva, $this->columnas[$tabla] ?? [], true) ? $nueva : $anterior;
    }

    protected function errorConsulta(\PDOException $e): array
    {
        error_log('Error en listado de finanzas: ' . $e->getMessage());
        $codigo = (int) ($e->errorInfo[1] ?? 0);
        $mensaje = match ($codigo) {
            1146 => 'Falta una tabla o vista de finanzas en gastroclinica_negocio.',
            1054 => 'La estructura de una tabla de finanzas no coincide con los SQL cargados.',
            1049 => 'No existe la base gastroclinica_negocio configurada.',
            default => 'No se pudo conectar o consultar gastroclinica_negocio. Revisa MariaDB y el registro de errores de PHP.',
        };
        return ['status' => false, 'msj' => $mensaje, 'data' => []];
    }

    protected function conexion(): PDO
    {
        static $conexion = null;
        return $conexion ??= new PDO(
            natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO),
            DB_USER_NEGOCIO,
            DB_PASS_NEGOCIO,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]
        );
    }

    protected function consultas(): array
    {
        $precioServicio = $this->columna('servicios_clinica', 'precio_usd', 'precio_referencia');
        $precioCargo = $this->columna('cargos_paciente', 'precio_unitario_usd', 'precio_unitario');
        $montoPago = $this->columna('pagos_paciente', 'monto_usd', 'monto');
        $costoCompra = $this->columna('detalle_compra_insumos', 'costo_unitario_usd', 'costo_unitario');
        $imagenServicio = in_array('imagen', $this->columnas['servicios_clinica'] ?? [], true) ? 's.imagen' : 'NULL AS imagen';
        return [
            'cobros_clinica' => [
                'select' => "CONCAT(pe.nombres, ' ', pe.apellidos), s.concepto, s.total_cargo, s.pagado, s.pendiente, s.moneda, s.estado_pago, s.id_cargo",
                'from' => 'FROM vista_estado_cobro s JOIN personas pe ON pe.id_persona = s.id_paciente',
                'order' => 's.id_cargo DESC',
            ],
            'cargos_clinica' => [
                'select' => "c.fecha_cargo, CONCAT(pe.nombres, ' ', pe.apellidos), c.concepto, c.cantidad, c.$precioCargo, c.moneda, c.estado, c.id_cargo, EXISTS(SELECT 1 FROM aplicaciones_pago a JOIN pagos_paciente p ON p.id_pago=a.id_pago WHERE a.id_cargo=c.id_cargo AND p.estado='confirmado')",
                'from' => 'FROM cargos_paciente c JOIN personas pe ON pe.id_persona = c.id_paciente',
                'order' => 'c.fecha_cargo DESC, c.id_cargo DESC',
                'active' => "CASE WHEN c.estado='vigente' THEN 1 ELSE 0 END",
            ],
            'pagos_clinica' => [
                'select' => "p.fecha_pago, CONCAT(pe.nombres, ' ', pe.apellidos), p.$montoPago, p.moneda, mp.nombre, p.referencia, p.estado, p.id_pago",
                'from' => 'FROM pagos_paciente p JOIN personas pe ON pe.id_persona = p.id_paciente JOIN metodos_pago_clinica mp ON mp.id_metodo = p.id_metodo',
                'order' => 'p.fecha_pago DESC, p.id_pago DESC',
                'active' => "CASE WHEN p.estado='confirmado' THEN 1 ELSE 0 END",
            ],
            'servicios_clinica' => [
                'select' => "s.nombre, s.descripcion, s.$precioServicio, s.moneda_referencia, IF(s.activo = 1, 'Activo', 'Inactivo'), s.id_servicio, $imagenServicio",
                'from' => 'FROM servicios_clinica s',
                'order' => 's.nombre ASC',
                'active' => 's.activo',
            ],
            'metodos_pago_clinica' => [
                'select' => "m.nombre, IF(m.activo = 1, 'Activo', 'Inactivo'), m.id_metodo",
                'from' => 'FROM metodos_pago_clinica m',
                'order' => 'm.nombre ASC',
                'active' => 'm.activo',
            ],
            'insumos_clinica' => [
                'select' => "i.nombre, i.unidad, s.stock_actual, i.stock_minimo, IF(s.requiere_reposicion = 1, 'Reponer', 'Suficiente'), IF(i.activo = 1, 'Activo', 'Inactivo'), i.id_insumo",
                'from' => 'FROM insumos_clinica i JOIN vista_reposicion_insumos s ON s.id_insumo = i.id_insumo',
                'order' => 'i.nombre ASC',
                'active' => 'i.activo',
            ],
            'movimientos_insumo_clinica' => [
                'select' => 'm.fecha_movimiento, i.nombre, m.tipo, m.cantidad_firmada, i.unidad, m.id_consulta, m.motivo, m.id_movimiento, m.id_detalle_compra, m.id_movimiento_origen, EXISTS(SELECT 1 FROM movimientos_insumo r WHERE r.id_movimiento_origen=m.id_movimiento)',
                'from' => 'FROM movimientos_insumo m JOIN insumos_clinica i ON i.id_insumo = m.id_insumo',
                'order' => 'm.fecha_movimiento DESC, m.id_movimiento DESC',
                'active' => 'CASE WHEN m.id_movimiento_origen IS NULL AND NOT EXISTS(SELECT 1 FROM movimientos_insumo r WHERE r.id_movimiento_origen=m.id_movimiento) THEN 1 ELSE 0 END',
            ],
            'compras_insumos_clinica' => [
                'select' => "c.fecha_compra, p.nombre, c.numero_factura, (SELECT COALESCE(SUM(d.cantidad * d.$costoCompra),0) FROM detalle_compra_insumos d WHERE d.id_compra = c.id_compra), c.moneda, c.estado, c.id_compra",
                'from' => 'FROM compras_insumos c JOIN proveedores_clinica p ON p.id_proveedor = c.id_proveedor',
                'order' => 'c.fecha_compra DESC, c.id_compra DESC',
                'active' => "CASE WHEN c.estado<>'anulada' THEN 1 ELSE 0 END",
            ],
            'proveedores_clinica' => [
                'select' => "p.nombre, p.documento, p.telefono, p.correo, IF(p.activo = 1, 'Activo', 'Inactivo'), p.id_proveedor",
                'from' => 'FROM proveedores_clinica p',
                'order' => 'p.nombre ASC',
                'active' => 'p.activo',
            ],
        ];
    }
}
