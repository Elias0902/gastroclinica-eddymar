<?php
// Suprimir warnings para que no corrompan el JSON
error_reporting(0);
ob_start();

// ── Headers ───────────────────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) session_start();

// Fija el directorio raíz del proyecto (api/ -> ..) para que las rutas
// relativas del modelo (config/config.php) resuelvan correctamente.
chdir(dirname(__DIR__));

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    http_response_code(200); exit;
}

ob_end_clean(); // limpiar cualquier output previo (warnings, BOM, etc.)
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'error'=>'Método no permitido']); exit;
}

$raw   = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!$input || !isset($input['message'])) {
    echo json_encode(['success'=>false,'error'=>'Mensaje requerido']); exit;
}

/**
 * Separa el bloque final "<<<REPORTE>>>{json en una linea}" de la respuesta
 * de la IA. Devuelve [textoVisible, arrayBloopReporte|null].
 */
function extraerBloqueReporte($respuesta) {
    $marcador = '<<<REPORTE>>>';
    $pos = strpos((string)$respuesta, $marcador);
    if ($pos === false) return [$respuesta, null];
    $visible = trim(substr($respuesta, 0, $pos));
    $resto   = substr($respuesta, $pos + strlen($marcador));
    $linea = '';
    foreach (preg_split('/\r?\n/', $resto) as $line) {
        $line = trim($line);
        if ($line !== '') { $linea = $line; break; }
    }
    $json = json_decode($linea, true);
    if (!is_array($json)) return [$respuesta, null];
    return [$visible, $json];
}

// ── Intentar microservicio Python (si está corriendo) ─────────────────────
$pyOk = false;
if (function_exists('curl_init')) {
    $python_url = 'http://localhost:5000/api/v1/chat';
    $ch = curl_init($python_url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode([
            'message'    => $input['message'],
            'session_id' => $input['session_id'] ?? 'php_' . session_id(),
            'user_id'    => (int)($_SESSION['s_usuario']['id_usuario'] ?? 0),
            'rol'        => (string)($_SESSION['s_usuario']['rol_usuario'] ?? ''),
            'id_cliente' => (int)($_SESSION['s_usuario']['id_cliente'] ?? 0),
        ]),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'X-API-Key: NatysIA'],
        CURLOPT_TIMEOUT        => 120,
        CURLOPT_CONNECTTIMEOUT => 3,
    ]);
    $pyResp = curl_exec($ch);
    $pyCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $pyErr  = curl_error($ch);
    curl_close($ch);

    if (!$pyErr && $pyCode === 200) {
        $pyData = json_decode($pyResp, true);
        if (!empty($pyData['response'])) {
            // --- Reporte PDF: separar el bloque <<<REPORTE>>> y generarlo ---
            $respuesta  = $pyData['response'];
            $reporteUrl = null;
            try {
                [$textoVisible, $bloque] = extraerBloqueReporte($respuesta);
                if (is_array($bloque)) {
                    require_once __DIR__ . '/../app/helpers/ReporteIA.php';
                    $nombre = 'reporte_ia_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.pdf';
                    $okPdf  = \ReporteIA::generar($bloque, __DIR__ . '/../storage/reportes/' . $nombre);
                    if ($okPdf) {
                        $reporteUrl = 'api/reporte_ia_descargar.php?file=' . $nombre;
                        $respuesta  = $textoVisible !== '' ? $textoVisible : '📄 He preparado el reporte PDF solicitado.';
                    }
                }
            } catch (\Throwable $e) {
                error_log('chatbot reporte IA: ' . $e->getMessage());
            }

            // Nota: la persistencia de la conversación la hace el propio
            // microservicio Python; aquí NO se duplica (guardarIA solo en fallback).
            echo json_encode([
                'success'    => true,
                'response'   => $respuesta,
                'reporte_url'=> $reporteUrl,
                'contexto'   => contextoDe($input['message'] ?? ''),
                'engine'     => 'python',
                'timestamp'  => date('Y-m-d H:i:s'),
            ]);
            exit;
        }
    }
}

// ── Fallback: motor PHP ───────────────────────────────────────────────────

$message    = trim($input['message']);
$msgLower   = strtolower(normalizar($message));
$userName   = $_SESSION['s_usuario']['nombre_usuario'] ?? 'Admin';
$displayName = str_replace(['@','.'], '', $userName);

if (empty($message)) { echo json_encode(['success'=>false,'error'=>'Mensaje vacío']); exit; }

// ── Filtro de seguridad ───────────────────────────────────────────────────
$bloqueados = ['contraseña','password','clave','secreto','token','hash','sql','injection','hackear','bypass','root password'];
foreach ($bloqueados as $b) {
    if (strpos($msgLower, $b) !== false) {
        responder('🔒 Esa información es confidencial y no puedo compartirla. ¿Hay algo más en lo que pueda ayudarte?');
    }
}

