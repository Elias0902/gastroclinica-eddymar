-- Campos de cada atención; no se sobreescriben consultas anteriores.
ALTER TABLE consultas ADD COLUMN IF NOT EXISTS referido_por VARCHAR(255) NULL;
ALTER TABLE consultas ADD COLUMN IF NOT EXISTS diagnostico_clinico TEXT NULL;
ALTER TABLE consultas ADD COLUMN IF NOT EXISTS recomendaciones TEXT NULL;
ALTER TABLE consultas ADD COLUMN IF NOT EXISTS proxima_cita DATETIME NULL;
ALTER TABLE consultas ADD COLUMN IF NOT EXISTS procedimiento_proxima_visita TEXT NULL;
ALTER TABLE evaluaciones_consulta ADD COLUMN IF NOT EXISTS antecedentes_ginecologicos TEXT NULL;
ALTER TABLE evaluaciones_consulta ADD COLUMN IF NOT EXISTS antecedentes_obstetricos TEXT NULL;
ALTER TABLE evaluaciones_consulta ADD COLUMN IF NOT EXISTS examen_fisico TEXT NULL;
ALTER TABLE evaluaciones_consulta ADD COLUMN IF NOT EXISTS partos SMALLINT UNSIGNED NULL;
