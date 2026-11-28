-- Ejecutar una sola vez después de 01_gastroclinica_negocio.sql.
-- Conserva todos los registros existentes; 1 = visible, 0 = inactivo.
USE gastroclinica_negocio;
ALTER TABLE citas ADD COLUMN IF NOT EXISTS activo TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE consultas ADD COLUMN IF NOT EXISTS activo TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE estudios ADD COLUMN IF NOT EXISTS activo TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE informes ADD COLUMN IF NOT EXISTS activo TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE imagenes_estudio ADD COLUMN IF NOT EXISTS activo TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE prescripciones ADD COLUMN IF NOT EXISTS activo TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE documentos_clinicos ADD COLUMN IF NOT EXISTS activo TINYINT(1) NOT NULL DEFAULT 1;
