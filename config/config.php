<?php

    // ── Cargador de variables de entorno (.env) ────────────────────────────────
    // Lee el .env de la raíz del proyecto y las inyecta como variables de entorno.
    // No requiere ninguna dependencia externa.
    $envFile = dirname(__DIR__) . '/.env';
    if (file_exists($envFile)) {
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            // Ignorar comentarios
            if ($line === '' || $line[0] === '#') continue;
            if (strpos($line, '=') === false) continue;
            [$key, $value] = explode('=', $line, 2);
            $key   = trim($key);
            $value = trim($value);
            // Eliminar comillas opcionales
            $value = trim($value, '"\'');
            if (!array_key_exists($key, $_ENV) && getenv($key) === false) {
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        }
    }

    // ── Helper para leer env con fallback ─────────────────────────────────────
    function env(string $key, string $default = ''): string {
        $val = $_ENV[$key] ?? getenv($key);
        return ($val !== false && $val !== '') ? $val : $default;
    }

    // ── Base de datos (negocio) ────────────────────────────────────────────────
    define('DB_HOST_NEGOCIO', env('DB_HOST_NEGOCIO', 'localhost'));
    define('DB_PORT_NEGOCIO', env('DB_PORT_NEGOCIO', '3306'));
    define('DB_NAME_NEGOCIO', env('DB_NAME_NEGOCIO', 'gastroclinica_negocio'));
    define('DB_USER_NEGOCIO', env('DB_USER_NEGOCIO', 'root'));
    define('DB_PASS_NEGOCIO', env('DB_PASS_NEGOCIO', ''));

    // ── Base de datos (seguridad) ──────────────────────────────────────────────
    define('DB_HOST_SECURITY', env('DB_HOST_SECURITY', 'localhost'));
    define('DB_PORT_SECURITY', env('DB_PORT_SECURITY', '3306'));
    define('DB_NAME_SECURITY', env('DB_NAME_SECURITY', 'gastroclinica_seguridad'));
    define('DB_USER_SECURITY', env('DB_USER_SECURITY', 'root'));
    define('DB_PASS_SECURITY', env('DB_PASS_SECURITY', ''));

    function natysMariaDbEndpoint(string $host, string $puerto): array {
        $host = strtolower(trim($host));
        $puerto = filter_var(trim($puerto), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 65535],
        ]);
        if ($puerto === false || (!preg_match('/\A[a-z0-9_.-]+\z/', $host)
            && !filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6))) {
            throw new InvalidArgumentException('Configura el host y el puerto de MariaDB en variables separadas.');
        }
        return [$host === 'localhost' ? '127.0.0.1' : $host, $puerto];
    }

    function natysMariaDbDsn(string $host, string $puerto, string $base): string {
        [$host, $puerto] = natysMariaDbEndpoint($host, $puerto);
        return "mysql:host={$host};port={$puerto};dbname={$base};charset=utf8mb4";
    }

    // ── reCAPTCHA v2 ──────────────────────────────────────────────────────────
    define('RECAPTCHA_SITE_KEY',   env('RECAPTCHA_SITE_KEY'));
    define('RECAPTCHA_SECRET_KEY', env('RECAPTCHA_SECRET_KEY'));

    // ── Limitador de intentos de login ────────────────────────────────────────
    define('MAX_INTENTOS_LOGIN',   3);
    define('BLOQUEO_MINUTOS_LOGIN', 30);

    // ── Google OAuth 2.0 ──────────────────────────────────────────────────────
    define('GOOGLE_CLIENT_ID',     env('GOOGLE_CLIENT_ID'));
    define('GOOGLE_CLIENT_SECRET', env('GOOGLE_CLIENT_SECRET'));
    define('GOOGLE_REDIRECT_URI',  env('GOOGLE_REDIRECT_URI',
        'http://localhost/gastroclinica-eddymar/index.php?url=autenticator&action=google_callback'));

    // ── Correo / SMTP (PHPMailer) ─────────────────────────────────────────────
    define('SMTP_HOST',        env('SMTP_HOST', 'smtp.gmail.com'));
    define('SMTP_PORT',        (int) env('SMTP_PORT', '465'));
    define('SMTP_SECURE',      env('SMTP_SECURE', 'ssl'));
    define('SMTP_USER',        env('SMTP_USER', 'galletasnatys@gmail.com'));
    define('SMTP_PASS',        env('SMTP_PASS', ''));
    define('MAIL_FROM',        env('MAIL_FROM', 'galletasnatys@gmail.com'));
    define('MAIL_FROM_NAME',   env('MAIL_FROM_NAME', 'Natys — La Larense C.A.'));
    define('MAIL_SUPPORT_TO',  env('MAIL_SUPPORT_TO', 'galletasnatys@gmail.com'));
?>
