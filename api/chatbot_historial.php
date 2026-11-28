<?php
// Historial del asistente IA: convierte las filas de mensajes_ia
// (usuario o legado PHP) en una secuencia uniforme para el widget.
if (session_status() === PHP_SESSION_NONE) session_start();
chdir(dirname(__DIR__));

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    http_response_code(200);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Content-Type: application/json');
    echo json_encode(['status' => false, 'data' => []]);
    exit;
}

$uid = (int)($_SESSION['s_usuario']['id_usuario'] ?? 0);
header('Content-Type: application/json; charset=utf-8');

$out = ['status' => false, 'data' => ['conversaciones' => [], 'activa' => null, 'mensajes' => []]];
if ($uid <= 0) {
    echo json_encode($out);
    exit;
}

require_once __DIR__ . '/../config/config.php';

try {
    $pdo = new PDO(
        natysMariaDbDsn(DB_HOST_SECURITY, DB_PORT_SECURITY, DB_NAME_SECURITY),
        DB_USER_SECURITY, DB_PASS_SECURITY,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $conv = [];
    $stmt = $pdo->prepare(
        'SELECT id_conversacion, fecha_inicio FROM conversaciones_ia
          WHERE id_usuario = ? ORDER BY id_conversacion DESC LIMIT 20'
    );
    $stmt->execute([$uid]);
    $conv = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $activa   = $conv[0]['id_conversacion'] ?? null;
    $mensajes = [];
    if ($activa) {
        $stmt = $pdo->prepare(
            'SELECT id_mensaje, solicitud, respuesta, fecha_envio
               FROM mensajes_ia WHERE id_conversacion = ? ORDER BY id_mensaje ASC'
        );
        $stmt->execute([$activa]);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $sol = trim((string)($fila['solicitud'] ?? ''));
            $res = trim((string)($fila['respuesta'] ?? ''));
            if ($sol !== '') {
                $mensajes[] = ['remitente' => 'usuario', 'texto' => $sol, 'fecha' => $fila['fecha_envio']];
            }
            if ($res !== '') {
                $mensajes[] = ['remitente' => 'ia', 'texto' => $res, 'fecha' => $fila['fecha_envio']];
            }
        }
    }

    echo json_encode([
        'status' => true,
        'data'   => ['conversaciones' => $conv, 'activa' => $activa, 'mensajes' => $mensajes],
    ], JSON_UNESCAPED_UNICODE);
} catch (\Throwable $e) {
    error_log('chatbot_historial: ' . $e->getMessage());
    echo json_encode($out);
}
