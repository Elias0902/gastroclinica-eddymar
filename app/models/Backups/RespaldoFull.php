<?php

namespace App\Natys\Models\Backups;

use InvalidArgumentException;
use RuntimeException;

require_once dirname(__DIR__, 3) . '/config/config.php';

final class RespaldoFull
{
    public static function generar(string $alcance, string $rutaSalida): void
    {
        [$host, $puerto, $usuario, $clave, $bases] = self::configuracion($alcance);
        $directorio = dirname($rutaSalida);
        if ($rutaSalida === '' || !is_dir($directorio)) {
            throw new InvalidArgumentException('El generador requiere una carpeta temporal de respaldo existente.');
        }

        // Esta carpeta de trabajo hereda la ACL privada del destino de respaldos.
        $opciones = $directorio . DIRECTORY_SEPARATOR . '.cliente-' . bin2hex(random_bytes(16)) . '.cnf';
        $contenido = "[client]\n"
            . 'host=' . self::valorOpcion($host) . "\n"
            . "port={$puerto}\nprotocol=tcp\n"
            . 'user=' . self::valorOpcion($usuario) . "\n"
            . 'password=' . self::valorOpcion($clave) . "\n";

        $archivo = fopen($opciones, 'xb');
        if ($archivo === false) {
            throw new RuntimeException('No se pudo crear la configuración temporal de MariaDB.');
        }

        try {
            try {
                if ((PHP_OS_FAMILY !== 'Windows' && !chmod($opciones, 0600))
                    || fwrite($archivo, $contenido) !== strlen($contenido)) {
                    throw new RuntimeException('No se pudo guardar la configuración temporal de MariaDB.');
                }
            } finally {
                fclose($archivo);
            }

            $comando = [
                self::ejecutable(),
                '--defaults-file=' . $opciones,
                '--single-transaction',
                '--quick',
                '--routines',
                '--triggers',
                '--events',
                '--default-character-set=utf8mb4',
                '--add-drop-table',
                '--databases',
                '--',
                ...$bases,
            ];
            $proceso = proc_open($comando, [
                0 => ['pipe', 'r'],
                1 => ['file', $rutaSalida, 'wb'],
                2 => ['file', PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'wb'],
            ], $pipes, null, null, ['bypass_shell' => true]);
            if ($proceso === false) {
                throw new RuntimeException('No se pudo iniciar el cliente de volcado de MariaDB.');
            }

            fclose($pipes[0]);
            $salida = proc_close($proceso);
            clearstatcache(true, $rutaSalida);
            if ($salida !== 0 || !is_file($rutaSalida) || !filesize($rutaSalida)) {
                throw new RuntimeException("Falló el volcado de MariaDB (código {$salida}).");
            }
        } finally {
            if (!unlink($opciones)) {
                throw new RuntimeException('No se pudo eliminar la configuración temporal de MariaDB.');
            }
        }
    }

    private static function configuracion(string $alcance): array
    {
        if ($alcance === 'seguridad') {
            [$host, $puerto] = natysMariaDbEndpoint(DB_HOST_SECURITY, DB_PORT_SECURITY);
            return [$host, $puerto, DB_USER_SECURITY, DB_PASS_SECURITY, [DB_NAME_SECURITY]];
        }
        if ($alcance !== 'negocio' && $alcance !== 'ambas') {
            throw new InvalidArgumentException('El alcance del respaldo no es válido.');
        }

        $endpoint = natysMariaDbEndpoint(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO);
        $bases = [DB_NAME_NEGOCIO];
        if ($alcance === 'ambas') {
            if ($endpoint !== natysMariaDbEndpoint(DB_HOST_SECURITY, DB_PORT_SECURITY)) {
                throw new InvalidArgumentException('El respaldo conjunto requiere el mismo host y puerto para ambas bases.');
            }
            $bases[] = DB_NAME_SECURITY;
        }
        return [...$endpoint, DB_USER_NEGOCIO, DB_PASS_NEGOCIO, $bases];
    }

    private static function valorOpcion(string $valor): string
    {
        return '"' . addcslashes($valor, "\\\"\n\r\t") . '"';
    }

    private static function ejecutable(): string
    {
        if (PHP_OS_FAMILY === 'Windows') {
            foreach ([dirname(__DIR__, 5) . '/mysql/bin/mysqldump.exe', 'C:/xampp/mysql/bin/mysqldump.exe'] as $ruta) {
                if (is_file($ruta)) {
                    return $ruta;
                }
            }
        }
        return 'mysqldump';
    }
}
