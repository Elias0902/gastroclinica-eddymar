<?php
// utils.php

if (!function_exists('setError')) {
    function setError($message) {
        $_SESSION['message_type'] = 'danger';
        $_SESSION['message'] = $message;
    }
}

if (!function_exists('setSuccess')) {
    function setSuccess($message) {
        $_SESSION['message_type'] = 'success';
        $_SESSION['message'] = $message;
    }
}

// ── Escape de salida HTML (previene XSS) ─────────────────────
if (!function_exists('e')) {
    function e($valor): string {
        return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

// ── Protección CSRF ──────────────────────────────────────────
// Token único por sesión; se publica en <meta name="csrf-token"> (links.php)
// y se valida en toda acción que modifique datos (POST).
if (!function_exists('csrfToken')) {
    function csrfToken(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrfValido')) {
    function csrfValido(): bool {
        $enviado = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        return is_string($enviado) && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $enviado);
    }
}
?>
