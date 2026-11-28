-- Ejecutar una vez sobre gastroclinica_negocio después de 05.
-- Conserva todos los datos actuales; la nueva compra inicia en borrador.
USE gastroclinica_negocio;

ALTER TABLE compras_insumos
  MODIFY COLUMN estado ENUM('borrador','confirmada','recibida','anulada') NOT NULL DEFAULT 'borrador';
ALTER TABLE compras_insumos
  ADD COLUMN IF NOT EXISTS motivo_anulacion VARCHAR(500) NULL,
  ADD COLUMN IF NOT EXISTS fecha_anulacion DATETIME NULL;
ALTER TABLE cargos_paciente
  ADD COLUMN IF NOT EXISTS motivo_anulacion VARCHAR(500) NULL,
  ADD COLUMN IF NOT EXISTS fecha_anulacion DATETIME NULL;
ALTER TABLE pagos_paciente
  ADD COLUMN IF NOT EXISTS motivo_anulacion VARCHAR(500) NULL,
  ADD COLUMN IF NOT EXISTS fecha_anulacion DATETIME NULL;
ALTER TABLE movimientos_insumo
  ADD COLUMN IF NOT EXISTS id_movimiento_origen BIGINT UNSIGNED NULL;
-- La clave única evita revertir dos veces un mismo movimiento.
ALTER TABLE movimientos_insumo
  ADD UNIQUE KEY uq_movimiento_reversion (id_movimiento_origen);

CREATE TABLE IF NOT EXISTS bitacora_finanzas (
  id_evento BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_usuario_seguridad INT NOT NULL,
  modulo VARCHAR(80) NOT NULL,
  accion VARCHAR(50) NOT NULL,
  id_registro BIGINT UNSIGNED NOT NULL,
  motivo VARCHAR(500) NULL,
  fecha_evento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY ix_finanzas_modulo_registro (modulo,id_registro),
  KEY ix_finanzas_usuario_fecha (id_usuario_seguridad,fecha_evento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
