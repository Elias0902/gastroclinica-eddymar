<?php

namespace App\Natys\Controllers;

use App\Natys\Models\MateriaPrima;
use App\Natys\Models\Proveedor;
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
        case 'obtenerMateriasPrimas':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerMateriasPrimas();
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
        $modelo = new MateriaPrima();
        $proveedor = new Proveedor();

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
                // extrae los datos de las materias primas
                $materiaPrima = $resultado['data'];
                // extrae los datos de los proveedores
                $prov = $proveedores = $proveedor->manejarAccion('consultar', null)['data'];
                $medida = $unidades_medida = $modelo->manejarAccion('obtener_Medidas', null)['data'];
                // llamada la funcion que registra la bitacora
                registrarBitacora('Consultar', null, null);
                //carga la vista
                require_once 'app/views/materiasPrimasView.php';
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //carga la vista
                require_once 'app/views/materiasPrimasView.php';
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
        $modelo = new MateriaPrima();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Agregar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida

        // obtiene y sinatiza los valores
        $nombre_materia_prima = filter_var($_POST['nombreMateriaPrima'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $descripcion_materia_prima = filter_var($_POST['descripcionMateriaPrima'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $stock_materia_prima = filter_var($_POST['stockMateriaPrima'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $proveedor_materia_prima = filter_var($_POST['proveedorMateriaPrima'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $medida_materia_prima = filter_var($_POST['unidadMedida'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // valida si los campos no estan vacios
        if (empty($nombre_materia_prima) || empty($descripcion_materia_prima) || empty($stock_materia_prima) || empty($proveedor_materia_prima) || empty($medida_materia_prima)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=materias');
            //termina el script
            exit();
        }

        // se arma el josn
        $materiaPrima_json = json_encode([
            'nombre' => $nombre_materia_prima,
            'descripcion' => $descripcion_materia_prima,
            'stock' => $stock_materia_prima,
            'proveedor' => $proveedor_materia_prima,
            'medida' => $medida_materia_prima
        ]);
        //print_r($materiaPrima_json);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('registrar', $materiaPrima_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // llama a la funcion que registra la bitacora
                registrarBitacora('Agregar', null, $materiaPrima_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=materias');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=materias');
        // termina el script
        exit();
    }

    //funcion para modificar datos
    function Modificar() {
        // instacia el modelo
        $modelo = new MateriaPrima();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Modificar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $id = $_POST['idEdit'];
        $nombre_materia_prima = filter_var($_POST['nombreMateriaPrimaEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $descripcion_materia_prima = filter_var($_POST['descripcionMateriaPrimaEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $stock_materia_prima = filter_var($_POST['stockMateriaPrimaEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $proveedor_materia_prima = filter_var($_POST['proveedorMateriaPrimaEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $medida_materia_prima = filter_var($_POST['unidadMedidaEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // valida si los campos no estan vacios
        if (empty($nombre_materia_prima) || empty($id) || empty($descripcion_materia_prima) || empty($stock_materia_prima) || empty($proveedor_materia_prima) || empty($medida_materia_prima)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=materias');
            //termina el script
            exit();
        }

        // se arma el josn
        $materiaPrima_json = json_encode([
            'id' => $id,
            'nombre' => $nombre_materia_prima,
            'descripcion' => $descripcion_materia_prima,
            'stock' => $stock_materia_prima,
            'proveedor' => $proveedor_materia_prima,
            'medida' => $medida_materia_prima
        ]);
        //print_r($materiaPrima_json);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('modificar', $materiaPrima_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // se almacena para la bitacora
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Modificar', $data_bitacora, $materiaPrima_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=materias ');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }

        //redirect
        header('Location: index.php?url=materias');
        // termina el script
        exit();
    }

    // function para obtener un dato
    function Obtener() {
        // instacia el modelo
        $modelo = new MateriaPrima();
        $id = $_GET['ID'];

        // valida si los campos no estan vacios
        if (empty($id)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=materias');
            //termina el script
            exit();
        }

        // se arma el josn
        $materiaPrima_json = json_encode([
            'id' => $id
        ]);

            $resultado = $modelo->manejarAccion('obtener', $materiaPrima_json);
            // se almacena para la vista
            $materiaPrima = $resultado['data'];
            // se almacena para la bitacora
            $data_bitacora = $resultado['data_bitacora'];
            // llama a la funcion que registra la bitacora
            registrarBitacora('Obtener', $data_bitacora, $materiaPrima_json);
            echo json_encode($materiaPrima);
            exit();
    }

    function ObtenerMateriasPrimas() {
        // instacia el modelo
        $modelo = new MateriaPrima();
        // realiza la consulta de todos las materias primas
        $resultado = $modelo->manejarAccion('consultar', null);
        // se almacena para la vista
        $materiasPrimas = $resultado['data'];
        // retorna las materias primas en formato JSON
        echo json_encode($materiasPrimas);
        // termina el script
        exit();
    }

    // funcion para eliminar un dato
    function Eliminar() {
        // instacia el modelo
        $modelo = new MateriaPrima();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Eliminar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $id_materia_prima = $_GET['ID'];

        // valida si los campos no estan vacios
        if (empty($id_materia_prima)) {
            // manda mensaje de error
            setError('ID vacio.');
            //redirec
            header('Location: index.php?url=materias');
            //termina el script
            exit();
        }

        // se arma el josn
        $materiaPrima_json = json_encode([
            'id' => $id_materia_prima
        ]);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('eliminar', $materiaPrima_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // se almacena para la bitacora
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Eliminar', $data_bitacora, $materiaPrima_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=materias');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=materias');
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
        $idMPRima     = $datosPrevios['id_materia_prima'] ?? $datosNuevos['id'] ?? '';
        $nombreViejo  = $datosPrevios['nombre_materia_prima'] ?? '';
        $nombreNuevo  = $datosNuevos['nombre'] ?? '';
        $descVieja    = $datosPrevios['descripcion_materia_prima'] ?? '';
        $descNueva    = $datosNuevos['descripcion'] ?? '';
        $stockViejo   = $datosPrevios['stock_actual'] ?? '';
        $stockNuevo   = $datosNuevos['stock'] ?? '';
        $provNuevo    = $datosNuevos['proveedor'] ?? '';

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Consultar' => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha consultado los datos en el dashboard de materia prima en el sistema',
            'Obtener'   => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha obtenido los datos de la siguiente materia primas' . ' ' .
                'Codigo de materia prima' . ' ' . $idMPRima . ' ' .
                'Nombre' . ' ' . $nombreViejo . ' ' .
                'Descripcion' . ' ' . $descVieja . ' ' .
                'Stock' . ' ' . $stockViejo .
                ' ' . 'en el sistema',
            'Agregar'   => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha ragistrado la siguiente materia prima' . ' ' .
                'Nombre' . ' ' . $nombreNuevo . ' ' .
                'Descripcion' . ' ' . $descNueva . ' ' .
                'Stock' . ' ' . $stockNuevo . ' ' .
                'Proveedor' . ' ' . $provNuevo . ' ' . 'en el sistema',
            'Modificar' => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha modificado la siguiente materia prima' . ' ' .
                'Codigo de materia prima' . ' ' . $idMPRima . ' ' .
                'Nombre' . ' ' . $nombreViejo . ' ' .
                'Descripcion' . ' ' . $descVieja . ' ' .
                'Stock' . ' ' . $stockViejo . ' ' .
                'Por los siguientes datos nuevos' . ' ' .
                'Codigo de la materia prima' . ' ' . $datosNuevos['id'] .
                'Nombre' . ' ' . $nombreNuevo . ' ' .
                'Descripcion' . ' ' . $descNueva . ' ' .
                'Stock' . ' ' . $stockNuevo . ' ' .
                'Proveedor' . ' ' . $provNuevo . ' ' . 'en el sistema',
            'Eliminar'  => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha eliminado la siguiente materia prima' . ' ' .
                'Codigo de materia prima' . ' ' . $idMPRima . ' ' .
                'Nombre' . ' ' . $nombreViejo . ' ' .
                'Descripcion' . ' ' . $descVieja . ' ' .
                'Stock' . ' ' . $stockViejo .
                ' ' . 'en el sistema.',
            default     => 'El usuario: ' . $usuarioNombre . ' ejecutó la acción ' . $accion . ' en el módulo de materias primas.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => 'Materias Primas',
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
            'modulo' => 'Materias Prima',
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
