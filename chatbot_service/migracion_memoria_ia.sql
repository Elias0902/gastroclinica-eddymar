-- ============================================================================
--  Migración OPCIONAL para la memoria del asistente (base: larence_seguridad)
-- ----------------------------------------------------------------------------
--  El chatbot YA funciona sin ejecutar esto: cuando no existe la columna
--  `emisor`, el rol (usuario / ia) se guarda con un prefijo dentro de
--  `contenido` y se interpreta automáticamente al leer.
--
--  Ejecuta este script SOLO si prefieres un registro más limpio y auditable,
--  con una columna dedicada para el emisor. El código Python detecta la
--  columna automáticamente y la usará sin necesidad de cambios adicionales.
--
--  Uso:  mysql -u root larence_seguridad < migracion_memoria_ia.sql
-- ============================================================================

USE `larence_seguridad`;

-- 1) Columna `emisor` (usuario / ia). Se añade solo si no existe.
SET @existe_emisor := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = 'larence_seguridad'
    AND TABLE_NAME = 'mensajes_ia'
    AND COLUMN_NAME = 'emisor'
);
SET @sql := IF(@existe_emisor = 0,
  "ALTER TABLE `mensajes_ia`
     ADD COLUMN `emisor` ENUM('usuario','ia') NOT NULL DEFAULT 'usuario' AFTER `id_conversacion`",
  "SELECT 'La columna emisor ya existe, no se hace nada.'");
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 2) Migrar datos antiguos que usaban el prefijo dentro de `contenido`.
--    Convierte "[usuario] ..." / "[ia] ..." a la nueva columna y limpia el texto.
UPDATE `mensajes_ia`
   SET `emisor` = 'ia',
       `contenido` = TRIM(SUBSTRING(`contenido`, 5))
 WHERE `contenido` LIKE '[ia]%';

UPDATE `mensajes_ia`
   SET `emisor` = 'usuario',
       `contenido` = TRIM(SUBSTRING(`contenido`, 11))
 WHERE `contenido` LIKE '[usuario]%';

-- 3) Índices recomendados para acelerar la memoria (se ignoran si ya existen).
--    Búsqueda de historial por conversación + orden cronológico:
SET @existe_idx := (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = 'larence_seguridad'
    AND TABLE_NAME = 'mensajes_ia'
    AND INDEX_NAME = 'idx_conv_fecha'
);
SET @sql := IF(@existe_idx = 0,
  "ALTER TABLE `mensajes_ia` ADD INDEX `idx_conv_fecha` (`id_conversacion`, `fecha_envio`)",
  "SELECT 'El índice idx_conv_fecha ya existe.'");
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
