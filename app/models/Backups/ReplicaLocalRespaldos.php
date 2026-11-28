<?php

namespace App\Natys\Models\Backups;

use RuntimeException;

final class ReplicaLocalRespaldos
{
    public const CARPETA_PROYECTO = 'storage/respaldos';

    public static function sincronizar(string $origen): int
    {
        $configurada = env('NATYS_BACKUP_REPLICA_DIR');
        if ($configurada === '') {
            return 0;
        }
        $destino = realpath($configurada);
        if (PHP_OS_FAMILY !== 'Windows' || $destino === false || !is_dir($destino)
            || !preg_match('/\A[A-Z]:[\\\\\/]/i', $destino)
            || strcasecmp(substr($origen, 0, 2), substr($destino, 0, 2)) === 0) {
            throw new RuntimeException('La réplica local debe estar en una carpeta privada de otro volumen.');
        }
        return self::sincronizarDestino($origen, $destino, false);
    }

    public static function raizProyecto(): string
    {
        $esperada = dirname(__DIR__, 3) . '/' . self::CARPETA_PROYECTO;
        $raiz = realpath($esperada);
        if ($raiz === false || !is_dir($raiz) || !is_file($raiz . '/.htaccess')
            || str_replace('\\', '/', $raiz) !== str_replace('\\', '/', $esperada)) {
            throw new RuntimeException('La carpeta protegida de respaldos del proyecto no está disponible.');
        }
        return $raiz;
    }

    public static function sincronizarProyecto(string $origen): int
    {
        return self::sincronizarDestino($origen, self::raizProyecto(), true);
    }

    private static function sincronizarDestino(string $origen, string $destino, bool $verificarHash): int
    {
        $cantidad = 0;
        foreach (glob($origen . '/*', GLOB_ONLYDIR) ?: [] as $ruta) {
            $nombre = basename($ruta);
            if (!preg_match('/\A(cambios-)?([a-f0-9]{32})\z/', $nombre, $partes)) {
                continue;
            }
            if (is_dir($destino . '/' . $nombre)) {
                RespaldoBinlog::verificarArchivo($destino, $partes[2], $partes[1] !== '', $verificarHash);
                $manifiestoOrigen = hash_file('sha256', $ruta . '/manifest.json');
                if ($manifiestoOrigen === false || $manifiestoOrigen !== hash_file('sha256', $destino . '/' . $nombre . '/manifest.json')) {
                    throw new RuntimeException('El manifiesto de una réplica local no coincide con el original.');
                }
                continue;
            }
            $copia = RespaldoBinlog::verificarArchivo($origen, $partes[2], $partes[1] !== '');
            self::publicar($ruta, $destino . '/' . $nombre, $copia);
            $cantidad++;
        }
        return $cantidad;
    }

    private static function publicar(string $origen, string $destino, array $copia): void
    {
        $temporal = $destino . '.' . bin2hex(random_bytes(8)) . '.tmp';
        if (!mkdir($temporal, 0700)) {
            throw new RuntimeException('No se pudo preparar la réplica local.');
        }
        $sql = $temporal . '/' . $copia['archivo'];
        $manifest = $temporal . '/manifest.json';
        try {
            if (!copy($copia['ruta_sql'], $sql) || hash_file('sha256', $sql) !== $copia['sha256']
                || !copy($origen . '/manifest.json', $manifest)
                || hash_file('sha256', $manifest) !== hash_file('sha256', $origen . '/manifest.json')
                || !rename($temporal, $destino)) {
                throw new RuntimeException('No se pudo publicar o verificar la réplica local.');
            }
        } finally {
            if (is_dir($temporal)) {
                foreach ([$sql, $manifest] as $pendiente) {
                    if (is_file($pendiente)) {
                        unlink($pendiente);
                    }
                }
                rmdir($temporal);
            }
        }
    }
}
