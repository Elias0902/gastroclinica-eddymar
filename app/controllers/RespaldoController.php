<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Backups\RespaldoBinlog;
use App\Natys\Models\Backups\RespaldoAutomatico;
use App\Natys\Models\Respaldo;
use App\Natys\Models\RespaldoCompleto;
use App\Natys\Models\Permiso;
use App\Natys\Models\Bitacora;
use DateTime;

date_default_timezone_set('America/Caracas');

    // se almacena la action o la peticion http 
    //$action = '';
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    // indiferentemente sea la action el switch llama la funcion correspondiente
    switch($action) {
        case 'respaldar_cambios':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                RespaldarCambios();
            }
            break;
        case 'crear_respaldo':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                Crear_respaldo();
            }
            break;
        case 'obtener':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                Obtener();
            }
            break;
        case 'descargar':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                Descargar();
            }
            break;
        case 'descargar_cambios':
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                DescargarCambios();
            }
            break;
        case 'restaurar':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                Restaurar();
            }
            break;
        case 'obtenerPorBD':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerPorBD();
            }
            break;
        case 'programar':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                ProgramarRespaldo();
            }
            break;
        case 'desactivarProgramacion':
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                DesactivarProgramacion();
            }
            break;
        case 'obtenerProgramacion':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerProgramacion();
            }
            break;
        case 'obtenerTablasNegocio':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerTablasNegocio();
            }
            break;
        case 'obtenerTablasSeguridad':
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                ObtenerTablasSeguridad();
            }
            break;
        default:
            Consultar();
            break;
    }

        // funcion para consultar datos
    function Consultar() {
        // instacia el modelo
        $modelo = new Respaldo();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Consultar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

        // Ejecutar acción permitida
        // para manejo de errores
        $respaldos = [];
        $copiasCambios = [];
        $estadoAutomatico = null;
        if (env('NATYS_BINLOG_GENERACION') !== '') {
            try {
                $copiasCambios = RespaldoBinlog::listar();
                if (env('NATYS_BACKUP_USUARIO_ID') !== '') {
                    $estadoAutomatico = RespaldoAutomatico::ultimoEstado();
                }
            } catch (\RuntimeException $e) {
                error_log('Error al listar respaldos de cambios: ' . $e->getMessage());
            }
        }
        try {

            // lla ma la funcion que maneja las acciones en el modelo donde pasa como
            // primer para metro la accion y luego el objeto usuario_json
            $resultado = $modelo->manejarAccion('consultar', null);

            // valida si exixtes el staus del resultado y si es true
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // usa mensaje dinamico del modelo
                //setSuccess($resultado['msj']);
                // extrae los datos
                $respaldos = $resultado['data'];
                // llama a la funcion que registra la bitacora
                registrarBitacora('Consultar', null, null);
                //carga la vista
                require_once 'app/views/respaldosView.php';
                // termina el script
                exit();
            }
            else {
                // usa mensaje dinamico del modelo
                //setError($resultado['msj']);
                //carga la vista
                require_once 'app/views/respaldosView.php';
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

//Función para crear respaldos de base de datos
function DescargarCambios() {
    if (!tienePermiso('Consultar')) {
        denegarAcceso();
        exit();
    }

    $id = $_GET['id'] ?? '';
    $manifiesto = ($_GET['archivo'] ?? '') === 'manifest';
    try {
        [$ruta, $nombre] = RespaldoBinlog::descarga(is_string($id) ? $id : '', $manifiesto);
    } catch (\RuntimeException $e) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['status' => false, 'msj' => 'La copia de cambios no está disponible.']);
        exit();
    }

    if (ob_get_level()) ob_end_clean();
    header('Content-Type: ' . ($manifiesto ? 'application/json' : 'application/sql'));
    header('Content-Disposition: attachment; filename="' . $nombre . '"');
    header('Content-Length: ' . filesize($ruta));
    header('Cache-Control: private, no-store');
    readfile($ruta);
    exit();
}

function RespaldarCambios() {
    if (!tienePermiso('Agregar')) {
        denegarAcceso();
        exit();
    }

    $estrategia = $_POST['estrategia'] ?? '';
    $base = $_POST['base'] ?? '';
    $anterior = $_POST['anterior'] ?? '';
    if (!in_array($estrategia, ['incremental', 'diferencial'], true) || !is_string($base) || !is_string($anterior)) {
        setError('Selecciona una estrategia y un respaldo completo válidos.');
    } else {
        $resultado = (new Respaldo())->manejarAccion('respaldar_cambios', [
            'estrategia' => $estrategia,
            'base' => $base,
            'anterior' => $estrategia === 'incremental' && $anterior !== '' ? $anterior : null,
        ]);
        if ($resultado['status']) {
            $manifiesto = $resultado['manifiesto'];
            setSuccess('Respaldo ' . $estrategia . ' creado. ID: ' . $manifiesto['id']);
            registrarBitacora('Crear Respaldo', null, [
                'tipo_respaldo' => $estrategia,
                'base_datos' => 'ambas',
                'formato' => 'sql',
                'archivo' => $manifiesto['archivo'],
            ]);
        } else {
            setError($resultado['msj']);
        }
    }
    header('Location: index.php?url=respaldos');
    exit();
}

