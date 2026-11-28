<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;
use App\Natys\Helpers\ValidacionTrait;

class Usuario extends Conexion {

    use ValidacionTrait; // Activamos el Trait dinámico

    // Atributos
    private $id_usuario;
    private $nombre_usuario;
    private $email_usuario;
    private $password_usuario;
    private $id_rol_usuario;
    private $status;
    private $token_verificacion;
    private $id_cliente;

    // Constructor
    public function __construct() {
        parent::__construct();
    }

    // SETTER para datos completos
    private function setUsuarioData($usuario_json) {
        // Normalizar entrada si es string JSON
        $datos = is_string($usuario_json) ? json_decode($usuario_json, true) : $usuario_json;

        if ($datos === null || !is_array($datos)) {
            return ['status' => false, 'msj' => 'JSON invalido.'];
        }

        // Expresiones regulares para validaciones específicas de usuario
        $expre_username = '/^[a-zA-Z0-9@_]+$/';
        $expre_email    = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
        $expre_password = '/^(?=.*[A-Z])(?=.*\.)[a-zA-Z0-9.]{6,}$/';
        $expre_numeric  = '/^\d+$/';

        // 1. Validar ID si está presente
        if (isset($datos['id']) || isset($datos['id_usuario'])) {
            $id = trim((string)($datos['id'] ?? $datos['id_usuario'] ?? ''));
            if ($id === '' || !preg_match($expre_numeric, $id) || (int)$id <= 0) {
                return ['status' => false, 'msj' => 'El id es invalido intentenlo de nuevo.'];
            }
            $this->id_usuario = (int)$id;
        }

        // 2. Validar Nombre de Usuario si está presente
        if (isset($datos['nombre']) || isset($datos['username'])) {
            $username = trim((string)($datos['nombre'] ?? $datos['username'] ?? ''));
            if ($username === '' || !preg_match($expre_username, $username) || strlen($username) > 20 || strlen($username) < 5) {
                return ['status' => false, 'msj' => 'EL nombre de usuario es invalido debe tener minimo 5 y maximo 20 caracteres y debe tener un @ y/o un _  ej:@usuario_123 .'];
            }
            $this->nombre_usuario = $username;
        }

        // 3. Validar Email si está presente
        if (isset($datos['email']) || isset($datos['email_usuario'])) {
            $email = trim((string)($datos['email'] ?? $datos['email_usuario'] ?? ''));
            if ($email === '' || !preg_match($expre_email, $email) || strlen($email) > 60 || strlen($email) < 7) {
                return ['status' => false, 'msj' => 'El email es invalido debe tener minimo 7 y maximo 60 caracteres y debe tener un @ y un .com  ej: example@email.com .'];
            }
            $this->email_usuario = $email;
        }

        // 4. Validar Password si está presente
        if (isset($datos['password']) || isset($datos['password_usuario'])) {
            $password = trim((string)($datos['password'] ?? $datos['password_usuario'] ?? ''));
            if ($password === '' || !preg_match($expre_password, $password) || strlen($password) > 11 || strlen($password) < 6) {
                return ['status' => false, 'msj' => 'La password es invalida debe tener minimo 6 y maximo 11 caracteres y debe tener un caracter mayuscula y un .  ej: Example12. .'];
            }
            $this->password_usuario = password_hash($password, PASSWORD_DEFAULT);
        }

        // 5. Validar Rol si está presente
        if (isset($datos['rol']) || isset($datos['id_rol']) || isset($datos['id_rol_usuario'])) {
            $rol = trim((string)($datos['rol'] ?? $datos['id_rol'] ?? $datos['id_rol_usuario'] ?? ''));
            if ($rol === '' || !preg_match($expre_numeric, $rol)) {
                return ['status' => false, 'msj' => 'El rol es invalido intentenlo de nuevo.'];
            }
            $this->id_rol_usuario = (int)$rol;
        }

        // 6. Validar ID Cliente si está presente
        if (isset($datos['id_cliente']) || isset($datos['cliente'])) {
            $idCliente = trim((string)($datos['id_cliente'] ?? $datos['cliente'] ?? ''));
            if ($idCliente === '' || !is_numeric($idCliente) || (int)$idCliente <= 0) {
                return ['status' => false, 'msj' => 'El rif es invalido'];
            }
            $this->id_cliente = (int)$idCliente;
        }

        return ['status' => true, 'msj' => 'Datos validados y asignados correctamente.'];
    }

