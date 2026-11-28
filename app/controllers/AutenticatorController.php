<?php

// llama a los modelos necesarios
namespace App\Natys\Controllers;

use App\Natys\Models\Autenticator;
use App\Natys\Models\Bitacora;
use App\Natys\Models\TipoCliente;
use App\Natys\Models\Cliente;
use App\Natys\Models\Usuario;
use App\Natys\Models\Permiso;

use PDO;
use PDOException;
use Throwable;

use DateTime;

// llama a la configuración
require_once __DIR__ . '/../../config/config.php';
// llama a las funciones de alerta
require_once __DIR__ . '/../../components/utils.php';
// establece la zona horaria
date_default_timezone_set('America/Caracas');

// Iniciar sesión siempre al principio
if (session_status() === PHP_SESSION_NONE) session_start();

$action = $_GET['action'] ?? '';
switch ($action) {
    // ── ACTIVACIÓN DE CUENTA ─────────────────────────────────────────────────
    case 'confirmar_email':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') 
            // llama la funcion de confirmar email
            Confirmar_Email();
        break;
    case 'pendiente_verificacion':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') 
        // llama la funcion de pendiente de verificacion
        Pendiente_Verificacion_View(); 
        break;
    case 'reenviar_verificacion':
        if ($_SERVER['REQUEST_METHOD'] === 'POST')
            // llama la funcion de reenviar verificacion
            Reenviar_Verificacion();
        break;
    // ── RECUPERAR CONTRASEÑA ──────────────────────────────────────────────────
    case 'recuperar':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') 
        // llama la funcion de pendiente de verificacion
        Recuperar_Views();   
        break;
    case 'recuperar_usuario':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            Enviar_Email_Recuperacion();
        break;
    case 'verificar':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') 
        // llama la funcion de pendiente de verificacion
        Verificar_Views();
        break;
    case 'cambiar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            Cambiar_Password();
        break;
    // ── SESIÓN / PERFIL ───────────────────────────────────────────────────────
    case 'ingresar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') 
        // llama la funcion iniciar sesion
        Iniciar_Sesion();   
        break;
    case 'ingresarApi':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') 
        // llama la funcion iniciar sesion
        Iniciar_SesionApi();   
        break;
    case 'captcha_math_refresh':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') 
        // refresca el captcha matemático por AJAX
        Captcha_Math_Refresh(); 
        break;
    case 'registrar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') 
        // llama la funcion iniciar sesion
        Registrar();   
        break;
    case 'cerrar':
        // llama la funcion cerrar sesion
        Cerrar_Session();
        break;
    // Inicio de sesión con Google pausado durante la adaptación clínica.
    // ── SIMULACIÓN DE ROLES ─────────────────────
    case 'simular_rol':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            // llama funcion de simular rol
            Simular_Rol();  
        break;
    case 'restaurar_rol':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            // llama funcion de restaurar rol
            Restaurar_Rol();
    break;
    case 'verificar_sesion':
        VerificarSesion();
        break;
    default:
        // carga la vista del login por defecto
        Login_Views();
    break;
}

// ─── FUNCIONES ────────────────────────────────────────────────────────────────
function deriveUsernameFromEmail($email) {
    $local = strtolower(trim(explode('@', $email)[0] ?? ''));
    $username = preg_replace('/[^a-zA-Z0-9_]/', '_', $local);
    $username = trim($username, '_');
    $base     = substr($username, 0, 20);
    return $base !== '' ? '@' . $base : '';
}

// VISTAS===============================================
// Vista unificada: login + registro + recuperar
function Login_Views() {

    if (session_status() === PHP_SESSION_NONE) session_start();
    // Captcha del login pausado durante la adaptación clínica.
    $captchaMath = null;

    // Si hay un modal de bienvenida pendiente (login exitoso), se muestra en el
    // login ANTES de redirigir al panel del usuario.
    if (!empty($_SESSION['login_welcome'])) {
        // almacena los datos del welcome
        $welcomeData = $_SESSION['login_welcome'];
        // limpia el flag
        unset($_SESSION['login_welcome']);

        // carga los tipos de cliente del select de registro
        $tipoClienteModelo = new TipoCliente();
        $tiposClientes = $tipoClienteModelo->manejarAccion('consultar', null)['data'] ?? [];

        // carga la vista con el modal de bienvenida
        require_once 'app/views/login.php';
        // termina
        exit();
    }

    // Si el usuario YA tiene sesión activa y llega al login (p. ej. al darle
    // "adelante" en el navegador), se le reenvía a su panel en lugar de
    // mostrarle la pantalla de login cacheada.
    if (isset($_SESSION['s_usuario'])) {
        $rol = strtolower(trim($_SESSION['s_usuario']['rol_usuario'] ?? ''));
        if (strpos($rol, 'repartidor') !== false) {
            header('Location: index.php?url=entregas');
        } elseif ($rol === 'usuario' || strpos($rol, 'cliente') !== false) {
            header('Location: index.php?url=ecommerce');
        } else {
            header('Location: index.php?url=dashboard');
        }
        exit();
    }

    $tipoClienteModelo = new TipoCliente();
    $tiposClientes = $tipoClienteModelo->manejarAccion('consultar', null)['data'] ?? [];

    // lama la vista
    require_once 'app/views/login.php';
}

// Vista unificada: login + registro + recuperar
function Recuperar_Views() {
    // lama la vista
    require_once 'app/views/recuperar.php';
}

// Vista unificada: login + registro + recuperar
function Verificar_Views() {
    // lama la vista
    require_once 'app/views/verificar.php';
}

//FUNCIONES DE AUTENTICACIÓN ===========================================================

