<?php

namespace App\Natys\Models;

use App\Natys\Models\Backups\RespaldoFull;
use App\Natys\Models\Backups\RespaldoBinlog;
use DateTimeImmutable;
use PDO;
use RuntimeException;

final class RespaldoCompleto
{
    private const PREFIJO_CATALOGO = 'respaldos-v2/';

    public function __construct(private PDO $catalogo)
    {
    }

    public function generar(string $alcance, int $usuario, ?string $uid = null): array
    {
        $bases = match ($alcance) {
            'ambas' => [DB_NAME_NEGOCIO, DB_NAME_SECURITY],
            'negocio' => [DB_NAME_NEGOCIO],
            'seguridad' => [DB_NAME_SECURITY],
            default => throw new RuntimeException('Seleccione las bases de datos del respaldo.'),
        };

        $uid ??= bin2hex(random_bytes(16));
        if (!preg_match('/\A[a-f0-9]{32}\z/', $uid)) {
            throw new RuntimeException('El identificador del respaldo no es válido.');
        }
        $this->catalogo->query('SELECT respaldo_uid, sha256 FROM respaldos LIMIT 0')->closeCursor();
        $carpeta = self::raiz() . DIRECTORY_SEPARATOR . $uid;
        $ubicacion = self::PREFIJO_CATALOGO . $uid . '/' . self::nombreSql($uid);

        // Si una ejecución anterior alcanzó a guardar los archivos, puede reintentar el catálogo.
        $manifiesto = is_dir($carpeta)
            ? self::leerManifiesto(self::resolverArchivo($ubicacion, $uid), $uid, $bases)
            : $this->publicar($carpeta, $uid, $alcance, $bases);
        $this->registrar($manifiesto, $alcance, $usuario, $ubicacion);

        return ['status' => true, 'msj' => 'Respaldo completo creado.', 'archivo' => $manifiesto['archivo']];
    }

    private function publicar(string $carpeta, string $uid, string $alcance, array $bases): array
    {
        if (!class_exists(RespaldoFull::class)) {
            throw new RuntimeException('El generador de respaldos completos todavía no está disponible.');
        }

        $temporal = $carpeta . '.' . bin2hex(random_bytes(8)) . '.tmp';
        if (!mkdir($temporal, 0700)) {
            throw new RuntimeException('No se pudo preparar la carpeta del respaldo.');
        }

        $ruta = $temporal . DIRECTORY_SEPARATOR . self::nombreSql($uid);
        $rutaManifiesto = $temporal . DIRECTORY_SEPARATOR . 'manifest.json';
        try {
            $binlog = null;
            if ($alcance === 'ambas' && env('NATYS_BINLOG_GENERACION') !== '') {
                $binlog = (new RespaldoBinlog($this->catalogo))->generarCompleto($ruta);
            } else {
                RespaldoFull::generar($alcance, $ruta);
            }
            $manifiesto = [
                'version' => 1,
                'id' => $uid,
                'estrategia' => 'full',
                'bases' => $bases,
                'creado_en' => (new DateTimeImmutable())->format(DATE_ATOM),
                'archivo' => self::nombreSql($uid),
            ] + self::huella($ruta);
            if ($binlog !== null) {
                $manifiesto['binlog'] = $binlog;
            }
            $json = json_encode($manifiesto, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
            if (file_put_contents($rutaManifiesto, $json) !== strlen($json) || !rename($temporal, $carpeta)) {
                throw new RuntimeException('No se pudo publicar el respaldo completo.');
            }
            return $manifiesto;
        } finally {
            if (is_dir($temporal)) {
                foreach ([$ruta, $rutaManifiesto] as $archivo) {
                    if (is_file($archivo)) {
                        unlink($archivo);
                    }
                }
                rmdir($temporal);
            }
        }
    }

    private static function huella(string $ruta): array
    {
        clearstatcache(true, $ruta);
        $bytes = is_file($ruta) ? filesize($ruta) : false;
        $sha256 = $bytes > 0 ? hash_file('sha256', $ruta) : false;
        if (!$sha256) {
            throw new RuntimeException('El archivo SQL está vacío o no se pudo verificar.');
        }
        return ['bytes' => $bytes, 'sha256' => $sha256];
    }

    private static function leerManifiesto(string $ruta, string $uid, array $bases): array
    {
        $rutaManifiesto = dirname($ruta) . DIRECTORY_SEPARATOR . 'manifest.json';
        $contenido = is_file($rutaManifiesto) ? file_get_contents($rutaManifiesto) : false;
        $datos = $contenido === false ? null : json_decode($contenido, true);
        $huella = self::huella($ruta);
        if (($datos['version'] ?? null) !== 1 || ($datos['id'] ?? null) !== $uid
            || ($datos['estrategia'] ?? null) !== 'full' || ($datos['bases'] ?? null) !== $bases
            || ($datos['archivo'] ?? null) !== self::nombreSql($uid) || !is_string($datos['creado_en'] ?? null)
            || ($datos['bytes'] ?? null) !== $huella['bytes'] || ($datos['sha256'] ?? null) !== $huella['sha256']) {
            throw new RuntimeException('El manifiesto no coincide con el archivo de respaldo.');
        }
        return $datos;
    }

    private function registrar(array $datos, string $alcance, int $usuario, string $ubicacion): void
    {
        $consulta = $this->catalogo->prepare(
            "INSERT INTO respaldos
                (nombre_archivo, tipo_respaldo, ruta_almacenamiento, peso_kb, total_registros,
                 id_usuario, fecha_creacion, tipo_bd, formato, respaldo_uid, sha256)
             VALUES (:nombre, 'completo', :ruta, :peso, NULL, :usuario, :fecha, :bd, 'sql', :uid, :sha256)
             ON DUPLICATE KEY UPDATE respaldo_uid = VALUES(respaldo_uid)"
        );
        $consulta->execute([
            'nombre' => $datos['archivo'],
            'ruta' => $ubicacion,
            'peso' => round($datos['bytes'] / 1024, 2),
            'usuario' => $usuario,
            'fecha' => (new DateTimeImmutable($datos['creado_en']))
                ->setTimezone(new \DateTimeZone(date_default_timezone_get()))->format('Y-m-d H:i:s'),
            'bd' => $alcance,
            'uid' => $datos['id'],
            'sha256' => $datos['sha256'],
        ]);
    }

    public static function resolverArchivo(string $ubicacion, string $uid, bool $manifiesto = false): string
    {
        if (!preg_match('/\A[a-f0-9]{32}\z/', $uid)
            || $ubicacion !== self::PREFIJO_CATALOGO . $uid . '/' . self::nombreSql($uid)) {
            throw new RuntimeException('La ubicación del respaldo no es válida.');
        }

        $archivo = $manifiesto ? 'manifest.json' : self::nombreSql($uid);
        $esperado = self::raiz() . DIRECTORY_SEPARATOR . $uid . DIRECTORY_SEPARATOR . $archivo;
        $ruta = realpath($esperado);
        if ($ruta === false || self::normalizarRuta($ruta) !== self::normalizarRuta($esperado) || !is_file($ruta)) {
            throw new RuntimeException('El archivo de respaldo no está disponible.');
        }
        return $ruta;
    }

    public static function nombreDescarga(array $respaldo): string
    {
        $alcance = match ($respaldo['tipo_bd']) {
            'negocio', 'seguridad' => $respaldo['tipo_bd'],
            'ambas' => 'negocio_y_seguridad',
            default => null,
        };
        $fechaCatalogo = (string) $respaldo['fecha_creacion'];
        $fecha = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $fechaCatalogo);
        if ($alcance === null || !$fecha || $fecha->format('Y-m-d H:i:s') !== $fechaCatalogo) {
            return self::nombreSql($respaldo['respaldo_uid']);
        }

        return 'respaldo_' . $alcance . '_completo_' . $fecha->format('Y-m-d_H-i-s') . '.sql';
    }

