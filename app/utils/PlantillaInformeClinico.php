<?php
namespace App\Natys\utils;

class PlantillaInformeClinico extends \FPDF {
    protected string $estado = '';
    protected string $identidadInforme = '';
    protected static function txt($valor): string { return iconv('UTF-8', 'Windows-1252//TRANSLIT', (string) ($valor ?? '')) ?: ''; }
    public function Header(): void {
        $this->SetFillColor(163,24,91); $this->Rect(0,0,216,7,'F');
        $logo = dirname(__DIR__, 2) . '/assets/img/gastroclinica/logo.png';
        if (is_file($logo)) $this->Image($logo,16,13,24,24);
        $this->SetXY(44,14); $this->SetTextColor(117,25,67); $this->SetFont('Arial','B',16); $this->Cell(0,8,self::txt('Dra. Eddymar Pérez Martos'),0,1);
        $this->SetX(44); $this->SetFont('Arial','',9); $this->SetTextColor(75,57,68); $this->Cell(0,5,self::txt('Ginecología y Obstetricia · Doppler'),0,1);
        $this->SetX(44); $this->Cell(0,5,self::txt('C.I. 12.535.621 · MPPS 62921 · CML 5913'),0,1);
        $this->SetDrawColor(212,175,55); $this->Line(16,42,200,42); $this->SetY(49);
        if ($this->identidadInforme !== '') {
            $this->SetY(44);
            $this->SetFont('Arial','',8);
            $this->MultiCell(0,4,self::txt($this->identidadInforme));
            $this->SetY(max(57, $this->GetY() + 3));
        }
    }
    public function Footer(): void {
        $this->SetY(-22); $this->SetDrawColor(212,175,55); $this->Line(16,$this->GetY(),200,$this->GetY());
        $this->Ln(3); $this->SetFont('Arial','',8); $this->SetTextColor(95,77,86);
        $this->Cell(0,4,self::txt('Carrera 24 entre Calle 6 y Avenida Morán · Barquisimeto'),0,1,'C');
        $this->Cell(0,4,self::txt('0412-127-49-90 / 0416-127-86-76 · Página ' . $this->PageNo()),0,0,'C');
    }
    protected function heading(string $titulo): void {
        if ($this->GetY() > $this->PageBreakTrigger - 42) $this->AddPage();
        $this->Ln(5); $this->SetFont('Arial','B',10); $this->SetTextColor(163,24,91); $this->Cell(0,7,self::txt($titulo),0,1);
        $this->SetDrawColor(231,166,187); $this->Line(16,$this->GetY(),200,$this->GetY()); $this->Ln(3);
    }
    protected function paragraph(string $texto): void {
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
        require_once __DIR__ . '/ContenidoInforme.php';
        require_once __DIR__ . '/AnatomiaInforme.php';
        $i = $datos['informe'];
        $this->estado = (string) $i['estado'];
        $this->SetTitle(self::txt('Informe de estudio - ' . $i['nombres'] . ' ' . $i['apellidos']));
        $this->SetMargins(16,57,16); $this->SetAutoPageBreak(true,27); $this->AddPage();
        $this->SetFont('Arial','B',14); $this->SetTextColor(57,42,52);
        $this->MultiCell(0,7,self::txt(mb_strtoupper((string) $i['tipo'], 'UTF-8')),0,'C');
        $emision = empty($i['fecha_emision']) ? '' : ' | Emisión: ' . self::fecha($i['fecha_emision']);
        $this->paragraph('Identificación: Informe #' . $i['id_informe'] . ' · Versión ' . $i['numero_version'] . $emision);
        $fechas = array_unique(array_filter(array_column($datos['estudios'] ?? [], 'fecha_estudio')));
        if ($fechas) $this->paragraph('Fecha de realización: ' . implode(' / ', array_map([self::class, 'fecha'], $fechas)));
        $this->heading('IDENTIFICACIÓN DE LA PACIENTE');
        $this->identificacion($i, $i['fecha_atencion'] ?? null, false);
        $this->heading('ANTECEDENTES GINECOLÓGICOS Y OBSTÉTRICOS');
        $this->antecedentesGinecologicos($i);
        foreach ($datos['antecedentes'] ?? [] as $a) {
            if (preg_match('/ginec|obst|gestac|menstr|reprod/iu', $a['categoria'])) $this->paragraph($a['categoria'] . ': ' . $a['descripcion']);
        }
        $this->heading('DESCRIPCIÓN DEL ESTUDIO');
        if (empty($datos['estudios'])) $this->paragraph('Sin estudio vinculado registrado.');
        $secciones = $datos['secciones'] ?? [];
        $conclusiones = [];
        foreach ($datos['estudios'] ?? [] as $e) {
            $this->paragraph($e['nombre'] . ' · Estudio #' . $e['id_estudio'] . ' · ' . self::fecha($e['fecha_estudio']) . ' · ' . $e['estado']);
            if (mb_stripos($e['nombre'], 'transvaginal') !== false) {
                $porOrgano = [];
                if (count($datos['estudios']) === 1) {
                    foreach ($secciones as $index => $seccion) {
                        $clave = array_search($seccion['titulo'], ContenidoInforme::SECCIONES, true);
                        if ($clave !== false && isset(AnatomiaInforme::SECCIONES[$clave])) {
                            $titulo = AnatomiaInforme::SECCIONES[$clave];
                            $porOrgano[$titulo][] = $seccion['contenido'];
                            unset($secciones[$index]);
                        }
                    }
                }
                foreach (AnatomiaInforme::bloques($e, $porOrgano) as $bloque) $this->organoInforme($bloque);
                continue;
            }
            if (!empty($e['observaciones'])) $this->paragraph($e['observaciones']);
            foreach ($e['hallazgos'] ?? [] as $h) {
                $this->hallazgoEstudio($h);
            }
        }
        foreach ($secciones as $seccion) {
            if ($seccion['titulo'] === ContenidoInforme::SECCIONES['transvaginal_conclusion']) {
                $conclusiones[] = trim($seccion['contenido']);
                continue;
            }
            // El resumen de la atención pertenece a la historia, no al informe del estudio.
            if ($seccion['titulo'] === ContenidoInforme::SECCIONES['resumen_clinico']) continue;
            // Citología y colposcopia son datos de la historia clínica; no forman parte
            // del informe individual del estudio entregado a la paciente.
            if (in_array($seccion['titulo'], [
                ContenidoInforme::SECCIONES['citologia'],
                ContenidoInforme::SECCIONES['colposcopia_estado'],
                ContenidoInforme::SECCIONES['colposcopia_motivo'],
            ], true)) continue;
            $this->seccionInforme($seccion);
        }
        $conclusiones[] = trim((string) ($i['conclusion'] ?? ''));
        $conclusiones = array_values(array_unique(array_filter($conclusiones, 'strlen')));
        $diagnosticos = array_values(array_filter(array_map('trim', array_column($datos['diagnosticos'] ?? [], 'descripcion')), 'strlen'));
        if ($conclusiones || $diagnosticos) {
            $this->heading('CONCLUSIÓN');
            foreach ($conclusiones as $conclusion) $this->paragraph($conclusion);
            foreach ($diagnosticos as $index => $diagnostico) $this->paragraph(($index + 1) . '. ' . $diagnostico);
        }
        if (!empty($datos['imagenes'])) $this->imagenes($datos['imagenes']);
        $this->firma();
    }