    /**
     * Métodos setters auxiliares para compatibilidad directa
     */
    private function setUsuarioUpdateData($usuario_json) {
        return $this->setUsuarioData($usuario_json);
    }

    private function setUsuarioUsername($usuario_json) {
        return $this->setUsuarioData($usuario_json);
    }

    private function setUsuarioVincule($usuario_json) {
        return $this->setUsuarioData($usuario_json);
    }

    private function setUsuarioID($usuario_json) {
        return $this->setUsuarioData($usuario_json);
    }

    // GETTERS
    private function getUsuarioData($key = null) {
        $datos = [
            'id'       => $this->id_usuario,
            'nombre'   => $this->nombre_usuario,
            'email'    => $this->email_usuario,
            'password' => $this->password_usuario,
            'rol'      => $this->id_rol_usuario,
            'cliente'  => $this->id_cliente,
            'status'   => $this->status,
            'token'    => $this->token_verificacion
        ];

        if ($key !== null && array_key_exists($key, $datos)) {
            return $datos[$key];
        }

        return $datos;
    }

    // Getters individuales para compatibilidad interna
    private function getID() {
        return $this->getUsuarioData('id');
    }

    private function getCliente() {
        return $this->getUsuarioData('cliente');
    }

    private function getNombre() {
        return $this->getUsuarioData('nombre');
    }

    private function getEmail() {
        return $this->getUsuarioData('email');
    }

    private function getPassword() {
        return $this->getUsuarioData('password');
    }

    private function getRol() {
        return $this->getUsuarioData('rol');
    }