// Registrar nuevo usuario (siempre como Cliente, rol 3)
function Registrar() {

    // Instancia los modelos
    $modelo   = new Autenticator();
    $clienteModelo = new Cliente();
    $usuarioModelo = new Usuario();

    // Datos del usuario (Paso 1)
    $email    = filter_var($_POST['email']    ?? '', FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $username = filter_var($_POST['usernameRegister'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

    // Datos del cliente (Paso 2)
    $rif_numero      = filter_var($_POST['rifCliente']       ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $nombre_cliente  = filter_var($_POST['nombreCliente']    ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $tipo_id         = filter_var($_POST['tipo_id']          ?? 'V', FILTER_SANITIZE_SPECIAL_CHARS);
    $tipo_cliente    = filter_var($_POST['tipoCliente']       ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $tlf_cliente     = filter_var($_POST['tlfCliente']        ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $direccion_cli   = filter_var($_POST['direccionCliente']  ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $sector_cli   = filter_var($_POST['sector']  ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

    // Validar CAPTCHA
    if (empty($_POST['captcha_check_reg'])) {
        setError('Verifica que no eres un robot.');
        header('Location: index.php?url=autenticator&action=register');
        exit();
    }

    // Valida datos obligatorios del usuario
    if (empty($email) || empty($password) || empty($username) || strlen($username) < 3) {
        // retorna msj de error
        setError('Correo y contraseña requeridos; el usuario se genera desde el correo.');
        // redirige
        header('Location: index.php?url=autenticator&action=register');
        // termina
        exit();
    }

    // Valida datos obligatorios del cliente
    if (empty($rif_numero) || empty($nombre_cliente) || empty($sector_cli) || empty($tlf_cliente) || empty($direccion_cli)) {
        // retorna msj de error
        setError('Todos los datos del cliente son obligatorios (RIF, nombre, teléfono, dirección).');
        // redirige
        header('Location: index.php?url=autenticator&action=register');
        // termina
        exit();
    }

    // se arma json de usuario
    $usuario_json = json_encode([
        'username' => $username,
        'email'    => $email,
        'password' => $password,
        'rol'      => 3  // siempre cliente en registro público
    ]);
    //print_r($usuario_json); // para debug

    try {
        // ── PASO 1: Registrar usuario en BD de seguridad ─────────────────────
        $resultado = $modelo->manejarAccion('registrar', $usuario_json);

        // valida el status de del resultado
        if (!$resultado['status']) {
            // retorna msj de error 
            setError($resultado['msj'] ?? 'Error al registrar usuario.');
            // redirige
            header('Location: index.php?url=autenticator&action=register');
            // termina
            exit();
        }

        // Almacena email en sesión para verificación
        if (session_status() === PHP_SESSION_NONE) session_start();
        // almacena el email
        $_SESSION['pending_verification_email'] = $email;

        // Manejo de fallo de SMTP
        if (!empty($resultado['mail_failed']) && !empty($resultado['verify_url'])) {
            // almacena el resultao del fallo
            $_SESSION['verify_url_fallback'] = $resultado['verify_url'];
            // retorna msj de error
            setError('Cuenta creada. SMTP no disponible, usa el enlace de abajo.');
        } 
        else {
            // retorna msj de exito
            setSuccess($resultado['msj']);
        }

        // ── PASO 2: Registrar cliente en BD de negocio ───────────────────────
        // Procesar imagen
        $imagen_cliente = 'assets/img/perfiles/default.png';
        
        // valida img
        if (isset($_FILES['imgCliente']) && $_FILES['imgCliente']['error'] === UPLOAD_ERR_OK) {
            // almacena la extencion
            $ext  = strtolower(pathinfo($_FILES['imgCliente']['name'], PATHINFO_EXTENSION));
            // define los tipo de img
            $exts = ['jpg','jpeg','png','gif'];

            // valida la extencion
            if (in_array($ext, $exts)) {
                // define el destino
                $dest = 'assets/img/clientes/' . basename($_FILES['imgCliente']['name']);
                // valida si se cargo la img
                if (move_uploaded_file($_FILES['imgCliente']['tmp_name'], $dest)) {
                    // define el destino
                    $imagen_cliente = $dest;
                }
            }
        }

        // se arma el json del  cliente
        $cliente_json  = json_encode([
            'id'        => $rif_numero,
            'tipo_id'   => $tipo_id,
            'email'     => $email,
            'tipo'      => $tipo_cliente !== '' ? $tipo_cliente : null,
            'nombre'    => $nombre_cliente,
            'tlf'       => $tlf_cliente,
            'direccion' => $direccion_cli,
            'imagen'    => $imagen_cliente,
            'estado'    => 'Pendiente',
            'sector'    => $sector_cli
        ]);

        // almacena el resultado
        $res_cliente = $clienteModelo->manejarAccion('registrar', $cliente_json);

        // valida el status del resultado
        if (!$res_cliente['status']) {
            // Si falla el cliente, eliminar el usuario para mantener consistencia
            try {
                // llama para eliminar
                $res_usuario = $usuarioModelo->manejarAccion('eliminarUser', $usuario_json);
            } catch (\Exception $ex) {
                // error log
                error_log('Error al eliminar usuario tras fallo de cliente: ' . $ex->getMessage());
            }
            
            // retorna msj de error
            setError('Error al registrar cliente: ' . ($res_cliente['msj'] ?? ''));
            // redirige
            header('Location: index.php?url=autenticator&action=register');
            // termina
            exit();
        }

        // se arma json de vinculacion
        $vinculacion_json = json_encode([
            'username' => $username,
            'id_cliente' => $rif_numero
        ]);

        // ── PASO 3: Vincular usuario con cliente ─────────────────────────────
        try {
            // llama y retorna la vinculacion
            $res_usuario_vinculacion = $usuarioModelo->manejarAccion('vincularUser', $vinculacion_json);
        } catch (\Exception $ex) {
            error_log('Error al vincular usuario-cliente: ' . $ex->getMessage());
        }

        // ── Bitácora ───────────────────────────────────────────────────────────
        // llama a la funcion que registra la bitacora
        registrarBitacora('Registrarse', null, [
            'id_usuario' => null,
            'username'   => $username,
            'rif_numero' => $rif_numero
        ]);

        // Redirige a pantalla de verificación
        header('Location: index.php?url=autenticator&action=pendiente_verificacion');

    } catch (\Exception $e) {
        error_log('Error registro: ' . $e->getMessage());
        setError('Error interno. Intenta de nuevo.');
        header('Location: index.php?url=autenticator&action=register');
    }
    exit();
}

// Iniciar sesión
function Iniciar_Sesion() {

    // instancia los modelos
    $modelo   = new Autenticator();

    // Captcha pausado temporalmente. La contraseña y el bloqueo por intentos
    // siguen verificándose contra la base de seguridad.

    $username = filter_var($_POST['usernameLogin'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = (string) ($_POST['passwordLogin'] ?? '');

    // validación básica de campos
    if (empty($username) || empty($password)) {
        // si faltan campos, redirige con mensaje de error
        setError('Todos los campos son obligatorios.');
        // redirige de vuelta al login
        header('Location: index.php?url=autenticator');
        // termina
        exit();
    }

    // Verifica si el usuario está bloqueado por intentos fallidos
    $bloqueo = $modelo->Verificar_Bloqueo_Login($username);

    // valida si esta bloqueado
    if (!empty($bloqueo['bloqueado'])) {
        // retorna msj de error
        setError('Cuenta temporalmente bloqueada por intentos fallidos. Intenta en ' . $bloqueo['restante_min'] . ' minuto(s).');
        // redirige de vuelta al login
        header('Location: index.php?url=autenticator');
        // termina
        exit();
    }

    $usuario_json = json_encode([
        'username' => $username,
        'password' => $password
    ]);

    // intenta obtener el usuario por username
    $resultado = $modelo->manejarAccion('ingresar', $usuario_json);

        // valida si el resulatdo es true
        if ($resultado['status']) {
            // almacena los datos del usuario 
            $usuario = $resultado['data'];
            // verifica la password utilizando password_verify

            if (password_verify($password, $usuario['password_usuario'])) {
                // se asegura que la session este iniciada
                if (session_status() === PHP_SESSION_NONE) {
                    // se inicializa la session
                    session_start();
                }
                session_regenerate_id(true);

                // almacena los datos del usuario en la sesión
                $_SESSION['s_usuario'] = [
                    'id_usuario'     => $usuario['id_usuario'],
                    'nombre_usuario' => $usuario['nombre_usuario'],
                    'email_usuario'  => $usuario['email_usuario'],
                    'id_rol_usuario' => $usuario['id_rol_usuario'],
                    'rol_usuario'    => $usuario['nombre_rol'],
                    'img_usuario'    => $usuario['avatar'] ?? null,
                ];

                // establece un mensaje de bienvenida
                // setSuccess('¡Bienvenido, ' . $usuario['nombre_usuario'] . '!'); // reemplazado por modal de bienvenida

                // llama a la funcion que registra la bitacora del inicio de sesión
                registrarBitacora('LOGIN', null, null);
                // limpia los intentos fallidos de login
                $modelo->Limpiar_Intentos_Login($username);

                // define el destino según el rol del usuario
                $redirect_destino = ($_SESSION['s_usuario']['rol_usuario'] === 'Usuario')
                    ? 'index.php?url=ecommerce'
                    : 'index.php?url=dashboard';

                // guarda los datos del modal de bienvenida (se muestra ANTES de redirigir)
                $_SESSION['login_welcome'] = [
                    'nombre'   => $usuario['nombre_usuario'],
                    'redirect' => $redirect_destino
                ];

                // redirige al login para mostrar el modal de bienvenida
                header('Location: index.php?url=autenticator&welcome=1');
                // termina
                exit();
            }else{

                // si la contraseña es incorrecta, registra el intento fallido
                $bloqueo = $modelo->Registrar_Intento_Fallido($username);

                // valida si hubo bloqueo
                if (!empty($bloqueo['bloqueado'])) {
                    // retorna msj de bloqueo
                    setError('Demasiados intentos fallidos. Cuenta bloqueada por ' . $bloqueo['restante_min'] . ' minuto(s).');
                } else {
                    // retorna msj de error
                    setError('Contraseña incorrecta.');
                }

                // redirige de vuelta al login
                header('Location: index.php?url=autenticator');
                // termina
                exit();
            }
        }else{

            // si el usuario no existe o hay otro error, registra el intento fallido
            $bloqueo = $modelo->Registrar_Intento_Fallido($username);

            // valida si hubo bloqueo
            if (!empty($bloqueo['bloqueado'])) {
                // retorna msj de bloqueo
                setError('Demasiados intentos fallidos. Cuenta bloqueada por ' . $bloqueo['restante_min'] . ' minuto(s).');
            } else {
                // retorna msj de error
                setError('Usuario no encontrado. Active su cuenta o crea una cuenta.');
            }

            // redirige de vuelta al login
            header('Location: index.php?url=autenticator');
            // termina
            exit();
        }
    }

function Iniciar_SesionApi() {

    // Configurar cabeceras CORS para permitir solicitudes desde React Native
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    header("Access-Control-Allow-Methods: POST, GET, OPTIONS");

    // Manejar preflight request (OPTIONS) para CORS
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        exit(0);
    }
    
    // Configurar la cabecera para responder siempre en formato JSON
    header('Content-Type: application/json; charset=utf-8');

    // Instancia los modelos
    $modelo = new Autenticator();

    // 1. Leer los datos enviados en formato JSON desde React Native
    $inputJSON = file_get_contents('php://input');
    $data = json_decode($inputJSON, true);

    // Compatibilidad por si se manda por JSON ('usuario') o por formulario clásico ('usernameLogin')
    $username = trim($data['usuario'] ?? $_POST['usernameLogin'] ?? '');
    // se limpia igual que en el login web para que coincida con el hash guardado
    $password = filter_var($data['password'] ?? $_POST['passwordLogin'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

    // 2. Validación básica de campos vacíos
    if (empty($username) || empty($password)) {
        http_response_code(400);
        echo json_encode([
            'status' => false,
            'message' => 'Todos los campos son obligatorios.'
        ]);
        exit();
    }

    // 3. Verificar si el usuario está bloqueado por intentos fallidos
    $bloqueo = $modelo->Verificar_Bloqueo_Login($username);

    if (!empty($bloqueo['bloqueado'])) {
        http_response_code(429); // Too Many Requests
        echo json_encode([
            'status' => false,
            'message' => 'Cuenta temporalmente bloqueada por intentos fallidos. Intenta en ' . $bloqueo['restante_min'] . ' minuto(s).'
        ]);
        exit();
    }

    // Preparamos el JSON para el modelo
    $usuario_json = json_encode([
        'username' => $username,
        'password' => $password
    ]);

    // Intenta obtener el usuario por username
    $resultado = $modelo->manejarAccion('ingresarApi', $usuario_json);

    if ($resultado['status']) {
        $usuario = $resultado['data'];
        $token = $resultado['token'];

        // 4. Verificar la contraseña utilizando password_verify
        if (password_verify($password, $usuario['password_usuario'])) {
            
            // Registrar bitácora de inicio de sesión exitoso
            registrarBitacora('Login desde la app por api', null, null);
            
            // Limpiar los intentos fallidos de login
            $modelo->Limpiar_Intentos_Login($username);

            // Estructura de datos de sesión / usuario a retornar a React Native
            $datos_usuario = [
                'id_usuario'     => $usuario['id_usuario'],
                'nombre_usuario' => $usuario['nombre_usuario'],
                'email_usuario'  => $usuario['email_usuario'],
                'id_rol_usuario' => $usuario['id_rol_usuario'],
                'rol_usuario'    => $usuario['nombre_rol'],
                'img_usuario'    => $usuario['avatar'] ?? null,
            ];

            // Responder con éxito y toda la información requerida
            http_response_code(200);
            echo json_encode([
                'status'   => true,
                'message'  => '¡Bienvenido, ' . $usuario['nombre_usuario'] . '!',
                'token'    => $token,
                'user_id'  => $usuario['id_usuario'],
                'role'     => $usuario['nombre_rol'],
                'usuario'  => $datos_usuario
            ]);
            exit();

        } else {
            // Contraseña incorrecta -> registrar intento fallido
            $bloqueo = $modelo->Registrar_Intento_Fallido($username);

            http_response_code(401);
            if (!empty($bloqueo['bloqueado'])) {
                echo json_encode([
                    'status' => false,
                    'message' => 'Demasiados intentos fallidos. Cuenta bloqueada por ' . $bloqueo['restante_min'] . ' minuto(s).'
                ]);
            } else {
                echo json_encode([
                    'status' => false,
                    'message' => 'Contraseña incorrecta.'
                ]);
            }
            exit();
        }
    } else {
        // Usuario no encontrado -> registrar intento fallido
        $bloqueo = $modelo->Registrar_Intento_Fallido($username);

        http_response_code(404);
        if (!empty($bloqueo['bloqueado'])) {
            echo json_encode([
                'status' => false,
                'message' => 'Demasiados intentos fallidos. Cuenta bloqueada por ' . $bloqueo['restante_min'] . ' minuto(s).'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Usuario no encontrado. Active su cuenta o cree una cuenta.'
            ]);
        }
        exit();
    }
}

// Cerrar sesión
function Cerrar_Session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $nombre_usuario = $_SESSION['s_usuario']['nombre_usuario'] ?? 'Desconocido';
    $motivo         = $_GET['motivo'] ?? '';

    // La auditoría no debe impedir que la sesión termine si la BD no responde.
    if (!empty($_SESSION['s_usuario']['id_usuario'])) {
        try {
            $accion = ($motivo === 'inactividad') ? 'Cerrar Sesión por Inactividad' : 'Cerrar Sesión';
            registrarBitacora($accion, ['nombre' => $nombre_usuario], null);
        } catch (Throwable $e) {
            error_log('Error en bitácora al cerrar sesión: ' . $e->getMessage());
        }
    }

    // Destrucción de la sesión
    $_SESSION = array();

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    session_destroy();
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

    // Redirección obligatoria al Login
    $redirectUrl = 'index.php?url=autenticator';
    if ($motivo === 'inactividad') {
        $redirectUrl .= '&msg=inactividad';
    }

    header('Location: ' . $redirectUrl);
    exit();
}

// FUNCIONES DE ACTIVACIÓN DE CUENTA ====================================

// Pantalla "revisa tu correo"
function Pendiente_Verificacion_View() {
    // llama a la vista de pendiente de verificación
    require_once 'app/views/pendiente_verificacion.php';
    // termina
    exit();
}

// Confirmar token de activación enviado por email
function Confirmar_Email() {

    // instancia los modelos
    $modelo   = new Autenticator();
    // obtiene el token de la URL
    $token = $_GET['token'] ?? '';
    // obtiene el id del usuario
    $id_usuario = $_GET['ID'] ?? '';

    // valida que el token no esté vacío
    if (empty($token) || empty($id_usuario)) {
        // si el token está vacío, redirige con mensaje de error
        setError('Enlace de verificación y usuario inválido.');
        // redirige de vuelta al login
        header('Location: index.php?url=autenticator');
        // termina
        exit();
    }

    // se arma el json
    $usuario_json = json_encode([
        'token' => $token,
        'id_usuario' => $id_usuario
    ]);
    //print_r($usuario_json);

    try {
        // intenta confirmar el email utilizando el token
        $resultado = $modelo->manejarAccion('confirmar_email', $usuario_json);

        // valida el resultado de la confirmación
        if ($resultado['status']) {

            // Limpiar sesión de verificación pendiente
            if (session_status() === PHP_SESSION_NONE) session_start();
                unset($_SESSION['verify_url_persistent'], $_SESSION['pending_verification_email']);
                // si la confirmación fue exitosa, muestra mensaje de éxito
                setSuccess($resultado['msj']);
                // llama a la funcion que registra la bitacora de la activación de cuenta
                registrarBitacora('Activar Cuenta', null, [
                    'id_usuario' => null,
                    'nombre'     => $resultado['data']['nombre_usuario'] ?? ''
                ]);

        } else {

            // si la confirmación falla (token inválido, expirado o ya usado), 
            //redirige con mensaje de error
            setError($resultado['msj'] ?? 'Enlace inválido o ya utilizado.');
        }
    } catch (\Exception $e) {
        // error log
        error_log('Error confirmando email: ' . $e->getMessage());
        // redirige con mensaje de error genérico
        setError('Error al verificar el correo.');
    }

    // redirige al login
    header('Location: index.php?url=autenticator');
    // termina
    exit();
}

// Reenviar correo de verificación
function Reenviar_Verificacion() {

    // valida la session
    if (session_status() === PHP_SESSION_NONE) session_start();

    // obtiene el email por la session
    $email = !empty($_SESSION['pending_verification_email'])
        ? $_SESSION['pending_verification_email']
        : filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);

    // valida el email
    if (empty($email)) {
        // retorna msj de error
        setError('No se pudo identificar el correo. Regístrate de nuevo.');
        // redirije
        header('Location: index.php?url=autenticator&action=pendiente_verificacion');
        //termina
        exit();
    }

    //print_r($email);
    
    try {
        // instacia el modelo
        $modelo    = new Autenticator();

        // se arma el json
        $usuario_json = json_encode([
            'email' => $email
        ]);

        // captura el resultado
        $resultado = $modelo->manejarAccion('reenviar_verificacion', $usuario_json);

        // valida el status del resultado
        if ($resultado['status']) {
            // almacena el email en la session
            $_SESSION['pending_verification_email'] = $email;

            // Si SMTP falló, guardar url de fallback igual que en registro
            if (!empty($resultado['mail_failed']) && !empty($resultado['verify_url'])) {
                $_SESSION['verify_url_fallback'] = $resultado['verify_url'];
                setError($resultado['msj']);
            } else {
                setSuccess('Correo reenviado. Revisa tu bandeja de entrada.');
            }
        } else {
            // retorna msj de error
            setError($resultado['msj'] ?? 'No se pudo reenviar.');
        }
    } catch (\Exception $e) {
        // error log
        error_log('Error reenvío: ' . $e->getMessage());
        // retorna msj de error
        setError('Error al reenviar el correo.');
    }

    // redirige
    header('Location: index.php?url=autenticator&action=pendiente_verificacion');
    // termina
    exit();
}

// FUNCION DE SEGURIDAD==========================================

// Captcha matemático simple: genera una operación y guarda su respuesta en sesión.
// Si ya existe un captcha vigente y no se fuerza la regeneración, se reutiliza para
// evitar que un render duplicado de la vista invalide el captcha que el usuario ve.
function Generar_Captcha_Math($force = false) {

    // asegura la session
    if (session_status() === PHP_SESSION_NONE) session_start();

    // reutiliza el captcha actual si sigue vigente (5 min) salvo que se fuerce
    $actual = $_SESSION['captcha_math'] ?? null;
    if (!$force && $actual
        && isset($actual['token'], $actual['respuesta'], $actual['a'], $actual['b'], $actual['op'])
        && $actual['token'] !== ''
        && (time() - (int) $actual['created']) <= 300) {
        return [
            'token' => $actual['token'],
            'a'     => $actual['a'],
            'b'     => $actual['b'],
            'op'    => $actual['op'],
        ];
    }

    // conserva el captcha anterior como respaldo (por si algo lo regenere entre el render y el envío)
    if ($actual) {
        $_SESSION['captcha_math_prev'] = $actual;
    }

    // genera los operandos
    $a = random_int(1, 9);
    $b = random_int(1, 9);

    // elige suma o resta (en resta el resultado nunca es negativo)
    $op = random_int(0, 1) === 0 ? '+' : '-';
    if ($op === '-' && $b > $a) {
        list($a, $b) = [$b, $a];
    }

    // calcula la respuesta
    $respuesta = $op === '+' ? $a + $b : $a - $b;

    // guarda token + respuesta en sesión (expira en 5 min)
    $_SESSION['captcha_math'] = [
        'token'     => bin2hex(random_bytes(16)),
        'respuesta' => $respuesta,
        'created'   => time(),
        'a'         => $a,
        'b'         => $b,
        'op'        => $op,
    ];

    // retorna lo necesario para pintar el captcha
    return [
        'token' => $_SESSION['captcha_math']['token'],
        'a'     => $a,
        'b'     => $b,
        'op'    => $op,
    ];
}

// Valida la respuesta del captcha matemático contra la sesión
function validarCaptcha() {

    // asegura la session
    if (session_status() === PHP_SESSION_NONE) session_start();

    // obtiene token y respuesta recibidos
    $token = $_POST['captcha_token'] ?? '';
    $resp  = isset($_POST['captcha_respuesta']) ? trim($_POST['captcha_respuesta']) : '';

    // valida contra el captcha actual y, si el token no coincide (p. ej. porque
    // la vista se renderizó de nuevo), contra el anterior guardado como respaldo
    $captchas = array_filter([
        $_SESSION['captcha_math'] ?? null,
        $_SESSION['captcha_math_prev'] ?? null,
    ]);

    foreach ($captchas as $c) {
        // valida token y existencia
        if (!$c || $c['token'] === '' || $c['token'] !== $token) {
            continue;
        }

        // valida que no haya expirado (5 minutos)
        if (time() - (int) $c['created'] > 300) {
            continue;
        }

        // compara la respuesta numéricamente
        if (is_numeric($resp) && (int) $resp === (int) $c['respuesta']) {
            // si acertó, invalida el captcha (uso único)
            unset($_SESSION['captcha_math'], $_SESSION['captcha_math_prev']);
            return true;
        }
    }

    return false;
}

// Refresca el captcha por AJAX y devuelve una operación nueva en JSON
function Captcha_Math_Refresh() {

    // asegura la session
    if (session_status() === PHP_SESSION_NONE) session_start();

    // define cabecera de json
    header('Content-Type: application/json');

    // genera un captcha nuevo (forzado para que el refesh sí cambie la operación)
    $c = Generar_Captcha_Math(true);

    // retorna los datos
    echo json_encode([
        'status' => true,
        'token'  => $c['token'],
        'a'      => $c['a'],
        'b'      => $c['b'],
        'op'     => $c['op'],
    ]);

    // termina
    exit();
}

// FUNCIONES DE CAMBIO Y RECUPERACION DE USUARIO===================================

// Paso 1: enviar email con código + token al usuario
function Enviar_Email_Recuperacion() {

    // instacia el modelo
    $modelo = new Autenticator();
    // obtine el email
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);

    // valida el email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // retorna msj de error
        setError('Ingresa un correo válido.');
        // redirige
        header('Location: index.php?url=autenticator');
        // termina
        exit();
    }

    // se arma el json
    $usuario_json = json_encode([
        'email' => $email
    ]);

    try {
        // captura el resulstado
        $resultado = $modelo->manejarAccion('recuperar', $usuario_json);

        // valida el status del resultado
        if ($resultado['status']) {
            // retorna msj de exito
            setSuccess($resultado['msj']);
        } else {
            // retorna msj de error
            setError($resultado['msj'] ?? 'Error al procesar la solicitud.');
        }
    } catch (\Exception $e) {
        // error log
        error_log('Error recuperación: ' . $e->getMessage());
        // retorna msj de error
        setError('Error interno. Intenta de nuevo.');
    }

    // redirije
    header('Location: index.php?url=autenticator&action=recuperar');
    // termina
    exit();
}


// Paso 2: validar código+token y modificar contraseña
function Cambiar_Password() {

    // instancia los modelos
    $modelo   = new Autenticator();

    // obtiene los 
    $password = filter_var($_POST['password'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $codigo   = filter_var($_POST['codigo']   ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $token    = $_POST['token'] ?? $_GET['token'] ?? '';
    $id    = $_POST['id'] ?? $_GET['id'] ?? '';

    // valida datos
    if (empty($password) || empty($codigo) || empty($id) || empty($token)) {
        // retorna msj de error
        setError('Todos los campos son obligatorios.');
        // redirije
        header('Location: index.php?url=autenticator&action=verificar&id=' . urlencode($id) . '&token=' . urlencode($token));
        // termina
        exit();
    }
    // se arma el json
    $usuario_json = json_encode([
            'id' => $id,
            'password' => $password,
            'codigo'   => $codigo,
            'token'    => $token
        ]);

    try {
        // captura el resultado
        $resultado = $modelo->manejarAccion('cambiar', $usuario_json);

        // valida el resultado
        if ($resultado['status']) {
            // retorna msj de exito
            setSuccess($resultado['msj']);
            // llama a la funcion que registra la bitacora
            registrarBitacora('Cambio de Contraseña', null, [
                'id_usuario' => null,
                'id'         => $id
            ]);

            // redirije
            header('Location: index.php?url=autenticator');
        } else {
            // retorna msj de error
            setError($resultado['msj'] ?? 'Error al cambiar la contraseña.');
            // redirije
            header('Location: index.php?url=autenticator&action=verificar&id=' . urlencode($id) . '&token=' . urlencode($token));
        }
    } catch (\Exception $e) {
        // error log
        error_log('Error cambio password: ' . $e->getMessage());
        // retorna msj de error
        setError('Error interno. Intenta de nuevo.');
        // redirije
        header('Location: index.php?url=autenticator&action=verificar&id=' . urlencode($id) . '&token=' . urlencode($token));
    }
    // termina
    exit();
}

// FUNCIONES DE SIMULACION DE ROL======================================================

// Simular rol diferente (admin/superusuario)
function Simular_Rol() {

    // valida el estado de la session
    if (session_status() === PHP_SESSION_NONE) session_start();

    // valida el rol del usuario
    if (!isset($_SESSION['s_usuario']['id_rol_usuario'])) {
        // retorna msj de error
        echo json_encode(['status' => false, 'msj' => 'No autenticado.']);
        // termina
        exit();
    }
    // valia el id del rol
    if (!in_array($_SESSION['s_usuario']['id_rol_usuario'], [1, 2])) {
        // retorna msj de error
        echo json_encode(['status' => false, 'msj' => 'Sin permisos para simular roles.']);
        // termina
        exit();
    }

    // almacena el rol a simular
    $id_rol_simular     = filter_var($_POST['id_rol']     ?? 0, FILTER_SANITIZE_NUMBER_INT);
    $nombre_rol_simular = filter_var($_POST['nombre_rol'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

    // valida el rol
    if (empty($id_rol_simular)) {
        // retirna msj de error
        echo json_encode(['status' => false, 'msj' => 'Rol no válido.']);
        // termina
        exit();
    }

    // verifica el permiso
    $tiene_permiso_dashboard = tienePermiso("Consultar");

    // llama y valida el permiso de la accion a realizar
    if (!$tiene_permiso_dashboard) {
        denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
        exit();// termina el script
    }

    // valida y alamacena e; rol original
    if (!isset($_SESSION['rol_original'])) {
        // almacena rol
        $_SESSION['rol_original'] = [
            'id_rol_usuario' => $_SESSION['s_usuario']['id_rol_usuario'],
            'rol_usuario'    => $_SESSION['s_usuario']['rol_usuario']
        ];
    }

    // alamacena el rol a simular
    $_SESSION['s_usuario']['id_rol_usuario'] = $id_rol_simular;
    $_SESSION['s_usuario']['rol_usuario']    = $nombre_rol_simular;
    $_SESSION['simulando_rol']               = true;

    // URL de destino según rol simulado (por nombre, no por ID)
    $nombre_rol_sim = strtolower(trim($nombre_rol_simular));
    
    // valida el rol redireciona
    if (strpos($nombre_rol_sim, 'repartidor') !== false) {
        // almacena direccion
        $redirect_url = 'index.php?url=entregas';
    } 
    elseif (strpos($nombre_rol_sim, 'usuario') !== false || strpos($nombre_rol_sim, 'cliente') !== false) {
        // almacena direccion
        $redirect_url = 'index.php?url=ecommerce';
    } 
    else {
        // redirecciona por defecto
        $redirect_url = $tiene_permiso_dashboard ? null : 'index.php?url=dashboard';
    }

    // define cabecera de json
    header('Content-Type: application/json');
    
    // retorna msj de exito
    echo json_encode([
        'status'                  => true,
        'msj'                     => 'Simulando: ' . $nombre_rol_simular,
        'tiene_permiso_dashboard' => $tiene_permiso_dashboard,
        'redirect_url'            => $redirect_url
    ]);

    // termina
    exit();
}

// Restaurar rol original tras simulación
function Restaurar_Rol() {

    // valida el estado de la session
    if (session_status() === PHP_SESSION_NONE) session_start();

    // valida si esta simulando un rol
    if (empty($_SESSION['simulando_rol']) || empty($_SESSION['rol_original'])) {
        // retorna msj de error
        echo json_encode(['status' => false, 'msj' => 'No estás simulando ningún rol.']);
        // termina
        exit();
    }

    // restaura el rol
    $_SESSION['s_usuario']['id_rol_usuario'] = $_SESSION['rol_original']['id_rol_usuario'];
    $_SESSION['s_usuario']['rol_usuario']    = $_SESSION['rol_original']['rol_usuario'];
    
    // limpia el rol
    unset($_SESSION['simulando_rol'], $_SESSION['rol_original']);
    // defjine cabecera de json
    header('Content-Type: application/json');
    // retorna msj de exito
    echo json_encode(['status' => true, 'msj' => 'Rol restaurado.']);
    // termina
    exit();
}

// ══════════════════════════════════════════════════════════
// GOOGLE OAUTH 2.0
// ══════════════════════════════════════════════════════════

function Google_Login() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    require_once 'config/config.php';

    // Genera state anti-CSRF: codifica si es popup
    $state_data = [
        'token' => bin2hex(random_bytes(16)),
        'popup' => !empty($_GET['popup']),
    ];
    $_SESSION['google_oauth_state'] = $state_data;

    session_write_close();

    $params = http_build_query([
        'client_id'     => GOOGLE_CLIENT_ID,
        'redirect_uri'  => GOOGLE_REDIRECT_URI,
        'response_type' => 'code',
        'scope'         => 'openid email profile',
        'state'         => json_encode($state_data),
        'access_type'   => 'online',
        'prompt'        => 'select_account',
    ]);

    header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $params);
    exit();
}

function Google_Callback() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    require_once 'config/config.php';
    require_once 'components/utils.php';

    // Verificar state anti-CSRF
    $state_raw = $_GET['state'] ?? '';
    $state_data = json_decode($state_raw, true);
    $saved_state = $_SESSION['google_oauth_state'] ?? [];
    if (!$state_data || empty($saved_state['token']) || ($state_data['token'] ?? '') !== $saved_state['token']) {
        setError('Error de seguridad en la autenticación con Google.');
        header('Location: index.php?url=autenticator');
        exit();
    }
    $es_popup = !empty($state_data['popup']);
    unset($_SESSION['google_oauth_state']);

    $code = $_GET['code'] ?? '';
    if (empty($code)) {
        setError('No se recibió código de autorización de Google.');
        header('Location: index.php?url=autenticator');
        exit();
    }

    // Intercambiar code por access_token
    $ch = curl_init('https://oauth2.googleapis.com/token');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'code'          => $code,
            'client_id'     => GOOGLE_CLIENT_ID,
            'client_secret' => GOOGLE_CLIENT_SECRET,
            'redirect_uri'  => GOOGLE_REDIRECT_URI,
            'grant_type'    => 'authorization_code',
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
    ]);
    $tokenResponse = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $tokenData = json_decode($tokenResponse, true);

    if ($httpCode !== 200 || empty($tokenData['access_token'])) {
        setError('No se pudo obtener el token de Google. Intenta de nuevo.');
        header('Location: index.php?url=autenticator');
        exit();
    }

    // Obtener datos del usuario de Google
    $ch = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
    curl_setopt_array($ch, [
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $tokenData['access_token']],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
    ]);
    $googleUserJson = curl_exec($ch);
    curl_close($ch);
    $googleUser = json_decode($googleUserJson, true);

    $google_email = $googleUser['email']     ?? '';
    $google_name  = $googleUser['given_name'] ?? explode('@', $google_email)[0];

    if (empty($google_email)) {
        setError('No se pudo obtener el correo de Google.');
        header('Location: index.php?url=autenticator');
        exit();
    }

    // Buscar o crear usuario por email (SQL en el modelo)
    $modelo = new Autenticator();
    $resGoogle = $modelo->Google_Buscar_o_Crear($google_email);

    if (empty($resGoogle['status']) || empty($resGoogle['data'])) {
        setError($resGoogle['msj'] ?? 'Error al procesar tu cuenta de Google.');
        header('Location: index.php?url=autenticator');
        exit();
    }

    $usuario = $resGoogle['data'];

    // Crear sesión
    $_SESSION['s_usuario'] = [
        'id_usuario'     => $usuario['id_usuario'],
        'nombre_usuario' => $usuario['nombre_usuario'],
        'email_usuario'  => $usuario['email_usuario'],
        'id_rol_usuario' => $usuario['id_rol_usuario'],
        'rol_usuario'    => $usuario['nombre_rol'],
        'img_usuario'    => $usuario['img_usuario'] ?? null,
        'id_cliente'     => $usuario['id_cliente']  ?? null,
    ];

    // Bitácora
    try {
        // llama a la funcion que registra la bitacora
        registrarBitacora('LOGIN', ['via_google' => true], null);
    } catch (\Exception $e) {}

    // Determinar URL de destino según rol
    $nombre_rol = strtolower(trim($usuario['nombre_rol'] ?? ''));
    if (strpos($nombre_rol, 'repartidor') !== false) {
        $redirect_url = 'index.php?url=entregas';
    } elseif ($nombre_rol === 'usuario' || $nombre_rol === 'cliente' || strpos($nombre_rol, 'cliente') !== false) {
        $redirect_url = 'index.php?url=ecommerce';
    } else {
        $redirect_url = 'index.php?url=dashboard';
    }

    // Si viene de popup: cerrar ventana y notificar al padre

    if ($es_popup) {
        $nombre_display = htmlspecialchars($usuario['nombre_usuario'] ?? '', ENT_QUOTES);
        $url_safe = json_encode($redirect_url);
        $nombre_safe = json_encode($usuario['nombre_usuario'] ?? '');
        echo "<!DOCTYPE html><html><head><title>Autenticando...</title></head><body>
        <script>
            try {
                if (window.opener && !window.opener.closed) {
                    // 1) postMessage para el handler elegante
                    window.opener.postMessage({
                        type:     'google_auth_success',
                        redirect: {$url_safe},
                        nombre:   {$nombre_safe}
                    }, window.location.origin);
                    // 2) redirigir opener directamente por si postMessage falla
                    window.opener.location.href = {$url_safe};
                }
            } catch(e) {}
            window.close();
        </script>
        <p style='font-family:sans-serif;text-align:center;margin-top:40px;color:#555;'>Autenticado correctamente. Cerrando...</p>
        </body></html>";
        exit();
    }

    header('Location: ' . $redirect_url);
    exit();
}

function VerificarSesion() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    header('Content-Type: application/json');
    echo json_encode(['session' => !empty($_SESSION['s_usuario'])]);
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
        $idUsuario     = $_SESSION['s_usuario']['id_usuario'] ?? null;

        // Si los datos vienen en JSON (String), convertirlos a Array asociativo
        if (is_string($datosPrevios)) {
            $datosPrevios = json_decode($datosPrevios, true) ?? [];
        }
        if (is_string($datosNuevos)) {
            $datosNuevos = json_decode($datosNuevos, true) ?? [];
        }

        // si la acción trae su propio id de usuario (bitácoras sin sesión activa) se respeta
        if (is_array($datosNuevos) && array_key_exists('id_usuario', $datosNuevos)) {
            $idUsuario = $datosNuevos['id_usuario'];
        }

        // Extraer variables con fallback seguro
        $nombre             = $datosNuevos['nombre']     ?? $datosPrevios['nombre']     ?? $usuarioNombre;
        $usuarioRegistro    = $datosNuevos['username']   ?? $datosPrevios['username']   ?? $usuarioNombre;
        $rifNumero          = $datosNuevos['rif_numero'] ?? $datosPrevios['rif_numero'] ?? '';
        $idRecuperacion     = $datosNuevos['id']         ?? $datosPrevios['id']         ?? '';

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Registrarse'   => "El usuario {$usuarioRegistro} se registró en el sistema con cliente {$rifNumero}.",
            'LOGIN'         => !empty($datosNuevos['via_google']) || !empty($datosPrevios['via_google'])
                                ? 'El usuario ' . $usuarioNombre . ' inició sesión via Google.'
                                : 'El usuario ' . $usuarioNombre . ' inició sesión en el sistema.',
            'LOGIN PRUEBA'  => 'El usuario ' . $usuarioNombre . ' inició sesión en modo prueba.',
            'Activar Cuenta' => 'El usuario ' . $nombre . ' activó su cuenta.',
            'Cambio de Contraseña' => 'Un usuario de id: ' . $idRecuperacion . 'cambió su contraseña mediante recuperación.',
            'Cerrar Sesión por Inactividad' => 'El usuario ' . $nombre . ' fue deslogueado por inactividad.',
            'Cerrar Sesión'  => 'El usuario ' . $nombre . ' cerró sesión.',
            default         => 'El usuario ' . $usuarioNombre . ' ejecutó la acción ' . $accion . ' en el módulo de autenticación.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => 'Autenticator',
            'accion'      => $accion,
            'descripcion' => $descripcion,
            'fecha'       => $fecha
        ]);

        // Se llama al método del modelo para registrar la acción en la bitácora
        $bitacora->manejarAccion('registrar', $bitacora_json);
    }

    // funcion para verificar el permiso de un usuario para una accion en un modulo
    function tienePermiso($accion, $modulo = 'Dashboard') {
        $permiso = new Permiso();// instacia el modelo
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
        // retorna msj de error en formato json
        echo json_encode(['status' => false, 'msj' => 'Sin permisos para simular roles.']);
        // termina
        exit();
    }
?>
