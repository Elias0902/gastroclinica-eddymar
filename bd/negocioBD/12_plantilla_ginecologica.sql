-- Ejecutar en la base clínica. La referencia de cada órgano se guarda en
-- hallazgos_estudio.descripcion; cada eje observado, en mediciones_hallazgo
-- (nombre, valor DECIMAL(12,3), unidad). Un eje sin medir no genera una fila.
INSERT INTO estructuras_anatomicas (nombre)
VALUES ('Utero'), ('Cervix'), ('Ovario'), ('Endometrio')
ON DUPLICATE KEY UPDATE id_estructura = id_estructura;
