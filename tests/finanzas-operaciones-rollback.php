<?php
require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/config/config.php';

use App\Natys\Models\OperacionesFinanzasClinica;

$db = new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO), DB_USER_NEGOCIO, DB_PASS_NEGOCIO, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
$operaciones = new OperacionesFinanzasClinica($db);
$opciones = $operaciones->manejarAccion('opciones', ['modulo'=>'cargos_clinica'])['data'];
$paciente = (int) array_key_first($opciones['pacientes']);
$metodo = (int) array_key_first($opciones['metodos_pago']);
$proveedor = (int) array_key_first($opciones['proveedores']);
$insumo = (int) array_key_first($opciones['insumos']);
if (!$paciente || !$metodo || !$proveedor || !$insumo) throw new RuntimeException('Faltan datos base para la prueba.');
$fecha = (new DateTimeImmutable('now', new DateTimeZone('America/Caracas')))->format('Y-m-d\TH:i');
$usar = static function (string $accion, string $modulo, array $campos = [], int $id = 0) use ($operaciones): array {
    $respuesta = $operaciones->manejarAccion($accion, ['modulo'=>$modulo,'id'=>$id,'campos'=>$campos,'usuario_actual'=>1]);
    if (empty($respuesta['status'])) throw new RuntimeException($modulo . '/' . $accion . ': ' . ($respuesta['msj'] ?? 'error'));
    return $respuesta;
};
$antes = [];
foreach (['cargos_paciente','pagos_paciente','aplicaciones_pago','compras_insumos','detalle_compra_insumos','movimientos_insumo','bitacora_finanzas'] as $tabla) {
    $antes[$tabla] = (int) $db->query("SELECT COUNT(*) FROM $tabla")->fetchColumn();
}
$db->beginTransaction();
try {
    $cargo = (int) $usar('registrar','cargos_clinica',[
        'id_paciente'=>$paciente,'concepto'=>'Prueba transaccional','cantidad'=>'1','precio_unitario_usd'=>'10.00','fecha_cargo'=>$fecha,
    ])['id'];
    $usar('modificar','cargos_clinica',[
        'id_paciente'=>$paciente,'concepto'=>'Prueba corregida','cantidad'=>'1','precio_unitario_usd'=>'10.00','fecha_cargo'=>$fecha,
    ],$cargo);
    $pago = (int) $usar('registrar','pagos_clinica',[
        'id_paciente'=>$paciente,'id_metodo'=>$metodo,'monto_usd'=>'10.00','fecha_pago'=>$fecha,
        'cargo_id'=>[$cargo],'monto_aplicado'=>['10.00'],'referencia'=>'PRUEBA',
    ])['id'];
    $saldo = (float) $db->query('SELECT pendiente FROM vista_estado_cobro WHERE id_cargo=' . $cargo)->fetchColumn();
    if (abs($saldo) > 0.001) throw new RuntimeException('El pago no actualizó el saldo.');
    $usar('modificar','pagos_clinica',['referencia'=>'PRUEBA-CORREGIDA','observaciones'=>'Solo metadatos'],$pago);
    $usar('estado','pagos_clinica',['motivo_anulacion'=>'Reversión de prueba'],$pago);
    $saldo = (float) $db->query('SELECT pendiente FROM vista_estado_cobro WHERE id_cargo=' . $cargo)->fetchColumn();
    if (abs($saldo - 10) > 0.001) throw new RuntimeException('La anulación del pago no restauró el saldo.');
    $usar('estado','cargos_clinica',['motivo_anulacion'=>'Reversión de prueba'],$cargo);
    echo 'Cargo, pago, aplicación y anulación OK', PHP_EOL;

    $stockAntes = (float) $db->query('SELECT stock_actual FROM vista_stock_insumos WHERE id_insumo=' . $insumo)->fetchColumn();
    $compra = (int) $usar('registrar','compras_insumos_clinica',[
        'id_proveedor'=>$proveedor,'fecha_compra'=>$fecha,'numero_factura'=>'PRUEBA',
        'detalle_insumo'=>[$insumo],'detalle_cantidad'=>['2.000'],'detalle_costo'=>['3.00'],
    ])['id'];
    $usar('modificar','compras_insumos_clinica',[
        'id_proveedor'=>$proveedor,'fecha_compra'=>$fecha,'numero_factura'=>'PRUEBA-CORREGIDA',
        'detalle_insumo'=>[$insumo],'detalle_cantidad'=>['2.000'],'detalle_costo'=>['3.00'],
    ],$compra);
    $usar('recibir','compras_insumos_clinica',[],$compra);
    $stockRecibido = (float) $db->query('SELECT stock_actual FROM vista_stock_insumos WHERE id_insumo=' . $insumo)->fetchColumn();
    if (abs($stockRecibido - $stockAntes - 2) > 0.001) throw new RuntimeException('Recibir compra no aumentó el stock.');
    $usar('estado','compras_insumos_clinica',['motivo_anulacion'=>'Reversión de prueba'],$compra);
    $stockAnulado = (float) $db->query('SELECT stock_actual FROM vista_stock_insumos WHERE id_insumo=' . $insumo)->fetchColumn();
    if (abs($stockAnulado - $stockAntes) > 0.001) throw new RuntimeException('Anular compra no revirtió el stock.');
    echo 'Compra, recepción y reversión de stock OK', PHP_EOL;

    $movimiento = (int) $usar('registrar','movimientos_insumo_clinica',[
        'id_insumo'=>$insumo,'tipo'=>'ajuste','direccion'=>'entrada','cantidad'=>'1.000',
        'fecha_movimiento'=>$fecha,'motivo'=>'Prueba de ajuste',
    ])['id'];
    $usar('modificar','movimientos_insumo_clinica',['motivo'=>'Motivo corregido'],$movimiento);
    $usar('revertir','movimientos_insumo_clinica',['motivo_reversion'=>'Reversión de prueba'],$movimiento);
    $stockFinal = (float) $db->query('SELECT stock_actual FROM vista_stock_insumos WHERE id_insumo=' . $insumo)->fetchColumn();
    if (abs($stockFinal - $stockAntes) > 0.001) throw new RuntimeException('Revertir movimiento no restauró el stock.');
    echo 'Movimiento, corrección y reversión OK', PHP_EOL;
} finally {
    if ($db->inTransaction()) $db->rollBack();
}
foreach ($antes as $tabla => $total) {
    if ((int) $db->query("SELECT COUNT(*) FROM $tabla")->fetchColumn() !== $total) throw new RuntimeException('Quedaron datos de prueba en ' . $tabla);
}
echo 'Transacción de prueba deshecha: base sin cambios', PHP_EOL;
