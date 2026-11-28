<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Perfil;
use App\Natys\Models\Bitacora;
use DateTime;

date_default_timezone_set('America/Caracas');

// se almacena la action o la peticion http
$action = isset($_GET['action']) ? $_GET['action'] : '';
// manejador de peticiones
switch ($action) {
    case 'ver':
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            Ver_Perfil();
        }
        break;
    case 'modificarImagen':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            modificar_Imagen();
        }
        break;
    case 'eliminarImagen':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            Eliminar_Imagen();
        }
        break;
    case 'cambiarPassword':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            Cambiar_Password();
        }
        break;
    case 'cambiarEmail':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            Cambiar_Email();
        }
        break;
        //============================================================================
        // Funciones para la App Movil
        //============================================================================
    case 'verPerfil':
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            VerPerfil();
        }
        break;
    case 'modificarImagenPerfil':
        if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
            modificarImagenPerfil();
        }
        break;
    case 'eliminarImagenPerfil':
        if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
            EliminarImagenPerfil();
        }
        break;
    case 'cambiarPasswordPerfil':
        if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
            CambiarPasswordPerfil();
        }
        break;
    case 'cambiarEmailPerfil':
        if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
            CambiarEmailPerfil();
        }
        break;
    default:
        Ver_Perfil();
        break;
}

// funcion para ver el perfil del usuario
function Ver_Perfil() {
    // verifica si hay sesion activa
    if (!isset($_SESSION['s_usuario'])) {
        // redirije al login en caso de no estar logeador
        header('Location: index.php?url=autenticator&action=login');
        //termina
        exit;
    }

    // crea el objeto
    $modelo = new Perfil();
    $modelo_cliente = new \App\Natys\Models\Cliente();
    // obtiene l ID del usuario de la sesion
    $id_usuario = $_SESSION['s_usuario']['id_usuario'] ?? 0;
    // se arma  json de usuario
    $usuario_json = json_encode([
        'id' => $id_usuario
    ]);

    try {
        // obtiene los datos del usuario (con info de seguridad)
        $resultado = $modelo->manejarAccion('obtener_usuario', $usuario_json);

        // Ahora validamos de forma segura que $resultado sea un array antes de buscar sus posiciones
        if (is_array($resultado) && isset($resultado['status']) && $resultado['status'] === true) {
            // obtiene el ultimo acceso desde la bitacora
            $ultimo_acceso_crudo = $modelo->manejarAccion('ultimo_acceso', $usuario_json);
            // si es json lo formatea
            $ultimo_acceso_res = is_string($ultimo_acceso_crudo) ? json_decode($ultimo_acceso_crudo, true) : $ultimo_acceso_crudo;
            // Asignamos los datos correspondientes de la respuesta de la bitÃ¡cora
            $ultimo_acceso = $ultimo_acceso_res['data'] ?? 'No registrado';
            // almacena en variables para la vista
            $usuario = $resultado['data'];

            // Priorizar la imagen de la sesiÃ³n si existe (mÃ¡s actualizada)
            if (!empty($_SESSION['s_usuario']['img_usuario'])) {
                // almacena la img
                $usuario['img_usuario'] = $_SESSION['s_usuario']['img_usuario'];
            }

            // Si no hay imagen en la sesiÃ³n ni en lo que llegÃ³ de la BD, usar default
            if (empty($usuario['img_usuario'])) {
                // define img por default
                $usuario['img_usuario'] = 'assets/img/perfiles/default.png';
                $_SESSION['s_usuario']['img_usuario'] = 'assets/img/perfiles/default.png';
            }

            // llama a la funcion que registra la bitacora
            registrarBitacora('Consultar', null, null);

            // Obtener datos del cliente si existe
            $id_cliente_perfil = $_SESSION['s_usuario']['id_cliente'] ?? null;
            $datos_cliente = null;
            if (!empty($id_cliente_perfil)) {
                $res_cliente = $modelo_cliente->manejarAccion('obtener', json_encode([
                    'id' => $id_cliente_perfil
                ]));
                if (!empty($res_cliente['data'])) {
                    $datos_cliente = $res_cliente['data'];
                }
            }

            // Informacion de credito y balance (saldo pendiente) del cliente vinculado
            $credito_info = null;
            if (!empty($datos_cliente)) {
                $saldo = 0.0; $activas = 0; $vencidas = 0; $hoy = date('Y-m-d');
                try {
                    $cuentaModel = new \App\Natys\Models\CuentaCobrar();
                    $resCuentas = $cuentaModel->manejarAccion('consultar', null);
                    if (!empty($resCuentas['data']) && is_array($resCuentas['data'])) {
                        foreach ($resCuentas['data'] as $cc) {
                            if ((string)($cc['id_cliente'] ?? '') === (string)($datos_cliente['id_cliente'] ?? '')) {
                                $sp = (float)($cc['saldo_pendiente'] ?? 0);
                                $saldo += $sp;
                                if ($sp > 0) {
                                    $activas++;
                                    if (($cc['fecha_vencimiento'] ?? '') !== '' && $cc['fecha_vencimiento'] < $hoy) { $vencidas++; }
                                }
                            }
                        }
                    }
                } catch (\Throwable $e) {}
                $credito_info = [
                    'dias_credito'     => (int)($datos_cliente['dias_credito'] ?? 0),
                    'tipo'             => $datos_cliente['nombre_tipo_cliente'] ?? '',
                    'saldo_pendiente'  => $saldo,
                    'cuentas_activas'  => $activas,
                    'cuentas_vencidas' => $vencidas,
                ];
            }

            // carga la vista con datos del usuario de la BD
            require_once 'app/views/mi_perfil.php';
        } else {
            // Si el status fue false o no vino un array, podemos cargar la vista 
            // usando los datos de respaldo que estructuramos en el 'else' de ObtenerUsuario()
            $usuario = $resultado['data'] ?? $_SESSION['s_usuario'];
            $ultimo_acceso = 'No disponible';
            require_once 'app/views/mi_perfil.php';
        }

    } catch (\Exception $e) {
        // mensaje del exception
        error_log('Error al visualizar perfil: ' . $e->getMessage());
        // carga la alerta
        setError('Error en la operacion.');
        // termina el script
        exit();
    }
}

