<?php
namespace App\Natys\utils;

/** Prepara únicamente la presentación del ecosonograma, sin modificar la historia. */
final class AnatomiaInforme
{
    public const SECCIONES = [
        'vejiga' => 'Vejiga', 'utero' => 'Útero', 'ovario_derecho' => 'Ovario derecho',
        'ovario_izquierdo' => 'Ovario izquierdo', 'fondo_saco' => 'Fondo de saco',
    ];

    private static function clave(string $texto): string
    {
        $texto = strtr(mb_strtolower(trim($texto)), ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u']);
        return trim(preg_replace('/\s+/u', ' ', $texto), " .,:;");
    }

    private static function organo(string $nombre, string $lado = 'no_aplica'): string
    {
        $clave = self::clave($nombre);
        if ($clave === 'ovario' && in_array($lado, ['derecha','izquierda'], true)) {
            return $lado === 'derecha' ? 'Ovario derecho' : 'Ovario izquierdo';
        }
        $nombre = match ($clave) {
            'utero' => 'Útero', 'cuello', 'cervix', 'cuello uterino' => 'Cuello uterino',
            'endometrio' => 'Endometrio',
            default => $nombre,
        };
        foreach (self::SECCIONES as $titulo) {
            if (self::clave($titulo) === $clave) $nombre = $titulo;
        }
        return $lado === 'no_aplica' ? $nombre : $nombre . ' · ' . str_replace('_', ' ', $lado);
    }

    private static function grupo(string $organo): string
    {
        return in_array($organo, ['Endometrio', 'Cuello uterino'], true) ? 'Útero' : $organo;
    }

    /** En notas antiguas, separar solo órganos nombrados al comienzo de una cláusula. */
    private static function observaciones(string $texto): array
    {
        $notas = [];
        $oraciones = preg_split('/(?<=\.)\s+|\R+/u', trim($texto), -1, PREG_SPLIT_NO_EMPTY);
        foreach ($oraciones as $oracion) {
            // Una continuación como «No se descarta…» depende de su contexto.
            // Si no está rotulada y no es una observación independiente, conservar la nota íntegra.
            if (!preg_match('/^(?:ovario (?:derecho|izquierdo)|[úu]tero|vejiga|cuello|endometrio|fondo de saco)\b/iu', $oracion)
                && !preg_match('/^(?:observaciones?\s*:|varicocele p[ée]lvico[.]?$)/iu', $oracion)) {
                return ['Observaciones' => [trim($texto)]];
            }
            $partes = preg_match('/^ovario (derecho|izquierdo)\b/iu', $oracion)
                ? preg_split('/,\s+(?=ovario (?:izquierdo|derecho)\b)/iu', $oracion) : [$oracion];
            foreach ($partes as $parte) {
                if (preg_match('/^(ovario (?:derecho|izquierdo)|[úu]tero|vejiga|cuello(?: uterino)?|endometrio|fondo de saco)\b\s*:?\s*(.+)$/iu', $parte, $m)) {
                    $organo = self::organo($m[1]);
                    $grupo = self::grupo($organo);
                    $notas[$grupo][] = $grupo === $organo ? trim($m[2]) : $organo . ': ' . trim($m[2]);
                } else {
                    $notas['Observaciones'][] = $parte;
                }
            }
        }
        return $notas;
    }

    public static function bloques(array $estudio, array $secciones): array
    {
        $notas = self::observaciones((string) ($estudio['observaciones'] ?? ''));
        foreach ($secciones as $titulo => $descripciones) {
            foreach ($descripciones as $descripcion) $notas[$titulo][] = $descripcion;
        }
        $hallazgos = [];
        foreach ($estudio['hallazgos'] ?? [] as $h) {
            $organo = self::organo($h['nombre'], $h['lateralidad']);
            $hallazgos[self::grupo($organo)][] = [$organo, $h];
        }
        $orden = array_unique(array_merge(array_values(self::SECCIONES), array_keys($hallazgos), array_keys($notas)));
        $bloques = [];
        foreach ($orden as $titulo) {
            $frases = $notas[$titulo] ?? [];
            $principales = [];
            foreach ($hallazgos[$titulo] ?? [] as [$organo, $h]) {
                $descripcion = trim($h['descripcion']);
                if ($organo === $titulo) {
                    $principales[] = $h;
                    continue;
                }
                $prefijo = $organo . ': ';
                if ($descripcion !== '') {
                    $buscado = self::clave($organo . ' ' . $descripcion);
                    $existe = false;
                    foreach ($frases as $frase) {
                        foreach (preg_split('/[,.;]\s*/u', str_replace(':', ' ', $frase)) as $clausula) {
                            if (self::clave($clausula) === $buscado) $existe = true;
                        }
                    }
                    if (!$existe) $frases[] = $prefijo . $descripcion;
                }
                foreach ($h['mediciones'] ?? [] as $m) {
                    $frases[] = $prefijo . $m['nombre'] . ' ' . self::valorMedida($m);
                }
            }
            // Cada hallazgo conserva sus propias medidas, incluso con varias lesiones del mismo órgano.
            foreach ($principales ?: [['descripcion'=>'', 'mediciones'=>[]]] as $h) {
                $frases[] = trim($h['descripcion']);
                $unicas = [];
                foreach (array_filter($frases, 'strlen') as $frase) $unicas[self::clave($frase)] = $frase;
                $medidas = self::medidas($h['mediciones'] ?? []);
                if ($unicas || $medidas) $bloques[] = ['titulo'=>$titulo,'descripcion'=>implode(' ', $unicas),'medidas'=>$medidas];
                $frases = [];
            }
        }
        return $bloques;
    }

    private static function valorMedida(array $m): string
    {
        $v = (string) $m['valor'];
        if (str_contains($v, '.')) $v = rtrim(rtrim($v, '0'), '.');
        return str_replace('.', ',', $v) . ' ' . $m['unidad'];
    }

    private static function medidas(array $mediciones): array
    {
        $lineas = [];
        $dimensiones = [];
        $numeradas = [];
        $ejes = ['longitudinal'=>'Long.', 'longitud uterina'=>'Long.', 'transverso'=>'Transv.',
            'transverso uterino'=>'Transv.', 'anteroposterior'=>'AP', 'ap uterino'=>'AP'];
        foreach ($mediciones as $m) {
            $valor = self::valorMedida($m);
            $nombre = self::clave($m['nombre']);
            if (isset($ejes[$nombre])) $dimensiones[$ejes[$nombre]][] = $valor;
            elseif (preg_match('/^medida ([1-9]\d*)$/D', $nombre, $match)) $numeradas[(int)$match[1]][] = $valor;
            else $lineas[] = $m['nombre'] . ': ' . $valor;
        }
        $ejesRotulados = [];
        foreach (['Long.', 'Transv.', 'AP'] as $eje) {
            foreach ($dimensiones[$eje] ?? [] as $valor) $ejesRotulados[] = $eje . ': ' . $valor;
        }
        if ($ejesRotulados) $lineas[] = implode(' × ', $ejesRotulados);
        if ($numeradas) {
            ksort($numeradas);
            if (array_keys($numeradas) === range(1, count($numeradas)) && max(array_map('count', $numeradas)) === 1) {
                $lineas[] = implode(' × ', array_column($numeradas, 0));
            } else {
                foreach ($numeradas as $n => $valores) foreach ($valores as $valor) $lineas[] = "Medida $n: $valor";
            }
        }
        return $lineas;
    }
}
