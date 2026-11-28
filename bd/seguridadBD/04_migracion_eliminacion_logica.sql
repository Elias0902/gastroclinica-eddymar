-- Ejecutar una sola vez después de 02_gastroclinica_seguridad.sql.
USE gastroclinica_seguridad;
ALTER TABLE permisos ADD COLUMN IF NOT EXISTS status TINYINT(1) NOT NULL DEFAULT 1;