// funcion para modificar la imagen de perfil
function Modificar_Imagen() {
    // Asegurar que la respuesta sea siempre JSON
    header('Content-Type: application/json');
    // valida la session
    if (!isset($_SESSION['s_usuario'])) {
        //retorna msj de error
        echo json_encode(['status' => false, 'msj' => 'Sesion no iniciada']);
        //termina
        return;
    }

    // instancia el modelo
    $modelo = new Perfil();
    // define el id
    $id_usuario = $_SESSION['s_usuario']['id_usuario'];
    // se armael json
    $usuario_json = json_encode([
        'id' => $id_usuario
    ]);

    // verifica si se subio un archivo
    if (!isset($_FILES['img_usuario'])) {
        // retorna msj de error
        echo json_encode(['status' => false, 'msj' => 'No se recibio ninguna imagen']);
        // retorna
        return;
    }

    // almacena img
    $imagen = $_FILES['img_usuario'];

    // Verificar errores de subida
    if ($imagen['error'] !== 0) {
        // define el msj de error
        $error_msg = 'Error al subir archivo: ';
        // por tipo de error define un msj
        switch ($imagen['error']) {
            // encaso de error de tamaÃ±o
            case UPLOAD_ERR_INI_SIZE:
                // define msj
                $error_msg .= 'El archivo excede el tamaÃ±o permitido por PHP';
            // termina
            break;
            // caso de error rn form
            case UPLOAD_ERR_FORM_SIZE:
                // define msj 
                $error_msg .= 'El archivo excede el tamaÃ±o del formulario';
            // termina    
            break;
            // error en subida
            case UPLOAD_ERR_PARTIAL:
                // define el msj
                $error_msg .= 'El archivo se subio parcialmente';
            // termina    
            break;
            // error en archivo
            case UPLOAD_ERR_NO_FILE:
                // define el msj
                $error_msg .= 'No se selecciono ningun archivo';
            // termina    
            break;
            // por defecto
            default:
                // defina el msj
                $error_msg .= 'Codigo de error: ' . $imagen['error'];
            // termina
            break;
        }
        
        // retorna msj de error
        echo json_encode(['status' => false, 'msj' => $error_msg]);
        // retorna
        return;
    }

    // valida el tipo de archivo
    $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    // valida la extencion
    $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    // define extencion
    $extension = strtolower(pathinfo($imagen['name'], PATHINFO_EXTENSION));

    // valida la img
    if (!in_array($imagen['type'], $tipos_permitidos) || !in_array($extension, $extensiones_permitidas)) {
        // retorna msj de error
        echo json_encode(['status' => false, 'msj' => 'Tipo de archivo no permitido. Solo JPG, PNG, GIF o WEBP']);
        // retorna
        return;
    }

    // valida el tamaÃ±o (maximo 2MB)
    if ($imagen['size'] > 2 * 1024 * 1024) {
        // retorna msj de error
        echo json_encode(['status' => false, 'msj' => 'El archivo es demasiado grande. Maximo 2MB']);
        // retorna 
        return;
    }

    // crea el directorio si no existe
    $directorio = 'assets/img/perfiles/';

    // valida el directorio
    if (!file_exists($directorio)) {
        // asegura el directorio
        mkdir($directorio, 0777, true);
    }

    // genera nombre unico
    $nombre_archivo = 'perfil_' . $id_usuario . '_' . time() . '.' . $extension;
    // define ruta completa
    $ruta_destino = $directorio . $nombre_archivo;
    // eliminar imagen anterior si existe y no es la imagen por defecto
    $usuario_actual = $modelo->manejarAccion('obtener_usuario', $usuario_json);
    
    // valida qie img es
    if (!empty($usuario_actual['img_usuario']) && file_exists($usuario_actual['img_usuario']) && $usuario_actual['img_usuario'] != 'assets/img/perfiles/default.png') {
        // eliina la img
        unlink($usuario_actual['img_usuario']);
    }

    // se arma json de img
    $img_json = json_encode([
        'id' => $id_usuario,
        'img' => $ruta_destino
    ]);

    // mueve el archivo
    if (move_uploaded_file($imagen['tmp_name'], $ruta_destino)) {
        // actualiza en la base de datos
        $resultado = $modelo->manejarAccion('modificar_img', $img_json);
        // valida status del resultado
        if ($resultado['status']) {
            // actualiza la sesion
            $_SESSION['s_usuario']['img_usuario'] = $ruta_destino;
            // retorna msj de exito
            echo json_encode(['status' => true, 'msj' => 'Imagen actualizada correctamente', 'imagen' => $ruta_destino]);
            // llama a la funcion que registra la bitacora
            registrarBitacora('modificar img de Perfil', null, $img_json);
        } 
        else {
            // valida si exite la ruta
            if (file_exists($ruta_destino)) {
                // elimina
                unlink($ruta_destino);
            }
            // retorna msj de error
            echo json_encode(['status' => false, 'msj' => 'Error al guardar en base de datos: ' . $resultado['msj']]);
        }
    } 
    else {
        // retorna msj de error
        echo json_encode(['status' => false, 'msj' => 'Error al mover el archivo subido']);
    }
}

