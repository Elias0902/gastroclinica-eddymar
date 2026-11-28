<?php
// namespace para la api
namespace App\Natys\Api;

// carga vendor y composer autoload
require_once dirname(__DIR__) . '/vendor/autoload.php';

// CORS y cabeceras para la API
require_once dirname(__DIR__) . '/app/utils/cors.php';

// Incluir archivos de validación de sesión/token y permisos
require_once dirname(__DIR__) . '/app/utils/session.php';
require_once dirname(__DIR__) . '/app/utils/permiso.php';

// Importar funciones de validación de sesión y permisos
use function App\Natys\utils\ValidarSessionToken;
use function App\Natys\utils\ValidarPermisos;

// Manejar peticiones OPTIONS (CORS preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Clase principal del Front Controller para la API
class FrontControllerApi {
    // Propiedad para almacenar el nombre del controlador solicitado
    private $controller;

    // Constructor de la clase
    public function __construct() {
        // Llama al método de dirección para manejar la solicitud
        $this->DirectionApi();
    }

    // Método para manejar la dirección de la API
    private function DirectionApi() {

        // Asignar correctamente a la propiedad de la clase
        $this->controller = isset($_GET['url']) ? $_GET['url'] : '';

        // Validar si se especificó una URL/endpoint
        if ($this->controller == '') {
            http_response_code(404);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                "status" => false,
                "msj" => "Endpoint o ruta de API no especificada."
            ]);
            exit();
        }

        // Definir rutas públicas que NO requieren token ni sesión (Login, Registro, etc.)
        $rutasPublicas = ['autenticator', 'login', 'registro', 'recuperar', 'landing', 'ecommerce', 'carrito']; 

        // Validar la sesión y el token JWT solo si la ruta no es pública
        if (!in_array($this->controller, $rutasPublicas)) {
            
            // Incluir archivos de validación de sesión/token y permisos solo si son necesarios
            require_once dirname(__DIR__) . '/app/utils/session.php';
            require_once dirname(__DIR__) . '/app/utils/permiso.php';

            // Validar la sesión y el token JWT
            if (!ValidarSessionToken()) {
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    "status" => false,
                    "msj" => "No autorizado. Token inválido o expirado."
                ]);
                exit();
            }

            // Validar los permisos para la acción
            if (!ValidarPermisos()) {
                http_response_code(403); // 403 Forbidden es más adecuado para permisos denegados que el 401
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    "status" => false,
                    "msj" => "No autorizado. No tiene permisos para realizar esta acción."
                ]);
                exit();
            }
        }

        // Cargar el archivo de rutas de la API
        require_once dirname(__DIR__) . '/config/route.php';

        // Valida si existe la url en el array de rutas
        if (isset($rutas[$this->controller])) {
            $route = $rutas[$this->controller];
            
            $fileRoute = '';

            // Si está definido con Namespace (ej. App\Natys\Controllers\ClienteController)
            if (strpos($route, 'App\\') === 0) {
                $relative = str_replace(['App\\Natys\\Controllers\\', '\\'], ['app/controllers/', '/'], $route) . '.php';
                $fileRoute = dirname(__DIR__) . '/' . $relative;
            } else {
                // Si es una ruta de archivo tradicional
                $fileRoute = dirname(__DIR__) . '/' . $route;
            }

            // Incluir el archivo del controlador una sola vez de forma segura
            if (file_exists($fileRoute)) {
                require_once $fileRoute;
                exit();
            }
        }

        // Si no se encuentra la ruta
        http_response_code(404);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            "status" => false,
            "msj" => "Endpoint o controlador no encontrado para la ruta especificada."
        ]);
        exit();
    }
}

// Instanciar el Front Controller de la API
new FrontControllerApi();