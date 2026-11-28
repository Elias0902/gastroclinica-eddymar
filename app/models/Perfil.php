<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;

class Perfil extends Conexion {

    // atributos
    private $id_usuario;
    private $password_usuario_actual;
    private $password_usuario_nueva;
    private $img_usuario;
    private $email_usuario_nuevo;

    // constructor
    public function __construct() {
        parent::__construct();
    }

    // SETTER
    // set para el id
    private function setUsuarioIDData($usuario_json) {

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
        $this->id_usuario = $id;

        // retorna true si todo fue validado y asignado correctamente
        return['status' => true, 'msj' => 'Datos validados y asignados correctamente.'];
    }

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

        $expre_password = '/^(?=.*[A-Z])(?=.*\.)[a-zA-Z0-9.]{6,}$/'; // para el password
        $expre_numeric = '/^\d+$/'; // para los numeros

        // almacena el id en la variable para despues validar
        $id = trim($usuario['id'] ?? '');

        // valida el rol si cumple con todos los requisitos
        if ($id === '' || !preg_match($expre_numeric, $id)) {

            //retorna un arry de status con el mensaje en caso de error
            return['status' => false, 'msj' => 'El id es invalido intentenlo de nuevo.'];
        }

        // asigna el valor en el atributo del objeto si todo salio bien
        $this->id_usuario = $id;

        // almacena la password en la variable para despues validar
        $password_actual = trim($usuario['password_actual'] ?? '');

        // valida la password si cumple con todos los requisitos
        if ($password_actual === '' || !preg_match($expre_password, $password_actual) || strlen($password_actual) > 11 || strlen($password_actual) < 6) {

            //retorna un arry de status con el mensaje en caso de error
            return['status' => false, 'msj' => 'La password es invalida debe tener minimo 6 y maximo 11 caracteres y debe tener un caracter mayuscula y un .  ej: Example12. .'];
        }

        // encripta la password una ves validada
        $password_hash_actual = $password_actual;

        // asigna el valor al atributo del objeto si todo salio bien
        $this->password_usuario_actual = $password_hash_actual;

        // almacena la password en la variable para despues validar
        $password_nueva = trim($usuario['password_nueva'] ?? '');

        // valida la password si cumple con todos los requisitos
        if ($password_nueva === '' || !preg_match($expre_password, $password_nueva) || strlen($password_nueva) > 11 || strlen($password_nueva) < 6) {

            //retorna un arry de status con el mensaje en caso de error
            return['status' => false, 'msj' => 'La password es invalida debe tener minimo 6 y maximo 11 caracteres y debe tener un caracter mayuscula y un .  ej: Example12. .'];
        }

        // encripta la password una ves validada
        $password_hash_nueva = password_hash($password_nueva, PASSWORD_DEFAULT);

        // asigna el valor al atributo del objeto si todo salio bien
        $this->password_usuario_nueva= $password_hash_nueva;