    private function organoInforme(array $bloque): void {
        if ($this->GetY() + ($bloque['medidas'] ? 17 : 11) > $this->PageBreakTrigger) $this->AddPage();
        $this->Ln(2);
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(64, 46, 56);
        $this->Write(5.2, self::txt(mb_strtoupper($bloque['titulo']) . ($bloque['descripcion'] !== '' ? ': ' : '')));
        $this->SetFont('Arial', '', 10);
        $this->Write(5.2, self::txt($bloque['descripcion']));
        $this->Ln(5.2);
        foreach ($bloque['medidas'] as $linea) {
            $this->SetFont('Arial', 'I', 10);
            $this->MultiCell(0, 5, self::txt($linea), 0, 'C');
        }
    }

    protected function identificacion(array $p, ?string $fecha = null, bool $incluirDatosPersonales = true): void {
        $nombre = trim(($p['nombres'] ?? '') . ' ' . ($p['apellidos'] ?? ''));
        $historia = $p['numero_historia'] ?? null;
        if ($nombre || $historia) $this->paragraph(trim($nombre . ($historia ? ' | Historia: ' . $historia : '')));
        $documento = trim(($p['tipo_documento'] ?? '') . ' ' . ($p['numero_documento'] ?? ''));
        if ($documento) $this->paragraph('Documento: ' . $documento);
        $edad = null;
        if (!empty($p['fecha_nacimiento'])) {
            $nacimiento = new \DateTimeImmutable($p['fecha_nacimiento']);
            $referencia = $fecha ? new \DateTimeImmutable($fecha) : new \DateTimeImmutable('today', new \DateTimeZone('America/Caracas'));
            if ($nacimiento <= $referencia) $edad = $nacimiento->diff($referencia)->y . ' años';
        }
        if ($edad !== null) $this->paragraph('Edad: ' . $edad);
    }

