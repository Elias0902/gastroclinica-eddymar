-- DATOS DE PRUEBA. Ejecutar después de 05_administracion_finanzas_inventario.sql.
-- Usa pacientes HC-0001, HC-0002 y HC-0003 del juego de pruebas clínico.
-- Puede ejecutarse otra vez: las marcas DEMO evitan duplicar estos ejemplos.
USE gastroclinica_negocio;
SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO servicios_clinica (nombre, descripcion, precio_referencia, moneda_referencia)
VALUES ('[DEMO] Consulta ginecológica', 'Evaluación ginecológica ambulatoria', 40.00, 'USD'),
       ('[DEMO] Ecosonograma transvaginal', 'Estudio ecográfico', 30.00, 'USD'),
       ('[DEMO] Procedimiento ambulatorio', 'Tratamiento realizado en consultorio', 25.00, 'USD'),
       ('[DEMO] Citología', 'Toma de muestra citológica', 20.00, 'USD'),
       ('[DEMO] Colposcopia', 'Evaluación colposcópica', 30.00, 'USD'),
       ('[DEMO] Ecosonograma mamario', 'Estudio ecográfico mamario', 35.00, 'USD'),
       ('[DEMO] Crema', 'Tratamiento tópico adicional', 12.00, 'USD'),
       ('[DEMO] Consulta obstétrica', 'Atención obstétrica', 40.00, 'USD'),
       ('[DEMO] Consulta urológica', 'Atención urológica', 40.00, 'USD'),
       ('[DEMO] Radiofrecuencia', 'Procedimiento adicional', 45.00, 'USD'),
       ('[DEMO] Otro servicio', 'Servicio adicional personalizable', NULL, 'USD')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO proveedores_clinica (nombre, documento, telefono, correo)
SELECT '[DEMO] Suministros Médicos Lara', 'J-40000001-1', '0251-555-0101', 'ventas.demo@proveedor.test'
WHERE NOT EXISTS (SELECT 1 FROM proveedores_clinica WHERE documento = 'J-40000001-1');

INSERT INTO insumos_clinica (nombre, unidad, stock_minimo)
SELECT '[DEMO] Guantes de examen', 'par', 20
WHERE NOT EXISTS (SELECT 1 FROM insumos_clinica WHERE nombre = '[DEMO] Guantes de examen');
INSERT INTO insumos_clinica (nombre, unidad, stock_minimo)
SELECT '[DEMO] Espéculo desechable', 'unidad', 10
WHERE NOT EXISTS (SELECT 1 FROM insumos_clinica WHERE nombre = '[DEMO] Espéculo desechable');
INSERT INTO insumos_clinica (nombre, unidad, stock_minimo)
SELECT '[DEMO] Gel para ecosonografía', 'frasco', 5
WHERE NOT EXISTS (SELECT 1 FROM insumos_clinica WHERE nombre = '[DEMO] Gel para ecosonografía');

SET @p1 = (SELECT id_persona FROM pacientes WHERE numero_historia = 'HC-0001' LIMIT 1);
SET @p2 = (SELECT id_persona FROM pacientes WHERE numero_historia = 'HC-0002' LIMIT 1);
SET @p3 = (SELECT id_persona FROM pacientes WHERE numero_historia = 'HC-0003' LIMIT 1);
SET @s_consulta = (SELECT id_servicio FROM servicios_clinica WHERE nombre = '[DEMO] Consulta ginecológica' LIMIT 1);
SET @s_eco = (SELECT id_servicio FROM servicios_clinica WHERE nombre = '[DEMO] Ecosonograma transvaginal' LIMIT 1);
SET @s_proc = (SELECT id_servicio FROM servicios_clinica WHERE nombre = '[DEMO] Procedimiento ambulatorio' LIMIT 1);

-- HC-0001: consulta pagada y ecosonograma parcialmente pagado.
INSERT INTO cargos_paciente (id_paciente, id_consulta, id_servicio, concepto, cantidad, precio_unitario, moneda, fecha_cargo)
SELECT @p1, (SELECT MIN(id_consulta) FROM consultas WHERE id_paciente = @p1), @s_consulta,
       '[DEMO] Consulta HC-0001', 1, 40.00, 'USD', NOW()
WHERE @p1 IS NOT NULL AND NOT EXISTS
      (SELECT 1 FROM cargos_paciente WHERE id_paciente = @p1 AND concepto = '[DEMO] Consulta HC-0001');
INSERT INTO cargos_paciente (id_paciente, id_estudio, id_servicio, concepto, cantidad, precio_unitario, moneda, fecha_cargo)
SELECT @p1, (SELECT MIN(e.id_estudio) FROM estudios e JOIN consultas c ON c.id_consulta = e.id_consulta WHERE c.id_paciente = @p1), @s_eco,
       '[DEMO] Ecosonograma HC-0001', 1, 30.00, 'USD', NOW()
