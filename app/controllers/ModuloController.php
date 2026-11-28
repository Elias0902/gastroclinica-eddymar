<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Modulo;
use App\Natys\Models\Permiso;
use App\Natys\Models\Bitacora;
use DateTime;

date_default_timezone_set('America/Caracas');

    // se almacena la action o la peticion http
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
        // instancia el modelo
        $modelo = new Modulo();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Consultar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // para manejo de errores
        try {
            // llama la funcion que maneja las acciones en el modelo
            $resultado = $modelo->manejarAccion('consultar', null);

            // valida si existe el status del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // extra los datos
                $modulos = $resultado['data'];
                // llamaa la funcion que registra la bitacora
                registrarBitacora('Consultar', null, null);
                //carga la vista
                require_once 'app/views/modulosView.php';
                // termina el script
                exit();
            }
            else {
                // variable usada por la vista (evita warnings si no hay datos)
                $modulos = [];
                // usa mensaje dinamico del modelo
                setError($resultado['msj']);
                //carga la vista
                require_once 'app/views/modulosView.php';
                // termina el script
                exit();
            }
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al consultar...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
            //termina el script
            exit();
        }
    }

    //funcion para guardar datos
    function Registrar() {
        // instancia el modelo
        $modelo = new Modulo();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Agregar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
            $nombre_modulo = $_POST['nombreModulo'] ?? '';

            $modulo_json = json_encode([
                'nombre' => $_POST['nombreModulo'] ?? '',
                'descripcion' => $_POST['descripcionModulo'] ?? '',
                'tipoModulo' => $_POST['tipoModulo'] ?? '',
                'ruta' => $_POST['rutaModulo'] ?? '',
                'icono' => $_POST['iconoModulo'] ?? ''
            ]);

                // para manejo de errores
                try {
                    // llama la funcion que maneja las acciones en el modelo
                    $resultado = $modelo->manejarAccion('registrar', $modulo_json);

                    // valida si existe el status del resultado y si es true
                    if (isset($resultado['status']) && $resultado['status'] === true) {
                        // usa mensaje dinamico del modelo
                        setSuccess($resultado['msj']);
                        // llama a la funcion que registra la bitacora
                        registrarBitacora('Registrar', null, $modulo_json);
                    }
                    else {
                        // usa mensaje dinamico del modelo
                        setError($resultado['msj']);
                        //edirect
                        header('Location: index.php?url=modulos');
                    }
                }
                catch (\Exception $e) {
                    //mensaje del exception de pdo
                    error_log('Error al registrar...' . $e->getMessage());
                    // caga la alerta
                    setError('Error en operacion.');
                }

            //redirect
            header('Location: index.php?url=modulos');
            // termina el script
            exit();

    }

    // function para obtener un dato
    function Obtener() {
        // instancia el modelo
        $modelo = new Modulo();
            // para manejo de errores
            try {
            $id = $_GET['ID'] ?? '';
            $modulo_json = json_encode([
                'id' => $id
            ]);
            $resultado = $modelo->manejarAccion('obtener', $modulo_json);
            $modulos = $resultado['data'];
            $data_bitacora = $resultado['data_bitacora'];
            // llama a la funcion que registra la bitacora
            registrarBitacora('Obtener', $data_bitacora, $modulo_json);
            echo json_encode($modulos);
            exit();
        }
        catch (\Exception $e) {
            //mensaje del exception de pdo
            error_log('Error al obtener...' . $e->getMessage());
            // carga la alerta
            setError('Error en operacion.');
            //termina el script
            exit();
        }
    }

    //funcion para modificar datos
    function Modificar() {
        // instancia el modelo
        $modelo = new Modulo();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Modificar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitid
            $id = $_POST['id'];
            $nombre_modulo = $_POST['nombreModulo'] ?? '';

            $modulo_json = json_encode([
                'id' => $id,
                'nombre' => $_POST['nombreModulo'] ?? '',
                'descripcion' => $_POST['descripcionModulo'] ?? '',
                'tipoModulo' => $_POST['tipoModulo'] ?? '',
                'ruta' => $_POST['rutaModulo'] ?? '',
                'icono' => $_POST['iconoModulo'] ?? ''
            ]);

                // para manejo de errores
                try {
                    // llama la funcion que maneja las acciones en el modelo
                    $resultado = $modelo->manejarAccion('modificar', $modulo_json);

                    // valida si existe el status del resultado y si es true
                    if (isset($resultado['status']) && $resultado['status'] === true) {
                        // usa mensaje dinamico del modelo
                        setSuccess($resultado['msj']);
                        //datos para la bitacora
                        $data_bitacora = $resultado['data_bitacora'];
                        // llama a la funcion que registra la bitacora
                        registrarBitacora('Modificar', $data_bitacora, $modulo_json);
                        //redirect
                        header('Location: index.php?url=modulos');
                        // termina el script
                        exit();
                    }
                    else {
                        // usa mensaje dinamico del modelo
                        setError($resultado['msj']);
                        //rediret
                        header('Location: index.php?url=modulos');
                        // termina el script
                        exit();
                    }
                }
                catch (\Exception $e) {
                    //mensaje del exception de pdo
                    error_log('Error al modificar...' . $e->getMessage());
                    // carga la alerta
                    setError('Error en operacion.');
                    // termina el script
                    exit();
                }
            //redirect
            header('Location: index.php?url=modulos');
            // termina el script
            exit();
    }

    // funcion para eliminar un dato
    function Eliminar() {
        // instancia el modelo
        $modelo = new Modulo();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Eliminar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
            $id_modulo = $_GET['ID'] ?? '';
            $modulo_json = json_encode([
                'id' => $id_modulo
            ]);

                // para manejo de errores
                try {
                    // llama la funcion que maneja las acciones en el modelo
                    $resultado = $modelo->manejarAccion('eliminar', $modulo_json);

                    // valida si existe el status del resultado y si es true
                    if (isset($resultado['status']) && $resultado['status'] === true) {
                        // usa mensaje dinamico del modelo
                        setSuccess($resultado['msj']);
                        //datos para bitacoras
                        $data_bitacora = $resultado['data_bitacora'];
                        // llama a la funcion que registra la bitacora
                        registrarBitacora('Eliminar', $data_bitacora, $modulo_json);
                        //redirect
                        header('Location: index.php?url=modulos');
                        // termina el script
                        exit();
                    }
                    else {
                        // usa mensaje dinamico del modelo
                        setError($resultado['msj']);
                        //redirect
                        header('Location: index.php?url=modulos');
                        // termina el script
                        exit();
                    }
                }
                catch (\Exception $e) {
                    //mensaje del exception de pdo
                    error_log('Error al eliminar...' . $e->getMessage());
                    // carga la alerta
                    setError('Error en operacion.');
                }
        //redirect
        header('Location: index.php?url=modulos');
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
        $idModulo     = $datosPrevios['id_modulo'] ?? $datosNuevos['id'] ?? '';
        $idNuevo      = $datosNuevos['id'] ?? '';
        $nombreViejo  = $datosPrevios['nombre_modulo'] ?? '';
        $nombreNuevo  = $datosNuevos['nombre'] ?? '';

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Consultar' => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha consultado los datos de los modulos' . ' ' . 'en el sistema.',
            'Obtener'   => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha obtenido los datos del siguiente modulo' . ' ' . 'MD-00' .
                $idModulo . ' ' . $nombreViejo .
                ' ' . 'en el sistema.',
            'Registrar' => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha registrado el siguiente modulo' . ' ' . $nombreNuevo . ' ' . 'en el sistema.',
            'Modificar' => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha modificado los datos del siguiente modulo' . ' ' . 'MD-00' .
                $idModulo . ' ' . $nombreViejo .
                ' ' . 'por los siguientes datos' . ' ' . 'MD-00' . $idNuevo . ' ' . $nombreNuevo .
                ' ' . 'en el sistema.',
            'Eliminar'  => 'El usuario: ' . $usuarioNombre . ' ' .
                'ha eliminado el siguiente modulo' . ' ' . 'MD-00' . $idModulo . ' ' .
                $nombreViejo . ' ' . 'en el sistema.',
            default     => 'El usuario: ' . $usuarioNombre . ' ejecutó la acción ' . $accion . ' en el módulo de modulos.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => 'Modulos',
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
            'modulo' => 'Modulos',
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
