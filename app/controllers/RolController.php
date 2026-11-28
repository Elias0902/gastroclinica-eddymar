<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Rol;
use App\Natys\Models\Permiso;
use App\Natys\Models\Bitacora;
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
        case 'obtener_roles':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                Obtener_Roles();
            }
            break;
        case 'modificar':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                Modificar();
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
        $modelo = new Rol();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Consultar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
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
                $roles = $resultado['data'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Consultar', null, null);
                //carga la vista
                require_once 'app/views/permisosView.php';
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //carga la vista
                require_once 'app/views/permisosView.php';
                // termina el script
                exit();
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga a alerta
            setError('Error en operacion.');
            //termina el script
            exit();
        }
    }

    //funcion para guardar datos
    function Registrar() {
        // instacia el modelo
        $modelo = new Rol();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Agregar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $nombre_rol = filter_var($_POST['nombreRol'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $descripcion_rol = filter_var($_POST['descripcionRol'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // valida si los campos no estan vacios
        if (empty($nombre_rol) && empty($descripcion_rol)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=roles');
            //termina el script
            exit();
        }

        // se arma el josn
        $rol_json = json_encode([
            'nombre' => $nombre_rol,
            'descripcion' => $descripcion_rol
        ]);

        // para manejo de errores
        try {

            // lla ma la funcion que maneja las acciones en el modelo donde pasa como 
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('registrar', $rol_json);

            // valida si exixtes el staus del resultado y si es true 
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // llama a la funcion que registra la bitacora
                registrarBitacora('Agregar', null, $rol_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=roles');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=roles');
        // termina el script
        exit();
    }

    // funcion para consultar datos
    function Obtener_Roles() {
        // instacia el modelo
        $modelo = new Rol();

            // paramanejo de errores
            try {
                // lla ma la funcion que maneja las acciones en el modelo donde pasa como 
                // primer para metro la accion y luego el objeto usuario_json
                $resultado = $modelo->manejarAccion('obtenerRol', null);

                // valida si exixtes el staus del resultado y si es true 
                if (isset($resultado['status']) && $resultado['status'] === true) {
                    // usa mensaje dinamico del modelo
                    //setSuccess($resultado['msj']);
                    // extrae los datos
                    $roles = $resultado['data'];
                    // imprime los datos
                    echo json_encode($roles);
                    // termina el script
                    exit();
                }
                else {
                    // usa mensaje dinamico del modelo
                    setError($resultado['msj']);
                    //carga la vista
                    require_once 'app/views/permisosView.php';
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
        $modelo = new Rol();

            // para manejo de errores
            try {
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
            $rol_json = json_encode([
                'id' => $id
            ]);
            $resultado = $modelo->manejarAccion('obtener', $rol_json);
            $roles = $resultado['data'];
            $data_bitacora = $resultado['data_bitacora'];
            // llama a la funcion que registra la bitacora
            registrarBitacora('Obtener', $data_bitacora, $rol_json);
            echo json_encode($roles);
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

//funcion para modificar datos
    function Modificar() {
         // instacia el modelo
        $modelo = new Rol();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Modificar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $id = $_POST['id'];
        $nombre_rol = filter_var($_POST['nombreRol'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $descripcion_rol = filter_var($_POST['descripcionRol'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // valida si los campos no estan vacios
        if (empty($nombre_rol || empty($id) )) {
            // mandamensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=roles');
            //termina el script
            exit();
        }

        // se arma el josn
        $rol_json = json_encode([
            'id' => $id,
            'nombre' => $nombre_rol,
            'descripcion' => $descripcion_rol
        ]);

        // para manejo de errores
        try {

            // lla ma la funcion que maneja las acciones en el modelo donde pasa como 
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('modificar', $rol_json);

            // valida si exixtes el staus del resultado y si es true 
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                //datos para la bitacora
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Modificar', $data_bitacora, $rol_json);
                //redirect
                header('Location: index.php?url=roles');
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=roles');
                // termina el script
                exit();
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
            // termina el script
            exit();
        }
        //redirect
        header('Location: index.php?url=roles');
        // termina el script
        exit();
    }

    // funcion para eliminar un dato
    function Eliminar() {
         // instacia el modelo
        $modelo = new Rol();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Eliminar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $id_rol = $_GET['ID'];

        // valida si los campos no estan vacios
        if (empty($id_rol)) {
            // manda mensaje de error
            setError('ID vacio.');
            //redirec
            header('Location: index.php?url=roles');
            //termina el script
            exit();
        }

        // se arma el josn
        $rol_json = json_encode([
            'id' => $id_rol
        ]);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como 
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('eliminar', $rol_json);

            // valida si exixtes el staus del resultado y si es true 
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                //datos para bitacoras
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Eliminar', $data_bitacora, $rol_json);
                //redirect
                header('Location: index.php?url=roles');
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=roles');
                // termina el script
                exit();
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=roles');
        // termina el script
        exit();
    }

    // funcion para registrar la bitacora
    function registrarBitacora($accion, $datosPrevios = null, $datosNuevos = null, $modulo = 'Roles') {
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

        // si no se indica un modulo se usa el principal
        $modulo = $modulo ?? 'Roles';

        // Extraer variables con fallback seguro
        $idRol       = $datosPrevios['id_rol'] ?? $datosNuevos['id'] ?? '';
        $idRolNuevo  = $datosNuevos['id'] ?? '';
        $nombreViejo = $datosPrevios['nombre_rol'] ?? '';
        $nombreNuevo = $datosNuevos['nombre'] ?? '';

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Consultar' => 'El usuario: ' . $usuarioNombre . ' ha consultado los datos en dashboard de los roles en el sistema.',
            'Obtener'   => 'El usuario: ' . $usuarioNombre . ' ha obtenido los datos del siguiente rol RL-00' . $idRol . ' ' . $nombreViejo . ' en el sistema.',
            'Agregar'   => 'El usuario: ' . $usuarioNombre . ' ha ragistras el siguiente rol ' . $nombreNuevo . ' en el sistema.',
            'Modificar' => 'El usuario: ' . $usuarioNombre . ' ha modificado los datos del siguiente rol RL-00' . $idRol . ' ' . $nombreViejo . ' por los siguientes datos RL-00' . $idRolNuevo . ' ' . $nombreNuevo . ' en el sistema.',
            'Eliminar'  => 'El usuario: ' . $usuarioNombre . ' ha eliminado el siguiente rol RL-00' . $idRol . ' ' . $nombreViejo . ' en el sistema.',
            default     => 'El usuario: ' . $usuarioNombre . ' ejecutó la acción ' . $accion . ' en el módulo de roles.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => $modulo,
            'accion'      => $accion,
            'descripcion' => $descripcion,
            'fecha'       => $fecha
        ]);

        // Se llama al método del modelo para registrar la acción en la bitácora
        $bitacora->manejarAccion('registrar', $bitacora_json);
    }

    // funcion para verificar el permiso de un usuario para una accion en un modulo
    function tienePermiso($accion, $modulo = 'Roles') {
        $permiso = new Permiso();// instacia el modelo
        // si no se indica un modulo se usa el principal
        $modulo = $modulo ?? 'Roles';
        // se arma el json
        $permiso_json = json_encode([
            'modulo' => $modulo,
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
        setError("Error accion no permitido");
        //redirect
        header('Location: index.php?url=403');
        // termina el script
        exit();
    }
?>