WHERE @p1 IS NOT NULL AND NOT EXISTS
      (SELECT 1 FROM cargos_paciente WHERE id_paciente = @p1 AND concepto = '[DEMO] Ecosonograma HC-0001');

-- HC-0002: pagó la consulta completa. HC-0003: todavía no pagó el procedimiento.
INSERT INTO cargos_paciente (id_paciente, id_consulta, id_servicio, concepto, cantidad, precio_unitario, moneda, fecha_cargo)
SELECT @p2, (SELECT MIN(id_consulta) FROM consultas WHERE id_paciente = @p2), @s_consulta,
       '[DEMO] Consulta HC-0002', 1, 40.00, 'USD', NOW()
WHERE @p2 IS NOT NULL AND NOT EXISTS
      (SELECT 1 FROM cargos_paciente WHERE id_paciente = @p2 AND concepto = '[DEMO] Consulta HC-0002');
INSERT INTO cargos_paciente (id_paciente, id_consulta, id_servicio, concepto, cantidad, precio_unitario, moneda, fecha_cargo)
SELECT @p3, (SELECT MIN(id_consulta) FROM consultas WHERE id_paciente = @p3), @s_proc,
       '[DEMO] Procedimiento HC-0003', 1, 25.00, 'USD', NOW()
WHERE @p3 IS NOT NULL AND NOT EXISTS
      (SELECT 1 FROM cargos_paciente WHERE id_paciente = @p3 AND concepto = '[DEMO] Procedimiento HC-0003');

SET @metodo_efectivo = (SELECT id_metodo FROM metodos_pago_clinica WHERE nombre = 'Efectivo' LIMIT 1);
SET @metodo_movil = (SELECT id_metodo FROM metodos_pago_clinica WHERE nombre = 'Pago móvil' LIMIT 1);

INSERT INTO pagos_paciente (id_paciente, id_metodo, monto, moneda, referencia, observaciones)
SELECT @p1, @metodo_efectivo, 40.00, 'USD', 'DEMO-REC-001', 'Pago completo de consulta'
WHERE @p1 IS NOT NULL AND @metodo_efectivo IS NOT NULL AND NOT EXISTS
      (SELECT 1 FROM pagos_paciente WHERE referencia = 'DEMO-REC-001');
INSERT INTO pagos_paciente (id_paciente, id_metodo, monto, moneda, referencia, observaciones)
SELECT @p1, @metodo_movil, 15.00, 'USD', 'DEMO-REC-002', 'Abono parcial del ecosonograma'
WHERE @p1 IS NOT NULL AND @metodo_movil IS NOT NULL AND NOT EXISTS
      (SELECT 1 FROM pagos_paciente WHERE referencia = 'DEMO-REC-002');
INSERT INTO pagos_paciente (id_paciente, id_metodo, monto, moneda, referencia, observaciones)
SELECT @p2, @metodo_efectivo, 40.00, 'USD', 'DEMO-REC-003', 'Pago completo de consulta'
WHERE @p2 IS NOT NULL AND @metodo_efectivo IS NOT NULL AND NOT EXISTS
      (SELECT 1 FROM pagos_paciente WHERE referencia = 'DEMO-REC-003');

INSERT INTO aplicaciones_pago (id_pago, id_cargo, monto_aplicado)
SELECT p.id_pago, c.id_cargo, 40.00 FROM pagos_paciente p JOIN cargos_paciente c ON c.id_paciente = p.id_paciente
WHERE p.referencia = 'DEMO-REC-001' AND c.concepto = '[DEMO] Consulta HC-0001'
AND NOT EXISTS (SELECT 1 FROM aplicaciones_pago a WHERE a.id_pago = p.id_pago AND a.id_cargo = c.id_cargo);
INSERT INTO aplicaciones_pago (id_pago, id_cargo, monto_aplicado)
SELECT p.id_pago, c.id_cargo, 15.00 FROM pagos_paciente p JOIN cargos_paciente c ON c.id_paciente = p.id_paciente
WHERE p.referencia = 'DEMO-REC-002' AND c.concepto = '[DEMO] Ecosonograma HC-0001'
AND NOT EXISTS (SELECT 1 FROM aplicaciones_pago a WHERE a.id_pago = p.id_pago AND a.id_cargo = c.id_cargo);
INSERT INTO aplicaciones_pago (id_pago, id_cargo, monto_aplicado)
SELECT p.id_pago, c.id_cargo, 40.00 FROM pagos_paciente p JOIN cargos_paciente c ON c.id_paciente = p.id_paciente
WHERE p.referencia = 'DEMO-REC-003' AND c.concepto = '[DEMO] Consulta HC-0002'
AND NOT EXISTS (SELECT 1 FROM aplicaciones_pago a WHERE a.id_pago = p.id_pago AND a.id_cargo = c.id_cargo);