    public static function manifiestoParaDescarga(string $ruta, array $respaldo): string
    {
        $contenido = file_get_contents($ruta);
        $datos = $contenido === false ? null : json_decode($contenido, true);
        if (($datos['id'] ?? null) !== $respaldo['respaldo_uid']
            || ($datos['archivo'] ?? null) !== self::nombreSql($respaldo['respaldo_uid'])) {
            throw new RuntimeException('El manifiesto del respaldo no está disponible.');
        }

        $datos['archivo'] = self::nombreDescarga($respaldo);
        return json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
    }

    private static function nombreSql(string $uid): string
    {
        return 'respaldo_' . $uid . '.sql';
    }

    public static function raiz(): string
    {
        $configurada = env('NATYS_BACKUP_DIR');
        $esAbsoluta = str_starts_with($configurada, '/') || preg_match('~^[A-Za-z]:[\\\\/]~', $configurada);
        $ruta = $esAbsoluta ? realpath($configurada) : false;
        if ($ruta === false || !is_dir($ruta)) {
            throw new RuntimeException('Configure NATYS_BACKUP_DIR con una carpeta absoluta existente.');
        }

        $proyecto = dirname(__DIR__, 2);
        $raicesWeb = [$proyecto, $_SERVER['DOCUMENT_ROOT'] ?? ''];
        for ($dir = dirname($proyecto); $dir !== dirname($dir); $dir = dirname($dir)) {
            if (strtolower(basename($dir)) === 'htdocs') {
                $raicesWeb[] = $dir;
            }
        }
        foreach ($raicesWeb as $raizWeb) {
            $real = $raizWeb !== '' ? realpath($raizWeb) : false;
            if ($real !== false && str_starts_with(self::normalizarRuta($ruta) . '/', self::normalizarRuta($real) . '/')) {
                throw new RuntimeException('NATYS_BACKUP_DIR debe quedar fuera de la raíz web.');
            }
        }
        return $ruta;
    }

    private static function normalizarRuta(string $ruta): string
    {
        $normalizada = rtrim(str_replace('\\', '/', $ruta), '/');
        return PHP_OS_FAMILY === 'Windows' ? strtolower($normalizada) : $normalizada;
    }
}
