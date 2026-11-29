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

CREATE TABLE IF NOT EXISTS movimientos_billetera_clinica (
  id_movimiento BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tipo ENUM('ingreso','egreso') NOT NULL,
  categoria VARCHAR(40) NOT NULL,
  concepto VARCHAR(500) NOT NULL,
  monto_usd DECIMAL(14,2) NOT NULL,
  fecha DATETIME NOT NULL,
  referencia VARCHAR(120) NULL,
  destinatario VARCHAR(150) NULL,
  id_compra BIGINT UNSIGNED NULL,
  estado ENUM('vigente','anulado') NOT NULL DEFAULT 'vigente',
  motivo_anulacion VARCHAR(500) NULL,
  id_usuario INT NOT NULL,
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY ix_billetera_fecha (fecha),
  CONSTRAINT fk_billetera_compra FOREIGN KEY (id_compra) REFERENCES compras_insumos(id_compra),
  CONSTRAINT ck_billetera_monto CHECK (monto_usd > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
