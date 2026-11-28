<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Permiso;
use App\Natys\Models\Bitacora;
use DateTime;

date_default_timezone_set('America/Caracas');
require_once __DIR__ . '/../../components/utils.php';
require_once __DIR__ . '/../../config/config.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'contacto':
        guardarContacto();
        break;
    //============================================================================
    // Funciones para la App Movil
    //============================================================================
    case 'contactoAyuda':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            guardarContactoAyuda();
        }
        break;
    default:
        mostrarAyuda();
        break;
}

function mostrarAyuda() {

    // llama y valida el permiso de la accion a realizar
    if (!tienePermiso("Consultar")) {
        denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
        exit();// termina el script
    }

    // llama a la funcion que registra la bitacora
    registrarBitacora('Consultar', null, null);

    // carga la vista
    require_once 'app/views/ayudaView.php';
    exit();
}

/**
 * Procesa el formulario de contacto del Centro de Ayuda:
 *  1) guarda un respaldo del mensaje en un archivo JSON.
 *  2) envía un correo a la casilla de soporte con todos los datos.
 */
function guardarContacto() {
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => ''];

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $response['message'] = 'Método no permitido';
        echo json_encode($response);
        return;
    }

    $nombre  = trim($_POST['nombre']  ?? '');
    $correo  = trim($_POST['correo']  ?? '');
    $tema    = trim($_POST['tema']    ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if ($nombre === '' || $correo === '' || $mensaje === '') {
        $response['message'] = 'Completa nombre, correo y mensaje.';
        echo json_encode($response);
        return;
    }
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'El correo no es válido.';
        echo json_encode($response);
        return;
    }

    // usuario en sesión (autor del mensaje)
    $usuario = $_SESSION['s_usuario']['nombre_usuario'] ?? 'Invitado';
    $fecha   = (new \DateTime())->format('d/m/Y H:i:s');

    // ── 1) Respaldo en archivo JSON ───────────────────────────────
    $dir = 'storage/ayuda/';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $archivo = $dir . 'mensajes.json';

    $datos = [];
    if (file_exists($archivo)) {
        $contenido = file_get_contents($archivo);
        $datos = json_decode($contenido, true) ?: [];
    }

    $datos[] = [
        'nombre'   => htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'),
        'correo'   => htmlspecialchars($correo, ENT_QUOTES, 'UTF-8'),
        'tema'     => htmlspecialchars($tema, ENT_QUOTES, 'UTF-8'),
        'mensaje'  => htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'),
        'usuario'  => $usuario,
        'fecha'    => (new \DateTime())->format('Y-m-d H:i:s')
    ];

    file_put_contents($archivo, json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    // ── 2) Envío del correo a soporte ─────────────────────────────
    $enviado = enviarCorreoSoporte($nombre, $correo, $tema, $mensaje, $usuario, $fecha);

    if ($enviado) {
        $response['success'] = true;
        $response['message'] = 'Mensaje enviado correctamente.';
    } else {
        // el respaldo quedó guardado, pero el correo no salió (SMTP)
        $response['success'] = false;
        $response['message'] = 'No se pudo enviar el correo: ' . ($GLOBALS['__soporte_smtp_error'] ?? 'error SMTP desconocido');
    }

    echo json_encode($response);
}

/**
 * Envía el correo de soporte usando PHPMailer con SMTP
 * (misma configuración que los correos de recuperar contraseña).
 */
