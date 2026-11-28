<?php

namespace App\Natys\Models\Backups;

use App\Natys\Models\RespaldoCompleto;
use DateTimeImmutable;
use PDO;
use RuntimeException;

final class RespaldoBinlog
{
    public function __construct(private PDO $conexion)
    {
    }

    public static function estado(PDO $conexion): array
    {
        if (env('NATYS_BINLOG_GENERACION') === '') {
            throw new RuntimeException('Configura NATYS_BINLOG_GENERACION para habilitar la cadena de respaldos.');
        }

        $estado = $conexion->query(
            'SELECT @@GLOBAL.log_bin AS activo, @@GLOBAL.binlog_format AS formato, @@GLOBAL.log_bin_basename AS ruta'
        )->fetch(PDO::FETCH_ASSOC);
        if ((int) $estado['activo'] !== 1 || $estado['formato'] !== 'ROW') {
            throw new RuntimeException('MariaDB necesita binlogs activos con formato ROW.');
        }

        $master = $conexion->query('SHOW MASTER STATUS')->fetch(PDO::FETCH_ASSOC);
        $bases = preg_split('/\s*,\s*/', trim($master['Binlog_Do_DB'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
        $esperadas = [DB_NAME_NEGOCIO, DB_NAME_SECURITY];
        sort($bases);
        sort($esperadas);
        if ($bases !== $esperadas || ($master['Binlog_Ignore_DB'] ?? '') !== '') {
            throw new RuntimeException('Configura binlog-do-db para las dos bases del sistema y elimina binlog-ignore-db.');
        }

        [$host] = natysMariaDbEndpoint(DB_HOST_SECURITY, DB_PORT_SECURITY);
        $directorio = dirname(str_replace('\\', '/', $estado['ruta']));
        if (!in_array($host, ['127.0.0.1', '::1'], true) || !is_dir($directorio)) {
            throw new RuntimeException('La captura de cambios requiere acceso local a la carpeta de binlogs de MariaDB.');
        }
        return ['activo' => $master['File'], 'posicion' => (int) $master['Position'], 'directorio' => $directorio];
    }

    public function generarCompleto(string $ruta): array
    {
        // El cliente de XAMPP 10.4.32 puede fallar al generar el ancla con --master-data.
        self::estado($this->conexion);
        $this->conexion->exec('FLUSH TABLES WITH READ LOCK');
        try {
            $estado = self::estado($this->conexion);
            RespaldoFull::generar('ambas', $ruta);
            return [
                'archivo' => $estado['activo'],
                'posicion' => $estado['posicion'],
                'generacion' => env('NATYS_BINLOG_GENERACION'),
            ];
        } finally {
            $this->conexion->exec('UNLOCK TABLES');
        }
    }

    public function generar(string $tipo, string $base, ?string $anterior, ?string $periodo = null): array
    {
        if (!in_array($tipo, ['incremental', 'diferencial'], true) || ($tipo === 'diferencial' && $anterior !== null)) {
            throw new RuntimeException('La estrategia o su respaldo anterior no son válidos.');
        }

        $raiz = RespaldoCompleto::raiz();
        $completo = self::leer($raiz, $base, false);
        $generacion = env('NATYS_BINLOG_GENERACION');
        if (($completo['binlog']['generacion'] ?? null) !== $generacion
            || $completo['bases'] !== [DB_NAME_NEGOCIO, DB_NAME_SECURITY]) {
            throw new RuntimeException('Genera un respaldo completo conjunto en la generación de binlogs activa.');
        }
        $desde = array_intersect_key($completo['binlog'], ['archivo' => true, 'posicion' => true]);
        if ($anterior !== null) {
            $previo = self::leer($raiz, $anterior, true);
            if ($previo['estrategia'] !== 'incremental' || $previo['base'] !== $base || $previo['generacion'] !== $generacion) {
                throw new RuntimeException('El respaldo anterior debe ser un incremental de esta misma cadena.');
            }
            $desde = $previo['hasta'];
        }

        $bloqueo = fopen($raiz . '/.binlogs.lock', 'c');
        if ($bloqueo === false) {
            throw new RuntimeException('No se pudo abrir el bloqueo de respaldos de cambios.');
        }
        try {
            if (!flock($bloqueo, LOCK_EX | LOCK_NB)) {
                throw new RuntimeException('Ya hay un respaldo de cambios en ejecución.');
            }

            $uid = $periodo === null
                ? bin2hex(random_bytes(16))
                : substr(hash('sha256', implode(':', ['natys', 'auto', $generacion, $base, $tipo, $periodo])), 0, 32);
            if ($periodo !== null && is_dir($raiz . '/cambios-' . $uid)) {
                $existente = self::leer($raiz, $uid, true);
                if ($existente['base'] !== $base || $existente['anterior'] !== $anterior
                    || $existente['estrategia'] !== $tipo || $existente['periodo'] !== $periodo) {
                    throw new RuntimeException('Ya existe una copia automática con metadatos incompatibles.');
                }
                return $existente;
            }

            $estado = self::estado($this->conexion);
            $this->conexion->exec('FLUSH BINARY LOGS');
            $tramos = $this->tramos($estado['directorio'], $desde, $estado['activo']);
            return $this->publicar($raiz, $uid, $tipo, $base, $anterior, $generacion, $desde, $tramos, $periodo);
        } finally {
            fclose($bloqueo);
        }
    }

    private function tramos(string $directorio, array $desde, string $ultimo): array
    {
        $lista = $this->conexion->query('SHOW BINARY LOGS')->fetchAll(PDO::FETCH_ASSOC);
        $nombres = array_column($lista, 'Log_name');
        $inicio = array_search($desde['archivo'], $nombres, true);
        $fin = array_search($ultimo, $nombres, true);
        if ($inicio === false || $fin === false || $inicio > $fin || $fin === count($lista) - 1) {
            throw new RuntimeException('Faltan binlogs de la cadena o el último archivo no se cerró. Genera una base nueva.');
        }

        $tramos = [];
        $secuencia = null;
        foreach (array_slice($lista, $inicio, $fin - $inicio + 1) as $fila) {
            $nombre = $fila['Log_name'];
            if (!preg_match('/\A([A-Za-z0-9_.-]+\.)(\d+)\z/', $nombre, $partes)
                || ($secuencia !== null && ($secuencia[0] !== $partes[1] || $secuencia[1] + 1 !== (int) $partes[2]))) {
                throw new RuntimeException('Los nombres de los binlogs no forman una secuencia continua.');
            }
            $secuencia = [$partes[1], (int) $partes[2]];
            $ruta = $directorio . '/' . $nombre;
            if (!is_readable($ruta) || filesize($ruta) !== (int) $fila['File_size']) {
                throw new RuntimeException('Un binlog cerrado no es accesible o no coincide con el tamaño informado por MariaDB.');
            }
            $tramos[] = ['archivo' => $nombre, 'ruta' => $ruta, 'posicion' => (int) $fila['File_size']];
        }
        if ($desde['posicion'] < 4 || $desde['posicion'] > $tramos[0]['posicion']) {
            throw new RuntimeException('La posición inicial del binlog no es válida.');
        }
        return $tramos;
    }

    private function publicar(string $raiz, string $uid, string $tipo, string $base, ?string $anterior, string $generacion, array $desde, array $tramos, ?string $periodo): array
    {
        $destino = $raiz . '/cambios-' . $uid;
        $temporal = $destino . '.' . bin2hex(random_bytes(8)) . '.tmp';
        $fecha = new DateTimeImmutable();
        $archivo = 'respaldo_negocio_y_seguridad_' . $tipo . '_' . $fecha->format('Y-m-d_H-i-s') . '.sql';
        if (!mkdir($temporal, 0700)) {
            throw new RuntimeException('No se pudo crear la carpeta temporal del respaldo de cambios.');
        }

        $ruta = $temporal . '/' . $archivo;
        $rutaJson = $temporal . '/manifest.json';
        try {
            $xampp = dirname(__DIR__, 5) . '/mysql/bin/mysqlbinlog.exe';
            $binario = PHP_OS_FAMILY === 'Windows' && is_file($xampp) ? $xampp : 'mysqlbinlog';
            $hasta = end($tramos);
            $proceso = proc_open([
                $binario, '--no-defaults', '--verify-binlog-checksum',
                '--start-position=' . $desde['posicion'], '--stop-position=' . $hasta['posicion'],
                ...array_column($tramos, 'ruta'),
            ], [
                0 => ['file', PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null', 'rb'],
                1 => ['file', $ruta, 'wb'],
                2 => ['pipe', 'w'],
            ], $pipes, null, null, ['bypass_shell' => true]);
            if (!is_resource($proceso)) {
                throw new RuntimeException('No se pudo iniciar mysqlbinlog.');
            }
            stream_get_contents($pipes[2]);
            fclose($pipes[2]);
            $salida = proc_close($proceso);
            $bytes = is_file($ruta) ? filesize($ruta) : false;
            $sha256 = $bytes ? hash_file('sha256', $ruta) : false;
            if ($salida !== 0 || !$sha256) {
                throw new RuntimeException('mysqlbinlog no pudo verificar y exportar el tramo.');
            }

            $manifiesto = [
                'version' => 1, 'id' => $uid, 'estrategia' => $tipo, 'base' => $base, 'anterior' => $anterior,
                'generacion' => $generacion, 'desde' => $desde,
                'hasta' => ['archivo' => $hasta['archivo'], 'posicion' => $hasta['posicion']],
                'creado_en' => $fecha->format(DATE_ATOM), 'archivo' => $archivo,
                'bytes' => $bytes, 'sha256' => $sha256,
            ];
            if ($periodo !== null) {
                $manifiesto['periodo'] = $periodo;
            }
            $json = json_encode($manifiesto, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
            if (file_put_contents($rutaJson, $json) !== strlen($json) || !rename($temporal, $destino)) {
                throw new RuntimeException('No se pudo publicar el respaldo de cambios.');
            }
            return $manifiesto;
        } finally {
            if (is_dir($temporal)) {
                foreach ([$ruta, $rutaJson] as $pendiente) {
                    if (is_file($pendiente)) {
                        unlink($pendiente);
                    }
                }
                rmdir($temporal);
            }
        }
    }

    public static function verificarCadena(string $base, ?string $ultimo = null, ?string $raiz = null): array
    {
        $raiz ??= RespaldoCompleto::raiz();
        $completo = self::leer($raiz, $base, false);
        if ($ultimo === null) {
            return [$completo['ruta_sql']];
        }
        if (!isset($completo['binlog'])) {
            throw new RuntimeException('Este completo se creó sin coordenadas del binlog.');
        }

        $cadena = [];
        $id = $ultimo;
        while ($id !== null) {
            $cambio = self::leer($raiz, $id, true);
            if (isset($cadena[$id]) || $cambio['base'] !== $base
                || $cambio['generacion'] !== $completo['binlog']['generacion']
                || ($cambio['estrategia'] === 'diferencial' && $id !== $ultimo)) {
                throw new RuntimeException('La cadena mezcla respaldos incompatibles.');
            }
            $cadena[$id] = $cambio;
            $id = $cambio['anterior'];
        }

        $archivos = [$completo['ruta_sql']];
        $esperado = array_intersect_key($completo['binlog'], ['archivo' => true, 'posicion' => true]);
        foreach (array_reverse($cadena) as $cambio) {
            if ($esperado !== $cambio['desde']) {
                throw new RuntimeException('Hay una discontinuidad entre los respaldos.');
            }
            $archivos[] = $cambio['ruta_sql'];
            $esperado = $cambio['hasta'];
        }
        return $archivos;
    }

    public static function listar(): array
    {
        $raiz = RespaldoCompleto::raiz();
        $copias = [];
        foreach (glob($raiz . '/cambios-*', GLOB_ONLYDIR) ?: [] as $directorio) {
            if (!preg_match('/\Acambios-([a-f0-9]{32})\z/', basename($directorio), $partes)) {
                continue;
            }
            try {
                $copias[] = self::leer($raiz, $partes[1], true, false);
            } catch (RuntimeException $e) {
                error_log('Respaldo de cambios ' . $partes[1] . ': ' . $e->getMessage());
            }
        }
        usort($copias, static fn (array $a, array $b): int => strcmp($b['creado_en'], $a['creado_en']));
        return $copias;
    }

    public static function descarga(string $id, bool $manifiesto): array
    {
        $copia = self::leer(RespaldoCompleto::raiz(), $id, true);
        return $manifiesto
            ? [dirname($copia['ruta_sql']) . '/manifest.json', pathinfo($copia['archivo'], PATHINFO_FILENAME) . '.manifest.json']
            : [$copia['ruta_sql'], $copia['archivo']];
    }

    public static function verificarArchivo(string $raiz, string $id, bool $cambio, bool $verificarHash = true): array
    {
        return self::leer($raiz, $id, $cambio, $verificarHash);
    }

    private static function leer(string $raiz, string $id, bool $cambio, bool $verificarHash = true): array
    {
        if (!preg_match('/\A[a-f0-9]{32}\z/', $id)) {
            throw new RuntimeException('El ID de respaldo no es válido.');
        }

        $directorio = $raiz . '/' . ($cambio ? 'cambios-' : '') . $id;
        $rutaJson = $directorio . '/manifest.json';
        $datos = is_readable($rutaJson) ? json_decode(file_get_contents($rutaJson), true) : null;
        $tipos = $cambio ? ['incremental', 'diferencial'] : ['full'];
        if (($datos['id'] ?? null) !== $id || !in_array($datos['estrategia'] ?? null, $tipos, true)
            || !is_string($datos['creado_en'] ?? null)) {
            throw new RuntimeException('El manifiesto de la cadena no está disponible.');
        }
        $nombre = $datos['archivo'] ?? '';
        $esNombreValido = $cambio
            ? is_string($nombre) && preg_match('/\Arespaldo_negocio_y_seguridad_' . $datos['estrategia'] . '_\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}\.sql\z/', $nombre)
            : $nombre === 'respaldo_' . $id . '.sql';
        if (!$esNombreValido) {
            throw new RuntimeException('El manifiesto contiene un nombre de archivo inválido.');
        }
        $ruta = $directorio . '/' . $nombre;
        if (!is_readable($ruta)
            || filesize($ruta) !== ($datos['bytes'] ?? null)
            || ($verificarHash && hash_file('sha256', $ruta) !== ($datos['sha256'] ?? null))) {
            throw new RuntimeException('El SQL de la cadena no coincide con el manifiesto.');
        }
        $datos['ruta_sql'] = $ruta;
        return $datos;
    }
}
