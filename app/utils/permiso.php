<?php
namespace App\Natys\utils;
use App\Natys\Models\Permiso;

// Función general que intercepta el Front Controller de la API
function ValidarPermisos() {
    // 1. Deducir el módulo basándonos en la URL actual
    $urlActual = strtolower($_GET['url'] ?? '');

    $modulo = match ($urlActual) {
        'cuentaporcobrar' => 'Cuentas por Cobrar',
        'cuentaporpagar'  => 'Cuentas por Pagar',
        default           => ucfirst($urlActual), // El resto sigue funcionando igual
    };

    // 2. Mapear la acción de forma fija y estricta según el método HTTP
    $method = $_SERVER['REQUEST_METHOD'];

    $accion = match ($method) {
        'GET'    => 'Consultar',
        'POST'   => 'Agregar',
        'PUT'    => 'Modificar',
        'DELETE' => 'Eliminar',
        default  => 'Consultar', // Por seguridad si entra otro método
    };

    // 3. Ejecutar la validación del permiso usando el modelo
    return tienePermisoApi($modulo, $accion);
}

// Función para verificar el permiso utilizando los datos del JWT
function tienePermisoApi($modulo, $accion) {
    // Obtenemos los datos del usuario que fueron validados en el JWT
    $usuarioJwt = $GLOBALS['usuario_jwt'] ?? null;

    if (!$usuarioJwt) {
        return false;
    }

    $permisoModel = new Permiso(); // Instancia el modelo

    $permiso_json = json_encode([
        'modulo' => $modulo,
        'permiso' => $accion,
        'rol' => $usuarioJwt['id_rol_usuario']
    ]);

    $resultado = $permisoModel->manejarAccion('verificar', $permiso_json);

    return isset($resultado['status']) && $resultado['status'] === true;
}

// Versión especial si necesitas validar un usuario específico
function tienePermisoEspecialApi($modulo, $accion, $id_usuario = null) {
    $usuarioJwt = $GLOBALS['usuario_jwt'] ?? null;
    if (!$usuarioJwt) return false;

    $id_usuario = $id_usuario ?? ($usuarioJwt['id_usuario'] ?? 0);
    $permisoModel = new Permiso();

    $permiso_json = json_encode([
        'modulo' => $modulo,
        'permiso' => $accion,
        'id_usuario' => $id_usuario,
        'rol' => $usuarioJwt['id_rol_usuario']
    ]);

    $resultado = $permisoModel->manejarAccion('verificar_especial', $permiso_json);

    return isset($resultado['status']) && $resultado['status'] === true;
}
?>