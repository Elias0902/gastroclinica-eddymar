<?php
namespace App\Natys\Models;

use PDO;
use InvalidArgumentException;

final class BilleteraClinica
{
    private PDO $db;
    public const CATEGORIAS = ['insumos'=>'Insumos', 'administracion'=>'Gastos administrativos', 'mantenimiento'=>'Mantenimiento', 'servicios'=>'Servicios', 'otros'=>'Otros'];

    public function __construct(?PDO $db = null)
    {
        require_once dirname(__DIR__, 2) . '/config/config.php';
        $this->db = $db ?? new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO), DB_USER_NEGOCIO, DB_PASS_NEGOCIO, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT=>3]);
    }

    private function consulta(string $sql, array $datos = []): \PDOStatement
    {
        $q = $this->db->prepare($sql);
        $q->execute($datos);
        return $q;
    }

    private function columna(string $tabla, string $nueva, string $anterior): string
    {
        return $this->db->query('SHOW COLUMNS FROM ' . $tabla . ' LIKE ' . $this->db->quote($nueva))->fetch() ? $nueva : $anterior;
    }

    private function texto(array $datos, string $campo, int $maximo, bool $requerido = false): string
    {
        $valor = $datos[$campo] ?? '';
        if (!is_scalar($valor)) throw new InvalidArgumentException('Revisa ' . $campo . '.');
        $valor = trim((string) $valor);
        if (($requerido && $valor === '') || mb_strlen($valor) > $maximo) throw new InvalidArgumentException('Revisa ' . $campo . '.');
        return $valor;
    }

    public function registrar(array $datos, int $usuario): void
    {
        if ($usuario < 1) throw new InvalidArgumentException('Usuario inválido.');
        $tipo = $this->texto($datos, 'tipo', 10, true);
        $categoria = $this->texto($datos, 'categoria', 40, true);
        if (!in_array($tipo, ['ingreso','egreso'], true) || !isset(self::CATEGORIAS[$categoria])) throw new InvalidArgumentException('Selecciona tipo y categoría.');
        $monto = $this->texto($datos, 'monto_usd', 20, true);
        if (!preg_match('/^\d{1,12}(?:\.\d{1,2})?$/D', $monto) || (float)$monto <= 0) throw new InvalidArgumentException('El monto debe ser mayor que cero y tener hasta dos decimales.');
        $fecha = $this->texto($datos, 'fecha', 16, true);
        $f = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $fecha, new \DateTimeZone('America/Caracas'));
        if (!$f || $f->format('Y-m-d\TH:i') !== $fecha) throw new InvalidArgumentException('Fecha inválida.');
        $concepto = $this->texto($datos, 'concepto', 500, true);
        $destinatario = $this->texto($datos, 'destinatario', 150);
        $referencia = $this->texto($datos, 'referencia', 120);
        $compra = $this->texto($datos, 'id_compra', 20);
        if ($compra !== '' && (!ctype_digit($compra) || (int)$compra < 1 || $tipo !== 'egreso' || $categoria !== 'insumos')) throw new InvalidArgumentException('Una compra corresponde a una salida de insumos.');
        $this->db->beginTransaction();
        try {
            if ($compra !== '' && !$this->consulta("SELECT id_compra FROM compras_insumos WHERE id_compra=? AND estado <> 'anulada' FOR UPDATE", [$compra])->fetchColumn()) throw new InvalidArgumentException('Compra no disponible.');
            $this->consulta('INSERT INTO movimientos_billetera_clinica (tipo,categoria,concepto,monto_usd,fecha,referencia,destinatario,id_compra,id_usuario) VALUES (?,?,?,?,?,?,?,?,?)', [$tipo,$categoria,$concepto,$monto,$f->format('Y-m-d H:i:s'),$referencia,$destinatario,$compra === '' ? null : (int)$compra,$usuario]);
            $this->auditar('registrar', (int)$this->db->lastInsertId(), $usuario, $concepto);
            $this->db->commit();
        } catch (\Throwable $e) { $this->db->rollBack(); throw $e; }
    }

    private function auditar(string $accion, int $id, int $usuario, string $motivo): void
    {
        $this->consulta('INSERT INTO bitacora_finanzas (id_usuario_seguridad,modulo,accion,id_registro,motivo) VALUES (?,?,?,?,?)', [$usuario,'billetera_clinica',$accion,$id,$motivo]);
    }

    public function anular(array $datos, int $usuario): void
    {
        $id = filter_var($datos['id_movimiento'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        if (!$id || $usuario < 1) throw new InvalidArgumentException('Movimiento inválido.');
        $motivo = $this->texto($datos, 'motivo', 500, true);
        $this->db->beginTransaction();
        try {
            $q = $this->consulta("UPDATE movimientos_billetera_clinica SET estado='anulado', motivo_anulacion=? WHERE id_movimiento=? AND estado='vigente'", [$motivo,$id]);
            if ($q->rowCount() !== 1) throw new InvalidArgumentException('El movimiento ya está anulado o no existe.');
            $this->auditar('anular', $id, $usuario, $motivo);
            $this->db->commit();
        } catch (\Throwable $e) { $this->db->rollBack(); throw $e; }
    }

    public function resumen(string $mes, int $pagina, array $filtros = []): array
    {
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D', $mes)) throw new InvalidArgumentException('Selecciona un mes válido.');
        $inicio = $mes . '-01 00:00:00';
        $fin = (new \DateTimeImmutable($inicio))->modify('+1 month')->format('Y-m-d H:i:s');
        $colPago = $this->columna('pagos_paciente','monto_usd','monto');
        $tabla = "(SELECT CONCAT('P-',p.id_pago) codigo, p.id_pago id, 'pago' origen, p.fecha_pago fecha, 'ingreso' tipo, 'pagos_pacientes' categoria, CONCAT('Pago de ',pe.nombres,' ',pe.apellidos) concepto, p.$colPago monto, p.estado, p.referencia, mp.nombre destinatario FROM pagos_paciente p JOIN personas pe ON pe.id_persona=p.id_paciente JOIN metodos_pago_clinica mp ON mp.id_metodo=p.id_metodo
            UNION ALL SELECT CONCAT('B-',id_movimiento),id_movimiento,'manual',fecha,tipo,categoria,concepto,monto_usd,estado,referencia,destinatario FROM movimientos_billetera_clinica) m";
        $vigente = "estado IN ('confirmado','vigente')";
        $tipo = (string)($filtros['tipo'] ?? '');
        $categoria = (string)($filtros['categoria'] ?? '');
        $estado = (string)($filtros['estado'] ?? '');
        if (!in_array($tipo,['','ingreso','egreso'],true) || $categoria !== '' && !isset(self::CATEGORIAS[$categoria]) && $categoria !== 'pagos_pacientes' || !in_array($estado,['','vigente','anulado'],true)) throw new InvalidArgumentException('Filtros de billetera inválidos.');
        $condicion='fecha>=? AND fecha<?';
        $parametros=[$inicio,$fin];
        if ($tipo !== '') {$condicion.=' AND tipo=?';$parametros[]=$tipo;}
        if ($categoria !== '') {$condicion.=' AND categoria=?';$parametros[]=$categoria;}
        if ($estado !== '') $condicion.=$estado==='vigente'?" AND $vigente":" AND estado='anulado'";
        $totales = $this->consulta("SELECT COALESCE(SUM(CASE WHEN tipo='ingreso' THEN monto ELSE 0 END),0) ingresos, COALESCE(SUM(CASE WHEN tipo='egreso' THEN monto ELSE 0 END),0) egresos FROM $tabla WHERE fecha>=? AND fecha<? AND $vigente", [$inicio,$fin])->fetch(PDO::FETCH_ASSOC);
        $saldoPrevio = $this->consulta("SELECT COALESCE(SUM(CASE WHEN tipo='ingreso' THEN monto ELSE -monto END),0) FROM $tabla WHERE fecha<? AND $vigente", [$inicio])->fetchColumn();
        $categorias = $this->consulta("SELECT tipo,categoria,SUM(monto) total FROM $tabla WHERE fecha>=? AND fecha<? AND $vigente GROUP BY tipo,categoria",[$inicio,$fin])->fetchAll(PDO::FETCH_ASSOC);
        $total = (int)$this->consulta("SELECT COUNT(*) FROM $tabla WHERE $condicion", $parametros)->fetchColumn();
        $paginas = max(1, (int)ceil($total / 25));
        $pagina = max(1, min($pagina, $paginas));
        $offset = ($pagina - 1) * 25;
        $filas = $this->consulta("SELECT * FROM $tabla WHERE $condicion ORDER BY fecha DESC,codigo DESC LIMIT 25 OFFSET $offset", $parametros)->fetchAll(PDO::FETCH_ASSOC);
        $compras = $this->consulta("SELECT c.id_compra, c.numero_factura, pr.nombre FROM compras_insumos c JOIN proveedores_clinica pr ON pr.id_proveedor=c.id_proveedor WHERE c.estado <> 'anulada' ORDER BY c.id_compra DESC")->fetchAll(PDO::FETCH_ASSOC);
        return compact('filas','totales','saldoPrevio','total','pagina','paginas','compras','categorias','tipo','categoria','estado');
    }

    public function pacientes(): array
    {
        $cargo = $this->columna('cargos_paciente','precio_unitario_usd','precio_unitario');
        $pago = $this->columna('pagos_paciente','monto_usd','monto');
        $aplicado = $this->columna('aplicaciones_pago','monto_usd','monto_aplicado');
        return $this->consulta("SELECT p.id_persona, CONCAT(pe.nombres,' ',pe.apellidos) paciente,
            COALESCE(c.total,0) cargos, COALESCE(r.total,0) recibido, COALESCE(a.total,0) aplicado
            FROM pacientes p JOIN personas pe ON pe.id_persona=p.id_persona
            LEFT JOIN (SELECT id_paciente,SUM(cantidad*$cargo) total FROM cargos_paciente WHERE estado='vigente' GROUP BY id_paciente) c ON c.id_paciente=p.id_persona
            LEFT JOIN (SELECT id_paciente,SUM($pago) total FROM pagos_paciente WHERE estado='confirmado' GROUP BY id_paciente) r ON r.id_paciente=p.id_persona
            LEFT JOIN (SELECT pg.id_paciente,SUM(a.$aplicado) total FROM aplicaciones_pago a JOIN pagos_paciente pg ON pg.id_pago=a.id_pago JOIN cargos_paciente cg ON cg.id_cargo=a.id_cargo WHERE pg.estado='confirmado' AND cg.estado='vigente' GROUP BY pg.id_paciente) a ON a.id_paciente=p.id_persona
            WHERE c.total IS NOT NULL OR r.total IS NOT NULL ORDER BY pe.apellidos,pe.nombres")->fetchAll(PDO::FETCH_ASSOC);
    }
}
