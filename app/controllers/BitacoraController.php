<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Bitacora;
use App\Natys\Models\Permiso;
use DateTime;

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
        default:
            Consultar();
            break;
    }

    // funcion para consultar datos
    function Consultar() {
        // instacia el modelo
        $modelo = new Bitacora();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Consultar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como 
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('consultar', null);

            // valida si exixtes el staus del resultado y si es true 
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                //setSuccess($resultado['msj']);
                // extrae los datos
                $bitacoras = $resultado['data'];

                // No se registra en bitácora la consulta de bitácora
                // (evita crecimiento infinito: cada visita generaba un nuevo registro)

                //carga la vista
                require_once 'app/views/bitacoraView.php';
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //carga la vista
                require_once 'app/views/bitacoraView.php';
                // termina el script
                exit();
            }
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

    // function para obtener un dato
    function Obtener() {
        // instacia el modelo
        $modelo = new Bitacora();
        $id = $_GET['ID'];

        // valida si los campos no estan vacios
        if (empty($id)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=bitacora');
            //termina el script
            exit();
        }

        // se arma el josn
        $bitacora_json = json_encode([
            'id' => $id
        ]);

        $resultado = $modelo->manejarAccion('obtener', $bitacora_json);
        $bitacoras = $resultado['data'];
        echo json_encode($bitacoras);
        exit();
    }

    // funcion para registrar la bitacora
    function registrarBitacora($accion, $datosPrevios = null, $datosNuevos = null) {
        // instacia el modelo
        $bitacora = new Bitacora();
        // obtiene la fecha actual en formato Y-m-d H:i:s
        $fecha = (new DateTime())->format('Y-m-d H:i:s');

        // obtiene el nombre del usuario y el id del usuario desde la sesión, con fallback seguro
        $usuarioNombre = $_SESSION['s_usuario']['nombre_usuario'] ?? 'Usuario';
        $idUsuario     = $_SESSION['s_usuario']['id_usuario'] ?? 0;

        // Si los datos vienen en JSON (String), convertirlos a Array asociativo
        if (is_string($datosPrevios)) {
            $datosPrevios = json_decode($datosPrevios, true) ?? [];
        }
        if (is_string($datosNuevos)) {
            $datosNuevos = json_decode($datosNuevos, true) ?? [];
        }

        // Extracción del identificador de la bitácora
        $idBitacora = $datosPrevios['id_bitacora'] ?? $datosNuevos['id'] ?? '';

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Consultar' => 'El usuario: ' . $usuarioNombre . ' realizó una consulta general en el módulo de bitácora.',
            'Obtener'   => 'El usuario: ' . $usuarioNombre . ' consultó los detalles de la bitácora BI-00' . $idBitacora . ' en el sistema.',
            'Registrar' => 'El usuario: ' . $usuarioNombre . ' registró la nueva bitácora BI-00' . $idBitacora . ' en el sistema.',
            default     => 'El usuario: ' . $usuarioNombre . ' ejecutó la acción ' . $accion . ' en el módulo de bitácora.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => 'Categorias',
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
            'modulo' => 'Categorias',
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
        //redirect
        header("Location: index.php?url=403");
        // termina el script
        exit();
    }
?>
