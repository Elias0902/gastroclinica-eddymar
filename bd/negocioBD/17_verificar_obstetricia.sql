SELECT COUNT(*) AS embarazos FROM embarazos;
SELECT tipo_fin, COUNT(*) AS cantidad FROM embarazos GROUP BY tipo_fin;
SELECT COUNT(*) AS controles FROM controles_prenatales;
SELECT COUNT(*) AS estudios_obstetricos FROM datos_obstetricos_estudio;
SELECT COUNT(*) AS constancias FROM documentos_embarazo;
-- Ambas consultas deben devolver cero filas.
SELECT cp.id_control FROM controles_prenatales cp JOIN embarazos e ON e.id_embarazo=cp.id_embarazo JOIN consultas c ON c.id_consulta=cp.id_consulta WHERE c.id_paciente<>e.id_paciente;
SELECT o.id_dato FROM datos_obstetricos_estudio o JOIN embarazos e ON e.id_embarazo=o.id_embarazo JOIN estudios es ON es.id_estudio=o.id_estudio JOIN consultas c ON c.id_consulta=es.id_consulta WHERE c.id_paciente<>e.id_paciente;
