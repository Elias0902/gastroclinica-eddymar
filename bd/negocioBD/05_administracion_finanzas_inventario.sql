-- Ejecutar después de 01_gastroclinica_negocio.sql. MariaDB 10.4+.
-- Los importes se guardan en la moneda de la operación; no se suman monedas distintas.
USE gastroclinica_negocio;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS monedas_clinica (
  codigo CHAR(3) NOT NULL PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO monedas_clinica (codigo, nombre) VALUES ('VES','Bolívar'),('USD','Dólar estadounidense');

CREATE TABLE IF NOT EXISTS metodos_pago_clinica (
  id_metodo INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL UNIQUE,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT ck_metodo_activo CHECK (activo IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO metodos_pago_clinica (nombre) VALUES ('Efectivo'),('Pago móvil'),('Transferencia'),('Tarjeta de débito'),('Tarjeta de crédito'),('Zelle');

CREATE TABLE IF NOT EXISTS servicios_clinica (
  id_servicio INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL UNIQUE,
  descripcion VARCHAR(500) NULL,
  precio_referencia DECIMAL(14,2) NULL,
  moneda_referencia CHAR(3) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT fk_servicio_moneda FOREIGN KEY (moneda_referencia) REFERENCES monedas_clinica(codigo),
  CONSTRAINT ck_servicio_precio CHECK (precio_referencia IS NULL OR precio_referencia >= 0),
  CONSTRAINT ck_servicio_activo CHECK (activo IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Cada cargo fija el precio pactado al momento de la atención. Un servicio
-- puede vincularse a consulta o estudio; los cargos manuales requieren concepto.
CREATE TABLE IF NOT EXISTS cargos_paciente (
  id_cargo BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_paciente INT UNSIGNED NOT NULL,
  id_consulta INT UNSIGNED NULL,
  id_estudio INT UNSIGNED NULL,
  id_servicio INT UNSIGNED NULL,
  concepto VARCHAR(255) NOT NULL,
  cantidad DECIMAL(10,3) NOT NULL DEFAULT 1,
  precio_unitario DECIMAL(14,2) NOT NULL,
  moneda CHAR(3) NOT NULL,
  fecha_cargo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  estado ENUM('vigente','anulado') NOT NULL DEFAULT 'vigente',
  observaciones VARCHAR(500) NULL,
  KEY ix_cargo_paciente_fecha (id_paciente,fecha_cargo),
  KEY ix_cargo_consulta (id_consulta),
  CONSTRAINT fk_cargo_paciente FOREIGN KEY (id_paciente) REFERENCES pacientes(id_persona),
  CONSTRAINT fk_cargo_consulta FOREIGN KEY (id_consulta) REFERENCES consultas(id_consulta),
  CONSTRAINT fk_cargo_estudio FOREIGN KEY (id_estudio) REFERENCES estudios(id_estudio),
  CONSTRAINT fk_cargo_servicio FOREIGN KEY (id_servicio) REFERENCES servicios_clinica(id_servicio),
  CONSTRAINT fk_cargo_moneda FOREIGN KEY (moneda) REFERENCES monedas_clinica(codigo),
  CONSTRAINT ck_cargo_cantidad CHECK (cantidad > 0),
  CONSTRAINT ck_cargo_precio CHECK (precio_unitario >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- El pago es un recibo; sus aplicaciones distribuyen importes entre cargos.
-- Un pago parcial no modifica el cargo ni duplica un saldo almacenado.
CREATE TABLE IF NOT EXISTS pagos_paciente (
  id_pago BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_paciente INT UNSIGNED NOT NULL,
  id_metodo INT UNSIGNED NOT NULL,
  monto DECIMAL(14,2) NOT NULL,
  moneda CHAR(3) NOT NULL,
  fecha_pago DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  referencia VARCHAR(120) NULL,
  observaciones VARCHAR(500) NULL,
  estado ENUM('confirmado','anulado') NOT NULL DEFAULT 'confirmado',
  KEY ix_pago_paciente_fecha (id_paciente,fecha_pago),
  CONSTRAINT fk_pago_paciente FOREIGN KEY (id_paciente) REFERENCES pacientes(id_persona),
  CONSTRAINT fk_pago_metodo FOREIGN KEY (id_metodo) REFERENCES metodos_pago_clinica(id_metodo),
  CONSTRAINT fk_pago_moneda FOREIGN KEY (moneda) REFERENCES monedas_clinica(codigo),
  CONSTRAINT ck_pago_monto CHECK (monto > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS aplicaciones_pago (
  id_pago BIGINT UNSIGNED NOT NULL,
  id_cargo BIGINT UNSIGNED NOT NULL,
  monto_aplicado DECIMAL(14,2) NOT NULL,
  PRIMARY KEY (id_pago,id_cargo),
  CONSTRAINT fk_aplicacion_pago FOREIGN KEY (id_pago) REFERENCES pagos_paciente(id_pago),
  CONSTRAINT fk_aplicacion_cargo FOREIGN KEY (id_cargo) REFERENCES cargos_paciente(id_cargo),
  CONSTRAINT ck_aplicacion_monto CHECK (monto_aplicado > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS proveedores_clinica (
  id_proveedor INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(180) NOT NULL,
  documento VARCHAR(50) NULL,
  telefono VARCHAR(40) NULL,
  correo VARCHAR(190) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT ck_proveedor_activo CHECK (activo IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS insumos_clinica (
  id_insumo INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(180) NOT NULL,
  unidad VARCHAR(40) NOT NULL,
  stock_minimo DECIMAL(12,3) NOT NULL DEFAULT 0,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT ck_insumo_minimo CHECK (stock_minimo >= 0),
  CONSTRAINT ck_insumo_activo CHECK (activo IN (0,1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS compras_insumos (
  id_compra BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_proveedor INT UNSIGNED NOT NULL,
  fecha_compra DATETIME NOT NULL,
  numero_factura VARCHAR(100) NULL,
  moneda CHAR(3) NOT NULL,
  estado ENUM('borrador','recibida','anulada') NOT NULL DEFAULT 'borrador',
  observaciones VARCHAR(500) NULL,
  CONSTRAINT fk_compra_proveedor FOREIGN KEY (id_proveedor) REFERENCES proveedores_clinica(id_proveedor),
  CONSTRAINT fk_compra_moneda FOREIGN KEY (moneda) REFERENCES monedas_clinica(codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS detalle_compra_insumos (
  id_detalle BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_compra BIGINT UNSIGNED NOT NULL,
  id_insumo INT UNSIGNED NOT NULL,
  cantidad DECIMAL(12,3) NOT NULL,
  costo_unitario DECIMAL(14,2) NOT NULL,
  CONSTRAINT fk_detalle_compra FOREIGN KEY (id_compra) REFERENCES compras_insumos(id_compra),
  CONSTRAINT fk_detalle_insumo FOREIGN KEY (id_insumo) REFERENCES insumos_clinica(id_insumo),
  CONSTRAINT ck_detalle_cantidad CHECK (cantidad > 0),
  CONSTRAINT ck_detalle_costo CHECK (costo_unitario >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Kardex: entradas positivas, salidas negativas. La aplicación valida que
-- una salida no deje stock negativo y que cada referencia sea coherente.
CREATE TABLE IF NOT EXISTS movimientos_insumo (
  id_movimiento BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_insumo INT UNSIGNED NOT NULL,
  id_detalle_compra BIGINT UNSIGNED NULL,
  id_consulta INT UNSIGNED NULL,
  id_estudio INT UNSIGNED NULL,
  fecha_movimiento DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  tipo ENUM('compra','consumo','ajuste','devolucion') NOT NULL,
  cantidad_firmada DECIMAL(12,3) NOT NULL,
  motivo VARCHAR(255) NULL,
  KEY ix_movimiento_insumo_fecha (id_insumo,fecha_movimiento),
  CONSTRAINT fk_movimiento_insumo FOREIGN KEY (id_insumo) REFERENCES insumos_clinica(id_insumo),
  CONSTRAINT fk_movimiento_compra FOREIGN KEY (id_detalle_compra) REFERENCES detalle_compra_insumos(id_detalle),
  CONSTRAINT fk_movimiento_consulta FOREIGN KEY (id_consulta) REFERENCES consultas(id_consulta),
  CONSTRAINT fk_movimiento_estudio FOREIGN KEY (id_estudio) REFERENCES estudios(id_estudio),
  CONSTRAINT ck_movimiento_no_cero CHECK (cantidad_firmada <> 0),
  CONSTRAINT ck_movimiento_signo CHECK ((tipo IN ('compra','devolucion') AND cantidad_firmada > 0) OR (tipo = 'consumo' AND cantidad_firmada < 0) OR tipo = 'ajuste')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE OR REPLACE VIEW vista_stock_insumos AS
SELECT i.id_insumo, i.nombre, i.unidad, i.stock_minimo,
       COALESCE(SUM(m.cantidad_firmada),0) AS stock_actual
FROM insumos_clinica i LEFT JOIN movimientos_insumo m ON m.id_insumo = i.id_insumo
GROUP BY i.id_insumo, i.nombre, i.unidad, i.stock_minimo;

CREATE OR REPLACE VIEW vista_saldos_cargos AS
SELECT c.id_cargo, c.id_paciente, c.concepto, c.moneda,
       c.cantidad * c.precio_unitario AS total_cargo,
       COALESCE(SUM(CASE WHEN p.estado = 'confirmado' THEN a.monto_aplicado ELSE 0 END),0) AS pagado,
       c.cantidad * c.precio_unitario - COALESCE(SUM(CASE WHEN p.estado = 'confirmado' THEN a.monto_aplicado ELSE 0 END),0) AS pendiente
FROM cargos_paciente c
LEFT JOIN aplicaciones_pago a ON a.id_cargo = c.id_cargo
LEFT JOIN pagos_paciente p ON p.id_pago = a.id_pago
WHERE c.estado = 'vigente'
GROUP BY c.id_cargo, c.id_paciente, c.concepto, c.moneda, c.cantidad, c.precio_unitario;

CREATE OR REPLACE VIEW vista_estado_cobro AS
SELECT s.*,
       CASE WHEN s.pagado = 0 THEN 'sin_pago'
            WHEN s.pendiente <= 0 THEN 'pagado'
            ELSE 'parcial' END AS estado_pago
FROM vista_saldos_cargos s;

CREATE OR REPLACE VIEW vista_reposicion_insumos AS
SELECT s.*, CASE WHEN s.stock_actual <= s.stock_minimo THEN 1 ELSE 0 END AS requiere_reposicion
FROM vista_stock_insumos s;
