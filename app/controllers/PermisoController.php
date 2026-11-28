<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Permiso;
use App\Natys\Models\Bitacora;
use DateTime;

date_default_timezone_set('America/Caracas');

    // se almacena la action o la peticion http 
    //$action = '';
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    // indiferentemente sea la action el switch llama la funcion correspondiente
    switch($action) {
        case 'obtener':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                Obtener();
            }
            break;
        case 'obtener_modulo':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerModulo();
            }
            break;
        case 'modificar':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                Modificar();
            }
            break;
        case 'obtener_usuarios':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerUsuarios();
            }
            break;
        case 'obtener_matriz_usuario':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerMatrizUsuario();
            }
            break;
        case 'guardar_permiso_usuario':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                GuardarPermisoUsuario();
            }
            break;
        case 'consultar_permisos':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ConsultarPermisos();
            }
            break;
        case 'registrar_permiso':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                RegistrarPermisoCrud();
            }
            break;
        case 'obtener_permiso':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerPermisoCrud();
            }
            break;
        case 'modificar_permiso':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                ModificarPermisoCrud();
            }
            break;
        case 'eliminar_permiso':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                EliminarPermisoCrud();
            }
            break;
    }

    // function para obtener un dato
    function Obtener() {
        // instacia el modelo
        $modelo = new Permiso();
        $id = $_GET['ID'];
         // valida si los campos no estan vacios
        if (empty($id)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=roles');
            //termina el script
            exit();
        }
            // se arma el josn
            $permiso_json = json_encode([
                'id' => $id
            ]);
            $resultado = $modelo->manejarAccion('obtener', $permiso_json);
            $permisos = $resultado['data'];
            echo json_encode($permisos);
            exit();
    }

    // function para obtener un dato
function ObtenerModulo() {
    //CORS
    require_once __DIR__ . '/../utils/cors.php';
    // instacia el modelo
    $modelo = new Permiso();
    $id = $_GET['ID'];
     // valida si los campos no estan vacios
    if (empty($id)) {
        //manda mensaje de error
        setError('Todos los campos son requeridos no se puede enviar vacios.');
        //redirec
        header('Location: index.php?url=roles');
        //termina el script
        exit();
    }
    // s arma el josn
    $permiso_json = json_encode([
        'id' => $id
    ]);
    $resultado = $modelo->manejarAccion('obtener_modulo', $permiso_json);
    $permisos = $resultado['data'];
    echo json_encode($permisos);
    exit();
}

    // function para obtener un dato
function Modificar() {
    header('Content-Type: application/json');
    $modelo = new Permiso();
    $datos = json_decode(file_get_contents('php://input'), true);
    //echo "<script>console.log(" . json_encode($datos) . ");</script>";

    // llama y valida el permiso de la accion a realizar
    if (!tienePermiso("Modificar")) {
        denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
        exit();// termina el script
    }

        // Ejecutar acción permitida*/
        // para manejo de errores
        try {
                $resultado = $modelo->manejarAccion('modificar', json_encode($datos));
                // ENVIAR resultado COMPLETO del modelo
                echo json_encode($resultado);
                exit();
            }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
            //termina el script
            exit();
        }
}

function ObtenerUsuarios() {
    header('Content-Type: application/json');
    $modelo = new Permiso();
    $resultado = $modelo->manejarAccion('obtener_usuarios', null);
    echo json_encode($resultado);
    exit();
}

function ObtenerMatrizUsuario() {
    header('Content-Type: application/json');
    $modelo = new Permiso();
    $id = $_GET['ID'] ?? '';
    if (empty($id)) {
        echo json_encode(['status' => false, 'msj' => 'ID de usuario requerido.']);
        exit();
    }
    $permiso_json = json_encode(['id' => $id]);
    $resultado = $modelo->manejarAccion('obtener_matriz_usuario', $permiso_json);
    echo json_encode($resultado);
    exit();
}

function GuardarPermisoUsuario() {
    header('Content-Type: application/json');
    $modelo = new Permiso();
    $datos = json_decode(file_get_contents('php://input'), true);
    $permiso_json = json_encode($datos);
    $resultado = $modelo->manejarAccion('guardar_permiso_usuario', $permiso_json);
    echo json_encode($resultado);
    exit();
}

function ConsultarPermisos() {
    header('Content-Type: application/json');
    $modelo = new Permiso();

    // llama y valida el permiso de la accion a realizar
    if (!tienePermiso("Consultar")) {
        denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
        exit();// termina el script
    }

    // tipo opcional: 'CRUD', 'Especial' o vacio = todos
    $tipo = $_GET['tipo'] ?? '';
    $resultado = $modelo->manejarAccion('consultar_permisos', json_encode(['tipo' => $tipo]));
    echo json_encode($resultado);
    exit();
}

function RegistrarPermisoCrud() {
    header('Content-Type: application/json');
    $modelo = new Permiso();
    $datos = json_decode(file_get_contents('php://input'), true);
    // llama y valida el permiso de la accion a realizar
    if (!tienePermiso("Agregar")) {
        denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
        exit();// termina el script
    }
    $resultado = $modelo->manejarAccion('registrar_permiso', json_encode($datos));
    if (isset($resultado['status']) && $resultado['status'] === true) {
        // llama a la funcion que registra la bitacora
        registrarBitacora('Agregar', $resultado['data_bitacora'], $datos);
    }
    echo json_encode($resultado);
    exit();
}

