<?php
namespace App\Natys\utils;

/** Contenido editable de cada versión, conservado en secciones_informe. */
final class ContenidoInforme
{
    public const MEDICIONES = '__mediciones_referencia_v1';
    public const SECCIONES = [
        'resumen_clinico' => 'Resumen clínico de la atención',
        'vejiga' => 'Vejiga', 'utero' => 'Útero, endometrio y cuello',
        'ovario_derecho' => 'Ovario derecho', 'ovario_izquierdo' => 'Ovario izquierdo',
        'fondo_saco' => 'Fondo de saco', 'colposcopia' => 'Colposcopia, cérvix y pruebas',
        'vagina_vulva' => 'Vagina, vulva y zona perianal',
        'muestras' => 'Citología, biopsia y resultados pendientes',
        'citologia' => 'Citología',
        'mamario' => 'Ecosonograma mamario',
        'transvaginal_conclusion' => 'Ecosonograma transvaginal · conclusión',
        'colposcopia_estado' => 'Colposcopia · estado',
        'colposcopia_motivo' => 'Colposcopia · hallazgo y motivo',
        'otros_hallazgos' => 'Otros hallazgos y estudios solicitados',
    ];

    public static function mediciones(?string $json): array
    {
        if (trim($json ?? '') === '') return [];
        try { $filas = json_decode($json, true, 32, JSON_THROW_ON_ERROR); }
        catch (\JsonException $e) { throw new \InvalidArgumentException('Las mediciones tienen un formato inválido.'); }
        if (!is_array($filas) || !array_is_list($filas) || count($filas) > 60) throw new \InvalidArgumentException('Máximo 60 mediciones por informe.');
        $resultado = [];
        foreach ($filas as $fila) {
            if (!is_array($fila)) throw new \InvalidArgumentException('Medición inválida.');
            $m = [];
            foreach (['nombre','unidad','referencia'] as $campo) {
                if (isset($fila[$campo]) && !is_scalar($fila[$campo])) throw new \InvalidArgumentException('Medición inválida.');
                $m[$campo] = trim((string) ($fila[$campo] ?? ''));
                if (mb_strlen($m[$campo]) > 180) throw new \InvalidArgumentException('El texto de la medición es demasiado largo.');
            }
            if ($m['nombre'] === '' || $m['unidad'] === '') throw new \InvalidArgumentException('Indica nombre y unidad de cada medición.');
            foreach (['valor','minimo','maximo'] as $campo) {
                $v = $fila[$campo] ?? null;
                if ($v === '' || $v === null) { $m[$campo] = null; continue; }
                if (!is_scalar($v) || !is_numeric($v) || !is_finite((float) $v)) throw new \InvalidArgumentException('Valor numérico inválido en la medición.');
                $m[$campo] = (float) $v;
            }
            if ($m['valor'] === null) throw new \InvalidArgumentException('Falta el valor de una medición.');
            if ($m['minimo'] !== null && $m['maximo'] !== null && $m['minimo'] > $m['maximo']) throw new \InvalidArgumentException('El mínimo no puede superar el máximo.');
            $resultado[] = $m;
        }
        return $resultado;
    }

    public static function estado(array $m): string
    {
        if (isset($m['minimo']) && $m['valor'] < $m['minimo']) return 'Bajo';
        if (isset($m['maximo']) && $m['valor'] > $m['maximo']) return 'Alto';
        return isset($m['minimo'], $m['maximo']) ? 'En rango' : 'Sin referencia completa';
    }
}
