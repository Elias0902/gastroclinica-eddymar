-- Extensión obstétrica. Ejecutar en gastroclinica_negocio.
CREATE TABLE IF NOT EXISTS embarazos (
 id_embarazo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_paciente INT UNSIGNED NOT NULL,
 fum DATE NULL, fpp DATE NULL,
 fecha_inicio_control DATE NOT NULL, fecha_fin DATE NULL,
 tipo_fin ENUM('en_curso','parto','cesarea','aborto','ectopico','perdida') NOT NULL DEFAULT 'en_curso',
 gestas SMALLINT UNSIGNED NULL, partos SMALLINT UNSIGNED NULL,
 cesareas SMALLINT UNSIGNED NULL, abortos SMALLINT UNSIGNED NULL,
 peso_previo_kg DECIMAL(6,2) NULL, talla_cm DECIMAL(5,2) NULL,
 riesgo ENUM('bajo','medio','alto') NULL,
 motivo_riesgo TEXT NULL, observaciones TEXT NULL, activo TINYINT NOT NULL DEFAULT 1,
 version INT UNSIGNED NOT NULL DEFAULT 1,
 KEY ix_embarazo_paciente (id_paciente,fecha_inicio_control),
 FOREIGN KEY (id_paciente) REFERENCES pacientes(id_persona)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS controles_prenatales (
 id_control INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_embarazo INT UNSIGNED NOT NULL, id_consulta INT UNSIGNED NOT NULL UNIQUE,
 eg_semanas SMALLINT UNSIGNED NULL, eg_dias TINYINT UNSIGNED NULL,
 peso_kg DECIMAL(6,2) NULL, talla_cm DECIMAL(5,2) NULL,
 ta_sistolica SMALLINT UNSIGNED NULL, ta_diastolica SMALLINT UNSIGNED NULL,
 altura_uterina_cm DECIMAL(5,2) NULL,
 presentacion ENUM('cefalica','podalica','transversa','no_determinada') NULL,
 fcf SMALLINT UNSIGNED NULL, movimientos_fetales TINYINT NULL,
 edema ENUM('ausente','leve','moderado','severo','no_evaluado') NULL,
 observaciones TEXT NULL, version INT UNSIGNED NOT NULL DEFAULT 1,
 FOREIGN KEY (id_embarazo) REFERENCES embarazos(id_embarazo),
 FOREIGN KEY (id_consulta) REFERENCES consultas(id_consulta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS datos_obstetricos_estudio (
 id_dato INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 id_estudio INT UNSIGNED NOT NULL UNIQUE, id_embarazo INT UNSIGNED NOT NULL,
 eg_semanas SMALLINT UNSIGNED NULL, eg_dias TINYINT UNSIGNED NULL,
 peso_fetal_g DECIMAL(8,2) NULL,
 presentacion ENUM('cefalica','podalica','transversa','no_determinada') NULL,
 placenta_localizacion VARCHAR(150) NULL, placenta_grado VARCHAR(50) NULL,
 liquido_amniotico VARCHAR(150) NULL, ila_cm DECIMAL(6,2) NULL,
 fcf SMALLINT UNSIGNED NULL, doppler_umbilical TEXT NULL, doppler_cerebral TEXT NULL,
 observaciones TEXT NULL, conclusion TEXT NULL, recomendaciones TEXT NULL,
 id_informe INT UNSIGNED NULL UNIQUE, version INT UNSIGNED NOT NULL DEFAULT 1,
 FOREIGN KEY (id_embarazo) REFERENCES embarazos(id_embarazo),
 FOREIGN KEY (id_estudio) REFERENCES estudios(id_estudio),
 FOREIGN KEY (id_informe) REFERENCES informes(id_informe)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS documentos_embarazo (
 id_documento INT UNSIGNED PRIMARY KEY, id_embarazo INT UNSIGNED NOT NULL,
 FOREIGN KEY (id_documento) REFERENCES documentos_clinicos(id_documento),
 FOREIGN KEY (id_embarazo) REFERENCES embarazos(id_embarazo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Conserva los valores originales del catálogo de documentos.
ALTER TABLE documentos_clinicos MODIFY tipo ENUM('reposo','constancia','indicacion','otro','constancia_embarazo') NOT NULL;
INSERT INTO tipos_estudio (nombre,descripcion) VALUES
 ('Ecosonograma obstétrico','Estudio obstétrico'),
 ('Perfil biofísico fetal','Evaluación fetal'),
 ('Doppler fetal','Evaluación Doppler fetal'),
 ('Cardiotocografía','Registro fetal'),
 ('Ecografía morfológica','Evaluación morfológica fetal')
ON DUPLICATE KEY UPDATE nombre=VALUES(nombre);
