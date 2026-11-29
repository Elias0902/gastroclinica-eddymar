-- Ampliación aditiva; conserva los datos existentes. MariaDB 10.4+.
ALTER TABLE pacientes ADD COLUMN IF NOT EXISTS ocupacion VARCHAR(255) NULL;
ALTER TABLE pacientes ADD COLUMN IF NOT EXISTS sexo VARCHAR(30) NULL;
CREATE TABLE IF NOT EXISTS entradas_historia (
  id_entrada INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_paciente INT UNSIGNED NOT NULL,
  id_profesional INT UNSIGNED NOT NULL,
  fecha DATETIME NOT NULL,
  titulo VARCHAR(255) NOT NULL,
  contenido TEXT NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id_entrada),
  KEY ix_historia_paciente_fecha (id_paciente, fecha),
  CONSTRAINT fk_entrada_paciente FOREIGN KEY (id_paciente) REFERENCES pacientes(id_persona),
  CONSTRAINT fk_entrada_profesional FOREIGN KEY (id_profesional) REFERENCES profesionales(id_persona),
  CONSTRAINT ck_entrada_activo CHECK (activo IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
