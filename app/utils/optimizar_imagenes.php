<?php
/**
 * ============================================================
 * OPTIMIZADOR DE IMÁGENES — Natys (ejecutar una vez)
 * ------------------------------------------------------------
 * Abrir en el navegador: http://localhost/natys-larence/app/utils/optimizar_imagenes.php
 *
 * - Redimensiona imágenes de uploads a un máximo de 800px.
 * - Re-comprime JPG (calidad 80) y PNG (compresión 8).
 * - Guarda respaldo del original en _originales/ (solo la primera vez).
 * - Resuelve el hallazgo de Lighthouse "Improve image delivery"
 *   (ej: fondo_paisaje.jpg de 2.5MB mostrado a 52x29 px).
 *
 * Requiere la extensión GD de PHP (activa por defecto en XAMPP).
 * Por seguridad, eliminar este archivo después de usarlo.
 * ============================================================
 */

set_time_limit(300);

const MAX_DIM   = 800;  // lado máximo en px
const JPG_QUAL  = 80;   // calidad jpg
const PNG_COMP  = 8;    // compresión png (0-9)

// Raíz del proyecto (este archivo vive en app/utils/)
$RAIZ = dirname(__DIR__, 2);

$carpetas = [
    $RAIZ . '/assets/img/clientes',
    $RAIZ . '/assets/img/productos',
    $RAIZ . '/assets/img/perfiles',
    $RAIZ . '/assets/img/natys',
];

echo "<html lang='es'><head><meta charset='utf-8'><title>Optimizador de Imágenes</title>
<style>body{font-family:system-ui;background:#f8f9fa;padding:30px;max-width:880px;margin:auto;}
h1{color:#cc1d1d;} table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.08);}
td,th{padding:8px 12px;border-bottom:1px solid #eee;font-size:14px;text-align:left;}
th{background:#cc1d1d;color:#fff;} .ok{color:#198754;font-weight:600;} .skip{color:#6c757d;} .err{color:#dc3545;font-weight:600;}
.resumen{background:#fff;border-left:5px solid #198754;padding:15px 20px;margin:20px 0;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.08);}</style>
</head><body><h1>&#128293; Optimizador de Imágenes Natys</h1>";

if (!extension_loaded('gd')) {
    die("<p class='err'>La extensión GD de PHP no está activa. Actívala en php.ini y reinicia Apache.</p></body></html>");
}

$total_antes = 0; $total_despues = 0; $procesadas = 0; $omitidas = 0; $errores = 0;
echo "<table><tr><th>Archivo</th><th>Antes</th><th>Después</th><th>Resultado</th></tr>";

function fmt($bytes) {
    if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
    return round($bytes / 1024, 1) . ' KB';
}

foreach ($carpetas as $dir) {
    if (!is_dir($dir)) continue;

    // carpeta de respaldos
    $bak = $dir . '/_originales';
    if (!is_dir($bak)) @mkdir($bak, 0775);

    foreach (glob($dir . '/*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE) as $ruta) {
        $nombre = basename($ruta);
        $size_antes = filesize($ruta);
        $info = @getimagesize($ruta);
        if (!$info) { $errores++; echo "<tr><td>$nombre</td><td>".fmt($size_antes)."</td><td>—</td><td class='err'>No es imagen válida</td></tr>"; continue; }

        list($w, $h) = $info;
        $tipo = $info[2];

        // omitir si ya es pequeña en dimensiones Y en peso
        if (max($w, $h) <= MAX_DIM && $size_antes < 150 * 1024) {
            $omitidas++;
            echo "<tr><td>$nombre</td><td>".fmt($size_antes)."</td><td>—</td><td class='skip'>Ya optimizada ({$w}x{$h})</td></tr>";
            continue;
        }

        // cargar
        $img = ($tipo === IMAGETYPE_JPEG) ? @imagecreatefromjpeg($ruta)
             : (($tipo === IMAGETYPE_PNG) ? @imagecreatefrompng($ruta) : null);
        if (!$img) { $errores++; echo "<tr><td>$nombre</td><td>".fmt($size_antes)."</td><td>—</td><td class='err'>No se pudo cargar</td></tr>"; continue; }

        // respaldo (solo si no existe ya)
        $destino_bak = $bak . '/' . $nombre;
        if (!file_exists($destino_bak)) @copy($ruta, $destino_bak);

        // nuevo tamaño manteniendo proporción
        $escala = min(1, MAX_DIM / max($w, $h));
        $nw = max(1, (int)round($w * $escala));
        $nh = max(1, (int)round($h * $escala));

        $nuevo = imagecreatetruecolor($nw, $nh);
        if ($tipo === IMAGETYPE_PNG) {
            imagealphablending($nuevo, false);
            imagesavealpha($nuevo, true);
            $transparente = imagecolorallocatealpha($nuevo, 0, 0, 0, 127);
            imagefilledrectangle($nuevo, 0, 0, $nw, $nh, $transparente);
        }
        imagecopyresampled($nuevo, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);

        // guardar
        $guardado = ($tipo === IMAGETYPE_JPEG)
            ? imagejpeg($nuevo, $ruta, JPG_QUAL)
            : imagepng($nuevo, $ruta, PNG_COMP);

        imagedestroy($img);
        imagedestroy($nuevo);

        if ($guardado) {
            clearstatcache(true, $ruta);
            $size_despues = filesize($ruta);
            $total_antes += $size_antes;
            $total_despues += $size_despues;
            $procesadas++;
            $ahorro = $size_antes > 0 ? round((1 - $size_despues / $size_antes) * 100) : 0;
            echo "<tr><td>$nombre</td><td>".fmt($size_antes)."</td><td>".fmt($size_despues)."</td><td class='ok'>{$w}x{$h} → {$nw}x{$nh} (−{$ahorro}%)</td></tr>";
        } else {
            $errores++;
            echo "<tr><td>$nombre</td><td>".fmt($size_antes)."</td><td>—</td><td class='err'>Error al guardar</td></tr>";
        }
    }
}

echo "</table>";
echo "<div class='resumen'><strong>Resumen:</strong> $procesadas optimizadas, $omitidas ya estaban bien, $errores errores.<br>";
if ($procesadas > 0) {
    echo "Peso total: " . fmt($total_antes) . " → <strong>" . fmt($total_despues) . "</strong> (ahorro de " . fmt($total_antes - $total_despues) . ").<br>";
}
echo "Los originales quedaron respaldados en la subcarpeta <code>_originales/</code> de cada directorio.<br>
<strong style='color:#cc1d1d;'>Recuerda eliminar este archivo (app/utils/optimizar_imagenes.php) cuando termines.</strong></div>";
echo "</body></html>";