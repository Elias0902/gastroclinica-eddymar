CREATE TABLE IF NOT EXISTS comprobantes_pago_clinica (
  id_pago BIGINT UNSIGNED NOT NULL PRIMARY KEY,
  ruta VARCHAR(255) NOT NULL,
  tipo_mime VARCHAR(30) NOT NULL,
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_comprobante_pago_clinica FOREIGN KEY (id_pago) REFERENCES pagos_paciente(id_pago)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
