<?php

namespace App\Natys\Models;

use PDO;
use PDOException;

/** Consultas de solo lectura para los listados clínicos. */
abstract class ListadoClinico extends Conexion
{
    protected const TAMANO_PAGINA = 10;

    public function __construct()
    {
        // Cada listado abre únicamente el esquema que necesita.
    }

    abstract protected function conexion(): PDO;

    /** @return array<string, array{select: string, from: string, order: string, active?: string}> */
    abstract protected function consultas(): array;

    public function manejarAccion($action, $datos = null): array
    {
        if ($action !== 'consultar' || !is_array($datos)) {
            return ['status' => false, 'msj' => 'Acción inválida.', 'data' => []];
        }

        $modulo = $datos['modulo'] ?? null;
        $consulta = is_string($modulo) ? ($this->consultas()[$modulo] ?? null) : null;
        if ($consulta === null) {
            return ['status' => false, 'msj' => 'Módulo no disponible.', 'data' => []];
        }

        $pagina = filter_var($datos['pagina'] ?? 1, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]) ?: 1;
        $filtro = $datos['filtro'] ?? 'activos';
        if (!in_array($filtro, ['activos', 'inactivos', 'todos'], true)) {
            $filtro = 'activos';
        }
        $filtrable = isset($consulta['active']);
        $condicion = $filtrable && $filtro !== 'todos'
            ? ' WHERE ' . $consulta['active'] . ' = :activo'
            : '';

        try {
            $conexion = $this->conexion();
            $totalConsulta = $conexion->prepare('SELECT COUNT(*) ' . $consulta['from'] . $condicion);
            if ($condicion !== '') {
                $totalConsulta->bindValue(':activo', $filtro === 'activos' ? 1 : 0, PDO::PARAM_INT);
            }
            $totalConsulta->execute();
            $total = (int) $totalConsulta->fetchColumn();
            $paginas = max(1, (int) ceil($total / self::TAMANO_PAGINA));
            $pagina = min($pagina, $paginas);

            $sentencia = $conexion->prepare(
                'SELECT ' . $consulta['select'] . ' ' . $consulta['from'] . $condicion
                . ' ORDER BY ' . $consulta['order'] . ' LIMIT :limite OFFSET :desplazamiento'
            );
            if ($condicion !== '') {
                $sentencia->bindValue(':activo', $filtro === 'activos' ? 1 : 0, PDO::PARAM_INT);
            }
            $sentencia->bindValue(':limite', self::TAMANO_PAGINA, PDO::PARAM_INT);
            $sentencia->bindValue(':desplazamiento', ($pagina - 1) * self::TAMANO_PAGINA, PDO::PARAM_INT);
            $sentencia->execute();

            return [
                'status' => true,
                'data' => $sentencia->fetchAll(PDO::FETCH_NUM),
                'total' => $total,
                'pagina' => $pagina,
                'paginas' => $paginas,
                'tamano_pagina' => self::TAMANO_PAGINA,
                'filtro' => $filtrable ? $filtro : null,
                'filtrable' => $filtrable,
            ];
        } catch (PDOException $e) {
            return $this->errorConsulta($e);
        }
    }
}