        // retorna true si todo fue validado y asignado correctamente
        return['status' => true, 'msj' => 'Datos validados y asignados correctamente.'];
    }

            private function setUsuarioImgData($usuario_json) {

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
        $this->id_usuario = $id;

        // almacena la password en la variable para despues validar
        $img = trim($usuario['img'] ?? '');

        // valida la password si cumple con todos los requisitos
        if ($img === '') {

            //retorna un arry de status con el mensaje en caso de error
            return['status' => false, 'msj' => 'La img es invalida.'];
        }

        // asigna el valor al atributo del objeto si todo salio bien
        $this->img_usuario = $img;

        // retorna true si todo fue validado y asignado correctamente
        return['status' => true, 'msj' => 'Datos validados y asignados correctamente.'];
    }

    //GETTER
    // getter para el id
    private function getID(){

        // retorna el valor
        return $this->id_usuario;
    }

    // para la password actual
    private function getPasswordActual(){

        // retorna el valor
        return $this->password_usuario_actual;
    }

    private function getPasswordNueva(){

        //retorna el valor
        return $this->password_usuario_nueva;
    }

    // para la img
    private function getImg(){

        // retorna el valor
        return $this->img_usuario;
    }

    // funcionpara manejar la funciones mediante el accion requeridad
    public function manejarAccion($action, $usuario_json = null){

        switch($action){

            case 'obtener_usuario':

                // Valida y asigna datos del usuario, luego llama al método de registro
                $validacion = $this->setUsuarioIDData($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){

                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a registrar el usuario
                return $this->ObtenerUsuario();

            // termina
            break;

            case 'ultimo_acceso':

                // Valida y asigna datos del usuario, luego llama al método de registro
                $validacion = $this->setUsuarioIDData($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){

                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a registrar el usuario
                return $this->ObtenerUltimoAcceso();

            // termina
            break;

            case 'modificar_img':

                // Valida y asigna datos del usuario, luego llama al método de registro
                $validacion = $this->setUsuarioImgData($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){

                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a modificar la img
                return $this->modificarImagen();

            // termina
            break;

            case 'eliminar_img':

                // Valida y asigna datos del usuario, luego llama al método de registro
                $validacion = $this->setUsuarioIDData($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){

                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a modificar la img
                return $this->EliminarImagen();

            // termina
            break;

            case 'cambiar_password':

                // Valida y asigna datos del usuario, luego llama al método de registro
                $validacion = $this->setUsuarioPasswordData($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){

                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a modificar la img
                return $this->CambiarPassword();

            // termina
            break;

            case 'cambiar_email':

                // Valida y asigna datos del usuario (id, password actual y nuevo email)
                $validacion = $this->setUsuarioEmailData($usuario_json);

                // Si la validación falla, retorna el mensaje de error
                if (!$validacion['status']){

                    // retorna
                    return $validacion;
                }

                // Si la validación es exitosa, procede a cambiar el correo
                return $this->CambiarEmail();

            // termina
            break;

        }

    }

    // set para el cambio de correo (id + password actual + email nuevo)
    private function setUsuarioEmailData($usuario_json) {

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

        // valida el id
        if ($id === '' || !preg_match($expre_numeric, $id)) {

            //retorna un arry de status con el mensaje en caso de error
            return['status' => false, 'msj' => 'El id es invalido intentenlo de nuevo.'];
        }

        // asigna el valor en el atributo del objeto
        $this->id_usuario = $id;

        // almacena la password actual (solo para verificarla contra la BD)
        $password_actual = trim($usuario['password_actual'] ?? '');

        // valida que no este vacia
        if ($password_actual === '') {

            //retorna un arry de status con el mensaje en caso de error
            return['status' => false, 'msj' => 'Debe indicar su contrasena actual.'];
        }

        // asigna el valor al atributo del objeto
        $this->password_usuario_actual = $password_actual;

        // almacena el email nuevo para validar
        $email_nuevo = strtolower(trim($usuario['email_nuevo'] ?? ''));

        // valida el formato del correo
        if ($email_nuevo === '' || !filter_var($email_nuevo, FILTER_VALIDATE_EMAIL) || strlen($email_nuevo) > 100) {

            //retorna un arry de status con el mensaje en caso de error
            return['status' => false, 'msj' => 'El correo nuevo es invalido. ej: usuario@correo.com'];
        }

        // asigna el valor al atributo del objeto
        $this->email_usuario_nuevo = $email_nuevo;

        // retorna true si todo fue validado y asignado correctamente
        return['status' => true, 'msj' => 'Datos validados y asignados correctamente.'];
    }

    // getter del email nuevo
    private function getEmailNuevo(){
        return $this->email_usuario_nuevo;
    }

    // funcion que cambia el correo del usuario
    private function CambiarEmail() {

        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // obtiene la password y el correo actual del usuario
            $sql = "SELECT password_usuario, email_usuario FROM usuarios
                    WHERE id_usuario = :id_usuario";

            // prepara la consulta
            $stmt = $conn->prepare($sql);

            // vincula los datos
            $stmt->bindValue(':id_usuario', $this->getID());

            // ejecuta la consulta
            $stmt->execute();

            // almacena los datos
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            // valida resultado
            if (!$resultado) {

                // retorna msj de error
                return ['status' => false, 'msj' => 'Usuario no encontrado'];
            }

            // verifica la contrasena actual con password_verify
            if (!password_verify($this->getPasswordActual(), $resultado['password_usuario'])) {

                // retorna msj de error
                return ['status' => false, 'msj' => 'Contrasena actual incorrecta'];
            }

            // valida que el correo nuevo sea distinto al actual
            if (strtolower($resultado['email_usuario']) === $this->getEmailNuevo()) {

                // retorna msj de error
                return ['status' => false, 'msj' => 'El correo nuevo es igual al actual'];
            }

            // valida que el correo no este en uso por otro usuario
            $sql = "SELECT id_usuario FROM usuarios
                    WHERE email_usuario = :email AND id_usuario != :id_usuario";

            // prepara la consulta
            $stmt = $conn->prepare($sql);

            // vincula los datos
            $stmt->bindValue(':email', $this->getEmailNuevo());
            $stmt->bindValue(':id_usuario', $this->getID());

            // ejecuta la consulta
            $stmt->execute();

            // valida si ya existe
            if ($stmt->rowCount() > 0) {

                // retorna msj de error
                return ['status' => false, 'msj' => 'Ese correo ya esta registrado por otro usuario'];
            }

            // actualiza el correo
            $sql = "UPDATE usuarios SET email_usuario = :email
                    WHERE id_usuario = :id_usuario";

            // prepara la consulta
            $stmt = $conn->prepare($sql);

            //vincula los datos
            $stmt->bindValue(':email', $this->getEmailNuevo());
            $stmt->bindValue(':id_usuario', $this->getID());

            // valida si se ejecuto la consulta
            if ($stmt->execute()) {

                // retorna msj de exito con el correo nuevo
                return ['status' => true, 'msj' => 'Correo cambiado correctamente', 'email' => $this->getEmailNuevo()];
            }
            else {

                // retorna msj error
                return ['status' => false, 'msj' => 'Error al cambiar el correo'];
            }
        } catch (PDOException $e) {

            // retorna msj de error con ecepcion
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    // metodo para obtener los datos del usuario
    private function ObtenerUsuario() {

        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // consulta para obtener el usuario
            $sql = "SELECT u.id_usuario, u.id_cliente, u.nombre_usuario, u.email_usuario,
                        u.id_rol_usuario, r.nombre_rol, u.avatar, b.fecha_bitacora
                    FROM usuarios u
                    LEFT JOIN roles r ON u.id_rol_usuario = r.id_rol
                    LEFT JOIN bitacoras b ON u.id_usuario = b.id_usuario AND b.accion = 'LOGIN'
                    WHERE u.id_usuario = :id_usuario AND u.status = 1
                    ORDER BY b.fecha_bitacora DESC
                    LIMIT 1";

            // prepara la cunsulta
            $stmt = $conn->prepare($sql);

            // vincula los datos
            $stmt->bindValue(':id_usuario', $this->getID());

            // ejecuta la consulta
            $stmt->execute();

            // almacena los datos
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            // valida el resultado
            if ($resultado) {

                // retornael resultado
                return ['status' => true, 'msj' => 'OK', 'data' => $resultado];

            } else {

                // retorna var session con datos del usuario
                return [
                    'id_usuario' => $this->getID(),
                    'nombre_usuario' => $_SESSION['s_usuario']['nombre_usuario'] ?? 'Usuario',
                    'email_usuario' => $_SESSION['s_usuario']['email_usuario'] ?? '',
                    'id_rol_usuario' => $_SESSION['s_usuario']['id_rol_usuario'] ?? 0,
                    'nombre_rol' => $_SESSION['s_usuario']['nombre_rol'] ?? '',
                    'img_usuario' => 'assets/img/perfiles/default.png',
                    'telefono_usuario' => null
                ];
            }
        } catch (PDOException $e) {

            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // metodo para obtener el ultimo acceso del usuario
    private function ObtenerUltimoAcceso() {

        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            $sql = "SELECT DATE_FORMAT(fecha_bitacora, '%Y-%m-%d %H:%i:%s') AS fecha_bitacora
                    FROM bitacoras
                    WHERE id_usuario = :id_usuario AND accion = 'LOGIN'
                    ORDER BY fecha_bitacora DESC
                    LIMIT 1";

            // prepara la consulta
            $stmt = $conn->prepare($sql);

            // vincula los datos
            $stmt->bindValue(':id_usuario', $this->getID());

            // ejecuta la consulta
            $stmt->execute();

            // almacena los datos
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            // valida el resultado
            if ($resultado) {

                // retorna valor
                return ['status' => true, 'msj' => 'OK', 'fecha_ultimo_acceso' => $resultado['fecha_bitacora']];
            }
            else {

                // reorna por defaul una fecha
                return ['status' => false, 'msj' => 'No registrado', 'fecha_ultimo_acceso' => date('Y-m-d H:i:s')];
            }
        } catch (PDOException $e) {

            // retorna por defaul una fecha
            return ['status' => false, 'msj' => 'Error en la consulta', 'fecha_ultimo_acceso' => date('Y-m-d H:i:s')];
        }
    }

    // metodo para modificar la imagen de perfil
    private function ModificarImagen() {

        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // consulta para altuliazar la img
            $sql = "UPDATE usuarios SET avatar = :img_usuario
                    WHERE id_usuario = :id_usuario";

            //prepara la consulta
            $stmt = $conn->prepare($sql);

            // vincula llos datos
            $stmt->bindValue(':img_usuario', $this->getImg());
            $stmt->bindValue(':id_usuario', $this->getID());

            // valida y ejecuta la consulta
            if ($stmt->execute()) {

                // retorna msj de exito
                return ['status' => true, 'msj' => 'Imagen actualizada correctamente'];
            }
            else {

                // retorna img de error
                return ['status' => false, 'msj' => 'Error al modificar la imagen'];
            }
        } catch (PDOException $e) {

            // retorna msj de error con ecepcion
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    // metodo para eliminar la imagen de perfil
    private function EliminarImagen() {

        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // consulta para eliminar la img
            $sql = "UPDATE usuarios SET avatar = 'assets/img/perfiles/default.png'
                    WHERE id_usuario = :id_usuario";

            // prepara la consulta
            $stmt = $conn->prepare($sql);

            // vincula los datos
            $stmt->bindValue(':id_usuario', $this->getID());

            // valida si se ejecuto la consulta
            if ($stmt->execute()) {

                // retorna msj de exito
                return ['status' => true, 'msj' => 'Imagen eliminada correctamente'];
            }
            else {

                // retorna msj de error
                return ['status' => false, 'msj' => 'Error al eliminar la imagen'];
            }
        } catch (PDOException $e) {

            // retorna msj de error con ecepcion
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    // metodo para cambiar la contrasena
    private function CambiarPassword() {

        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // verifica la contrasena actual
            $sql = "SELECT password_usuario FROM usuarios
                    WHERE id_usuario = :id_usuario";

            // prepara la consulta
            $stmt = $conn->prepare($sql);

            // vincula los datos
            $stmt->bindValue(':id_usuario', $this->getID());

            // ejecuta la consulta
            $stmt->execute();

            // almacena los datos
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            // valida resultado
            if (!$resultado) {

                // retorna msj de error
                return ['status' => false, 'msj' => 'Usuario no encontrado'];
            }

            // verifica la contrasena actual con password_verify
            if (!password_verify($this->getPasswordActual(), $resultado['password_usuario'])) {

                // retorna msj de error
                return ['status' => false, 'msj' => 'Contrasena actual incorrecta'];
            }

            // actualiza la contrasena
            $sql = "UPDATE usuarios SET password_usuario = :password
                    WHERE id_usuario = :id_usuario";

            // prepara la consulta
            $stmt = $conn->prepare($sql);

            //vincula los datos
            $stmt->bindValue(':password', $this->getPasswordNueva());
            $stmt->bindValue(':id_usuario', $this->getID());

            // valida si se ejecuto la consulta
            if ($stmt->execute()) {

                // retorn msj de exito
                return ['status' => true, 'msj' => 'Contrasena cambiada correctamente'];
            }
            else {

                // retorna msj error
                return ['status' => false, 'msj' => 'Error al cambiar la contrasena'];
            }
        } catch (PDOException $e) {

            // retorna msj de error con ecepcion
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    // metodo para obtener los datos del cliente
    private function ObtenerDatosCliente($id_usuario) {
        try {

            // obtener id_cliente del usuario
            $sql = "SELECT id_cliente FROM usuarios WHERE id_usuario = :id_usuario";
            $stmt = self::$connSeguridad->prepare($sql);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->execute();

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$resultado || empty($resultado['id_cliente'])) {
                return null;
            }

            $id_cliente = $resultado['id_cliente'];

            // obtener datos del cliente de la base de datos de negocio
            $sql = "SELECT id_cliente, tipo_id, nombre_cliente, direccion_cliente,
                           tlf_cliente, estado_cliente
                    FROM clientes
                    WHERE id_cliente = :id_cliente AND status = 1";

            $stmt = self::$connNegocio->prepare($sql);
            $stmt->bindParam(':id_cliente', $id_cliente, PDO::PARAM_INT);
            $stmt->execute();

            $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

            return $cliente;
        } catch (PDOException $e) {
            return null;
        }
    }
}

?>