// funcion para eliminar la imagen de perfil
function Eliminar_Imagen() {
    // prepara que recibira un json
    header('Content-Type: application/json');
    // vlida la session
    if (!isset($_SESSION['s_usuario'])) {
        // retorna msj de error
        echo json_encode(['status' => false, 'msj' => 'Sesion no iniciada']);
        // return
        return;
    }

    // instancia el modelo
    $modelo = new Perfil();
    // define el id
    $id_usuario = $_SESSION['s_usuario']['id_usuario'];
    // se arma json
    $usuario_json = json_encode([
        'id' => $id_usuario
    ]);

    // obtiene la imagen actual
    $usuario = $modelo->manejarAccion('obtener_usuario', $usuario_json);
    // elimina el archivo fisico si existe y no es la imagen por defecto
    if (!empty($usuario['img_usuario']) && file_exists($usuario['img_usuario']) && $usuario['img_usuario'] != 'assets/img/perfiles/default.png') {
        // elimina img
        unlink($usuario['img_usuario']);
    }

    // actualiza la base de datos
    $resultado = $modelo->manejarAccion('eliminar_img', $usuario_json);
    // valida el status del del resultado
    if ($resultado['status']) {
        // actualiza la sesion
        $_SESSION['s_usuario']['img_usuario'] = 'assets/img/perfiles/default.png';
        // retorna img de error
        echo json_encode(['status' => true, 'msj' => 'Imagen eliminada correctamente']);
        // llama a la funcion que registra la bitacora
        registrarBitacora('Eliminar img de perfil', $usuario, $usuario_json);
    } 
    else {
        // retorna resultado
        echo json_encode($resultado);
    }
}

