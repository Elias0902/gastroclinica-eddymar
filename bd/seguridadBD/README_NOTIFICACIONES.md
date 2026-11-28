# Notificaciones clínicas: diseño de las dos capas

**Estado:** diseño y DDL preparados; los endpoints y la UI dinámica aún no están implementados. Migración: `04_notificaciones_generales.sql`.

## Flujo

```mermaid
flowchart LR
  E[Acción del sistema] --> A[Transacción de negocio]
  A --> B[Bitácora técnica: actor, acción, referencia]
  A --> D{Destinatario}
  D -->|Usuario concreto| I[notificaciones]
  D -->|Global, rol o módulo| G[notificaciones_generales]
  I --> P[Campana y bandeja propia]
  G --> Q[Actividad visible según alcance]
  Q --> L[notificaciones_generales_leidas por usuario]
```

La entrega del aviso debe ocurrir tras confirmar la operación de negocio. Como negocio y seguridad son bases separadas, usar un evento pendiente o una cola transaccional para reintentar la publicación si falla la segunda escritura; no anunciar una acción de negocio que terminó en rollback.

## Tablas y alcance

| Capa | Persistencia | Quién la ve | Lectura |
| --- | --- | --- | --- |
| Individual | `notificaciones` existente | Solo `id_usuario` destinatario | `leido` de la misma fila |
| General | `notificaciones_generales` nueva | Global, rol destinatario o usuarios con acceso al módulo destinatario | Fila por usuario en `notificaciones_generales_leidas` |
| Auditoría | `bitacoras` existente | Personal autorizado de auditoría | No tiene estado de lectura |

La tabla individual actual **no tiene `alcance`** en el SQL del proyecto. Se mantiene individual por su `id_usuario`; no se añade una columna que repetiría esa relación. Su índice `(id_usuario, leido, fecha_notificacion)` ya existe. El DDL nuevo añade `id_modulo_destino` porque el alcance por módulo necesita un destino distinto del módulo que originó el evento.

No incluir nombres de pacientes, diagnósticos ni resultados en un aviso global. Usar un título genérico y una referencia interna; la pantalla de destino verifica de nuevo los permisos y la relación con la paciente.

## Acciones y permisos

| Acción | Individual | General |
| --- | --- | --- |
| Crear | Evento del sistema con destinatario válido | Evento del sistema con alcance válido |
| Leer y filtrar | Solo propias: tipo, leída, fecha | Solo visibles: módulo, actor, fecha, acción |
| Marcar leída / todas | `UPDATE` propio, idempotente | `INSERT IGNORE` de lectura por usuario, idempotente |
| Archivar | `status=0` solo propia | `status=0` solo administración |
| Eliminar | Solo propia leída; auditar | Solo administración, después de retención configurada; auditar |
| Editar | Nunca | Nunca; publicar otro evento |

Permisos especiales sugeridos en `permisos`: `notificaciones.ver_propias`, `notificaciones.marcar_leida`, `notificaciones.archivar_propias`, `notificaciones.eliminar_propias`, `notificaciones_generales.ver`, `notificaciones_generales.marcar_leida`, `notificaciones_generales.limpiar`, `notificaciones_generales.eliminar`. Se asignan mediante `accesos` y `permisos_usuario` existentes. `admin_notificaciones` puede ser un permiso administrativo, sin crear un rol adicional si Administrador o Superusuario ya cumple esa función.

## Endpoints propuestos

