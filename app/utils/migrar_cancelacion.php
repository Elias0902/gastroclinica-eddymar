<?php
/**
 * Migración: agrega soporte para cancelación de entregas.
 * Ejecutar UNA VEZ en: http://localhost/natys-larence/app/utils/migrar_cancelacion.php
 * Luego eliminar este archivo.
 */
require dirname(__DIR__, 2) . '/vendor/autoload.php';

try {
    $conn = new PDO(
        "mysql:host=" . DB_HOST_NEGOCIO . ";dbname=" . DB_NAME_NEGOCIO,
        DB_USER_NEGOCIO, DB_PASS_NEGOCIO,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("<b>Error de conexión:</b> " . $e->getMessage());
}

$pasos  = [];
$errores = [];

// 1. Agregar columna motivo_cancelacion a entregas
$check = $conn->query("SHOW COLUMNS FROM `entregas` LIKE 'motivo_cancelacion'");
if ($check->rowCount() === 0) {
    try {
        $conn->exec("ALTER TABLE `entregas` ADD COLUMN `motivo_cancelacion` VARCHAR(500) DEFAULT NULL");
        $pasos[] = "✅ Columna <b>motivo_cancelacion</b> agregada a <b>entregas</b>.";
    } catch (PDOException $e) {
        $errores[] = "❌ Error: " . $e->getMessage();
    }
} else {
    $pasos[] = "ℹ️ Columna <b>motivo_cancelacion</b> ya existe.";
}

// 2. Insertar estado "Cancelado" (id=3) en estado_entrega si no existe
$check2 = $conn->query("SELECT * FROM `estado_entrega` WHERE `id_estado_entrega` = 3");
if ($check2->rowCount() === 0) {
    try {
        $conn->exec("INSERT INTO `estado_entrega` (`id_estado_entrega`, `nombre_estado`) VALUES (3, 'Cancelado')");
        $pasos[] = "✅ Estado <b>Cancelado</b> (id=3) agregado a <b>estado_entrega</b>.";
    } catch (PDOException $e) {
        $errores[] = "❌ Error: " . $e->getMessage();
    }
} else {
    $pasos[] = "ℹ️ Estado <b>Cancelado</b> ya existe.";
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Migración Cancelación</title>
<style>body{font-family:Arial,sans-serif;max-width:700px;margin:40px auto;padding:20px;}
h2{color:#cc1d1d;} ul{line-height:2;}
.ok{background:#d4edda;padding:15px;border-radius:8px;}
.err{background:#f8d7da;padding:15px;border-radius:8px;}
.aviso{background:#fff3cd;padding:12px;border-radius:8px;margin-top:20px;font-weight:bold;}</style>
</head><body>
<h2>Migración — Cancelación de Entregas</h2>
<div class="<?= empty($errores) ? 'ok' : 'err' ?>">
  <ul><?php foreach($pasos as $p) echo "<li>$p</li>"; foreach($errores as $e) echo "<li>$e</li>"; ?></ul>
</div>
<?php if(empty($errores)): ?>
<div class="aviso">⚠️ Migración completada. <b>Elimina este archivo</b> del servidor.</div>
<?php else: ?>
<div class="aviso">⚠️ Hubo errores. Revisa y reintenta.</div>
<?php endif; ?>
</body></html>