<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Producto;
use App\Natys\Models\Categoria;
use App\Natys\Models\Permiso;
use App\Natys\Models\Bitacora;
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
        case 'obtenerProductos':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerProductos();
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
        case 'toggle_visibilidad':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ToggleVisibilidadEcommerce();
            }
            break;
            //====================================================
            // FUNCIONES PARA LA API REST
            //====================================================
            case 'registrarProducto':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                RegistrarProducto();
            }
            break;
        case 'modificarProducto':
            if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
                ModificarProducto();
            }
            break;
        case 'obtenerProducto':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerProducto();
            }
            break;
        case 'consultarProductos':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ConsultarProductos();
            }
            break;
        case 'obtenerProductosSelect':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerProductosSelect();
            }
            break;
        case 'eliminarProducto':
            if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
                EliminarProducto();
            }
            break;
        default:
            Consultar();
            break;
    }

    // funcion para consultar datos
    function Consultar() {
        // instacia el modelo
        $modelo = new Producto();
        $categoria = new Categoria();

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
                // extrae los datos de los productos
                $productos = $resultado['data'];
                // extrae los datos de las categorias
                $cate = $cat = $categorias = $categoria->manejarAccion('consultar', null)['data'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Consultar', null, null);
                //carga la vista
                require_once 'app/views/productosView.php';
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //carga la vista
                require_once 'app/views/productosView.php';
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
        $modelo = new Producto();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Agregar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $nombre_producto = filter_var($_POST['nombreProducto'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $categoria_producto = filter_var($_POST['nombreCategoria'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $precio_producto = filter_var($_POST['precioProducto'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $stock_producto = filter_var($_POST['stockProducto'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $fecha_registro_producto = filter_var($_POST['fechaRegistroProducto'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $fecha_vencimiento_producto = filter_var($_POST['fechaVencimientoProducto'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $imagen_producto = $_FILES['imagenProducto'] ?? null;

        // Validación de la imagen
        if (isset($_FILES['imagenProducto']) && $_FILES['imagenProducto']['error'] == 0) {
            $imagen = $_FILES['imagenProducto'];

            // Validación del tipo de archivo
            $tipoArchivo = pathinfo($imagen['name'], PATHINFO_EXTENSION);
            $tiposPermitidos = array('jpg', 'jpeg', 'png', 'gif');

            // Verificar el tipo de archivo
            if (!in_array(strtolower($tipoArchivo), $tiposPermitidos)) {
                //manda mensaje de error
                setError("Sólo se permiten archivos de tipo JPG, JPEG, PNG y GIF.");
                //redirec
                header("Location: index.php?url=productos");
                //termina el script
                exit();
            }

        // Subir la imagen al directorio destino
        $directorioSubida = 'assets/img/productos/';

        // Verificar si el directorio de subida existe, si no, crearlo
        if (!empty($imagen['name'])) {
            $nombreArchivo = basename($imagen['name']);
            $rutaSubida = $directorioSubida . $nombreArchivo;

            // Mover el archivo subido al directorio de destino
            if (move_uploaded_file($imagen['tmp_name'], $rutaSubida)) {
                // La imagen se ha subido correctamente
                // Guarda el nombre de la imagen para usarlo en la base de datos
                $imagen_producto = $rutaSubida;
            } else {
                // Error al subir la imagen
                setError("Error al subir la imagen.");
                //redirec
                header("Location: index.php?url=productos");
                //termina el script
                exit();
            }
        }
        }
        else{
            // Si no se sube imagen, deja este campo vacío
            $imagen_producto = '';
        }
        // valida si los campos no estan vacios
        if (empty($nombre_producto) || empty($categoria_producto) || empty($precio_producto) || empty($stock_producto) || empty($fecha_registro_producto) || empty($fecha_vencimiento_producto) || empty($imagen_producto)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=productos');
            //termina el script
            exit();
        }

        // se arma el josn
        $producto_json = json_encode([
            'nombre' => $nombre_producto,
            'categoria' => $categoria_producto,
            'precio' => $precio_producto,
            'stock' => $stock_producto,
            'fecha_registro' => $fecha_registro_producto,
            'fecha_vencimiento' => $fecha_vencimiento_producto,
            'imagen' => $imagen_producto
        ]);
        //print_r($producto_json);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('registrar', $producto_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // llama a la funcion que registra la bitacora
                registrarBitacora('Agregar', null, $producto_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=productos');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }

        //redirect
        header('Location: index.php?url=productos');
        // termina el script
        exit();
    }

    //funcion para modificar datos
    function Modificar() {
        // instacia el modelo
        $modelo = new Producto();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Modificar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida

        // obtiene y sinatiza los valores
        $id = $_POST['idEdit'];
        $nombre_producto = filter_var($_POST['nombreProductoEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $categoria_producto = filter_var($_POST['nombreCategoriaEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $precio_producto = filter_var($_POST['precioProductoEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $stock_producto = filter_var($_POST['stockProductoEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $fecha_registro_producto = filter_var($_POST['fechaRegistroProductoEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
        $fecha_vencimiento_producto = filter_var($_POST['fechaVencimientoProductoEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // imagen actual (se conserva si no se sube una nueva)
        $imagen_producto = $_POST['imagenActualProducto'] ?? '';

        // Si se subió una nueva imagen, se valida y se reemplaza la actual
        if (isset($_FILES['imagenProductoEdit']) && $_FILES['imagenProductoEdit']['error'] == 0) {
            $imagen = $_FILES['imagenProductoEdit'];

            // Validación del tipo de archivo
            $tipoArchivo = pathinfo($imagen['name'], PATHINFO_EXTENSION);
            $tiposPermitidos = array('jpg', 'jpeg', 'png', 'gif');

            // Verificar el tipo de archivo
            if (!in_array(strtolower($tipoArchivo), $tiposPermitidos)) {
                //manda mensaje de error
                setError("Sólo se permiten archivos de tipo JPG, JPEG, PNG y GIF.");
                //redirec
                header("Location: index.php?url=productos");
                //termina el script
                exit();
            }

            // Subir la imagen al directorio destino
            $directorioSubida = 'assets/img/productos/';

            if (!empty($imagen['name'])) {
                $nombreArchivo = basename($imagen['name']);
                $rutaSubida = $directorioSubida . $nombreArchivo;

                // Mover el archivo subido al directorio de destino
                if (move_uploaded_file($imagen['tmp_name'], $rutaSubida)) {
                    // Guarda la nueva ruta para la base de datos
                    $imagen_producto = $rutaSubida;
                } else {
                    // Error al subir la imagen
                    setError("Error al subir la imagen.");
                    //redirec
                    header("Location: index.php?url=productos");
                    //termina el script
                    exit();
                }
            }
        }

        // valida si los campos no estan vacios
        if (empty($nombre_producto) || empty($id) || empty($categoria_producto) || empty($precio_producto) || empty($stock_producto) || empty($fecha_registro_producto) || empty($fecha_vencimiento_producto)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=productos');
            //termina el script
            exit();
        }

        // se arma el josn
        $producto_json = json_encode([
            'id' => $id,
            'nombre' => $nombre_producto,
            'categoria' => $categoria_producto,
            'precio' => $precio_producto,
            'stock' => $stock_producto,
            'fecha_registro' => $fecha_registro_producto,
            'fecha_vencimiento' => $fecha_vencimiento_producto,
            'imagen' => $imagen_producto
        ]);

        // para manejo de errores
        try {

            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('modificar', $producto_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // para la bitacoras
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Modificar', $data_bitacora, $producto_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=productos');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=productos');
        // termina el script
        exit();
    }

    // funcion para alternar la visibilidad de un producto en la ecommerce
    function ToggleVisibilidadEcommerce() {
        // instacia el modelo
        $modelo = new Producto();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Modificar")) {
            // retorna acceso no permitido
            echo json_encode(['status' => false, 'msj' => 'Accion no permitida.']);
            exit();
        }

        // Ejecutar acción permitida
        // obtiene y sanitiza los valores
        $id = (int)($_GET['ID'] ?? $_POST['id'] ?? 0);
        $visibilidad = (int)($_GET['visibilidad'] ?? $_POST['visibilidad'] ?? 0);

        // valida los datos
        if (empty($id) || !in_array($visibilidad, [0, 1], true)) {
            // retorna error
            echo json_encode(['status' => false, 'msj' => 'Datos inválidos.']);
            exit();
        }

        // se arma el josn
        $producto_json = json_encode([
            'id' => $id,
            'visibilidad' => $visibilidad
        ]);

        // para manejo de errores
        try {
            // llama la funcion que maneja las acciones en el modelo
            $resultado = $modelo->manejarAccion('toggle_visibilidad', $producto_json);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // llama a la funcion que registra la bitacora
                registrarBitacora('Modificar', null, ['id' => $id, 'visibilidad' => $visibilidad]);
                // retorna exito
                echo json_encode(['status' => true, 'msj' => $resultado['msj'], 'visibilidad' => $visibilidad]);
                exit();
                }
                else {
                    // retorna error con el msj del modelo
                    echo json_encode(['status' => false, 'msj' => $resultado['msj'] ?? 'Error al actualizar la visibilidad.']);
                    exit();
                }
            }
            catch (\Exception $e) {
                //mensaje del exception de pdo
                error_log('Error al alternar visibilidad...' . $e->getMessage());
                // carga la alerta
                echo json_encode(['status' => false, 'msj' => 'Error en operacion.']);
                exit();
            }
    }

    // function para obtener un dato
    function Obtener() {
        // instacia el modelo
        $modelo = new Producto();
        $id = $_GET['ID'];
        // valida si los campos no estan vacios
        if (empty($id)) {
            // manda mensaje de error
            setError('Todos los campos son requeridos no se puede enviar vacios.');
            //redirec
            header('Location: index.php?url=productos');
            //termina el script
            exit();
        }
        // se arma el josn
        $producto_json = json_encode([
            'id' => $id
        ]);
        $resultado = $modelo->manejarAccion('obtener', $producto_json);
        // se almacena para la vista
        $producto = $resultado['data'];
        // se almacena para la bitacora
        $data_bitacora = $resultado['data_bitacora'];
        // llama a la funcion que registra la bitacora
        registrarBitacora('Obtener', $data_bitacora, $producto_json);
        echo json_encode($producto);
        exit();
    }

    function ObtenerProductos() {
        // instacia el modelo
        $modelo = new Producto();
        // realiza la consulta de todos los productos
        $resultado = $modelo->manejarAccion('consultar', null);
        // se almacena para la vista
        $productos = $resultado['data'];
        // retorna los productos en formato JSON
        echo json_encode($productos);
        // termina el script
        exit();
    }

    // funcion para eliminar un dato
    function Eliminar() {
        // instacia el modelo
        $modelo = new Producto();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Eliminar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // obtiene y sinatiza los valores
        $id_producto = $_GET['ID'];
        // valida si los campos no estan vacios
        if (empty($id_producto)) {
            // manda mensaje de error
            setError('ID vacio.');
            //redirec
            header('Location: index.php?url=productos');
            //termina el script
            exit();
        }

        // se arma el josn
        $producto_json = json_encode([
            'id' => $id_producto
        ]);

        // para manejo de errores
        try {
            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('eliminar', $producto_json);
            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                setSuccess($resultado['msj']);
                // se almacena para la bitacora
                $data_bitacora = $resultado['data_bitacora'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Eliminar', $data_bitacora, $producto_json);
            }
            else {
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //redirect
                header('Location: index.php?url=productos');
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al registrar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
        }
        //redirect
        header('Location: index.php?url=productos');
        // termina el script
        exit();
    }

    //====================================================
    // FUNCIONES PARA LA API REST
    //====================================================

    // ============================================================================
    // Funciones para la App Móvil / API de Productos
    // ============================================================================

    function ConsultarProductos() {
        require_once __DIR__ . '/../utils/cors.php';
        try {
            $modelo = new Producto();
            $categoria = new Categoria();

            $resultado = $modelo->manejarAccion('consultar', null);
            $categorias_res = $categoria->manejarAccion('consultar', null);
            $categorias = $categorias_res['data'] ?? [];

            if (isset($resultado['status']) && $resultado['status'] === true) {
                $productos = $resultado['data'] ?? [];
                registrarBitacora('Consultar Productos desde app', null, null);

                http_response_code(200);
                echo json_encode([
                    "success" => true,
                    "productos" => $productos,
                    "categorias" => $categorias
                ]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudieron consultar los productos.",
                    "productos" => [],
                    "categorias" => $categorias
                ]);
            }
        } catch (\Exception $e) {
            error_log('Error al consultar productos desde app...' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Error interno en el servidor: " . $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para registrar un producto (Soporta Web y App Móvil)
    function RegistrarProducto() {
        require_once __DIR__ . '/../utils/cors.php';
        try {
            $modelo = new Producto();

            // Obtener valores de POST tradicional o de JSON crudo (App Móvil)
            $nombre_producto = filter_var($_POST['nombreProducto'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $categoria_producto = filter_var($_POST['nombreCategoria'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $precio_producto = filter_var($_POST['precioProducto'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $stock_producto = filter_var($_POST['stockProducto'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $fecha_registro_producto = filter_var($_POST['fechaRegistroProducto'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $fecha_vencimiento_producto = filter_var($_POST['fechaVencimientoProducto'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $imagen_base64 = $_POST['imagen_base64'] ?? $_POST['imagen'] ?? null;

            if (empty($nombre_producto)) {
                $json_data = file_get_contents('php://input');
                $data = json_decode($json_data, true);
                if ($data) {
                    // La app envía nombres de campos propios; se normalizan a los que espera el modelo
                    $data['nombre'] = $data['nombre'] ?? $data['nombre_producto'] ?? '';
                    $data['categoria'] = $data['categoria'] ?? $data['id_categoria'] ?? '';
                    $data['precio'] = $data['precio'] ?? $data['precio_venta'] ?? '';
                    $data['fecha_registro'] = $data['fecha_registro'] ?? date('Y-m-d');
                    $data['fecha_vencimiento'] = $data['fecha_vencimiento'] ?? date('Y-m-d', strtotime('+1 year'));

                    $nombre_producto = filter_var($data['nombreProducto'] ?? $data['nombre'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                    $categoria_producto = filter_var($data['nombreCategoria'] ?? $data['categoria'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                    $precio_producto = filter_var($data['precioProducto'] ?? $data['precio'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                    $stock_producto = filter_var($data['stockProducto'] ?? $data['stock'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                    $fecha_registro_producto = filter_var($data['fechaRegistroProducto'] ?? $data['fecha_registro'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                    $fecha_vencimiento_producto = filter_var($data['fechaVencimientoProducto'] ?? $data['fecha_vencimiento'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                    $imagen_base64 = $data['imagen_base64'] ?? $data['imagen'] ?? null;
                }
            }

            $imagen_producto = '';
            $directorioSubida = 'assets/img/productos/';
            if (!file_exists($directorioSubida)) {
                mkdir($directorioSubida, 0777, true);
            }

            // Procesar imagen por archivo tradicional ($_FILES)
            if (isset($_FILES['imagenProducto']) && $_FILES['imagenProducto']['error'] == 0) {
                $imagen = $_FILES['imagenProducto'];
                $tipoArchivo = pathinfo($imagen['name'], PATHINFO_EXTENSION);
                $tiposPermitidos = array('jpg', 'jpeg', 'png', 'gif', 'webp');

                if (!in_array(strtolower($tipoArchivo), $tiposPermitidos)) {
                    http_response_code(400);
                    echo json_encode(["success" => false, "message" => "Sólo se permiten archivos de tipo JPG, JPEG, PNG, GIF y WEBP."]);
                    exit();
                }

                $nombreArchivo = 'prod_' . time() . '_' . basename($imagen['name']);
                $rutaSubida = $directorioSubida . $nombreArchivo;
                if (move_uploaded_file($imagen['tmp_name'], $rutaSubida)) {
                    $imagen_producto = $rutaSubida;
                }
            } 
            // Procesar imagen por Base64 (App Móvil)
            elseif (!empty($imagen_base64)) {
                if (strpos($imagen_base64, 'data:image') === 0) {
                    $partes = explode(',', $imagen_base64);
                    $imagen_base64 = $partes[1] ?? $imagen_base64;
                }
                $binarioImagen = base64_decode($imagen_base64);
                if ($binarioImagen !== false) {
                    $nombreArchivo = 'prod_' . time() . '.png';
                    $rutaSubida = $directorioSubida . $nombreArchivo;
                    if (file_put_contents($rutaSubida, $binarioImagen)) {
                        $imagen_producto = $rutaSubida;
                    }
                }
            }

            if (empty($nombre_producto) || empty($categoria_producto) || empty($precio_producto) || empty($stock_producto) || empty($fecha_registro_producto) || empty($fecha_vencimiento_producto)) {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Todos los campos son requeridos y no se pueden enviar vacíos."]);
                exit();
            }

            $producto_json = json_encode([
                'nombre' => $nombre_producto,
                'categoria' => $categoria_producto,
                'precio' => $precio_producto,
                'stock' => $stock_producto,
                'fecha_registro' => $fecha_registro_producto,
                'fecha_vencimiento' => $fecha_vencimiento_producto,
                'imagen' => $imagen_producto
            ]);

            $resultado = $modelo->manejarAccion('registrar', json_decode($producto_json, true));

            if (isset($resultado['status']) && $resultado['status'] === true) {
                registrarBitacora('Agregar producto desde app', $resultado['data_bitacora'] ?? null, $producto_json);
                http_response_code(200);
                echo json_encode([$resultado]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudo registrar el producto."
                ]);
            }
        } catch (\Exception $e) {
            error_log('Error al registrar producto desde app...' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Error interno en el servidor: " . $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para modificar un producto (Soporta Web y App Móvil)
    function ModificarProducto() {
        require_once __DIR__ . '/../utils/cors.php';
        try {
            $modelo = new Producto();

            $id = $_POST['idEdit'] ?? '';
            $nombre_producto = filter_var($_POST['nombreProductoEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $categoria_producto = filter_var($_POST['nombreCategoriaEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $precio_producto = filter_var($_POST['precioProductoEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $stock_producto = filter_var($_POST['stockProductoEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $fecha_registro_producto = filter_var($_POST['fechaRegistroProductoEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $fecha_vencimiento_producto = filter_var($_POST['fechaVencimientoProductoEdit'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $imagen_producto = $_POST['imagenActualProducto'] ?? '';
            $imagen_base64 = $_POST['imagen_base64'] ?? null;

            if (empty($id)) {
                $json_data = file_get_contents('php://input');
                $data = json_decode($json_data, true);
                if ($data) {
                    // La app envía nombres de campos propios; se normalizan a los que espera el modelo
                    $data['id'] = $data['id'] ?? $data['id_producto'] ?? '';
                    $data['nombre'] = $data['nombre'] ?? $data['nombre_producto'] ?? '';
                    $data['categoria'] = $data['categoria'] ?? $data['id_categoria'] ?? '';
                    $data['precio'] = $data['precio'] ?? $data['precio_venta'] ?? '';
                    $data['fecha_registro'] = $data['fecha_registro'] ?? date('Y-m-d');
                    $data['fecha_vencimiento'] = $data['fecha_vencimiento'] ?? date('Y-m-d', strtotime('+1 year'));

                    $id = $data['id'] ?? $data['idEdit'] ?? '';
                    $nombre_producto = filter_var($data['nombreProductoEdit'] ?? $data['nombre'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                    $categoria_producto = filter_var($data['nombreCategoriaEdit'] ?? $data['categoria'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                    $precio_producto = filter_var($data['precioProductoEdit'] ?? $data['precio'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                    $stock_producto = filter_var($data['stockProductoEdit'] ?? $data['stock'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                    $fecha_registro_producto = filter_var($data['fechaRegistroProductoEdit'] ?? $data['fecha_registro'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                    $fecha_vencimiento_producto = filter_var($data['fechaVencimientoProductoEdit'] ?? $data['fecha_vencimiento'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                    $imagen_producto = $data['imagenActualProducto'] ?? $data['imagen'] ?? '';
                    $imagen_base64 = $data['imagen_base64'] ?? null;
                }
            }

            $directorioSubida = 'assets/img/productos/';
            if (!file_exists($directorioSubida)) {
                mkdir($directorioSubida, 0777, true);
            }

            if (isset($_FILES['imagenProductoEdit']) && $_FILES['imagenProductoEdit']['error'] == 0) {
                $imagen = $_FILES['imagenProductoEdit'];
                $tipoArchivo = pathinfo($imagen['name'], PATHINFO_EXTENSION);
                $tiposPermitidos = array('jpg', 'jpeg', 'png', 'gif', 'webp');

                if (!in_array(strtolower($tipoArchivo), $tiposPermitidos)) {
                    http_response_code(400);
                    echo json_encode(["success" => false, "message" => "Sólo se permiten archivos de tipo JPG, JPEG, PNG, GIF y WEBP."]);
                    exit();
                }

                $nombreArchivo = 'prod_edit_' . time() . '_' . basename($imagen['name']);
                $rutaSubida = $directorioSubida . $nombreArchivo;
                if (move_uploaded_file($imagen['tmp_name'], $rutaSubida)) {
                    $imagen_producto = $rutaSubida;
                }
            } elseif (!empty($imagen_base64)) {
                if (strpos($imagen_base64, 'data:image') === 0) {
                    $partes = explode(',', $imagen_base64);
                    $imagen_base64 = $partes[1] ?? $imagen_base64;
                }
                $binarioImagen = base64_decode($imagen_base64);
                if ($binarioImagen !== false) {
                    $nombreArchivo = 'prod_edit_' . time() . '.png';
                    $rutaSubida = $directorioSubida . $nombreArchivo;
                    if (file_put_contents($rutaSubida, $binarioImagen)) {
                        $imagen_producto = $rutaSubida;
                    }
                }
            }

            if (empty($nombre_producto) || empty($id) || empty($categoria_producto) || empty($precio_producto) || empty($stock_producto) || empty($fecha_registro_producto) || empty($fecha_vencimiento_producto)) {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Todos los campos son requeridos y no se pueden enviar vacíos."]);
                exit();
            }

            $producto_json = json_encode([
                'id' => $id,
                'nombre' => $nombre_producto,
                'categoria' => $categoria_producto,
                'precio' => $precio_producto,
                'stock' => $stock_producto,
                'fecha_registro' => $fecha_registro_producto,
                'fecha_vencimiento' => $fecha_vencimiento_producto,
                'imagen' => $imagen_producto
            ]);

            $resultado = $modelo->manejarAccion('modificar', json_decode($producto_json, true));

            if (isset($resultado['status']) && $resultado['status'] === true) {
                registrarBitacora('Modificar producto desde app', $resultado['data_bitacora'] ?? null, $producto_json);
                http_response_code(200);
                echo json_encode([$resultado]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudo modificar el producto."
                ]);
            }
        } catch (\Exception $e) {
            error_log('Error al modificar producto desde app...' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Error interno en el servidor: " . $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para obtener un producto por ID
    function ObtenerProducto() {
        require_once __DIR__ . '/../utils/cors.php';
        try {
            $modelo = new Producto();
            $id = $_GET['ID'] ?? '';

            $producto_json = json_encode(['id' => $id]);
            $resultado = $modelo->manejarAccion('obtener', json_decode($producto_json, true));

            if (isset($resultado['status']) && $resultado['status'] === true) {
                registrarBitacora('Obtener Producto desde app', $resultado['data_bitacora'] ?? null, $producto_json);
                http_response_code(200);
                echo json_encode([$resultado]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudo obtener el producto."
                ]);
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

    // Función para eliminar un producto
    function EliminarProducto() {
        require_once __DIR__ . '/../utils/cors.php';
        try {
            $modelo = new Producto();
            $id_producto = $_GET['ID'] ?? '';

            $producto_json = json_encode(['id' => $id_producto]);
            $resultado = $modelo->manejarAccion('eliminar', json_decode($producto_json, true));

            if (isset($resultado['status']) && $resultado['status'] === true) {
                registrarBitacora('Eliminar producto desde app', $resultado['data_bitacora'] ?? null, $producto_json);
                http_response_code(200);
                echo json_encode([$resultado]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudo eliminar el producto."
                ]);
            }
        } catch (\Exception $e) {
            error_log('Error al eliminar producto desde app...' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Error interno en el servidor: " . $e->getMessage()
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
        $id      = $datosPrevios['id_producto'] ?? $datosNuevos['id'] ?? '';
        $nombreViejo    = $datosPrevios['nombre_producto'] ?? '';
        $nombreNuevo    = $datosNuevos['nombre'] ?? '';
        $precioViejo    = $datosPrevios['precio_venta'] ?? '';
        $precioNuevo    = $datosNuevos['precio'] ?? '';
        $stockViejo     = $datosPrevios['stock'] ?? '';
        $stockNuevo     = $datosNuevos['stock'] ?? '';
        $fechaRegViejo  = $datosPrevios['fecha_registro'] ?? '';
        $fechaRegNuevo  = $datosNuevos['fecha_registro'] ?? '';
        $fechaVencViejo = $datosPrevios['fecha_vencimiento'] ?? '';
        $fechaVencNuevo = $datosNuevos['fecha_vencimiento'] ?? '';
        $visibilidad    = $datosNuevos['visibilidad'] ?? null;

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Consultar' => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha consultado los datos en dashboard de los productos en el sistema.',
            'Obtener'   => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha obtenido los datos del siguiente producto' . ' ' . 'COD-00' .
                'Codigo del producto' . ' ' . $id . ' ' .
                'Nombre' . ' ' . $nombreViejo . ' ' .
                'Precio' . ' ' . $precioViejo . ' ' .
                'Stock' . ' ' . $stockViejo . ' ' .
                'Fecha Registro' . ' ' . $fechaRegViejo . ' ' .
                'Fecha Vencimiento' . ' ' . $fechaVencViejo . ' ' .
                ' ' . 'en el sistema.',
            'Agregar'   => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha registrado el siguiente producto' . ' ' .
                'Nombre' . ' ' . $nombreNuevo . ' ' .
                'Precio' . ' ' . $precioNuevo . ' ' .
                'Stock' . ' ' . $stockNuevo . ' ' .
                'Fecha Registro' . ' ' . $fechaRegNuevo . ' ' .
                'Fecha vencimiento' . ' ' . $fechaVencNuevo . ' ' . 'en el sistema.',
            'Modificar' => ($visibilidad !== null)
                ? 'El usuario: ' . $usuarioNombre . ' ' .
                    ($visibilidad === 1 ? 'ha habilitado' : 'ha ocultado') . ' el producto COD-' . $id . ' ' .
                    'en la ecommerce del sistema.'
                : 'El usuario: ' . $usuarioNombre . ' ' .
                    'ha modificado el siguiente producto' . ' ' .
                    'Codigo del producto' . ' ' . $id . ' ' .
                    'Nombre' . ' ' . $nombreViejo . ' ' .
                    'Precio' . ' ' . $precioViejo . ' ' .
                    'Stock' . ' ' . $stockViejo . ' ' .
                    'Fecha Registro' . ' ' . $fechaRegViejo . ' ' .
                    'Fecha Vencimiento' . ' ' . $fechaVencViejo . ' ' .
                    'Por los siguientes datos nuevos' . ' ' .
                    'Codigo del producto' . ' ' . $datosNuevos['id'] . ' ' .
                    'Nombre' . ' ' . $nombreNuevo . ' ' .
                    'Precio' . ' ' . $precioNuevo . ' ' .
                    'Stock' . ' ' . $stockNuevo . ' ' .
                    'Fecha Registro' . ' ' . $fechaRegNuevo . ' ' .
                    'Fecha vencimiento' . ' ' . $fechaVencNuevo . ' ' . 'en el sistema.',
            'Eliminar'  => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha eliminado el siguiente producto' . ' ' .
                'Codigo del producto' . ' ' . $id . ' ' .
                'Nombre' . ' ' . $nombreViejo . ' ' .
                'Precio' . ' ' . $precioViejo . ' ' .
                'Stock' . ' ' . $stockViejo . ' ' .
                'Fecha Registro' . ' ' . $fechaRegViejo . ' ' .
                'Fecha Vencimiento' . ' ' . $fechaVencViejo . ' ' .
                ' ' . 'en el sistema.',
            default     => 'El usuario: ' . $usuarioNombre . ' ejecutó la acción ' . $accion . ' en el módulo de productos.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => 'Productos',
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
            'modulo' => 'Productos',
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
    function responderSelectProducto($resultado, $msjError = 'No se encontraron datos.') {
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

    function ObtenerProductosSelect() {
        try {
            $modelo = new Producto();
            responderSelectProducto(
                $modelo->manejarAccion('consultar', null),
                'No se pudieron cargar los productos.'
            );
        } catch (Exception $e) {
            responderSelectProducto(['status' => false, 'msj' => 'Error al cargar los productos: ' . $e->getMessage()]);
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