    protected function antecedentesGinecologicos(array $p): void {
        $partes = [];
        foreach (['gestas'=>'Gestas','partos'=>'Partos','cesareas'=>'Cesáreas','abortos'=>'Abortos'] as $clave=>$titulo) if (($p[$clave] ?? '') !== '') $partes[] = $titulo . ': ' . $p[$clave];
        if ($partes) $this->paragraph(implode(' | ', $partes));
        $partes = [];
        foreach (['edad_menarquia'=>'Menarquia (edad)','edad_menopausia'=>'Menopausia (edad)'] as $clave=>$titulo) if (($p[$clave] ?? '') !== '') $partes[] = $titulo . ': ' . $p[$clave];
        if (!empty($p['fecha_ultima_menstruacion'])) $partes[] = 'Última menstruación: ' . self::fecha($p['fecha_ultima_menstruacion']);
        if ($partes) $this->paragraph(implode(' | ', $partes));
        $this->campos($p, ['antecedentes_ginecologicos'=>'Antecedentes ginecológicos', 'antecedentes_obstetricos'=>'Antecedentes obstétricos']);
    }

    protected function seccionInforme(array $seccion): void {
        if ($seccion['titulo'] === ContenidoInforme::SECCIONES['citologia']) {
            $this->heading('CITOLOGÍA');
            $valor = $seccion['contenido'];
            $tomada = in_array($valor, ['true', 'si'], true);
            $noTomada = in_array($valor, ['false', 'no'], true);
            $this->SetFont('Arial', '', 10);
            $this->SetTextColor(49,43,47);
            $this->SetDrawColor(49,43,47);
            $this->Cell(33, 5.5, self::txt('Se tomó citología:'));
            foreach (['Sí'=>$tomada, 'No'=>$noTomada] as $etiqueta => $marcada) {
                $x = $this->GetX();
                $y = $this->GetY() + 1;
                $this->Rect($x, $y, 3.5, 3.5);
                if ($marcada) {
                    $this->Line($x + .7, $y + 1.8, $x + 1.5, $y + 2.7);
                    $this->Line($x + 1.5, $y + 2.7, $x + 3, $y + .7);
                }
                $this->Cell(5, 5.5);
                $this->Cell(10, 5.5, self::txt($etiqueta));
            }
            if ($tomada || $noTomada) {
                $this->Ln(5.5);
                return;
            }
            $this->Cell(0, 5.5, self::txt(match ($valor) {
                'pendiente' => 'Pendiente',
                'no_aplica' => 'No aplica',
                default => 'Sin registrar',
            }), 0, 1);
        } elseif ($seccion['titulo'] === ContenidoInforme::SECCIONES['colposcopia_estado']) {
            $this->heading('COLPOSCOPIA');
            $this->paragraph(self::valor(ucfirst(str_replace('_', ' ', $seccion['contenido']))));
        } elseif ($seccion['titulo'] === ContenidoInforme::SECCIONES['mamario']) {
            $this->heading('ECOSONOGRAMA MAMARIO');
            $this->paragraph('Conclusión: ' . $seccion['contenido']);
        } elseif ($seccion['titulo'] === ContenidoInforme::MEDICIONES) {
            $this->heading('MEDICIONES Y REFERENCIAS');
            foreach (ContenidoInforme::mediciones($seccion['contenido']) as $m) $this->medicion($m);
        } else { $this->heading($seccion['titulo']); $this->paragraph($seccion['contenido']); }
    }

