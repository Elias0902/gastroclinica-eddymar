<?php
    // Compresión gzip del HTML (performance: ~120 KiB de ahorro por página)
    if (!ob_get_level() && extension_loaded('zlib') && !ini_get('zlib.output_compression')) {
        ob_start('ob_gzhandler');
    }

    // ============================================================
    // Headers de seguridad (Lighthouse: Best Practices)
    // Se envían desde PHP para no depender de módulos de Apache.
    // ============================================================

    // CSP en modo enforcement: permite recursos propios y CDNs https,
    // bloquea contenido mixto http:// de terceros y objetos/plugins.
    header("Content-Security-Policy: default-src 'self' https: data: blob:; "
         . "script-src 'self' https: 'unsafe-inline' 'unsafe-eval'; "
         . "style-src 'self' https: 'unsafe-inline'; "
         . "img-src 'self' https: data: blob:; "
         . "font-src 'self' https: data:; "
         . "connect-src 'self' https:; "
         . "object-src 'none'; "
         . "base-uri 'self'; "
         . "form-action 'self'; "
         . "frame-ancestors 'self'");

    // HSTS (los navegadores lo aplican cuando el sitio corra bajo HTTPS)
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');

    // COOP: aísla la ventana pero permite popups con opener
    // (necesario para que siga funcionando el login con Google en popup)
    header('Cross-Origin-Opener-Policy: same-origin-allow-popups');

    // Otros
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');

    // ============================================================
    // Anti-caché de páginas dinámicas (seguridad de sesión).
    // Evita que el navegador muestre páginas autenticadas desde el
    // historial (botón atrás/adelante) después de cerrar sesión.
    // Los assets estáticos (CSS/JS/imágenes) se sirven por otras vías
    // y conservan su caché, así que no se afecta el rendimiento.
    // ============================================================
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');

    // Iniciar sesión antes de cualquier otra cosa
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require 'vendor/autoload.php';
    require_once 'components/utils.php';

    use App\Natys\Controllers\FrontController;

    $frontController = new FrontController();
    
    // modificar la hora de última actividad con la zona horaria correcta
    if (isset($_SESSION['last_activity'])) {
        $_SESSION['last_activity'] = time();
    }
?>
