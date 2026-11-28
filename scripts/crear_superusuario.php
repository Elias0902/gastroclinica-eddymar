<?php
// Ejecutar una vez desde consola después de importar 02_gastroclinica_seguridad.sql.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require dirname(__DIR__) . '/config/config.php';

$usuario = trim($argv[1] ?? '');
if (!preg_match('/^@[A-Za-z0-9_]{3,40}$/', $usuario)) {
    fwrite(STDOUT, "Usuario [@superusuario]: ");
    $entrada = trim((string) fgets(STDIN));
    $usuario = $entrada === '' ? '@superusuario' : $entrada;
}
if (!preg_match('/^@[A-Za-z0-9_]{3,40}$/', $usuario)) {
    fwrite(STDERR, "El usuario debe comenzar por @ y contener de 3 a 40 letras, números o guiones bajos.\n");
    exit(1);
}
$correo = trim($argv[2] ?? '');
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDOUT, "Correo electrónico real del administrador: ");
    $correo = trim((string) fgets(STDIN));
}
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Introduce un correo electrónico válido.\n");
    exit(1);
}
fwrite(STDOUT, "Contraseña nueva (mínimo 12 caracteres; no se guarda en archivos): ");
$clave = rtrim((string) fgets(STDIN), "\r\n");
if (strlen($clave) < 12) {
    fwrite(STDERR, "La contraseña debe tener al menos 12 caracteres.\n");
    exit(1);
}
try {
    $pdo = new PDO(natysMariaDbDsn(DB_HOST_SECURITY, DB_PORT_SECURITY, DB_NAME_SECURITY), DB_USER_SECURITY, DB_PASS_SECURITY, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT id_rol FROM roles WHERE nombre_rol = 'Superusuario' AND status = 1");
    $stmt->execute();
    $idRol = $stmt->fetchColumn();
    if (!$idRol) {
        throw new RuntimeException('Falta el rol Superusuario. Importa el SQL de seguridad actualizado.');
    }
    $stmt = $pdo->prepare('INSERT INTO usuarios (nombre_usuario, password_usuario, email_usuario, email_verificado, id_rol_usuario, status) VALUES (?, ?, ?, 1, ?, 1)');
    $stmt->execute([$usuario, password_hash($clave, PASSWORD_DEFAULT), $correo, $idRol]);
    $pdo->commit();
    fwrite(STDOUT, "Superusuario creado.\n");
} catch (Throwable $error) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    fwrite(STDERR, "No se creó el superusuario: " . $error->getMessage() . "\n");
    exit(1);
}
