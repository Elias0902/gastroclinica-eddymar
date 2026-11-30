<?php
namespace App\Natys\utils;

final class PlantillaObstetricia extends PlantillaInformeClinico
{
    public function constancia(array $e,array $d): void
    {
        $this->SetMargins(16,49,16);$this->SetAutoPageBreak(true,27);$this->AddPage();
        $this->heading('CONSTANCIA DE EMBARAZO');
        $this->paragraph('Documento #'.$d['id_documento'].' · '.ucfirst($d['estado']));
        $this->identificacion($e,null,false);
        if ($d['fecha_emision']) $this->paragraph('Emisión: '.self::fecha($d['fecha_emision']));
        $this->Ln(6);$this->paragraph($d['contenido']);$this->Ln(10);$this->firma();
    }

    public function informe(array $datos): void
    {
        $i=$datos['informe'];
        $this->SetMargins(16,49,16);$this->SetAutoPageBreak(true,27);$this->AddPage();
        $this->heading('INFORME OBSTÉTRICO');
        $this->paragraph('Informe #'.$i['id_informe'].' · Versión '.$i['numero_version'].' · '.ucfirst($i['estado']));
        if ($i['fecha_emision']) $this->paragraph('Emisión: '.self::fecha($i['fecha_emision']));
        $this->identificacion($i,$i['fecha_atencion'],false);
        foreach ($datos['estudios'] as $es) $this->paragraph($es['nombre'].' · '.self::fecha($es['fecha_estudio']));
        $recomendaciones=[];
        foreach($datos['secciones'] as $s) {
            if ($s['titulo']==='Recomendaciones') {$recomendaciones[]=$s['contenido'];continue;}
            $this->heading($s['titulo']);$this->paragraph($s['contenido']);
        }
        if ($datos['diagnosticos']) {
            $this->heading('CONCLUSIÓN');
            foreach($datos['diagnosticos'] as $n=>$d) $this->paragraph(($n+1).'. '.$d['descripcion']);
        }
        if($recomendaciones) {$this->heading('RECOMENDACIONES');$this->paragraph(implode("\n",$recomendaciones));}
        if($datos['imagenes']) $this->imagenes($datos['imagenes']);
        $this->firma();
    }
}
