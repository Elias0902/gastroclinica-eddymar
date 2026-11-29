<?php
// Ejecutar con PHP CLI después de instalar el esquema clínico.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__) . '/config/config.php';
$db = new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO), DB_USER_NEGOCIO, DB_PASS_NEGOCIO, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
$db->exec(file_get_contents(dirname(__DIR__) . '/bd/negocioBD/10_historia_ocupacion.sql'));
$db->exec(file_get_contents(dirname(__DIR__) . '/bd/negocioBD/11_historia_atencion.sql'));
echo 'Ocupación e historia clínica disponibles.', PHP_EOL;
