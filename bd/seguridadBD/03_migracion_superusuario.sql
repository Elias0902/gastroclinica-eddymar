-- Ejecutar solo si gastroclinica_seguridad ya fue importada con la versión anterior.
USE gastroclinica_seguridad;

INSERT INTO roles (nombre_rol, descripcion, status)
SELECT 'Superusuario', 'Administracion inicial de la clinica', 1
WHERE NOT EXISTS (
    SELECT 1 FROM roles WHERE nombre_rol = 'Superusuario'
);

INSERT INTO accesos (id_rol, id_modulo, id_permiso, status)
SELECT r.id_rol, m.id_modulo, p.id_permisos, 1
FROM roles r
CROSS JOIN modulos m
CROSS JOIN permisos p
WHERE r.nombre_rol = 'Superusuario'
  AND NOT EXISTS (
      SELECT 1 FROM accesos a
      WHERE a.id_rol = r.id_rol
        AND a.id_modulo = m.id_modulo
        AND a.id_permiso = p.id_permisos
  );