-- Compra recibida y movimientos de entrada. La salida registra uso clínico.
INSERT INTO compras_insumos (id_proveedor, fecha_compra, numero_factura, moneda, estado, observaciones)
SELECT p.id_proveedor, NOW(), 'DEMO-FAC-001', 'USD', 'recibida', 'Compra inicial de prueba'
FROM proveedores_clinica p WHERE p.documento = 'J-40000001-1'
AND NOT EXISTS (SELECT 1 FROM compras_insumos WHERE numero_factura = 'DEMO-FAC-001');

INSERT INTO detalle_compra_insumos (id_compra, id_insumo, cantidad, costo_unitario)
SELECT c.id_compra, i.id_insumo, 100, 0.35 FROM compras_insumos c JOIN insumos_clinica i ON i.nombre = '[DEMO] Guantes de examen'
WHERE c.numero_factura = 'DEMO-FAC-001' AND NOT EXISTS
      (SELECT 1 FROM detalle_compra_insumos d WHERE d.id_compra = c.id_compra AND d.id_insumo = i.id_insumo);
INSERT INTO detalle_compra_insumos (id_compra, id_insumo, cantidad, costo_unitario)
SELECT c.id_compra, i.id_insumo, 20, 1.80 FROM compras_insumos c JOIN insumos_clinica i ON i.nombre = '[DEMO] Espéculo desechable'
WHERE c.numero_factura = 'DEMO-FAC-001' AND NOT EXISTS
      (SELECT 1 FROM detalle_compra_insumos d WHERE d.id_compra = c.id_compra AND d.id_insumo = i.id_insumo);
INSERT INTO detalle_compra_insumos (id_compra, id_insumo, cantidad, costo_unitario)
SELECT c.id_compra, i.id_insumo, 10, 4.50 FROM compras_insumos c JOIN insumos_clinica i ON i.nombre = '[DEMO] Gel para ecosonografía'
WHERE c.numero_factura = 'DEMO-FAC-001' AND NOT EXISTS
      (SELECT 1 FROM detalle_compra_insumos d WHERE d.id_compra = c.id_compra AND d.id_insumo = i.id_insumo);

INSERT INTO movimientos_insumo (id_insumo, id_detalle_compra, tipo, cantidad_firmada, motivo)
SELECT d.id_insumo, d.id_detalle, 'compra', d.cantidad, '[DEMO] Entrada factura 001'
FROM detalle_compra_insumos d JOIN compras_insumos c ON c.id_compra = d.id_compra
WHERE c.numero_factura = 'DEMO-FAC-001' AND NOT EXISTS
      (SELECT 1 FROM movimientos_insumo m WHERE m.id_detalle_compra = d.id_detalle AND m.tipo = 'compra');

INSERT INTO movimientos_insumo (id_insumo, id_consulta, tipo, cantidad_firmada, motivo)
SELECT i.id_insumo, (SELECT MIN(id_consulta) FROM consultas WHERE id_paciente = @p1), 'consumo', -5, '[DEMO] Uso consulta HC-0001: guantes'
FROM insumos_clinica i WHERE i.nombre = '[DEMO] Guantes de examen' AND @p1 IS NOT NULL
AND NOT EXISTS (SELECT 1 FROM movimientos_insumo WHERE motivo = '[DEMO] Uso consulta HC-0001: guantes');
INSERT INTO movimientos_insumo (id_insumo, id_consulta, tipo, cantidad_firmada, motivo)
SELECT i.id_insumo, (SELECT MIN(id_consulta) FROM consultas WHERE id_paciente = @p1), 'consumo', -1, '[DEMO] Uso consulta HC-0001: espéculo'
FROM insumos_clinica i WHERE i.nombre = '[DEMO] Espéculo desechable' AND @p1 IS NOT NULL
AND NOT EXISTS (SELECT 1 FROM movimientos_insumo WHERE motivo = '[DEMO] Uso consulta HC-0001: espéculo');
INSERT INTO movimientos_insumo (id_insumo, id_consulta, tipo, cantidad_firmada, motivo)
SELECT i.id_insumo, (SELECT MIN(id_consulta) FROM consultas WHERE id_paciente = @p1), 'consumo', -2, '[DEMO] Uso consulta HC-0001: gel'
FROM insumos_clinica i WHERE i.nombre = '[DEMO] Gel para ecosonografía' AND @p1 IS NOT NULL
AND NOT EXISTS (SELECT 1 FROM movimientos_insumo WHERE motivo = '[DEMO] Uso consulta HC-0001: gel');

COMMIT;

-- Comprobación rápida:
SELECT estado_pago, COUNT(*) AS cargos FROM vista_estado_cobro GROUP BY estado_pago;
SELECT nombre, stock_actual, stock_minimo FROM vista_stock_insumos WHERE nombre LIKE '[DEMO]%';
