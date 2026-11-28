<?php
namespace App\Natys\utils;

use App\Natys\Models\Autenticator;

function ValidarSessionToken() {
    // 1. Obtener las cabeceras de la petición HTTP
    $headers = getallheaders();
    $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

    // 2. Validar que el token venga en formato Bearer (ej. "Bearer tu_token_aqui")
    if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
        http_response_code(401);
        echo json_encode([
            'status' => false,
            'message' => 'Acceso denegado. No se proporcionó un token de sesión válido.'
        ]);
        exit();
    }

    $token = $matches[1];

    try {
        // 3. Instanciar el modelo de Autenticación
        $modelo = new Autenticator();

        // 4. Llamar a la función del modelo encargada de verificar el token en la base de datos
        // (Asegúrate de que tu modelo tenga un método similar, por ejemplo: Verificar_Token_Valido)
        $resultadoToken = $modelo->manejarAccion('verificarToken', json_encode(['token' => $token]));

        // Si el modelo retorna que el token no es válido o expiró
        if (!$resultadoToken || empty($resultadoToken['status']) || !$resultadoToken['status']) {
            http_response_code(401);
            echo json_encode([
                'status' => false,
                'message' => 'Token de sesión inválido, expirado o cuenta inactiva.'
            ]);
            exit();
        }

        // 5. Extraer los datos del usuario retornados por el modelo
        $usuarioData = $resultadoToken['data'];

        // Guardamos los datos en una variable global para usarlos en el controlador/permisos
        $GLOBALS['usuario_jwt'] = [
            'id_usuario'     => $usuarioData['id_usuario'],
            'nombre_usuario' => $usuarioData['nombre_usuario'] ?? '',
            'email_usuario'  => $usuarioData['email_usuario'] ?? '',
            'id_rol_usuario' => $usuarioData['id_rol_usuario'],
            'rol_usuario'    => $usuarioData['nombre_rol'] ?? ''
        ];

        // Opcional: Si quieres validar permisos específicos por rol o acción aquí mismo:
        // if (!verificarPermisoRol($GLOBALS['usuario_jwt']['id_rol_usuario'])) { ... }

        return true;

    } catch (\Exception $e) {
        // Manejo de errores de conexión o ejecución
        error_log('Error en ValidarSessionToken: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            'status' => false,
            'message' => 'Error interno al validar la sesión del usuario.'
        ]);
        exit();
    }
}