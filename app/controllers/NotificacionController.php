<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Notificacion;
use App\Natys\Models\Permiso;

date_default_timezone_set('America/Caracas');

    // se almacena la action o la peticion http 
    //$action = '';
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    // indiferentemente sea la action el switch llama la funcion correspondiente
    switch($action) {
        case 'registrar':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                Registrar();
            }
            break;
        case 'obtener':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                Obtener();
            }
            break;
        case 'obtener_header':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerHeader();
            }
            break;
        case 'marcar_vista':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                MarcarVista();
            }
            break;
        case 'marcar_todo_visto':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                MarcarTodasVistas();
            }
            break;
        case 'ver':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                Ver();
            }
            break;
        case 'limpiar_notificaciones':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                LimpiarNotificacionesUsuario();
            }
            break;
        //============================================================================
        // Funciones para la App Movil
        //============================================================================
        case 'obtenerNotificacion':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerNotificacion();
            }
            break;
        case 'obtenerHeaderNotificacion':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerHeaderNotificacion();
            }
            break;
        case 'marcarVistaNotificacion':
            if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
                MarcarVistaNotificacion();
            }
            break;
        case 'marcarTodoVistoNotificacion':
            if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
                MarcarTodasVistasNotificacion();
            }
            break;
        case 'verNotificacion':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                VerNotificacion();
            }
            break;
        case 'limpiarNotificaciones':
            if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
                LimpiarNotificaciones();
            }
            break;
        case 'registrarNotificacion':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                RegistrarNotificacion();
            }
            break;
        case 'modificarNotificacion':
            if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
                ModificarNotificacion();
            }
            break;
        case 'eliminarNotificacion':
            if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
                EliminarNotificacion();
            }
            break;
        case 'marcarLeidaNotificacion':
            if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
                MarcarVistaNotificacion();
            }
            break;
        case 'marcarTodasLeidasNotificacion':
            if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
                MarcarTodasVistasNotificacion();
            }
            break;
        case 'limpiarLeidasNotificacion':
            if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
                LimpiarNotificaciones();
            }
            break;
        case 'consultarNotificaciones':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ConsultarNotificacion();
            }
            break;
        default:
            Consultar();
            break;
    }

    // funcion para consultar datos
    function Consultar() {
        // Usa la misma lógica que la campana: filtra por usuario actual
        $modelo = new Notificacion();

        // valida la session
        if (!isset($_SESSION['s_usuario']['id_usuario'])) {
            // redirige
            header('Location: index.php?url=autenticator');
            // termina
            exit();
        }

        try {
            // obtiene el id
            $usuario_id = $_SESSION['s_usuario']['id_usuario'];

            // se arma el json
            $notificacion_json = json_encode([
                'id_usuario' => $usuario_id
            ]);
            // Sin límite para el módulo completo (campana usa LIMIT 20)
            $resultado = $modelo->manejarAccion('consultar', $notificacion_json);
            // almacena los datos
            $notificaciones = $resultado['data'] ?? [];
            // llama la vista
            require_once 'app/views/notificacionesView.php';
            // termina
            exit();
        } catch (\Exception $e) {
            // error log
            error_log('Error notificaciones: ' . $e->getMessage());
            // msj de error
            setError('Error en operacion.');
            // termina
            exit();
        }
    }

    // function para obtener un dato
    function Obtener() {
        // instacia el modelo
        $modelo = new Notificacion();
        $id_usuario = $_SESSION['s_usuario']['id_usuario'] ?? '';
         // valida si los campos no estan vacios
        if (empty($id_usuario)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=notificaciones');
            //termina el script
            exit();
        }
            // se arma el josn
            $notificacion_json = json_encode([
                'id_usuario' => $id_usuario
            ]);
            $resultado = $modelo->manejarAccion('obtener', $notificacion_json);
            echo json_encode($resultado);
            exit();
    }

    // function para obtener notificaciones del header (filtradas por el usuario actual)
    function ObtenerHeader() {
        // instacia el modelo
        $modelo = new Notificacion();

        // valida la session
        if (!isset($_SESSION['s_usuario']) || !isset($_SESSION['s_usuario']['id_usuario'])) {
            // imprime msj de error
            echo json_encode(['status' => false, 'data' => [], 'msj' => 'Sin sesion activa']);
            // termina
            exit();
        }

        // se obtiene el id
        $usuario_id = $_SESSION['s_usuario']['id_usuario'];
        // se arma el json
        $notificacion_json = json_encode([
            'id_usuario' => $usuario_id
        ]);

        // llama funcio de obtener la notificacion
        $resultado = $modelo->manejarAccion('consultar', $notificacion_json);
        // imprime el status
        echo json_encode($resultado);
        // termina
        exit();
    }

    // function para marcar notificacion como vista
    function MarcarVista() {
        // instancia el modelo
        $modelo = new Notificacion();

        // verifica si hay sesión activa
        if (!isset($_SESSION['s_usuario']) || !isset($_SESSION['s_usuario']['id_usuario'])) {
            // imprime msj de error
            echo json_encode(['status' => false, 'msj' => 'No hay sesión activa']);
            // termina
            exit();
        }

        // obtiene el id
        $id = $_POST['id'] ?? '';
        // valida que el id no ese vacio
        if (empty($id)) {
            // imprime msj de error
            echo json_encode(['status' => false, 'msj' => 'ID vacío']);
            // termina
            exit();
        }

        // se arma el json
        $notificacion_json = json_encode(['id' => $id]);
        // se llama funcion
        $resultado = $modelo->manejarAccion('marcar_vista', $notificacion_json);
        // imprime el msj
        echo json_encode($resultado);
        // termina
        exit();
    }

    // function para ver notificación y redirigir
    function Ver() {
        // instancia el modelo
        $modelo = new Notificacion();

        // recibe el ID por GET
        $id = $_GET['ID'] ?? '';
        // valida si el ID no está vacío
        if (empty($id)) {
            // retorna msj de error
            setError('ID vacío.');
            // redirige
            header('Location: index.php?url=notificaciones');
            exit();
        }

        // arma el JSON con el ID
        $notificacion_json = json_encode(['id' => $id]);
        // llama al modelo con acción 'obtener' para extraer el enlace
        $resultado = $modelo->manejarAccion('obtener', $notificacion_json);
        // si se encuentra el registro
        if (isset($resultado['status']) && $resultado['status'] === true && isset($resultado['data'])) {
            // define enlace
            $enlace_encontrado = $resultado['data']['enlace'] ?? '';
            // llama inmediatamente al modelo con acción 'marcar_vista'
            $modelo->manejarAccion('marcar_vista', $notificacion_json);

            // verifica i es enlace externo (http o https)
            if (preg_match('/^https?:\/\//', $enlace_encontrado)) {
                // redirección directa a enlace externo
                header("Location: " . $enlace_encontrado);
                // termina
                exit();
            } 
            else {
                // redirección interna del sistema, preservando parámetros existentes
                $separator = strpos($enlace_encontrado, '?') !== false ? '&' : '?';
                // redirige
                header("Location: index.php?url=" . $enlace_encontrado . $separator . 'notif=' . urlencode($id));
                // termina
                exit();
            }
        } else {
            // retorna msj de error
            setError('Notificación no encontrada.');
            // redirige
            header('Location: index.php?url=notificaciones');
            // termina
            exit();
        }
    }

    // function para marcar todas las notificaciones del usuario como vistas
    function MarcarTodasVistas() {
        // instancia el modelo
        $modelo = new Notificacion();

        // verifica si hay sesión activa
        if (!isset($_SESSION['s_usuario']) || !isset($_SESSION['s_usuario']['id_usuario'])) {
            // imprime msj de error
            echo json_encode(['status' => false, 'msj' => 'No hay sesión activa']);
            // termina
            exit();
        }

        // obtiene el id
        $id = $_SESSION['s_usuario']['id_usuario'];
        // valida que el id no ese vacio
        if (empty($id)) {
            // imprime msj de error
            echo json_encode(['status' => false, 'msj' => 'ID vacío']);
            // termina
            exit();
        }

        // se arma el json
        $notificacion_json = json_encode(['id_usuario' => $id]);
        // se llama funcion
        $resultado = $modelo->manejarAccion('marcar_todo_visto', $notificacion_json);
        // imprime el msj 
        echo json_encode($resultado);
        // termina
        exit();
    }

    // Limpia todas las notificaciones leídas del usuario actual
    function LimpiarNotificacionesUsuario() {
        // prepara que recibirija json
        header('Content-Type: application/json');
        // valida si hay session
        if (!isset($_SESSION['s_usuario']['id_usuario'])) {
            // imprime el msj de error
            echo json_encode(['status' => false, 'msj' => 'Sin sesión']);
            // termina
            exit();
        }

        // obtiene el id
        $id_usuario  = (int)$_SESSION['s_usuario']['id_usuario'];
        // se arma el json
        $notificacion_json = json_encode([
            'id_usuario' => $id_usuario
        ]);

        try {
            // instacia el modelo
            $modelo = new Notificacion();
            // llama la funcion de limpiar
            $resultado = $modelo->manejarAccion('limpiar', $notificacion_json);
            // imprime satus
            echo json_encode($resultado);
            //termina
            exit();
        } catch (\Exception $e) {
            // imprime msj de error
            echo json_encode(['status' => false, 'msj' => 'Error: ' . $e->getMessage()]);
        }
        // termina
        exit();
    }

    // ============================================================================
    // Funciones para la App Móvil / API de Notificaciones
    // ============================================================================

    // Función para consultar notificaciones
    function ConsultarNotificacion() {
        require_once __DIR__ . '/../utils/cors.php';
        $modelo = new Notificacion();
        try {
            $usuario_id = $_SESSION['s_usuario']['id_usuario'] ?? ($GLOBALS['usuario_jwt']['id_usuario'] ?? 0);
            $notificacion_json = json_encode([
                'id_usuario' => $usuario_id
            ]);

            $resultado = $modelo->manejarAccion('consultar', $notificacion_json);

            if (isset($resultado['status']) && $resultado['status'] === true) {
                http_response_code(200);
                echo json_encode([$resultado]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudieron consultar las notificaciones."
                ]);
            }
        } catch (\Exception $e) {
            error_log('Error notificaciones desde app: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Error interno en el servidor: " . $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para obtener una notificación por ID / Usuario
    function ObtenerNotificacion() {
        require_once __DIR__ . '/../utils/cors.php';
        try {
            $modelo = new Notificacion();
            $id_usuario = $_SESSION['s_usuario']['id_usuario'] ?? ($GLOBALS['usuario_jwt']['id_usuario'] ?? 0);

            $notificacion_json = json_encode([
                'id_usuario' => $id_usuario
            ]);

            $resultado = $modelo->manejarAccion('obtener', $notificacion_json);

            http_response_code(200);
            echo json_encode($resultado);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para obtener notificaciones del header
    function ObtenerHeaderNotificacion() {
        require_once __DIR__ . '/../utils/cors.php';
        $modelo = new Notificacion();
        try {
            $usuario_id = $_SESSION['s_usuario']['id_usuario'] ?? ($GLOBALS['usuario_jwt']['id_usuario'] ?? 0);
            $notificacion_json = json_encode([
                'id_usuario' => $usuario_id
            ]);

            $resultado = $modelo->manejarAccion('consultar', $notificacion_json);
            
            http_response_code(200);
            echo json_encode($resultado);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para marcar notificación como vista
    function MarcarVistaNotificacion() {
        require_once __DIR__ . '/../utils/cors.php';
        $modelo = new Notificacion();

        $body = json_decode(file_get_contents('php://input'), true);
        $id = $body['id'] ?? $_POST['id'] ?? '';

        try {
            $notificacion_json = json_encode(['id' => $id]);
            $resultado = $modelo->manejarAccion('marcar_vista', $notificacion_json);

            http_response_code(200);
            echo json_encode($resultado);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para ver notificación y retornar enlace (para API / App)
    function VerNotificacion() {
        require_once __DIR__ . '/../utils/cors.php';
        $modelo = new Notificacion();
        $id = $_GET['ID'] ?? '';
        try {
            $notificacion_json = json_encode(['id' => $id]);
            $resultado = $modelo->manejarAccion('obtener', $notificacion_json);

            if (isset($resultado['status']) && $resultado['status'] === true && isset($resultado['data'])) {
                $modelo->manejarAccion('marcar_vista', $notificacion_json);

                http_response_code(200);
                echo json_encode($resultado);
            } else {
                http_response_code(404);
                echo json_encode(['status' => false, 'msj' => 'Notificación no encontrada.']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para marcar todas las notificaciones como vistas
    function MarcarTodasVistasNotificacion() {
        require_once __DIR__ . '/../utils/cors.php';
        $modelo = new Notificacion();
        $id = $_SESSION['s_usuario']['id_usuario'] ?? ($GLOBALS['usuario_jwt']['id_usuario'] ?? 0);
        try {
            $notificacion_json = json_encode(['id_usuario' => $id]);
            $resultado = $modelo->manejarAccion('marcar_todo_visto', $notificacion_json);

            http_response_code(200);
            echo json_encode($resultado);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage()
            ]);
        }
        exit();
    }

    // Limpia todas las notificaciones leídas del usuario actual
    function LimpiarNotificaciones() {
        require_once __DIR__ . '/../utils/cors.php';

        $id_usuario = $_SESSION['s_usuario']['id_usuario'] ?? ($GLOBALS['usuario_jwt']['id_usuario'] ?? 0);
        $notificacion_json = json_encode([
            'id_usuario' => $id_usuario
        ]);

        try {
            $modelo = new Notificacion();
            $resultado = $modelo->manejarAccion('limpiar', $notificacion_json);

            http_response_code(200);
            echo json_encode($resultado);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => false, 'msj' => 'Error: ' . $e->getMessage()]);
        }
        exit();
    }

    // Registra una notificación desde la App (global = difusión, especifica = por usuario)
    function RegistrarNotificacion() {
        require_once __DIR__ . '/../utils/cors.php';

        try {
            $modelo = new Notificacion();

            // Lee el cuerpo crudo de la petición (JSON enviado por la app móvil)
            $json_data = file_get_contents('php://input');
            $data = json_decode($json_data, true);

            if (empty($data) || !is_array($data)) {
                $data = $_POST;
            }

            $usuario_jwt = $_SESSION['s_usuario']['id_usuario'] ?? ($GLOBALS['usuario_jwt']['id_usuario'] ?? 0);

            $titulo = filter_var($data['titulo'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $descripcion = filter_var($data['descripcion'] ?? ($data['descripcion_notificacion'] ?? ''), FILTER_SANITIZE_SPECIAL_CHARS);
            $tipo = filter_var($data['tipo'] ?? ($data['tipo_notificacion'] ?? 'general'), FILTER_SANITIZE_SPECIAL_CHARS);
            $enlace = filter_var($data['enlace'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $fecha = filter_var($data['fecha'] ?? ($data['fecha_notificacion'] ?? date('Y-m-d H:i:s')), FILTER_SANITIZE_SPECIAL_CHARS);
            $alcance = strtolower(trim(filter_var($data['alcance'] ?? 'especifica', FILTER_SANITIZE_SPECIAL_CHARS)));
            $id_usuario = (int)($data['id_usuario'] ?? $usuario_jwt);

            $notificacion_data = [
                'id_usuario' => $id_usuario,
                'titulo' => $titulo,
                'descripcion' => $descripcion,
                'tipo_notificacion' => $tipo,
                'enlace' => $enlace,
                'fecha' => $fecha,
                'alcance' => $alcance
            ];
            $notificacion_json = json_encode($notificacion_data);

            // Las globales se difunden a todos los usuarios activos desde el modelo
            $accion = ($alcance === 'global') ? 'registrar_global' : 'registrar';
            $resultado = $modelo->manejarAccion($accion, $notificacion_json);

            if (isset($resultado['status']) && $resultado['status'] === true) {
                http_response_code(200);
                echo json_encode([$resultado]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudo registrar la notificación."
                ]);
            }
        } catch (\Exception $e) {
            error_log('Error al registrar notificación desde app: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Error interno en el servidor: " . $e->getMessage()
            ]);
        }
        exit();
    }

    // Modifica una notificación existente desde la App (PUT)
    function ModificarNotificacion() {
        require_once __DIR__ . '/../utils/cors.php';

        try {
            $modelo = new Notificacion();

            $json_data = file_get_contents('php://input');
            $data = json_decode($json_data, true);

            if (empty($data) || !is_array($data)) {
                $data = $_POST;
            }

            $id_usuario = $_SESSION['s_usuario']['id_usuario'] ?? ($GLOBALS['usuario_jwt']['id_usuario'] ?? 0);
            $id = $data['id'] ?? ($data['id_notificaciones'] ?? ($_GET['ID'] ?? ''));

            $notificacion_data = [
                'id' => $id,
                // La propiedad se valida siempre contra el usuario autenticado
                'id_usuario' => $id_usuario,
                'titulo' => filter_var($data['titulo'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                'descripcion' => filter_var($data['descripcion'] ?? ($data['descripcion_notificacion'] ?? ''), FILTER_SANITIZE_SPECIAL_CHARS),
                'tipo_notificacion' => filter_var($data['tipo_notificacion'] ?? ($data['tipo'] ?? 'general'), FILTER_SANITIZE_SPECIAL_CHARS),
                'enlace' => filter_var($data['enlace'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                'fecha' => filter_var($data['fecha'] ?? ($data['fecha_notificacion'] ?? date('Y-m-d H:i:s')), FILTER_SANITIZE_SPECIAL_CHARS)
            ];
            $notificacion_json = json_encode($notificacion_data);

            $resultado = $modelo->manejarAccion('modificar', $notificacion_json);

            if (isset($resultado['status']) && $resultado['status'] === true) {
                http_response_code(200);
                echo json_encode([$resultado]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudo modificar la notificación."
                ]);
            }
        } catch (\Exception $e) {
            error_log('Error al modificar notificación desde app: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Error interno en el servidor: " . $e->getMessage()
            ]);
        }
        exit();
    }

    // Elimina (soft delete) una notificación desde la App (DELETE)
    function EliminarNotificacion() {
        require_once __DIR__ . '/../utils/cors.php';

        try {
            $modelo = new Notificacion();

            $id_usuario = $_SESSION['s_usuario']['id_usuario'] ?? ($GLOBALS['usuario_jwt']['id_usuario'] ?? 0);
            $id = $_GET['ID'] ?? ($_GET['id'] ?? '');

            $notificacion_json = json_encode([
                'id' => $id,
                'id_usuario' => $id_usuario
            ]);

            $resultado = $modelo->manejarAccion('eliminar', $notificacion_json);

            if (isset($resultado['status']) && $resultado['status'] === true) {
                http_response_code(200);
                echo json_encode([$resultado]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudo eliminar la notificación."
                ]);
            }
        } catch (\Exception $e) {
            error_log('Error al eliminar notificación desde app: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Error interno en el servidor: " . $e->getMessage()
            ]);
        }
        exit();
    }
?>