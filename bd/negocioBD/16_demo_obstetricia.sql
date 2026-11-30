-- Ejemplos ficticios identificados como DEMO. Requiere 15_obstetricia.sql y un profesional.
SET NAMES utf8mb4;
START TRANSACTION;
INSERT INTO personas (tipo_documento,numero_documento,nombres,apellidos,fecha_nacimiento)
SELECT 'DEMO','OB-001','[DEMO] Elena','Obstetricia','1996-03-12'
WHERE NOT EXISTS (SELECT 1 FROM personas WHERE tipo_documento='DEMO' AND numero_documento='OB-001');
INSERT INTO personas (tipo_documento,numero_documento,nombres,apellidos,fecha_nacimiento)
SELECT 'DEMO','OB-002','[DEMO] Paula','Obstetricia','1993-08-20'
WHERE NOT EXISTS (SELECT 1 FROM personas WHERE tipo_documento='DEMO' AND numero_documento='OB-002');
INSERT INTO pacientes (id_persona,numero_historia)
SELECT pe.id_persona,CONCAT('HC-',pe.numero_documento) FROM personas pe
WHERE pe.tipo_documento='DEMO' AND pe.numero_documento IN ('OB-001','OB-002')
AND NOT EXISTS(SELECT 1 FROM pacientes p WHERE p.id_persona=pe.id_persona);
SET @ob1=(SELECT id_persona FROM personas WHERE tipo_documento='DEMO' AND numero_documento='OB-001');
SET @ob2=(SELECT id_persona FROM personas WHERE tipo_documento='DEMO' AND numero_documento='OB-002');
SET @pro=(SELECT MIN(id_persona) FROM profesionales);
INSERT INTO embarazos (id_paciente,fum,fpp,fecha_inicio_control,tipo_fin,gestas,partos,cesareas,abortos,peso_previo_kg,talla_cm,observaciones)
SELECT @ob1,'2026-07-01',DATE_ADD('2026-07-01',INTERVAL 280 DAY),'2026-09-02','en_curso',1,0,0,0,60,162,'[DEMO] Embarazo en curso'
WHERE NOT EXISTS(SELECT 1 FROM embarazos WHERE id_paciente=@ob1 AND observaciones='[DEMO] Embarazo en curso');
INSERT INTO embarazos (id_paciente,fum,fpp,fecha_inicio_control,fecha_fin,tipo_fin,gestas,partos,cesareas,abortos,observaciones)
SELECT @ob2,'2025-07-01',DATE_ADD('2025-07-01',INTERVAL 280 DAY),'2025-09-02','2026-04-07','parto',2,1,0,0,'[DEMO] Embarazo finalizado'
WHERE NOT EXISTS(SELECT 1 FROM embarazos WHERE id_paciente=@ob2 AND observaciones='[DEMO] Embarazo finalizado');
SET @e1=(SELECT id_embarazo FROM embarazos WHERE id_paciente=@ob1 AND observaciones='[DEMO] Embarazo en curso' LIMIT 1);
SET @e2=(SELECT id_embarazo FROM embarazos WHERE id_paciente=@ob2 AND observaciones='[DEMO] Embarazo finalizado' LIMIT 1);
INSERT INTO consultas (id_paciente,id_profesional,fecha_atencion,estado,motivo)
SELECT @ob1,@pro,'2026-09-02 10:00:00','finalizada','[DEMO OB] Control 1'
WHERE NOT EXISTS(SELECT 1 FROM consultas WHERE id_paciente=@ob1 AND motivo='[DEMO OB] Control 1');
INSERT INTO consultas (id_paciente,id_profesional,fecha_atencion,estado,motivo)
SELECT @ob1,@pro,'2026-11-20 10:00:00','finalizada','[DEMO OB] Control 2'
WHERE NOT EXISTS(SELECT 1 FROM consultas WHERE id_paciente=@ob1 AND motivo='[DEMO OB] Control 2');
INSERT INTO consultas (id_paciente,id_profesional,fecha_atencion,estado,motivo)
SELECT @ob2,@pro,'2026-03-03 10:00:00','finalizada','[DEMO OB] Control histórico'
WHERE NOT EXISTS(SELECT 1 FROM consultas WHERE id_paciente=@ob2 AND motivo='[DEMO OB] Control histórico');
SET @c1=(SELECT id_consulta FROM consultas WHERE id_paciente=@ob1 AND motivo='[DEMO OB] Control 1' LIMIT 1);
SET @c2=(SELECT id_consulta FROM consultas WHERE id_paciente=@ob1 AND motivo='[DEMO OB] Control 2' LIMIT 1);
SET @c3=(SELECT id_consulta FROM consultas WHERE id_paciente=@ob2 AND motivo='[DEMO OB] Control histórico' LIMIT 1);
INSERT INTO controles_prenatales (id_embarazo,id_consulta,eg_semanas,eg_dias,peso_kg,talla_cm,ta_sistolica,ta_diastolica,observaciones)
SELECT @e1,@c1,FLOOR(DATEDIFF('2026-09-02','2026-07-01')/7),MOD(DATEDIFF('2026-09-02','2026-07-01'),7),61,162,110,70,'[DEMO] Primer control'
WHERE NOT EXISTS(SELECT 1 FROM controles_prenatales WHERE id_consulta=@c1);
INSERT INTO controles_prenatales (id_embarazo,id_consulta,eg_semanas,eg_dias,peso_kg,talla_cm,ta_sistolica,ta_diastolica,observaciones)
SELECT @e1,@c2,FLOOR(DATEDIFF('2026-11-20','2026-07-01')/7),MOD(DATEDIFF('2026-11-20','2026-07-01'),7),65,162,112,72,'[DEMO] Segundo control'
WHERE NOT EXISTS(SELECT 1 FROM controles_prenatales WHERE id_consulta=@c2);
INSERT INTO controles_prenatales (id_embarazo,id_consulta,eg_semanas,eg_dias,observaciones)
SELECT @e2,@c3,FLOOR(DATEDIFF('2026-03-03','2025-07-01')/7),MOD(DATEDIFF('2026-03-03','2025-07-01'),7),'[DEMO] Control histórico'
WHERE NOT EXISTS(SELECT 1 FROM controles_prenatales WHERE id_consulta=@c3);
SET @te=(SELECT id_tipo_estudio FROM tipos_estudio WHERE nombre='Ecosonograma obstétrico');
INSERT INTO estudios (id_consulta,id_tipo_estudio,fecha_estudio,estado,observaciones)
SELECT @c1,@te,'2026-09-02 10:30:00','realizado','[DEMO OB] Eco 1'
WHERE NOT EXISTS(SELECT 1 FROM estudios WHERE id_consulta=@c1 AND observaciones='[DEMO OB] Eco 1');
INSERT INTO estudios (id_consulta,id_tipo_estudio,fecha_estudio,estado,observaciones)
SELECT @c2,@te,'2026-11-20 10:30:00','realizado','[DEMO OB] Eco 2'
WHERE NOT EXISTS(SELECT 1 FROM estudios WHERE id_consulta=@c2 AND observaciones='[DEMO OB] Eco 2');
INSERT INTO datos_obstetricos_estudio (id_estudio,id_embarazo,eg_semanas,eg_dias,observaciones,conclusion)
SELECT es.id_estudio,@e1,cp.eg_semanas,cp.eg_dias,'[DEMO] Evaluación fetal de ejemplo','[DEMO] Conclusión pendiente de revisión médica'
FROM estudios es JOIN controles_prenatales cp ON cp.id_consulta=es.id_consulta
WHERE es.observaciones IN ('[DEMO OB] Eco 1','[DEMO OB] Eco 2') AND cp.id_embarazo=@e1
AND NOT EXISTS(SELECT 1 FROM datos_obstetricos_estudio o WHERE o.id_estudio=es.id_estudio);
INSERT INTO documentos_clinicos (id_consulta,tipo,contenido,estado)
SELECT @c2,'constancia_embarazo','[DEMO] Constancia ficticia para probar el módulo de obstetricia. Pendiente de revisión y emisión por la doctora.','borrador'
WHERE NOT EXISTS(SELECT 1 FROM documentos_clinicos WHERE id_consulta=@c2 AND tipo='constancia_embarazo');
INSERT INTO documentos_embarazo (id_documento,id_embarazo)
SELECT d.id_documento,@e1 FROM documentos_clinicos d WHERE d.id_consulta=@c2 AND d.tipo='constancia_embarazo'
AND NOT EXISTS(SELECT 1 FROM documentos_embarazo de WHERE de.id_documento=d.id_documento);
COMMIT;
