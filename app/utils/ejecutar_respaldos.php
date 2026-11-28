<?php

use App\Natys\Models\Respaldo;
use App\Natys\Models\Backups\RespaldoAutomatico;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

if (($argv[1] ?? '') === '--help') {
    echo "Ejecuta el respaldo pendiente según la programación del sistema.\n";
    echo "Uso: php app/utils/ejecutar_respaldos.php [--cadena]\n";
    exit(0);
}

$cadena = $argc === 2 && $argv[1] === '--cadena';
if ($argc !== 1 && !$cadena) {
    fwrite(STDERR, "Use --help para ver el uso del comando.\n");
    exit(2);
}

date_default_timezone_set('America/Caracas');
require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

try {
    if ($cadena) {
        require_once dirname(__DIR__, 2) . '/config/config.php';
        $usuario = filter_var(env('NATYS_BACKUP_USUARIO_ID'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($usuario === false) {
            throw new RuntimeException('Configura NATYS_BACKUP_USUARIO_ID con el usuario del catálogo automático.');
        }
        $conexion = new PDO(
            natysMariaDbDsn(DB_HOST_SECURITY, DB_PORT_SECURITY, DB_NAME_SECURITY),
            DB_USER_SECURITY,
            DB_PASS_SECURITY,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $resultado = (new RespaldoAutomatico($conexion, $usuario))->ejecutar(new DateTimeImmutable());
        echo json_encode($resultado, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), PHP_EOL;
        exit(0);
    }
    $resultado = (new Respaldo())->manejarAccion('verificar_y_ejecutar');
    $exito = $resultado['status'] === true;
    fwrite($exito ? STDOUT : STDERR, $resultado['msj'] . PHP_EOL);
    if (!empty($resultado['ejecutado'])) {
        foreach ($resultado['archivos'] as $archivo) {
            fwrite(STDOUT, $archivo . PHP_EOL);
        }
        fwrite(STDOUT, 'Próxima ejecución: ' . $resultado['proxima'] . PHP_EOL);
    }
    exit($exito ? 0 : 1);
} catch (Throwable $e) {
    error_log('Error al iniciar el respaldo programado: ' . $e->getMessage());
    exit(1);
}