    protected function imagenes(array $imagenes): void {
        if ($imagenes && $this->GetY() + 98 > $this->PageBreakTrigger) $this->AddPage();
        $this->heading('IMÁGENES DEL ESTUDIO');
        if (!$imagenes) { $this->paragraph('Sin imágenes vinculadas registradas.'); return; }
        $validas = array_values(array_filter($imagenes, static fn($v) => !empty($v['archivo'])));
        foreach (array_chunk($validas, 2) as $par) {
            if ($this->GetY() + 83 > $this->PageBreakTrigger) $this->AddPage();
            $y = $this->GetY(); $fin = $y;
            foreach ($par as $col => $imagen) {
                $archivo = $imagen['archivo']; $temporal = null;
                if (strtolower(pathinfo($archivo, PATHINFO_EXTENSION)) === 'webp') {
                    $recurso = function_exists('imagecreatefromwebp') ? imagecreatefromwebp($archivo) : false;
                    if ($recurso === false) { $this->SetXY(16 + $col * 96, $y); $this->paragraph('Imagen no compatible.'); continue; }
                    $temporal = tempnam(sys_get_temp_dir(), 'clinica_pdf_');
                    if ($temporal === false) { imagedestroy($recurso); continue; }
                    imagepng($recurso, $temporal); imagedestroy($recurso); $archivo = $temporal;
                }
                $x = 16 + $col * 96;
                try {
                    [$w, $h] = getimagesize($archivo); $escala = min(82 / $w, 60 / $h);
                    $this->SetDrawColor(231,166,187); $this->Rect($x,$y,88,66);
                    $this->Image($archivo, $x + (88 - $w * $escala) / 2, $y + (66 - $h * $escala) / 2, $w * $escala, $h * $escala, $temporal !== null ? 'PNG' : '');
                } finally { if ($temporal !== null) unlink($temporal); }
                $this->SetXY($x, $y + 68); $this->SetFont('Arial','',8); $this->SetTextColor(49,43,47);
                $this->MultiCell(88,4,self::txt(self::valor($imagen['estudio'] ?? null) . ' · ' . self::fecha($imagen['fecha_estudio'] ?? null)));
                if (trim((string) ($imagen['descripcion'] ?? '')) !== '') {
                    $this->SetX($x); $this->MultiCell(88,4,self::txt($imagen['descripcion']));
                }
                $fin = max($fin, $this->GetY());
            }
            $this->SetXY(16, $fin + 5);
        }
        $faltantes = count($imagenes) - count($validas);
        if ($faltantes > 0) $this->paragraph($faltantes . ' imagen(es) registrada(s) sin archivo disponible.');
    }

