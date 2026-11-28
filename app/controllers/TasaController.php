<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Tasa;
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
        case 'modificar':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                Modificar();
            }
            break;
        case 'obtener':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                Obtener();
            }
            case 'obtenerUltima':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerUltima();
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
        $modelo = new Tasa();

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
                $tasas = $resultado['data'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Consultar', null, null);
                //carga la vista
                require_once 'app/views/tasaView.php';
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                //setError($resultado['msj']);
                //carga la vista
                require_once 'app/views/tasaView.php';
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
        $modelo = new Tasa();

        // se almacena la fecha en la var
        $fecha = (new DateTime())->format('Y-m-d H:i:s');

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Agregar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $monto_tasa = filter_var($_POST['monto_tasa'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $moneda_tasa = filter_var($_POST['moneda_tasa'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $fecha_tasa = $fecha;

        // valida si los campos no estan vacios
        if (empty($monto_tasa) || empty($fecha_tasa)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=tasa');
            //termina el script
            exit();
        }

        // se arma el josn
        $tasa_json = json_encode([
            'monto' => $monto_tasa,
            'moneda' => $moneda_tasa,
            'fecha' => $fecha_tasa
        ]);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('registrar', $tasa_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // llama a la funcion que registra la bitacora
                registrarBitacora('Agregar', null, $tasa_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=tasa');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=tasa');
        // termina el script
        exit();
    }

    //funcion para modificar datos
    function Modificar() {
        // instacia el modelo
        $modelo = new Tasa();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Modificar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $id = $_POST['id'];
        $moneda_tasa = filter_var($_POST['monedaTasaEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $monto_tasa = filter_var($_POST['montoTasaEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // valida si los campos no estan vacios
        if (empty($monto_tasa) || empty($moneda_tasa) || empty($id)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=tasa');
            //termina el script
            exit();
        }

        // se arma el josn
        $tasa_json = json_encode([
            'id' => $id,
            'moneda' => $moneda_tasa,
            'monto' => $monto_tasa
        ]);

        // para manejo de errores
        try {

            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('modificar', $tasa_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                //datos para la bitacora
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Modificar', $data_bitacora, $tasa_json);
                //redirect
                header('Location: index.php?url=tasa');
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=tasa');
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
        header('Location: index.php?url=tasa');
        // termina el script
        exit();
    }

    // function para obtener un dato
    function Obtener() {
        // instacia el modelo
        $modelo = new Tasa();
        $id = $_GET['ID'];
        // valida si los campos no estan vacios
        if (empty($id)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=tasa');
            //termina el script
            exit();
        }
        // se arma el josn
        $tasa_json = json_encode([
            'id' => $id
        ]);
        $resultado = $modelo->manejarAccion('obtener', $tasa_json);
        // se almacena para la vista
        $tasa = $resultado['data'];
        // se almacena para la bitacora
        $data_bitacora = $resultado['data_bitacora'];
        // llama a la funcion que registra la bitacora
        registrarBitacora('Obtener', $data_bitacora, $tasa_json);
        echo json_encode($tasa);
        exit();
    }

        // function para obtener un dato
    function ObtenerUltima() {
        // instacia el modelo
        $modelo = new Tasa();
            $resultado = $modelo->manejarAccion('obtenerUltima', null);
            // se almacena para la vista
            $tasa = $resultado['data'];
            // se almacena para la bitacora
            $data_bitacora = $resultado['data_bitacora'];
            // llama a la funcion que registra la bitacora
            registrarBitacora('Obtener', $data_bitacora, null);
            echo json_encode($tasa);
            exit();
    }

    // funcion para eliminar un dato
    function Eliminar() {
        // instacia el modelo
        $modelo = new Tasa();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Eliminar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $id = $_GET['ID'];
        // valida si los campos no estan vacios
        if (empty($id)) {
            // manda mensaje de error
            setError('ID vacio.');
            //redirec
            header('Location: index.php?url=tasa');
            //termina el script
            exit();
        }

        // se arma el josn
        $tasa_json = json_encode([
            'id' => $id
        ]);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('eliminar', $tasa_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                //datos para bitacoras
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Eliminar', $data_bitacora, $tasa_json);
                //redirect
                header('Location: index.php?url=tasa');
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=tasa');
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
        header('Location: index.php?url=tasa');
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
        $idTasa      = $datosPrevios['id_tasa'] ?? '';
        $idNuevo     = $datosNuevos['id'] ?? '';
        $montoViejo  = $datosPrevios['monto_tasa'] ?? '';
        $montoNuevo  = $datosNuevos['monto'] ?? '';
        $fechaTasa   = $datosNuevos['fecha'] ?? '';

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Consultar' => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha consultado los datos en dashboard de tasa cambiaria' . ' ' . 'en el sistema.',
            'Obtener'   => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha obtenido los datos de la siguiente tasa' . ' ' . 'TS-00' .
                $idTasa . ' ' . $montoViejo .
                ' ' . 'en el sistema.',
            'Agregar'   => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha ragistras la siguiente tasa' . ' ' . $montoNuevo . ' ' . $fechaTasa . ' ' . 'en el sistema.',
            'Modificar' => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha modificado los datos de la siguiente tasa' . ' ' . 'TS-00' .
                $idTasa . ' ' . $montoViejo .
                ' ' . 'por los siguientes datos' . ' ' . 'CT-00' . $idNuevo . ' ' . $montoNuevo .
                ' ' . 'en el sistema.',
            'Eliminar'  => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha eliminado una tasa de codigo' . ' ' . 'TS-00' . $idTasa . ' ' . $montoViejo . ' ' . 'en el sistema.',
            default     => 'El usuario: ' . $usuarioNombre . ' ejecutó la acción ' . $accion . ' en el módulo de tasa.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => 'Tasa',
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
            'modulo' => 'Tasa',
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
