<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Usuario;
use App\Natys\Models\Rol;
use App\Natys\Models\Permiso;
use App\Natys\Models\Bitacora;
use DateTime;

date_default_timezone_set('America/Caracas');

// se almacena la action o la peticion http
$action = isset($_GET['action']) ? $_GET['action'] : '';
switch ($action) {
    case 'obtener':
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            Obtener();
        }
        break;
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
        consultar();
        break;
}

// funcion para listar todos los usuarios
function Consultar() {
        // instacia el modelo
        $modelo = new Usuario();
        $rol = new Rol();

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
                $usuarios = $resultado['data'];
                $roles = $rol->manejarAccion('consultar', null)['data'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Consultar', null, null);
                //carga la vista
                require_once 'app/views/usuariosView.php';
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //carga la vista
                require_once 'app/views/usuariosView.php';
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
        $modelo = new Usuario();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Agregar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $nombre_usuario = filter_var($_POST['nombre_usuario'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $password_usuario = filter_var($_POST['password'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $rol_usuario = filter_var($_POST['id_rol'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $email_usuario = filter_var($_POST['email_usuario'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // valida si los campos no estan vacios
        if (empty($nombre_usuario) || empty($password_usuario) ||empty($email_usuario) || empty($rol_usuario)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=usuarios');
            //termina el script
            exit();
        }

        // se arma el josn
        $usuario_json = json_encode([
            'nombre' => $nombre_usuario,
            'password' => $password_usuario,
            'email' => $email_usuario,
            'rol' => $rol_usuario
        ]);
        //print_r($usuario_json);

        // para manejo de errores
        try {

            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('registrar', $usuario_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // llama a la funcion que registra la bitacora
                registrarBitacora('Agregar', null, $usuario_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=usuarios');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=usuarios');
        // termina el script
        exit();

    }

//funcion para modificar datos
    function Modificar() {
         // instacia el modelo
        $modelo = new Usuario();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Modificar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida*/
        // obtiene y sinatiza los valores
        $id = $_POST['id_usuarioEdit'];
        $nombre_usuario = filter_var($_POST['nombre_usuarioEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $password_usuario = filter_var($_POST['passwordEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $rol_usuario = filter_var($_POST['id_rolEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $email_usuario = filter_var($_POST['email_usuarioEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // valida si los campos no estan vacios
        if (empty($nombre_usuario) || empty($password_usuario) ||empty($email_usuario) || empty($rol_usuario)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=usuarios');
            //termina el script
            exit();
        }

        // se arma el josn
        $usuario_json = json_encode([
            'id' => $id,
            'nombre' => $nombre_usuario,
            'password' => $password_usuario,
            'email' => $email_usuario,
            'rol' => $rol_usuario
        ]);
        //print_r($usuario_json);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('modificar', $usuario_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                //datos para la bitacora
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Modificar', $data_bitacora, $usuario_json);
                //redirect
                header('Location: index.php?url=usuarios');
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=usuarios');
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
        header('Location: index.php?url=usuarios');
        // termina el script
        exit();
    }

    // function para obtener un dato
    function Obtener() {
        // instacia el modelo
        $modelo = new Usuario();
        $id = $_GET['ID'];
         // valida si los campos no estan vacios
        if (empty($id)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=usuarios');
            //termina el script
            exit();
        }
            // se arma el josn
            $usuario_json = json_encode([
                'id' => $id
            ]);
            $resultado = $modelo->manejarAccion('obtener', $usuario_json);
            // se almacena para la vista
            $usuario = $resultado['data'];
            // se almacena para la bitacora
            $data_bitacora = $resultado['data_bitacora'];
            // llama a la funcion que registra la bitacora
            registrarBitacora('Obtener', $data_bitacora, $usuario_json);
            echo json_encode($usuario);
            exit();
    }

    // funcion para eliminar un dato
    function Eliminar() {
         // instacia el modelo
        $modelo = new Usuario();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Eliminar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida*/
        // obtiene y sinatiza los valores
        $id_usuario = $_GET['ID'];

        // valida si los campos no estan vacios
        if (empty($id_usuario)) {
            // manda mensaje de error
            setError('ID vacio.');
            //redirec
            header('Location: index.php?url=usuarios');
            //termina el script
            exit();
        }

        // se arma el josn
        $usuario_json = json_encode([
            'id' => $id_usuario
        ]);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('eliminar', $usuario_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                //datos para bitacoras
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Eliminar', $data_bitacora, $usuario_json);
                //redirect
                header('Location: index.php?url=usuarios');
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=usuarios');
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
        header('Location: index.php?url=usuarios');
        // termina el script
        exit();

    }

    // funcion para registrar la bitacora
    function registrarBitacora($accion, $datosPrevios, $datosNuevos) {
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
        $idViejo     = $datosPrevios['id_usuario'] ?? '';
        $nombreViejo = $datosPrevios['nombre_usuario'] ?? '';
        $emailViejo  = $datosPrevios['email_usuario'] ?? '';
        $idNuevo     = $datosNuevos['id'] ?? '';
        $nombreNuevo = $datosNuevos['nombre'] ?? '';
        $emailNuevo  = $datosNuevos['email'] ?? '';

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Consultar' => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
                'ha consultado los datos en el dashboard de usuarios en el sistema',
            'Agregar'   => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
                'ha ragistras el siguiente usuario' . ' ' .
                $nombreNuevo . ' ' . $emailNuevo . ' ' . 'en el sistema.',
            'Modificar' => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
                'ha modificado los datos del siguinte usuario' . ' ' . 'US-00' .
                $idViejo . ' ' . $nombreViejo . ' ' . $emailViejo .
                ' ' . 'por los siguientes datos' . ' ' . 'US-00' . $idNuevo . ' ' . $nombreNuevo . ' ' . $emailNuevo .
                ' ' . 'en el sistema.',
            'Obtener'   => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
                'ha obtenido los datos del usuario' . ' ' . 'US-00' .
                $idViejo . ' ' . $nombreViejo . ' ' .
                $emailViejo . ' ' . 'en el sistema.',
            'Eliminar'  => 'El usuario:' . ' ' . $usuarioNombre . ' ' . 'ha eliminado un usuario' . ' ' . 'US-00' . $idViejo . ' ' . $nombreViejo . ' ' . 'en el sistema.',
            default     => 'El usuario:' . ' ' . $usuarioNombre . ' ' . 'ejecutó la acción ' . $accion . ' en el módulo de usuarios.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => 'Usuarios',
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
            'modulo' => 'Usuarios',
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
