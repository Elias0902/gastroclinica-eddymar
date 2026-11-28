<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Proveedor;
use App\Natys\Models\Bitacora;
use App\Natys\Models\Permiso;
use DateTime;
use Exception;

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
        case 'obtenerProveedor':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerProveedores();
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
        //============================================================================
        // Funciones para la App Movil
        //============================================================================
        case 'registrarProveedor':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                RegistrarProveedor();
            }
            break;
        case 'modificarProveddor':
        case 'modificarProveedor':
            if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
                ModificarProveedor();
            }
            break;
        case 'obtenerProveedores':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerProveedor();
            }
            break;
            break;
        case 'eliminarProveedor':
            if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
                EliminarProveedor();
            }
        break;
        case 'consultarProveedores':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ConsultarProveedor();
            }
        break;
        case 'obtenerProveedoresSelect':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerProveedoresSelect();
            }
        break;
        default:
            Consultar();
            break;
    }

    // funcion para consultar datos
    function Consultar() {
        // instacia el modelo
        $modelo = new Proveedor();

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
                // extrae los datos de los proveedores
                $proveedores = $resultado['data'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Consultar', null, null);
                //carga la vista
                require_once 'app/views/proveedoresView.php';
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //carga la vista
                require_once 'app/views/proveedoresView.php';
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
        $modelo = new Proveedor();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Agregar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // otiene y sinatiza los valores
        $id_proveedor = filter_var($_POST['id_proveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $tipo_id = filter_var($_POST['tipo_id'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $nombre_proveedor = filter_var($_POST['nombreProveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $direccion_proveedor = filter_var($_POST['direccionProveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $tlf_proveedor = filter_var($_POST['tlfProveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $email_proveedor = filter_var($_POST['emailProveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // valida si los campos no estan vacios
        if (empty($id_proveedor) || empty($tipo_id) || empty($nombre_proveedor) || empty($direccion_proveedor) || empty($tlf_proveedor) || empty($email_proveedor)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=proveedores');
            //termina el script
            exit();
        }

        // se arma el josn
        $proveedor_json = json_encode([
            'id' => $id_proveedor,
            'tipo_id' => $tipo_id,
            'nombre' => $nombre_proveedor,
            'direccion' => $direccion_proveedor,
            'tlf' => $tlf_proveedor,
            'email' => $email_proveedor
        ]);
        //print_r($proveedor_json);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('registrar', $proveedor_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // llama a la funcion que registra la bitacora
                registrarBitacora('Agregar', null, $proveedor_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=proveedores');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=proveedores');
        // termina el script
        exit();
    }

    //funcion para modificar datos
    function Modificar() {
        // instacia el modelo
        $modelo = new Proveedor();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Modificar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $id_proveedor = $_POST['id_proveedorEdit'];
        $tipo_id = $_POST['tipo_idEdit'];
        $nombre_proveedor = filter_var($_POST['nombreProveedorEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $direccion_proveedor = filter_var($_POST['direccionProveedorEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $tlf_proveedor = filter_var($_POST['tlfProveedorEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $email_proveedor = filter_var($_POST['emailProveedorEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // valida si los campos no estan vacios
        if (empty($id_proveedor) || empty($tipo_id) || empty($nombre_proveedor) || empty($direccion_proveedor) || empty($tlf_proveedor) || empty($email_proveedor)) {
            // manda mensaj de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=proveedores');
            //termina el script
            exit();
        }

        // se arma el josn
        $proveedor_json = json_encode([
            'id' => $id_proveedor,
            'tipo_id' => $tipo_id,
            'nombre' => $nombre_proveedor,
            'direccion' => $direccion_proveedor,
            'tlf' => $tlf_proveedor,
            'email' => $email_proveedor
        ]);

        // para manejo de errores
        try {

            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('modificar', $proveedor_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // se almacena para la bitacora
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Modificar', $data_bitacora, $proveedor_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=proveedores');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=proveedores');
        // termina el script
        exit();
    }

    // function para obtener un dato
    function Obtener() {
        // instacia el modelo
        $modelo = new Proveedor();
        $id = $_GET['ID'];
        // valida si los campos no estan vacios
        if (empty($id)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=proveedores');
            //termina el script
            exit();
        }
        // se arma el josn
        $proveedor_json = json_encode([
            'id' => $id
        ]);

        $resultado = $modelo->manejarAccion('obtener', $proveedor_json);
        // se almacena para la vista
        $proveedor = $resultado['data'];
        // se almacena para la bitacora
        $data_bitacora = $resultado['data_bitacora'];
        // llama a la funcion que registra la bitacora
        registrarBitacora('Obtener', $data_bitacora, $proveedor_json);
        echo json_encode($proveedor);
        exit();
    }

    function ObtenerProveedores() {
        // instacia el modelo
        $modelo = new Proveedor();
        $resultado = $modelo->manejarAccion('consultar', null);
        $proveedor = $resultado['data'];
        echo json_encode($proveedor);
        exit();
    }

    // funcion para eliminar un dato
    function Eliminar() {
        // instacia el modelo
        $modelo = new Proveedor();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Eliminar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $id_proveedor = $_GET['ID'];
        // valida si los campos no estan vacios
        if (empty($id_proveedor)) {
            // manda mensaje de error
            setError('ID vacio.');
            //redirec
            header('Location: index.php?url=proveedores');
            //termina el script
            exit();
        }

        // se arma el josn
        $proveedor_json = json_encode([
            'id' => $id_proveedor
        ]);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('eliminar', $proveedor_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // se almacena para bitacoras
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Eliminar', $data_bitacora, $proveedor_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=proveedores');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=proveedores');
        // termina el script
        exit();
    }

    //============================================================================
    // Funciones para la App Movil
    //============================================================================

    // Función para consultar un proveedor
    function ConsultarProveedor() {
        // cors
        require_once __DIR__ . '/../utils/cors.php';
        try {
            // instancia el modelo
            $modelo = new Proveedor();
            $resultado = $modelo->manejarAccion('consultar', null);
            
            // Estructura limpia y predecible para el cliente
            if (isset($resultado['status']) && $resultado['status'] === true) {
                http_response_code(200);
                echo json_encode([$resultado]);
                // llama a la funcion que registra la bitacora
                registrarBitacora('Consultar Proveedore desde app', null, null);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudieron consultar los proveedores."
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para registrar un proveedor desde la App (Formato JSON)
    function RegistrarProveedor() {
        // cors
        require_once __DIR__ . '/../utils/cors.php';
        try {
            // Instancia el modelo
            $modelo = new Proveedor();

            // 1. Leer el cuerpo de la petición (Raw JSON) enviado desde la app móvil o web
            $json_data = file_get_contents('php://input');
            $data = json_decode($json_data, true);
            if (!is_array($data)) {
                $data = $_POST;
            }

            // 2. Extraer y sanitizar los valores del JSON (soporta nombres web, app o alternativos)
            $id_proveedor = filter_var($data['id_proveedor'] ?? $data['id'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $tipo_id = filter_var($data['tipo_id'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $nombre_proveedor = filter_var($data['nombreProveedor'] ?? $data['nombre'] ?? $data['nombre_proveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $direccion_proveedor = filter_var($data['direccionProveedor'] ?? $data['direccion'] ?? $data['direccion_proveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $tlf_proveedor = filter_var($data['tlfProveedor'] ?? $data['tlf'] ?? $data['tlf_proveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $email_proveedor = filter_var($data['emailProveedor'] ?? $data['email'] ?? $data['email_proveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

            // 4. Se arma el JSON
            $proveedor_json = json_encode([
                'id' => $id_proveedor,
                'tipo_id' => $tipo_id,
                'nombre' => $nombre_proveedor,
                'direccion' => $direccion_proveedor,
                'tlf' => $tlf_proveedor,
                'email' => $email_proveedor
            ]);

            // 5. Ejecutar acción en el modelo
            $resultado = $modelo->manejarAccion('registrar', $proveedor_json);

            // 6. Validar respuesta y retornar formato JSON limpio
            if (isset($resultado['status']) && $resultado['status'] === true) {
                registrarBitacora('Agregar proveedor desde app', null, $proveedor_json);
                http_response_code(200);
                echo json_encode([$resultado]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudo registrar el proveedor."
                ]);
            }

        } catch (\Exception $e) {
            error_log('Error al registrar proveedor desde app...' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Error interno en el servidor: " . $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para modificar un proveedor
    function ModificarProveedor() {
        // cors
        require_once __DIR__ . '/../utils/cors.php';
        try {
            // Instancia el modelo
            $modelo = new Proveedor();

            // Leer el cuerpo de la petición (Raw JSON)
            $json_data = file_get_contents('php://input');
            $data = json_decode($json_data, true);
            if (!is_array($data)) {
                $data = $_POST;
            }

            // Extraer y sanitizar los valores (nombres web, app o alternativos)
            $id_proveedor = filter_var($data['id_proveedorEdit'] ?? $data['id_proveedor'] ?? $data['id'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $tipo_id = filter_var($data['tipo_idEdit'] ?? $data['tipo_id'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $nombre_proveedor = filter_var($data['nombreProveedorEdit'] ?? $data['nombre'] ?? $data['nombre_proveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $direccion_proveedor = filter_var($data['direccionProveedorEdit'] ?? $data['direccion'] ?? $data['direccion_proveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $tlf_proveedor = filter_var($data['tlfProveedorEdit'] ?? $data['tlf'] ?? $data['tlf_proveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $email_proveedor = filter_var($data['emailProveedorEdit'] ?? $data['email'] ?? $data['email_proveedor'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

            // Se arma el JSON
            $proveedor_json = json_encode([
                'id' => $id_proveedor,
                'tipo_id' => $tipo_id,
                'nombre' => $nombre_proveedor,
                'direccion' => $direccion_proveedor,
                'tlf' => $tlf_proveedor,
                'email' => $email_proveedor
            ]);

            // Ejecutar la acción en el modelo
            $resultado = $modelo->manejarAccion('modificar', $proveedor_json);

            // Validar respuesta y retornar JSON
            if (isset($resultado['status']) && $resultado['status'] === true) {
                $data_bitacora = $resultado['data_bitacora'] ?? null;
                registrarBitacora('Modificar proveedor desde app', $data_bitacora, $proveedor_json);

                http_response_code(200);
                echo json_encode([$resultado]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudo modificar el proveedor."
                ]);
            }
        } catch (Exception $e) {
            error_log('Error al modificar proveedor desde app...' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Error interno en el servidor: " . $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para obtener un proveedor por ID
    function ObtenerProveedor() {
        // cors
        require_once __DIR__ . '/../utils/cors.php';
        try {
            // instancia el modelo
            $modelo = new Proveedor();
            $id = $_GET['ID'] ?? '';

            $proveedor_json = json_encode(['id' => $id]);
            $resultado = $modelo->manejarAccion('obtener', $proveedor_json);

            if (isset($resultado['status']) && $resultado['status'] === true) {
                $data_bitacora = $resultado['data_bitacora'] ?? null;
                registrarBitacora('Obtener Proveedor desde app', $data_bitacora, $proveedor_json);

                http_response_code(200);
                echo json_encode([$resultado]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudo obtener el proveedor."
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para eliminar un proveedor
    function EliminarProveedor() {
        // cors
        require_once __DIR__ . '/../utils/cors.php';
        try {
            $id_proveedor = $_GET['ID'] ?? '';

            $proveedor_json = json_encode(['id' => $id_proveedor]);
            
            // instancia el modelo
            $modelo = new Proveedor();
            $resultado = $modelo->manejarAccion('eliminar', $proveedor_json);

            if (isset($resultado['status']) && $resultado['status'] === true) {
                $data_bitacora = $resultado['data_bitacora'] ?? null;
                registrarBitacora('Eliminar proveedor desde app', $data_bitacora, $proveedor_json);

                http_response_code(200);
                echo json_encode([$resultado]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudo eliminar el proveedor."
                ]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => $e->getMessage()
            ]);
        }
        exit();
    }

    // funcion para registrar la bitacora
    function registrarBitacora($accion, $datosPrevios, $datosNuevos) {
        // instacia el modelo
        $bitacora = new Bitacora();
        // obtiene la fecha actual en formato Y-m-d H:i:s
        $fecha = (new DateTime())->format('Y-m-d H:i:s');

       // Lee de la sesión web o directamente del JWT ya validado por la API
        $usuarioJwt = $GLOBALS['usuario_jwt'] ?? null;
        $usuarioNombre = $_SESSION['s_usuario']['nombre_usuario'] ?? ($usuarioJwt['nombre_usuario'] ?? 'Usuario');
        $idUsuario     = $_SESSION['s_usuario']['id_usuario'] ?? ($usuarioJwt['id_usuario'] ?? 0);

        // Si los datos vienen en JSON (String), convertirlos a Array asociativo
        if (is_string($datosPrevios)) {
            $datosPrevios = json_decode($datosPrevios, true) ?? [];
        }
        if (is_string($datosNuevos)) {
            $datosNuevos = json_decode($datosNuevos, true) ?? [];
        }

        // Extraer variables con fallback seguro
        $idProv      = $datosPrevios['id_proveedor'] ?? $datosNuevos['id'] ?? '';
        $idNuevo     = $datosNuevos['id'] ?? '';
        $tipoIdViejo = $datosPrevios['tipo_id'] ?? '';
        $tipoIdNuevo = $datosNuevos['tipo_id'] ?? '';
        $nombreViejo = $datosPrevios['nombre_proveedor'] ?? '';
        $nombreNuevo = $datosNuevos['nombre'] ?? '';
        $tlfViejo    = $datosPrevios['tlf_proveedor'] ?? '';
        $tlfNuevo    = $datosNuevos['tlf'] ?? '';
        $emailViejo  = $datosPrevios['email_proveedor'] ?? '';
        $emailNuevo  = $datosNuevos['email'] ?? '';
        $dirViejo    = $datosPrevios['direccion_proveedor'] ?? '';
        $dirNuevo    = $datosNuevos['direccion'] ?? '';

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Consultar' => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha consultado los datos en el dashboard de proveedores en el sistema',
            'Obtener'   => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha obtenido los datos del siguiente proveedor' . ' ' .
                'RIF' . ' ' . $tipoIdViejo . $idProv . ' ' .
                'Nombre' . ' ' . $nombreViejo . ' ' .
                'Tlf' . ' ' . $tlfViejo . ' ' .
                'Email' . ' ' . $emailViejo . ' ' .
                'Direccion' . ' ' . $dirViejo . ' ' . 'en el sistema',
            'Agregar'   => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha registrado el siguiente Proveedor' . ' ' .
                'RIF' . ' ' . $tipoIdNuevo . '-' . $idNuevo . ' ' .
                'Nombre' . ' ' . $nombreNuevo . ' ' .
                'Tlf' . ' ' . $tlfNuevo . ' ' .
                'Email' . ' ' . $emailNuevo . ' ' .
                'Direccion' . ' ' . $dirNuevo . ' ' . 'en el sistema.',
            'Modificar' => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha modificado el siguiente Proveedor' . ' ' .
                'RIF' . ' ' . $tipoIdViejo . $idProv . ' ' .
                'Nombre' . ' ' . $nombreViejo . ' ' .
                'Tlf' . ' ' . $tlfViejo . ' ' .
                'Email' . ' ' . $emailViejo . ' ' .
                'Direccion' . ' ' . $dirViejo . ' ' .
                'Por los siguientes datos nuevos' . ' ' .
                'RIF' . ' ' . $tipoIdNuevo . '-' . $idNuevo . ' ' .
                'Nombre' . ' ' . $nombreNuevo . ' ' .
                'Tlf' . ' ' . $tlfNuevo . ' ' .
                'Email' . ' ' . $emailNuevo . ' ' .
                'Direccion' . ' ' . $dirNuevo . ' ' . 'en el sistema.',
            'Eliminar'  => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha elimando el siguiente proveedor' . ' ' .
                'RIF' . ' ' . $tipoIdViejo . $idProv . ' ' .
                'Nombre' . ' ' . $nombreViejo . ' ' .
                'Tlf' . ' ' . $tlfViejo . ' ' .
                'Email' . ' ' . $emailViejo . ' ' .
                'Direccion' . ' ' . $dirViejo . ' ' . 'en el sistema.',
            default     => 'El usuario: ' . $usuarioNombre . ' ejecutó la acción ' . $accion . ' en el módulo de proveedores.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => 'Proveedores',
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
            'modulo' => 'Proveedores',
            'permiso' => $accion,
            'rol' => $_SESSION['s_usuario']['id_rol_usuario']
        ]);
        // se llama al metodo del modelo retorna un array con el status y el mensaje
        $resultado = $permiso->manejarAccion('verificar', $permiso_json);
        // Retorna un booleano real según el estado del resultado
        return isset($resultado['status']) && $resultado['status'] === true;
    }

    // funcion para denegar el acceso a un usuario que no tiene permiso para una accion en un modulo
    // =========================================================
    // CATÁLOGOS API-SAFE (app móvil) - respuesta envuelta en array
    // =========================================================
    function responderSelectProveedor($resultado, $msjError = 'No se encontraron datos.') {
        require_once __DIR__ . '/../utils/cors.php';
        $ok = isset($resultado['status']) && $resultado['status'] === true;
        http_response_code(200);
        echo json_encode([[
            'status' => $ok,
            'msj' => $ok ? ($resultado['msj'] ?? 'Datos obtenidos con éxito.') : ($resultado['msj'] ?? $msjError),
            'data' => $ok ? ($resultado['data'] ?? []) : [],
        ]]);
        exit();
    }

    function ObtenerProveedoresSelect() {
        try {
            $modelo = new Proveedor();
            responderSelectProveedor(
                $modelo->manejarAccion('consultar', null),
                'No se pudieron cargar los proveedores.'
            );
        } catch (Exception $e) {
            responderSelectProveedor(['status' => false, 'msj' => 'Error al cargar los proveedores: ' . $e->getMessage()]);
        }
    }

    function denegarAcceso() {
        //muestra un modal de info que dice acceso no permitido
        setError("Error accion no permitida");
        //redirect
        header('Location: index.php?url=403');
        // termina el script
        exit();
    }
?>
