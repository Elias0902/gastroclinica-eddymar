# Administración y finanzas

Esta sección registra lo que se cobra a cada paciente, cómo paga y qué insumos utiliza la clínica. Los módulos actuales muestran listados. Este documento define el CRUD que sigue.

## Flujo de cobro

1. **Servicios y tarifas:** definir un precio de referencia para consulta, estudio o procedimiento.
2. **Cargos a pacientes:** registrar el servicio efectivamente realizado. El cargo guarda el precio y la moneda acordados en ese momento; un cambio posterior de tarifa no lo modifica.
3. **Pagos de pacientes:** registrar cada entrega de dinero con fecha, método, moneda y referencia. Un pago puede cubrir uno o varios cargos de la misma paciente.
4. **Cobros y saldos:** consultar cuánto se cobró, cuánto se aplicó y cuánto falta. El estado se calcula como `sin_pago`, `parcial` o `pagado`. No se edita manualmente.

No se suman importes en USD y VES como si fueran la misma moneda. Una aplicación de pago debe coincidir con la paciente y la moneda del cargo; tampoco debe superar el saldo del cargo ni el monto disponible del pago. Estas comprobaciones deben ejecutarse en una transacción al implementar el CRUD.

## Qué hace cada módulo

| Módulo | Uso | Registrar / modificar | Retirar o corregir |
| --- | --- | --- | --- |
| **Cobros y saldos** | Vista de los cargos vigentes con total, pagado y pendiente. | No tiene registro propio; se actualiza al crear cargos o aplicar pagos. | No se elimina desde esta vista. |
| **Cargos a pacientes** | Conceptos cobrables de una paciente, vinculados opcionalmente a consulta, estudio y servicio. | Registrar paciente, concepto, cantidad, precio unitario y moneda. Corregir solo antes de aplicar pagos; después, anular con motivo y crear un cargo nuevo. | Cambiar `estado` a `anulado`; conservar historial. |
| **Pagos de pacientes** | Recibos con método, monto, moneda y referencia. | Registrar pago y aplicarlo a uno o varios cargos. Corregir errores mediante anulación y nuevo recibo, conservando auditoría. | Cambiar `estado` a `anulado`; sus aplicaciones dejan de contar para el saldo. |
| **Servicios y tarifas** | Catálogo de prestaciones y precio de referencia. | Registrar nombre, descripción, precio y moneda; modificar tarifas futuras. | Cambiar `activo` a `0`; se puede restaurar a `1`. |
| **Métodos de pago** | Catálogo de efectivo, pago móvil, transferencia, tarjeta, etc. | Registrar o renombrar métodos para nuevos pagos. | Cambiar `activo` a `0`; los pagos históricos conservan el método. |
| **Insumos y stock** | Catálogo de insumos, unidad, mínimo y existencia calculada. | Registrar insumo y mínimo; modificar datos del catálogo. El stock no se escribe aquí. | Cambiar `activo` a `0`; conservar movimientos. |
| **Movimientos de insumos** | Kardex de entradas, consumos, ajustes y devoluciones, vinculable a compra, consulta o estudio. | Registrar cantidad positiva en entradas y negativa en consumos. Un ajuste exige motivo. | No borrar movimientos: revertir un error con otro movimiento trazable. |
| **Compras de insumos** | Compras a proveedores con sus renglones, cantidades y costos. | Registrar en borrador; al marcar `recibida`, generar una entrada de stock por cada renglón una sola vez. | `anulada` conserva compra y detalles; si ya fue recibida, registrar movimientos de reversión. |
| **Proveedores clínicos** | Contactos de quienes suministran insumos. | Registrar nombre y datos de contacto; actualizar cuando cambien. | Cambiar `activo` a `0`; las compras anteriores mantienen el proveedor. |

## Reglas para el CRUD

- Las pantallas de **cobros y saldos** y **stock** son de consulta: `vista_estado_cobro` y `vista_stock_insumos` calculan sus resultados. No guardar columnas duplicadas de saldo o existencia.
- Los importes de cargos y pagos deben ser positivos; la cantidad de un cargo también. Registrar la moneda en cada operación.
- Antes de anular un cargo con pagos aplicados, reasignar esos pagos a otro cargo válido o registrar la devolución correspondiente. No perder el vínculo del recibo original.
- Las compras tienen detalles; un total de compra se calcula con `cantidad × costo_unitario` de sus renglones.
- El consumo de un insumo se vincula a una consulta o estudio cuando corresponda. Validar que no deje stock negativo.
- Registrar quién hizo cada cambio en la bitácora y conservar fecha, motivo y referencia de anulaciones o ajustes.
- Al desactivar catálogos, mantener sus relaciones históricas. No usar `DELETE` físico para registros financieros o de inventario.

## Estado actual y archivos SQL

Las nueve rutas tienen modelo, controlador y vista. **Servicios, métodos de pago, insumos y proveedores** permiten registrar, modificar, desactivar y restaurar. **Cargos** permiten registrar, modificar mientras no tengan pagos confirmados y anular con motivo. **Pagos** permiten registrar y aplicar a varios cargos, modificar referencia y observaciones después de aplicarse, y anular sin borrar el recibo. **Movimientos** permiten registrar, corregir el motivo y revertir mediante otro movimiento; las entradas creadas por compras se revierten al anular la compra. **Compras** permiten editar el borrador y sus renglones, recibirla una sola vez para aumentar stock y anularla con reversión si ya estaba recibida. Cada cambio queda en `bitacora_finanzas` dentro de la transacción.

**Cobros y saldos** sigue siendo una vista calculada: sus acciones conducen a cargos y pagos. No tiene registro ni eliminación propios. Los formularios financieros usan USD como moneda base y detectan los nombres de columnas anteriores o posteriores a `09_usd_moneda_base.sql`. Para las escrituras debe importarse `07_migracion_flujos_finanzas.sql` después del esquema `05_administracion_finanzas_inventario.sql`. Los ejemplos de inserción están en `06_datos_prueba_finanzas_inventario.sql`.

La pantalla **Servicios y tarifas** presenta tarjetas con imagen. Para habilitar la carga, importar también `08_imagenes_servicios.sql`. Los servicios anteriores muestran «Sin imagen» hasta que se les adjunte una desde el formulario de modificación. Se aceptan JPG, PNG y WebP de hasta 5 MB.
