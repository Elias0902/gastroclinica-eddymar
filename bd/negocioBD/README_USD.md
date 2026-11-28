# Moneda base USD

Ejecuta `05_administracion_finanzas_inventario.sql`, sus datos de prueba `06_datos_prueba_finanzas_inventario.sql` si los necesitas, y después `09_usd_moneda_base.sql`. La migración comprueba que servicios, cargos, pagos y compras existentes sean USD antes de alterar importes; si encuentra VES, detiene la ejecución. Respaldar la base antes de migrar. No ejecutar de nuevo el SQL 06 después del 09 porque utiliza los nombres anteriores.

`09_usd_moneda_base.sql` renombra `precio_usd`, `precio_unitario_usd`, `monto_usd` y `costo_unitario_usd`; conserva `moneda` restringida a USD y añade `tasa_bcv_aplicada` y `fecha_tasa` a cargos, pagos y compras. Los registros históricos anteriores quedan con tasa nula porque no se debe inventar una tasa pasada. Las futuras operaciones de pago en VES deben registrar monto original VES, tasa y equivalente USD en un flujo de cobro separado, antes de habilitarlas.

`api/DolarApi.js` publica `window.GastroTasaBCV` con tasa, fecha, fuente y estado desactualizado. `api/PrecioDual.js` muestra USD y VES calculados a la tasa BCV actual; si no hay tasa, muestra USD con aviso. Sumar importes en USD y convertir el total. El equivalente VES actual de una operación histórica no sustituye la tasa aplicada registrada.

Usar `data-precio-usd` y `PrecioDual` en: dashboard con métricas monetarias, cargos, pagos, cobros, servicios y tarifas, compras, recibos, informes financieros y reportes. Los listados financieros y tarjetas de servicios ya lo usan. Los recibos y reportes monetarios todavía no tienen implementación propia en este proyecto.

Pruebas: `node tests/precio-dual.test.js`.
