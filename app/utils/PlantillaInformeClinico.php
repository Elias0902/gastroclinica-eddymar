<?php
namespace App\Natys\utils;

class PlantillaInformeClinico extends \FPDF {
    private string $estado = '';
    private static function txt($valor): string { return iconv('UTF-8', 'Windows-1252//TRANSLIT', (string) ($valor ?? '')) ?: ''; }
    public function Header(): void {
        $this->SetFillColor(163,24,91); $this->Rect(0,0,216,7,'F');
        $logo = dirname(__DIR__, 2) . '/assets/img/gastroclinica/logo.png';
        if (is_file($logo)) $this->Image($logo,16,13,24,24);
        $this->SetXY(44,14); $this->SetTextColor(117,25,67); $this->SetFont('Arial','B',16); $this->Cell(0,8,self::txt('Dra. Eddymar Pérez Martos'),0,1);
        $this->SetX(44); $this->SetFont('Arial','',9); $this->SetTextColor(75,57,68); $this->Cell(0,5,self::txt('Ginecología y Obstetricia · Doppler'),0,1);
        $this->SetX(44); $this->Cell(0,5,self::txt('C.I. 12.535.621 · MPPS 62921 · CML 5913'),0,1);
        $this->SetDrawColor(212,175,55); $this->Line(16,42,200,42); $this->SetY(49);
    }
    public function Footer(): void {
        $this->SetY(-22); $this->SetDrawColor(212,175,55); $this->Line(16,$this->GetY(),200,$this->GetY());
        $this->Ln(3); $this->SetFont('Arial','',8); $this->SetTextColor(95,77,86);
        $this->Cell(0,4,self::txt('Carrera 24 entre Calle 6 y Avenida Morán · Barquisimeto'),0,1,'C');
        $this->Cell(0,4,self::txt('0412-127-49-90 / 0416-127-86-76 · Página ' . $this->PageNo()),0,0,'C');
    }
    private function heading(string $titulo): void {
        if ($this->GetY() > 250) $this->AddPage();
        $this->Ln(5); $this->SetFont('Arial','B',10); $this->SetTextColor(163,24,91); $this->Cell(0,7,self::txt($titulo),0,1);
        $this->SetDrawColor(231,166,187); $this->Line(16,$this->GetY(),200,$this->GetY()); $this->Ln(3);
    }
    private function paragraph(string $texto): void {
        $this->SetFont('Arial','',10); $this->SetTextColor(49,43,47); $this->MultiCell(0,5.5,self::txt($texto));
    }
    private function lineasCelda($valor, float $ancho): array {
        $texto = trim(preg_replace('/\s+/u', ' ', (string) ($valor ?? '')) ?? '');
        if ($texto === '') return ['—'];
        $palabras = preg_split('/\s+/u', $texto) ?: [];
        $lineas = []; $actual = '';
        foreach ($palabras as $palabra) {
            $candidato = $actual === '' ? $palabra : $actual . ' ' . $palabra;
            if ($this->GetStringWidth(self::txt($candidato)) <= $ancho) { $actual = $candidato; continue; }
            if ($actual !== '') { $lineas[] = $actual; $actual = $palabra; } else { $actual = $palabra; }
            while ($this->GetStringWidth(self::txt($actual)) > $ancho) {
                $fragmento = '';
                foreach (mb_str_split($actual, 1, 'UTF-8') as $letra) {
                    if ($this->GetStringWidth(self::txt($fragmento . $letra)) > $ancho) break;
                    $fragmento .= $letra;
                }
                if ($fragmento === '') break;
                $lineas[] = $fragmento;
                $actual = mb_substr($actual, mb_strlen($fragmento, 'UTF-8'), null, 'UTF-8');
            }
        }
        if ($actual !== '') $lineas[] = $actual;
        if (count($lineas) > 2) {
            $lineas = array_slice($lineas, 0, 2);
            $lineas[1] = rtrim($lineas[1]) . '…';
            while ($this->GetStringWidth(self::txt($lineas[1])) > $ancho && mb_strlen($lineas[1], 'UTF-8') > 1) {
                $lineas[1] = mb_substr($lineas[1], 0, -2, 'UTF-8') . '…';
            }
        }
        return $lineas ?: ['—'];
    }
    private function tabla(array $columnas, array $filas, ?string $total = null): void {
        if (!$columnas) return;
        $pesos = [];
        foreach ($columnas as $nombre) {
            $pesos[] = preg_match('/paciente|profesional|registro|concepto|descripci|servicio|informe|insumo|proveedor|categor|módulo|medicamento/i', $nombre) ? 1.8 : (preg_match('/fecha|registro|correo|direcci|teléfono/i', $nombre) ? 1.3 : 1);
        }
        $suma = array_sum($pesos);
        $anchos = array_map(static fn($peso) => 184 * $peso / $suma, $pesos);
        $cabecera = function () use ($columnas, $anchos): void {
            if ($this->GetY() > 235) $this->AddPage();
            $this->SetX(16); $this->SetFont('Arial','B',8); $this->SetTextColor(255,255,255); $this->SetFillColor(163,24,91);
            foreach ($columnas as $i => $nombre) {
                $texto = $this->lineasCelda($nombre, $anchos[$i] - 3)[0];
                $this->Cell($anchos[$i],8,self::txt($texto),0,0,'L',true);
            }
            $this->Ln(8);
        };
        $cabecera();
        $this->SetFont('Arial','',8);
        foreach ($filas as $indice => $fila) {
            $lineas = [];
            foreach ($columnas as $i => $nombre) {
                $valor = $fila['c' . $i] ?? null;
                if ($valor !== null && stripos($nombre, 'USD') !== false && is_numeric($valor)) $valor = number_format((float) $valor, 2, ',', '.') . ' USD';
                elseif ($valor !== null && preg_match('/fecha|registro|consulta|emisi/i', $nombre) && preg_match('/^\d{4}-\d{2}-\d{2}/', (string) $valor)) {
                    $fecha = strtotime((string) $valor);
                    if ($fecha !== false) $valor = date('d/m/Y H:i', $fecha);
                }
                $lineas[] = $this->lineasCelda($valor, $anchos[$i] - 3);
            }
            $alto = max(8, 2 + max(array_map('count', $lineas)) * 4.7);
            if ($this->GetY() + $alto > 247) { $this->AddPage(); $cabecera(); }
            $y = $this->GetY(); $x = 16;
            $this->SetFillColor($indice % 2 ? 248 : 255, $indice % 2 ? 239 : 255, $indice % 2 ? 244 : 255);
            $this->Rect(16,$y,184,$alto,'F');
            $this->SetTextColor(50,44,50); $this->SetFont('Arial','',8);
            foreach ($lineas as $i => $texto) {
                $this->SetXY($x + 1.5,$y + 1.1);
                $this->MultiCell($anchos[$i] - 3,4.7,self::txt(implode("\n",$texto)),0,'L');
                $x += $anchos[$i];
            }
            $this->SetDrawColor(230,214,224); $this->Line(16,$y + $alto,200,$y + $alto);
            $this->SetY($y + $alto);
        }
        if (!$filas) {
            $this->SetFont('Arial','I',9); $this->SetTextColor(108,83,98);
            $this->Cell(184,10,self::txt('Sin registros en el período seleccionado.'),1,1,'C');
        }
        if ($total !== null) {
            if ($this->GetY() > 241) $this->AddPage();
            $this->SetFont('Arial','B',9); $this->SetTextColor(117,25,67); $this->SetFillColor(250,232,241);
            $this->Cell(184,9,self::txt($total),0,1,'R',true);
        }
        $this->Ln(3);
    }
    private function barras(array $filas): void {
        if (!$filas) return;
        $maximo = max(1, ...array_map(static fn($fila) => (float) $fila['total'], $filas));
        foreach ($filas as $fila) {
            if ($this->GetY() > 240) $this->AddPage();
            $y = $this->GetY();
            $this->SetFont('Arial','',8); $this->SetTextColor(65,45,57);
            $this->Cell(58,7,self::txt(mb_strimwidth((string) $fila['etiqueta'],0,34,'…','UTF-8')),0,0);
            $this->SetFillColor(231,166,187); $this->Rect(77,$y+1,105,5,'F');
            $this->SetFillColor(163,24,91); $this->Rect(77,$y+1,105 * (float) $fila['total'] / $maximo,5,'F');
            $this->SetX(184); $this->Cell(16,7,self::txt((string) $fila['total']),0,1,'R');
        }
        $this->Ln(3);
    }
    public function generar(array $datos): void {
        $i = $datos['informe']; $this->estado = (string) $i['estado'];
        $this->SetTitle(self::txt('Informe clínico - ' . $i['nombres'] . ' ' . $i['apellidos']));
        $this->SetMargins(16,48,16); $this->SetAutoPageBreak(true,27); $this->AddPage();
        $this->SetFont('Arial','B',15); $this->SetTextColor(57,42,52); $this->Cell(0,9,self::txt(mb_strtoupper((string) $i['tipo'], 'UTF-8')),0,1,'C');
        $this->SetFont('Arial','',9); $this->Cell(0,6,self::txt('Informe #' . $i['id_informe'] . ' · Versión ' . $i['numero_version'] . ' · ' . ($i['fecha_emision'] ?: 'Borrador sin emitir')),0,1,'C');
        if ($this->estado !== 'emitido') { $this->SetTextColor(163,24,91); $this->SetFont('Arial','B',10); $this->Cell(0,7,self::txt('BORRADOR - NO VÁLIDO COMO INFORME EMITIDO'),0,1,'C'); }
        $this->heading('DATOS DE LA PACIENTE');
        $this->paragraph($i['nombres'] . ' ' . $i['apellidos'] . '   |   Historia: ' . ($i['numero_historia'] ?: 'Sin número'));
        $this->paragraph('Documento: ' . trim(($i['tipo_documento'] ?: '') . ' ' . ($i['numero_documento'] ?: 'Sin registrar')) . '   |   Nacimiento: ' . ($i['fecha_nacimiento'] ?: 'Sin registrar'));
        $this->paragraph('G / C / A: ' . ($i['gestas'] ?? '—') . ' / ' . ($i['cesareas'] ?? '—') . ' / ' . ($i['abortos'] ?? '—'));
        if ($i['motivo']) { $this->heading('MOTIVO DE CONSULTA'); $this->paragraph((string) $i['motivo']); }
        foreach ($datos['secciones'] as $seccion) { $this->heading((string) $seccion['titulo']); $this->paragraph((string) $seccion['contenido']); }
        if ($datos['diagnosticos']) { $this->heading('DIAGNÓSTICOS'); foreach ($datos['diagnosticos'] as $index => $d) $this->paragraph(($index + 1) . '. ' . $d['descripcion']); }
        if ($i['conclusion']) { $this->heading('CONCLUSIÓN'); $this->paragraph((string) $i['conclusion']); }
        if ($i['recomendaciones']) { $this->heading('RECOMENDACIONES'); $this->paragraph((string) $i['recomendaciones']); }
        $validas = array_values(array_filter($datos['imagenes'], static fn($v) => !empty($v['archivo'])));
        if ($validas) {
            $this->AddPage(); $this->heading('IMÁGENES DEL ESTUDIO');
            foreach ($validas as $index => $imagen) {
                if ($this->GetY() > 224) $this->AddPage();
                $col = $index % 2; $x = $col ? 112 : 16; $y = $this->GetY();
                $archivoPdf = $imagen['archivo']; $temporal = null;
                if (strtolower(pathinfo($archivoPdf, PATHINFO_EXTENSION)) === 'webp') {
                    if (!function_exists('imagecreatefromwebp')) continue;
                    $recurso = imagecreatefromwebp($archivoPdf);
                    if ($recurso === false) continue;
                    $temporalBase = tempnam(sys_get_temp_dir(), 'gastro_pdf_');
                    if ($temporalBase === false) continue;
                    unlink($temporalBase);
                    $temporal = $temporalBase . '.png';
                    imagepng($recurso, $temporal); imagedestroy($recurso);
                    $archivoPdf = $temporal;
                }
                $this->Rect($x,$y,88,72);
                [$anchoOriginal, $altoOriginal] = getimagesize($archivoPdf);
                $escala = min(82 / $anchoOriginal, 58 / $altoOriginal);
                $ancho = $anchoOriginal * $escala; $alto = $altoOriginal * $escala;
                $this->Image($archivoPdf,$x + (88 - $ancho) / 2,$y + 3 + (58 - $alto) / 2,$ancho,$alto);
                if ($temporal !== null) unlink($temporal);
                $this->SetXY($x+3,$y+62); $this->SetFont('Arial','',8); $this->SetTextColor(67,51,61); $this->MultiCell(82,4,self::txt((string) ($imagen['descripcion'] ?: $imagen['estudio'])));
                if ($col) $this->SetY($y+77); else $this->SetY($y);
            }
        }
    }
    public function generarResumen(bool $general, array $datos): void {
        $this->SetTitle(self::txt($general ? 'Reporte general de la clínica' : 'Reporte estadístico de la clínica'));
        $this->SetMargins(16,48,16); $this->SetAutoPageBreak(true,27); $this->AddPage();
        $this->SetFont('Arial','B',15); $this->SetTextColor(57,42,52);
        $this->Cell(0,10,self::txt($general ? 'REPORTE GENERAL' : 'REPORTE ESTADÍSTICO'),0,1,'C');
        $this->SetFont('Arial','',9); $this->Cell(0,6,self::txt('Mes: ' . date('m/Y') . ' · Generado: ' . date('d/m/Y H:i')),0,1,'C');
        if ($general) {
            $this->heading('ACTIVIDAD CLÍNICA');
            foreach (['Consultas' => $datos['actividad']['consultas'], 'Estudios realizados' => $datos['actividad']['estudios'], 'Informes emitidos' => $datos['actividad']['informes']] as $etiqueta => $valor) $this->paragraph($etiqueta . ': ' . $valor);
            $this->heading('ADMINISTRACIÓN Y FINANZAS');
            foreach (['Cobrado hoy' => $datos['cobrado_hoy'], 'Cobrado este mes' => $datos['cobrado_mes'], 'Saldo pendiente' => $datos['saldo']] as $etiqueta => $valor) $this->paragraph($etiqueta . ': ' . number_format((float) $valor, 2, ',', '.') . ' USD');
            $this->paragraph('Equivalentes en bolívares: consultar con la tasa BCV vigente al visualizar el sistema.');
        } else {
            foreach (['nuevos' => 'Pacientes nuevos y recurrentes', 'edades' => 'Pacientes por grupo etario', 'diagnosticos' => 'Diagnósticos del mes', 'metodos' => 'Pagos por método'] as $clave => $titulo) {
                $this->heading(mb_strtoupper($titulo, 'UTF-8'));
                if (!$datos[$clave]) { $this->paragraph('Sin datos en este período.'); continue; }
                foreach ($datos[$clave] as $fila) $this->paragraph($fila['etiqueta'] . ': ' . $fila['total'] . ($clave === 'metodos' ? ' USD' : ''));
            }
            $this->heading('EFICIENCIA DOCUMENTAL');
            $this->paragraph('Tiempo promedio consulta a informe: ' . ($datos['horas'] === null ? 'Sin datos' : $datos['horas'] . ' horas'));
            $this->paragraph('Tasa de informes completados: ' . ($datos['tasa_informes'] === null ? 'Sin datos' : $datos['tasa_informes'] . '%'));
        }
    }
    public function generarIndicador(string $seleccion, array $resumen, string $desde, string $hasta): void {
        $indicadores = [
            'consultas' => ['Consultas', $resumen['actividad']['consultas'] ?? null, 'consultas'],
            'estudios' => ['Estudios realizados', $resumen['actividad']['estudios'] ?? null, 'estudios'],
            'informes' => ['Informes emitidos', $resumen['actividad']['informes'] ?? null, 'informes'],
            'cobrado' => ['Cobrado en el período', $resumen['cobrado_mes'] ?? null, 'USD'],
            'saldo' => ['Saldo pendiente de cargos del período', $resumen['saldo'] ?? null, 'USD'],
        ];
        [$titulo, $valor, $unidad] = $indicadores[$seleccion];
        $this->SetTitle(self::txt('Reporte general - ' . $titulo));
        $this->SetMargins(16,48,16); $this->SetAutoPageBreak(true,27); $this->AddPage();
        $this->SetFont('Arial','B',15); $this->SetTextColor(57,42,52);
        $this->Cell(0,10,self::txt('REPORTE GENERAL'),0,1,'C');
        $this->SetFont('Arial','',9); $this->Cell(0,6,self::txt('Período: ' . $desde . ' al ' . $hasta),0,1,'C');
        $this->heading(mb_strtoupper($titulo, 'UTF-8'));
        $valorTexto = $valor === null ? 'Datos no disponibles' : ($unidad === 'USD' ? number_format((float) $valor, 2, ',', '.') : (string) $valor) . ' ' . $unidad;
        $this->tabla(['Indicador','Resultado'], [['c0' => $titulo, 'c1' => $valorTexto]]);
    }
    public function generarGraficos(string $seleccion, array $resumen, array $modulos, string $desde, string $hasta): void {
        $titulos = [
            'nuevos' => 'Pacientes nuevos vs. recurrentes',
            'edades' => 'Pacientes por grupo etario',
            'diagnosticos' => 'Diagnósticos frecuentes',
            'metodos' => 'Pagos por método',
            'modulos' => 'Registros por módulo',
        ];
        $this->SetTitle(self::txt($seleccion === 'todos' ? 'Gráficos estadísticos' : $titulos[$seleccion]));
        $this->SetMargins(16,48,16); $this->SetAutoPageBreak(true,27); $this->AddPage();
        $this->SetFont('Arial','B',15); $this->SetTextColor(57,42,52);
        $this->Cell(0,10,self::txt('REPORTE ESTADÍSTICO'),0,1,'C');
        $this->SetFont('Arial','',9); $this->Cell(0,6,self::txt('Período: ' . $desde . ' al ' . $hasta),0,1,'C');
        foreach ($titulos as $clave => $titulo) {
            if ($seleccion !== 'todos' && $seleccion !== $clave) continue;
            $this->heading(mb_strtoupper($titulo, 'UTF-8'));
            $filas = $clave === 'modulos'
                ? array_map(static fn($modulo) => ['etiqueta' => $modulo['titulo'], 'total' => $modulo['total'] ?? 0], array_values($modulos))
                : ($resumen[$clave] ?? []);
            if (!$filas) { $this->paragraph('Sin datos en el período seleccionado.'); continue; }
            if ($clave === 'metodos') {
                $filas = array_map(static fn($fila) => ['etiqueta' => $fila['etiqueta'], 'total' => number_format((float) $fila['total'], 2, '.', '')], $filas);
                $this->paragraph('Importes en USD.');
            }
            $this->tabla(['Categoría', $clave === 'metodos' ? 'Total USD' : 'Total'], array_map(static fn($fila) => ['c0' => $fila['etiqueta'], 'c1' => $fila['total']], $filas), 'Total de categorías: ' . count($filas));
            $this->barras($filas);
            if ($clave === 'modulos') $this->paragraph('Los módulos sin fecha propia se cuentan con todos sus registros.');
        }
        if ($seleccion === 'todos') $this->generarModulos(false, $modulos, null, $desde, $hasta, false);
    }
    public function generarModulos(bool $general, array $modulos, ?array $resumen = null, ?string $desde = null, ?string $hasta = null, bool $graficoInicial = true): void {
        $this->SetTitle(self::txt($general ? 'Reportes generales' : 'Reportes estadísticos'));
        $this->SetMargins(16,48,16); $this->SetAutoPageBreak(true,27); $this->AddPage();
        $this->SetFont('Arial','B',15); $this->SetTextColor(57,42,52);
        $this->Cell(0,10,self::txt($general ? 'REPORTES GENERALES' : 'REPORTES ESTADÍSTICOS'),0,1,'C');
        $fecha = new \DateTimeImmutable('now', new \DateTimeZone('America/Caracas'));
        $periodo = $desde !== null && $hasta !== null ? ' · Período: ' . $desde . ' al ' . $hasta : '';
        $this->SetFont('Arial','',9); $this->Cell(0,6,self::txt('Generado: ' . $fecha->format('d/m/Y H:i') . ' · ' . count($modulos) . ' módulo(s)' . $periodo),0,1,'C');
        if (!$general && $graficoInicial) {
            $filasGrafico = count($modulos) === 1 ? (array_values($modulos)[0]['estados'] ?? []) : array_map(static fn($modulo) => ['etiqueta'=>$modulo['titulo'], 'total'=>$modulo['total'] ?? 0], array_values($modulos));
            $this->heading(count($modulos) === 1 ? 'DISTRIBUCIÓN DEL MÓDULO' : 'REGISTROS POR MÓDULO');
            $this->barras($filasGrafico);
        }
        if ($resumen !== null) {
            $this->heading('RESUMEN DEL PERÍODO');
            $this->tabla(['Indicador','Resultado'], [
                ['c0'=>'Consultas','c1'=>$resumen['actividad']['consultas'] ?? 0],
                ['c0'=>'Estudios realizados','c1'=>$resumen['actividad']['estudios'] ?? 0],
                ['c0'=>'Informes emitidos','c1'=>$resumen['actividad']['informes'] ?? 0],
                ['c0'=>'Cobrado','c1'=>number_format((float) ($resumen['cobrado_mes'] ?? 0),2,',','.') . ' USD'],
                ['c0'=>'Saldo pendiente','c1'=>number_format((float) ($resumen['saldo'] ?? 0),2,',','.') . ' USD'],
            ]);
        }
        foreach ($modulos as $modulo) {
            $this->heading(mb_strtoupper($modulo['titulo'], 'UTF-8'));
            if (isset($modulo['error'])) { $this->paragraph($modulo['error']); continue; }
            if (!empty($modulo['sinFecha'])) $this->paragraph('Este módulo no tiene fecha de registro; se muestran todos sus datos.');
            if ($general) {
                $this->tabla($modulo['columnas'] ?? ['Registro','Fecha'], $modulo['filas'] ?? [], 'Total de registros: ' . $modulo['total']);
            } else {
                $this->tabla(['Estado / tipo','Registros'], array_map(static fn($fila) => ['c0' => $fila['etiqueta'] ?? 'Sin estado', 'c1' => $fila['total']], $modulo['estados']), 'Total de registros: ' . $modulo['total']);
                if ($modulo['tendencia']) {
                    $this->heading('TENDENCIA MENSUAL');
                    $this->tabla(['Mes','Registros'], array_map(static fn($fila) => ['c0' => $fila['etiqueta'], 'c1' => $fila['total']], $modulo['tendencia']));
                }
            }
        }
    }
}
