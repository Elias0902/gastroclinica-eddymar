<?php
/**
 * ReporteIA
 * -----------------------------------------------------------------
 * Genera un PDF profesional a partir del bloque "REPORTE" que devuelve
 * el asistente IA (Python + Gemini). El JSON viene en UNA sola linea:
 *
 *   {
 *     "titulo":  "...",
 *     "columnas": ["A", "B"],
 *     "filas":   [["v1", "v2"], ...],
 *     "totales": {"Monto total": "1.000,00"},
 *     "notas":   ["nota 1", ...]
 *   }
 *
 * Guarda el archivo en storage/reportes/ y devuelve el nombre del archivo.
 */

require_once __DIR__ . '/PDFTemplate.php';

class ReporteIA {

    /**
     * Genera el PDF a partir de $datos (array ya decodificado del bloque REPORTE).
     * @param array  $datos   Estructura descrita arriba.
     * @param string $destino Ruta completa donde guardar el PDF (debe existir el dir).
     * @return bool  true si se generó correctamente.
     */
    public static function generar(array $datos, string $destino): bool {
        try {
            if (!is_dir(dirname($destino))) {
                if (!mkdir(dirname($destino), 0777, true) && !is_dir(dirname($destino))) return false;
            }

            $titulo    = trim((string)($datos['titulo']  ?? 'Reporte del Asistente'));
            $columnas  = array_values((array)($datos['columnas'] ?? []));
            $filas     = (array)($datos['filas'] ?? []);
            $totales   = (array)($datos['totales'] ?? []);
            $notas     = (array)($datos['notas'] ?? []);

            if (empty($columnas)) {
                $columnas = !empty($filas) && is_array($filas[0])
                    ? array_keys($filas[0])
                    : ['Detalle'];
            }

            $pdf = new \PDFTemplate();
            $pdf->AliasNbPages();
            $pdf->setTitulo($titulo);
            $pdf->setSubtitulo(
                'Generado por Natys Asistente (IA) — ' . date('d/m/Y H:i')
            );
            $pdf->AddPage();

            self::dibujarTabla($pdf, $columnas, $filas);

            if (!empty($totales)) {
                $pdf->ResumenEstadistico('Totales', array_map('strval', $totales));
            }

            if (!empty($notas)) {
                $pdf->Seccion('Notas');
                foreach ($notas as $nota) {
                    $pdf->Nota('• ' . (string)$nota);
                }
            }

            $pdf->Output('F', $destino);
            return is_file($destino);
        } catch (\Throwable $e) {
            error_log('ReporteIA::generar -> ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Dibuja una tabla con manejo de salto de página. Hasta 8 columnas.
     */
    private static function dibujarTabla(\PDFTemplate $pdf, array $columnas, array $filas) {
        $nCol = count($columnas);
        if ($nCol <= 0) return;
        if ($nCol > 8) {
            $columnas = array_slice($columnas, 0, 8);
            $filas = array_map(function ($fila) {
                return array_slice(array_values((array)$fila), 0, 8);
            }, $filas);
            $nCol = 8;
        }

        $margen   = 15;
        $anchoLibre = $pdf->GetPageWidth() - ($margen * 2);
        $anchoCol = $anchoLibre / $nCol;

        $altoCelda = 7;
        $filaActual = 0;

        $encabezado = function () use ($pdf, $columnas, $anchoCol) {
            if ($pdf->GetY() > 250) $pdf->AddPage();
            $pdf->SetFillColor(...\PDFTemplate::COLOR_PRIMARY);
            $pdf->SetTextColor(...\PDFTemplate::COLOR_WHITE);
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetDrawColor(210);
            $x = $pdf->GetX();
            foreach ($columnas as $i => $cab) {
                $pdf->Cell($anchoCol, 9, self::enc(self::tema($cab)), 1, 0, 'C', true);
                $pdf->SetX($x + ($anchoCol * ($i + 1)));
            }
            $pdf->Ln();
        };

        $encabezado();

        $pdf->SetTextColor(...\PDFTemplate::COLOR_DARK);
        $pdf->SetFont('Arial', '', 8);
        $alterna = false;
        foreach ($filas as $fila) {
            $valores = array_values((array)$fila);
            // Alto estimado de la fila en funcion del texto mas largo
            $altoFila = $altoCelda;
            foreach ($valores as $v) {
                $anchoTxt = $pdf->GetStringWidth(self::enc(self::texto($v)));
                $lineas = max(1, (int)ceil($anchoTxt / max($anchoCol - 2, 1)));
                $altoCandidato = min($lineas, 5) * $altoCelda;
                if ($altoCandidato > $altoFila) $altoFila = $altoCandidato;
            }
            if ($pdf->GetY() + $altoFila > 270) {
                $pdf->AddPage();
                $encabezado();
            }
            $bg = $alterna ? [245, 245, 245] : \PDFTemplate::COLOR_WHITE;
            $pdf->SetFillColor(...$bg);
            $x0 = $pdf->GetX();
            $y0 = $pdf->GetY();
            $i = 0;
            foreach ($valores as $v) {
                $pdf->SetXY($x0 + ($anchoCol * $i), $y0);
                $pdf->MultiCell($anchoCol - 1, $altoCelda, self::enc(self::texto($v)), 'LR', 'L', true);
                $i++;
                if ($i >= $nCol) break;
            }
            // igualar altura de la fila
            $pdf->SetY($y0 + $altoFila);
            $pdf->SetDrawColor(180);
            $pdf->Line($x0, $pdf->GetY(), $x0 + $anchoLibre, $pdf->GetY());
            $pdf->SetX($x0);
            $alterna = !$alterna;
        }
        $pdf->Ln(4);
    }

    private static function tema(string $t): string {
        return mb_strtoupper(trim($t), 'UTF-8');
    }

    private static function enc(string $str): string {
        return mb_convert_encoding($str, 'ISO-8859-1', 'UTF-8');
    }

    private static function texto($v): string {
        if ($v === null) return '';
        if (is_bool($v)) return $v ? 'Sí' : 'No';
        if (is_float($v)) return number_format($v, 2, ',', '.');
        return (string)$v;
    }
}