function enviarCorreoSoporte($nombre, $correo, $tema, $mensaje, $usuario, $fecha) {

    $nombreS  = htmlspecialchars($nombre,  ENT_QUOTES, 'UTF-8');
    $correoS  = htmlspecialchars($correo,  ENT_QUOTES, 'UTF-8');
    $temaS    = htmlspecialchars($tema !== '' ? $tema : 'Sin tema', ENT_QUOTES, 'UTF-8');
    $usuarioS = htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8');
    $fechaS   = htmlspecialchars($fecha,   ENT_QUOTES, 'UTF-8');
    $mensajeS = nl2br(htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'));

    $html = "
<!DOCTYPE html>
<html lang='es'><head><meta charset='UTF-8'></head>
<body style='margin:0;padding:0;background:#f0f2f5;font-family:Arial,Helvetica,sans-serif;'>
  <table width='100%' cellpadding='0' cellspacing='0' style='background:#f0f2f5;padding:40px 0;'>
    <tr><td align='center'>
      <table width='600' cellpadding='0' cellspacing='0' style='background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.10);'>
        <tr>
          <td style='background:linear-gradient(135deg,#cc1d1d,#8b0000);padding:40px;text-align:center;'>
            <p style='margin:0 0 8px;font-size:40px;'>🍪</p>
            <h1 style='margin:0;color:#fff;font-size:28px;font-weight:800;'>La Larense C.A.</h1>
            <p style='margin:6px 0 0;color:rgba(255,255,255,.8);font-size:13px;letter-spacing:2px;text-transform:uppercase;'>Mensaje de Soporte</p>
          </td>
        </tr>
        <tr>
          <td style='padding:40px 48px 28px;'>
            <h2 style='margin:0 0 16px;color:#1a1b2b;font-size:20px;'>📨 Nuevo mensaje de soporte</h2>
            <p style='color:#4b5563;font-size:15px;line-height:1.7;margin:0 0 24px;'>
              El usuario <strong style='color:#cc1d1d;'>{$usuarioS}</strong> ha enviado un mensaje desde el Centro de Ayuda con los siguientes datos:
            </p>
            <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse:collapse;font-size:14px;color:#1a1b2b;'>
              <tr><td style='padding:10px 12px;background:#f9fafb;border:1px solid #eee;width:140px;font-weight:700;'>Usuario</td><td style='padding:10px 12px;border:1px solid #eee;'>{$usuarioS}</td></tr>
              <tr><td style='padding:10px 12px;background:#f9fafb;border:1px solid #eee;font-weight:700;'>Nombre</td><td style='padding:10px 12px;border:1px solid #eee;'>{$nombreS}</td></tr>
              <tr><td style='padding:10px 12px;background:#f9fafb;border:1px solid #eee;font-weight:700;'>Correo</td><td style='padding:10px 12px;border:1px solid #eee;'>{$correoS}</td></tr>
              <tr><td style='padding:10px 12px;background:#f9fafb;border:1px solid #eee;font-weight:700;'>Tema</td><td style='padding:10px 12px;border:1px solid #eee;'>{$temaS}</td></tr>
              <tr><td style='padding:10px 12px;background:#f9fafb;border:1px solid #eee;font-weight:700;'>Fecha</td><td style='padding:10px 12px;border:1px solid #eee;'>{$fechaS}</td></tr>
            </table>
            <div style='margin-top:20px;'>
              <p style='margin:0 0 8px;color:#6b7280;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:1px;'>Mensaje</p>
              <div style='background:#f9fafb;border:1px solid #eee;border-left:4px solid #cc1d1d;border-radius:8px;padding:16px;color:#1a1b2b;font-size:14px;line-height:1.7;'>{$mensajeS}</div>
            </div>
            <hr style='border:none;border-top:1px solid #e5e7eb;margin:28px 0 16px;'>
            <p style='color:#9ca3af;font-size:13px;'>Puedes responder directamente a este correo para contestarle a <strong>{$correoS}</strong>.</p>
          </td>
        </tr>
        <tr>
          <td style='background:#1a1b2b;padding:24px 40px;text-align:center;'>
            <p style='margin:0;color:#fff;font-size:13px;font-weight:700;'>Natys 🍪 — La Larense C.A.</p>
            <p style='margin:4px 0 0;color:#6b7280;font-size:11px;'>Barquisimeto, Lara, Venezuela</p>
          </td>
        </tr>
      </table>
    </td></tr>
  </table>
</body></html>";

    $altBody = "El usuario {$usuario} ha enviado un mensaje de soporte.\n"
             . "Nombre: {$nombre}\nCorreo: {$correo}\nTema: {$tema}\nFecha: {$fecha}\n\nMensaje:\n{$mensaje}";

    $subject = '📨 Soporte Natys — ' . $usuario . ' (' . ($tema !== '' ? $tema : 'Sin tema') . ')';

    // ─── PHPMailer con SMTP (mismo que el de recuperar contraseña) ─────
    $vendorPath = __DIR__ . '/../../vendor/phpmailer/phpmailer/src';
    require_once $vendorPath . '/Exception.php';
    require_once $vendorPath . '/PHPMailer.php';
    require_once $vendorPath . '/SMTP.php';

    try {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = SMTP_SECURE === 'ssl'
                                ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
                                : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';
        $mail->Timeout    = 10;
        $mail->setFrom(MAIL_FROM, 'Natys — Centro de Ayuda');
        $mail->addAddress(MAIL_SUPPORT_TO, 'Soporte Natys');
        if (filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($correo, $nombre);
        }
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $html;
        $mail->AltBody = $altBody;
        $mail->send();
        return true;
    } catch (\PHPMailer\PHPMailer\Exception $e) {
        $err = $mail->ErrorInfo;
        @file_put_contents(__DIR__ . '/../../storage/ayuda/smtp_error.log',
            (new \DateTime())->format('Y-m-d H:i:s') . ' | SMTP: ' . $err . "\n", FILE_APPEND);
        error_log('Soporte SMTP error: ' . $err);
        $GLOBALS['__soporte_smtp_error'] = $err;
        return false;
    }
}

    // ============================================================================
    // Función para guardar contacto / ayuda (Soporta Web y App Móvil)
    // ============================================================================
    function guardarContactoAyuda() {
        require_once __DIR__ . '/../utils/cors.php';
        $response = ['success' => false, 'message' => ''];

        // Obtener datos de POST tradicional o de JSON crudo (App Móvil)
        $nombre = trim($_POST['nombre'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $tema = trim($_POST['tema'] ?? '');
        $mensaje = trim($_POST['mensaje'] ?? '');

        if (empty($nombre) || empty($correo) || empty($mensaje)) {
            $json_data = file_get_contents('php://input');
            $data = json_decode($json_data, true);
            if ($data) {
                $nombre = trim($data['nombre'] ?? '');
                $correo = trim($data['correo'] ?? '');
                $tema = trim($data['tema'] ?? '');
                $mensaje = trim($data['mensaje'] ?? '');
            }
        }

        if ($nombre === '' || $correo === '' || $mensaje === '') {
            http_response_code(400);
            $response['message'] = 'Completa nombre, correo y mensaje.';
            echo json_encode($response);
            exit();
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            $response['message'] = 'El correo no es válido.';
            echo json_encode($response);
            exit();
        }

        // Usuario en sesión (autor del mensaje)
        $usuario = $_SESSION['s_usuario']['nombre_usuario'] ?? 'Invitado';
        $fecha = (new \DateTime())->format('d/m/Y H:i:s');

        // ── 1) Respaldo en archivo JSON ───────────────────────────────
        $dir = 'storage/ayuda/';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $archivo = $dir . 'mensajes.json';

        $datos = [];
        if (file_exists($archivo)) {
            $contenido = file_get_contents($archivo);
            $datos = json_decode($contenido, true) ?: [];
        }

        $datos[] = [
            'nombre' => htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'),
            'correo' => htmlspecialchars($correo, ENT_QUOTES, 'UTF-8'),
            'tema' => htmlspecialchars($tema, ENT_QUOTES, 'UTF-8'),
            'mensaje' => htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'),
            'usuario' => $usuario,
            'fecha' => (new \DateTime())->format('Y-m-d H:i:s')
        ];

        file_put_contents($archivo, json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // ── 2) Envío del correo a soporte ─────────────────────────────
        $enviado = enviarCorreoSoporte($nombre, $correo, $tema, $mensaje, $usuario, $fecha);

        if ($enviado) {
            http_response_code(200);
            $response['success'] = true;
            $response['message'] = 'Mensaje enviado correctamente.';
        } else {
            // El respaldo quedó guardado, pero el correo no salió (SMTP)
            http_response_code(500);
            $response['success'] = false;
            $response['message'] = 'No se pudo enviar el correo: ' . ($GLOBALS['__soporte_smtp_error'] ?? 'error SMTP desconocido');
        }

        echo json_encode($response);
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

        // Construcción dinámica de la descripción según la acción
        $descripcion = match($accion) {
            'Consultar' => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
                'ha consultado el Centro de Ayuda' . ' ' . 'en el sistema.',
            default     => 'El usuario:' . ' ' . $usuarioNombre . ' ' . 'ejecutó la acción ' . $accion . ' en el módulo de Ayuda.'
        };

        // Se arma el json para la bitacora
        $bitacora_json = json_encode([
            'id_usuario'  => $idUsuario,
            'modulo'      => 'Ayuda',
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
            'modulo' => 'Ayuda',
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
