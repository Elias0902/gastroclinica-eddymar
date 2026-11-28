-- Ejecutar sobre gastroclinica_negocio después de 05 y de los datos ya cargados.
-- Si existen importes VES, los CHECK detienen la migración: convertirlos
-- con la tasa histórica comprobada antes de reintentarlo.
USE gastroclinica_negocio;

DELIMITER //
CREATE PROCEDURE verificar_importes_usd()
BEGIN
  IF EXISTS (SELECT 1 FROM servicios_clinica WHERE moneda_referencia NOT IN ('USD') AND moneda_referencia IS NOT NULL)
     OR EXISTS (SELECT 1 FROM cargos_paciente WHERE moneda <> 'USD')
     OR EXISTS (SELECT 1 FROM pagos_paciente WHERE moneda <> 'USD')
     OR EXISTS (SELECT 1 FROM compras_insumos WHERE moneda <> 'USD') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Hay importes VES: conviertelos con su tasa historica antes de aplicar la migracion USD';
  END IF;
END//
DELIMITER ;
CALL verificar_importes_usd();
DROP PROCEDURE verificar_importes_usd;

ALTER TABLE servicios_clinica
  ADD CONSTRAINT ck_servicios_solo_usd CHECK (moneda_referencia IS NULL OR moneda_referencia = 'USD');
ALTER TABLE cargos_paciente
  ADD CONSTRAINT ck_cargos_solo_usd CHECK (moneda = 'USD');
ALTER TABLE pagos_paciente
  ADD CONSTRAINT ck_pagos_solo_usd CHECK (moneda = 'USD');
ALTER TABLE compras_insumos
  ADD CONSTRAINT ck_compras_solo_usd CHECK (moneda = 'USD');

DROP VIEW IF EXISTS vista_estado_cobro;
DROP VIEW IF EXISTS vista_saldos_cargos;

ALTER TABLE servicios_clinica
  CHANGE COLUMN precio_referencia precio_usd DECIMAL(14,2) NULL;
ALTER TABLE cargos_paciente
  CHANGE COLUMN precio_unitario precio_unitario_usd DECIMAL(14,2) NOT NULL,
  ADD COLUMN IF NOT EXISTS tasa_bcv_aplicada DECIMAL(18,6) NULL,
  ADD COLUMN IF NOT EXISTS fecha_tasa DATETIME NULL;
ALTER TABLE pagos_paciente
  CHANGE COLUMN monto monto_usd DECIMAL(14,2) NOT NULL,
  ADD COLUMN IF NOT EXISTS tasa_bcv_aplicada DECIMAL(18,6) NULL,
  ADD COLUMN IF NOT EXISTS fecha_tasa DATETIME NULL;
ALTER TABLE aplicaciones_pago
  CHANGE COLUMN monto_aplicado monto_usd DECIMAL(14,2) NOT NULL;
ALTER TABLE detalle_compra_insumos
  CHANGE COLUMN costo_unitario costo_unitario_usd DECIMAL(14,2) NOT NULL;
ALTER TABLE compras_insumos
  ADD COLUMN IF NOT EXISTS tasa_bcv_aplicada DECIMAL(18,6) NULL,
  ADD COLUMN IF NOT EXISTS fecha_tasa DATETIME NULL;

CREATE OR REPLACE VIEW vista_saldos_cargos AS
SELECT c.id_cargo, c.id_paciente, c.concepto, c.moneda,
       c.cantidad * c.precio_unitario_usd AS total_cargo,
       COALESCE(SUM(CASE WHEN p.estado = 'confirmado' THEN a.monto_usd ELSE 0 END),0) AS pagado,
       c.cantidad * c.precio_unitario_usd - COALESCE(SUM(CASE WHEN p.estado = 'confirmado' THEN a.monto_usd ELSE 0 END),0) AS pendiente
FROM cargos_paciente c
LEFT JOIN aplicaciones_pago a ON a.id_cargo = c.id_cargo
LEFT JOIN pagos_paciente p ON p.id_pago = a.id_pago
WHERE c.estado = 'vigente'
GROUP BY c.id_cargo, c.id_paciente, c.concepto, c.moneda, c.cantidad, c.precio_unitario_usd;

CREATE OR REPLACE VIEW vista_estado_cobro AS
SELECT s.*, CASE WHEN s.pagado = 0 THEN 'sin_pago'
                 WHEN s.pendiente <= 0 THEN 'pagado' ELSE 'parcial' END AS estado_pago
FROM vista_saldos_cargos s;
