<?php
// Sirve los PDF generados por el asistente IA (storage/reportes).
if (session_status() === PHP_SESSION_NONE) session_start();

$uid = (int)($_SESSION['s_usuario']['id_usuario'] ?? 0);
if ($uid <= 0) {
    http_response_code(403);
    exit('Acceso no autorizado');
}

$file = $_GET['file'] ?? '';
if (!preg_match('/^reporte_ia_[A-Za-z0-9_\-]+\.pdf$/', $file)) {
    http_response_code(400);
    exit('Archivo no válido');
}

$ruta = __DIR__ . '/../storage/reportes/' . basename($file);
if (!is_file($ruta)) {
    http_response_code(404);
    exit('El reporte no existe');
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $file . '"');
header('Content-Length: ' . filesize($ruta));
header('Cache-Control: private, max-age=300');
readfile($ruta);
exit;