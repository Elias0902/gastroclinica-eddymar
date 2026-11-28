<?php
/**
 * Natys Insights Engine — Genera sugerencias proactivas en tiempo real
 * Analiza patrones de compra, stock, ventas y predice oportunidades
 */

header('Content-Type: application/json');
if (session_status() === PHP_SESSION_NONE) session_start();

// Solo para admins
$rol = strtolower($_SESSION['s_usuario']['rol_usuario'] ?? '');
$esAdmin = !in_array($rol, ['usuario', 'cliente', 'repartidor']);
if (!$esAdmin) { echo json_encode(['insights' => []]); exit; }

require_once __DIR__ . '/../config/config.php';

function db() {
    static $c;
    if (!$c) $c = new PDO(
        natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO),
        DB_USER_NEGOCIO, DB_PASS_NEGOCIO,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT]
    );
    return $c;
}

function q($sql, $p = []) {
    try {
        $s = db()->prepare($sql); $s->execute($p);
        return $s->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) { return []; }
}
function q1($sql, $p = []) { $r = q($sql, $p); return $r[0] ?? null; }

$insights = [];

// ══════════════════════════════════════════════════════════════════════
// 1. PREDICCIÓN DE RECOMPRA — cliente que compra cada N días
// ══════════════════════════════════════════════════════════════════════
$patrones = q("
    SELECT
        c.nombre_cliente,
        p.nombre_producto,
        COUNT(ped.id_pedido)                               AS total_pedidos,
        AVG(DATEDIFF(ped.fecha_pedido, prev.fecha_prev))   AS intervalo_dias,
        MAX(ped.fecha_pedido)                              AS ultima_compra,
        DATEDIFF(NOW(), MAX(ped.fecha_pedido))             AS dias_desde_ultima
    FROM pedidos ped
    INNER JOIN clientes c       ON ped.id_cliente       = c.id_cliente
    INNER JOIN detalle_pedidos dp ON ped.id_pedido      = dp.id_pedido
    INNER JOIN productos p      ON dp.id_producto       = p.id_producto
    LEFT JOIN (
        SELECT id_cliente, fecha_pedido AS fecha_prev,
               LEAD(fecha_pedido) OVER (PARTITION BY id_cliente ORDER BY fecha_pedido) AS next_fecha
        FROM pedidos WHERE status = 1
    ) prev ON prev.id_cliente = ped.id_cliente AND prev.next_fecha = ped.fecha_pedido
    WHERE ped.status = 1 AND c.status = 1
    GROUP BY c.id_cliente, p.id_producto
    HAVING total_pedidos >= 2 AND intervalo_dias IS NOT NULL AND intervalo_dias > 0
    ORDER BY ABS(dias_desde_ultima - intervalo_dias) ASC
    LIMIT 3
");

foreach ($patrones as $p) {
    $intervalo  = round($p['intervalo_dias']);
    $diasDesde  = (int)$p['dias_desde_ultima'];
    $diasFaltan = $intervalo - $diasDesde;
    $nombre     = $p['nombre_cliente'];
    $producto   = $p['nombre_producto'];

    if ($diasFaltan >= -2 && $diasFaltan <= 5) {
        // Muy cerca o ya es momento
        $cuando = $diasFaltan <= 0 ? 'hoy o muy pronto' : "en $diasFaltan día" . ($diasFaltan > 1 ? 's' : '');
        $insights[] = [
            'tipo'     => 'prediccion',
            'icono'    => '🔮',
            'titulo'   => 'Predicción de recompra',
            'mensaje'  => "<b>$nombre</b> suele pedir <b>$producto</b> cada $intervalo días. Podría pedir $cuando.",
            'accion'   => "¿Cuándo es la próxima compra probable de $nombre?",
            'color'    => '#7c3aed',
            'prioridad'=> 10,
        ];
    }
}

// ══════════════════════════════════════════════════════════════════════
// 2. SUGERENCIA DE PROMOCIÓN — producto muy vendido sin promo activa
// ══════════════════════════════════════════════════════════════════════
$sinPromo = q("
    SELECT p.id_producto, p.nombre_producto, p.precio_venta,
           SUM(dp.cantidad) AS total_vendido
    FROM detalle_pedidos dp
    INNER JOIN productos p ON dp.id_producto = p.id_producto
    WHERE p.status = 1
      AND p.id_producto NOT IN (
          SELECT DISTINCT dp2.id_producto
          FROM detalle_promocion dp2
          INNER JOIN promociones pr ON dp2.id_promocion = pr.id_promocion
          WHERE pr.status = 1
            AND (pr.fecha_fin IS NULL OR pr.fecha_fin >= CURDATE())
      )
    GROUP BY p.id_producto
    ORDER BY total_vendido DESC
    LIMIT 2
");

foreach ($sinPromo as $prod) {
    $nombre   = $prod['nombre_producto'];
    $vendidos = $prod['total_vendido'];
    $precio   = number_format($prod['precio_venta'], 2);
    // Generar código de promoción sugerido
    $codigo   = strtoupper(preg_replace('/[^A-Z0-9]/', '', $nombre)) . date('m') . rand(1,9);
    $insights[] = [
        'tipo'     => 'promocion',
        'icono'    => '🎁',
        'titulo'   => 'Oportunidad de promoción',
        'mensaje'  => "<b>$nombre</b> tiene $vendidos ventas y no tiene promoción activa. Podrías crear <b>\"$codigo\"</b> con descuento del 10%.",
        'accion'   => "¿Cómo puedo crear una promoción para $nombre?",
        'color'    => '#dc2626',
        'prioridad'=> 8,
    ];
}

// ══════════════════════════════════════════════════════════════════════
// 3. ALERTA DE STOCK BAJO + SUGERENCIA DE PRODUCCIÓN
// ══════════════════════════════════════════════════════════════════════
$stockBajo = q("
    SELECT p.nombre_producto, p.stock,
           COALESCE(SUM(dp.cantidad), 0) AS vendidos_semana
    FROM productos p
    LEFT JOIN detalle_pedidos dp ON p.id_producto = dp.id_producto
    LEFT JOIN pedidos ped ON dp.id_pedido = ped.id_pedido
        AND ped.fecha_pedido >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    WHERE p.status = 1 AND p.stock > 0 AND p.stock <= 8
    GROUP BY p.id_producto
    ORDER BY p.stock ASC
    LIMIT 2
");

foreach ($stockBajo as $s) {
    $nombre  = $s['nombre_producto'];
    $stock   = $s['stock'];
    $semana  = $s['vendidos_semana'];
    $dias    = $semana > 0 ? round($stock / ($semana / 7)) : '?';
    $insights[] = [
        'tipo'     => 'stock',
        'icono'    => '⚠️',
        'titulo'   => 'Stock crítico',
        'mensaje'  => "<b>$nombre</b> tiene solo <b>$stock cajas</b>. A este ritmo dura ~$dias días. ¿Programamos producción?",
        'accion'   => "¿Cuánto stock hay de $nombre y cuándo debería producirse más?",
        'color'    => '#d97706',
        'prioridad'=> 9,
    ];
}

// ══════════════════════════════════════════════════════════════════════
// 4. CLIENTES INACTIVOS — no han pedido en X días
// ══════════════════════════════════════════════════════════════════════
$inactivos = q1("
    SELECT COUNT(*) AS total,
           GROUP_CONCAT(c.nombre_cliente ORDER BY ult_pedido ASC SEPARATOR ', ') AS nombres
    FROM (
        SELECT c.id_cliente, c.nombre_cliente,
               MAX(ped.fecha_pedido) AS ult_pedido,
               DATEDIFF(NOW(), MAX(ped.fecha_pedido)) AS dias_sin_pedir
        FROM clientes c
        INNER JOIN pedidos ped ON c.id_cliente = ped.id_cliente
        WHERE c.status = 1 AND ped.status = 1
        GROUP BY c.id_cliente
        HAVING dias_sin_pedir >= 30
        LIMIT 5
    ) sub
");

if ($inactivos && $inactivos['total'] > 0) {
    $total   = $inactivos['total'];
    $primero = explode(', ', $inactivos['nombres'] ?? '')[0] ?? 'varios clientes';
    $insights[] = [
        'tipo'     => 'retencion',
        'icono'    => '😴',
        'titulo'   => 'Clientes sin actividad',
        'mensaje'  => "<b>$total cliente" . ($total > 1 ? 's' : '') . "</b> lleva" . ($total > 1 ? 'n' : '') . " más de 30 días sin pedir. <b>$primero</b> es uno de ellos. ¿Los contactamos?",
        'accion'   => '¿Cuáles clientes no han pedido en los últimos 30 días?',
        'color'    => '#0891b2',
        'prioridad'=> 7,
    ];
}

// ══════════════════════════════════════════════════════════════════════
// 5. OPTIMIZACIÓN DE PRECIO — producto con alto volumen y precio bajo
// ══════════════════════════════════════════════════════════════════════
$precio = q1("
    SELECT p.nombre_producto, p.precio_venta,
           SUM(dp.cantidad) AS total_vendido,
           SUM(dp.cantidad * dp.precio_unitario) AS ingreso_total,
           AVG(dp.precio_unitario) AS precio_promedio
    FROM detalle_pedidos dp
    INNER JOIN productos p ON dp.id_producto = p.id_producto
    INNER JOIN pedidos ped ON dp.id_pedido = ped.id_pedido
    WHERE ped.fecha_pedido >= DATE_SUB(NOW(), INTERVAL 30 DAY)
      AND p.status = 1
    GROUP BY p.id_producto
    HAVING total_vendido >= 10
    ORDER BY total_vendido DESC
    LIMIT 1
");

if ($precio) {
    $nombre      = $precio['nombre_producto'];
    $precioAct   = number_format($precio['precio_venta'], 2);
    $subirA      = number_format($precio['precio_venta'] * 1.10, 2);
    $gananciaExtra = number_format(($precio['precio_venta'] * 0.10) * ($precio['total_vendido'] / 30) * 30, 2);
    $insights[] = [
        'tipo'     => 'precio',
        'icono'    => '💡',
        'titulo'   => 'Optimización de precio',
        'mensaje'  => "<b>$nombre</b> es muy popular ($precio[total_vendido] uds/mes a \$$precioAct). Subir 10% a \$$subirA podría generar ~<b>\$$gananciaExtra extra</b> al mes.",
        'accion'   => "Analiza el precio óptimo de $nombre",
        'color'    => '#059669',
        'prioridad'=> 6,
    ];
}

// ══════════════════════════════════════════════════════════════════════
// 6. VENTAS DEL DÍA vs promedio
// ══════════════════════════════════════════════════════════════════════
$ventasHoy     = q1("SELECT COALESCE(SUM(monto_total_pedido),0) AS m FROM pedidos WHERE DATE(fecha_pedido) = CURDATE()");
$ventasPromedio= q1("SELECT COALESCE(AVG(total_dia),0) AS m FROM (SELECT DATE(fecha_pedido) AS dia, SUM(monto_total_pedido) AS total_dia FROM pedidos WHERE fecha_pedido >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY dia) t");

$vHoy  = floatval($ventasHoy['m'] ?? 0);
$vProm = floatval($ventasPromedio['m'] ?? 0);

if ($vProm > 0 && $vHoy < $vProm * 0.6) {
    $pct = round((1 - $vHoy / $vProm) * 100);
    $insights[] = [
        'tipo'     => 'ventas',
        'icono'    => '📉',
        'titulo'   => 'Día lento',
        'mensaje'  => "Las ventas de hoy (\$" . number_format($vHoy, 2) . ") están <b>$pct% por debajo</b> del promedio diario. ¿Activamos una promo de última hora?",
        'accion'   => '¿Cómo están las ventas de hoy comparadas con el promedio?',
        'color'    => '#dc2626',
        'prioridad'=> 9,
    ];
} elseif ($vProm > 0 && $vHoy > $vProm * 1.3) {
    $pct = round(($vHoy / $vProm - 1) * 100);
    $insights[] = [
        'tipo'     => 'ventas',
        'icono'    => '🚀',
        'titulo'   => '¡Día excepcional!',
        'mensaje'  => "¡Las ventas de hoy (\$" . number_format($vHoy, 2) . ") superan el promedio en <b>$pct%</b>! 🎉 Gran momento para reforzar el stock.",
        'accion'   => '¿Cómo están las ventas de hoy?',
        'color'    => '#059669',
        'prioridad'=> 5,
    ];
}

// ══════════════════════════════════════════════════════════════════════
// Ordenar por prioridad y limitar a 5
// ══════════════════════════════════════════════════════════════════════
usort($insights, fn($a, $b) => $b['prioridad'] <=> $a['prioridad']);
$insights = array_slice($insights, 0, 5);

echo json_encode([
    'insights'  => $insights,
    'timestamp' => date('Y-m-d H:i:s'),
    'total'     => count($insights),
]);