// ── Conexión a BD ─────────────────────────────────────────────────────────
require_once __DIR__ . '/../config/config.php';

function dbNegocio() {
    static $conn;
    if (!$conn) {
        $conn = new PDO(
            natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO),
            DB_USER_NEGOCIO, DB_PASS_NEGOCIO,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
    return $conn;
}

function dbSeguridad() {
    static $conn;
    if (!$conn) {
        $conn = new PDO(
            natysMariaDbDsn(DB_HOST_SECURITY, DB_PORT_SECURITY, DB_NAME_SECURITY),
            DB_USER_SECURITY, DB_PASS_SECURITY,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
    return $conn;
}

function q($conn, $sql, $params = []) {
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) { return []; }
}

function q1($conn, $sql, $params = []) {
    $r = q($conn, $sql, $params);
    return $r[0] ?? null;
}

// ── Normalizar texto (quitar acentos, minúsculas) ─────────────────────────
function normalizar($str) {
    $from = ['á','é','í','ó','ú','ü','ñ','Á','É','Í','Ó','Ú','Ü','Ñ','¿','¡'];
    $to   = ['a','e','i','o','u','u','n','a','e','i','o','u','u','n','',''];
    return str_replace($from, $to, strtolower($str));
}

// ── Responder y salir ─────────────────────────────────────────────────────
/**
 * Persiste el intercambio (pregunta + respuesta) del asistente IA en la
 * BD de seguridad, en TEXTO PLANO (el modelo elimina los emojis).
 * No toca el microservicio Python; solo guarda desde el lado PHP.
 */
/**
 * Devuelve el TEMA (contexto) derivado del mensaje del usuario,
 * usando el mismo detector del modelo ConversacionIA.
 */
function contextoDe($msg) {
    try {
        require_once __DIR__ . '/../vendor/autoload.php';
        $c = \App\Natys\Models\ConversacionIA::detectarContexto((string)$msg);
        return $c !== '' ? $c : 'Asistente';
    } catch (\Throwable $e) {
        return 'Asistente';
    }
}

function guardarIA($solicitud, $respuesta) {
    $log = __DIR__ . '/../storage/ia_debug.log';
    try {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $uid = (int)($_SESSION['s_usuario']['id_usuario'] ?? 0);
        @file_put_contents($log, date('Y-m-d H:i:s')." | intento uid=$uid sol=".substr((string)$solicitud,0,40)."\n", FILE_APPEND);
        if ($uid <= 0 || trim((string)$solicitud) === '') {
            @file_put_contents($log, date('Y-m-d H:i:s')." | OMITIDO (uid<=0 o solicitud vacia)\n", FILE_APPEND);
            return;
        }
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../vendor/autoload.php';
        $res = (new \App\Natys\Models\ConversacionIA())->manejarAccion('registrar', [
            'id_usuario' => $uid,
            'solicitud'  => $solicitud,
            'respuesta'  => $respuesta,
        ]);
        @file_put_contents($log, date('Y-m-d H:i:s')." | RESULTADO ".json_encode($res)."\n", FILE_APPEND);
    } catch (\Throwable $e) {
        @file_put_contents($log, date('Y-m-d H:i:s')." | EXCEPCION ".$e->getMessage()."\n", FILE_APPEND);
        error_log('guardarIA: ' . $e->getMessage());
    }
}

// Convierte el HTML de las respuestas armadas a texto/Markdown limpio,
// que es lo que el frontend (components/chatbot.php) sabe renderizar.
function aTextoLimpio($html) {
    $t = (string)$html;
    // plegar los saltos del codigo fuente (indentacion) a espacios:
    // los cortes reales de linea los define <br>
    $t = preg_replace('/[ \t]*\r?\n[ \t]*/', ' ', $t);
    // saltos de linea
    $t = preg_replace('/<br\s*\/?>/i', "\n", $t);
    // listas: cada item en su linea con vineta "- " (quita vineta previa si trae)
    $t = preg_replace('/<li>\s*[\x{2022}\-\*]?\s*/iu', "\n- ", $t);
    $t = preg_replace('/<\/li>/i', "", $t);
    $t = preg_replace('/<\/?[uo]l>/i', "\n", $t);
    // negritas y cursivas -> Markdown
    $t = preg_replace('/<\/?(b|strong)>/i', "**", $t);
    $t = preg_replace('/<\/?(i|em)>/i', "*", $t);
    // cualquier otra etiqueta (small, span, etc.) se elimina
    $t = preg_replace('/<[^>]+>/', "", $t);
    // entidades HTML -> texto
    $t = html_entity_decode($t, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    // limpieza de espacios y saltos sobrantes
    $t = preg_replace('/[ \t]+\n/', "\n", $t);
    $t = preg_replace('/\n[ \t]+/', "\n", $t);
    $t = preg_replace('/[ \t]{2,}/', ' ', $t);
    $t = preg_replace('/\n{3,}/', "\n\n", $t);
    return trim($t);
}

function responder($html) {
    $msg   = $GLOBALS['input']['message'] ?? '';
    $texto = aTextoLimpio($html);
    guardarIA($msg, $texto);
    echo json_encode(['success'=>true,'response'=>$texto,'contexto'=>contextoDe($msg),'timestamp'=>date('Y-m-d H:i:s')]);
    exit;
}

// ════════════════════════════════════════════════════════════════
// MOTOR DE INTENCIÓN
// ════════════════════════════════════════════════════════════════

$tiene = fn($p) => strpos($msgLower, $p) !== false;

// ── Alcance del asistente según el rol del usuario ────────────────────────
$rolIA       = normalizar($_SESSION['s_usuario']['rol_usuario'] ?? '');
$idClienteIA = (int)($_SESSION['s_usuario']['id_cliente'] ?? 0);

// temas que puede consultar cada rol en este motor de respaldo
$temasPorRol = [
    'superusuario'  => ['clientes','productos','pedidos','compras','pagos','promociones','entregas','usuarios','resumen','top'],
    'administrador' => ['clientes','productos','pedidos','compras','pagos','promociones','entregas','usuarios','resumen','top'],
    'gerente'       => ['clientes','productos','pedidos','compras','pagos','promociones','entregas','usuarios','resumen','top'],
    'finanzas'      => ['pagos','compras','pedidos','resumen','top'],
    'vendedor'      => ['clientes','productos','pedidos','promociones','top'],
    'despachador'   => ['entregas','pedidos','productos'],
    'repartidor'    => ['entregas'],
    'usuario'       => ['productos','promociones'],
    'cliente'       => ['propio'],
];

// por defecto lo más restrictivo (solo asuntos propios)
$temasIA = ['propio'];
foreach ($temasPorRol as $r => $t) {
    if (strpos($rolIA, $r) !== false) { $temasIA = $t; break; }
}
$permitido = function($tema) use ($temasIA) { return in_array($tema, $temasIA, true); };

// ── SALUDOS ───────────────────────────────────────────────────────────────
if (preg_match('/^(hola|buenas|hey|saludos|buen[oa]s? (dias?|tardes?|noches?))/i', $msgLower)) {
    $hora = (int)date('H');
    $saludo = $hora < 12 ? '¡Buenos días' : ($hora < 19 ? '¡Buenas tardes' : '¡Buenas noches');
    responder("$saludo, <b>$displayName</b>! 👋<br>Soy <b>Natys Asistente</b>, tu ayuda inteligente.<br>¿En qué puedo ayudarte hoy?");
}

// ── COMO ESTÁS ────────────────────────────────────────────────────────────
if ($tiene('como estas') || $tiene('como te encuentras') || $tiene('como vas') || $tiene('que tal')) {
    responder("¡Muy bien, gracias por preguntar <b>$displayName</b>! 😊<br>Aquí listo para ayudarte con todo lo que necesites del sistema.<br><br>¿Qué deseas consultar hoy?");
}

// ── RESPUESTA A "bien y tú" ───────────────────────────────────────────────
if ($tiene('bien') && ($tiene('y tu') || $tiene('y usted') || $tiene('gracias'))) {
    responder("¡Me alegra mucho! 😄<br>Cuéntame, ¿qué necesitas hoy? Puedo ayudarte con clientes, productos, pedidos, ventas y más.");
}

// ── DESPEDIDAS ────────────────────────────────────────────────────────────
if (preg_match('/^(adios|hasta luego|chao|bye|nos vemos|hasta pronto)/i', $msgLower)) {
    responder("¡Hasta pronto, <b>$displayName</b>! 👋<br>Fue un placer ayudarte. Que tengas un excelente día. 🍪");
}

// ── GRACIAS ───────────────────────────────────────────────────────────────
if (preg_match('/^(gracias|muchas gracias|perfecto|genial|excelente|muy bien)/i', $msgLower) && !$tiene('como estas')) {
    responder("¡Con gusto, <b>$displayName</b>! 😊 Para eso estoy aquí. ¿Hay algo más en lo que pueda ayudarte?");
}

// ── QUIÉN ERES ────────────────────────────────────────────────────────────
if ($tiene('quien eres') || $tiene('que eres') || $tiene('como te llamas') || $tiene('presentate')) {
    responder("Soy <b>Natys Asistente</b> 🤖, el asistente inteligente de <b>La Larense C.A.</b><br><br>
Puedo consultar en tiempo real:<br>
• 👥 Clientes y tipos de clientes<br>
• 📦 Productos y stock disponible<br>
• 🛒 Pedidos y compras<br>
• 💰 Pagos y finanzas<br>
• 🎁 Promociones activas<br>
• 📊 Estadísticas del negocio<br><br>
¡Pregúntame lo que quieras!");
}

// ════════════════════════════════════════════════════════════════
// MODO CLIENTE: solo sus propios asuntos (pedidos, entregas, saldo)
// ════════════════════════════════════════════════════════════════
if ($permitido('propio')) {

    if ($idClienteIA <= 0) {
        responder("Tu usuario no está vinculado a una ficha de cliente, por lo que no puedo consultar tus datos. 🙏<br>Contacta al administrador para vincular tu cuenta.");
    }

    // ── Mis pedidos ──
    if ($tiene('pedido')) {
        $pedidos = q(dbNegocio(), "SELECT p.id_pedido, p.fecha_pedido, p.monto_total_pedido, ep.nombre_estado
                                     FROM pedidos p
                                     LEFT JOIN estado_pedido ep ON ep.id_estado_pedido = p.id_estado_pedido
                                    WHERE p.id_cliente = ? AND p.status = 1
                                    ORDER BY p.fecha_pedido DESC LIMIT 5", [$idClienteIA]);
        if (empty($pedidos)) {
            responder("🛒 No encontré pedidos registrados a tu nombre.");
        }
        $lista = '';
        foreach ($pedidos as $p) {
            $monto = number_format((float)$p['monto_total_pedido'], 2);
            $lista .= "<li>🧾 Pedido <b>#{$p['id_pedido']}</b> — {$p['fecha_pedido']} — \${$monto} — <b>{$p['nombre_estado']}</b></li>";
        }
        responder("🛒 <b>Tus últimos pedidos</b><br><br><ul>$lista</ul>");
    }

    // ── Mis entregas ──
    if ($tiene('entrega') || $tiene('envio') || $tiene('reparto')) {
        $entregas = q(dbNegocio(), "SELECT e.fecha_entrega_programada, e.fecha_entrega_real, ee.nombre_estado, epd.direccion_entrega
                                      FROM entrega_pedidos epd
                                      INNER JOIN entregas e ON e.id_entregas = epd.id_entrega
                                      LEFT JOIN estado_entrega ee ON ee.id_estado_entrega = e.id_estado_entrega
                                     WHERE epd.id_cliente = ? AND epd.status = 1
                                     ORDER BY e.fecha_entrega_programada DESC LIMIT 5", [$idClienteIA]);
        if (empty($entregas)) {
            responder("🚚 No encontré entregas asociadas a tus pedidos.");
        }
        $lista = '';
        foreach ($entregas as $e) {
            $estado = $e['nombre_estado'] ?? 'Sin estado';
            $lista .= "<li>🚚 Programada: <b>{$e['fecha_entrega_programada']}</b> — Estado: <b>$estado</b><br><small>📍 {$e['direccion_entrega']}</small></li>";
        }
        responder("🚚 <b>Tus entregas</b><br><br><ul>$lista</ul>");
    }

    // ── Mi saldo / cuentas por pagar del cliente ──
    if ($tiene('saldo') || $tiene('deuda') || $tiene('credito') || $tiene('cuenta') || $tiene('pago') || $tiene('debo')) {
        $saldo = q1(dbNegocio(), "SELECT COALESCE(SUM(saldo_pendiente),0) as saldo, COUNT(*) as cuentas
                                    FROM cuenta_x_cobrar
                                   WHERE id_cliente = ? AND status = 1 AND saldo_pendiente > 0", [$idClienteIA]);
        $monto = number_format((float)($saldo['saldo'] ?? 0), 2);
        if (($saldo['cuentas'] ?? 0) == 0) {
            responder("💰 ¡Estás al día! No tienes saldos pendientes. ✅");
        }
        responder("💰 <b>Tu estado de cuenta</b><br><br>Cuentas pendientes: <b>{$saldo['cuentas']}</b><br>Saldo por pagar: <b>\${$monto}</b>");
    }

    // ── Ayuda / por defecto para clientes ──
    responder("Puedo ayudarte con <b>tus propios asuntos</b>: 😊<br><br>
• 🛒 \"¿Cómo van mis pedidos?\"<br>
• 🚚 \"¿Cuándo llega mi entrega?\"<br>
• 💰 \"¿Cuánto debo?\" / \"Mi saldo\"<br><br>
Para otros temas, contacta directamente con La Larense C.A. 🍪");
}

// ════════════════════════════════════════════════════════════════
// CONSULTAS DE NEGOCIO
// ════════════════════════════════════════════════════════════════

// ── CLIENTES ─────────────────────────────────────────────────────────────
if (($tiene('cliente') || $tiene('socio')) && $permitido('clientes')) {
    $total = q1(dbNegocio(), "SELECT COUNT(*) as total FROM clientes WHERE status = 1");
    $activos = q1(dbNegocio(), "SELECT COUNT(*) as total FROM clientes WHERE estado_cliente = 'Activo' AND status = 1");
    $porTipo = q(dbNegocio(), "SELECT tc.nombre_tipo_cliente AS tipo_cliente, COUNT(c.id_cliente) as total FROM clientes c LEFT JOIN tipos_clientes tc ON c.id_tipo_cliente = tc.id_tipo_cliente WHERE c.status = 1 GROUP BY tc.id_tipo_cliente ORDER BY total DESC");

    $tiposHtml = '';
    foreach ($porTipo as $t) {
        $tiposHtml .= "<li>• {$t['tipo_cliente']}: <b>{$t['total']}</b></li>";
    }

    responder("👥 <b>Resumen de Clientes</b><br><br>
📊 Total registrados: <b>{$total['total']}</b><br>
✅ Activos: <b>{$activos['total']}</b><br><br>
<b>Por tipo:</b><ul>$tiposHtml</ul>");
}

// ── PRODUCTOS / STOCK ─────────────────────────────────────────────────────
if (($tiene('producto') || $tiene('galleta') || $tiene('stock') || $tiene('inventario') || $tiene('disponible')) && !$tiene('vendid') && $permitido('productos')) {
    $total       = q1(dbNegocio(), "SELECT COUNT(*) as total FROM productos WHERE status = 1");
    $conStock    = q1(dbNegocio(), "SELECT COUNT(*) as total FROM productos WHERE stock > 0 AND status = 1");
    $sinStock    = q1(dbNegocio(), "SELECT COUNT(*) as total FROM productos WHERE stock = 0 AND status = 1");
    $stockBajo   = q(dbNegocio(),  "SELECT nombre_producto, stock FROM productos WHERE stock > 0 AND stock <= 5 AND status = 1 ORDER BY stock ASC LIMIT 5");
    $masStock    = q1(dbNegocio(), "SELECT nombre_producto, stock FROM productos WHERE status = 1 ORDER BY stock DESC LIMIT 1");

    $alertas = '';
    foreach ($stockBajo as $p) {
        $alertas .= "<li>⚠️ {$p['nombre_producto']}: <b>{$p['stock']}</b> cajas</li>";
    }
    if (!$alertas) $alertas = '<li>✅ Todo el stock está en niveles normales</li>';

    responder("📦 <b>Estado del Inventario</b><br><br>
Total productos: <b>{$total['total']}</b><br>
✅ Con stock: <b>{$conStock['total']}</b><br>
❌ Agotados: <b>{$sinStock['total']}</b><br>
🏆 Mayor stock: <b>{$masStock['nombre_producto']}</b> ({$masStock['stock']} cajas)<br><br>
<b>Stock bajo (≤5 cajas):</b><ul>$alertas</ul>");
}

// ── PEDIDOS ───────────────────────────────────────────────────────────────
if ($tiene('pedido') && !$tiene('realizar') && !$tiene('hacer') && $permitido('pedidos')) {
    $hoy      = q1(dbNegocio(), "SELECT COUNT(*) as total FROM pedidos WHERE DATE(fecha_pedido) = CURDATE()");
    $semana   = q1(dbNegocio(), "SELECT COUNT(*) as total FROM pedidos WHERE fecha_pedido >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $mes      = q1(dbNegocio(), "SELECT COUNT(*) as total FROM pedidos WHERE MONTH(fecha_pedido) = MONTH(NOW()) AND YEAR(fecha_pedido) = YEAR(NOW())");
    $pendientes = q1(dbNegocio(), "SELECT COUNT(*) as total FROM pedidos WHERE id_estado_pedido IN (SELECT id_estado_pedido FROM estado_pedido WHERE nombre_estado IN ('Pendiente','Procesando','Por Enviar','Por Pagar')) AND status = 1");
    $totalMes   = q1(dbNegocio(), "SELECT COALESCE(SUM(monto_total_pedido),0) as monto FROM pedidos WHERE MONTH(fecha_pedido) = MONTH(NOW()) AND YEAR(fecha_pedido) = YEAR(NOW()) AND status = 1");

    responder("🛒 <b>Resumen de Pedidos</b><br><br>
📅 Hoy: <b>{$hoy['total']}</b><br>
📆 Esta semana: <b>{$semana['total']}</b><br>
🗓️ Este mes: <b>{$mes['total']}</b><br>
⏳ Pendientes/En proceso: <b>{$pendientes['total']}</b><br>
💵 Monto total del mes: <b>$" . number_format($totalMes['monto'], 2) . "</b>");
}

// ── COMPRAS ───────────────────────────────────────────────────────────────
if ($tiene('compra') && $permitido('compras')) {
    $total    = q1(dbNegocio(), "SELECT COUNT(*) as total FROM compras");
    $mes      = q1(dbNegocio(), "SELECT COUNT(*) as total, COALESCE(SUM(total_compra),0) as monto FROM compras WHERE MONTH(fecha_compra) = MONTH(NOW()) AND YEAR(fecha_compra) = YEAR(NOW())");
    $semana   = q1(dbNegocio(), "SELECT COUNT(*) as total FROM compras WHERE fecha_compra >= DATE_SUB(NOW(), INTERVAL 7 DAY)");

    responder("🏪 <b>Resumen de Compras</b><br><br>
📦 Total historial: <b>{$total['total']}</b><br>
📆 Este mes: <b>{$mes['total']}</b> compras<br>
💵 Monto del mes: <b>$" . number_format($mes['monto'], 2) . "</b><br>
📅 Esta semana: <b>{$semana['total']}</b> compras");
}

// ── PAGOS ─────────────────────────────────────────────────────────────────
if (($tiene('pago') || $tiene('ingreso') || ($tiene('ventas') && !$tiene('pedido'))) && $permitido('pagos')) {
    $mes     = q1(dbNegocio(), "SELECT COUNT(*) as total, COALESCE(SUM(monto_pago),0) as monto FROM pagos WHERE MONTH(fecha_pago) = MONTH(NOW()) AND YEAR(fecha_pago) = YEAR(NOW())");
    $hoy     = q1(dbNegocio(), "SELECT COUNT(*) as total, COALESCE(SUM(monto_pago),0) as monto FROM pagos WHERE DATE(fecha_pago) = CURDATE()");
    $pendientes = q1(dbNegocio(), "SELECT COUNT(*) as total FROM cuenta_x_cobrar WHERE saldo_pendiente > 0 AND status = 1");

    responder("💰 <b>Resumen de Pagos</b><br><br>
📅 Hoy: <b>{$hoy['total']}</b> pagos — <b>$" . number_format($hoy['monto'], 2) . "</b><br>
🗓️ Este mes: <b>{$mes['total']}</b> pagos — <b>$" . number_format($mes['monto'], 2) . "</b><br>
⏳ Pendientes: <b>{$pendientes['total']}</b>");
}

// ── PROMOCIONES ───────────────────────────────────────────────────────────
if (($tiene('promocion') || $tiene('oferta') || $tiene('descuento')) && $permitido('promociones')) {
    $activas = q(dbNegocio(), "SELECT nombre_promocion, valor_descuento AS descuento, fecha_fin FROM promociones WHERE status = 1 AND (fecha_fin IS NULL OR fecha_fin >= CURDATE()) ORDER BY valor_descuento DESC LIMIT 6");
    $total   = q1(dbNegocio(), "SELECT COUNT(*) as total FROM promociones WHERE status = 1");

    if (empty($activas)) {
        responder("🎁 No hay promociones activas en este momento.<br>Total en sistema: <b>{$total['total']}</b>");
    }

    $lista = '';
    foreach ($activas as $p) {
        $fin = $p['fecha_fin'] ? " (hasta {$p['fecha_fin']})" : ' (sin vencimiento)';
        $lista .= "<li>🎁 <b>{$p['nombre_promocion']}</b> — {$p['descuento']}% descuento$fin</li>";
    }
    responder("🎁 <b>Promociones Activas</b> ({$total['total']} total)<br><br><ul>$lista</ul>");
}

// ── ENTREGAS ─────────────────────────────────────────────────────────────
if (($tiene('entrega') || $tiene('reparto') || $tiene('envio')) && $permitido('entregas')) {
    $pendientes  = q1(dbNegocio(), "SELECT COUNT(*) as total FROM entregas WHERE id_estado_entrega IN (SELECT id_estado_entrega FROM estado_entrega WHERE nombre_estado IN ('En ruta','Pendiente','Por entregar')) AND status = 1");
    $hoy         = q1(dbNegocio(), "SELECT COUNT(*) as total FROM entregas WHERE DATE(fecha_entrega_programada) = CURDATE() AND status = 1");
    $completadas = q1(dbNegocio(), "SELECT COUNT(*) as total FROM entregas WHERE id_estado_entrega IN (SELECT id_estado_entrega FROM estado_entrega WHERE nombre_estado IN ('Entregado')) AND status = 1");

    responder("🚚 <b>Resumen de Entregas</b><br><br>
📅 Programadas hoy: <b>{$hoy['total']}</b><br>
⏳ Pendientes: <b>{$pendientes['total']}</b><br>
✅ Completadas: <b>{$completadas['total']}</b>");
}

// ── USUARIOS DEL SISTEMA ─────────────────────────────────────────────────
if ($tiene('usuario') && !$tiene('cliente') && $permitido('usuarios')) {
    $total   = q1(dbSeguridad(), "SELECT COUNT(*) as total FROM usuarios WHERE status = 1");
    $porRol  = q(dbSeguridad(),  "SELECT r.nombre_rol, COUNT(u.id_usuario) as total FROM usuarios u INNER JOIN roles r ON u.id_rol_usuario = r.id_rol WHERE u.status = 1 GROUP BY r.nombre_rol ORDER BY total DESC");

    $lista = '';
    foreach ($porRol as $r) {
        $lista .= "<li>• {$r['nombre_rol']}: <b>{$r['total']}</b></li>";
    }
    responder("👤 <b>Usuarios del Sistema</b><br><br>Total activos: <b>{$total['total']}</b><br><br><b>Por rol:</b><ul>$lista</ul>");
}

// ── RESUMEN GENERAL / ESTADO DEL SISTEMA ─────────────────────────────────
// -- RECOMENDACIONES (analisis simple sin IA, respaldo del boton) ---------
if (($tiene('recomien') || $tiene('recomend') || $tiene('sugeren') || $tiene('aconseja') || $tiene('mejorar') || $tiene('observa')) && $permitido('resumen')) {
    $agotados = q1(dbNegocio(), "SELECT COUNT(*) as t FROM productos WHERE stock = 0 AND status = 1");
    $bajos    = q(dbNegocio(),  "SELECT nombre_producto, stock FROM productos WHERE stock > 0 AND stock <= 5 AND status = 1 ORDER BY stock ASC LIMIT 3");
    $cxc      = q1(dbNegocio(), "SELECT COUNT(*) as t, COALESCE(SUM(saldo_pendiente),0) as m FROM cuenta_x_cobrar WHERE saldo_pendiente > 0 AND status = 1");
    $pedHoy   = q1(dbNegocio(), "SELECT COUNT(*) as t FROM pedidos WHERE DATE(fecha_pedido) = CURDATE() AND status = 1");
    $promos   = q1(dbNegocio(), "SELECT COUNT(*) as t FROM promociones WHERE status = 1");
    $top      = q1(dbNegocio(), "SELECT p.nombre_producto FROM detalle_pedidos dp INNER JOIN productos p ON dp.id_producto = p.id_producto GROUP BY p.id_producto ORDER BY SUM(dp.cantidad) DESC LIMIT 1");

    $reco = '';
    if (($agotados['t'] ?? 0) > 0) {
        $reco .= "<li>\xF0\x9F\x94\xB4 Tienes <b>{$agotados['t']}</b> producto(s) agotado(s): repon stock para no perder ventas.</li>";
    }
    if (!empty($bajos)) {
        $nombres = [];
        foreach ($bajos as $b) { $nombres[] = "{$b['nombre_producto']} ({$b['stock']})"; }
        $reco .= "<li>\xE2\x9A\xA0\xEF\xB8\x8F Stock bajo en: <b>" . implode(', ', $nombres) . "</b>. Programa reposicion pronto.</li>";
    }
    if (($cxc['t'] ?? 0) > 0) {
        $mcxc = number_format((float)($cxc['m'] ?? 0), 2);
        $reco .= "<li>\xF0\x9F\x92\xB0 Hay <b>{$cxc['t']}</b> cuenta(s) por cobrar por <b>\${$mcxc}</b>: prioriza la gestion de cobranza.</li>";
    }
    if (($pedHoy['t'] ?? 0) == 0) {
        $reco .= "<li>\xF0\x9F\x9B\x92 Aun no hay pedidos hoy: contacta a clientes frecuentes o activa una promocion.</li>";
    }
    if (($promos['t'] ?? 0) == 0) {
        $reco .= "<li>\xF0\x9F\x8E\x81 No hay promociones activas: una oferta puntual puede impulsar las ventas.</li>";
    }
    if (!empty($top['nombre_producto'])) {
        $reco .= "<li>\xF0\x9F\x8F\x86 Tu producto mas vendido es <b>{$top['nombre_producto']}</b>: manten stock y destacalo en tus promociones.</li>";
    }
    if ($reco === '') {
        $reco = "<li>\xE2\x9C\x85 El sistema se ve saludable: sin agotados, sin stock critico y sin cobranzas pendientes.</li>";
    }

    responder("\xF0\x9F\x92\xA1 <b>Recomendaciones para mejorar</b><br><br><ul>$reco</ul>");
}

if (($tiene('resumen') || $tiene('estado') || $tiene('sistema') || $tiene('reporte') || $tiene('dashboard') || $tiene('todo') || $tiene('general')) && $permitido('resumen')) {
    $clientes  = q1(dbNegocio(),   "SELECT COUNT(*) as t FROM clientes WHERE status = 1");
    $productos = q1(dbNegocio(),   "SELECT COUNT(*) as t FROM productos WHERE status = 1");
    $pedidosHoy= q1(dbNegocio(),   "SELECT COUNT(*) as t FROM pedidos WHERE DATE(fecha_pedido) = CURDATE()");
    $pedidosMes= q1(dbNegocio(),   "SELECT COALESCE(SUM(monto_total_pedido),0) as m FROM pedidos WHERE MONTH(fecha_pedido)=MONTH(NOW()) AND YEAR(fecha_pedido)=YEAR(NOW()) AND status = 1");
    $promos    = q1(dbNegocio(),   "SELECT COUNT(*) as t FROM promociones WHERE status = 1");
    $agotados  = q1(dbNegocio(),   "SELECT COUNT(*) as t FROM productos WHERE stock = 0 AND status = 1");
    $usuarios  = q1(dbSeguridad(), "SELECT COUNT(*) as t FROM usuarios WHERE status = 1");

    responder("📊 <b>Estado del Sistema — Larense C.A.</b><br>
<small>" . date('d/m/Y H:i') . "</small><br><br>
👥 Clientes: <b>{$clientes['t']}</b><br>
📦 Productos: <b>{$productos['t']}</b> | ❌ Agotados: <b>{$agotados['t']}</b><br>
🛒 Pedidos hoy: <b>{$pedidosHoy['t']}</b><br>
💵 Ventas del mes: <b>$" . number_format($pedidosMes['m'], 2) . "</b><br>
🎁 Promociones activas: <b>{$promos['t']}</b><br>
👤 Usuarios del sistema: <b>{$usuarios['t']}</b>");
}

// ── MÁS VENDIDO ───────────────────────────────────────────────────────────
if (($tiene('mas vendid') || $tiene('popular') || $tiene('top') || $tiene('mejor') || $tiene('ranking')) && $permitido('top')) {
    $top = q(dbNegocio(), "SELECT p.nombre_producto, SUM(dp.cantidad) as vendidos
                           FROM detalle_pedidos dp
                           INNER JOIN productos p ON dp.id_producto = p.id_producto
                           GROUP BY p.id_producto ORDER BY vendidos DESC LIMIT 5");
    if (empty($top)) {
        responder("🏆 Aún no hay datos de ventas suficientes para mostrar el ranking.");
    }
    $lista = '';
    $medals = ['🥇','🥈','🥉','4️⃣','5️⃣'];
    foreach ($top as $i => $t) {
        $lista .= "<li>{$medals[$i]} <b>{$t['nombre_producto']}</b> — {$t['vendidos']} uds vendidas</li>";
    }
    responder("🏆 <b>Productos Más Vendidos</b><br><br><ul>$lista</ul>");
}

// ── AYUDA ─────────────────────────────────────────────────────────────────
if ($tiene('ayuda') || $tiene('que puedes') || $tiene('que sabes') || $tiene('que haces') || $tiene('comandos')) {
    responder("🤖 <b>¿Qué puedo hacer por ti?</b><br><br>
Puedes preguntarme cosas como:<br><br>
<b>💬 Conversación</b><br>
• \"Hola\", \"¿Cómo estás?\"<br><br>
<b>👥 Clientes</b><br>
• \"¿Cuántos clientes tenemos?\"<br><br>
<b>📦 Productos</b><br>
• \"¿Qué productos están disponibles?\"<br>
• \"¿Hay stock bajo?\"<br><br>
<b>🛒 Pedidos y Ventas</b><br>
• \"¿Cuántos pedidos hay hoy?\"<br>
• \"¿Cuáles son las ventas del mes?\"<br><br>
<b>🎁 Promociones</b><br>
• \"¿Qué promociones hay activas?\"<br><br>
<b>🚚 Entregas</b><br>
• \"¿Cuántas entregas hay pendientes?\"<br><br>
<b>📊 General</b><br>
• \"Dame un resumen del sistema\"<br>
• \"¿Cuál es la galleta más vendida?\"");
}

// ── RESPUESTA POR DEFECTO ─────────────────────────────────────────────────
$sugerencias = [
    '¿Cuántos clientes tenemos?',
    '¿Qué productos están disponibles?',
    '¿Cuántos pedidos hay hoy?',
    '¿Qué promociones hay activas?',
    'Dame un resumen del sistema',
];
$sug = $sugerencias[array_rand($sugerencias)];

responder("Hmm, no entendí bien esa consulta. 🤔<br><br>
Puedo ayudarte con <b>clientes, productos, pedidos, pagos, promociones, entregas</b> y más.<br><br>
¿Quizás quisiste preguntar: <i>\"$sug\"</i>?<br><br>
Escribe <b>\"ayuda\"</b> para ver todo lo que sé hacer. 😊");
