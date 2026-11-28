<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Autenticator extends Conexion {

    private $usuario_id;
    private $usuario_name;
    private $usuario_email;
    private $usuario_password;
    private $usuario_rol;
    private $codigo;
    private $token;

    public function __construct() {
        parent::__construct();
    }

    // ─── SETTERS / VALIDADORES ────────────────────────────────────────────────

    private function setUsuarioData($usuario_json) {

        // valida si el json es string y lo descompone
        if (is_string($usuario_json)) {

            // se almacena el contenido del json en la variable usuario
            $usuario = json_decode($usuario_json, true);
            
            // valida que el json cumpla con el formato requerido
            if ($usuario === null) {

                // retorna un arry con el mensaje y el status
                return ['status' => false, 'msj' => 'JSON invalido.'];
            }
        };

        // expreciones regulares y validaciones
        $expre_username = '/^[a-zA-Z0-9@_]+$/'; //para el usernmae
        $expre_email = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'; // para el email
        $expre_password = '/^(?=.*[A-Z])(?=.*\.)[a-zA-Z0-9.]{6,}$/'; // para el password
        $expre_numeric = '/^\d+$/'; // para los numeros

        // almacena el username en la variable para despues validar
        $username = trim($usuario['username'] ?? '');
        // valida el username si cumple con los requisitos
        if ($username === '' || !preg_match($expre_username, $username) || strlen($username) > 20 || strlen($username) < 5) {
            // retorna un arry de status con el mensaje en caso de error
            return ['status' => false, 'msj' => 'EL nombre de usuario es invalido debe tener minimo 5 y maximo 20 caracteres y debe tener un @ y/o un _  ej:@usuario_123 .'];
        }

        // asigna el valor al atributo del objeto si todo salio bien
        $this->usuario_name = $username;

        // almacena el email en la variable para despues validar
        $email = trim($usuario['email'] ?? '');
        // valida el email si cumple con los requisitos
        if ($email === '' || !preg_match($expre_email, $email) || strlen($email) > 30 || strlen($email) < 5) {
            //retorna un arry de status con el mensaje en caso de error
            return ['status' => false, 'msj' => 'El email es invalido debe tener minimo 5 y maximo 30 caracteres y debe tener un @ y un .com  ej: example@email.com .'];
        }

        // asigna el valor al atributo del objeto si todo salio bien
        $this->usuario_email = $email;

        // almacena la password en la variable para despues validar
        $password = trim($usuario['password'] ?? '');
        // valida la password si cumple con todos los requisitos
        if ($password === '' || !preg_match($expre_password, $password) || strlen($password) > 11 || strlen($password) < 6) {
            //retorna un arry de status con el mensaje en caso de error
            return['status' => false, 'msj' => 'La password es invalida debe tener minimo 6 y maximo 11 caracteres y debe tener un caracter mayuscula y un .  ej: Example12. .'];
        }

        // encripta la password una ves validada
        $password_hash = password_hash($password, PASSWORD_DEFAULT); 

        // asigna el valor al atributo del objeto si todo salio bien
        $this->usuario_password = $password_hash;

        // almacena el rol en la variable para despues validar
        $rol = trim($usuario['rol'] ?? '');
        // valida el rol si cumple con todos los requisitos
        if ($rol === '' && !preg_match($expre_numeric, $rol)) {
            //retorna un arry de status con el mensaje en caso de error 
            return['status' => true, 'msj' => 'El rol es invalido intentenlo de nuevo.'];
        }

        // asigna el valor en el atributo del objeto si todo salio bien
        $this->usuario_rol = $rol;

        // retorna true si todo fue validado y asignado correctamente
        return['status' => true, 'msj' => 'Datos validados y asignados correctamente.']; 
    }

    // metodo que me valida y asigna los datos del objeto recibido para la funcion iniciar session
    private function setUsuarioLoginData($usuario_json) {

        // valida si el json es string y lo descompone
        if (is_string($usuario_json)) {

            // se almacena el contenido del json en la variable usuario
            $usuario = json_decode($usuario_json, true);
            
            // valida que el json cumpla con el formato requerido
            if ($usuario === null) {

                // retorna un arry con el mensaje y el status
                return ['status' => false, 'msj' => 'JSON invalido.'];
            }
        }

        // almacena el username en la variable para despues validar
        $username = trim($usuario['username'] ?? '');
        if ($username === '') {
            return ['status' => false, 'msj' => 'Ingresa tu usuario.'];
        }

        // asigna el valor al atributo del objeto si todo salio bien
        $this->usuario_name = $username;

        // almacena la password en la variable para despues validar
        $password = (string) ($usuario['password'] ?? '');
        if ($password === '') {
            return ['status' => false, 'msj' => 'Ingresa tu contraseña.'];
        }

        // encripta la password una ves validada
        $password_hash = password_hash($password, PASSWORD_DEFAULT); 

        // asigna el valor al atributo del objeto si todo salio bien
        $this->usuario_password = $password_hash;

        // retorna true si todo fue validado y asignado correctamente
        return['status' => true, 'msj' => 'Datos validados y asignados correctamente.'];
    }

        private function setConfirmarData($usuario_json) {

        // valida si el json es string y lo descompone
        if (is_string($usuario_json)) {

            // se almacena el contenido del json en la variable usuario
            $usuario = json_decode($usuario_json, true);
            
            // valida que el json cumpla con el formato requerido
            if ($usuario === null) {

                // retorna un arry con el mensaje y el status
                return ['status' => false, 'msj' => 'JSON invalido.'];
            }
        };

        // almacena el username en la variable para despues validar
        $id = trim($usuario['id_usuario'] ?? '');

        // valida el username si cumple con los requisitos
        if ($id === '' ) {

            // retorna un arry de status con el mensaje en caso de error
            return ['status' => false, 'msj' => 'EL usuario es invalido'];
        }

        // asigna el valor al atributo del objeto si todo salio bien
        $this->usuario_id = $id;

        // almacena el username en la variable para despues validar
        $token = trim($usuario['token'] ?? '');

        // valida el username si cumple con los requisitos
        if ($token === '' ) {
            
            // retorna un arry de status con el mensaje en caso de error
            return ['status' => false, 'msj' => 'EL token es invalido'];
        }

        // asigna el valor al atributo del objeto si todo salio bien
        $this->token= $token;

        // retorna true si todo fue validado y asignado correctamente
        return['status' => true, 'msj' => 'Datos validados y asignados correctamente.']; 
    }

    private function setEmailData($usuario_json) {

        // valida si el json es string y lo descompone
        if (is_string($usuario_json)) {

            // se almacena el contenido del json en la variable usuario
            $usuario = json_decode($usuario_json, true);
            
            // valida que el json cumpla con el formato requerido
            if ($usuario === null) {

                // retorna un arry con el mensaje y el status
                return ['status' => false, 'msj' => 'JSON invalido.'];
            }
        };

        // almacena el username en la variable para despues validar
        $email = trim($usuario['email'] ?? '');

        // valida el username si cumple con los requisitos
        if ($email === '' ) {

            // retorna un arry de status con el mensaje en caso de error
            return ['status' => false, 'msj' => 'EL email es invalido'];
        }

        // asigna el valor al atributo del objeto si todo salio bien
        $this->usuario_email = $email;

        // retorna true si todo fue validado y asignado correctamente
        return['status' => true, 'msj' => 'Datos validados y asignados correctamente.']; 
    }

    // metodo que me valida y asigna los datos del objeto recibido para la funcion recuperar
    private function setUsuarioUpdateData($usuario_json) {

         // valida si el json es string y lo descompone
        if (is_string($usuario_json)) {

            // se almacena el contenido del json en la variable usuario
            $usuario = json_decode($usuario_json, true);
            
            // valida que el json cumpla con el formato requerido
            if ($usuario === null) {

                // retorna un arry con el mensaje y el status
                return ['status' => false, 'msj' => 'JSON invalido.'];
            }
        }

        $expre_email = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'; // para el email

        // almacena el email en la variable para despues validar
        $email = trim($usuario['email'] ?? '');
        // valida el email si cumple con los requisitos
        if ($email === '' || !preg_match($expre_email, $email) || strlen($email) > 60 || strlen($email) < 7) {
            //retorna un arry de status con el mensaje en caso de error
            return ['status' => false, 'msj' => 'El email es invalido debe tener minimo 7 y maximo 60 caracteres y debe tener un @ y un .com  ej: example@email.com .'];
        }

        // asigna el valor al atributo del objeto si todo salio bien
        $this->usuario_email = $email;

        // retorna true si todo fue validado y asignado correctamente
        return['status' => true, 'msj' => 'Datos validados y asignados correctamente.']; 
    }

    //metodo que me valida y asigna datos para el cambio de password del usuario
    private function setUsuarioPasswordData($usuario_json) {
            // valida si el json es string y lo descompone
            if (is_string($usuario_json)) {
    
                // se almacena el contenido del json en la variable usuario
                $usuario = json_decode($usuario_json, true);
                
                // valida que el json cumpla con el formato requerido
                if ($usuario === null) {
    
                    // retorna un arry con el mensaje y el status
                    return ['status' => false, 'msj' => 'JSON invalido.'];
                }
            }
    
            // expreciones regulares y validaciones
        $expre_username = '/^[a-zA-Z0-9@_]+$/'; //para el usernmae
        $expre_password = '/^(?=.*[A-Z])(?=.*\.)[a-zA-Z0-9.]{6,}$/'; // para el password
        $expre_codigo = '/^[a-zA-Z0-9]{8}$/';

        // almacena el username en la variable para despues validar
        $username = trim($usuario['id'] ?? '');
        // valida el username si cumple con los requisitos
        if ($username === '') {
            // retorna un arry de status con el mensaje en caso de error
            return ['status' => false, 'msj' => 'EL id de usuario es invalido.'];
        }

        // asigna el valor al atributo del objeto si todo salio bien
        $this->usuario_id = $username;

        // almacena la password en la variable para despues validar
        $password = trim($usuario['password'] ?? '');
        // valida la password si cumple con todos los requisitos
        if ($password === '' || !preg_match($expre_password, $password) || strlen($password) > 11 || strlen($password) < 6) {
            //retorna un arry de status con el mensaje en caso de error
            return['status' => false, 'msj' => 'La password es invalida debe tener minimo 6 y maximo 11 caracteres y debe tener un caracter mayuscula y un .  ej: Example12. .'];
        }

        // encripta la password una ves validada
        $password_hash = password_hash($password, PASSWORD_DEFAULT); 

        // asigna el valor al atributo del objeto si todo salio bien
        $this->usuario_password = $password_hash;

        // almacena el codigo en la variable para despues validar
        $codigo = trim($usuario['codigo'] ?? '');

        // valida el codigo si cumple con todos los requisitos
        if ($codigo === '' || !preg_match($expre_codigo, $codigo)) {
            // retorna un arry de status con el mensaje en caso de error
            return ['status' => false, 'msj' => 'El codigo es invalido debe tener 6 digitos numericos.'];
        }

        // asigna el valor al atributo del objeto si todo salio bien
        $this->codigo = $codigo;

        //almacena el token en la variable para despues validar
        $token = trim($usuario['token'] ?? '');

        // valida el token si cumple con todos los requisitos
        if ($token === ''  || strlen($token) !== 64) {
            
            // retorna un arry de status con el mensaje en caso de error
            return ['status' => false, 'msj' => 'El token es invalido.'];
        }

        // asigna el valor al atributo del objeto si todo salio bien
        $this->token = $token;

        // retorna true si todo fue validado y asignado correctamente
        return['status' => true, 'msj' => 'Datos validados y asignados correctamente.'];
    }

    // metodo que me valida y asigna los datos del objeto recibido para la funcion obtener
    private function setUsuarioID($usuario_json) {

         // valida si el json es string y lo descompone
        if (is_string($usuario_json)) {

            // se almacena el contenido del json en la variable usuario
            $usuario = json_decode($usuario_json, true);
            
            // valida que el json cumpla con el formato requerido
            if ($usuario === null) {

                // retorna un arry con el mensaje y el status
                return ['status' => false, 'msj' => 'JSON invalido.'];
            }
        }

        $expre_numeric = '/^\d+$/'; // para los numeros

        // almacena el id en la variable para despues validar
        $id = trim($usuario['id'] ?? '');
        // valida el rol si cumple con todos los requisitos
        if ($id === '' || !preg_match($expre_numeric, $id)) {
            //retorna un arry de status con el mensaje en caso de error 
            return['status' => false, 'msj' => 'El id es invalido intentenlo de nuevo.'];
        }

        // asigna el valor en el atributo del objeto si todo salio bien
        $this->usuario_id = $id;

        // retorna true si todo fue validado y asignado correctamente
        return['status' => true, 'msj' => 'Datos validados y asignados correctamente.']; 
    }

    private function setUsuarioToken($usuario_json) {

         // valida si el json es string y lo descompone
        if (is_string($usuario_json)) {

            // se almacena el contenido del json en la variable usuario
            $usuario = json_decode($usuario_json, true);
            
            // valida que el json cumpla con el formato requerido
            if ($usuario === null) {

                // retorna un arry con el mensaje y el status
                return ['status' => false, 'msj' => 'JSON invalido.'];
            }
        }

        // almacena el id en la variable para despues validar
        $tokens = trim($usuario['token'] ?? '');
        // valida el rol si cumple con todos los requisitos
        if ($tokens === '' ) {
            //retorna un arry de status con el mensaje en caso de error 
            return['status' => false, 'msj' => 'El token es invalido intentenlo de nuevo.'];
        }

        // asigna el valor en el atributo del objeto si todo salio bien
        $this->token = $tokens;

        // retorna true si todo fue validado y asignado correctamente
        return['status' => true, 'msj' => 'Datos validados y asignados correctamente.']; 
    }

    // ─── GETTERS ──────────────────────────────────────────────────────────────

    // para el id
    private function getID() {

        // retorna el id
        return $this->usuario_id;
    }

    // para el username
    private function getUsername() {

        // retorna el username
        return $this->usuario_name;
    }

    // para el email
    private function getEmail() {

        // retorna el email
        return $this->usuario_email;
    }

    // para el password
    private function getPassword() {

        //retorna el password
        return $this->usuario_password;
    }

    // para el rol
    private function getRol() {

        //retorna el rol
        return $this->usuario_rol;
    }

    //para el codigo
    private function getCodigo() {

        //retorna el codigo
        return $this->codigo;
    }

    //para el token
    private function getToken() {

        //retorna el token
        return $this->token;
    }  

    // funcion para manejar las acciones del usuario
    public function manejarAccion($action, $usuario_json = null) {

        switch ($action) {

            case 'registrar':

                // Valida y asigna datos del usuario, luego llama al método de registro
                $validacion = $this->setUsuarioData($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){

                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a registrar el usuario
                return $this->Registrar_Usuario();

            // termina
            break;

            case 'ingresar':

                // Valida y asigna datos del usuario, luego llama al método de inicio de sesión
                $validacion = $this->setUsuarioLoginData($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){ 
                    
                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a iniciar sesión
                return $this->Iniciar_Session();

            // termina
            break;

            case 'ingresarApi':

                // Valida y asigna datos del usuario, luego llama al método de inicio de sesión
                $validacion = $this->setUsuarioLoginData($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){ 
                    
                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a iniciar sesión
                return $this->Iniciar_SessionApi();

            // termina
            break;

            case 'verificarToken':

                // Valida y asigna datos del usuario, luego llama al método de inicio de sesión
                $validacion = $this->setUsuarioToken($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){ 
                    
                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a iniciar sesión
                return $this->Verificar_Token_Sesion();

            // termina
            break;

            case 'recuperar':

                // Valida y asigna datos del usuario, luego llama al método de inicio de sesión
                $validacion = $this->setEmailData($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){ 
                    
                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a iniciar sesión
                return $this->Recuperar_Usuario();

            // termina
            break;

            case 'cambiar':

                // valida asigna los datos
                $validacion = $this->setUsuarioPasswordData($usuario_json);
                
                // valida el status de la validacion
                if (!$validacion['status']) return $validacion;
                
                // llama r retorna la funcion
                return $this->Cambiar_Password();

            // termina
            break;

            case 'confirmar_email':

                // Valida y asigna datos del usuario, luego llama al método de inicio de sesión
                $validacion = $this->setConfirmarData($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){ 
                    
                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a iniciar sesión
                return $this->Confirmar_Email();

            // termina
            break;

            case 'reenviar_verificacion':

                // Valida y asigna datos del usuario, luego llama al método de inicio de sesión
                $validacion = $this->setEmailData($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){ 
                    
                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a iniciar sesión
                return $this->Reenviar_Verificacion();

            // termina
            break;

            case 'obtener':
                $validacion = $this->setUsuarioID($usuario_json);
                if (!$validacion['status']) return $validacion;
                return $this->Obtener_Usuario();
            break;

            case 'ultima_session':
                $this->Ultima_Session();

            break;

            default:

                // Si la acción no coincide con ningún caso, retorna mensaje de error
                return ['status' => false, 'msj' => 'Acción inválida.'];

            // termina
            break;
        }
    }

    // ─── MÉTODOS PRIVADOS ────────────────────────────────────────────────────

    // funcion para registrar un nuevo usuario en el sistema
// funcion para registrar un nuevo usuario en el sistema
private function Registrar_Usuario() {

    try {
        // usa la conexion compartida
        $conn = self::$connSeguridad;

        // inicia transaccion
        $conn->beginTransaction();

        // consulta para verificar que el username NO exista
        $querySelect = "SELECT id_usuario FROM usuarios WHERE nombre_usuario = :username";

        // prepara la consulta
        $stmtSelect = $conn->prepare($querySelect);

        // vincula los datos (CORREGIDO: unsername -> username)
        $stmtSelect->bindValue(':username', $this->getUsername());

        // ejecuta la consulta
        $stmtSelect->execute();

        // valida si ya existe el username
        if ($stmtSelect->rowCount() > 0) {

            // revierte transacción
            $conn->rollBack();

            // si el username ya existe, retorna mensaje de error
            return ['status' => false, 'msj' => 'El nombre de usuario ya existe.'];
        }

        // se genera un token de verificación único para el usuario
        $token_ver = bin2hex(random_bytes(32));

        // img por defecto
        $img_usuario = 'assets/img/perfiles/default.png';

        // consulta para insertar el usuario
        $queryInsert = "INSERT INTO usuarios (nombre_usuario, email_usuario, password_usuario, id_rol_usuario, avatar, email_verificado, fecha_registro) 
                        VALUES (:username, :email, :password, :id_rol, :img, 0, NOW())";

        // prepara la consulta
        $stmtInsert = $conn->prepare($queryInsert);

        // vincula los datos
        $stmtInsert->bindValue(':username', $this->getUsername());
        $stmtInsert->bindValue(':email', $this->getEmail());
        $stmtInsert->bindValue(':password', $this->getPassword());
        $stmtInsert->bindValue(':id_rol', $this->getRol());
        $stmtInsert->bindValue(':img', $img_usuario);

        // ejecuta la consulta 
        if (!$stmtInsert->execute()) {

            // revierte
            $conn->rollBack();
            
            // retorna msj de error
            return ['status' => false, 'msj' => 'Error al insertar usuario.'];
        }

        // obtiene el id del ultimo usuario registrado
        $id_usuario = $conn->lastInsertId();

        if (!$id_usuario) {

            // revierte
            $conn->rollBack();
            
            // retorna msj de error
            return ['status' => false, 'msj' => 'Error al obtener el ID del usuario.'];
        }

        // consulta para registrar el token 
        $query = 'INSERT INTO tokens (id_usuario, token, usado) 
                  VALUES (:id, :token, 1)';
        
        // prepara consulta
        $stmt = $conn->prepare($query);

        // vincula los datos (CORREGIDO: toke -> token)
        $stmt->bindValue(':id', $id_usuario, PDO::PARAM_INT);
        $stmt->bindValue(':token', $token_ver);

        // ejecuta la consulta
        if (!$stmt->execute()) {

            // revierte
            $conn->rollBack();

            // retorna msj de error
            return ['status' => false, 'msj' => 'Error al registrar token de verificación.'];
        }

        // CONFIRMAR TRANSACCIÓN (commit)
        $conn->commit();

        // define url completa
        $verUrl = "http://localhost/larence/index.php?url=autenticator&action=confirmar_email&ID=" . $id_usuario . "&token=" . $token_ver;
        
        // se almacena el resultado de la funcion enviar email
        $enviado = $this->enviarVerificacionEmail($this->getEmail(), $this->getUsername(), $verUrl);

        // valida el resultado
        if (!$enviado) {

            // retorna msj pero la cuenta ya fue creada
            return [
                'status'      => true,
                'id_usuario'  => $id_usuario,
                'msj'         => 'Cuenta creada. El correo no pudo enviarse (SMTP). Confirma manualmente.',
                'verify_url'  => $verUrl,
                'mail_failed' => true
            ];
        }

        // retorna msj de exito con el ID del usuario
        return [
            'status' => true, 
            'id_usuario' => $id_usuario,
            'msj' => 'Cuenta creada. Revisa tu correo para activarla.'
        ];

    } catch (PDOException $e) {

        // revierte transacción si está activa
        if (isset($conn) && $conn->inTransaction()) {

            // revierte
            $conn->rollBack();
        }

        // retorna msj de error con exception
        return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];

    }
}

    // funcion para inciar session en el sitema
    private function Iniciar_Session() {

        try {
        
            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // consulta para obtener el usuario
            $query = "SELECT u.*, r.nombre_rol 
                        FROM usuarios u 
                        LEFT JOIN roles r ON u.id_rol_usuario = r.id_rol 
                        WHERE u.nombre_usuario = :username AND u.status = 1 AND u.email_verificado = 1";

            // prepara la consulta
            $stmt = $conn->prepare($query);

            // vincula los datos
            $stmt->bindValue(':username', $this->getUsername());
            
            // ejecuta la consulta
            $stmt->execute();

            // valida si se ejecuto la consulta
            if ($stmt->rowCount() !== 1) {

                    // si no se encuentra el usuario o esta inactivo, retorna mensaje de error
                    return ['status' => false, 'msj' => 'Usuario no encontrado o inactivo .'];
                }

            // alamcena los daatos del usuario en una variable
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            return ['status' => true, 'msj' => 'Usuario encontrado.', 'data' => $data];

        } catch (PDOException $e) {
            
            // si ocurre un error en la consulta, retorna mensaje de error
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    private function Iniciar_SessionApi() {

        try {
        
            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // consulta para obtener el usuario
            $query = "SELECT u.*, r.nombre_rol 
                        FROM usuarios u 
                        LEFT JOIN roles r ON u.id_rol_usuario = r.id_rol 
                        WHERE u.nombre_usuario = :username AND u.status = 1 AND u.email_verificado = 1";

            // prepara la consulta
            $stmt = $conn->prepare($query);

            // vincula los datos
            $stmt->bindValue(':username', $this->getUsername());
            
            // ejecuta la consulta
            $stmt->execute();

            // valida si se ejecuto la consulta
            if ($stmt->rowCount() !== 1) {

                    // si no se encuentra el usuario o esta inactivo, retorna mensaje de error
                    return ['status' => false, 'msj' => 'Usuario no encontrado o inactivo .'];
                }

            // Generar un token único simple (o puedes usar JWT si lo prefieres más adelante)
            $token = bin2hex(random_bytes(32));

            // llama a la funcion para registrar el token en la base de datos
            $this->Registrar_Token_Sesion($this->getUsername(), $token);

            // alamcena los daatos del usuario en una variable
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            return ['status' => true, 'msj' => 'Usuario encontrado.', 'data' => $data, 'token' => $token];

        } catch (PDOException $e) {
            
            // si ocurre un error en la consulta, retorna mensaje de error
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    // funcion para verificar token de sesion del usuario desde la app o api
    private function Verificar_Token_Sesion() {

        $conn = self::$connSeguridad;
        
        try {
            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // consulta para verificar el token de sesion del usuario
            $query = "SELECT * FROM usuarios WHERE token_sesion = :token";

            // prepara la consulta
            $stmt = $conn->prepare($query);

            // vincula los datos
            $stmt->bindValue(':token', $this->token);

            // ejecuta la consulta
            $stmt->execute();

            // valida si se encontro el usuario con el token
            if ($stmt->rowCount() === 1) {
                // alamcena los daatos del usuario en una variable
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Token valido.', 'data' => $data];
            }

        } catch (PDOException $e) {
            
            // si ocurre un error en la consulta, retorna false
            return false;
        }
    }

    // funcion para registrar el token de sesion en la base de datos
    private function Registrar_Token_Sesion($username, $token) {

        try {
            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // consulta para actualizar el token de sesion del usuario
            $query = "UPDATE usuarios SET token_sesion = :token WHERE nombre_usuario = :username";

            // prepara la consulta
            $stmt = $conn->prepare($query);

            // vincula los datos
            $stmt->bindValue(':token', $token);
            $stmt->bindValue(':username', $username);

            // ejecuta la consulta
            return $stmt->execute();

        } catch (PDOException $e) {
            
            // si ocurre un error en la consulta, retorna false
            return false;
        }
    }

// ─── LIMITADOR DE INTENTOS DE LOGIN ────────────────────────────────────────

    // Verifica si el usuario está bloqueado por intentos fallidos
    public function Verificar_Bloqueo_Login($identificador) {

        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // consulta el bloqueo activo (restante en minutos calculado por MySQL)
            $query = "SELECT TIMESTAMPDIFF(MINUTE, NOW(), bloqueado_hasta) AS restante_min
                      FROM usuarios
                      WHERE nombre_usuario = :id AND bloqueado_hasta IS NOT NULL AND bloqueado_hasta > NOW()
                      LIMIT 1";

            // prepara la consulta
            $stmt = $conn->prepare($query);

            // vincula los datos
            $stmt->bindValue(':id', trim($identificador));

            // ejecuta la consulta
            $stmt->execute();

            // almacena la fila
            $fila = $stmt->fetch(PDO::FETCH_ASSOC);

            // si hay bloqueo activo, retorna los minutos restantes
            if ($fila) {
                return ['bloqueado' => true, 'restante_min' => (int) max(1, $fila['restante_min'])];
            }

            // sin bloqueo
            return ['bloqueado' => false, 'restante_min' => 0];

        } catch (PDOException $e) {

            // error log
            error_log('Error Verificar_Bloqueo_Login: ' . $e->getMessage());

            // ante un error interno, no bloquea el login
            return ['bloqueado' => false, 'restante_min' => 0];
        }
    }

    // Registra un intento fallido y bloquea por 30 min al alcanzar el máximo
    public function Registrar_Intento_Fallido($identificador) {

        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // almacena el identificador normalizado
            $id = trim($identificador);

            // incrementa el contador de intentos del usuario existente
            $queryUp = "UPDATE usuarios SET intentos_login = intentos_login + 1 WHERE nombre_usuario = :id";

            // prepara la consulta
            $stmtUp = $conn->prepare($queryUp);

            // vincula los datos
            $stmtUp->bindValue(':id', $id);

            // ejecuta la consulta
            $stmtUp->execute();

            // consulta el contador actual
            $queryCount = "SELECT intentos_login FROM usuarios WHERE nombre_usuario = :id LIMIT 1";

            // prepara la consulta
            $stmtCount = $conn->prepare($queryCount);

            // vincula los datos
            $stmtCount->bindValue(':id', $id);

            // ejecuta la consulta
            $stmtCount->execute();

            // almacena los intentos
            $intentos = (int) ($stmtCount->fetch(PDO::FETCH_ASSOC)['intentos_login'] ?? 0);

            // si alcanzó el límite, bloquea y reinicia el contador
            if ($intentos >= MAX_INTENTOS_LOGIN) {

                // consulta que bloquea
                $queryBlock = "UPDATE usuarios
                               SET intentos_login = 0, bloqueado_hasta = DATE_ADD(NOW(), INTERVAL " . (int) BLOQUEO_MINUTOS_LOGIN . " MINUTE)
                               WHERE nombre_usuario = :id";

                // prepara la consulta
                $stmtBlock = $conn->prepare($queryBlock);

                // vincula los datos
                $stmtBlock->bindValue(':id', $id);

                // ejecuta la consulta
                $stmtBlock->execute();

                // retorna el bloqueo
                return ['bloqueado' => true, 'restante_min' => (int) BLOQUEO_MINUTOS_LOGIN];
            }

            // no hubo bloqueo
            return ['bloqueado' => false, 'restante_min' => 0];

        } catch (PDOException $e) {

            // error log
            error_log('Error Registrar_Intento_Fallido: ' . $e->getMessage());

            // ante un error interno, no bloquea el login
            return ['bloqueado' => false, 'restante_min' => 0];
        }
    }

    // Elimina el registro de intentos tras un login exitoso
    public function Limpiar_Intentos_Login($identificador) {

        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // consulta que limpia los intentos y el bloqueo
            $query = "UPDATE usuarios SET intentos_login = 0, bloqueado_hasta = NULL WHERE nombre_usuario = :id";

            // prepara la consulta
            $stmt = $conn->prepare($query);

            // vincula los datos
            $stmt->bindValue(':id', trim($identificador));

            // ejecuta la consulta
            $stmt->execute();

        } catch (PDOException $e) {

            // error log
            error_log('Error Limpiar_Intentos_Login: ' . $e->getMessage());
        }
    }

// FUNCIONES PARA RECUPERA Y CAMBIAR PASSVWORD===========================

    // funcion para recuperar usuario
    private function Recuperar_Usuario() {
        
        try {
    
            // establece session
            $conn = self::$connSeguridad;

            // consulta para seleccionar el usuario
            $querySelect = 'SELECT id_usuario, nombre_usuario, status FROM usuarios
                WHERE LOWER(email_usuario) = LOWER(:email)
                LIMIT 1';

            // prepara la cinsulta
            $stmtSelect = $conn->prepare($querySelect);

            // vincula los datos
            $stmtSelect->bindValue(':email', $this->getEmail());
            
            // ejecuta la consulta
            $stmtSelect->execute();
            
            // valida si se ejecuto la consulta
            if ($stmtSelect->rowCount() === 0) {

                // error log
                error_log('[Recuperar] email no encontrado: ' . $this->usuario_email);
                
                // retorna msj de error
                return ['status' => false, 'msj' => 'No existe una cuenta con ese correo.'];
            }

            // almacena los datos
            $usuario = $stmtSelect->fetch(PDO::FETCH_ASSOC);

            // valida si la cuneta esta activa o no
            if ((int)$usuario['status'] === 0) {

                // retorna msj de error
                return ['status' => false, 'msj' => 'Esta cuenta está desactivada. Contacta al administrador.'];
            }

            //almacena el id del usuario
            $id = $usuario['id_usuario'];

            // Código alfanumérico 8 chars (sin caracteres ambiguos)
            $chars  = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';

            // inicializa la var
            $codigo = '';

            // bucle que asigna los valores
            for ($i = 0; $i < 8; $i++) {

                // defiine el codigo
                $codigo .= $chars[random_int(0, strlen($chars) - 1)];
            }

            // define el token
            $token  = bin2hex(random_bytes(32)); // 64 chars hex

            // Limpiar tokens anteriores
            try {

                // consulta que limpia 
                $queryDelet = "DELETE FROM tokens WHERE id_usuario = :id";

                // prepara la consulta
                $stmtDelet = $conn->prepare($queryDelet);

                // vincula los datos 
                $stmtDelet->bindValue(':id', $id);

                // ejecuta la consulta
                $stmtDelet->execute();
            } catch (PDOException $e) {

                // error log
                error_log('Error DELETE recuperar_codigo: ' . $e->getMessage());
                
                // retorna msj de error
                return ['status' => false, 'msj' => 'Error al limpiar tokens anteriores.'];
            }

            // Guardar nuevo registro usando el tiempo de MySQL para evitar diferencias de zona horaria
            try {

                // consuta para insertar
                $queryInsert = "
                    INSERT INTO tokens (id_usuario, codigo, token, expira, usado, fecha_creacion)
                    VALUES (:id, :codigo, :token, DATE_ADD(NOW(), INTERVAL 15 MINUTE), 1, NOW())
                ";

                // prepara la consulta
                $stmtInsert = $conn->prepare($queryInsert);

                // vincula los datos
                $stmtInsert->bindValue(':id', $id);
                $stmtInsert->bindValue(':codigo', $codigo);
                $stmtInsert->bindValue(':token', $token);

                // ejecuta la consulta
                $stmtInsert->execute();

            } catch (PDOException $e) {

                // error log
                error_log('Error INSERT recuperar_codigo: ' . $e->getMessage());
                
                // retorna msj de error
                return ['status' => false, 'msj' => 'Error al guardar el código de recuperación.'];
            }

            // URL privada con token embebido (solo accesible desde el email)
            $resetUrl = "http://localhost/larence/index.php?url=autenticator&action=verificar&id=". $usuario['id_usuario'] . "&token=" . $token;

            // alacena status de la funcion
            $enviado = $this->enviarCodigoEmail($this->usuario_email, $usuario['nombre_usuario'], $codigo, $resetUrl);

            // valida la var
            if (!$enviado) {

                // retorna msj de error
                return ['status' => false, 'msj' => 'No se pudo enviar el correo. Intenta de nuevo.'];
            }

            // retorna msj de exito
            return ['status' => true, 'msj' => 'Correo enviado. Revisa tu bandeja y sigue las instrucciones.', 'token' => $token];

        } catch (PDOException $e) {

            // error log 
            error_log('Error recuperación: ' . $e->getMessage());
            
            // retorna msj de error
            return ['status' => false, 'msj' => 'Error en base de datos.'];
        }
    }

    // fucion para cambiar la password
    private function Cambiar_Password() {

        try {
        
            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // inicia transaccion
            $conn->beginTransaction();

            // consulta para buscar por token valido
            $queryToke = "
                SELECT rc.id_usuario, rc.codigo
                FROM tokens rc
                JOIN usuarios u ON u.id_usuario = rc.id_usuario
                WHERE rc.token = :token AND rc.usado = 1 AND rc.expira > NOW() AND u.status = 1
                LIMIT 1
            ";

            // prepara la consulta
            $stmtToken = $conn->prepare($queryToke);

            // vincula los datos
            $stmtToken->bindValue(':token', $this->getToken());

            // ejecuta la consulta
            $stmtToken->execute();

            // valida si se ejecuto la consulta
            if ($stmtToken->rowCount() !== 1) {

                // revierte
                $conn->rollBack();
                
                // retorna msj de error
                return ['status' => false, 'msj' => 'El enlace es inválido, expiró o ya fue utilizado.'];
            }

            // almacna los datos
            $row = $stmtToken->fetch(PDO::FETCH_ASSOC);

            // Validar código
            if ($row['codigo'] !== $this->getCodigo()) {
                
                // revierte codigo
                $conn->rollBack();

                // retorna msj de error
                return ['status' => false, 'msj' => 'Código incorrecto.'];
            }

            // Marcar token como usado
            $queryUpdate = "UPDATE tokens SET usado = 0 WHERE token = :token";

            // preprara la consulta
            $stmtUpdate = $conn->prepare($queryUpdate);

            // vincula los datos
            $stmtUpdate->bindValue(':token', $this->getToken());

            // ejecuta la consulta
            $stmtUpdate->execute();

            // modificar contraseña
            $queryPW = "UPDATE usuarios SET password_usuario = :password WHERE id_usuario = :id";

            // prepara la consulta
            $stmtPW = $conn->prepare($queryPW);

            // vincula los datos
            $stmtPW->bindValue(':password', $this->getPassword());
            $stmtPW->bindValue(':id', $row['id_usuario']);

            // ejecuta y valida
            if (!$stmtPW->execute()) {

                //revierte
                $conn->rollBack();

                // retorna msj 
                return ['status' => false, 'msj' => 'Error al modificar contraseña.'];
            }

            // confira transaccion
            $conn->commit();

            //retorna msj de exito
            return ['status' => true, 'msj' => '¡Contraseña actualizada! Ahora puedes iniciar sesión.'];

        } catch (PDOException $e) {

        // valida si hay transaccion activa antes de revertir
        if (isset($conn) && $conn->inTransaction()) {

            // revierte
            $conn->rollBack();
        }

            //error log
            error_log('Error cambio password: ' . $e->getMessage());
            
            // retorna msj de error
            return ['status' => false, 'msj' => 'Error en base de datos.'];
        }
    }

    private function Confirmar_Email() {

        try {
        
            // usa la conexion compartida
            $conn  = self::$connSeguridad;

            // inicia transaccion
            $conn->beginTransaction();
            
            // consulta para selecionar el usuario
            $querySelect = 'SELECT id_usuario, nombre_usuario FROM usuarios
                            WHERE email_verificado = 0 AND id_usuario = :id AND status = 1';
                        
            // prepara la consulta
            $stmtSelect = $conn->prepare($querySelect);

            // vinculamos los datos
            $stmtSelect->bindValue(':id', $this->getID());

            // ejecuta la consulta
            $stmtSelect->execute();

            // almacena los datos del usuario
            $dataUsuario = $stmtSelect->fetch(PDO::FETCH_ASSOC);

            // Validar que el usuario existe
            if (!$dataUsuario) {

                // revierte
                $conn->rollBack();

                // retorna msj de error
                return ['status' => false, 'msj' => 'Usuario no encontrado o inactivo.'];
            }

            // consulta para seleccionar el token generado
            $querySelect2 = 'SELECT id_usuario, token FROM tokens
                            WHERE id_usuario = :id AND usado = 1';
                        
            // prepara la consulta
            $stmtSelect2 = $conn->prepare($querySelect2);

            // vinculamos los datos
            $stmtSelect2->bindValue(':id', $this->getID());

            // ejecuta la consulta
            $stmtSelect2->execute();

            // obtiene los datos del codigo
            $dataCodigo = $stmtSelect2->fetch(PDO::FETCH_ASSOC);

            // Validar que existe el token
            if (!$dataCodigo) {

                // revierte
                $conn->rollBack();

                // retorna msj de error
                return ['status' => false, 'msj' => 'No se encontró token de verificación para este usuario.'];
            }

             // Comparar tokens
            if ($this->getToken() === $dataCodigo['token']) {
                
                // Activar la cuenta
                $query = "UPDATE usuarios SET email_verificado = 1 WHERE id_usuario = :id";
                
                // prepara la consulta 
                $stmt = $conn->prepare($query);
                
                // vincula los datos
                $stmt->bindValue(':id', $this->getID());
                
                // ejeculta la consulta
                $stmt->execute();
                
                // marcar el token como usado (usado = 0)
                $queryUpdateToken = "UPDATE tokens SET usado = 0 WHERE id_usuario = :id";
                
                // prepara la cnsulta
                $stmtUpdate = $conn->prepare($queryUpdateToken);
                
                // vincula los datos
                $stmtUpdate->bindValue(':id', $this->getID());
                
                // ejecutala consulta
                $stmtUpdate->execute();
                
                // CONFIRMAR TRANSACCIÓN
                $conn->commit();
                
                // retorna msj de exito
                return [
                    'status' => true, 
                    'msj' => '¡Cuenta activada! Ya puedes iniciar sesión.'
                ];
                
            } else {

                // revierte 
                $conn->rollBack();
                
                // retorna msj de exito
                return ['status' => false, 'msj' => 'El enlace de verificación es inválido.'];
            }
            
        } catch (PDOException $e) {

            // valida si hay tranzaccion
            if (isset($conn) && $conn->inTransaction()) {
                
                // revierte
                $conn->rollBack();
            }

            // error log
            error_log('Error verificación: ' . $e->getMessage());
            
            // retorna msj de error
            return ['status' => false, 'msj' => 'Error interno al verificar el correo.'];
        }
    }

    // funcion para reenviar la verificacion de correo
    private function Reenviar_Verificacion() {

        try {
        
            // usa la conexion compartida
            $conn  = self::$connSeguridad;
            
            // obtiene el email
            $email = $this->getEmail();

            // valida el email
            if (empty($email)){
                
                // retorna msj de error
                return ['status' => false, 'msj' => 'Correo no proporcionado.'];
            }

            // consulta para optener email
            $query = "SELECT id_usuario, nombre_usuario, email_verificado FROM usuarios WHERE email_usuario = :email";
            
            // prepara la consulta
            $stmt = $conn->prepare($query);
            
            // vincula los datos
            $stmt->bindValue(':email', $email);
            
            // ejecuta
            $stmt->execute();

            // valida si se ejecuto la consulta 
            if ($stmt->rowCount() === 0){
                
                // retorna msj de error
                return ['status' => false, 'msj' => 'No existe cuenta con ese correo.'];
            }
            
            // almacena los datos 
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // valida el email si esta verificado
            if ($usuario['email_verificado'] == 1) {

                // retorna msj de error
                return ['status' => false, 'msj' => 'Esta cuenta ya está verificada.'];
            }

            // define nuevo token
            $nuevo_token = bin2hex(random_bytes(32));

            // consulta para insertar el nuevo token
            $queryCodigo = "UPDATE tokens SET token = :token WHERE id_usuario = :id";
            
            // prepara los datos
            $stmtCodigo = $conn->prepare($queryCodigo);

            // vincula los datos
            $stmtCodigo->bindValue(':token', $nuevo_token);
            $stmtCodigo->bindValue(':id', $usuario['id_usuario']);

            // ejecuta la consulta
            $stmtCodigo->execute();

            // define url
            $verUrl = "http://localhost/larence/index.php?url=autenticator&action=confirmar_email&ID=" . $usuario['id_usuario'] . "&token=" . $nuevo_token;
            
            // llama la funcion de enviar email
            $this->enviarVerificacionEmail($email, $usuario['nombre_usuario'], $verUrl);

            // retorna msj de exito
            return ['status' => true, 'msj' => 'Correo reenviado correctamente.'];

        } catch (PDOException $e) {

            // retorna msj de error
            return ['status' => false, 'msj' => 'Error al reenviar.'];
        }
    }

    private function Ultima_Session() {

    // Aseguramos que la conexión esté limpia antes de iniciar
    
    try {

        // usa la conexion compartida
        $conn = self::$connSeguridad;

        // ultima session
        $query = "UPDATE usuarios 
                  SET ultimo_acceso = NOW() 
                  WHERE id_usuario = :id AND status = 1";

        // Prepara
        $stmt = $conn->prepare($query);

        // Vincula de forma segura desde la sesión
        $stmt->bindValue(':id', $_SESSION['s_usuario']['id_usuario'], PDO::PARAM_INT);

        // Ejecuta
        $stmt->execute();

        // Retorna éxito si todo marchó bien
        return ['status' => true, 'msj' => 'Último acceso actualizado.'];

    } catch (PDOException $e) {

        // Retorna msj de error (puedes registrar $e->getMessage() en un log si estás en desarrollo)
        return ['status' => false, 'msj' => 'Error BD: ' . $e->getMessage()];
    }
}
    private function Obtener_Usuario() {
        try {
            $conn = self::$connSeguridad;
            $stmt = $conn->prepare("
                SELECT u.*, r.nombre_rol FROM usuarios u
                LEFT JOIN roles r ON u.id_rol_usuario = r.id_rol
                WHERE u.id_usuario = :id AND u.status = 1
            ");
            $stmt->bindValue(':id', $this->getID());
            $stmt->execute();
            if ($stmt->rowCount() === 1) {
                return ['status' => true, 'data' => $stmt->fetch(PDO::FETCH_ASSOC)];
            }
            return ['status' => false, 'msj' => 'Usuario no encontrado.'];
        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error BD.'];
        }
    }

    // ─── CONFIGURACIÓN DE CORREO ─────────────────────────────────────────────
    // Los valores se leen de config/config.php (a su vez definidos en .env).

    private function enviarEmail($to, $subject, $htmlBody, $altBody = '') {
        return $this->enviarConSMTP($to, $subject, $htmlBody, $altBody);
    }

    private function enviarConSMTP($to, $subject, $htmlBody, $altBody = '') {
        $vendorPath = __DIR__ . '/../../vendor/phpmailer/phpmailer/src';
        require_once $vendorPath . '/Exception.php';
        require_once $vendorPath . '/PHPMailer.php';
        require_once $vendorPath . '/SMTP.php';

        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        try {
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
            $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $htmlBody;
            $mail->AltBody = $altBody ?: strip_tags($htmlBody);
            $mail->send();
            return true;
        } catch (\PHPMailer\PHPMailer\Exception $e) {
            error_log('SMTP error: ' . $mail->ErrorInfo);
            return false;
        }
    }

    // ─── PLANTILLAS DE CORREO ─────────────────────────────────────────────────

    private function enviarVerificacionEmail($email, $username, $verUrl) {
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
            <p style='margin:6px 0 0;color:rgba(255,255,255,.8);font-size:13px;letter-spacing:2px;text-transform:uppercase;'>Confirmación de Cuenta</p>
          </td>
        </tr>
        <tr>
          <td style='padding:44px 48px 36px;'>
            <h2 style='margin:0 0 16px;color:#1a1b2b;font-size:22px;'>¡Hola, {$username}! 👋</h2>
            <p style='color:#4b5563;font-size:15px;line-height:1.7;'>
              Gracias por registrarte en <strong style='color:#cc1d1d;'>Natys</strong>.
              Solo falta un paso: confirma tu correo para activar tu cuenta.
            </p>
            <table width='100%' cellpadding='0' cellspacing='0'>
              <tr>
                <td align='center' style='padding:32px 0;'>
                  <a href='{$verUrl}' target='_blank' rel='noopener noreferrer' style='background:linear-gradient(135deg,#cc1d1d,#a30000);color:#fff;text-decoration:none;padding:18px 48px;border-radius:10px;font-size:16px;font-weight:700;box-shadow:0 4px 14px rgba(204,29,29,.4);display:inline-block;'>
                    ✅&nbsp; Confirmar mi cuenta
                  </a>
                </td>
              </tr>
            </table>
            <hr style='border:none;border-top:1px solid #e5e7eb;margin:0 0 20px;'>
            <p style='color:#6b7280;font-size:13px;'>Si el botón no funciona, copia este enlace:</p>
            <p style='word-break:break-all;'><a href='{$verUrl}' style='color:#cc1d1d;font-size:12px;'>{$verUrl}</a></p>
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
        return $this->enviarEmail($email, '✅ Confirma tu cuenta en Natys', $html,
            "Hola {$username}, confirma tu cuenta: {$verUrl}");
    }

    private function enviarCodigoEmail($email, $username, $codigo, $resetUrl) {
        $html = "
<!DOCTYPE html>
<html lang='es'><head><meta charset='UTF-8'></head>
<body style='margin:0;padding:0;background:#f0f2f5;font-family:Arial,Helvetica,sans-serif;'>
  <table width='100%' cellpadding='0' cellspacing='0' style='background:#f0f2f5;padding:40px 0;'>
    <tr><td align='center'>
      <table width='580' cellpadding='0' cellspacing='0' style='background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.10);'>
        <tr>
          <td style='background:linear-gradient(135deg,#cc1d1d,#8b0000);padding:36px 40px;text-align:center;'>
            <p style='margin:0 0 6px;font-size:38px;'>🍪</p>
            <h1 style='margin:0;color:#fff;font-size:26px;font-weight:800;'>La Larense C.A.</h1>
            <p style='margin:6px 0 0;color:rgba(255,255,255,.8);font-size:12px;letter-spacing:2px;text-transform:uppercase;'>Recuperación de Contraseña</p>
          </td>
        </tr>
        <tr>
          <td style='padding:40px 48px 16px;'>
            <h2 style='margin:0 0 16px;color:#1a1b2b;font-size:20px;'>Hola, {$username} 👋</h2>
            <p style='color:#4b5563;font-size:15px;line-height:1.7;margin:0 0 24px;'>
              Recibimos una solicitud para restablecer tu contraseña.
              Tu código de verificación es:
            </p>
            <div style='background:#f9fafb;border:2px dashed #cc1d1d;border-radius:12px;padding:28px;text-align:center;margin-bottom:28px;'>
              <p style='margin:0 0 8px;color:#6b7280;font-size:12px;text-transform:uppercase;letter-spacing:2px;'>Código de verificación</p>
              <span style='font-size:36px;font-weight:900;color:#cc1d1d;letter-spacing:8px;font-family:monospace;'>{$codigo}</span>
              <p style='margin:12px 0 0;color:#9ca3af;font-size:12px;'>Válido por <strong>15 minutos</strong></p>
            </div>
            <table width='100%' cellpadding='0' cellspacing='0'>
              <tr>
                <td align='center' style='padding:32px 0;'>
                  <a href='{$resetUrl}' target='_blank' rel='noopener noreferrer' style='background:linear-gradient(135deg,#cc1d1d,#a30000);color:#fff;text-decoration:none;padding:18px 48px;border-radius:10px;font-size:16px;font-weight:700;box-shadow:0 4px 14px rgba(204,29,29,.4);display:inline-block;'>
                    🔐&nbsp; Restablecce tu contraseña
                  </a>
                </td>
              </tr>
            </table>
            <hr style='border:none;border-top:1px solid #e5e7eb;margin:0 0 20px;'>
            <p style='color:#9ca3af;font-size:13px;text-align:center;'>Si no solicitaste esto, puedes ignorar este correo.<br>Tu contraseña no cambiará.</p>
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
        return $this->enviarEmail($email, '🔐 Tu código de recuperación — Natys', $html,
            "Hola {$username}, tu código es: {$codigo}. Cambia tu contraseña en: {$resetUrl}");
    }

    // ══════════════════════════════════════════════════════════
    // MÉTODO: Google_Buscar_o_Crear
    // Busca al usuario por email; si no existe, crea la cuenta
    // automáticamente con rol Usuario/Cliente (login con Google).
    // ══════════════════════════════════════════════════════════
    public function Google_Buscar_o_Crear($google_email) {

        if (empty($google_email)) {
            return ['status' => false, 'msj' => 'No se pudo obtener el correo de Google.'];
        }

        try {
            $conn = self::$connSeguridad;

            // Buscar usuario en BD por email
            $stmt = $conn->prepare("
                SELECT u.*, r.nombre_rol
                FROM usuarios u
                INNER JOIN roles r ON u.id_rol_usuario = r.id_rol
                WHERE u.email_usuario = :email AND u.status = 1
                LIMIT 1
            ");
            $stmt->bindValue(':email', $google_email);
            $stmt->execute();
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // Si no existe, crear cuenta automáticamente como Usuario/Cliente
            if (!$usuario) {
                $username_base = preg_replace('/[^a-zA-Z0-9_]/', '_', explode('@', $google_email)[0]);
                $username = '@' . substr($username_base, 0, 18) . '.';

                // Verificar que username no exista
                $checkStmt = $conn->prepare("SELECT COUNT(*) FROM usuarios WHERE nombre_usuario = :u");
                $checkStmt->bindValue(':u', $username);
                $checkStmt->execute();
                if ($checkStmt->fetchColumn() > 0) {
                    $username = '@' . substr($username_base, 0, 15) . '_' . rand(10,99) . '.';
                }

                // Obtener ID del rol "Usuario" o "Cliente"
                $rolStmt = $conn->prepare("SELECT id_rol FROM roles WHERE (LOWER(nombre_rol) = 'usuario' OR LOWER(nombre_rol) = 'cliente') AND status = 1 LIMIT 1");
                $rolStmt->execute();
                $rol = $rolStmt->fetch(PDO::FETCH_ASSOC);
                $id_rol = $rol['id_rol'] ?? 3;

                $pw_hash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
                $insertStmt = $conn->prepare("
                    INSERT INTO usuarios (nombre_usuario, email_usuario, password_usuario, id_rol_usuario, img_usuario, status)
                    VALUES (:nombre, :email, :pw, :rol, 'assets/img/perfiles/default.png', 1)
                ");
                $insertStmt->bindValue(':nombre', $username);
                $insertStmt->bindValue(':email',  $google_email);
                $insertStmt->bindValue(':pw',     $pw_hash);
                $insertStmt->bindValue(':rol',    $id_rol, PDO::PARAM_INT);
                $insertStmt->execute();

                // Releer el usuario recién creado
                $stmt->execute();
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

                // Si aún no existe algo salió mal
                if (!$usuario) {
                    $stmt2 = $conn->prepare("SELECT u.*, r.nombre_rol FROM usuarios u INNER JOIN roles r ON u.id_rol_usuario = r.id_rol WHERE u.email_usuario = :email LIMIT 1");
                    $stmt2->bindValue(':email', $google_email);
                    $stmt2->execute();
                    $usuario = $stmt2->fetch(PDO::FETCH_ASSOC);
                }
            }

            if (!$usuario) {
                return ['status' => false, 'msj' => 'Error al procesar tu cuenta de Google.'];
            }

            return ['status' => true, 'data' => $usuario];

        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error al procesar tu cuenta de Google.'];
        }
    }
}
