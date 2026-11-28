# Arranque de Gastroclínica

1. Importar `negocioBD/01_gastroclinica_negocio.sql` en MariaDB.
2. Importar `seguridadBD/02_gastroclinica_seguridad.sql`. La versión actual incluye el rol **Superusuario** y sus accesos, pero ninguna cuenta ni contraseña fija.
3. Revisar `config/config.php`: los nombres predeterminados son `gastroclinica_negocio` y `gastroclinica_seguridad`. Si el servidor, usuario o clave cambian, configurarlos en `.env` usando `DB_HOST_NEGOCIO`, `DB_PORT_NEGOCIO`, `DB_USER_NEGOCIO`, `DB_PASS_NEGOCIO` y sus equivalentes `DB_*_SECURITY`.
4. Crear la primera cuenta desde la raíz del proyecto con `C:\xampp\php\php.exe scripts\crear_superusuario.php`. El comando pide usuario, correo real y contraseña nueva; guarda solamente el hash de la contraseña. No ejecutarlo desde el navegador. También admite usuario y correo como argumentos, pero no escribas la contraseña en el comando.
5. Iniciar sesión por `index.php?url=autenticator`. El panel clínico usa `index.php?url=dashboard` y sus módulos tienen rutas propias.

Si ya se importó una versión anterior del SQL de seguridad, **no volver a ejecutar el archivo completo sobre esa base**. Faltarían el rol Superusuario y sus accesos; preparar una migración puntual a partir del estado real de esa base.

La migración puntual ya está preparada en `seguridadBD/03_migracion_superusuario.sql`. Ejecutarla en phpMyAdmin seleccionando `gastroclinica_seguridad` y luego volver a ejecutar el comando de creación de usuario.

Las rutas clínicas son una estructura inicial. Los formularios y operaciones se implementarán módulo por módulo. Los controladores comerciales conservados como referencia (`Pedido`, `Cliente`, etc.) aún consultan tablas de Naty’s y no deben usarse como operaciones clínicas.