function ObtenerPermisoCrud() {
    header('Content-Type: application/json');
    $modelo = new Permiso();
    $id = $_GET['ID'] ?? '';
    if (empty($id)) {
        echo json_encode(['status' => false, 'msj' => 'ID de permiso requerido.']);
        exit();
    }
    $permiso_json = json_encode(['id' => $id]);
    $resultado = $modelo->manejarAccion('obtener_permiso', $permiso_json);
    echo json_encode($resultado);
    exit();
}

function ModificarPermisoCrud() {
    header('Content-Type: application/json');
    $modelo = new Permiso();
    $datos = json_decode(file_get_contents('php://input'), true);
    // llama y valida el permiso de la accion a realizar
    if (!tienePermiso("Modificar")) {
        denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
        exit();// termina el script
    }
    $resultado = $modelo->manejarAccion('modificar_permiso', json_encode($datos));
    if (isset($resultado['status']) && $resultado['status'] === true) {
        // llama a la funcion que registra la bitacora
        registrarBitacora('Modificar', $resultado['data_bitacora'], $datos);
    }
    echo json_encode($resultado);
    exit();
}

function EliminarPermisoCrud() {
    header('Content-Type: application/json');
    $modelo = new Permiso();
    $id = $_GET['ID'] ?? '';
    if (empty($id)) {
        echo json_encode(['status' => false, 'msj' => 'ID de permiso requerido.']);
        exit();
    }

    // llama y valida el permiso de la accion a realizar
    if (!tienePermiso("Eliminar")) {
        denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
        exit();// termina el script
    }

    $resultado = $modelo->manejarAccion('eliminar_permiso', json_encode(['id' => $id]));
    if (isset($resultado['status']) && $resultado['status'] === true) {
        // llama a la funcion que registra la bitacora
        registrarBitacora('Eliminar', $resultado['data_bitacora'], null);
    }

    echo json_encode($resultado);
    exit();
}

    // funcion para registrar la bitacora
    function registrarBitacora($accion, $datosPrevios, $datosNuevos) {
        // instacia el modelo
        $bitacora = new Bitacora();
        // obtiene la fecha actual en formato Y-m-d H:i:s
        $fecha = (new DateTime())->format('Y-m-d H:i:s');

        // obtiene el nombre del usuario y el id del usuario desde la sesión, con fallback seguro
        $usuarioNombre = $_SESSION['s_usuario']['nombre_usuario'] ?? '';
        $idUsuario     = $_SESSION['s_usuario']['id_usuario'] ?? 0;

        // Si los datos vienen en JSON (String), convertirlos a Array asociativo
        if (is_string($datosPrevios)) {
            $datosPrevios = json_decode($datosPrevios, true) ?? [];
        }
        if (is_string($datosNuevos)) {
            $datosNuevos = json_decode($datosNuevos, true) ?? [];
        }

        // Extraer variables con fallback seguro
        $nombreViejo  = $datosPrevios['nombre_permiso'] ?? '';
        $nombreNuevo  = $datosNuevos['nombre'] ?? '';
        $idNuevo      = $datosNuevos['id'] ?? '';
        // el permiso mostrado es el previo y, si no existe, el recibido en la peticion
        $permisoActual = ($nombreViejo ?: $nombreNuevo);

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Agregar'   => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha registrado el permiso ' . $permisoActual . ' en el sistema.',
            'Modificar' => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha modificado el permiso ' . $permisoActual . ' en el sistema.',
            'Eliminar'  => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha eliminado el permiso ' . $permisoActual . ' en el sistema.',
            default     => 'El usuario: ' . $usuarioNombre . ' ' . 'ejecutó la acción ' . $accion . ' en el módulo de permisos.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => 'Permisos',
            'accion'      => $accion,
            'descripcion' => $descripcion,
            'fecha'       => $fecha
        ]);

        // Se llama al método del modelo para registrar la acción en la bitácora
        $bitacora->manejarAccion('registrar', $bitacora_json);
    }

    // funcion para verificar el permiso de un usuario para una accion en un modulo
    function tienePermiso($accion) {
        $permiso = new Permiso();// instacia el modelo
        // se arma el json
        $permiso_json = json_encode([
            'modulo' => 'Permisos',
            'permiso' => $accion,
            'rol' => $_SESSION['s_usuario']['id_rol_usuario']
        ]);
        // se llama al metodo del modelo retorna un array con el status y el mensaje
        $resultado = $permiso->manejarAccion('verificar', $permiso_json);
        // Retorna un booleano real según el estado del resultado
        return isset($resultado['status']) && $resultado['status'] === true;
    }

    // funcion para denegar el acceso a un usuario que no tiene permiso para una accion en un modulo
    function denegarAcceso() {
        //muestra un modal de info que dice acceso no permitido
        setError("Error accion no permitida");
        //redirect
        header('Location: index.php?url=403');
        // termina el script
        exit();
    }
?>