    // Manejador de acciones
    public function manejarAccion($action, $usuario_json = null) {
        switch ($action) {

            case 'registrar':
                $validacion = $this->setUsuarioData($usuario_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Registrar_Usuario();

            case 'obtener':
                $validacion = $this->setUsuarioData($usuario_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Obtener_Usuario();

            case 'modificar':
                $validacion = $this->setUsuarioData($usuario_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Modificar_Usuario();

            case 'eliminar':
                $validacion = $this->setUsuarioData($usuario_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Eliminar_Usuario();

            case 'eliminarUser':
                $validacion = $this->setUsuarioData($usuario_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Eliminar_Usuario_Ecommerce();

            case 'vincularUser':
                $validacion = $this->setUsuarioData($usuario_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Vincular_Usuario_Ecommerce();

            case 'consultar':
                return $this->Mostrar_Usuario();

            case 'consultarPDF':
                return $this->Mostrar_UsuarioPDF();

            case 'consultarUsuarioRolPDF':
                return $this->Mostrar_UsuarioRolPDF($usuario_json);

            case 'consultarUsuarioGrafica':
                return $this->Mostrar_UsuarioGrafica($usuario_json);

            default:
                return ['status' => false, 'msj' => 'Accion Invalida.'];
        }
    }

    // FUNCIONES PARA LOS METODOS
    private function Mostrar_Usuario() {

        try {
            $conn = self::$connSeguridad;

            $query = "SELECT u.*, r.nombre_rol
                        FROM usuarios u
                        LEFT JOIN roles r ON r.id_rol = u.id_rol_usuario
                        WHERE u.status = 1";

            $stmt = $conn->prepare($query);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Usuarios encontrados con exito.', 'data' => $data];
            } else {
                return ['status' => false, 'msj' => 'Usuarios no encontrados o inactivas'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Registra un nuevo usuario en la base de datos de seguridad
     */
    private function Registrar_Usuario() {

        try {
            $conn = self::$connSeguridad;
            $conn->beginTransaction();

            // Verificar si ya existe un usuario con ese nombre
            $dataUser = $this->Verificar_Existe_Usuario($conn, $this->getNombre());

            if ($dataUser) {
                $conn->rollBack();
                if ($dataUser['nombre_usuario'] == $this->getNombre()) {
                    return ['status' => false, 'msj' => 'Ya existe un usuario con ese nombre.'];
                }
            }

            // Datos por defecto para registro
            $img = 'assets/img/perfiles/default.png';
            $token_verificacion = bin2hex(random_bytes(32));
            $this->token_verificacion = $token_verificacion;

            if ($this->Insertar_Usuario($conn, $img, $token_verificacion)) {
                $conn->commit();
                return ['status' => true, 'msj' => 'Usuario Registrado con exito.'];
            } else {
                $conn->rollBack();
                return ['status' => false, 'msj' => 'Error al registar usuario.'];
            }

        } catch (PDOException $e) {
            if (isset($conn) && $conn->inTransaction()) {
                $conn->rollBack();
            }
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Verifica si ya existe un usuario con el nombre indicado
     */
    private function Verificar_Existe_Usuario($conn, $nombre) {
        try {
            $querySelect = "SELECT nombre_usuario FROM usuarios WHERE nombre_usuario = :nombre";
            $stmtSelect = $conn->prepare($querySelect);
            $stmtSelect->bindValue(':nombre', $nombre);
            $stmtSelect->execute();
            return $stmtSelect->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    /**
     * Inserta un nuevo registro de usuario
     */
    private function Insertar_Usuario($conn, $img, $token_verificacion) {
        try {
            $query = "INSERT INTO usuarios (nombre_usuario, password_usuario, email_usuario, id_rol_usuario, avatar, status, email_verificado, fecha_registro)
                    VALUES (:nombre, :pw, :email, :rol, :img, :status, :email_verificado, NOW())";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(':nombre', $this->getNombre());
            $stmt->bindValue(':pw', $this->getPassword());
            $stmt->bindValue(':email', $this->getEmail());
            $stmt->bindValue(':rol', $this->getRol());
            $stmt->bindValue(':img', $img);
            $stmt->bindValue(':status', 1);
            $stmt->bindValue(':email_verificado', 0);

            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    /**
     * Obtiene un registro de usuario por ID (permite reutilizar conexión activa)
     */
    private function Obtener_Usuario($connExistente = null) {

        try {
            $conn = $connExistente ?? self::$connSeguridad;

            $query = "SELECT *
                        FROM usuarios
                        WHERE id_usuario = :id AND status = 1";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(":id", $this->getID());

            if ($stmt->execute()) {
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($data) {
                    return ['status' => true, 'msj' => 'Usuario encontrado con exito.', 'data' => $data, 'data_bitacora' => $data];
                }
                return ['status' => false, 'msj' => 'Usuario no encontrado error.'];
            } else {
                return ['status' => false, 'msj' => 'Usuario no encontrado error.'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Modifica los datos de un usuario existente
     */
    private function Modificar_Usuario() {

        try {
            $conn = self::$connSeguridad;

            // Obtener datos actuales antes de modificar (para bitacora)
            $resObtener = $this->Obtener_Usuario($conn);
            $datos_anteriores = ($resObtener['status'] && isset($resObtener['data'])) ? $resObtener['data'] : null;

            if ($this->Actualizar_Usuario($conn)) {
                return ['status' => true, 'msj' => 'Usuario Actualizado con exito.', 'data_bitacora' => $datos_anteriores];
            } else {
                return ['status' => false, 'msj' => 'Error al modificar usuario.'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Ejecuta el UPDATE de datos de usuario
     */
    private function Actualizar_Usuario($conn) {
        try {
            $query = "UPDATE usuarios 
                        SET nombre_usuario = :nombre, 
                            email_usuario = :email,
                            id_rol_usuario = :rol,
                            password_usuario = :pw 
                        WHERE id_usuario = :id ";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(':id', $this->getID());
            $stmt->bindValue(':nombre', $this->getNombre());
            $stmt->bindValue(':email', $this->getEmail());
            $stmt->bindValue(':rol', $this->getRol());
            $stmt->bindValue(':pw', $this->getPassword());

            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    /**
     * Realiza borrado lógico de un usuario por ID
     */
    private function Eliminar_Usuario() {

        try {
            $conn = self::$connSeguridad;

            // Obtener datos actuales antes de eliminar (para bitacora)
            $resObtener = $this->Obtener_Usuario($conn);
            $datos_anteriores = ($resObtener['status'] && isset($resObtener['data'])) ? $resObtener['data'] : null;

            if ($this->Desactivar_Usuario($conn)) {
                return ['status' => true, 'msj' => 'Usuario Eliminado con exito.', 'data_bitacora' => $datos_anteriores];
            } else {
                return ['status' => false, 'msj' => 'Usuario no eliminado error.'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Ejecuta el borrado lógico de usuario
     */
    private function Desactivar_Usuario($conn) {
        try {
            $query = "UPDATE usuarios
                        SET status = 0
                        WHERE id_usuario = :id";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(":id", $this->getID());
            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    /**
     * Elimina físicamente un usuario por su nombre de usuario (utilizado en rollback de Ecommerce)
     */
    private function Eliminar_Usuario_Ecommerce() {

        try {
            $conn = self::$connSeguridad;

            if ($this->Eliminar_Usuario_Fisico($conn)) {
                return ['status' => true, 'msj' => 'Usuario Eliminado con exito.'];
            } else {
                return ['status' => false, 'msj' => 'Usuario no eliminado error.'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Ejecuta la eliminación física de un usuario por username
     */
    private function Eliminar_Usuario_Fisico($conn) {
        try {
            $query = "DELETE FROM usuarios WHERE nombre_usuario = :username";
            $stmt = $conn->prepare($query);
            $stmt->bindValue(":username", $this->getNombre());
            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    /**
     * Vincula un usuario existente con un ID de cliente (Ecommerce)
     */
    private function Vincular_Usuario_Ecommerce() {

        try {
            $conn = self::$connSeguridad;

            if ($this->Actualizar_Vinculo_Cliente($conn)) {
                return ['status' => true, 'msj' => 'Usuario Vinculado con exito.'];
            } else {
                return ['status' => false, 'msj' => 'Usuario no vinculado error.'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Actualiza el vínculo de un usuario con un cliente
     */
    private function Actualizar_Vinculo_Cliente($conn) {
        try {
            $query = "UPDATE usuarios SET id_cliente = :id_cliente WHERE nombre_usuario = :username";
            $stmt = $conn->prepare($query);
            $stmt->bindValue(":id_cliente", $this->getCliente());
            $stmt->bindValue(":username", $this->getNombre());
            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    // FUNCIONES PARA LOS REPORTES
    private function Mostrar_UsuarioPDF() {

        try {
            $conn = self::$connSeguridad;

            $query = "SELECT u.id_usuario as Nro, 
                            u.nombre_usuario as Usuario,
                            u.email_usuario as Email,
                            r.nombre_rol as Rol,
                            u.fecha_registro as Fecha
                        FROM usuarios u
                        INNER JOIN roles r ON r.id_rol = u.id_rol_usuario
                        WHERE u.status = 1";

            $stmt = $conn->prepare($query);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Usuarios encontrados con exito.', 'data' => $data];
            } else {
                return ['status' => false, 'msj' => 'Usuarios no encontrados o inactivas'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    private function Mostrar_UsuarioRolPDF($rol) {

        try {
            $conn = self::$connSeguridad;

            $query = "SELECT u.id_usuario as Nro, 
                            u.nombre_usuario as Usuario,
                            u.email_usuario as Email,
                            r.nombre_rol as Rol,
                            u.fecha_registro as Fecha
                        FROM usuarios u
                        INNER JOIN roles r ON r.id_rol = u.id_rol_usuario
                        WHERE u.status = 1 AND id_rol_usuario = :rol";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(':rol', $rol);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Usuarios encontrados con exito.', 'data' => $data];
            } else {
                return ['status' => false, 'msj' => 'Usuarios no encontrados o inactivas'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // FUNCIONES PARA LOS REPORTES ESTADISTICOS
    private function Mostrar_UsuarioGrafica($orden = null) {

        try {
            $conn = self::$connSeguridad;

            $query = "SELECT r.nombre_rol as Rol,
                            COUNT(u.id_usuario) as Total_Usuarios
                        FROM usuarios u
                        INNER JOIN roles r ON u.id_rol_usuario = r.id_rol
                        WHERE u.status = 1
                        GROUP BY r.id_rol, r.nombre_rol
                        ORDER BY Total_Usuarios DESC;";

            $stmt = $conn->prepare($query);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Usuarios encontrados con exito.', 'data' => $data];
            } else {
                return ['status' => false, 'msj' => 'Usuarios no encontrados o inactivas'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }
}
