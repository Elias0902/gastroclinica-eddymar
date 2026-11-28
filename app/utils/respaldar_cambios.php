<?php

use App\Natys\Models\Backups\RespaldoBinlog;
use App\Natys\Models\Backups\ReplicaLocalRespaldos;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$accion = $argv[1] ?? '--help';
if ($accion === '--help') {
    echo "Uso:\n";
    echo "  php app/utils/respaldar_cambios.php incremental <id-completo> [id-incremental-anterior]\n";
    echo "  php app/utils/respaldar_cambios.php diferencial <id-completo>\n";
    echo "  php app/utils/respaldar_cambios.php verificar <id-completo> [id-final] [--proyecto]\n";
    exit(0);
}

$argumentos = array_slice($argv, 2);
$desdeProyecto = $accion === 'verificar' && end($argumentos) === '--proyecto';
if ($desdeProyecto) {
    array_pop($argumentos);
}
$maximo = $accion === 'diferencial' ? 1 : 2;
if (!in_array($accion, ['incremental', 'diferencial', 'verificar'], true)
    || count($argumentos) < 1 || count($argumentos) > $maximo) {
    fwrite(STDERR, "Argumentos inválidos. Usa --help.\n");
    exit(2);
}

date_default_timezone_set('America/Caracas');
$proyecto = dirname(__DIR__, 2);
require_once $proyecto . '/config/config.php';
require_once $proyecto . '/vendor/autoload.php';

try {
    if ($accion === 'verificar') {
        $raiz = $desdeProyecto ? ReplicaLocalRespaldos::raizProyecto() : null;
        $resultado = RespaldoBinlog::verificarCadena($argumentos[0], $argumentos[1] ?? null, $raiz);
    } else {
        $conexion = new PDO(
            natysMariaDbDsn(DB_HOST_SECURITY, DB_PORT_SECURITY, DB_NAME_SECURITY),
            DB_USER_SECURITY,
            DB_PASS_SECURITY,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $resultado = (new RespaldoBinlog($conexion))->generar($accion, $argumentos[0], $argumentos[1] ?? null);
    }
    echo json_encode($resultado, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), PHP_EOL;
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(1);
}