// funcion para cambiar la contrasena
function Cambiar_Password() {
    // prepra que recibira un json
    header('Content-Type: application/json');
    // vaalidamos la session
    if (!isset($_SESSION['s_usuario'])) {
        // retornamsj de error
        echo json_encode(['status' => false, 'msj' => 'Sesion no iniciada']);
        // retorna
        return;
    }

    // instancia el modelo
    $modelo = new Perfil();
    // define el id
    $id_usuario = $_SESSION['s_usuario']['id_usuario'];

    // obtiene los datos del formulario
    $password_actual = $_POST['password_actual'] ?? '';
    $password_nueva = $_POST['password_nueva'] ?? '';
    $password_confirmar = $_POST['password_confirmar'] ?? '';

    // validaciones que no estem vacios
    if (empty($password_actual) || empty($password_nueva) || empty($password_confirmar)) {
        // retorna msj de error
        echo json_encode(['status' => false, 'msj' => 'Todos los campos son obligatorios']);
        // retorna 
        return;
    }

    // valida que no sean las mismas password
    if ($password_nueva !== $password_confirmar) {
        // retorna msj de error
        echo json_encode(['status' => false, 'msj' => 'Las contrasenas nuevas no coinciden']);
        // retorna
        return;
    }

    // se arma el json
    $usuario_json = json_encode([
        'id' => $id_usuario,
        'password_actual' => $password_actual,
        'password_nueva' => $password_nueva
    ]);

    // valida la contrasena actual
    $resultado = $modelo->manejarAccion('cambiar_password', $usuario_json);
    // llama a la funcion que registra la bitacora
    registrarBitacora('Cambio de clave', null, null);
    // imprime resutaldo
    echo json_encode($resultado);
}

// funcion que cambia el correo del usuario logueado
function Cambiar_Email() {
    // prepara que recibira un json
    header('Content-Type: application/json');
    // valida la session
    if (!isset($_SESSION['s_usuario'])) {
        // retora msj de error
        echo json_encode(['status' => false, 'msj' => 'Sesion no iniciada']);
        // retorna
        return;
    }

    // instancia el modelo
    $modelo = new Perfil();
    // define el id
    $id_usuario = $_SESSION['s_usuario']['id_usuario'];
    // obtiene los datos del formulario
    $email_nuevo     = $_POST['email_nuevo'] ?? '';
    $password_actual = $_POST['password_actual'] ?? '';
    // validaciones que no esten vacios
    if (empty($email_nuevo) || empty($password_actual)) {
        // retorna msj de error
        echo json_encode(['status' => false, 'msj' => 'Todos los campos son obligatorios']);
        // retorna
        return;
    }

    // se arma el json
    $usuario_json = json_encode([
        'id' => $id_usuario,
        'password_actual' => $password_actual,
        'email_nuevo' => $email_nuevo
    ]);

    // realiza el cambio de correo
    $resultado = $modelo->manejarAccion('cambiar_email', $usuario_json);

    // si fue exitoso, actualiza el correo de la sesion
    if (isset($resultado['status']) && $resultado['status'] === true) {
        // actualiza la sesion con el correo nuevo
        $_SESSION['s_usuario']['email_usuario'] = $resultado['email'] ?? $email_nuevo;
        // llama a la funcion que registra la bitacora
        registrarBitacora('Cambio de correo', null, $email_nuevo);
    }
    // imprime resultado
    echo json_encode($resultado);
}

