# Sistema de Gestión Galletas Naty’s

Documentación del sistema, las bases de datos, la instalación local y la recuperación ante fallas.

- [Integraciones de base de datos](#integraciones-de-base-de-datos)
- [Instalación y mantenimiento de las bases de datos](#instalación-y-mantenimiento-de-las-bases-de-datos)
- [Respaldos y recuperación](#respaldos-y-recuperación)

---

## 1. Resumen ejecutivo (en una frase)

**Naty's** es un **sistema web integral de gestión empresarial (tipo ERP a medida)** para la marca venezolana de galletas **Naty's**, de la empresa **Larense de Alimentos, C.A.** Centraliza todo el ciclo del negocio: **clientes, productos, materia prima, producción, pedidos, entregas, compras, pagos, finanzas, usuarios y reportería**, e incluye una **tienda en línea (e-commerce)** y un **asistente con Inteligencia Artificial**.

---

## 2. La empresa (¿a qué se refiere?)

- **Marca:** Naty's — 100% venezolana.
- **Empresa:** Larense de Alimentos, C.A.
- **Ubicación:** Carrera 3 entre calles 2 y 4, zona industrial 2, Barquisimeto, estado Lara, Venezuela.
- **Rubro:** fabricación y comercialización de galletas, repostería y pastelería.
- **Origen:** nace en diciembre de 2014 como marca filial; su fundador, el Sr. Rances González, comenzó en 2002 con una máquina artesanal de galletas.
- **Contacto:** info@natys.com.ve · +58.424.521.7016 · Instagram @natysvzla.

**Misión:** fabricar y comercializar productos de galletería y pastelería bajo los más altos estándares de calidad, tecnología y talento humano, generando satisfacción y confianza a aliados comerciales y clientes.

**Visión:** consolidarse como una de las principales marcas de alimentos del país, reconocida por su excelente calidad y relación precio/valor.

**Valores:** Honestidad, Calidad, Responsabilidad, Productividad, Disciplina y Competitividad.

**Líneas de producto (categorías):** Galletas Dulces, Galletas Saladas, Postres y Rellenas, Repostería, Arequipe.

---

## 3. ¿Para quién va? (usuarios y roles)

El sistema es de **uso interno de la empresa** (más una tienda pública para clientes). El acceso se controla por **roles y permisos**:

- **Superusuario:** acceso total e irrestricto.
- **Administrador:** gestión operativa del sistema.
- **Gerente:** supervisión y toma de decisiones globales.
- **Finanzas:** gestión económica (pagos, cuentas por cobrar/pagar, tasa).
- **Vendedor:** gestión del ciclo de ventas (pedidos, clientes).
- **Usuario:** acceso operativo limitado.
- **Cliente (e-commerce):** compra en la tienda en línea.

Cada rol ve solo los módulos y acciones que tiene permitidos (permisos por módulo y por acción: consultar, registrar, modificar, eliminar, etc.).

---

## 4. ¿Qué hace? (módulos y funcionalidades)

El sistema se organiza en módulos. Agrupados por área:

**A. Panel y tienda**
- **Dashboard:** indicadores clave (ventas, pedidos, clientes, usuarios), gráficas y transacciones recientes.
- **E-commerce (tienda en línea):** catálogo y compra para clientes.
- **Landing pública:** página de presentación de la marca.

**B. Clientes y proveedores**
- **Clientes** y **Tipos de clientes** (categorías VIP/crédito).
- **Proveedores.**

**C. Catálogo e inventario**
- **Categorías** y **Productos.**
- **Materias primas** y **Producciones** (fabricación, descuento de insumos y aumento de stock).

**D. Ventas y logística (facturación)**
- **Pedidos.**
- **Entregas** (logística por estado y dirección).
- **Compras** (a proveedores).
- **Promociones** (porcentaje, 2x1, monto fijo).

**E. Finanzas**
- **Pagos.**
- **Cuentas por cobrar** y **Cuentas por pagar.**
- **Tasa cambiaria** (precios en bolívares según la tasa del día).

**F. Seguridad y administración**
- **Usuarios, Roles, Permisos, Módulos.**
- **Bitácora** (auditoría de todas las acciones).
- **Notificaciones.**
- **Respaldos** (backups de base de datos).
- **Perfil** del usuario.

**G. Reportería e inteligencia**
- **Reportes generales** y **Reportes estadísticos** (con gráficas).
- **Inteligencia de Negocio:** clientes VIP, stock crítico, reposición urgente, seguimiento de producción, reporte de ventas del día, total con IVA, descuento por volumen, conversión de precio a bolívares y registro de pedido seguro.

**H. Ayuda y documentación**
- **Centro de Ayuda** (preguntas frecuentes + formulario de soporte que envía correo).
- **Manual de usuario** y **Documentación.**
- **Asistente con IA (chatbot)** con memoria de conversación.

---

## 5. ¿Cómo trabaja? (arquitectura y tecnología)

**Patrón de desarrollo:** MVC (Modelo–Vista–Controlador) en **PHP**, con **POO** (programación orientada a objetos) y **PDO** para el acceso a datos.

- **Modelos:** clases PHP que encapsulan la lógica y las consultas (cada uno con un método `manejarAccion()` que enruta las operaciones).
- **Vistas:** páginas que muestran la interfaz.
- **Controladores:** reciben la petición, validan sesión y permisos, llaman al modelo y cargan la vista.
- **FrontController + enrutador:** todas las URLs entran por `index.php?url=<modulo>` y se enrutan al controlador correspondiente.

**Bases de datos (MySQL), separadas por responsabilidad:**
- **Base de negocio (larence):** clientes, productos, pedidos, producción, etc.
- **Base de seguridad (larence_seguridad):** usuarios, roles, permisos, bitácora.

**Lógica avanzada dentro de la base de datos (arquitectura *data-driven*):**
- **Procedimientos almacenados:** cálculo de total con IVA, descuento por volumen, reporte de ventas del día, registro de pedido seguro (transacción con control de stock), verificación de reposición.
- **Función:** conversión de precio dólar→bolívar con la tasa vigente.
- **Vistas SQL:** clientes VIP, stock crítico, seguimiento de producción.
- **Disparadores (triggers):** validan reglas de negocio y auditan (p. ej. bloquear borrado de cliente con pedidos, impedir fechas de producción futuras, evitar stock negativo, proteger al administrador principal, exigir contraseñas seguras y registrar cambios de clave).

**Frontend / experiencia de usuario:**
- Interfaz responsive basada en **Bootstrap** (tema Kaiadmin), con **modo claro y modo oscuro**.
- **DataTables** para tablas, **SweetAlert** para alertas, gráficas en el dashboard.
- Operaciones por **AJAX** (sin recargar la página).

**Integraciones y servicios:**
- **Correos transaccionales** con PHPMailer: confirmación de cuenta, recuperación de contraseña y mensajes de soporte (con plantillas de marca).
- **Asistente IA (chatbot):** servicio independiente en **Python** con memoria contextual (RAG) — guarda conversaciones y mensajes para dar respuestas con trazabilidad sobre datos del sistema.
- **Multilenguaje** (español, inglés y otros) y **recorrido guiado** de ayuda interactiva.

---

## 6. Flujo de trabajo típico (ejemplo de punta a punta)

1. Un **cliente** se registra/inicia sesión (confirma su correo) y navega el catálogo en la **tienda**.
2. Se genera un **pedido**; el sistema valida **stock** y aplica **promociones/IVA/tasa** según corresponda.
3. **Producción** fabrica productos descontando **materia prima** y sumando **stock**.
4. Se programa la **entrega** y se registra el **pago**; finanzas controla **cuentas por cobrar/pagar**.
5. Cada acción queda en la **bitácora**; el **dashboard** y los **reportes** muestran el desempeño en tiempo real.
6. El **asistente IA** y el **Centro de Ayuda** dan soporte al usuario.

---

## 7. Diferenciadores / puntos fuertes (ideales para la presentación)

- Solución **integral**: cubre todo el ciclo del negocio en una sola plataforma.
- **Seguridad robusta**: roles/permisos, auditoría completa y reglas a nivel de base de datos.
- **Inteligencia de negocio** lista para decidir: clientes VIP, stock crítico, ventas del día.
- **Asistente con IA** con memoria, integrado al sistema.
- **Adaptado a Venezuela**: manejo de **tasa cambiaria** y precios en bolívares.
- **Experiencia moderna**: responsive, modo oscuro, tienda en línea y notificaciones.
- Construido con **buenas prácticas** (MVC, POO, PDO, dos bases de datos separadas).

---

## 8. Guion sugerido de diapositivas (para la PPT)

1. **Portada:** Naty's — Sistema integral de gestión · Larense de Alimentos, C.A.
2. **La empresa:** quiénes somos, historia, misión, visión, valores.
3. **El problema / la necesidad:** gestionar todo el negocio de forma centralizada y segura.
4. **La solución:** visión general del sistema y sus áreas.
5. **¿Para quién?:** roles y usuarios.
6. **Módulos (mapa):** panel, clientes, inventario, ventas, finanzas, seguridad, reportes, ayuda.
7. **Cómo funciona:** arquitectura MVC + PDO + POO, dos bases de datos.
8. **Lógica avanzada en BD:** procedimientos, funciones, vistas y triggers.
9. **Inteligencia de negocio:** VIP, stock crítico, ventas del día.
10. **Asistente IA y soporte.**
11. **Seguridad y auditoría.**
12. **Experiencia de usuario:** responsive, modo oscuro, e-commerce.
13. **Diferenciadores y cierre.**

---

*Documento generado como contexto del Sistema de Gestión Galletas Naty's — Larense de Alimentos, C.A.*


## Integraciones de base de datos

Esta sección detalla los objetos avanzados implementados en MariaDB
(arquitectura *Data-Driven*) y **dónde se conectan dentro del código PHP** (patrón MVC + PDO + POO).

> **Punto único de conexión (capa MVC):**
> - **Modelo:** `app/models/ObjetosAvanzados.php` envuelve procedimientos, función y vistas. Método `manejarAccion($accion, $datos)`.
> - **Controlador:** `app/controllers/InteligenciaController.php` valida sesión y permisos, despacha por `$_GET['action']` y devuelve JSON.
> - **Vista:** `app/views/inteligenciaView.php` y `assets/js/ajax/inteligencia_ajax.js`.
> - **Ruta:** `index.php?url=inteligencia` (registrada en `config/route.php`).
> - **Acceso:** Menú → *Reportes → Inteligencia de Negocio* (`components/menu.php`).
> - `app/models/Conexion.php` abre `larence` con `getConnectionNegocio()` y `larence_seguridad` con `getConnectionSeguridad()`.

---

### 1) Inteligencia Artificial — Memoria Contextual (RAG)

#### Tabla (Maestro) — `conversaciones_ia`
- **Qué hace:** gestiona las sesiones de chat del usuario (id del usuario, fecha de inicio, contexto general).
- **Dónde se conecta:**
  - **Modelo PHP:** `App/models/ConversacionesIA.php` (`manejarAccion('iniciar' | 'obtenerActiva' | 'consultar' | ...)`).
  - **Escritura/memoria del bot:** servicio Python `chatbot_service/app/memory.py` y `chatbot_service/app/db.py`.
  - **Lectura en el panel:** `InteligenciaController` (`action=conversaciones_ia`) → vista, tabla *"Mis conversaciones con el asistente IA"* (JS `cargarConversaciones()`).

#### Tabla (Detalle) — `mensajes_ia`
- **Qué hace:** bitácora cronológica del diálogo; identifica el emisor (`usuario`/`ia`) y enlaza con un registro de negocio mediante `id_referencia` (trazabilidad, ej. un pedido).
- **Dónde se conecta:**
  - **Modelo PHP:** `App/models/MensajesIA.php` (`manejarAccion('registrar' | 'historial' | 'ultimos' | ...)`).
  - **Servicio Python:** `chatbot_service` (memoria del chat).
  - Referenciada por `ConversacionesIA` para mostrar el primer y último mensaje de cada sesión.

---

### 2) Seguridad y Auditoría (Triggers / Disparadores)

> Los triggers se disparan **solos** a nivel de BD. La conexión con el código es el **flujo PHP que ejecuta el INSERT/UPDATE/DELETE** que los activa. Cuando un trigger lanza `SIGNAL SQLSTATE '45000'` (regla de negocio), el `catch (PDOException)` del modelo detecta el código `45000` y muestra el **mensaje limpio** definido en la BD.

#### `trg_bloquear_eliminar_cliente`  *(BD negocio · BEFORE DELETE en `clientes`)*
- **Qué hace:** bloquea el borrado físico de un cliente que tenga pedidos (`SIGNAL 45000`).
- **Dónde se conecta:** `App/models/Cliente.php`. La app usa **borrado lógico** (`status = 0`), por lo que en operación normal no se dispara; si ocurriera un DELETE físico, el `catch` del modelo recibe el error.

#### `trg_validar_fecha_produccion`  *(BD negocio · BEFORE INSERT en `producciones`)*
- **Qué hace:** rechaza registrar una producción con **fecha futura**.
- **Dónde se conecta:** `App/models/Produccion.php` → `Registrar_Produccion()`. El `catch` detecta `45000` y devuelve el mensaje del trigger al usuario.

#### `trg_validar_stock_positivo`  *(BD negocio · BEFORE UPDATE en `productos`)*
- **Qué hace:** impide que el stock quede negativo (`SIGNAL 45000`).
- **Dónde se conecta:** cualquier actualización de stock de productos: `App/models/Producto.php` y `App/models/Produccion.php` (descuento de inventario) → `catch` con manejo de `45000`.

#### `trg_auditoria_borrado_producto`  *(BD negocio · AFTER DELETE en `productos`)*
- **Qué hace:** genera un respaldo lógico automático antes de perder el producto.
- **Dónde se conecta:** automático. La app usa borrado lógico en `App/models/Producto.php`, así que normalmente permanece inactivo.

#### `trg_auditoria_precio_producto`  *(BD negocio · AFTER UPDATE en `productos`)*
- **Qué hace:** audita los cambios de precio de un producto.
- **Dónde se conecta:** automático al modificar un producto desde `App/models/Producto.php` (`Modificar`).

#### `trg_validar_pass_seguro`  *(BD seguridad · BEFORE INSERT en `usuarios`)*
- **Qué hace:** exige una longitud mínima en la contraseña (`SIGNAL 45000`).
- **Dónde se conecta:** `App/models/Usuario.php` → `Registrar_Usuario()` (`catch` con manejo de `45000`).
- **Nota:** valida `LENGTH(password_usuario)`; como PHP guarda el **hash** (`password_hash`, ~60 caracteres), en la práctica el trigger no se dispara. La validación real de la contraseña la hace el PHP en `setUsuarioData()` (regex de mayúscula + punto, 6–11 caracteres).

#### `trg_proteger_rol_admin`  *(BD seguridad · BEFORE UPDATE en `usuarios`)*
- **Qué hace:** impide cambiar/degradar el rol del administrador principal (`id_usuario = 1`).
- **Dónde se conecta:** `App/models/Usuario.php` → `Modificar` (`catch` con manejo de `45000`).

#### `trg_proteger_admin`  *(BD seguridad · BEFORE DELETE en `usuarios`)*
- **Qué hace:** impide eliminar al administrador principal (`id_usuario = 1`).
- **Dónde se conecta:** `App/models/Usuario.php` → `Eliminar` (si se intentara borrado físico) → `catch 45000`.

#### `trg_auditoria_fallo_acceso`  *(BD seguridad · AFTER UPDATE en `usuarios`)*
- **Qué hace:** cuando cambia `password_usuario`, registra el evento en `bitacoras` (módulo *Seguridad*, acción *Cambio de Clave*).
- **Dónde se conecta:** automático al actualizar el usuario desde `App/models/Usuario.php` (`Modificar`).

---

### 3) Lógica de Negocio (Procedimientos Almacenados y Función)

> Todos viven en la BD de negocio. Se invocan desde `ObjetosAvanzados.php` y se exponen vía `InteligenciaController` → vista.

#### Procedimiento — `calcular_total_con_iva(IN p_id_pedido, OUT p_total_final)`
- **Qué hace:** toma el total del pedido y devuelve el monto con **16% de IVA**.
- **Dónde se conecta:** `ObjetosAvanzados::totalConIva()` ← `InteligenciaController` `action=total_iva` ← vista, tarjeta *"Total con IVA"* (JS `calcularTotalIva()`).

#### Procedimiento — `verificar_reposicion(IN p_total_final)`
- **Qué hace:** lista los productos con **stock crítico (< 10 unidades)**.
- **Dónde se conecta:** `ObjetosAvanzados::verificarReposicion()` ← `action=reposicion` ← vista, tabla *"Reposición urgente"* (JS `cargarReposicion()`).

#### Procedimiento — `aplicar_descuento_volumen(IN p_id_detalle)`
- **Qué hace:** aplica **10% de descuento** a la línea de pedido si su cantidad supera **50 unidades**.
- **Dónde se conecta:** `ObjetosAvanzados::aplicarDescuentoVolumen()` ← `action=descuento_volumen` (POST) ← vista, tarjeta *"Descuento volumen"* (JS `aplicarDescuentoVolumen()`).

#### Procedimiento — `generar_reporte_ventas_dia(IN p_fecha)`
- **Qué hace:** devuelve las ventas de una fecha agrupadas por producto (total vendido y monto).
- **Dónde se conecta:** `ObjetosAvanzados::reporteVentasDia()` ← `action=reporte` ← vista, sección *"Reporte de ventas del día"* (JS `cargarReporteVentas()`).

#### Procedimiento — `registrar_pedido_seguro(IN p_id_cliente, p_id_producto, p_cantidad, p_precio, OUT p_mensaje)`
- **Qué hace:** registra un pedido en una **transacción atómica** con `START TRANSACTION` + `SELECT ... FOR UPDATE`; descuenta stock o revierte (`ROLLBACK`) si es insuficiente, devolviendo un mensaje.
- **Dónde se conecta:** `ObjetosAvanzados::registrarPedidoSeguro()` ← `action=pedido_seguro` (POST) ← vista, tarjeta *"Pedido seguro"* (JS `registrarPedidoSeguro()`).

#### Función — `calcular_precio_bs(p_precio_dolares) → DECIMAL`
- **Qué hace:** multiplica un precio en dólares por la **tasa vigente** (`tasa_dia` con `status = 1`, la más reciente) y devuelve el precio en bolívares.
- **Dónde se conecta:** `ObjetosAvanzados::precioEnBolivares()` (la función se invoca dentro de un `SELECT`) ← `action=precio_bs` ← vista, tarjeta *"Precio en Bs"* (JS `calcularPrecioBs()`).

---

### 4) Vistas (Views) de Inteligencia de Datos

#### Vista — `vista_clientes_vip`
- **Qué hace:** lista los clientes con compras históricas **superiores a 1000** (`id_cliente`, `gastado`).
- **Dónde se conecta:** `ObjetosAvanzados::clientesVip()` (hace `JOIN clientes` para traer el nombre) ← `action=vip` ← vista, tabla *"Clientes VIP"* (JS `cargarVip()`).

#### Vista — `vista_stock_critico_natys`
- **Qué hace:** productos con **stock < 50** junto a su categoría.
- **Dónde se conecta:** `ObjetosAvanzados::stockCritico()` ← `action=stock` ← vista, tabla *"Stock crítico"* (JS `cargarStock()`).

#### Vista — `vista_seguimiento_produccion`
- **Qué hace:** producto, cantidad producida, fecha y **materia prima estimada usada** (cantidad × 0.5).
- **Dónde se conecta:** `ObjetosAvanzados::seguimientoProduccion()` ← `action=seguimiento` ← vista, tabla *"Seguimiento de producción"* (JS `cargarProduccion()`).

---

### 5) Optimizaciones de Arquitectura y Metadatos

#### Tabla con metadatos — `modulos`
- **Qué hace:** los 25 módulos se enriquecieron con `descripcion` (ayuda contextual) y `tipo_modulo` (`Seguridad`/`Negocio`) para reportería y gestión de permisos.
- **Dónde se conecta:** `App/models/Modulo.php` / `App/controllers/ModuloController.php`; usado por la gestión de permisos (`Permiso.php`) y la ayuda contextual (`App/controllers/AyudaController.php`).

#### Refactorización — `entregas` (se eliminó `entrega_pedidos`)
- **Qué hace:** `entregas` centraliza el flujo de logística guardando directamente el `id_pedido` y el `id_estado`, reduciendo JOINs.
- **Dónde se conecta:** `App/models/Entrega.php` / `App/controllers/EntregaController.php`.

---

### 6) Tabla resumen (objeto → dónde se conecta)

| Objeto BD | Tipo | Modelo PHP | Acción (controlador) | Dónde se ve |
|---|---|---|---|---|
| `calcular_total_con_iva` | Procedimiento | `ObjetosAvanzados::totalConIva` | `total_iva` | Tarjeta "Total con IVA" |
| `verificar_reposicion` | Procedimiento | `ObjetosAvanzados::verificarReposicion` | `reposicion` | Tabla "Reposición urgente" |
| `aplicar_descuento_volumen` | Procedimiento | `ObjetosAvanzados::aplicarDescuentoVolumen` | `descuento_volumen` (POST) | Tarjeta "Descuento volumen" |
| `generar_reporte_ventas_dia` | Procedimiento | `ObjetosAvanzados::reporteVentasDia` | `reporte` | "Reporte de ventas del día" |
| `registrar_pedido_seguro` | Procedimiento | `ObjetosAvanzados::registrarPedidoSeguro` | `pedido_seguro` (POST) | Tarjeta "Pedido seguro" |
| `calcular_precio_bs` | Función | `ObjetosAvanzados::precioEnBolivares` | `precio_bs` | Tarjeta "Precio en Bs" |
| `vista_clientes_vip` | Vista | `ObjetosAvanzados::clientesVip` | `vip` | Tabla "Clientes VIP" |
| `vista_stock_critico_natys` | Vista | `ObjetosAvanzados::stockCritico` | `stock` | Tabla "Stock crítico" |
| `vista_seguimiento_produccion` | Vista | `ObjetosAvanzados::seguimientoProduccion` | `seguimiento` | Tabla "Seguimiento de producción" |
| `conversaciones_ia` | Tabla | `ConversacionesIA` | `conversaciones_ia` | Tabla "Mis conversaciones" |
| `mensajes_ia` | Tabla | `MensajesIA` | (lectura interna) | — / chatbot Python |
| `trg_validar_fecha_produccion` | Trigger | `Produccion::Registrar_Produccion` (catch 45000) | automático | Mensaje al guardar producción |
| `trg_validar_stock_positivo` | Trigger | `Producto` / `Produccion` (catch 45000) | automático | Mensaje al actualizar stock |
| `trg_bloquear_eliminar_cliente` | Trigger | `Cliente` (catch 45000) | automático | (borrado lógico, no se dispara) |
| `trg_auditoria_borrado_producto` | Trigger | `Producto` | automático | Respaldo en BD |
| `trg_auditoria_precio_producto` | Trigger | `Producto::Modificar` | automático | Auditoría en BD |
| `trg_validar_pass_seguro` | Trigger | `Usuario::Registrar_Usuario` (catch 45000) | automático | (ver nota: valida el hash) |
| `trg_proteger_rol_admin` | Trigger | `Usuario::Modificar` (catch 45000) | automático | Mensaje al editar admin |
| `trg_proteger_admin` | Trigger | `Usuario::Eliminar` (catch 45000) | automático | Mensaje al eliminar admin |
| `trg_auditoria_fallo_acceso` | Trigger | `Usuario::Modificar` | automático | Bitácora "Cambio de Clave" |


---

## Instalación y mantenimiento de las bases de datos

### Volcados base

Los dos SQL en `bd/` son los volcados de instalación. En una instancia nueva de MariaDB crea las dos bases y selecciona la correspondiente antes de importar cada archivo. Los volcados contienen instrucciones que reemplazan objetos con el mismo nombre, así que usa una instancia de instalación o de prueba.

| Base | Volcado |
| --- | --- |
| `larence` | [Volcado de negocio](bd/negocioBD/larence%2008-09-2026%206pm.sql) |
| `larence_seguridad` | [Volcado de seguridad](bd/seguridadBD/larence_seguridad%2008-09-2026%206pm.sql) |

Después de importar, aplica [la corrección de procedimientos](#corrección-de-procedimientos-del-volcado-de-negocio) en negocio y [la migración del catálogo de respaldos](#migración-del-catálogo-de-respaldos) en seguridad. Mantén los volcados de instalación fuera del acceso HTTP al publicar el proyecto.

### Corrección de procedimientos del volcado de negocio

El volcado de negocio del 8 de septiembre de 2026 todavía define cuatro procedimientos con nombres antiguos. Aplica este bloque después de importar ese volcado. Si administras una base en funcionamiento, revisa primero sus definiciones con `SHOW CREATE PROCEDURE` y conserva el respaldo de las rutinas existentes. Copia el bloque a la pestaña **SQL** de phpMyAdmin o ejecútalo con el cliente de MariaDB. Si configuraste otro nombre de base, cambia la instrucción `USE`.

```sql
USE larence;

DELIMITER $$

DROP PROCEDURE IF EXISTS calcular_total_con_iva$$
CREATE PROCEDURE calcular_total_con_iva(IN p_id_pedido INT, OUT p_total_final DECIMAL(10,2))
BEGIN
    DECLARE v_subtotal DECIMAL(10,2);
    SELECT monto_total_pedido INTO v_subtotal
    FROM pedidos WHERE id_pedido = p_id_pedido;
    SET p_total_final = v_subtotal * 1.16;
END$$

DROP PROCEDURE IF EXISTS generar_reporte_ventas_dia$$
CREATE PROCEDURE generar_reporte_ventas_dia(IN p_fecha DATE)
BEGIN
    SELECT p.nombre_producto,
           SUM(dp.cantidad) AS total_vendido,
           SUM(dp.cantidad * dp.precio_unitario) AS monto_total
    FROM productos p
    JOIN detalle_pedidos dp ON p.id_producto = dp.id_producto
    JOIN pedidos ped ON dp.id_pedido = ped.id_pedido
    WHERE ped.fecha_pedido = p_fecha
    GROUP BY p.nombre_producto;
END$$

DROP PROCEDURE IF EXISTS aplicar_descuento_volumen$$
CREATE PROCEDURE aplicar_descuento_volumen(IN p_id_detalle INT)
BEGIN
    UPDATE detalle_pedidos
    SET precio_unitario = precio_unitario * 0.90
    WHERE id_detalle_pedido = p_id_detalle AND cantidad > 50;
END$$

DROP PROCEDURE IF EXISTS sp_actualizar_tasa_cambio$$
CREATE PROCEDURE sp_actualizar_tasa_cambio(IN p_moneda VARCHAR(50), IN p_monto DECIMAL(10,2))
BEGIN
    INSERT INTO tasa_dia (id_moneda, monto_tasa, fecha_tasa, status)
    SELECT id_moneda, p_monto, NOW(), 1
    FROM monedas WHERE nombre_moneda = p_moneda LIMIT 1;
END$$

DELIMITER ;
```

### Ajuste histórico de precio unitario

Este ajuste se usó cuando algunas líneas guardaban el subtotal en `detalle_pedidos.precio_unitario`. Sustituye los valores diferentes por el **precio de venta actual** del producto y conserva el total guardado en `pedidos`. Puede sobrescribir precios históricos o descuentos válidos. Para recuperar datos antiguos, identifica primero los detalles afectados, valida su precio histórico y limita cualquier actualización a esas filas después de guardar un respaldo. Este bloque se conserva como referencia del ajuste original.

```sql
UPDATE detalle_pedidos d
INNER JOIN productos p ON p.id_producto = d.id_producto
SET d.precio_unitario = p.precio_venta
WHERE ABS(d.precio_unitario - p.precio_venta) >= 0.01;
```

### Cuentas de base de datos del chatbot

En instalaciones que usan el chatbot, configura credenciales separadas para consultas y memoria. La primera cuenta tiene lectura en los esquemas requeridos por el servicio. La segunda tiene lectura e inserción en las dos tablas de historial. Ajusta el alcance de lectura a los datos que use la instalación. Cambia los marcadores por contraseñas distintas y guárdalas en el entorno privado del servicio.

```sql
CREATE USER IF NOT EXISTS 'natys_bot_lectura'@'localhost'
    IDENTIFIED BY 'REEMPLAZAR_CLAVE_LECTURA';
GRANT SELECT ON larence.* TO 'natys_bot_lectura'@'localhost';
GRANT SELECT ON larence_seguridad.* TO 'natys_bot_lectura'@'localhost';

CREATE USER IF NOT EXISTS 'natys_bot_memoria'@'localhost'
    IDENTIFIED BY 'REEMPLAZAR_CLAVE_MEMORIA';
GRANT SELECT, INSERT ON larence_seguridad.conversaciones_ia TO 'natys_bot_memoria'@'localhost';
GRANT SELECT, INSERT ON larence_seguridad.mensajes_ia TO 'natys_bot_memoria'@'localhost';
```

En `chatbot_service/.env`, el usuario de lectura corresponde a `DB_USER` y `DB_PASSWORD`. El usuario de memoria corresponde a `DB_USER_SECURITY` y `DB_PASSWORD_SECURITY`.

---

## Respaldos y recuperación

### Alcance de la práctica local

La instalación de XAMPP valida la creación, el bloqueo, el catálogo, la automatización y la restauración. Genera respaldos reales de las bases configuradas en esa PC. Un completo conjunto contiene `larence` y `larence_seguridad`. Los incrementales y diferenciales conservan los cambios de los binlogs de ambos esquemas, incluidos los borrados.

- Copias principales en `C:/xampp/natys_backups`.
- Réplica local en `D:/Natys_Respaldos_Replica`. Se comprobó que `C:` y `D:` son discos físicos distintos de la misma PC.
- Tarea de Windows **Natys - Respaldos locales**. Revisa trabajos pendientes cada cinco minutos y funciona mientras la cuenta de Windows tenga una sesión iniciada y MariaDB esté disponible.
- La réplica compara el SHA-256 al publicar cada archivo nuevo. Los manifiestos vinculan el SQL a su tamaño, hash, base temporal y dependencias. Las copias publicadas se conservan hasta que se defina una política de retención.
- Se probaron restauraciones desde `D:` en MariaDB aislado. Tanto el completo con su cadena incremental como el completo con el diferencial recuperaron 53 tablas y vistas de ambas bases. También se comprobaron el bloqueo y los reintentos sin duplicados.

| Estrategia | Horario local de Caracas | Para restaurar |
| --- | --- | --- |
| Completo conjunto | Lunes a las 02:00 | El SQL del completo y su manifiesto |
| Diferencial | Cada día a las 02:15 | El completo base y el diferencial elegido |
| Incremental | Cada hora | El completo base y los incrementales de la cadena en orden |

Cada día se programa un diferencial. Los incrementales entre esos cortes reducen la pérdida posible si se conserva al menos uno de los discos. Los horarios se expresan en `America/Caracas`. Si el equipo estuvo apagado, el siguiente ciclo disponible captura desde la última posición válida. El programa no fabrica puntos intermedios que quedaron sin ejecutar.

### Si el sistema falla en la hora 23

Si `C:` falla y `D:` sobrevive, recupera hasta **el último punto que llegó a `D:` y forma una cadena válida**. Por ejemplo, si el último incremental verificado quedó a las 22:00 y la falla ocurre a las 22:59, se podrían perder los cambios posteriores a las 22:00. La frecuencia horaria limita la ventana nominal en condiciones normales. Una tarea atrasada, una réplica fallida o un equipo apagado amplían esa ventana.

Si un incendio, robo u otro incidente destruye toda la PC, pueden perderse las dos copias locales. Para recuperar fuera de ese escenario hace falta una copia verificada en otro equipo o servicio, con independencia física. El **objetivo de punto de recuperación (RPO)** expresa cuántos cambios se acepta perder. Se mide desde el último punto recuperable que realmente sobrevivió. [Definición de RPO de NIST](https://csrc.nist.gov/glossary/term/recovery_point_objective)

### Migración del catálogo de respaldos

En phpMyAdmin, selecciona la base configurada en `DB_NAME_SECURITY` antes de ejecutar el bloque. La instalación estándar usa `larence_seguridad`. Se puede ejecutar otra vez. MariaDB puede mostrar notas cuando ya existen las columnas o el índice.

```sql
ALTER TABLE respaldos
    ADD COLUMN IF NOT EXISTS respaldo_uid CHAR(32) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS sha256 CHAR(64) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
    ADD UNIQUE INDEX IF NOT EXISTS uq_respaldos_uid (respaldo_uid),
    MODIFY COLUMN total_registros INT DEFAULT NULL;
```

### Configuración local en XAMPP

1. Usa carpetas privadas fuera de `htdocs`. En NTFS, restringe la ACL a las cuentas que administran o ejecutan los respaldos. Habilita la herencia para los archivos nuevos y verifica el acceso bajo las cuentas efectivas de Apache y del Programador de tareas.
2. En la sección `[mysqld]` de `C:/xampp/mysql/bin/my.ini`, configura los binlogs. Si ya existe `server-id`, conserva una sola definición. Ajusta los nombres de los filtros a los esquemas configurados y reinicia MariaDB durante una ventana de mantenimiento.

```ini
server-id=1
log-bin=natys-bin
binlog-format=ROW
binlog-do-db=larence
binlog-do-db=larence_seguridad
expire_logs_days=14
sync_binlog=1
```

3. En el `.env` del proyecto, define las rutas privadas, una etiqueta de generación de binlogs y un ID de usuario válido para el catálogo automático. Usa una etiqueta nueva y crea otro completo si se reemplazan o pierden los binlogs o cambia la instancia. La réplica se habilita con una ruta local en otra unidad.

```dotenv
DB_HOST_NEGOCIO=127.0.0.1
DB_PORT_NEGOCIO=3306
DB_HOST_SECURITY=127.0.0.1
DB_PORT_SECURITY=3306
NATYS_BACKUP_DIR=C:/xampp/natys_backups
NATYS_BACKUP_REPLICA_DIR=D:/Natys_Respaldos_Replica
NATYS_BACKUP_PROYECTO=1
NATYS_BINLOG_GENERACION=xampp-local-1
NATYS_BACKUP_USUARIO_ID=2
```

PDO y `mysqldump` comparten host y puerto. Para el completo conjunto, ambas bases deben estar en la misma instancia TCP y la cuenta de volcado debe tener acceso a las dos. La cuenta que captura cambios necesita permisos para consultar y rotar binlogs. La cuenta Windows que ejecuta PHP también debe leer los archivos cerrados. Selecciona el esquema correspondiente antes de ejecutar cambios de estructura porque MariaDB registra DDL como sentencias.

4. En Windows, programa la tarea **Natys - Respaldos locales** para ejecutar PHP con `--cadena` cada cinco minutos. Utiliza la raíz del proyecto como directorio de inicio y configura la tarea para omitir una nueva ejecución si ya existe una en curso. Para operar después de cerrar sesión, configura el arranque de MariaDB como servicio y la tarea con una cuenta que pueda ejecutarla sin sesión interactiva.

```powershell
& 'C:/xampp/php/php.exe' 'C:/xampp/htdocs/natys-larence/app/utils/ejecutar_respaldos.php' --cadena
```

El comando devuelve `0` si termina correctamente o si otro ciclo tiene el bloqueo y `1` si falla. Los resultados se registran en `.automaticos-estado.json` en el destino principal y se muestran en **Gestión de Respaldos → Respaldos automáticos**. Los horarios de cada tipo se definen en [RespaldoAutomatico.php](app/models/Backups/RespaldoAutomatico.php). La invocación sin `--cadena` usa la programación anterior del panel.

### Copia dentro del proyecto

Con `NATYS_BACKUP_PROYECTO=1`, cada ciclo programado copia los respaldos completos, diferenciales e incrementales disponibles en `NATYS_BACKUP_DIR` a `storage/respaldos/`. En XAMPP la carpeta queda en `C:\xampp\htdocs\natys-larence\storage\respaldos`. La primera ejecución incorpora las copias existentes. Las siguientes copian las nuevas y verifican por SHA‑256 los SQL ya guardados. El panel muestra el resultado en **Gestión de Respaldos → Respaldos automáticos → Copia dentro del proyecto**. Ejecuta el comando `--cadena` de arriba para actualizarla de inmediato.

Cada respaldo está en una carpeta con su ID. Las carpetas `cambios-<id>` contienen diferenciales o incrementales. Conserva juntos el SQL y `manifest.json`. Apache bloquea el acceso HTTP directo y Git ignora las copias generadas. En otra instalación, conserva los dos `.htaccess` y da acceso al directorio únicamente a las cuentas que administran y ejecutan los respaldos. Esta copia reside en el mismo equipo y puede modificarse desde el sistema de archivos. La pérdida de la unidad puede afectar a ambas copias locales.

Para verificar y preparar una restauración desde la copia del proyecto, ejecuta desde la raíz de Naty’s y reemplaza los IDs por los de tus manifiestos:

```powershell
# Verificar únicamente el completo
& 'C:/xampp/php/php.exe' app/utils/respaldar_cambios.php verificar ID_COMPLETO --proyecto

# Verificar el completo y el punto diferencial o incremental elegido
& 'C:/xampp/php/php.exe' app/utils/respaldar_cambios.php verificar ID_COMPLETO ID_FINAL --proyecto
```

El verificador devuelve un arreglo JSON con las rutas SQL en orden. Para un diferencial devuelve el completo y el diferencial elegido. Para un incremental devuelve el completo y los incrementales requeridos hasta el punto elegido. Aplica los SQL en ese orden, en una sola sesión del cliente MariaDB con `--binary-mode`, siguiendo la restauración aislada descrita abajo. Si una copia del proyecto falla la verificación, conserva la carpeta afectada fuera de `storage/respaldos/` y vuelve a ejecutar `--cadena` para reconstruirla desde el origen mientras esté disponible.

Para preparar un SQL de recuperación en Windows, copia los bytes de las piezas verificadas a un archivo nuevo dentro del directorio privado. Para recuperar únicamente el completo, omite `ID_FINAL`.

```powershell
$json = & 'C:/xampp/php/php.exe' app/utils/respaldar_cambios.php verificar ID_COMPLETO ID_FINAL --proyecto
if ($LASTEXITCODE -ne 0) { throw 'El respaldo no pasó la verificación.' }
$archivos = ($json -join "`n") | ConvertFrom-Json
$sql = 'C:/xampp/natys_backups/restauracion-validada.sql'
$salida = [IO.File]::Open($sql, [IO.FileMode]::CreateNew, [IO.FileAccess]::Write)
try {
    foreach ($a in $archivos) {
        $entrada = [IO.File]::OpenRead($a)
        try { $entrada.CopyTo($salida); $salida.WriteByte(10) }
        finally { $entrada.Dispose() }
    }
} finally { $salida.Dispose() }
```

Con una instancia de prueba ya creada, cambia `33318` por su puerto y confirma que coincidan el puerto y el directorio de datos esperados y que el programador de eventos esté apagado. El ejemplo usa la cuenta `root` local de prueba.

```powershell
$mysql = 'C:/xampp/mysql/bin/mysql.exe'
$instancia = @('--no-defaults', '--protocol=TCP', '--host=127.0.0.1', '--port=33318', '--user=root')
& $mysql @instancia --execute='SELECT @@port, @@datadir, @@event_scheduler;'
```

Una vez confirmado el destino aislado, importa el archivo y valida ambas bases. Conserva el SQL unido bajo los mismos permisos que las copias.

```powershell
$cliente = Start-Process -FilePath $mysql -ArgumentList ($instancia + '--binary-mode') -RedirectStandardInput $sql -WindowStyle Hidden -Wait -PassThru
if ($cliente.ExitCode -ne 0) { throw 'Falló la restauración.' }
& $mysql @instancia --execute='SHOW DATABASES;'
```

### Retención inmutable de la cadena automática

El ciclo puede publicar una copia externa de los puntos automáticos vigentes en Amazon S3. Configura un bucket privado con versionado y **Object Lock**, y ejecuta AWS CLI v2 con una identidad del Programador de tareas autorizada para consultar la configuración del bucket, subir objetos con retención y verificar las versiones exactas. La configuración se activa mediante estas variables:

```dotenv
NATYS_BACKUP_LOCK_BUCKET=nombre-del-bucket-autorizado
NATYS_BACKUP_LOCK_CUENTA=id-de-12-digitos-del-propietario
NATYS_BACKUP_LOCK_DIAS=dias-de-retencion-aprobados
# Si la tarea no tiene AWS CLI en PATH, indica su ruta absoluta.
# NATYS_BACKUP_AWS_CLI=C:/Program Files/Amazon/AWSCLIV2/aws.exe
```

Se publican los SQL y sus manifiestos bajo `natys/respaldos/`. El ciclo verifica el SHA‑256, la longitud, el ID de versión y la retención `COMPLIANCE` antes de indicar que la cadena está protegida. Cada pieza conserva la misma fecha de vencimiento, calculada desde la creación del completo más siete días de captura y los días configurados. La ruta admite archivos individuales de hasta 5 GiB. El estado de la cadena local se sigue mostrando si la transferencia falla.

Para un simulacro desde S3, recupera las versiones verificadas usando los registros `.inmutable-*.json` del destino principal o el listado de versiones del bucket. Conserva los nombres de carpetas y archivos y pasa el verificador de cadena antes de aplicar el SQL. [Object Lock en modo Compliance](https://docs.aws.amazon.com/AmazonS3/latest/userguide/object-lock.html)

### Prueba manual y restauración

Crea un completo de **Negocio y seguridad** en **Gestión de Respaldos**. El completo que inicia una cadena guarda las coordenadas en la sección `binlog` del manifiesto y pausa las escrituras durante el volcado local. En **Respaldar cambios**, usa el ID de ese completo. Para continuar una cadena incremental, indica también el ID del incremental inmediatamente anterior de esa cadena. Los diferenciales parten del completo. En **Copias de cambios** puedes descargar los SQL y sus manifiestos.

El servidor guarda los completos en carpetas por ID y las copias de cambios en carpetas `cambios-<id>`. Conserva el SQL y `manifest.json` juntos. El panel muestra nombres con fecha y ajusta el nombre del SQL en el manifiesto descargado. Si vas a usar el verificador por ID, preserva las carpetas y archivos con sus nombres tal como están en el servidor.

```powershell
& 'C:/xampp/php/php.exe' app/utils/respaldar_cambios.php incremental ID_COMPLETO
& 'C:/xampp/php/php.exe' app/utils/respaldar_cambios.php incremental ID_COMPLETO ID_INCREMENTAL_ANTERIOR
& 'C:/xampp/php/php.exe' app/utils/respaldar_cambios.php diferencial ID_COMPLETO
& 'C:/xampp/php/php.exe' app/utils/respaldar_cambios.php verificar ID_COMPLETO ID_FINAL
```

Para recuperar desde otro disco o equipo, configura temporalmente `NATYS_BACKUP_DIR` con la carpeta recuperada en el entorno del verificador. El comando `verificar` valida hashes y continuidad, y devuelve las rutas SQL en orden. En un servidor aislado de MariaDB comprueba el puerto y el directorio de datos antes de importar. Concatena las piezas en el orden devuelto e impórtalas en **una sola sesión** del cliente de MariaDB, con el programador de eventos desactivado durante el simulacro. Antes de habilitar el servicio recuperado, valida las dos bases y contrasta registros recientes, vistas, rutinas y reglas del negocio. El restaurador del panel está destinado a las exportaciones anteriores. [Aplicación de binlogs con el cliente de MariaDB](https://mariadb.com/docs/server/clients-and-utilities/logging-tools/mariadb-binlog/using-mariadb-binlog)

### Paso a producción y recuperación ante pérdida del equipo

1. Ejecuta la base de datos y los trabajos en infraestructura que pueda operar sin una sesión de escritorio. En un hosting, confirma acceso a binlogs y a las herramientas de respaldo. Si MariaDB es administrado, usa la función de copias y recuperación a un punto en el tiempo del proveedor y prueba su restauración. El capturador actual requiere acceso local a los binlogs y la réplica actual usa un segundo volumen Windows.
2. Mantén un completo y las cadenas necesarias en un almacenamiento **fuera del servidor y en otra ubicación**, con cifrado, acceso independiente y una copia versionada con retención inmutable o fuera de línea. Guarda también la configuración, los archivos del sistema que no están en MariaDB y el procedimiento de recuperación de las claves. [Guía de respaldos de CISA](https://www.cisa.gov/sites/default/files/publications/CISA_MS-ISAC_Ransomware%20Guide_S508C_.pdf)
3. Si se necesita un objetivo más cercano a cero pérdida, archiva binlogs fuera del servidor de forma continua o en intervalos cortos y mide el retraso real de la transferencia. Por ejemplo, un RPO de cinco minutos exige comprobar que el último punto verificado en destino quede dentro de esa ventana. Evalúa replicación a otra ubicación con confirmación de durabilidad si el negocio exige conservar prácticamente todas las transacciones confirmadas. Mantén respaldos independientes para poder volver atrás tras borrados o corrupción. [Recuperación a un punto en el tiempo en MariaDB](https://mariadb.com/docs/server/server-usage/backup-and-restore/mariadb-backup/point-in-time-recovery-pitr-mariadb-backup)
4. Revisa la durabilidad del motor en el servidor. Para InnoDB con binlogs, evalúa `sync_binlog=1` e `innodb_flush_log_at_trx_commit=1` y prueba su impacto en el rendimiento. Estos ajustes protegen el registro local frente a una caída del motor. La cobertura frente a la pérdida del equipo depende de que los cambios lleguen al destino externo. [Durabilidad de InnoDB y binlogs](https://mariadb.com/docs/server/server-usage/storage-engines/innodb/binary-log-group-commit-and-innodb-flushing-performance)
5. Monitoriza la antigüedad del último punto recuperable **en destino**, huecos en los binlogs, fallos de réplica y espacio libre. Conserva cada completo mientras algún respaldo dependa de él. Prueba periódicamente **desde otro equipo y usando solo el destino remoto**. Mide cuánto se tarda en volver a operar y cuánto se perdió en el simulacro. Declara la cobertura de pérdida total del servidor cuando esa prueba esté aprobada.
