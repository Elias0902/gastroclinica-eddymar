<?php
namespace App\Natys\utils;

final class PlantillaComprobantePago extends \FPDF
{
    private function texto(string $texto): string
    {
        return iconv('UTF-8', 'Windows-1252//TRANSLIT', $texto) ?: '';
    }

    private function renglon(string $etiqueta, string $valor): void
    {
        if (trim($valor) === '') return;
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(45, 7, $this->texto($etiqueta), 0, 0);
        $this->SetFont('Arial', '', 10);
        $this->MultiCell(0, 7, $this->texto($valor));
    }

    public function generar(array $datos): void
    {
        $p = $datos['pago'];
        $this->SetMargins(18, 18, 18);
        $this->SetAutoPageBreak(true, 25);
        $this->AddPage();
        $logo = dirname(__DIR__, 2) . '/assets/img/gastroclinica/logo.png';
        if (is_file($logo)) $this->Image($logo, 18, 17, 24, 24);
        $this->SetXY(47, 19);
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(117, 25, 67);
        $this->Cell(0, 8, $this->texto('Dra. Eddymar Pérez Martos'), 0, 1);
        $this->SetX(47);
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 6, $this->texto('Ginecología y Obstetricia · MPPS 62921 · CML 5913'), 0, 1);
        $this->SetY(49);
        $this->SetDrawColor(212, 175, 55);
        $this->Line(18, 46, 198, 46);
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 11, $this->texto('COMPROBANTE DE PAGO #' . $p['id_pago']), 0, 1, 'C');
        $this->SetTextColor(49, 43, 47);
        $fecha = new \DateTimeImmutable($p['fecha_pago']);
        $this->renglon('Fecha', $fecha->format('d/m/Y H:i'));
        $this->renglon('Paciente', trim($p['nombres'] . ' ' . $p['apellidos']));
        $this->renglon('Documento', trim(($p['tipo_documento'] ?? '') . ' ' . ($p['numero_documento'] ?? '')));
        $this->renglon('Historia', (string) ($p['numero_historia'] ?? ''));
        $this->renglon('Método', $p['metodo']);
        $this->renglon('Referencia', (string) ($p['referencia'] ?? ''));
        $this->renglon('Estado', ucfirst($p['estado']));
        $this->Ln(4);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 9, $this->texto('Monto recibido: ' . number_format((float) $p['monto'], 2, ',', '.') . ' ' . $p['moneda']), 0, 1);
        if ($datos['aplicaciones']) {
            $this->Ln(4);
            $this->SetFont('Arial', 'B', 10);
            $this->Cell(0, 8, $this->texto('Cargos cubiertos por este pago'), 0, 1);
            foreach ($datos['aplicaciones'] as $cargo) {
                $this->SetFont('Arial', '', 9);
                $this->MultiCell(0, 6, $this->texto('#' . $cargo['id_cargo'] . ' · ' . $cargo['concepto'] . ' · ' . number_format((float) $cargo['monto'], 2, ',', '.') . ' ' . $p['moneda']));
            }
        }
        $this->Ln(4);
        $this->renglon('Observaciones', (string) ($p['observaciones'] ?? ''));
        if (!empty($datos['archivo'])) {
            if ($this->GetY() > 150) $this->AddPage();
            $this->SetFont('Arial', 'B', 10);
            $this->Cell(0, 8, $this->texto('Captura del pago'), 0, 1);
            [$ancho, $alto] = getimagesize($datos['archivo']);
            $factor = min(130 / $ancho, 75 / $alto);
            $this->Image($datos['archivo'], 18, $this->GetY(), $ancho * $factor, $alto * $factor);
            $this->SetY($this->GetY() + $alto * $factor + 5);
        }
        if ($this->GetY() > 225) $this->AddPage();
        $this->Ln(24);
        $this->Line(58, $this->GetY(), 158, $this->GetY());
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 8, $this->texto('Firma y sello · Dra. Eddymar Pérez Martos'), 0, 1, 'C');
        $this->SetY(-22);
        $this->Cell(0, 6, $this->texto('Carrera 24 entre Calle 6 y Avenida Morán · Barquisimeto'), 0, 1, 'C');
        $this->Cell(0, 6, $this->texto('0412-127-49-90 / 0416-127-86-76'), 0, 1, 'C');
    }
}