    protected function firma(): void {
        if ($this->GetY() + 32 > $this->PageBreakTrigger) $this->AddPage();
        $y = $this->GetY() + 3;
        $this->SetDrawColor(155,135,146); $this->Line(23,$y+14,112,$y+14); $this->Rect(133,$y,60,22);
        $this->SetFont('Arial','B',9); $this->SetTextColor(75,57,68);
        $this->Text(38,$y+19,self::txt('Dra. Eddymar Pérez Martos'));
        $this->SetFont('Arial','',8); $this->Text(40,$y+23,self::txt('Firma · MPPS 62921 · CML 5913'));
        $this->Text(149,$y+27,self::txt('Espacio para sello')); $this->SetXY(16,$y+29);
    }
    protected static function valor($v): string { return $v === null || $v === '' ? 'Sin registrar' : (string) $v; }
    protected static function fecha($v): string {
        if (!$v) return 'Sin registrar';
        try { return (new \DateTimeImmutable($v))->format(strlen($v) > 10 ? 'd/m/Y H:i' : 'd/m/Y'); }
        catch (\Exception $e) { return (string) $v; }
    }
    protected function campos(array $fila, array $campos): void {
        foreach ($campos as $clave => $titulo) {
            $valor = $fila[$clave] ?? null;
            if ($valor === null || $valor === '') continue;
            if (in_array($clave, ['inicio','fin','fecha_inicio','fecha_fin','fecha_ultima_menstruacion','fecha_prescripcion'], true)) $valor = self::fecha($valor);
            $this->paragraph($titulo . ': ' . $valor);
        }
    }
    protected function hallazgoEstudio(array $h): void {
        $medidas = [];
        foreach ($h['mediciones'] ?? [] as $m) {
            $valor = (string) $m['valor'];
            if (str_contains($valor, '.')) $valor = rtrim(rtrim($valor, '0'), '.');
            $medidas[$m['nombre']][] = str_replace('.', ',', $valor) . ' ' . $m['unidad'];
        }
        $descripcion = trim($h['descripcion']);
        if (!$medidas && $descripcion === '') return;
        $nombre = match ($h['nombre']) {
            'Utero' => 'Útero', 'Cervix' => 'Cuello uterino', default => $h['nombre'],
        };
        if ($h['nombre'] === 'Ovario' && in_array($h['lateralidad'], ['derecha','izquierda'], true)) {
            $nombre .= $h['lateralidad'] === 'derecha' ? ' derecho' : ' izquierdo';
        } elseif ($h['lateralidad'] !== 'no_aplica') {
            $nombre .= ' · ' . str_replace('_', ' ', $h['lateralidad']);
        }
        $this->heading($nombre);
        if ($descripcion !== '') $this->paragraph($descripcion);
        // Medidas transcritas sin eje anatómico: mantener el orden que consignó la doctora.
        $enOrden = [];
        for ($n = 1; isset($medidas['Medida ' . $n]) && count($medidas['Medida ' . $n]) === 1; $n++) {
            $enOrden[] = $medidas['Medida ' . $n][0];
            unset($medidas['Medida ' . $n]);
        }
        if ($enOrden) $this->paragraph('Medidas: ' . implode(' × ', $enOrden));
        $ejes = ['Longitudinal', 'Transverso', 'Anteroposterior'];
        if (count(array_intersect_key($medidas, array_flip($ejes))) === 3) {
            $valores = array_map(static fn($eje) => $medidas[$eje][0], $ejes);
            $this->paragraph('Longitudinal × transverso × anteroposterior: ' . implode(' × ', $valores));
            foreach ($ejes as $eje) array_shift($medidas[$eje]);
        }
        $linea = [];
        foreach ($medidas as $etiqueta => $valores) {
            foreach ($valores as $valor) $linea[] = $etiqueta . ': ' . $valor;
        }
        if ($linea) $this->paragraph(implode(' | ', $linea));
    }

    protected function medicion(array $m): void {
        if ($this->GetY() > $this->PageBreakTrigger - 26) $this->AddPage();
        $estado = ContenidoInforme::estado($m);
        $this->SetFont('Arial','B',10);
        $this->SetTextColor(...($estado === 'En rango' ? [33,99,75] : (in_array($estado, ['Bajo','Alto'], true) ? [163,24,91] : [95,77,86])));
        $this->MultiCell(0,6,self::txt($m['nombre'] . ': ' . $m['valor'] . ' ' . $m['unidad'] . ' | ' . $estado));
        $this->paragraph('Límites: ' . self::valor($m['minimo'] ?? null) . ' a ' . self::valor($m['maximo'] ?? null) . ' ' . $m['unidad'] . ' | Referencia: ' . self::valor($m['referencia'] ?? null));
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
