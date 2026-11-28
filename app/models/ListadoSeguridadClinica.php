<?php

namespace App\Natys\Models;

use PDO;

/** Listados del esquema gastroclinica_seguridad; nunca consulta hashes ni tokens. */
class ListadoSeguridadClinica extends ListadoClinico
{
    protected function conexion(): PDO
    {
        return $this->getConnectionSeguridad();
    }

    protected function consultas(): array
    {
        return [
            'seguridad_clinica' => [
                'select' => "m.nombre_modulo, m.tipo_modulo, (SELECT COUNT(DISTINCT u.id_usuario) FROM accesos a JOIN permisos p ON p.id_permisos = a.id_permiso JOIN usuarios u ON u.id_rol_usuario = a.id_rol WHERE a.id_modulo = m.id_modulo AND a.status = 1 AND u.status = 1 AND p.nombre_permiso = 'Consultar'), IF(m.status = 1, 'Activo', 'Inactivo')",
                'from' => 'FROM modulos m',
                'active' => 'm.status',
                'order' => 'm.nombre_modulo ASC',
            ],
            'usuarios_clinica' => [
                'select' => "u.nombre_usuario, u.email_usuario, r.nombre_rol, u.ultimo_acceso, IF(u.status = 1, 'Activo', 'Inactivo'), u.id_usuario",
                'from' => 'FROM usuarios u JOIN roles r ON r.id_rol = u.id_rol_usuario',
                'active' => 'u.status',
                'order' => 'u.id_usuario DESC',
            ],
            'roles_clinica' => [
                'select' => "r.nombre_rol, r.descripcion, IF(r.status = 1, 'Activo', 'Inactivo'), r.id_rol",
                'from' => 'FROM roles r',
                'active' => 'r.status',
                'order' => 'r.nombre_rol ASC',
            ],
            'permisos_clinica' => [
                'select' => "p.nombre_permiso, p.tipo, IF(p.status = 1, 'Activo', 'Inactivo'), p.id_permisos",
                'from' => 'FROM permisos p',
                'active' => 'p.status',
                'order' => 'p.nombre_permiso ASC',
            ],
            'modulos_clinica' => [
                'select' => "m.nombre_modulo, m.tipo_modulo, m.ruta, IF(m.status = 1, 'Activo', 'Inactivo'), m.id_modulo",
                'from' => 'FROM modulos m',
                'active' => 'm.status',
                'order' => 'm.nombre_modulo ASC',
            ],
            'accesos_clinica' => [
                'select' => "r.nombre_rol, m.nombre_modulo, p.nombre_permiso, IF(a.status = 1, 'Activo', 'Inactivo'), a.id_accesos",
                'from' => 'FROM accesos a JOIN roles r ON r.id_rol = a.id_rol JOIN modulos m ON m.id_modulo = a.id_modulo JOIN permisos p ON p.id_permisos = a.id_permiso',
                'active' => 'a.status',
                'order' => 'r.nombre_rol ASC, m.nombre_modulo ASC, p.nombre_permiso ASC',
            ],
            'bitacora_clinica' => [
                'select' => 'b.fecha_bitacora, u.nombre_usuario, b.modulo, b.accion, b.descripcion',
                'from' => 'FROM bitacoras b JOIN usuarios u ON u.id_usuario = b.id_usuario',
                'order' => 'b.fecha_bitacora DESC, b.id_bitacora DESC',
            ],
            'notificaciones_clinica' => [
                'select' => "n.fecha_notificacion, u.nombre_usuario, n.titulo, n.tipo, IF(n.leido = 1, 'Sí', 'No'), IF(n.status = 1, 'Activo', 'Inactivo'), n.id_notificaciones",
                'from' => 'FROM notificaciones n JOIN usuarios u ON u.id_usuario = n.id_usuario',
                'active' => 'n.status',
                'order' => 'n.fecha_notificacion DESC, n.id_notificaciones DESC',
            ],
        ];
    }
}