| Método y ruta | Permiso | Validación central |
| --- | --- | --- |
| `GET /api/notificaciones` | `ver_propias` | Usuario de sesión; filtros y paginación acotados; `WHERE id_usuario = sesión` |
| `GET /api/notificaciones/no-leidas` | `ver_propias` | Contar solo propias `status=1 AND leido=0` |
| `POST /api/notificaciones/{id}/leer` | `marcar_leida` | Propiedad del aviso; CSRF; repetición segura |
| `POST /api/notificaciones/leer-todas` | `marcar_leida` | Solo propias activas; CSRF |
| `POST /api/notificaciones/{id}/archivar` | `archivar_propias` | Propiedad; `status=0`; CSRF |
| `DELETE /api/notificaciones/{id}` | `eliminar_propias` | Propiedad, `leido=1`; CSRF; bitácora |
| `GET /api/notificaciones-generales` | `ver` | Alcance global/rol/módulo comprobado en servidor; filtros acotados |
| `POST /api/notificaciones-generales/{id}/leer` | `marcar_leida` | Visibilidad actual; `INSERT IGNORE`; CSRF |
| `POST /api/notificaciones-generales/leer-todas` | `marcar_leida` | Solo avisos visibles y activos; CSRF |
| `POST /api/notificaciones-generales/limpiar` | `limpiar` | Admin, rango de fechas obligatorio, módulo opcional, máximo por lote; CSRF |
| `DELETE /api/notificaciones-generales/{id}` | `eliminar` | Admin, antigüedad mínima configurable; CSRF; bitácora |

Los métodos y rutas anteriores son contrato propuesto. En el MVC actual pueden mapearse a `index.php?url=...&action=...` manteniendo las mismas comprobaciones. La creación de avisos no se expone como endpoint público: la invocan servicios internos tras eventos autorizados.

## Limpiar y eliminar generales

1. `limpiar` archiva (`status=0`) avisos anteriores a la fecha de corte, dentro del módulo indicado si aplica. No toca `bitacoras` ni borra lecturas.
2. `eliminar` físico se reserva para registros archivados que superaron la política de retención configurada. El borrado de lecturas asociadas ocurre por FK; antes se escribe en `bitacoras` el actor, rango o ID, acción, fecha y cantidad. No copiar el texto del aviso a la bitácora.
3. Una limpieza se hace por lotes y registra cantidad afectada; no acepta un rango sin límite superior ni permite limpiar avisos recientes por error.

## Pseudocódigo de eventos

```text
al_aprobar_pago(pago, actor):
  confirmar transacción del pago
  registrar bitácora técnica: actor, "aprobar_pago", pago.id
  publicar evento pendiente con idempotency_key = "pago_aprobado:" + pago.id
  consumidor: crear notificación individual para responsable de cobros
    título = "Pago aprobado"; enlace = ruta interna autorizada del pago

al_anular_cargo(cargo, actor, motivo):
  validar anulación y confirmar transacción
  registrar bitácora técnica: actor, "anular_cargo", cargo.id, motivo resumido
  publicar evento pendiente con idempotency_key = "cargo_anulado:" + cargo.id
  consumidor: crear general con módulo="Cargos", acción="anular",
    referencia_tipo="cargo", referencia_id=cargo.id, alcance="rol" de administración
    título = "Cargo anulado"; sin nombre ni datos clínicos en el texto

limpiar_generales(admin, fecha_hasta, modulo):
  exigir permiso limpiar, CSRF y fecha_hasta anterior al límite de retención
  repetir en lotes acotados:
    seleccionar IDs activos y elegibles con bloqueo
    UPDATE notificaciones_generales SET status=0 WHERE id IN IDs
    registrar en bitácora actor, filtro, cantidad y fecha
    COMMIT
```

**Bitácora vs aviso:** `bitacoras` guarda actor, acción, módulo, referencia, momento y resultado técnico. La notificación individual informa a un destinatario; la general resume un hecho para la UI. Un evento puede producir las tres cosas, pero cada registro tiene una función diferente.

## UI propuesta

- Campana en el topbar con badge del total no leído visible para el usuario (individual + general accesible).
- Panel breve con últimas cinco notificaciones propias y enlace a la bandeja completa.
- Bandeja con pestañas **Para mí** y **Actividad general**, filtros, paginación y acciones de lectura.
- Botón **Limpiar** solo para quien tenga permiso administrativo; diálogo de confirmación con rango y resumen de registros afectados.