// ============================================================================
    // Funciones para la App Móvil / API de Perfil
    // ============================================================================

    function VerPerfil() {
        require_once __DIR__ . '/../utils/cors.php';

        try {
            $modelo = new Perfil();
            $modelo_cliente = new \App\Natys\Models\Cliente();
            $id = $GLOBALS['usuario_jwt']['id_usuario'] ?? 0;
            $resultado = $modelo->manejarAccion('obtener_usuario', json_encode(['id' => $id]));
            $id_usuario = $resultado['data']['id_usuario'] ?? ($GLOBALS['usuario_jwt']['id_usuario'] ?? 0);
            $usuario_json = json_encode(['id' => $id_usuario]);

            if (is_array($resultado) && isset($resultado['status']) && $resultado['status'] === true) {
                $ultimo_acceso = $resultado['data']['fecha_bitacora'] ?? 'No registrado';
                $usuario = $resultado['data'];

                if (!empty($_SESSION['s_usuario']['img_usuario'])) {
                    $usuario['img_usuario'] = $_SESSION['s_usuario']['img_usuario'];
                }

                if (empty($usuario['img_usuario'])) {
                    $usuario['img_usuario'] = 'assets/img/perfiles/default.png';
                    $_SESSION['s_usuario']['img_usuario'] = 'assets/img/perfiles/default.png';
                }

                registrarBitacora('Consultar Perfil desde app', null, null);

                $id_cliente_perfil = $resultado['data']['id_cliente'] ?? null;
                $datos_cliente = null;
                if (!empty($id_cliente_perfil)) {
                    $res_cliente = $modelo_cliente->manejarAccion('obtener', json_encode(['id' => $id_cliente_perfil]));
                    if (!empty($res_cliente['data'])) {
                        $datos_cliente = $res_cliente['data'];
                    }
                }

                $credito_info = null;
                if (!empty($datos_cliente)) {
                    $saldo = 0.0; $activas = 0; $vencidas = 0; $hoy = date('Y-m-d');
                    try {
                        $cuentaModel = new \App\Natys\Models\CuentaCobrar();
                        $resCuentas = $cuentaModel->manejarAccion('consultar', null);
                        if (!empty($resCuentas['data']) && is_array($resCuentas['data'])) {
                            foreach ($resCuentas['data'] as $cc) {
                                if ((string)($cc['id_cliente'] ?? '') === (string)($datos_cliente['id_cliente'] ?? '')) {
                                    $sp = (float)($cc['saldo_pendiente'] ?? 0);
                                    $saldo += $sp;
                                    if ($sp > 0) {
                                        $activas++;
                                        if (($cc['fecha_vencimiento'] ?? '') !== '' && $cc['fecha_vencimiento'] < $hoy) { $vencidas++; }
                                    }
                                }
                            }
                        }
                    } catch (\Throwable $e) {}
                    $credito_info = [
                        'dias_credito'     => (int)($datos_cliente['dias_credito'] ?? 0),
                        'tipo'             => $datos_cliente['nombre_tipo_cliente'] ?? '',
                        'saldo_pendiente'  => $saldo,
                        'cuentas_activas'  => $activas,
                        'cuentas_vencidas' => $vencidas,
                    ];
                }

                http_response_code(200);
                echo json_encode([
                    "status" => true,
                    "usuario" => $usuario,
                    "ultimo_acceso" => $ultimo_acceso,
                    "credito_info" => $credito_info
                ]);
            } else {
                http_response_code(400);
                echo json_encode([
                    "success" => false,
                    "message" => $resultado['msj'] ?? "No se pudo obtener el perfil."
                ]);
            }
        } catch (\Exception $e) {
            error_log('Error al visualizar perfil desde app: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Error interno en el servidor: " . $e->getMessage()
            ]);
        }
        exit();
    }

    // Función para modificar la imagen de perfil
    function ModificarImagenPerfil() {
        require_once __DIR__ . '/../utils/cors.php';

        $modelo = new Perfil();
        $id_usuario = $_SESSION['s_usuario']['id_usuario'] ?? ($GLOBALS['usuario_jwt']['id_usuario'] ?? 0);
        $usuario_json = json_encode(['id' => $id_usuario]);

        // Soportar tanto archivo tradicional $_FILES como imagen en Base64 (App Móvil)
        $imagen_base64 = $_POST['imagen_base64'] ?? $_POST['img'] ?? null;
        if (!isset($_FILES['img_usuario']) && empty($imagen_base64)) {
            http_response_code(400);
            echo json_encode(['status' => false, 'msj' => 'No se recibió ninguna imagen']);
            exit();
        }

        $directorio = 'assets/img/perfiles/';
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $ruta_destino = '';

        if (isset($_FILES['img_usuario']) && $_FILES['img_usuario']['error'] === 0) {
            $imagen = $_FILES['img_usuario'];
            $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $extensiones_permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $extension = strtolower(pathinfo($imagen['name'], PATHINFO_EXTENSION));

            if (!in_array($imagen['type'], $tipos_permitidos) || !in_array($extension, $extensiones_permitidas)) {
                http_response_code(400);
                echo json_encode(['status' => false, 'msj' => 'Tipo de archivo no permitido. Solo JPG, PNG, GIF o WEBP']);
                exit();
            }

            if ($imagen['size'] > 2 * 1024 * 1024) {
                http_response_code(400);
                echo json_encode(['status' => false, 'msj' => 'El archivo es demasiado grande. Máximo 2MB']);
                exit();
            }

            $nombre_archivo = 'perfil_' . $id_usuario . '_' . time() . '.' . $extension;
            $ruta_destino = $directorio . $nombre_archivo;

            if (!move_uploaded_file($imagen['tmp_name'], $ruta_destino)) {
                http_response_code(500);
                echo json_encode(['status' => false, 'msj' => 'Error al mover el archivo subido']);
                exit();
            }
        } elseif (!empty($imagen_base64)) {
            if (strpos($imagen_base64, 'data:image') === 0) {
                $partes = explode(',', $imagen_base64);
                $imagen_base64 = $partes[1] ?? $imagen_base64;
            }

            $binarioImagen = base64_decode($imagen_base64);
            if ($binarioImagen === false) {
                http_response_code(400);
                echo json_encode(['status' => false, 'msj' => 'Imagen Base64 inválida']);
                exit();
            }

            $nombre_archivo = 'perfil_' . $id_usuario . '_' . time() . '.png';
            $ruta_destino = $directorio . $nombre_archivo;
            if (!file_put_contents($ruta_destino, $binarioImagen)) {
                http_response_code(500);
                echo json_encode(['status' => false, 'msj' => 'Error al guardar la imagen decodificada']);
                exit();
            }
        }

        // Eliminar imagen anterior si existe y no es la por defecto
        $usuario_actual = $modelo->manejarAccion('obtener_usuario', $usuario_json);
        if (!empty($usuario_actual['img_usuario']) && file_exists($usuario_actual['img_usuario']) && $usuario_actual['img_usuario'] != 'assets/img/perfiles/default.png') {
            unlink($usuario_actual['img_usuario']);
        }

        $img_json = json_encode([
            'id' => $id_usuario,
            'img' => $ruta_destino
        ]);

        $resultado = $modelo->manejarAccion('modificar_img', $img_json);
        if (isset($resultado['status']) && $resultado['status'] === true) {
            $_SESSION['s_usuario']['img_usuario'] = $ruta_destino;
            registrarBitacora('Modificar imagen de perfil desde app', null, $img_json);

            http_response_code(200);
            echo json_encode(['status' => true, 'msj' => 'Imagen actualizada correctamente', 'imagen' => $ruta_destino]);
        } else {
            if (file_exists($ruta_destino)) {
                unlink($ruta_destino);
            }
            http_response_code(400);
            echo json_encode(['status' => false, 'msj' => 'Error al guardar en base de datos: ' . ($resultado['msj'] ?? 'Error desconocido')]);
        }
        exit();
    }

    // Función para eliminar la imagen de perfil
    function EliminarImagenPerfil() {
        require_once __DIR__ . '/../utils/cors.php';

        $modelo = new Perfil();
        $id_usuario = $_SESSION['s_usuario']['id_usuario'];
        $usuario_json = json_encode(['id' => $id_usuario]);

        $usuario = $modelo->manejarAccion('obtener_usuario', $usuario_json);
        if (!empty($usuario['img_usuario']) && file_exists($usuario['img_usuario']) && $usuario['img_usuario'] != 'assets/img/perfiles/default.png') {
            unlink($usuario['img_usuario']);
        }

        $resultado = $modelo->manejarAccion('eliminar_img', $usuario_json);
        if (isset($resultado['status']) && $resultado['status'] === true) {
            $_SESSION['s_usuario']['img_usuario'] = 'assets/img/perfiles/default.png';
            registrarBitacora('Eliminar imagen de perfil desde app', is_array($usuario) ? $usuario : null, $usuario_json);

            http_response_code(200);
            echo json_encode(['status' => true, 'msj' => 'Imagen eliminada correctamente']);
        } else {
            http_response_code(400);
            echo json_encode($resultado);
        }
        exit();
    }

    // Función para cambiar la contraseña
    function CambiarPasswordPerfil() {
        require_once __DIR__ . '/../utils/cors.php';

        $modelo = new Perfil();
        $id_usuario = $_SESSION['s_usuario']['id_usuario'];

        $json_data = file_get_contents('php://input');
        $data = json_decode($json_data, true);

        $password_actual = $data['password_actual'] ?? $_POST['password_actual'] ?? '';
        $password_nueva = $data['password_nueva'] ?? $_POST['password_nueva'] ?? '';
        $password_confirmar = $data['password_confirmar'] ?? $_POST['password_confirmar'] ?? '';

        $usuario_json = json_encode([
            'id' => $id_usuario,
            'password_actual' => $password_actual,
            'password_nueva' => $password_nueva
        ]);

        $resultado = $modelo->manejarAccion('cambiar_password', $usuario_json);
        if (isset($resultado['status']) && $resultado['status'] === true) {
            registrarBitacora('Cambio de clave desde app', null, null);
            http_response_code(200);
        } else {
            http_response_code(400);
        }
        echo json_encode($resultado);
        exit();
    }

    // Función que cambia el correo del usuario logueado
    function CambiarEmailPerfil() {
        require_once __DIR__ . '/../utils/cors.php';

        $modelo = new Perfil();
        $id_usuario = $_SESSION['s_usuario']['id_usuario'];

        $json_data = file_get_contents('php://input');
        $data = json_decode($json_data, true);

        $email_nuevo = $data['email_nuevo'] ?? $_POST['email_nuevo'] ?? '';
        $password_actual = $data['password_actual'] ?? $_POST['password_actual'] ?? '';

        $usuario_json = json_encode([
            'id' => $id_usuario,
            'password_actual' => $password_actual,
            'email_nuevo' => $email_nuevo
        ]);

        $resultado = $modelo->manejarAccion('cambiar_email', $usuario_json);

        if (isset($resultado['status']) && $resultado['status'] === true) {
            $_SESSION['s_usuario']['email_usuario'] = $resultado['email'] ?? $email_nuevo;
            registrarBitacora('Cambio de correo desde app', null, $email_nuevo);
            http_response_code(200);
        } else {
            http_response_code(400);
        }
        echo json_encode($resultado);
        exit();
    }

