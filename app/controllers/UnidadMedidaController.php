<?php

namespace App\Natys\Controllers;

use App\Natys\Models\UnidadMedida;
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
        case 'modificar':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                Modificar();
            }
            break;
        case 'obtener':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                Obtener();
            }
            break;
        case 'obtenerUnidades':
            if($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerUnidades();
            }
            break;
        case 'eliminar':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                // valida el token CSRF antes de modificar datos
                if (!csrfValido()) {
                    setError('Solicitud no válida. Recargue la página e intente de nuevo.');
                    header('Location: index.php?url=' . urlencode($_GET['url'] ?? ''));
                    exit();
                }
                Eliminar();
            }
            break;
        default:
            Consultar();
            break;
    }

    // funcion para consultar datos
    function Consultar() {
        // instacia el modelo
        $modelo = new UnidadMedida();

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
                // extrae los datos de las materias primas
                $unidadMedida = $resultado['data'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Consultar', null, null);
                //cargala vista
                require_once 'app/views/unidadesMedidasView.php';
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //carga la vista
                require_once 'app/views/unidadesMedidasView.php';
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

    //funcion para guardar datos
    function Registrar() {
        // instacia el modelo
        $modelo = new UnidadMedida();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Agregar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // obtiene y sinatiza los valores
        $nombre_unidad_medida = filter_var($_POST['nombreUnidadMedida'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $descripcion_unidad_medida = filter_var($_POST['descripcionUnidadMedida'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // valida si los campos no estan vacios
        if (empty($nombre_unidad_medida) || empty($descripcion_unidad_medida)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=unidades');
            //termina el script
            exit();
        }

        // se arma el josn
        $unidadMedida_json = json_encode([
            'nombre' => $nombre_unidad_medida,
            'descripcion' => $descripcion_unidad_medida
        ]);
        //print_r($unidadMedida_json);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como 
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('registrar', $unidadMedida_json);

            // valida si exixtes el staus del resultado y si es true 
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // llama a la funcion que registra la bitacora
                registrarBitacora('Agregar', null, $unidadMedida_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=unidades');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=unidades');
        // termina el script
        exit();
    }

    //funcion para modificar datos
    function Modificar() {
        // instacia el modelo
        $modelo = new UnidadMedida();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Modificar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // obtiene y sinatiza los valores
        $id = $_POST['idEdit'];
        $nombre_unidad_medida = filter_var($_POST['nombreUnidadMedidaEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $descripcion_unidad_medida = filter_var($_POST['descripcionUnidadMedidaEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // valida si los campos no estan vacios
        if (empty($nombre_unidad_medida) || empty($id) || empty($descripcion_unidad_medida)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=unidades');
            //termina el script
            exit();
        }

        // se arma el josn
        $unidadMedida_json = json_encode([
            'id' => $id,
            'nombre' => $nombre_unidad_medida,
            'descripcion' => $descripcion_unidad_medida
        ]);
        //print_r($unidadMedida_json);

        // para manejo de errores
        try {

            // lla ma la funcion que maneja las acciones en el modelo donde pasa como 
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('modificar', $unidadMedida_json);

            // valida si exixtes el staus del resultado y si es true 
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // se almacena para la bitacora
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Modificar', $data_bitacora, $unidadMedida_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=unidades');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=unidades');
        // termina el script
        exit();
    }

    // function para obtener un dato
    function Obtener() {
        // instacia el modelo
        $modelo = new UnidadMedida();
        $id = $_GET['ID'];

        // valida si los campos no estan vacios
        if (empty($id)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=unidades');
            //termina el script
            exit();
        }
        // se arma el josn
        $unidadMedida_json = json_encode([
            'id' => $id
        ]);
        $resultado = $modelo->manejarAccion('obtener', $unidadMedida_json);
        // se almacena para la vista
        $unidadMedida = $resultado['data'];
        // se almacena para la bitacora
        $data_bitacora = $resultado['data_bitacora'];
        // llama a la funcion que registra la bitacora
        registrarBitacora('Obtener', $data_bitacora, null);
        echo json_encode($unidadMedida);
        exit();
    }

    function ObtenerUnidades() {
        // instacia el modelo
        $modelo = new UnidadMedida();
        $resultado = $modelo->manejarAccion('consultar', null);
        $medidas = $resultado['data'];
        echo json_encode($medidas);
        exit();
    }

    // funcion para eliminar un dato
    function Eliminar() {
        // instacia el modelo
        $modelo = new UnidadMedida();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Eliminar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // obtiene y sinatiza los valores
        $id_unidad_medida = $_GET['ID'];
        // valida si los campos no estan vacios
        if (empty($id_unidad_medida)) {
            // manda mensaje de error
            setError('ID vacio.');
            //redirec
            header('Location: index.php?url=unidades');
            //termina el script
            exit();
        }

        // se arma el josn
        $unidadMedida_json = json_encode([
            'id' => $id_unidad_medida
        ]);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como 
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('eliminar', $unidadMedida_json);

            // valida si exixtes el staus del resultado y si es true 
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // se almacena para la bitacora
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Eliminar', $data_bitacora, null);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=unidades');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=unidades');
        // termina el script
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

        // Extraer variables con fallback seguro
        $idViejo          = $datosPrevios['id_unidad_medida'] ?? '';
        $nombreViejo      = $datosPrevios['nombre_unidad_medida'] ?? '';
        $descripcionVieja = $datosPrevios['descripcion_unidad_medida'] ?? '';
        $nombreObtener    = $datosPrevios['nombre_medida'] ?? '';
        $descripcionObtener = $datosPrevios['descripcion_medida'] ?? '';
        $idNuevo          = $datosNuevos['id'] ?? '';
        $nombreNuevo      = $datosNuevos['nombre'] ?? '';
        $descripcionNueva = $datosNuevos['descripcion'] ?? '';

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Consultar' => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
                'ha consultado los datos en el dashboard de unidad de medida en el sistema',
            'Obtener'   => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
                'ha obtenido los datos de la siguiente unidad de medida' . ' ' .
                'Codigo de unidad de medida' . ' ' . $idViejo . ' ' .
                'Nombre' . ' ' . $nombreObtener . ' ' .
                'Descripcion' . ' ' . $descripcionObtener . ' ' . 'en el sistema',
            'Agregar'   => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
                'ha ragistrado la siguiente unidad de medida' . ' ' .
                'Nombre' . ' ' . $nombreNuevo . ' ' .
                'Descripcion' . ' ' . $descripcionNueva . ' ' .
                'en el sistema',
            'Modificar' => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
                'ha modificado la siguiente unidad de medida' . ' ' .
                'Codigo de unidad de medida' . ' ' . $idViejo . ' ' .
                'Nombre' . ' ' . $nombreViejo . ' ' .
                'Descripcion' . ' ' . $descripcionVieja . ' ' .
                'Por los siguientes datos nuevos' . ' ' .
                'Codigo de la unidad de medida' . ' ' . $idNuevo .
                'Nombre' . ' ' . $nombreNuevo . ' ' .
                'Descripcion' . ' ' . $descripcionNueva . ' ' . 'en el sistema',
            'Eliminar'  => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
                'ha eliminado la siguiente unidad de medida' . ' ' .
                'Codigo de unidad de medida' . ' ' . $idViejo . ' ' .
                'Nombre' . ' ' . $nombreViejo . ' ' .
                'Descripcion' . ' ' . $descripcionVieja . ' ' . 'en el sistema.',
            default     => 'El usuario: ' . $usuarioNombre . ' ejecutó la acción ' . $accion . ' en el módulo de unidades de medida.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => 'Unidades de Medida',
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
            'modulo' => 'Unidades de Medida',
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
