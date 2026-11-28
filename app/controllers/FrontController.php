<?php

namespace App\Natys\Controllers;

class FrontController {

    private $controller;

    public function __construct() {
        $this->Direction();
    }

    private function Direction() {
        $controller = isset($_GET['url']) ? $_GET['url'] : '';

        // Si no hay sesión iniciada y no se solicita una ruta específica, mostrar landing
        if (!isset($_SESSION['s_usuario']) && !isset($_GET['url'])) {
            header('Location: index.php?url=landing');
            exit();
        }

        // Valida la session y si la petición controlador es igual o diferente a la predeterminada
        if (!isset($_SESSION['s_usuario']) && $controller != 'autenticator' && $controller != 'landing' && $controller != 'ecommerce' && $controller != 'carrito') {
            header('Location: index.php?url=autenticator');
            exit();
        }

        // Carga el archivo de rutas
        require_once __DIR__ . '/../../config/route.php';

        // Valida si el controller tiene una url
        if ($controller == '') {
            // Si no hay URL, devolver 404 en vez de redirigir (evita bucle con assets faltantes)
            http_response_code(404);
            require_once 'app/views/error/404.php';
            exit();
        } else {
            // Valida si existe la url en el array de url del archivo route.php
            if (isset($rutas[$controller])) {
                $route = $rutas[$controller];
                
                // Si es una ruta de archivo (para vistas), usa require_once
                if (strpos($route, '.php') !== false && strpos($route, 'App\\') === false) {
                    require_once $route;
                    exit();
                }
                
                // Si es un nombre de clase con namespace, intenta instanciarla
                if (strpos($route, 'App\\') === 0) {
                    if (class_exists($route)) {
                        $controllerInstance = new $route();
                        exit();
                    } else {
                        // Si la clase no existe, intenta cargar el archivo procedural
                        $fileRoute = str_replace('App\\Natys\\Controllers\\', 'app/controllers/', $route) . '.php';
                        if (file_exists($fileRoute)) {
                            require_once $fileRoute;
                            exit();
                        }
                    }
                }
                
                // Fallback: carga como archivo
                require_once $route;
                exit();
            }

            // En caso contrario carga una página de error
            header('Location: index.php?url=404');
            exit();
        }
    }

}