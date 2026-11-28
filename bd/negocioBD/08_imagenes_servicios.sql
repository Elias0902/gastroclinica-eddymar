-- Ejecutar una vez en la base existente. Conserva todos los servicios.
USE gastroclinica_negocio;
ALTER TABLE servicios_clinica ADD COLUMN IF NOT EXISTS imagen VARCHAR(255) NULL;
