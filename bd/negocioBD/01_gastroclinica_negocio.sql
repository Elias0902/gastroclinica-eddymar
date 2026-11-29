-- Importar en servidor MariaDB 10.4+; requiere permiso CREATE DATABASE.
-- Usar solamente una base nueva llamada gastroclinica_negocio.
CREATE DATABASE IF NOT EXISTS gastroclinica_negocio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gastroclinica_negocio;

-- Esquema de negocio clínico para MariaDB 10.4 / InnoDB / utf8mb4.
-- Importar en una base nueva y vacía. No contiene información real de pacientes.
-- No contiene datos de pacientes ni requiere el esquema de seguridad.
-- Las claves foráneas restringen la eliminación; conservar el historial clínico.
-- Las fechas, autorizaciones y transiciones de estado requieren validación de aplicación.
SET NAMES utf8mb4;

CREATE TABLE personas (
  id_persona INT UNSIGNED NOT NULL AUTO_INCREMENT,
  tipo_documento VARCHAR(20) NULL,
  numero_documento VARCHAR(40) NULL,
  nombres VARCHAR(120) NOT NULL,
  apellidos VARCHAR(120) NOT NULL,
  fecha_nacimiento DATE NULL,
  telefono VARCHAR(40) NULL,
  correo VARCHAR(190) NULL,
  direccion VARCHAR(255) NULL,
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id_persona),
  UNIQUE KEY uq_persona_documento (tipo_documento, numero_documento),
  CONSTRAINT ck_persona_documento CHECK ((tipo_documento IS NULL AND numero_documento IS NULL) OR (tipo_documento IS NOT NULL AND numero_documento IS NOT NULL)),
  CONSTRAINT ck_persona_documento_no_vacio CHECK (tipo_documento IS NULL OR (CHAR_LENGTH(TRIM(tipo_documento)) > 0 AND CHAR_LENGTH(TRIM(numero_documento)) > 0)),
  CONSTRAINT ck_persona_activo CHECK (activo IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Un menor puede no tener documento; su edad se calcula desde fecha_nacimiento.
CREATE TABLE pacientes (
  id_persona INT UNSIGNED NOT NULL,
  numero_historia VARCHAR(40) NULL,
  edad_menarquia SMALLINT UNSIGNED NULL,
  edad_menopausia SMALLINT UNSIGNED NULL,
  observaciones_administrativas TEXT NULL,
  PRIMARY KEY (id_persona),
  UNIQUE KEY uq_paciente_historia (numero_historia),
  CONSTRAINT fk_paciente_persona FOREIGN KEY (id_persona) REFERENCES personas(id_persona)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE profesionales (
  id_persona INT UNSIGNED NOT NULL,
  numero_mpps VARCHAR(40) NULL,
  numero_colegio VARCHAR(40) NULL,
  especialidad VARCHAR(120) NULL,
  PRIMARY KEY (id_persona),
  UNIQUE KEY uq_profesional_mpps (numero_mpps),
  CONSTRAINT fk_profesional_persona FOREIGN KEY (id_persona) REFERENCES personas(id_persona)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Una persona puede representar a varios pacientes y viceversa; también puede ser paciente.
CREATE TABLE representantes_paciente (
  id_representacion INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_paciente INT UNSIGNED NOT NULL,
  id_representante INT UNSIGNED NOT NULL,
  parentesco_o_vinculo VARCHAR(100) NOT NULL,
  fecha_inicio DATE NULL,
  fecha_fin DATE NULL,
  observaciones TEXT NULL,
  PRIMARY KEY (id_representacion),
  KEY ix_representacion_paciente (id_paciente),
  KEY ix_representacion_representante (id_representante),
  CONSTRAINT fk_representacion_paciente FOREIGN KEY (id_paciente) REFERENCES pacientes(id_persona),
  CONSTRAINT fk_representacion_persona FOREIGN KEY (id_representante) REFERENCES personas(id_persona),
  CONSTRAINT ck_representacion_distinta CHECK (id_paciente <> id_representante),
  CONSTRAINT ck_representacion_fechas CHECK (fecha_fin IS NULL OR fecha_inicio IS NULL OR fecha_fin >= fecha_inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE citas (
  id_cita INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_paciente INT UNSIGNED NOT NULL,
  id_profesional INT UNSIGNED NOT NULL,
  inicio DATETIME NOT NULL,
  fin DATETIME NULL,
  estado ENUM('programada','confirmada','atendida','cancelada','no_asistio') NOT NULL DEFAULT 'programada',
  motivo VARCHAR(255) NULL,
  observaciones TEXT NULL,
  PRIMARY KEY (id_cita),
  UNIQUE KEY uq_cita_paciente (id_cita, id_paciente),
  KEY ix_cita_agenda (id_profesional, inicio),
  KEY ix_cita_paciente_fecha (id_paciente, inicio),
  CONSTRAINT fk_cita_paciente FOREIGN KEY (id_paciente) REFERENCES pacientes(id_persona),
  CONSTRAINT fk_cita_profesional FOREIGN KEY (id_profesional) REFERENCES profesionales(id_persona),
  CONSTRAINT ck_cita_horario CHECK (fin IS NULL OR fin > inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE consultas (
  id_consulta INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_paciente INT UNSIGNED NOT NULL,
  id_profesional INT UNSIGNED NOT NULL,
  id_cita INT UNSIGNED NULL,
  fecha_atencion DATETIME NOT NULL,
  estado ENUM('en_curso','finalizada','anulada') NOT NULL DEFAULT 'en_curso',
  motivo TEXT NULL,
  notas TEXT NULL,
  PRIMARY KEY (id_consulta),
  UNIQUE KEY uq_consulta_cita (id_cita),
  KEY ix_consulta_paciente_fecha (id_paciente, fecha_atencion),
  CONSTRAINT fk_consulta_paciente FOREIGN KEY (id_paciente) REFERENCES pacientes(id_persona),
  CONSTRAINT fk_consulta_profesional FOREIGN KEY (id_profesional) REFERENCES profesionales(id_persona),
  CONSTRAINT fk_consulta_cita_paciente FOREIGN KEY (id_cita, id_paciente) REFERENCES citas(id_cita, id_paciente)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Medidas y antecedentes gineco-obstétricos se registran por consulta; no se sobreescribe la historia.
CREATE TABLE evaluaciones_consulta (
  id_consulta INT UNSIGNED NOT NULL,
  altura_cm DECIMAL(5,2) NULL,
  peso_kg DECIMAL(6,2) NULL,
  tension_sistolica SMALLINT UNSIGNED NULL,
  tension_diastolica SMALLINT UNSIGNED NULL,
  fecha_ultima_menstruacion DATE NULL,
  gestas SMALLINT UNSIGNED NULL,
  cesareas SMALLINT UNSIGNED NULL,
  abortos SMALLINT UNSIGNED NULL,
  observaciones TEXT NULL,
  PRIMARY KEY (id_consulta),
  CONSTRAINT fk_evaluacion_consulta FOREIGN KEY (id_consulta) REFERENCES consultas(id_consulta),
  CONSTRAINT ck_evaluacion_altura CHECK (altura_cm IS NULL OR altura_cm > 0),
  CONSTRAINT ck_evaluacion_peso CHECK (peso_kg IS NULL OR peso_kg > 0),
  CONSTRAINT ck_evaluacion_tension CHECK ((tension_sistolica IS NULL AND tension_diastolica IS NULL) OR (tension_sistolica IS NOT NULL AND tension_diastolica IS NOT NULL AND tension_sistolica > 0 AND tension_diastolica > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE antecedentes (
  id_antecedente INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_paciente INT UNSIGNED NOT NULL,
  categoria VARCHAR(100) NOT NULL,
  descripcion TEXT NOT NULL,
  fecha_inicio DATE NULL,
  fecha_fin DATE NULL,
  observaciones TEXT NULL,
  PRIMARY KEY (id_antecedente),
  KEY ix_antecedente_paciente (id_paciente),
  CONSTRAINT fk_antecedente_paciente FOREIGN KEY (id_paciente) REFERENCES pacientes(id_persona),
  CONSTRAINT ck_antecedente_fechas CHECK (fecha_fin IS NULL OR fecha_inicio IS NULL OR fecha_fin >= fecha_inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Cero registros no significa ausencia de alergias ni evaluación completa.
CREATE TABLE alergias (
  id_alergia INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_paciente INT UNSIGNED NOT NULL,
  sustancia VARCHAR(200) NOT NULL,
  reaccion TEXT NULL,
  gravedad VARCHAR(80) NULL,
  estado ENUM('activa','inactiva','no_confirmada') NOT NULL DEFAULT 'no_confirmada',
  observaciones TEXT NULL,
  PRIMARY KEY (id_alergia),
  KEY ix_alergia_paciente (id_paciente),
  CONSTRAINT fk_alergia_paciente FOREIGN KEY (id_paciente) REFERENCES pacientes(id_persona)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tipos_estudio (
  id_tipo_estudio INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(150) NOT NULL,
  descripcion TEXT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id_tipo_estudio),
  UNIQUE KEY uq_tipo_estudio_nombre (nombre),
  CONSTRAINT ck_tipo_estudio_activo CHECK (activo IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE estudios (
  id_estudio INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_consulta INT UNSIGNED NOT NULL,
  id_tipo_estudio INT UNSIGNED NOT NULL,
  fecha_estudio DATETIME NOT NULL,
  estado ENUM('pendiente','realizado','anulado') NOT NULL DEFAULT 'pendiente',
  observaciones TEXT NULL,
  PRIMARY KEY (id_estudio),
  UNIQUE KEY uq_estudio_consulta (id_estudio, id_consulta),
  KEY ix_estudio_consulta (id_consulta),
  CONSTRAINT fk_estudio_consulta FOREIGN KEY (id_consulta) REFERENCES consultas(id_consulta),
  CONSTRAINT fk_estudio_tipo FOREIGN KEY (id_tipo_estudio) REFERENCES tipos_estudio(id_tipo_estudio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Estructuras y lateralidad no se duplican en columnas; admite hallazgos excepcionales.
CREATE TABLE estructuras_anatomicas (
  id_estructura INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(150) NOT NULL,
  PRIMARY KEY (id_estructura),
  UNIQUE KEY uq_estructura_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE hallazgos_estudio (
  id_hallazgo INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_estudio INT UNSIGNED NOT NULL,
  id_estructura INT UNSIGNED NOT NULL,
  lateralidad ENUM('no_aplica','derecha','izquierda','bilateral','no_especificada') NOT NULL DEFAULT 'no_especificada',
  descripcion TEXT NOT NULL,
  PRIMARY KEY (id_hallazgo),
  KEY ix_hallazgo_estudio (id_estudio),
  CONSTRAINT fk_hallazgo_estudio FOREIGN KEY (id_estudio) REFERENCES estudios(id_estudio),
  CONSTRAINT fk_hallazgo_estructura FOREIGN KEY (id_estructura) REFERENCES estructuras_anatomicas(id_estructura)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE mediciones_hallazgo (
  id_medicion INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_hallazgo INT UNSIGNED NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  valor DECIMAL(12,3) NOT NULL,
  unidad VARCHAR(30) NOT NULL,
  PRIMARY KEY (id_medicion),
  KEY ix_medicion_hallazgo (id_hallazgo),
  CONSTRAINT fk_medicion_hallazgo FOREIGN KEY (id_hallazgo) REFERENCES hallazgos_estudio(id_hallazgo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE informes (
  id_informe INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_consulta INT UNSIGNED NOT NULL,
  tipo VARCHAR(100) NOT NULL,
  PRIMARY KEY (id_informe),
  UNIQUE KEY uq_informe_consulta (id_informe, id_consulta),
  KEY ix_informe_consulta (id_consulta),
  CONSTRAINT fk_informe_consulta FOREIGN KEY (id_consulta) REFERENCES consultas(id_consulta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Un informe puede referirse a varios estudios de la misma consulta.
-- El id_consulta repetido permite que las dos claves compuestas garanticen la coherencia.
CREATE TABLE informes_estudios (
  id_informe INT UNSIGNED NOT NULL,
  id_estudio INT UNSIGNED NOT NULL,
  id_consulta INT UNSIGNED NOT NULL,
  PRIMARY KEY (id_informe, id_estudio),
  CONSTRAINT fk_informe_estudio_informe FOREIGN KEY (id_informe, id_consulta) REFERENCES informes(id_informe, id_consulta),
  CONSTRAINT fk_informe_estudio_estudio FOREIGN KEY (id_estudio, id_consulta) REFERENCES estudios(id_estudio, id_consulta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Las versiones emitidas deben hacerse inmutables desde la aplicación; una corrección crea otra versión.
CREATE TABLE versiones_informe (
  id_version INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_informe INT UNSIGNED NOT NULL,
  numero_version INT UNSIGNED NOT NULL,
  estado ENUM('borrador','emitido','anulado') NOT NULL DEFAULT 'borrador',
  fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fecha_emision DATETIME NULL,
  conclusion TEXT NULL,
  recomendaciones TEXT NULL,
  PRIMARY KEY (id_version),
  UNIQUE KEY uq_version_informe (id_informe, numero_version),
  CONSTRAINT fk_version_informe FOREIGN KEY (id_informe) REFERENCES informes(id_informe),
  CONSTRAINT ck_version_numero CHECK (numero_version > 0),
  CONSTRAINT ck_version_emision CHECK (estado <> 'emitido' OR fecha_emision IS NOT NULL)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE secciones_informe (
  id_seccion INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_version INT UNSIGNED NOT NULL,
  orden SMALLINT UNSIGNED NOT NULL,
  titulo VARCHAR(150) NOT NULL,
  contenido LONGTEXT NOT NULL,
  PRIMARY KEY (id_seccion),
  UNIQUE KEY uq_seccion_orden (id_version, orden),
  CONSTRAINT fk_seccion_version FOREIGN KEY (id_version) REFERENCES versiones_informe(id_version)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE imagenes_estudio (
  id_imagen INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_estudio INT UNSIGNED NOT NULL,
  ruta_almacenamiento VARCHAR(500) NOT NULL,
  tipo_mime VARCHAR(100) NULL,
  descripcion VARCHAR(255) NULL,
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_imagen),
  UNIQUE KEY uq_imagen_ruta (ruta_almacenamiento),
  KEY ix_imagen_estudio (id_estudio),
  CONSTRAINT fk_imagen_estudio FOREIGN KEY (id_estudio) REFERENCES estudios(id_estudio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE medicamentos (
  id_medicamento INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(200) NOT NULL,
  presentacion VARCHAR(200) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id_medicamento),
  CONSTRAINT ck_medicamento_activo CHECK (activo IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE prescripciones (
  id_prescripcion INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_consulta INT UNSIGNED NOT NULL,
  fecha_prescripcion DATETIME NOT NULL,
  observaciones TEXT NULL,
  PRIMARY KEY (id_prescripcion),
  KEY ix_prescripcion_consulta (id_consulta),
  CONSTRAINT fk_prescripcion_consulta FOREIGN KEY (id_consulta) REFERENCES consultas(id_consulta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE detalle_prescripcion (
  id_detalle INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_prescripcion INT UNSIGNED NOT NULL,
  id_medicamento INT UNSIGNED NOT NULL,
  indicacion TEXT NOT NULL,
  dosis VARCHAR(150) NULL,
  via_administracion VARCHAR(150) NULL,
  frecuencia VARCHAR(150) NULL,
  duracion VARCHAR(150) NULL,
  PRIMARY KEY (id_detalle),
  KEY ix_detalle_prescripcion (id_prescripcion),
  CONSTRAINT fk_detalle_prescripcion FOREIGN KEY (id_prescripcion) REFERENCES prescripciones(id_prescripcion),
  CONSTRAINT fk_detalle_medicamento FOREIGN KEY (id_medicamento) REFERENCES medicamentos(id_medicamento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE documentos_clinicos (
  id_documento INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_consulta INT UNSIGNED NOT NULL,
  tipo ENUM('reposo','constancia','indicacion','otro') NOT NULL,
  contenido LONGTEXT NOT NULL,
  fecha_emision DATETIME NULL,
  fecha_desde DATE NULL,
  fecha_hasta DATE NULL,
  estado ENUM('borrador','emitido','anulado') NOT NULL DEFAULT 'borrador',
  PRIMARY KEY (id_documento),
  KEY ix_documento_consulta (id_consulta),
  CONSTRAINT fk_documento_consulta FOREIGN KEY (id_consulta) REFERENCES consultas(id_consulta),
  CONSTRAINT ck_documento_fechas CHECK (fecha_hasta IS NULL OR fecha_desde IS NULL OR fecha_hasta >= fecha_desde),
  CONSTRAINT ck_documento_emision CHECK (estado <> 'emitido' OR fecha_emision IS NOT NULL)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Renglones numerados de conclusiones o diagnósticos de los informes reales.
CREATE TABLE diagnosticos_informe (
  id_diagnostico INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_version INT UNSIGNED NOT NULL,
  orden SMALLINT UNSIGNED NOT NULL,
  descripcion TEXT NOT NULL,
  PRIMARY KEY (id_diagnostico),
  UNIQUE KEY uq_diagnostico_orden (id_version, orden),
  CONSTRAINT fk_diagnostico_version FOREIGN KEY (id_version) REFERENCES versiones_informe(id_version)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Paraclínicos solicitados en el informe médico; texto libre para casos especiales.
CREATE TABLE paraclinicos_solicitados (
  id_paraclinico INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_consulta INT UNSIGNED NOT NULL,
  descripcion VARCHAR(255) NOT NULL,
  observaciones TEXT NULL,
  PRIMARY KEY (id_paraclinico),
  KEY ix_paraclinico_consulta (id_consulta),
  CONSTRAINT fk_paraclinico_consulta FOREIGN KEY (id_consulta) REFERENCES consultas(id_consulta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Vinculación unidireccional con la otra BD. No hay FK entre esquemas.
-- La aplicación comprueba que id_usuario existe y que solo tiene una identidad.
CREATE TABLE identidades_usuario (
  id_persona INT UNSIGNED NOT NULL,
  id_usuario_seguridad INT NOT NULL,
  PRIMARY KEY (id_persona),
  UNIQUE KEY uq_identidad_usuario_seguridad (id_usuario_seguridad),
  CONSTRAINT fk_identidad_persona FOREIGN KEY (id_persona) REFERENCES personas(id_persona)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Solo hash de un token aleatorio; el QR nunca guarda una URL pública ni datos clínicos.
CREATE TABLE accesos_documento (
  id_acceso BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_version INT UNSIGNED NOT NULL,
  token_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  fecha_expiracion DATETIME NOT NULL,
  fecha_revocacion DATETIME NULL,
  fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_acceso),
  UNIQUE KEY uq_acceso_token_hash (token_hash),
  KEY ix_acceso_version (id_version),
  CONSTRAINT fk_acceso_version FOREIGN KEY (id_version) REFERENCES versiones_informe(id_version),
  CONSTRAINT ck_acceso_fecha CHECK (fecha_expiracion > fecha_creacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Catalogos iniciales para las secciones observadas en el informe de ejemplo.
-- Pueden ampliarse sin modificar la estructura.
INSERT INTO tipos_estudio (nombre, descripcion) VALUES
('Ecosonograma transvaginal', 'Estudio ginecologico por ultrasonido'),
('Colposcopia', 'Evaluacion colposcopica');
INSERT INTO estructuras_anatomicas (nombre) VALUES
('Vejiga'), ('Utero'), ('Ovario'), ('Fondo de saco'),
('Cervix'), ('Vagina'), ('Vulva'), ('Zona perianal'), ('Endometrio');
