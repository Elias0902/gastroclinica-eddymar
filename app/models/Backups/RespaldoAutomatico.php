<?php

namespace App\Natys\Models\Backups;

use App\Natys\Models\RespaldoCompleto;
use DateTimeImmutable;
use PDO;
use RuntimeException;

final class RespaldoAutomatico
{
    public function __construct(private PDO $conexion, private int $usuario)
    {
    }

    public static function ultimoEstado(): ?array
    {
        $ruta = RespaldoCompleto::raiz() . '/.automaticos-estado.json';
        if (!is_readable($ruta)) {
            return null;
        }
        $contenido = file_get_contents($ruta);
        $estado = $contenido === false ? null : json_decode($contenido, true);
        return is_array($estado) && is_string($estado['fecha'] ?? null) ? $estado : null;
    }

    public function ejecutar(DateTimeImmutable $ahora): array
    {
        $raiz = RespaldoCompleto::raiz();
        $lock = fopen($raiz . '/.automaticos.lock', 'c');
        if ($lock === false) {
            throw new RuntimeException('No se pudo abrir el bloqueo de los respaldos automáticos.');
        }
        try {
            if (!flock($lock, LOCK_EX | LOCK_NB)) {
                return ['estado' => 'en_curso'];
            }
            $resultado = ['estado' => 'ok', 'fecha' => $ahora->format(DATE_ATOM)];
            try {
                [$creados, $puntos, $archivos] = $this->procesar($raiz, $ahora);
                $resultado['creados'] = $creados;
                $resultado['puntos'] = $puntos;
            } catch (\Throwable $e) {
                $resultado['estado'] = 'error';
                $resultado['mensaje'] = $e->getMessage();
                $this->guardarEstado($raiz, $resultado);
                throw $e;
            }

            $errores = [];
            if (env('NATYS_BACKUP_PROYECTO') === '1') {
                try {
                    $resultado['proyecto'] = [
                        'estado' => 'verificado', 'copiados' => ReplicaLocalRespaldos::sincronizarProyecto($raiz),
                    ];
                } catch (\Throwable $e) {
                    $errores[] = 'Copia dentro del proyecto. ' . $e->getMessage();
                    $resultado['proyecto'] = ['estado' => 'error'];
                }
            }
            try {
                $resultado['replicados'] = ReplicaLocalRespaldos::sincronizar($raiz);
            } catch (\Throwable $e) {
                $errores[] = $e->getMessage();
                $resultado['replica'] = 'error';
            }
            try {
                $resultado['inmutable'] = RespaldoInmutable::sincronizar($raiz, $puntos['completo'], $archivos, $ahora);
            } catch (\Throwable $e) {
                $errores[] = $e->getMessage();
                $resultado['inmutable'] = ['estado' => 'error'];
            }
            if ($errores) {
                $resultado['estado'] = 'error';
                $resultado['mensaje'] = implode(' ', $errores);
            }
            $this->guardarEstado($raiz, $resultado);
            if ($errores) {
                throw new RuntimeException($resultado['mensaje']);
            }
            return $resultado;
        } finally {
            fclose($lock);
        }
    }

    private function procesar(string $raiz, DateTimeImmutable $ahora): array
    {
        RespaldoBinlog::estado($this->conexion);
        $generacion = env('NATYS_BINLOG_GENERACION');
        $semana = $ahora->modify('monday this week')->setTime(2, 0);
        if ($semana > $ahora) {
            $semana = $semana->modify('-7 days');
        }
        $dia = $ahora->setTime(2, 15);
        if ($dia > $ahora) {
            $dia = $dia->modify('-1 day');
        }

        $periodos = ['incremental' => $ahora->format('Y-m-d_H') . '-00'];
        if ($dia >= $semana) {
            $periodos['diferencial'] = $dia->format('Y-m-d_H-i');
        }

        $base = substr(hash('sha256', 'natys:auto:full:' . $generacion . ':' . $semana->format('Y-m-d')), 0, 32);
        $creados = [];
        $consulta = $this->conexion->prepare('SELECT 1 FROM respaldos WHERE respaldo_uid = :uid');
        $consulta->execute(['uid' => $base]);
        $registrado = (bool) $consulta->fetchColumn();
        $consulta->closeCursor();
        if ($registrado && !is_file($raiz . '/' . $base . '/manifest.json')) {
            throw new RuntimeException('Falta el completo de esta semana en disco. Recupera su carpeta antes de continuar la cadena.');
        }
        if (!$registrado) {
            $this->comprobarEspacio($raiz);
            (new RespaldoCompleto($this->conexion))->generar('ambas', $this->usuario, $base);
            $creados['completo'] = $base;
        }

        $anteriores = [];
        foreach (RespaldoBinlog::listar() as $copia) {
            if (($copia['base'] ?? null) === $base && isset($copia['periodo'])) {
                $anteriores[$copia['estrategia']][$copia['periodo']] = $copia['id'];
            }
        }
        $servicio = new RespaldoBinlog($this->conexion);
        $puntos = ['completo' => $base];
        $archivos = [];
        foreach ($periodos as $tipo => $periodo) {
            $uid = $anteriores[$tipo][$periodo] ?? null;
            if ($uid === null) {
                $this->comprobarEspacio($raiz);
                $incrementales = $tipo === 'incremental' ? ($anteriores['incremental'] ?? []) : [];
                $incrementales = array_filter($incrementales, static fn (string $fecha): bool => $fecha < $periodo, ARRAY_FILTER_USE_KEY);
                krsort($incrementales, SORT_STRING);
                $anterior = $incrementales ? reset($incrementales) : null;
                $copia = $servicio->generar($tipo, $base, $anterior, $periodo);
                $uid = $creados[$tipo] = $copia['id'];
            }
            $puntos[$tipo] = $uid;
            $archivos = array_merge($archivos, RespaldoBinlog::verificarCadena($base, $uid));
        }
        return [$creados, $puntos, array_unique($archivos)];
    }

    private function comprobarEspacio(string $raiz): void
    {
        $libre = disk_free_space($raiz);
        if ($libre === false || $libre < 512 * 1024 * 1024) {
            throw new RuntimeException('El destino de respaldos tiene menos de 512 MB libres.');
        }
    }

    private function guardarEstado(string $raiz, array $resultado): void
    {
        $json = json_encode($resultado, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n";
        $ruta = $raiz . '/.automaticos-estado.json';
        $temporal = $ruta . '.tmp';
        if (file_put_contents($temporal, $json) !== strlen($json) || !rename($temporal, $ruta)) {
            throw new RuntimeException('No se pudo publicar el estado de los respaldos automáticos.');
        }
    }
}
