<?php

namespace App\Natys\Models;

use PDO;

/** Listados del esquema gastroclinica_negocio, sin operaciones de escritura. */
class ListadoNegocioClinico extends ListadoClinico
{
    protected function conexion(): PDO
    {
        return $this->getConnectionNegocio();
    }

    protected function consultas(): array
    {
        return [
            'pacientes' => [
                'select' => "p.numero_historia, CONCAT(pe.nombres, ' ', pe.apellidos), CONCAT_WS('-', pe.tipo_documento, pe.numero_documento), pe.fecha_nacimiento, pe.telefono, (SELECT GROUP_CONCAT(CONCAT(r.nombres, ' ', r.apellidos) SEPARATOR ', ') FROM representantes_paciente rp JOIN personas r ON r.id_persona = rp.id_representante WHERE rp.id_paciente = p.id_persona AND (rp.fecha_fin IS NULL OR rp.fecha_fin >= CURDATE())), IF(pe.activo = 1, 'Activo', 'Inactivo'), p.id_persona",
                'from' => 'FROM pacientes p JOIN personas pe ON pe.id_persona = p.id_persona',
                'active' => 'pe.activo',
                'order' => 'p.id_persona DESC',
            ],
            'profesionales' => [
                'select' => "CONCAT(pe.nombres, ' ', pe.apellidos), pr.especialidad, pr.numero_mpps, pr.numero_colegio, pe.telefono, IF(pe.activo = 1, 'Activo', 'Inactivo'), pr.id_persona",
                'from' => 'FROM profesionales pr JOIN personas pe ON pe.id_persona = pr.id_persona',
                'active' => 'pe.activo',
                'order' => 'pr.id_persona DESC',
            ],
            'tipos_estudio' => [
                'select' => "te.nombre, te.descripcion, IF(te.activo = 1, 'Activo', 'Inactivo'), te.id_tipo_estudio",
                'from' => 'FROM tipos_estudio te',
                'active' => 'te.activo',
                'order' => 'te.nombre ASC',
            ],
            'medicamentos' => [
                'select' => "m.nombre, m.presentacion, IF(m.activo = 1, 'Activo', 'Inactivo'), m.id_medicamento",
                'from' => 'FROM medicamentos m',
                'active' => 'm.activo',
                'order' => 'm.nombre ASC',
            ],
            'citas' => [
                'select' => "c.inicio, CONCAT(pa.nombres, ' ', pa.apellidos), CONCAT(pr.nombres, ' ', pr.apellidos), c.motivo, c.estado, IF(c.activo = 1, 'Activo', 'Inactivo'), c.id_cita",
                'from' => 'FROM citas c JOIN personas pa ON pa.id_persona = c.id_paciente JOIN personas pr ON pr.id_persona = c.id_profesional',
                'active' => 'c.activo',
                'order' => 'c.inicio DESC, c.id_cita DESC',
            ],
            'consultas' => [
                'select' => "c.fecha_atencion, CONCAT(pa.nombres, ' ', pa.apellidos), CONCAT(pr.nombres, ' ', pr.apellidos), c.motivo, c.estado, IF(c.activo = 1, 'Activo', 'Inactivo'), c.id_consulta",
                'from' => 'FROM consultas c JOIN personas pa ON pa.id_persona = c.id_paciente JOIN personas pr ON pr.id_persona = c.id_profesional',
                'active' => 'c.activo',
                'order' => 'c.fecha_atencion DESC, c.id_consulta DESC',
            ],
            'estudios' => [
                'select' => "e.fecha_estudio, CONCAT(pa.nombres, ' ', pa.apellidos), te.nombre, e.id_consulta, e.estado, IF(e.activo = 1, 'Activo', 'Inactivo'), e.id_estudio",
                'from' => 'FROM estudios e JOIN consultas c ON c.id_consulta = e.id_consulta JOIN personas pa ON pa.id_persona = c.id_paciente JOIN tipos_estudio te ON te.id_tipo_estudio = e.id_tipo_estudio',
                'active' => 'e.activo',
                'order' => 'e.fecha_estudio DESC, e.id_estudio DESC',
            ],
            'informes' => [
                'select' => "COALESCE((SELECT vi.fecha_emision FROM versiones_informe vi WHERE vi.id_informe = i.id_informe ORDER BY vi.numero_version DESC LIMIT 1), 'Sin emitir'), CONCAT(pa.nombres, ' ', pa.apellidos), i.tipo, COALESCE((SELECT vi.numero_version FROM versiones_informe vi WHERE vi.id_informe = i.id_informe ORDER BY vi.numero_version DESC LIMIT 1), 0), COALESCE((SELECT vi.estado FROM versiones_informe vi WHERE vi.id_informe = i.id_informe ORDER BY vi.numero_version DESC LIMIT 1), 'Sin versión'), IF(i.activo = 1, 'Activo', 'Inactivo'), i.id_informe",
                'from' => 'FROM informes i JOIN consultas c ON c.id_consulta = i.id_consulta JOIN personas pa ON pa.id_persona = c.id_paciente',
                'active' => 'i.activo',
                'order' => 'i.id_informe DESC',
            ],
            'imagenes' => [
                'select' => "im.fecha_registro, CONCAT(pa.nombres, ' ', pa.apellidos), im.id_estudio, im.descripcion, im.tipo_mime, IF(im.activo = 1, 'Activo', 'Inactivo'), im.id_imagen",
                'from' => 'FROM imagenes_estudio im JOIN estudios e ON e.id_estudio = im.id_estudio JOIN consultas c ON c.id_consulta = e.id_consulta JOIN personas pa ON pa.id_persona = c.id_paciente',
                'active' => 'im.activo',
                'order' => 'im.fecha_registro DESC, im.id_imagen DESC',
            ],
            'prescripciones' => [
                'select' => "p.fecha_prescripcion, CONCAT(pa.nombres, ' ', pa.apellidos), CONCAT(pr.nombres, ' ', pr.apellidos), (SELECT GROUP_CONCAT(m.nombre SEPARATOR ', ') FROM detalle_prescripcion dp JOIN medicamentos m ON m.id_medicamento = dp.id_medicamento WHERE dp.id_prescripcion = p.id_prescripcion), p.observaciones, IF(p.activo = 1, 'Activo', 'Inactivo'), p.id_prescripcion",
                'from' => 'FROM prescripciones p JOIN consultas c ON c.id_consulta = p.id_consulta JOIN personas pa ON pa.id_persona = c.id_paciente JOIN personas pr ON pr.id_persona = c.id_profesional',
                'active' => 'p.activo',
                'order' => 'p.fecha_prescripcion DESC, p.id_prescripcion DESC',
            ],
            'documentos' => [
                'select' => "d.fecha_emision, CONCAT(pa.nombres, ' ', pa.apellidos), d.tipo, CONCAT_WS(' — ', d.fecha_desde, d.fecha_hasta), d.estado, IF(d.activo = 1, 'Activo', 'Inactivo'), d.id_documento",
                'from' => 'FROM documentos_clinicos d JOIN consultas c ON c.id_consulta = d.id_consulta JOIN personas pa ON pa.id_persona = c.id_paciente',
                'active' => 'd.activo',
                'order' => 'd.id_documento DESC',
            ],
            'historia' => [
                'select' => 'h.fecha, h.paciente, h.evento, h.profesional, h.referencia',
                'from' => "FROM (
                    SELECT c.fecha_atencion AS fecha, CONCAT(pa.nombres, ' ', pa.apellidos) AS paciente, 'Consulta' AS evento, CONCAT(pr.nombres, ' ', pr.apellidos) AS profesional, CONCAT('Consulta #', c.id_consulta) AS referencia
                    FROM consultas c JOIN personas pa ON pa.id_persona = c.id_paciente JOIN personas pr ON pr.id_persona = c.id_profesional
                    UNION ALL
                    SELECT e.fecha_estudio, CONCAT(pa.nombres, ' ', pa.apellidos), CONCAT('Estudio: ', te.nombre), CONCAT(pr.nombres, ' ', pr.apellidos), CONCAT('Estudio #', e.id_estudio)
                    FROM estudios e JOIN tipos_estudio te ON te.id_tipo_estudio = e.id_tipo_estudio JOIN consultas c ON c.id_consulta = e.id_consulta JOIN personas pa ON pa.id_persona = c.id_paciente JOIN personas pr ON pr.id_persona = c.id_profesional
                    UNION ALL
                    SELECT d.fecha_emision, CONCAT(pa.nombres, ' ', pa.apellidos), CONCAT('Documento: ', d.tipo), CONCAT(pr.nombres, ' ', pr.apellidos), CONCAT('Documento #', d.id_documento)
                    FROM documentos_clinicos d JOIN consultas c ON c.id_consulta = d.id_consulta JOIN personas pa ON pa.id_persona = c.id_paciente JOIN personas pr ON pr.id_persona = c.id_profesional
                    UNION ALL
                    SELECT vi.fecha_emision, CONCAT(pa.nombres, ' ', pa.apellidos), CONCAT('Informe: ', i.tipo), CONCAT(pr.nombres, ' ', pr.apellidos), CONCAT('Informe #', i.id_informe, ' v', vi.numero_version)
                    FROM versiones_informe vi JOIN informes i ON i.id_informe = vi.id_informe JOIN consultas c ON c.id_consulta = i.id_consulta JOIN personas pa ON pa.id_persona = c.id_paciente JOIN personas pr ON pr.id_persona = c.id_profesional
                    WHERE vi.estado = 'emitido'
                ) h",
                'order' => 'h.fecha DESC, h.referencia DESC',
            ],
            'reportes_clinicos' => [
                'select' => 'r.periodo, r.consultas, r.estudios, r.informes',
                'from' => "FROM (
                    SELECT meses.periodo,
                        (SELECT COUNT(*) FROM consultas c WHERE DATE_FORMAT(c.fecha_atencion, '%Y-%m') = meses.periodo) AS consultas,
                        (SELECT COUNT(*) FROM estudios e WHERE DATE_FORMAT(e.fecha_estudio, '%Y-%m') = meses.periodo) AS estudios,
                        (SELECT COUNT(*) FROM versiones_informe vi WHERE vi.estado = 'emitido' AND DATE_FORMAT(vi.fecha_emision, '%Y-%m') = meses.periodo) AS informes
                    FROM (
                        SELECT DATE_FORMAT(fecha_atencion, '%Y-%m') AS periodo FROM consultas
                        UNION SELECT DATE_FORMAT(fecha_estudio, '%Y-%m') FROM estudios
                        UNION SELECT DATE_FORMAT(fecha_emision, '%Y-%m') FROM versiones_informe WHERE estado = 'emitido'
                    ) meses
                ) r",
                'order' => 'r.periodo DESC',
            ],
        ];
    }
}
