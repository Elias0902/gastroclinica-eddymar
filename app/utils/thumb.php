<?php
/**
 * ============================================================
 * thumb.php — Miniaturas al vuelo con caché en disco
 * ------------------------------------------------------------
 * Uso:  <img src="app/utils/thumb.php?src=assets/img/productos/img4.png&w=160">
 *
 * - Redimensiona la imagen al ancho solicitado (máx 1000px).
 * - Guarda la miniatura en assets/img/.thumbs/ y la sirve desde
 *   ahí en las siguientes peticiones (sin reprocesar).
 * - Cabeceras de caché de 1 año (Lighthouse: image delivery).
 * - Seguridad: solo sirve archivos dentro de assets/img.
 * ============================================================
 */

// Raíz del proyecto (este archivo vive en app/utils/)
$RAIZ = dirname(__DIR__, 2);

$src = $_GET['src'] ?? '';
$w   = (int)($_GET['w'] ?? 160);
$w   = max(16, min(1000, $w));

// ── Validación de ruta (solo assets/img, sin traversal) ──
$base = realpath($RAIZ . '/assets/img');
$ruta = realpath($RAIZ . '/' . str_replace(['..', "\0"], '', $src));

if (!$src || !$ruta || !$base || strpos($ruta, $base) !== 0 || !is_file($ruta)) {
    http_response_code(404);
    exit('Not found');
}

$info = @getimagesize($ruta);
if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF], true)) {
    http_response_code(415);
    exit('Unsupported');
}

// ── Caché en disco ──
$cacheDir = $base . DIRECTORY_SEPARATOR . '.thumbs';
if (!is_dir($cacheDir)) @mkdir($cacheDir, 0775);

$esJpeg   = ($info[2] === IMAGETYPE_JPEG);
$ext      = $esJpeg ? 'jpg' : 'png';
$cacheKey = md5($ruta . '|' . $w . '|' . filemtime($ruta)) . '.' . $ext;
$cacheFile = $cacheDir . DIRECTORY_SEPARATOR . $cacheKey;

$mime = $esJpeg ? 'image/jpeg' : 'image/png';

function servir($archivo, $mime) {
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($archivo));
    header('Cache-Control: public, max-age=31536000, immutable');
    header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
    readfile($archivo);
    exit;
}

// servir desde caché si existe
if (is_file($cacheFile)) servir($cacheFile, $mime);

// ── Generar miniatura ──
if (!extension_loaded('gd')) servir($ruta, $mime); // sin GD: servir original

list($ow, $oh) = $info;
if ($ow <= $w) servir($ruta, $mime); // ya es más pequeña que lo pedido

$nh  = (int)round($oh * ($w / $ow));
$img = $esJpeg ? @imagecreatefromjpeg($ruta)
     : (($info[2] === IMAGETYPE_PNG) ? @imagecreatefrompng($ruta) : @imagecreatefromgif($ruta));
if (!$img) servir($ruta, $mime);

$thumb = imagecreatetruecolor($w, $nh);
if (!$esJpeg) {
    imagealphablending($thumb, false);
    imagesavealpha($thumb, true);
    $transparente = imagecolorallocatealpha($thumb, 0, 0, 0, 127);
    imagefilledrectangle($thumb, 0, 0, $w, $nh, $transparente);
}
imagecopyresampled($thumb, $img, 0, 0, 0, 0, $w, $nh, $ow, $oh);

if ($esJpeg) {
    imagejpeg($thumb, $cacheFile, 82);
} else {
    imagepng($thumb, $cacheFile, 8);
}
imagedestroy($img);
imagedestroy($thumb);

if (is_file($cacheFile)) servir($cacheFile, $mime);
servir($ruta, $mime);