// funcion para registrar la bitacora
function registrarBitacora($accion, $datosPrevios = null, $datosNuevos = null) {
    // instacia el modelo
    $bitacora = new Bitacora();

    // obtiene la fecha actual en formato Y-m-d H:i:s
    $fecha = (new DateTime())->format('Y-m-d H:i:s');
    // Lee de la sesión web o directamente del JWT ya validado por la API
        $usuarioJwt = $GLOBALS['usuario_jwt'] ?? null;
        $usuarioNombre = $_SESSION['s_usuario']['nombre_usuario'] ?? ($usuarioJwt['nombre_usuario'] ?? 'Usuario');
        $idUsuario     = $_SESSION['s_usuario']['id_usuario'] ?? ($usuarioJwt['id_usuario'] ?? 0);

    // ConstrucciÃ³n dinÃ¡mica de la descripciÃ³n segÃºn la acciÃ³n
    $descripcion = match($accion) {
        'Consultar'              => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
            'ha consultado su perfil en el sistema.',
        'modificar img de Perfil' => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
            'ha cambiado su foto de perfil en el sistema.',
        'Eliminar img de perfil'  => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
            'ha eliminado su foto de perfil en el sistema.',
        'Cambio de clave'         => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
            'ha cambiado su contraseÃ±a en el sistema.',
        'Cambio de correo'        => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
            'ha cambiado su correo electronico en el sistema.',
        default                   => 'El usuario: ' . $usuarioNombre . ' ejecutÃ³ la acciÃ³n ' . $accion . ' en el mÃ³dulo de perfil.'
    };

    // Se arma el json para la bitacora
    $bitacora_json = json_encode([
        'id_usuario'  => $idUsuario,
        'modulo'      => 'Perfil',
        'accion'      => $accion,
        'descripcion' => $descripcion,
        'fecha'       => $fecha
    ]);
    // Se llama al mÃ©todo del modelo para registrar la acciÃ³n en la bitÃ¡cora
    $bitacora->manejarAccion('registrar', $bitacora_json);
}
?>