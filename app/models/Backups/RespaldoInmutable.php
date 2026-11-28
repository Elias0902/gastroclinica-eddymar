<?php

namespace App\Natys\Models\Backups;

use DateTimeImmutable;
use DateTimeZone;
use RuntimeException;

final class RespaldoInmutable
{
    public static function sincronizar(string $raiz, string $base, array $archivos, DateTimeImmutable $ahora): array
    {
        $bucket = env('NATYS_BACKUP_LOCK_BUCKET');
        if ($bucket === '') {
            return ['estado' => 'sin_configurar'];
        }

        $cuenta = env('NATYS_BACKUP_LOCK_CUENTA');
        $dias = filter_var(env('NATYS_BACKUP_LOCK_DIAS'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!preg_match('/\A[a-z0-9][a-z0-9.-]{1,61}[a-z0-9]\z/', $bucket)
            || !preg_match('/\A[0-9]{12}\z/', $cuenta) || $dias === false) {
            throw new RuntimeException('Configura el bucket S3, la cuenta propietaria y los días de retención inmutable.');
        }

        // La base y todas sus piezas conservan la misma retención, incluida la semana de captura.
        $completo = RespaldoBinlog::verificarArchivo($raiz, $base, false, false);
        $hasta = (new DateTimeImmutable($completo['creado_en']))
            ->modify('+7 days')->modify("+{$dias} days")->setTimezone(new DateTimeZone('UTC'));
        if ($hasta <= $ahora || !$archivos) {
            throw new RuntimeException('La cadena automática no tiene un plazo de retención inmutable vigente.');
        }

        $comando = [env('NATYS_BACKUP_AWS_CLI', 'aws'), '--no-cli-pager', '--no-cli-auto-prompt',
            '--output', 'json', '--cli-connect-timeout', '10', '--cli-read-timeout', '60', 's3api'];
        $destino = ['--bucket', $bucket, '--expected-bucket-owner', $cuenta];
        $configuracion = self::aws($comando, 'get-object-lock-configuration', $destino);
        if (($configuracion['ObjectLockConfiguration']['ObjectLockEnabled'] ?? null) !== 'Enabled') {
            throw new RuntimeException('El destino S3 requiere Object Lock habilitado.');
        }

        $raizRemota = 'natys/respaldos/';
        $identificador = hash('sha256', $cuenta . ':' . $bucket . ':' . $base);
        $rutaEstado = $raiz . '/.inmutable-' . $identificador . '.json';
        $estado = is_file($rutaEstado) ? json_decode(file_get_contents($rutaEstado), true) : [];
        $versiones = is_array($estado) ? $estado : [];
        $publicados = 0;
        foreach ($archivos as $sql) {
            foreach ([$sql, dirname($sql) . '/manifest.json'] as $ruta) {
                $nombre = basename(dirname($ruta)) . '/' . basename($ruta);
                $bytes = filesize($ruta);
                $hash = $bytes > 0 && $bytes <= 5 * 1024 ** 3 ? hash_file('sha256', $ruta, true) : false;
                if ($hash === false) {
                    throw new RuntimeException('Un archivo del respaldo no se puede publicar mediante S3 PutObject.');
                }
                $sha256 = base64_encode($hash);
                $version = $versiones[$nombre] ?? [];
                if (is_array($version) && self::protege($version, $sha256, $bytes, $hasta)) {
                    continue;
                }

                $objeto = [...$destino, '--key', $raizRemota . $nombre];
                $publicacion = self::aws($comando, 'put-object', [
                    ...$objeto, '--body', $ruta, '--checksum-sha256', $sha256,
                    '--object-lock-mode', 'COMPLIANCE', '--object-lock-retain-until-date', $hasta->format(DATE_ATOM),
                ]);
                $idVersion = $publicacion['VersionId'] ?? null;
                if (!is_string($idVersion) || $idVersion === '' || $idVersion === 'null') {
                    throw new RuntimeException('S3 no confirmó una versión para el archivo inmutable.');
                }
                $version = self::aws($comando, 'head-object', [...$objeto, '--version-id', $idVersion, '--checksum-mode', 'ENABLED']);
                if (($version['VersionId'] ?? null) !== $idVersion || !self::protege($version, $sha256, $bytes, $hasta)) {
                    throw new RuntimeException('La versión en S3 no confirmó su integridad y retención en modo COMPLIANCE.');
                }
                $versiones[$nombre] = array_intersect_key($version, array_flip([
                    'VersionId', 'ChecksumSHA256', 'ContentLength', 'ObjectLockMode', 'ObjectLockRetainUntilDate',
                ]));
                self::guardarVersiones($rutaEstado, $versiones);
                $publicados++;
            }
        }
        return ['estado' => 'protegido', 'hasta' => $hasta->format(DATE_ATOM), 'publicados' => $publicados];
    }

    private static function protege(array $version, string $sha256, int $bytes, DateTimeImmutable $hasta): bool
    {
        $retencion = strtotime($version['ObjectLockRetainUntilDate'] ?? '');
        return !empty($version['VersionId']) && $version['VersionId'] !== 'null'
            && ($version['ObjectLockMode'] ?? null) === 'COMPLIANCE'
            && ($version['ChecksumSHA256'] ?? null) === $sha256 && ($version['ContentLength'] ?? null) === $bytes
            && $retencion !== false && $retencion >= $hasta->getTimestamp();
    }

    private static function aws(array $comando, string $operacion, array $argumentos): array
    {
        $proceso = proc_open([...$comando, $operacion, ...$argumentos], [
            0 => ['file', PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'rb'],
            1 => ['pipe', 'w'],
            2 => ['redirect', 1],
        ], $pipes, null, null, ['bypass_shell' => true]);
        if ($proceso === false) {
            throw new RuntimeException('No se pudo iniciar AWS CLI para el respaldo inmutable.');
        }
        $salida = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        $codigo = proc_close($proceso);
        $resultado = $salida === false ? null : json_decode($salida, true);
        if ($codigo !== 0 || !is_array($resultado)) {
            throw new RuntimeException("Falló la operación S3 {$operacion} del respaldo inmutable (código {$codigo}).");
        }
        return $resultado;
    }

    private static function guardarVersiones(string $ruta, array $versiones): void
    {
        $json = json_encode($versiones, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR) . "\n";
        $temporal = $ruta . '.tmp';
        if (file_put_contents($temporal, $json) !== strlen($json) || !rename($temporal, $ruta)) {
            throw new RuntimeException('No se pudieron guardar los identificadores de las versiones inmutables.');
        }
    }
}