function Crear_Respaldo() {
    // Instancia los modelos
    $modelo = new Respaldo();

    // llama y valida el permiso de la accion a realizar
    if (!tienePermiso("Agregar")) {
        denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
        exit();// termina el script
    }

    // Almacena la fecha
    $fecha = (new DateTime())->format('Y-m-d H:i:s');

    try {

            // Obtener y sanitizar los datos del formulario
            $base_datos = filter_var($_POST['base_datos'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $tipo_respaldo = filter_var($_POST['tipo_respaldo'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $formato = filter_var($_POST['formato'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
            $respaldar_todas = isset($_POST['respaldar_todas']) ? true : false;
            
            // Obtener tablas seleccionadas (para respaldo parcial)
            $tablas_seleccionadas = $_POST['tablas'] ?? [];

            // valida el arry de tablas
            if (!is_array($tablas_seleccionadas)) {
                // inicializa var
                $tablas_seleccionadas = [];
            }
            
            // Sanitizar cada tabla
            $tablas_seleccionadas = array_map(function($tabla) {

                // retorna tablas sanitizadas
                return filter_var($tabla, FILTER_SANITIZE_SPECIAL_CHARS);
            }, $tablas_seleccionadas);
            
            // Validar campos obligatorios
            if (empty($base_datos)) {
                // retorna msj de error
                setError('Debe seleccionar una base de datos.');
                // redirige
                header('Location: index.php?url=respaldos');
                // termina
                exit();
            }
            
            // valida el tipo de respaldo
            if (empty($tipo_respaldo)) {
                // retorna msj de error
                setError('Debe seleccionar el tipo de respaldo.');
                // redirije
                header('Location: index.php?url=respaldos');
                // termina
                exit();
            }
            

            // valida formato
            if (empty($formato)) {
                // retorna msj de error
                setError('Debe seleccionar el formato de respaldo.');
                // redirije
                header('Location: index.php?url=respaldos');
                // termina
                exit();
            }
            
            // Validar que haya tablas seleccionadas en respaldo parcial
            if ($tipo_respaldo === 'parcial' && empty($tablas_seleccionadas)) {
                // retorna msj de error
                setError('Debe seleccionar al menos una tabla para el respaldo parcial.');
                // redirije
                header('Location: index.php?url=respaldos');
                // termina
                exit();
            }
            
            // Armar JSON con los datos del respaldo
            $respaldo_json = json_encode([
                'base_datos' => $base_datos,
                'tipo_respaldo' => $tipo_respaldo,
                'formato' => $formato,
                'respaldar_todas' => $respaldar_todas,
                'tablas' => $tablas_seleccionadas,
                'usuario_id' => $_SESSION['s_usuario']['id_usuario'],
                'usuario_nombre' => $_SESSION['s_usuario']['nombre_usuario'],
                'fecha_solicitud' => $fecha
            ]);
            //print_r($respaldo_json);
            
            // Llamar a la función del modelo para crear el respaldo
            $resultado = $modelo->manejarAccion('crear_respaldo', $respaldo_json);
            
            // Verificar resultado
            if (isset($resultado['status']) && $resultado['status'] === true) {
                // Mensaje de éxito
                setSuccess($resultado['msj']);
                // llama a la funcion que registra la bitacora
                registrarBitacora('Crear Respaldo', null, [
                    'tipo_respaldo' => $tipo_respaldo,
                    'base_datos'    => $base_datos,
                    'formato'       => $formato,
                    'archivo'       => $resultado['archivo'] ?? 'desconocido'
                ]);

                }
                else {
                    // Mensaje de error del modelo
                    setError($resultado['msj']);
            }

    } catch (\Exception $e) {
            // Error de excepción
            error_log('Error al crear respaldo: ' . $e->getMessage());
            setError('Error en la operación: ' . $e->getMessage());
    }

    // Redireccionar
    header('Location: index.php?url=respaldos');
    // termina
    exit();
}

    // function para obtener un dato
    function ObtenerTablasNegocio() {
        // instacia el modelo
        $modelo = new Respaldo();
            // captura los datos
            $resultado = $modelo->manejarAccion('obtenerTablasNegocio', null);
            // se almacena para la vista
            $tablaNegocio = $resultado['data'];
            // llama a la funcion que registra la bitacora
            registrarBitacora('Obtener Tablas Negocios', null, null);
            echo json_encode($tablaNegocio);
            exit();
    }

    // funcion para descargar un archivo de respaldo
    function Descargar() {
        // instancia el modelo
        $modelo = new Respaldo();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Consultar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

            // obtiene y sanitiza el id
            $id = filter_var($_GET['id'] ?? '', FILTER_SANITIZE_NUMBER_INT);

            // valida el id
            if (empty($id)) {
                http_response_code(400);
                echo json_encode(['status' => false, 'msj' => 'ID invalido.']);
                exit();
            }

            // busca el respaldo en la bd
            $respaldo_json = json_encode(['id_respaldo' => $id]);
            $resultado = $modelo->manejarAccion('obtener_descarga', $respaldo_json);

            if (isset($resultado['status']) && $resultado['status'] === true) {

                $respaldo = $resultado['data'];
                $ruta_relativa = $respaldo['ruta_almacenamiento'];
                $manifiesto = ($_GET['archivo'] ?? '') === 'manifest';
                $contenido = null;
                $nombre = null;
                try {
                    if (!empty($respaldo['respaldo_uid'])) {
                        $ruta_absoluta = RespaldoCompleto::resolverArchivo($ruta_relativa, $respaldo['respaldo_uid'], $manifiesto);
                        $nombre = RespaldoCompleto::nombreDescarga($respaldo);
                        if ($manifiesto) {
                            $contenido = RespaldoCompleto::manifiestoParaDescarga($ruta_absoluta, $respaldo);
                            $nombre = pathinfo($nombre, PATHINFO_FILENAME) . '.manifest.json';
                        }
                    } else {
                        $ruta_absoluta = $manifiesto ? null : Respaldo::resolverExportacion($ruta_relativa);
                    }
                } catch (\RuntimeException | \JsonException $e) {
                    error_log('Error al localizar respaldo: ' . $e->getMessage());
                    $ruta_absoluta = null;
                }

                // valida que el archivo exista
                if ($ruta_absoluta === null) {
                    // si viene de fetch (JS), retorna json
                    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                        http_response_code(404);
                        header('Content-Type: application/json');
                        echo json_encode(['status' => false, 'msj' => 'El archivo del respaldo no existe en el servidor. Crea un nuevo respaldo.']);
                        exit();
                    }
                    // si viene de window.location (navegacion directa), retorna json para que el JS lo capture
                    http_response_code(404);
                    header('Content-Type: application/json');
                    echo json_encode(['status' => false, 'msj' => 'El archivo del respaldo no existe en el servidor. Crea un nuevo respaldo.']);
                    exit();
                }

                // nombre del archivo para la descarga
                $nombre ??= basename($ruta_absoluta);

                // detecta el content-type segun la extension
                $extension = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
                $tipos_mime = [
                    'sql' => 'application/sql',
                    'csv' => 'text/csv',
                    'json' => 'application/json',
                    'xml' => 'application/xml',
                    'zip' => 'application/zip',
                ];
                $mime = $tipos_mime[$extension] ?? 'application/octet-stream';

                // limpia cualquier output previo
                if (ob_get_level()) ob_end_clean();

                // envia headers para forzar descarga y abrir dialogo "Guardar como"
                header('Content-Type: ' . $mime);
                header('Content-Disposition: attachment; filename="' . $nombre . '"');
                header('Content-Length: ' . ($contenido === null ? filesize($ruta_absoluta) : strlen($contenido)));
                header('Cache-Control: private, no-store');
                header('Expires: 0');

                // lee y envia el archivo
                if ($contenido === null) {
                    readfile($ruta_absoluta);
                } else {
                    echo $contenido;
                }
                exit();
            }

            http_response_code(404);
            echo json_encode(['status' => false, 'msj' => 'Respaldo no encontrado.']);
            exit();
}

        // function para obtener un dato
    function ObtenerTablasSeguridad() {
        // instacia el modelo
        $modelo = new Respaldo();
            // captura los datos
            $resultado = $modelo->manejarAccion('obtenerTablasSeguridad', null);
            // se almacena para la vista
            $tablaSeguridad = $resultado['data'];
            // llama a la funcion que registra la bitacora
            registrarBitacora('Obtener Tablas Negocios', null, null);
            echo json_encode($tablaSeguridad);
            exit();
    }

    // funcion para obtener respaldos filtrados por base de datos
    function ObtenerPorBD() {
        // instancia el modelo
        $modelo = new Respaldo();
        // obtiene y sanitiza el parametro
        $base_datos = filter_var($_GET['base_datos'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

        // valida
        if (empty($base_datos) || !in_array($base_datos, ['negocio', 'seguridad'])) {
            echo json_encode(['status' => false, 'msj' => 'base_datos invalida.']);
            exit();
        }

        // arma el json
        $json = json_encode(['tipo_bd' => $base_datos]);
        // llama al modelo
        $resultado = $modelo->manejarAccion('obtener_por_bd', $json);
        // retorna resultado
        echo json_encode($resultado);
        exit();
    }

    // funcion para restaurar una base de datos desde un respaldo
    function Restaurar() {
        // instancia los modelos
        $modelo = new Respaldo();

        // almacena la fecha
        $fecha = (new DateTime())->format('Y-m-d H:i:s');

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Agregar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

            try {
                $base_datos  = filter_var($_POST['base_datos'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                $modo        = filter_var($_POST['modo_restaurar'] ?? 'guardado', FILTER_SANITIZE_SPECIAL_CHARS);

                if (empty($base_datos)) {
                    setError('Debe seleccionar la base de datos.');
                    header('Location: index.php?url=respaldos');
                    exit();
                }

                // ---- MODO: archivo subido desde PC ----
                if ($modo === 'archivo') {

                    // valida que se haya subido un archivo
                    if (empty($_FILES['archivo_sql']['tmp_name']) || $_FILES['archivo_sql']['error'] !== UPLOAD_ERR_OK) {
                        setError('No se recibió ningún archivo SQL.');
                        header('Location: index.php?url=respaldos');
                        exit();
                    }

                    $nombre_original = $_FILES['archivo_sql']['name'];
                    $extension       = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));

                    // valida extension
                    if ($extension !== 'sql') {
                        setError('Solo se permiten archivos con extensión .sql');
                        header('Location: index.php?url=respaldos');
                        exit();
                    }

                    // mueve a carpeta temporal del proyecto
                    $raiz     = realpath(__DIR__ . '/../../');
                    $tmp_dir  = $raiz . DIRECTORY_SEPARATOR . 'bd' . DIRECTORY_SEPARATOR . 'tmp_restore';
                    if (!is_dir($tmp_dir)) mkdir($tmp_dir, 0755, true);

                    $tmp_ruta = $tmp_dir . DIRECTORY_SEPARATOR . 'restore_' . time() . '.sql';
                    move_uploaded_file($_FILES['archivo_sql']['tmp_name'], $tmp_ruta);

                    $restaurar_json = json_encode([
                        'base_datos'   => $base_datos,
                        'ruta_archivo' => $tmp_ruta
                    ]);

                    $resultado = $modelo->manejarAccion('restaurar_archivo', $restaurar_json);

                    // elimina el archivo temporal
                    if (file_exists($tmp_ruta)) unlink($tmp_ruta);

                    $etiqueta_origen = 'Archivo: ' . htmlspecialchars($nombre_original);

                } else {
                    // ---- MODO: respaldo guardado ----
                    $id_respaldo = filter_var($_POST['id_respaldo'] ?? '', FILTER_SANITIZE_NUMBER_INT);

                    if (empty($id_respaldo)) {
                        setError('Seleccione un respaldo de la lista.');
                        header('Location: index.php?url=respaldos');
                        exit();
                    }

                    $restaurar_json = json_encode([
                        'id_respaldo' => $id_respaldo,
                        'base_datos'  => $base_datos
                    ]);

                    $resultado = $modelo->manejarAccion('restaurar', $restaurar_json);
                    $etiqueta_origen = 'Respaldo #' . $id_respaldo;
                }

                // verifica resultado
                if (isset($resultado['status']) && $resultado['status'] === true) {

                    setSuccess($resultado['msj']);

                    // guarda resumen de restauracion para mostrarlo en la vista
                    $_SESSION['restore_summary'] = [
                        'id_respaldo'      => $etiqueta_origen,
                        'base_datos'       => $base_datos,
                        'tablas'           => $resultado['tablas']           ?? [],
                        'diff'             => $resultado['diff']             ?? [],
                        'total_sentencias' => $resultado['total_sentencias'] ?? 0,
                        'usuario'          => $_SESSION['s_usuario']['nombre_usuario'],
                        'fecha'            => $fecha
                    ];

                    // llama a la funcion que registra la bitacora
                    registrarBitacora('Restaurar', null, [
                        'etiqueta_origen' => $etiqueta_origen,
                        'base_datos'      => $base_datos
                    ]);

                } else {
                    setError($resultado['msj']);
                }

            } catch (\Exception $e) {

                error_log('Error al restaurar: ' . $e->getMessage());
                setError('Error en la operacion: ' . $e->getMessage());
            }

            // redirecciona
            header('Location: index.php?url=respaldos');
            exit();
    }

    // guarda la programacion automatica
    function ProgramarRespaldo() {
        $modelo  = new Respaldo();

        // llama y valida el permiso de la accion a realizar
        if (!tienePermiso("Agregar")) {
            denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
            exit();// termina el script
        }

            try {
                $frecuencia = filter_var($_POST['frecuencia'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                $base_datos = filter_var($_POST['base_datos'] ?? 'ambas', FILTER_SANITIZE_SPECIAL_CHARS);
                $formato    = filter_var($_POST['formato']    ?? 'sql',   FILTER_SANITIZE_SPECIAL_CHARS);

                if (empty($frecuencia)) {
                    setError('Seleccione una frecuencia.');
                    header('Location: index.php?url=respaldos');
                    exit();
                }

                $json = json_encode([
                    'frecuencia'  => $frecuencia,
                    'base_datos'  => $base_datos,
                    'formato'     => $formato,
                    'id_usuario'  => $_SESSION['s_usuario']['id_usuario']
                ]);

                $resultado = $modelo->manejarAccion('programar_respaldo', $json);

                if (isset($resultado['status']) && $resultado['status'] === true) {
                    setSuccess('Respaldo automático programado. Próxima ejecución: ' . $resultado['proxima']);
                    // llama a la funcion que registra la bitacora
                    registrarBitacora('Programar Respaldo', null, [
                        'frecuencia' => $frecuencia,
                        'base_datos' => $base_datos
                    ]);
                } else {
                    setError($resultado['msj']);
                }
            } catch (\Exception $e) {
                setError('Error: ' . $e->getMessage());
            }
            header('Location: index.php?url=respaldos');
            exit();
    }

    // desactiva la programacion activa
    function DesactivarProgramacion() {
        if (!tienePermiso('Agregar')) {
            denegarAcceso();
            exit();
        }
        $modelo = new Respaldo();
        $resultado = $modelo->manejarAccion('desactivar_programacion', null);
        if (isset($resultado['status']) && $resultado['status'] === true) {
            setSuccess('Programación automática desactivada.');
        } else {
            setError($resultado['msj'] ?? 'Error al desactivar.');
        }
        header('Location: index.php?url=respaldos');
        exit();
    }

    // devuelve la programacion activa como JSON
    function ObtenerProgramacion() {
        if (!tienePermiso('Consultar')) {
            denegarAcceso();
            exit();
        }
        $modelo    = new Respaldo();
        $resultado = $modelo->manejarAccion('obtener_programacion', null);
        header('Content-Type: application/json');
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
        $tipoRespaldo    = $datosNuevos['tipo_respaldo']    ?? '';
        $baseDatos       = $datosNuevos['base_datos']       ?? '';
        $formato         = $datosNuevos['formato']         ?? '';
        $archivo         = $datosNuevos['archivo']         ?? 'desconocido';
        $frecuencia      = $datosNuevos['frecuencia']      ?? '';
        $etiquetaOrigen  = $datosNuevos['etiqueta_origen'] ?? '';

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Consultar' => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
                'ha consultado los datos en dashboard de los Respaldos' . ' ' . 'CT-00' . 'en el sistema.',
            'Crear Respaldo' => 'El usuario: ' . $usuarioNombre .
                ' ha creado un respaldo ' . $tipoRespaldo .
                ' de la base de datos ' . $baseDatos .
                ' en formato ' . strtoupper($formato) .
                '. Archivo: ' . $archivo,
            'Obtener Tablas Negocios' => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
                'ha obtenido los datos las tablas de las base de datos del negocio'  .
                ' ' . 'en el sistema.',
            'Restaurar' => 'El usuario: ' . $usuarioNombre .
                ' restauro ' . $etiquetaOrigen .
                ' en la base de datos ' . $baseDatos . '.',
            'Programar Respaldo' => 'El usuario ' . $usuarioNombre .
                ' programó respaldo ' . $frecuencia . ' de ' . $baseDatos . '.',
            default     => 'El usuario: ' . $usuarioNombre . ' ' . 'ejecutó la acción ' . $accion . ' en el módulo de respaldos.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => 'Respaldos',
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
            'modulo' => 'Respaldos',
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
