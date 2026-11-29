<?php
namespace App\Natys\utils;

/** Exportación de la historia completa, independiente del informe de un estudio. */
class PlantillaHistoriaClinica extends PlantillaInformeClinico
{
    public function generarHistoria(array $datos): void
    {
        require_once __DIR__ . '/ContenidoInforme.php';
        $p = $datos['paciente'];
        $this->estado = 'emitido'; // La historia es una copia de registros; cada informe conserva su estado.
        $this->identidadInforme = $p['nombres'] . ' ' . $p['apellidos'] . ' | Historia ' . self::valor($p['numero_historia']);
        $this->SetTitle(self::txt('Historia clínica - ' . $p['nombres'] . ' ' . $p['apellidos']));
        $this->SetMargins(16,57,16); $this->SetAutoPageBreak(true,27); $this->AddPage();
        $this->SetFont('Arial','B',15); $this->Cell(0,8,self::txt('HISTORIA CLÍNICA'),0,1,'C');
        $ahora = new \DateTimeImmutable('now', new \DateTimeZone('America/Caracas'));
        $this->paragraph('Copia de registros clínicos · Exportada: ' . $ahora->format('d/m/Y H:i'));
        $this->heading('IDENTIFICACIÓN DE LA PACIENTE');
        $this->identificacion($p);
        $this->campos($p, ['direccion'=>'Dirección','ocupacion'=>'Oficio / ocupación','telefono'=>'Teléfono','correo'=>'Correo']);
        foreach (['representantes'=>['REPRESENTANTES', ['nombres'=>'Nombres','apellidos'=>'Apellidos','parentesco_o_vinculo'=>'Vínculo','telefono'=>'Teléfono']], 'alergias'=>['ALERGIAS', ['sustancia'=>'Sustancia','reaccion'=>'Reacción','estado'=>'Estado','gravedad'=>'Gravedad','observaciones'=>'Observaciones']], 'antecedentes'=>['ANTECEDENTES GENERALES REGISTRADOS', ['categoria'=>'Categoría','descripcion'=>'Descripción','fecha_inicio'=>'Desde','fecha_fin'=>'Hasta','observaciones'=>'Observaciones']]] as $clave => [$titulo, $campos]) {
            $this->heading($titulo);
            if (empty($datos[$clave])) $this->paragraph($clave === 'alergias' ? 'Sin registros; no confirma ausencia de alergias.' : 'Sin registros.');
            foreach ($datos[$clave] ?? [] as $fila) { $this->campos($fila, $campos); $this->Ln(2); }
        }
        $this->heading('ATENCIONES CLÍNICAS');
        if (empty($datos['consultas'])) $this->paragraph('Sin consultas activas registradas.');
        foreach ($datos['consultas'] ?? [] as $c) {
            $this->heading('CONSULTA #' . $c['id_consulta'] . ' · ' . self::fecha($c['fecha_atencion']));
            $this->campos($c, ['profesional'=>'Profesional','estado'=>'Estado','referido_por'=>'Referida por / procedencia']);
            $this->heading('ANTECEDENTES GINECOLÓGICOS Y OBSTÉTRICOS');
            $this->antecedentesGinecologicos(array_merge($p, $c));
            $this->heading('MOTIVO DE CONSULTA'); $this->paragraph(self::valor($c['motivo']));
            $this->heading('EXAMEN FÍSICO');
            $this->campos($c, ['examen_fisico'=>'Descripción','altura_cm'=>'Altura registrada (cm)','peso_kg'=>'Peso (kg)','tension_sistolica'=>'Tensión sistólica (mmHg)','tension_diastolica'=>'Tensión diastólica (mmHg)','evaluacion'=>'Observaciones de evaluación','notas'=>'Notas clínicas']);
            $this->heading('ESTUDIOS: CITOLOGÍA, TRANSVAGINAL Y OTROS');
            if (empty($c['estudios'])) $this->paragraph('Sin estudios registrados en esta consulta.');
            foreach ($c['estudios'] ?? [] as $e) {
                $this->paragraph($e['nombre'] . ' · #' . $e['id_estudio'] . ' · ' . self::fecha($e['fecha_estudio']) . ' · ' . $e['estado']);
                $this->paragraph(self::valor($e['observaciones']));
                foreach ($e['hallazgos'] ?? [] as $h) {
                    $this->hallazgoEstudio($h);
                }
            }
            foreach ($c['informes'] ?? [] as $i) {
                $this->heading($i['tipo'] . ' · INFORME #' . $i['id_informe'] . ' v' . $i['numero_version']);
                $this->paragraph('Estado: ' . $i['estado'] . ' | Emisión: ' . self::fecha($i['fecha_emision']));
                foreach ($i['secciones'] as $s) $this->seccionInforme($s);
                $this->paragraph('Conclusión del estudio: ' . self::valor($i['conclusion']));
                foreach ($i['diagnosticos'] as $d) $this->paragraph('Diagnóstico del informe: ' . $d['descripcion']);
                if ($i['recomendaciones']) $this->paragraph('Recomendaciones del estudio: ' . $i['recomendaciones']);
            }
            $this->heading('DIAGNÓSTICO CLÍNICO'); $this->paragraph(self::valor($c['diagnostico_clinico']));
            $this->heading('TRATAMIENTO Y RECOMENDACIONES');
            $this->paragraph(self::valor($c['recomendaciones']));
            foreach ($c['prescripciones'] ?? [] as $pr) {
                $this->campos($pr, ['nombre'=>'Medicamento','presentacion'=>'Presentación','indicacion'=>'Indicación','dosis'=>'Dosis','via_administracion'=>'Vía','frecuencia'=>'Frecuencia','duracion'=>'Duración','observaciones'=>'Observaciones']);
                $this->Ln(2);
            }
            $this->heading('PRÓXIMA CITA INDICADA'); $this->paragraph(self::fecha($c['proxima_cita']));
            $this->campos($c, ['procedimiento_proxima_visita'=>'Procedimiento previsto para la próxima visita']);
        }
        $this->heading('CITAS REGISTRADAS EN AGENDA');
        if (empty($datos['citas'])) $this->paragraph('Sin citas registradas.');
        foreach ($datos['citas'] ?? [] as $cita) {
            $this->paragraph(self::fecha($cita['inicio']) . ' | ' . $cita['estado'] . ' | ' . $cita['profesional']);
            $this->paragraph('Motivo: ' . self::valor($cita['motivo']));
        }
        $this->heading('ANOTACIONES ADICIONALES');
        if (empty($datos['historia'])) $this->paragraph('Sin anotaciones adicionales.');
        foreach ($datos['historia'] ?? [] as $h) {
            $this->paragraph(self::fecha($h['fecha']) . ' | ' . $h['titulo'] . ' | ' . $h['profesional']);
            $this->paragraph($h['contenido']);
        }
        $this->firma();
    }
}
