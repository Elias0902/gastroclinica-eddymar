<?php

namespace App\Natys\Models;

use DateTimeImmutable;
use PDO;
use PDOException;

/** Operaciones financieras con bloqueo, reversión y bitácora en una transacción. */
final class OperacionesFinanzasClinica
{
    private ?PDO $db = null;
    private array $campos = [];

    public function __construct(?PDO $db = null)
    {
        $this->db = $db;
    }

    private function db(): PDO
    {
        return $this->db ??= new PDO(
            natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO),
            DB_USER_NEGOCIO, DB_PASS_NEGOCIO,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]
        );
    }

    private function columna(string $tabla, string $nueva, string $anterior): string
    {
        $this->campos[$tabla] ??= $this->db()->query('SHOW COLUMNS FROM ' . $tabla)->fetchAll(PDO::FETCH_COLUMN);
        return in_array($nueva, $this->campos[$tabla], true) ? $nueva : $anterior;
    }

    private function consulta(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    private static function texto(array $campos, string $nombre, int $maximo = 255, bool $requerido = false): ?string
    {
        $valor = $campos[$nombre] ?? null;
        if ($valor !== null && !is_scalar($valor)) throw new \InvalidArgumentException('Dato inválido en ' . $nombre . '.');
        $valor = trim((string) $valor);
        if ($requerido && $valor === '') throw new \InvalidArgumentException('Completa ' . str_replace('_', ' ', $nombre) . '.');
        if (mb_strlen($valor, 'UTF-8') > $maximo) throw new \InvalidArgumentException('Texto demasiado largo en ' . $nombre . '.');
        return $valor === '' ? null : $valor;
    }

    private static function id(array $campos, string $nombre, bool $requerido = false): ?int
    {
        $valor = $campos[$nombre] ?? null;
        if (($valor === null || $valor === '') && !$requerido) return null;
        $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) throw new \InvalidArgumentException('Selecciona un valor válido en ' . $nombre . '.');
        return $id;
    }

    private static function numero(array $campos, string $nombre, int $decimales = 2): string
    {
        $valor = self::texto($campos, $nombre, 30, true);
        if (!preg_match('/^\d{1,10}(?:\.\d{1,' . $decimales . '})?$/', $valor) || (float) $valor <= 0) {
            throw new \InvalidArgumentException('El valor de ' . str_replace('_', ' ', $nombre) . ' debe ser mayor que cero.');
        }
        return number_format((float) $valor, $decimales, '.', '');
    }

    private static function fecha(array $campos, string $nombre): string
    {
        $valor = str_replace('T', ' ', (string) self::texto($campos, $nombre, 30, true));
        if (strlen($valor) === 16) $valor .= ':00';
        $fecha = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $valor);
        if ($fecha === false || $fecha->format('Y-m-d H:i:s') !== $valor) throw new \InvalidArgumentException('Fecha inválida en ' . $nombre . '.');
        return $valor;
    }

    private function auditoria(string $modulo, string $accion, int $id, int $usuario, ?string $motivo = null): void
    {
        if ($usuario < 1) throw new \InvalidArgumentException('No se identificó al usuario.');
        $this->consulta('INSERT INTO bitacora_finanzas (id_usuario_seguridad,modulo,accion,id_registro,motivo) VALUES (?,?,?,?,?)', [$usuario,$modulo,$accion,$id,$motivo]);
    }

    public function manejarAccion(string $accion, array $datos): array
    {
        $modulo = (string) ($datos['modulo'] ?? '');
        if (!in_array($modulo, ['cargos_clinica','pagos_clinica','movimientos_insumo_clinica','compras_insumos_clinica'], true)) {
            return ['status'=>false,'msj'=>'Módulo financiero inválido.'];
        }
        try {
            if ($accion === 'opciones') return ['status'=>true,'data'=>$this->opciones()];
            if ($accion === 'obtener') return ['status'=>true,'data'=>$this->obtener($modulo, (int) ($datos['id'] ?? 0))];
            if (!in_array($accion, ['registrar','modificar','estado','recibir','revertir'], true)) return ['status'=>false,'msj'=>'Acción inválida.'];
            $id = (int) ($datos['id'] ?? 0);
            $usuario = (int) ($datos['usuario_actual'] ?? 0);
            $campos = (array) ($datos['campos'] ?? []);
            $db = $this->db();
            $anidada = $db->inTransaction();
            if ($anidada) $db->exec('SAVEPOINT operacion_finanzas_clinica');
            else $db->beginTransaction();
            try {
                if ($accion === 'registrar' || $accion === 'modificar') {
                    if (($accion === 'registrar' && $id !== 0) || ($accion === 'modificar' && $id < 1)) throw new \InvalidArgumentException('Registro inválido.');
                    $id = match ($modulo) {
                        'cargos_clinica' => $this->guardarCargo($campos, $id),
                        'pagos_clinica' => $this->guardarPago($campos, $id),
                        'movimientos_insumo_clinica' => $this->guardarMovimiento($campos, $id),
                        'compras_insumos_clinica' => $this->guardarCompra($campos, $id),
                    };
                    $this->auditoria($modulo, $accion, $id, $usuario);
                    $mensaje = $accion === 'registrar' ? 'Registro creado.' : 'Registro actualizado.';
                } elseif ($accion === 'recibir' && $modulo === 'compras_insumos_clinica') {
                    $this->recibirCompra($id);
                    $this->auditoria($modulo, 'recibir', $id, $usuario);
                    $mensaje = 'Compra recibida y stock actualizado.';
                } elseif ($accion === 'revertir' && $modulo === 'movimientos_insumo_clinica') {
                    $motivo = self::texto($campos, 'motivo_reversion', 500, true);
                    $this->revertirMovimiento($id, $motivo);
                    $this->auditoria($modulo, 'revertir', $id, $usuario, $motivo);
                    $mensaje = 'Movimiento revertido con un asiento nuevo.';
                } elseif ($accion === 'estado' && $modulo !== 'movimientos_insumo_clinica') {
                    $motivo = self::texto($campos, 'motivo_anulacion', 500, true);
                    $this->anular($modulo, $id, $motivo);
                    $this->auditoria($modulo, 'anular', $id, $usuario, $motivo);
                    $mensaje = 'Registro anulado; se conserva el historial.';
                } else {
                    throw new \InvalidArgumentException('Acción no disponible para este módulo.');
                }
                if ($anidada) $db->exec('RELEASE SAVEPOINT operacion_finanzas_clinica');
                else $db->commit();
                return ['status'=>true,'msj'=>$mensaje,'id'=>$id];
            } catch (\Throwable $e) {
                if ($db->inTransaction()) {
                    if ($anidada) {
                        $db->exec('ROLLBACK TO SAVEPOINT operacion_finanzas_clinica');
                        $db->exec('RELEASE SAVEPOINT operacion_finanzas_clinica');
                    } else $db->rollBack();
                }
                throw $e;
            }
        } catch (\InvalidArgumentException $e) {
            return ['status'=>false,'msj'=>$e->getMessage()];
        } catch (\Throwable $e) {
            error_log('Operación de finanzas ' . $modulo . ': ' . $e->getMessage());
            return ['status'=>false,'msj'=>'No se pudo completar la operación. Revisa los datos y el registro de errores.'];
        }
    }

    private function opciones(): array
    {
        $sql = [
            'pacientes' => "SELECT p.id_persona, CONCAT(pe.nombres,' ',pe.apellidos,' · ',COALESCE(p.numero_historia,'Sin historia')) FROM pacientes p JOIN personas pe ON pe.id_persona=p.id_persona WHERE pe.activo=1 ORDER BY pe.apellidos,pe.nombres",
            'consultas' => "SELECT c.id_consulta, CONCAT('#',c.id_consulta,' · ',pe.nombres,' ',pe.apellidos) FROM consultas c JOIN personas pe ON pe.id_persona=c.id_paciente WHERE c.estado<>'anulada' ORDER BY c.fecha_atencion DESC LIMIT 300",
            'estudios' => "SELECT e.id_estudio, CONCAT('#',e.id_estudio,' · ',t.nombre) FROM estudios e JOIN tipos_estudio t ON t.id_tipo_estudio=e.id_tipo_estudio WHERE e.estado<>'anulado' ORDER BY e.fecha_estudio DESC LIMIT 300",
            'servicios' => "SELECT id_servicio,nombre FROM servicios_clinica WHERE activo=1 ORDER BY nombre",
            'metodos_pago' => "SELECT id_metodo,nombre FROM metodos_pago_clinica WHERE activo=1 ORDER BY nombre",
            'insumos' => "SELECT id_insumo,nombre FROM insumos_clinica WHERE activo=1 ORDER BY nombre",
            'proveedores' => "SELECT id_proveedor,nombre FROM proveedores_clinica WHERE activo=1 ORDER BY nombre",
            'cargos' => "SELECT v.id_cargo, CONCAT('#',v.id_cargo,' · ',pe.nombres,' ',pe.apellidos,' · ',v.concepto,' · saldo ',ROUND(v.pendiente,2),' USD') FROM vista_estado_cobro v JOIN personas pe ON pe.id_persona=v.id_paciente ORDER BY v.id_cargo DESC LIMIT 500",
        ];
        $resultado = [];
        foreach ($sql as $clave => $consulta) $resultado[$clave] = $this->db()->query($consulta)->fetchAll(PDO::FETCH_KEY_PAIR);
        return $resultado;
    }

    private function obtener(string $modulo, int $id): array
    {
        if ($id < 1) throw new \InvalidArgumentException('Registro inválido.');
        [$tabla,$pk] = match ($modulo) {
            'cargos_clinica' => ['cargos_paciente','id_cargo'],
            'pagos_clinica' => ['pagos_paciente','id_pago'],
            'movimientos_insumo_clinica' => ['movimientos_insumo','id_movimiento'],
            'compras_insumos_clinica' => ['compras_insumos','id_compra'],
        };
        $fila = $this->consulta("SELECT * FROM $tabla WHERE $pk=?", [$id])->fetch(PDO::FETCH_ASSOC);
        if (!$fila) throw new \InvalidArgumentException('Registro no encontrado.');
        if ($modulo === 'cargos_clinica') $fila['precio_unitario_usd'] = $fila[$this->columna($tabla,'precio_unitario_usd','precio_unitario')];
        if ($modulo === 'pagos_clinica') {
            $fila['monto_usd'] = $fila[$this->columna($tabla,'monto_usd','monto')];
            $montoAplicado = $this->columna('aplicaciones_pago','monto_usd','monto_aplicado');
            $fila['aplicaciones'] = $this->consulta("SELECT id_cargo,$montoAplicado monto FROM aplicaciones_pago WHERE id_pago=? ORDER BY id_cargo", [$id])->fetchAll(PDO::FETCH_ASSOC);
            $fila['solo_metadata'] = $fila['aplicaciones'] !== [];
        }
        if ($modulo === 'movimientos_insumo_clinica') {
            $fila['cantidad'] = abs((float) $fila['cantidad_firmada']);
            $fila['direccion'] = $fila['cantidad_firmada'] < 0 ? 'salida' : 'entrada';
        }
        if ($modulo === 'compras_insumos_clinica') {
            $costo = $this->columna('detalle_compra_insumos','costo_unitario_usd','costo_unitario');
            $fila['detalles'] = $this->consulta("SELECT id_insumo,cantidad,$costo costo FROM detalle_compra_insumos WHERE id_compra=? ORDER BY id_detalle", [$id])->fetchAll(PDO::FETCH_ASSOC);
        }
        return $fila;
    }

    private function pacienteExiste(int $id): void
    {
        if (!$this->consulta('SELECT 1 FROM pacientes p JOIN personas pe ON pe.id_persona=p.id_persona WHERE p.id_persona=? AND pe.activo=1', [$id])->fetchColumn()) {
            throw new \InvalidArgumentException('La paciente no está activa.');
        }
    }

    private function relacionesClinicas(int $paciente, ?int $consulta, ?int $estudio): void
    {
        if ($consulta !== null && (int) $this->consulta('SELECT id_paciente FROM consultas WHERE id_consulta=? AND estado<>\'anulada\'', [$consulta])->fetchColumn() !== $paciente) {
            throw new \InvalidArgumentException('La consulta no pertenece a la paciente.');
        }
        if ($estudio !== null) {
            $relacion = $this->consulta('SELECT c.id_paciente,c.id_consulta FROM estudios e JOIN consultas c ON c.id_consulta=e.id_consulta WHERE e.id_estudio=? AND e.estado<>\'anulado\'', [$estudio])->fetch(PDO::FETCH_ASSOC);
            if (!$relacion || (int) $relacion['id_paciente'] !== $paciente || ($consulta !== null && (int) $relacion['id_consulta'] !== $consulta)) {
                throw new \InvalidArgumentException('El estudio no corresponde a la paciente y consulta.');
            }
        }
    }

    private function guardarCargo(array $entrada, int $id): int
    {
        $paciente = self::id($entrada,'id_paciente',true);
        $this->pacienteExiste($paciente);
        $consulta = self::id($entrada,'id_consulta');
        $estudio = self::id($entrada,'id_estudio');
        $servicio = self::id($entrada,'id_servicio');
        $this->relacionesClinicas($paciente,$consulta,$estudio);
        if ($servicio !== null && !$this->consulta('SELECT 1 FROM servicios_clinica WHERE id_servicio=? AND activo=1', [$servicio])->fetchColumn()) throw new \InvalidArgumentException('Servicio no disponible.');
        $precio = $this->columna('cargos_paciente','precio_unitario_usd','precio_unitario');
        $valores = [$paciente,$consulta,$estudio,$servicio,self::texto($entrada,'concepto',255,true),self::numero($entrada,'cantidad',3),self::numero($entrada,'precio_unitario_usd'),self::fecha($entrada,'fecha_cargo'),self::texto($entrada,'observaciones',500)];
        if ($id > 0) {
            $actual = $this->consulta('SELECT estado FROM cargos_paciente WHERE id_cargo=? FOR UPDATE',[$id])->fetchColumn();
            if ($actual !== 'vigente') throw new \InvalidArgumentException('Solo se modifica un cargo vigente.');
            if ($this->consulta("SELECT 1 FROM aplicaciones_pago a JOIN pagos_paciente p ON p.id_pago=a.id_pago WHERE a.id_cargo=? AND p.estado='confirmado' LIMIT 1",[$id])->fetchColumn()) throw new \InvalidArgumentException('El cargo tiene pagos aplicados. Corrige mediante anulación del pago y un cargo nuevo.');
            $this->consulta("UPDATE cargos_paciente SET id_paciente=?,id_consulta=?,id_estudio=?,id_servicio=?,concepto=?,cantidad=?,$precio=?,fecha_cargo=?,observaciones=? WHERE id_cargo=?", [...$valores,$id]);
            return $id;
        }
        $this->consulta("INSERT INTO cargos_paciente (id_paciente,id_consulta,id_estudio,id_servicio,concepto,cantidad,$precio,fecha_cargo,observaciones,moneda) VALUES (?,?,?,?,?,?,?,?,?,'USD')", $valores);
        return (int) $this->db()->lastInsertId();
    }

    private function aplicaciones(array $entrada, int $paciente, string $monto, int $pago): void
    {
        $ids = $entrada['cargo_id'] ?? [];
        $montos = $entrada['monto_aplicado'] ?? [];
        if (!is_array($ids) || !is_array($montos) || count($ids) !== count($montos) || count($ids) > 50) throw new \InvalidArgumentException('Aplicaciones del pago inválidas.');
        $aplicaciones = []; $suma = 0;
        foreach ($ids as $indice => $valor) {
            if ($valor === '' && ($montos[$indice] ?? '') === '') continue;
            $cargo = self::id(['cargo'=>$valor],'cargo',true);
            $importe = self::numero(['monto'=>$montos[$indice] ?? null],'monto');
            if (isset($aplicaciones[$cargo])) throw new \InvalidArgumentException('El cargo está repetido en el pago.');
            $aplicaciones[$cargo] = $importe;
            $suma += (int) round((float) $importe * 100);
        }
        if ($suma > (int) round((float) $monto * 100)) throw new \InvalidArgumentException('Lo aplicado supera el monto recibido.');
        ksort($aplicaciones);
        $columnaMonto = $this->columna('aplicaciones_pago','monto_usd','monto_aplicado');
        foreach ($aplicaciones as $cargo => $importe) {
            $fila = $this->consulta('SELECT id_paciente,estado,moneda FROM cargos_paciente WHERE id_cargo=? FOR UPDATE',[$cargo])->fetch(PDO::FETCH_ASSOC);
            if (!$fila || (int) $fila['id_paciente'] !== $paciente || $fila['estado'] !== 'vigente' || $fila['moneda'] !== 'USD') throw new \InvalidArgumentException('El cargo no corresponde a la paciente o no está vigente en USD.');
            $pendiente = (float) $this->consulta('SELECT pendiente FROM vista_estado_cobro WHERE id_cargo=?',[$cargo])->fetchColumn();
            if ((int) round((float) $importe * 100) > (int) round($pendiente * 100)) throw new \InvalidArgumentException('La aplicación supera el saldo del cargo #' . $cargo . '.');
            $this->consulta("INSERT INTO aplicaciones_pago (id_pago,id_cargo,$columnaMonto) VALUES (?,?,?)",[$pago,$cargo,$importe]);
        }
    }

    private function guardarPago(array $entrada, int $id): int
    {
        if ($id > 0) {
            $actual = $this->consulta('SELECT estado FROM pagos_paciente WHERE id_pago=? FOR UPDATE',[$id])->fetch(PDO::FETCH_ASSOC);
            if (!$actual || $actual['estado'] !== 'confirmado') throw new \InvalidArgumentException('Solo se modifica un pago confirmado.');
            if ($this->consulta('SELECT 1 FROM aplicaciones_pago WHERE id_pago=? LIMIT 1',[$id])->fetchColumn()) {
                $this->consulta('UPDATE pagos_paciente SET referencia=?,observaciones=? WHERE id_pago=?',[
                    self::texto($entrada,'referencia',120), self::texto($entrada,'observaciones',500), $id
                ]);
                return $id;
            }
        }
        $paciente = self::id($entrada,'id_paciente',true);
        $this->pacienteExiste($paciente);
        $metodo = self::id($entrada,'id_metodo',true);
        if (!$this->consulta('SELECT 1 FROM metodos_pago_clinica WHERE id_metodo=? AND activo=1',[$metodo])->fetchColumn()) throw new \InvalidArgumentException('Método de pago no disponible.');
        $monto = self::numero($entrada,'monto_usd');
        $fecha = self::fecha($entrada,'fecha_pago');
        $referencia = self::texto($entrada,'referencia',120);
        $observaciones = self::texto($entrada,'observaciones',500);
        $columna = $this->columna('pagos_paciente','monto_usd','monto');
        if ($id > 0) {
            $this->consulta("UPDATE pagos_paciente SET id_paciente=?,id_metodo=?,$columna=?,fecha_pago=?,referencia=?,observaciones=? WHERE id_pago=?",[$paciente,$metodo,$monto,$fecha,$referencia,$observaciones,$id]);
        } else {
            $this->consulta("INSERT INTO pagos_paciente (id_paciente,id_metodo,$columna,fecha_pago,referencia,observaciones,moneda,estado) VALUES (?,?,?,?,?,?,'USD','confirmado')",[$paciente,$metodo,$monto,$fecha,$referencia,$observaciones]);
            $id = (int) $this->db()->lastInsertId();
        }
        $this->aplicaciones($entrada,$paciente,$monto,$id);
        return $id;
    }

    private function bloquearStock(int $insumo, float $salida = 0): void
    {
        if (!$this->consulta('SELECT id_insumo FROM insumos_clinica WHERE id_insumo=? FOR UPDATE',[$insumo])->fetchColumn()) throw new \InvalidArgumentException('Insumo no encontrado.');
        if ($salida > 0) {
            $actual = (float) $this->consulta('SELECT stock_actual FROM vista_stock_insumos WHERE id_insumo=?',[$insumo])->fetchColumn();
            if ($actual + 0.0001 < $salida) throw new \InvalidArgumentException('Stock insuficiente para el insumo #' . $insumo . '.');
        }
    }

    private function guardarMovimiento(array $entrada, int $id): int
    {
        $motivo = self::texto($entrada,'motivo',255);
        if ($id > 0) {
            $fila = $this->consulta('SELECT id_movimiento FROM movimientos_insumo WHERE id_movimiento=? FOR UPDATE',[$id])->fetchColumn();
            if (!$fila) throw new \InvalidArgumentException('Movimiento no encontrado.');
            $this->consulta('UPDATE movimientos_insumo SET motivo=? WHERE id_movimiento=?',[$motivo,$id]);
            return $id;
        }
        $insumo = self::id($entrada,'id_insumo',true);
        if (!$this->consulta('SELECT 1 FROM insumos_clinica WHERE id_insumo=? AND activo=1',[$insumo])->fetchColumn()) throw new \InvalidArgumentException('Insumo no disponible.');
        $tipo = self::texto($entrada,'tipo',20,true);
        if (!in_array($tipo,['consumo','devolucion','ajuste'],true)) throw new \InvalidArgumentException('Tipo de movimiento inválido.');
        $cantidad = (float) self::numero($entrada,'cantidad',3);
        $direccion = self::texto($entrada,'direccion',20);
        if ($tipo === 'ajuste' && (!in_array($direccion,['entrada','salida'],true) || $motivo === null)) throw new \InvalidArgumentException('El ajuste necesita sentido y motivo.');
        $firmada = $tipo === 'consumo' || ($tipo === 'ajuste' && $direccion === 'salida') ? -$cantidad : $cantidad;
        $consulta = self::id($entrada,'id_consulta');
        $estudio = self::id($entrada,'id_estudio');
        if ($estudio !== null && $consulta !== null) {
            $real = (int) $this->consulta('SELECT id_consulta FROM estudios WHERE id_estudio=?',[$estudio])->fetchColumn();
            if ($real !== $consulta) throw new \InvalidArgumentException('El estudio no corresponde a la consulta.');
        }
        $this->bloquearStock($insumo, max(0,-$firmada));
        $this->consulta('INSERT INTO movimientos_insumo (id_insumo,id_consulta,id_estudio,fecha_movimiento,tipo,cantidad_firmada,motivo) VALUES (?,?,?,?,?,?,?)',[$insumo,$consulta,$estudio,self::fecha($entrada,'fecha_movimiento'),$tipo,$firmada,$motivo]);
        return (int) $this->db()->lastInsertId();
    }

    private function detallesCompra(array $entrada): array
    {
        $ids = $entrada['detalle_insumo'] ?? [];
        $cantidades = $entrada['detalle_cantidad'] ?? [];
        $costos = $entrada['detalle_costo'] ?? [];
        if (!is_array($ids) || !is_array($cantidades) || !is_array($costos) || count($ids) !== count($cantidades) || count($ids) !== count($costos) || count($ids) < 1 || count($ids) > 50) throw new \InvalidArgumentException('Agrega entre 1 y 50 renglones de insumos.');
        $filas = [];
        foreach ($ids as $i => $valor) {
            $insumo = self::id(['insumo'=>$valor],'insumo',true);
            if (!$this->consulta('SELECT 1 FROM insumos_clinica WHERE id_insumo=? AND activo=1',[$insumo])->fetchColumn()) throw new \InvalidArgumentException('Insumo no disponible.');
            $filas[] = [$insumo,self::numero(['cantidad'=>$cantidades[$i]],'cantidad',3),self::numero(['costo'=>$costos[$i]],'costo')];
        }
        return $filas;
    }

    private function guardarCompra(array $entrada, int $id): int
    {
        $proveedor = self::id($entrada,'id_proveedor',true);
        if (!$this->consulta('SELECT 1 FROM proveedores_clinica WHERE id_proveedor=? AND activo=1',[$proveedor])->fetchColumn()) throw new \InvalidArgumentException('Proveedor no disponible.');
        $fecha = self::fecha($entrada,'fecha_compra');
        $factura = self::texto($entrada,'numero_factura',100);
        $observaciones = self::texto($entrada,'observaciones',500);
        $detalles = $this->detallesCompra($entrada);
        if ($id > 0) {
            $estado = $this->consulta('SELECT estado FROM compras_insumos WHERE id_compra=? FOR UPDATE',[$id])->fetchColumn();
            if ($estado !== 'borrador') throw new \InvalidArgumentException('Solo se modifica una compra en borrador.');
            $this->consulta('UPDATE compras_insumos SET id_proveedor=?,fecha_compra=?,numero_factura=?,observaciones=? WHERE id_compra=?',[$proveedor,$fecha,$factura,$observaciones,$id]);
            $this->consulta('DELETE FROM detalle_compra_insumos WHERE id_compra=?',[$id]);
        } else {
            $this->consulta("INSERT INTO compras_insumos (id_proveedor,fecha_compra,numero_factura,moneda,estado,observaciones) VALUES (?,?,?,'USD','borrador',?)",[$proveedor,$fecha,$factura,$observaciones]);
            $id = (int) $this->db()->lastInsertId();
        }
        $columna = $this->columna('detalle_compra_insumos','costo_unitario_usd','costo_unitario');
        foreach ($detalles as [$insumo,$cantidad,$costo]) $this->consulta("INSERT INTO detalle_compra_insumos (id_compra,id_insumo,cantidad,$columna) VALUES (?,?,?,?)",[$id,$insumo,$cantidad,$costo]);
        return $id;
    }

    private function recibirCompra(int $id): void
    {
        $estado = $this->consulta('SELECT estado FROM compras_insumos WHERE id_compra=? FOR UPDATE',[$id])->fetchColumn();
        if (!in_array($estado,['borrador','confirmada'],true)) throw new \InvalidArgumentException('La compra ya fue recibida o anulada.');
        $detalles = $this->consulta('SELECT id_detalle,id_insumo,cantidad FROM detalle_compra_insumos WHERE id_compra=? ORDER BY id_insumo,id_detalle',[$id])->fetchAll(PDO::FETCH_ASSOC);
        if (!$detalles) throw new \InvalidArgumentException('La compra no tiene insumos.');
        foreach ($detalles as $detalle) {
            $this->bloquearStock((int) $detalle['id_insumo']);
            $this->consulta("INSERT INTO movimientos_insumo (id_insumo,id_detalle_compra,tipo,cantidad_firmada,motivo) VALUES (?,?,'compra',?,'Entrada por compra')",[$detalle['id_insumo'],$detalle['id_detalle'],$detalle['cantidad']]);
        }
        $this->consulta("UPDATE compras_insumos SET estado='recibida' WHERE id_compra=?",[$id]);
    }

    private function revertirMovimiento(int $id, string $motivo): void
    {
        $origen = $this->consulta('SELECT * FROM movimientos_insumo WHERE id_movimiento=? FOR UPDATE',[$id])->fetch(PDO::FETCH_ASSOC);
        if (!$origen) throw new \InvalidArgumentException('Movimiento no encontrado.');
        if ($origen['id_detalle_compra'] !== null) throw new \InvalidArgumentException('Una entrada de compra se revierte anulando la compra.');
        if ($origen['id_movimiento_origen'] !== null || $this->consulta('SELECT 1 FROM movimientos_insumo WHERE id_movimiento_origen=?',[$id])->fetchColumn()) throw new \InvalidArgumentException('El movimiento ya fue revertido.');
        $reversa = -(float) $origen['cantidad_firmada'];
        $this->bloquearStock((int) $origen['id_insumo'], max(0,-$reversa));
        $tipo = $reversa > 0 ? 'devolucion' : 'ajuste';
        $this->consulta('INSERT INTO movimientos_insumo (id_insumo,id_consulta,id_estudio,tipo,cantidad_firmada,motivo,id_movimiento_origen) VALUES (?,?,?,?,?,?,?)',[$origen['id_insumo'],$origen['id_consulta'],$origen['id_estudio'],$tipo,$reversa,$motivo,$id]);
    }

    private function anular(string $modulo, int $id, string $motivo): void
    {
        if ($id < 1) throw new \InvalidArgumentException('Registro inválido.');
        if ($modulo === 'cargos_clinica') {
            $estado = $this->consulta('SELECT estado FROM cargos_paciente WHERE id_cargo=? FOR UPDATE',[$id])->fetchColumn();
            if ($estado !== 'vigente') throw new \InvalidArgumentException('Cargo no vigente.');
            if ($this->consulta("SELECT 1 FROM aplicaciones_pago a JOIN pagos_paciente p ON p.id_pago=a.id_pago WHERE a.id_cargo=? AND p.estado='confirmado' LIMIT 1",[$id])->fetchColumn()) throw new \InvalidArgumentException('El cargo tiene pagos aplicados. Anula esos pagos antes de anular el cargo.');
            $this->consulta("UPDATE cargos_paciente SET estado='anulado',motivo_anulacion=?,fecha_anulacion=NOW() WHERE id_cargo=?",[$motivo,$id]);
        } elseif ($modulo === 'pagos_clinica') {
            $estado = $this->consulta('SELECT estado FROM pagos_paciente WHERE id_pago=? FOR UPDATE',[$id])->fetchColumn();
            if ($estado !== 'confirmado') throw new \InvalidArgumentException('Pago no confirmado.');
            $this->consulta("UPDATE pagos_paciente SET estado='anulado',motivo_anulacion=?,fecha_anulacion=NOW() WHERE id_pago=?",[$motivo,$id]);
        } elseif ($modulo === 'compras_insumos_clinica') {
            $estado = $this->consulta('SELECT estado FROM compras_insumos WHERE id_compra=? FOR UPDATE',[$id])->fetchColumn();
            if (!$estado || $estado === 'anulada') throw new \InvalidArgumentException('Compra ya anulada o inexistente.');
            if ($estado === 'recibida') {
                $movimientos = $this->consulta('SELECT m.id_movimiento,m.id_insumo,m.cantidad_firmada FROM movimientos_insumo m JOIN detalle_compra_insumos d ON d.id_detalle=m.id_detalle_compra WHERE d.id_compra=? ORDER BY m.id_insumo,m.id_movimiento',[$id])->fetchAll(PDO::FETCH_ASSOC);
                foreach ($movimientos as $movimiento) {
                    $this->bloquearStock((int) $movimiento['id_insumo'], (float) $movimiento['cantidad_firmada']);
                    $this->consulta("INSERT INTO movimientos_insumo (id_insumo,tipo,cantidad_firmada,motivo,id_movimiento_origen) VALUES (?,'ajuste',?,?,?)",[$movimiento['id_insumo'],-(float) $movimiento['cantidad_firmada'],$motivo,$movimiento['id_movimiento']]);
                }
            }
            $this->consulta("UPDATE compras_insumos SET estado='anulada',motivo_anulacion=?,fecha_anulacion=NOW() WHERE id_compra=?",[$motivo,$id]);
        }
    }
}
