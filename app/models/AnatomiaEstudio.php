<?php

namespace App\Natys\Models;

use InvalidArgumentException;
use PDO;

final class AnatomiaEstudio
{
    public static function leer(PDO $db, int $id, bool $bloquear = false): array
    {
        $consulta = $db->prepare('SELECT h.id_hallazgo, a.nombre AS estructura, h.lateralidad, h.descripcion,
                m.id_medicion, m.nombre, m.valor, m.unidad
            FROM hallazgos_estudio h JOIN estructuras_anatomicas a ON a.id_estructura = h.id_estructura
            LEFT JOIN mediciones_hallazgo m ON m.id_hallazgo = h.id_hallazgo
            WHERE h.id_estudio = ? ORDER BY h.id_hallazgo, m.id_medicion' . ($bloquear && $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : ''));
        $consulta->execute([$id]);
        $grupos = [];
        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $clave = $fila['id_hallazgo'];
            $grupos[$clave] ??= array_intersect_key($fila, array_flip(['id_hallazgo','estructura','lateralidad','descripcion'])) + ['medidas' => []];
            if ($fila['id_medicion'] !== null) {
                $grupos[$clave]['medidas'][] = array_intersect_key($fila, array_flip(['id_medicion','nombre','valor','unidad']));
            }
        }
        return array_values($grupos);
    }

    private static function texto($valor, int $limite, string $campo): string
    {
        if (!is_scalar($valor) && $valor !== null) throw new InvalidArgumentException("Revisa el campo $campo.");
        $texto = trim((string) $valor);
        if (mb_strlen($texto) > $limite) throw new InvalidArgumentException("$campo supera los $limite caracteres.");
        return $texto;
    }

    private static function decimal($valor): ?string
    {
        $valor = str_replace(',', '.', self::texto($valor, 32, 'Medida'));
        if ($valor === '') return null;
        if (!preg_match('/^\d{1,9}(?:\.\d{1,3})?$/D', $valor)) {
            throw new InvalidArgumentException('Ingresa una medida igual o mayor que cero, con hasta tres decimales.');
        }
        return $valor;
    }

    // Dentro de la transacción del estudio. Solo se editan los IDs enviados y pertenecientes a este estudio.
    public static function guardar(PDO $db, int $id, string $json, ?string $revision): void
    {
        $grupos = json_decode($json, true, 12);
        if (!is_array($grupos) || !array_is_list($grupos)) throw new InvalidArgumentException('La plantilla anatómica es inválida.');
        $actual = self::leer($db, $id, true);
        if ($revision !== null && !hash_equals(hash('sha256', json_encode($actual, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)), $revision)) {
            throw new InvalidArgumentException('Las medidas cambiaron desde que abriste el estudio. Vuelve a abrirlo para editarlas.');
        }
        $previos = array_column($actual, null, 'id_hallazgo');
        $estructura = $db->prepare('SELECT id_estructura FROM estructuras_anatomicas WHERE nombre = ?');
        foreach ($grupos as $grupo) {
            if (!is_array($grupo) || !isset($grupo['estructura'], $grupo['medidas']) || !is_array($grupo['medidas']) || !array_is_list($grupo['medidas'])) {
                throw new InvalidArgumentException('Actualiza la página de Estudios y abre la plantilla ginecológica.');
            }
            $hallazgo = $grupo['id_hallazgo'] ?? null;
            if ($hallazgo !== null && (!is_scalar($hallazgo) || !isset($previos[$hallazgo]))) throw new InvalidArgumentException('El hallazgo ya no pertenece a este estudio.');
            $anterior = $previos[$hallazgo] ?? [];
            $descripcion = self::texto($grupo['descripcion'] ?? '', 16000, 'Referencia');
            $medidasPrevias = array_column($anterior['medidas'] ?? [], null, 'id_medicion');
            $medidas = [];
            foreach ($grupo['medidas'] as $medida) {
                if (!is_array($medida)) throw new InvalidArgumentException('Medida anatómica inválida.');
                $medicion = $medida['id_medicion'] ?? null;
                if ($medicion !== null && (!is_scalar($medicion) || !isset($medidasPrevias[$medicion]))) throw new InvalidArgumentException('La medida ya no pertenece al hallazgo.');
                $valor = self::decimal($medida['valor'] ?? null);
                if ($valor === null && $medicion === null) continue;
                $nombre = self::texto($medida['nombre'] ?? '', 100, 'Nombre de la medida');
                $unidad = $medidasPrevias[$medicion]['unidad'] ?? 'cm';
                if ($nombre === '') throw new InvalidArgumentException('Indica el nombre de la medida.');
                $medidas[] = compact('medicion', 'valor', 'nombre', 'unidad');
            }
            if ($hallazgo === null) {
                if ($descripcion === '' && !$medidas) continue;
                $estructura->execute([self::texto($grupo['estructura'], 150, 'Estructura')]);
                $estructuraId = $estructura->fetchColumn();
                if (!$estructuraId) throw new InvalidArgumentException('La estructura anatómica no está en el catálogo. Revisa la migración 12 de Estudios.');
                $lado = $grupo['lateralidad'] ?? 'no_aplica';
                if (!in_array($lado, ['no_aplica','derecha','izquierda','bilateral','no_especificada'], true)) throw new InvalidArgumentException('Lateralidad inválida.');
                $db->prepare('INSERT INTO hallazgos_estudio (id_estudio, id_estructura, lateralidad, descripcion) VALUES (?, ?, ?, ?)')->execute([$id, $estructuraId, $lado, $descripcion]);
                $hallazgo = (int) $db->lastInsertId();
            } else {
                $db->prepare('UPDATE hallazgos_estudio SET descripcion = ? WHERE id_hallazgo = ? AND id_estudio = ?')->execute([$descripcion, $hallazgo, $id]);
            }
            foreach ($medidas as $m) {
                if ($m['medicion'] === null) {
                    $db->prepare('INSERT INTO mediciones_hallazgo (id_hallazgo, nombre, valor, unidad) VALUES (?, ?, ?, ?)')->execute([$hallazgo, $m['nombre'], $m['valor'], $m['unidad']]);
                } elseif ($m['valor'] === null) {
                    $db->prepare('DELETE FROM mediciones_hallazgo WHERE id_medicion = ? AND id_hallazgo = ?')->execute([$m['medicion'], $hallazgo]);
                } else {
                    $db->prepare('UPDATE mediciones_hallazgo SET nombre = ?, valor = ? WHERE id_medicion = ? AND id_hallazgo = ?')->execute([$m['nombre'], $m['valor'], $m['medicion'], $hallazgo]);
                }
            }
            if ($descripcion === '') {
                $db->prepare('DELETE FROM hallazgos_estudio WHERE id_hallazgo = ? AND id_estudio = ? AND NOT EXISTS (SELECT 1 FROM mediciones_hallazgo WHERE id_hallazgo = ?)')->execute([$hallazgo, $id, $hallazgo]);
            }
        }
    }
}
