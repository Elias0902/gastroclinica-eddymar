<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;

class Permiso extends Conexion {

    // Atributos
    private $status;
    private $modulo;
    private $id;
    private $rol;
    private $permiso;
    private $nombre_permiso;
    private $tipo;

    // construcor
    public function __construct() {
        parent::__construct();
    }

    // SETTERS
    // Setters para los datos del permiso
    private function setPermisoData($permiso_json) {

        // valida el json
        if (is_string($permiso_json)) {

            //guarda el json
            $permiso = json_decode($permiso_json, true);
        }
        // en caso de error
        else {

            // retorna el estatus de mensaje
            return['status' => false, 'msj' => 'JSON invalido.'];
        }

       if (empty($permiso['modulo']) || empty($permiso['permiso']) || empty($permiso['rol'])) {

            // retorna status de error
            return ['status' => false, 'msj' => 'Permisos vacios.'];
        }

        // asidna el modulo
        $this->modulo = $permiso['modulo'];

        // asigna el permiso
        $this->permiso = $permiso['permiso'];

        // asigna el rol
        $this->rol = $permiso['rol'];

        // retorna true con el mensaje
        return['status' => true, 'msj' => 'Datos asignados correctamente.'];
    }

    private function setPermisoUpdateData($permiso_json) {

        // valida el json
        if (is_string($permiso_json)) {

            //guarda el json
            $permiso = json_decode($permiso_json, true);
        }
        // en caso de error
        else {

            // retorna el estatus de mensaje
            return['status' => false, 'msj' => 'JSON invalido.'];
        }

       if (empty($permiso['id_modulo']) || empty($permiso['id_permiso']) || empty($permiso['id_rol'])) {

            // retorna status de error
            return ['status' => false, 'msj' => 'Permisos vacios.'];
        }

        // asidna el modulo
        $this->modulo = $permiso['id_modulo'];

        // asigna el permiso
        $this->permiso = $permiso['id_permiso'];

        // asigna el rol
        $this->rol = $permiso['id_rol'];

        // asigna status
        $this->status = $permiso['status'];

        // retorna true con el mensaje
        return['status' => true, 'msj' => 'Datos asignados correctamente.'];
    }

    private function setPermisoRolData($permiso_json) {

        // valida el json
        if (is_string($permiso_json)) {

            //guarda el json
            $permiso = json_decode($permiso_json, true);
        }
        // en caso de error
        else {

            // retorna el estatus de mensaje
            return['status' => false, 'msj' => 'JSON invalido.'];
        }

       if (empty($permiso['id'])) {

            // retorna status de error
            return ['status' => false, 'msj' => 'Permisos vacios.'];
        }

        // asigna el rol
        $this->rol = $permiso['id'];

        // retorna true con el mensaje
        return['status' => true, 'msj' => 'Datos asignados correctamente.'];
    }

    private function setUsuarioPermisoToggleData($permiso_json) {

        if (is_string($permiso_json)) {
            $permiso = json_decode($permiso_json, true);
        } else {
            return['status' => false, 'msj' => 'JSON invalido.'];
        }

        if (empty($permiso['id_usuario']) || empty($permiso['id_modulo']) || !isset($permiso['id_permiso'])) {
            return ['status' => false, 'msj' => 'Datos incompletos.'];
        }

        $this->rol = $permiso['id_usuario'];
        $this->modulo = $permiso['id_modulo'];
        $this->permiso = $permiso['id_permiso'];
        $this->status = $permiso['status'];

        return['status' => true, 'msj' => 'Datos asignados correctamente.'];
    }

    private function setPermisoCrudData($permiso_json) {

        // valida el json
        if (is_string($permiso_json)) {

            //guarda el json
            $permiso = json_decode($permiso_json, true);
        }
        // en caso de error
        else {

            // retorna el estatus de mensaje
            return['status' => false, 'msj' => 'JSON invalido.'];
        }

        // valida que venga al menos un id (para obtener/modificar/eliminar)
        if (!empty($permiso['id'])) {
            $this->id = $permiso['id'];
        }

        // valida que el nombre no venga vacio (para registrar/modificar)
        if (array_key_exists('nombre', $permiso) && empty($permiso['nombre'])) {

            // retorna status de error
            return ['status' => false, 'msj' => 'El nombre del permiso no puede estar vacio.'];
        }

        // valida que el tipo venga vacio (para registrar/modificar)
        if (array_key_exists('tipo', $permiso) && $permiso['tipo'] !== null && $permiso['tipo'] !== '' && ($permiso['tipo'] !== 'CRUD' && $permiso['tipo'] !== 'Especial')) {

            // retorna status de error
            return ['status' => false, 'msj' => 'El tipo del permiso debe ser CRUD o Especial.'];
        }

        // asigna el nombre del permiso
        $this->nombre_permiso = $permiso['nombre'] ?? $this->nombre_permiso;

        // asigna el tipo del permiso
        $this->tipo = $permiso['tipo'] ?? $this->tipo;

        // retorna true con el mensaje
        return['status' => true, 'msj' => 'Datos asignados correctamente.'];
    }

    //GETTERS
    //getters para el modulo
    private function getModulo() {
        return $this->modulo;
    }

    // getters para el rol
    private function getRol() {
        return $this->rol;
    }

    // getters para el permiso
    private function getPermiso() {
        return $this->permiso;
    }

    // getters para el id del permiso (CRUD)
    private function getId() {
        return $this->id;
    }

    // getters para el nombre del permiso (CRUD)
    private function getNombrePermiso() {
        return $this->nombre_permiso;
    }

    // getters para el tipo del permiso (CRUD)
    private function getTipo() {
        return $this->tipo;
    }

    private function getStatus() {
        return $this->status;
    }

    //Indiferentemente sea la accion primero la funcion manejar accion llama a la
    //funcion setcliente data que validad todos los valores
    //luego de que todo los datos sean validados correctamente
    //verifica que la variable validacion que contiene el status de la funcion sea correcta
    //si es incorrecta retorna el status de mensajes de errores
    //si es correcta me llama la funcion correspondiente
    public function manejarAccion($accion, $permiso_json = null) {

        // dependiend de la accion
        switch ($accion) {

            case 'verificar':

                // asidna el resultado de la validacion
                $validacion = $this->setPermisoData($permiso_json);

                // valida el estado de la valicacion
                if (!$validacion['status']) {

                    // retorna el status de la validacion
                    return $validacion;
                }

                // llama el metodo en caso de axito y retorna el status del metodo
                return $this->Verificar_Permiso();
            break;

            case 'verificar_especial':

                $validacion = $this->setVerificarEspecialData($permiso_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                return $this->Verificar_Permiso_Especial();
            break;

            case 'modificar':

                // asidna el resultado de la validacion
                $validacion = $this->setPermisoUpdateData($permiso_json);

                // valida el estado de la valicacion
                if (!$validacion['status']) {

                    // retorna el status de la validacion
                    return $validacion;
                }

                // llama el metodo en caso de axito y retorna el status del metodo
                return $this->modificar_Permiso();
            break;

            case 'obtener':

                // asidna el resultado de la validacion
                $validacion = $this->setPermisoRolData($permiso_json);

                // valida el estado de la valicacion
                if (!$validacion['status']) {

                    // retorna el status de la validacion
                    return $validacion;
                }

                // llama el metodo en caso de axito y retorna el status del metodo
                return $this->Obtener_Permisos();
            break;

            case 'obtener_modulo':

                // asidna el resultado de la validacion
                $validacion = $this->setPermisoRolData($permiso_json);

                // valida el estado de la valicacion
                if (!$validacion['status']) {

                    // retorna el status de la validacion
                    return $validacion;
                }

                // llama el metodo en caso de axito y retorna el status del metodo
                return $this->Obtener_Permisos_Modulo();
            break;

            case 'obtener_usuarios':
                return $this->Obtener_Usuarios();
            break;

            case 'obtener_matriz_usuario':

                $validacion = $this->setPermisoRolData($permiso_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                return $this->Obtener_Matriz_Permisos_Usuario();
            break;

            case 'guardar_permiso_usuario':

                $validacion = $this->setUsuarioPermisoToggleData($permiso_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                return $this->Guardar_Permiso_Usuario();
            break;

            case 'consultar_permisos':

                // asigna el tipo (opcional: 'CRUD', 'Especial' o vacio = todos)
                $validacion = $this->setPermisoCrudData($permiso_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                return $this->Mostrar_Permisos($this->getTipo());
            break;

            case 'registrar_permiso':

                $validacion = $this->setPermisoCrudData($permiso_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                return $this->Registrar_Permiso();
            break;

            case 'obtener_permiso':

                $validacion = $this->setPermisoCrudData($permiso_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                return $this->Obtener_Permiso();
            break;

            case 'modificar_permiso':

                $validacion = $this->setPermisoCrudData($permiso_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                return $this->Modificar_Permiso_Nombre();
            break;

            case 'eliminar_permiso':

                $validacion = $this->setPermisoCrudData($permiso_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                return $this->Eliminar_Permiso();
            break;

            default:
                return ['status' => false, 'msj' => 'Accion invalida'];
        }
    }

    private function verificar_Permiso() {

        // para manejo de errores
        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // consulta sql
            $query = "SELECT a.status, p.nombre_permiso, m.nombre_modulo
                      FROM accesos a
                      JOIN modulos m ON a.id_modulo = m.id_modulo
                      JOIN permisos p ON a.id_permiso = p.id_permisos
                      WHERE a.id_rol = :rol
                      AND m.nombre_modulo = :modulo
                      AND p.nombre_permiso = :permiso
                      AND a.status = 1";

            // prepara la sentencia
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(":rol", $this->getRol());
            $stmt->bindValue(":modulo", $this->getModulo());
            $stmt->bindValue(":permiso", $this->getPermiso());

            // se ejecuta la sentencia
            $stmt->execute();

            // almacena el resultado de la sentencia
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            // valida si existe y si es true
            if ($resultado) {

                // retorna un status
                return['status' => true, 'msj' => 'Permiso concedido.'];
            }

            // en caso de no tener permiso
            else {

                // retorna el status de error
                return['status' => false, 'msj' => 'No tiene permiso.'];
            }
        }

        // en caso de error en la consulta
        catch(PDOException $e) {

            // imprime el error en la consola
            error_log("Error de permisos: " . $e->getMessage());

            // retorna estatus de error
            return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
        }

        // para finalizar
    }

    private function setVerificarEspecialData($permiso_json) {

        if (is_string($permiso_json)) {
            $permiso = json_decode($permiso_json, true);
        } else {
            return['status' => false, 'msj' => 'JSON invalido.'];
        }

        if (empty($permiso['modulo']) || empty($permiso['permiso']) || empty($permiso['id_usuario'])) {
            return ['status' => false, 'msj' => 'Permisos vacios.'];
        }

        $this->modulo = $permiso['modulo'];
        $this->permiso = $permiso['permiso'];
        $this->rol = $permiso['id_usuario'];

        return['status' => true, 'msj' => 'Datos asignados correctamente.'];
    }

    private function Verificar_Permiso_Especial() {

        try {

            $conn = self::$connSeguridad;

            $query = "SELECT pu.status
                        FROM permisos_usuario pu
                        JOIN modulos m ON pu.id_modulo = m.id_modulo
                        JOIN permisos p ON pu.id_permiso = p.id_permisos
                        WHERE pu.id_usuario = :usuario
                        AND m.nombre_modulo = :modulo
                        AND p.nombre_permiso = :permiso
                        AND pu.status = 1";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(":usuario", $this->getRol());
            $stmt->bindValue(":modulo", $this->getModulo());
            $stmt->bindValue(":permiso", $this->getPermiso());
            $stmt->execute();

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($resultado) {
                return['status' => true, 'msj' => 'Permiso especial concedido.'];
            } else {
                return['status' => false, 'msj' => 'No tiene permiso especial.'];
            }
        }
        catch(PDOException $e) {

            error_log("Error de permiso especial: " . $e->getMessage());
            return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
        }
    }

    private function Modificar_Permiso() {

        // para manejo de errores
        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // Iniciar transacción
            $conn->beginTransaction();

            // define estado
            $estado = $this->getStatus();

            // define rol
            $rol = $_SESSION['s_usuario']['id_rol_usuario'];

            //define usuario
            $user = $this->getRol();

            // valida que el superusuario no se quite permisos
            if($rol === $user && $estado == 0){

                // Revertir transacción
                $conn->rollBack();

                // retorna msj de error
                return ['status' => false, 'msj' => 'El Superusuario solo puede agregar permisos, no puede desactivarlos.'];
            }

            // consulta sql
            $query = "UPDATE accesos
                        SET status = :estado
                        WHERE id_permiso = :permiso
                        AND id_modulo = :modulo
                        AND id_rol = :rol";

            // prepara la sentencia
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(":rol", $this->getRol());
            $stmt->bindValue(":modulo", $this->getModulo());
            $stmt->bindValue(":permiso", $this->getPermiso());
            $stmt->bindValue(":estado", $this->getStatus());

            // se ejecuta la sentencia
            $stmt->execute();

            // Verificar cuántas filas fueron afectadas
            $filasAfectadas = $stmt->rowCount();

            // valida si se actualizó algún registro
            if ($filasAfectadas > 0) {

                // Confirmar transacción
                $conn->commit();

                // retorna un status
                return['status' => true, 'msj' => 'Permiso actualizado.'];
            }

            // verifica si la fila realmente no existe (evita duplicados si el status no cambió)
            $query_check = "SELECT 1 FROM accesos
                            WHERE id_permiso = :permiso
                            AND id_modulo = :modulo
                            AND id_rol = :rol
                            LIMIT 1";

            $stmt_check = $conn->prepare($query_check);
            $stmt_check->bindValue(":rol", $this->getRol());
            $stmt_check->bindValue(":modulo", $this->getModulo());
            $stmt_check->bindValue(":permiso", $this->getPermiso());
            $stmt_check->execute();

            // si la fila ya existe con el mismo estado, no hay nada que insertar
            if ($stmt_check->fetchColumn()) {

                // Confirmar transacción
                $conn->commit();

                // retorna un status
                return['status' => true, 'msj' => 'Permiso actualizado.'];
            }

            // la fila no existe (permiso nuevo sin acceso previo) -> se inserta
            $query_insert = "INSERT INTO accesos (id_rol, id_modulo, id_permiso, status)
                            VALUES (:rol, :modulo, :permiso, :estado)";

            // prepara la sentencia
            $stmt_insert = $conn->prepare($query_insert);

            // vincula los parametros
            $stmt_insert->bindValue(":rol", $this->getRol());
            $stmt_insert->bindValue(":modulo", $this->getModulo());
            $stmt_insert->bindValue(":permiso", $this->getPermiso());
            $stmt_insert->bindValue(":estado", $this->getStatus());

            // se ejecuta la sentencia
            if ($stmt_insert->execute()) {

                // Confirmar transacción
                $conn->commit();

                // retorna un status
                return['status' => true, 'msj' => 'Permiso actualizado.'];
            }

            // en caso de no tener permiso
            else {

                // Revertir transacción
                $conn->rollBack();

                // retorna el status de error
                return['status' => false, 'msj' => 'Error al modificar permiso.'];
            }
        }

        // en caso de error en la consulta
        catch(PDOException $e) {

            // Revertir transacción si está activa
            if (isset($conn) && $conn->inTransaction()) {

                // revierte
                $conn->rollBack();
            }

            // imprime el error en la consola
            error_log("Error de permisos: " . $e->getMessage());

            // retorna estatus de error
            return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
        }

        // para finalizar
    }

    private function Obtener_Permisos() {

            // para manejo de errores
            try {

                // usa la conexion compartida
                $conn = self::$connSeguridad;

                // consulta sql
                $query = "SELECT a.*, p.nombre_permiso, m.nombre_modulo
                            FROM accesos a
                            JOIN modulos m ON a.id_modulo = m.id_modulo
                            JOIN permisos p ON a.id_permiso = p.id_permisos
                            WHERE id_rol = :rol";

                // prepara la sentencia
                $stmt = $conn->prepare($query);

                // vincula los parametros
                $stmt->bindValue(":rol", $this->getRol());

                // se ejecuta la sentencia
                $stmt->execute();

                // almacena el resultado de la sentencia — siempre retorna todos los módulos
                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // valida si existe y si es true
                if ($resultado) {
                    return['status' => true, 'msj' => 'Permiso concedido.', 'data' => $resultado];
                } else {
                    return['status' => false, 'msj' => 'No tiene permiso.'];
                }
            }

            // en caso de error en la consulta
            catch(PDOException $e) {

                // imprime el error en la consola
                error_log("Error de permisos: " . $e->getMessage());

                // retorna estatus de error
                return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
            }

            // para finalizar
        }

    private function Obtener_Permisos_Modulo() {

            // para manejo de errores
            try {

                // usa la conexion compartida
                $conn = self::$connSeguridad;

                // consulta sql - obtiene módulos donde el rol tiene al menos un permiso activo
                $query = "SELECT a.id_rol,
                                 a.id_modulo,
                                 a.id_permiso,
                                 a.status,
                                 p.nombre_permiso,
                                 m.nombre_modulo,
                                 m.ruta
                            FROM accesos a
                            INNER JOIN modulos m ON a.id_modulo = m.id_modulo
                            INNER JOIN permisos p ON a.id_permiso = p.id_permisos
                            WHERE a.id_rol = :rol
                            AND a.status = 1
                            ORDER BY m.id_modulo";

                // prepara la sentencia
                $stmt = $conn->prepare($query);

                // vincula los parametros
                $stmt->bindValue(":rol", $this->getRol());

                // se ejecuta la sentencia
                $stmt->execute();

                // almacena el resultado de la sentencia
                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // valida si existe y si es true
                if ($resultado) {

                    // retorna un status con los módulos
                    return['status' => true, 'msj' => 'Módulos encontrados.', 'data' => $resultado];
                }

                // en caso de no tener módulos
                else {

                    // retorna el status de error
                    return['status' => false, 'msj' => 'No tiene módulos asignados.'];
                }
            }

            // en caso de error en la consulta
            catch(PDOException $e) {

                // imprime el error en la consola
                error_log("Error de módulos: " . $e->getMessage());

                // retorna estatus de error
                return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
            }

            // para finalizar
        }

    private function Obtener_Usuarios() {

            try {

                $conn = self::$connSeguridad;

                $query = "SELECT u.id_usuario, u.nombre_usuario, r.nombre_rol
                            FROM usuarios u
                            LEFT JOIN roles r ON u.id_rol_usuario = r.id_rol
                            WHERE u.status = 1
                            ORDER BY u.nombre_usuario";

                $stmt = $conn->prepare($query);
                $stmt->execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($resultado) {
                    return['status' => true, 'msj' => 'Usuarios encontrados.', 'data' => $resultado];
                } else {
                    return['status' => false, 'msj' => 'No hay usuarios activos.'];
                }
            }
            catch(PDOException $e) {

                error_log("Error de usuarios: " . $e->getMessage());
                return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
            }
        }

    private function Obtener_Matriz_Permisos_Usuario() {

            try {

                $conn = self::$connSeguridad;

                $modulosQuery = "SELECT id_modulo, nombre_modulo, ruta
                                   FROM modulos
                                  WHERE status = 1
                                    AND id_modulo IN (3, 6, 11)
                               ORDER BY FIELD(id_modulo, 3, 6, 11)";

                $stmtModulos = $conn->prepare($modulosQuery);
                $stmtModulos->execute();
                $modulos = $stmtModulos->fetchAll(PDO::FETCH_ASSOC);

                $especialesQuery = "SELECT id_permisos as id, nombre_permiso
                                      FROM permisos
                                     WHERE tipo = 'Especial'
                                  ORDER BY id_permisos";

                $stmtEspeciales = $conn->prepare($especialesQuery);
                $stmtEspeciales->execute();
                $permisosEspeciales = $stmtEspeciales->fetchAll(PDO::FETCH_ASSOC);

                $usuarioQuery = "SELECT pu.id_modulo, pu.id_permiso, pu.status
                                   FROM permisos_usuario pu
                                  WHERE pu.id_usuario = :usuario";

                $stmtUsuario = $conn->prepare($usuarioQuery);
                $stmtUsuario->bindValue(":usuario", $this->getRol());
                $stmtUsuario->execute();
                $permisosUsuario = $stmtUsuario->fetchAll(PDO::FETCH_ASSOC);

                return[
                    'status' => true,
                    'msj' => 'Datos encontrados.',
                    'data' => [
                        'modulos' => $modulos,
                        'permisos_especiales' => $permisosEspeciales,
                        'permisos_usuario' => $permisosUsuario
                    ]
                ];
            }
            catch(PDOException $e) {

                error_log("Error de matriz: " . $e->getMessage());
                return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
            }
        }

    private function Guardar_Permiso_Usuario() {

            try {

                $conn = self::$connSeguridad;
                $conn->beginTransaction();

                $idUsuario = $this->getRol();
                $idModulo  = $this->getModulo();
                $idPermiso = $this->getPermiso();
                $status    = $this->getStatus();

                $checkQuery = "SELECT id_permiso_usuario, status
                                 FROM permisos_usuario
                                WHERE id_usuario = :usuario
                                  AND id_modulo = :modulo
                                  AND id_permiso = :permiso";

                $stmtCheck = $conn->prepare($checkQuery);
                $stmtCheck->bindValue(":usuario", $idUsuario);
                $stmtCheck->bindValue(":modulo", $idModulo);
                $stmtCheck->bindValue(":permiso", $idPermiso);
                $stmtCheck->execute();
                $existing = $stmtCheck->fetch(PDO::FETCH_ASSOC);

                if ($existing) {

                    $updateQuery = "UPDATE permisos_usuario
                                       SET status = :status
                                     WHERE id_permiso_usuario = :id";

                    $stmtUpdate = $conn->prepare($updateQuery);
                    $stmtUpdate->bindValue(":status", $status);
                    $stmtUpdate->bindValue(":id", $existing['id_permiso_usuario']);
                    $stmtUpdate->execute();

                } else {

                    $insertQuery = "INSERT INTO permisos_usuario (id_usuario, id_modulo, id_permiso, status)
                                    VALUES (:usuario, :modulo, :permiso, :status)";

                    $stmtInsert = $conn->prepare($insertQuery);
                    $stmtInsert->bindValue(":usuario", $idUsuario);
                    $stmtInsert->bindValue(":modulo", $idModulo);
                    $stmtInsert->bindValue(":permiso", $idPermiso);
                    $stmtInsert->bindValue(":status", $status);
                    $stmtInsert->execute();
                }

                $conn->commit();
                return['status' => true, 'msj' => 'Permiso actualizado correctamente.'];
            }
            catch(PDOException $e) {

                if (isset($conn) && $conn->inTransaction()) {
                    $conn->rollBack();
                }

                error_log("Error de permiso usuario: " . $e->getMessage());
                return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
            }
        }

    private function Mostrar_Permisos($tipo = null) {

            try {

                $conn = self::$connSeguridad;

                // filtra por tipo si se indica (CRUD o Especial)
                if ($tipo !== null && $tipo !== '') {

                    $query = "SELECT id_permisos, nombre_permiso, tipo
                                FROM permisos
                                WHERE tipo = :tipo
                                ORDER BY id_permisos";

                    $stmt = $conn->prepare($query);
                    $stmt->bindValue(":tipo", $tipo);
                } else {

                    $query = "SELECT id_permisos, nombre_permiso, tipo
                                FROM permisos
                                ORDER BY id_permisos";

                    $stmt = $conn->prepare($query);
                }

                $stmt->execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($resultado) {
                    return['status' => true, 'msj' => 'Permisos encontrados.', 'data' => $resultado];
                } else {
                    return['status' => false, 'msj' => 'No se encontraron permisos.'];
                }
            }
            catch(PDOException $e) {

                error_log("Error de permisos: " . $e->getMessage());
                return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
            }
        }

    private function Registrar_Permiso() {

            try {

                $conn = self::$connSeguridad;

                $query = "INSERT INTO permisos (nombre_permiso, tipo)
                            VALUES (:nombre, :tipo)";

                $stmt = $conn->prepare($query);
                $stmt->bindValue(":nombre", $this->getNombrePermiso());
                $stmt->bindValue(":tipo", $this->getTipo() !== null ? $this->getTipo() : 'Especial');

                if ($stmt->execute()) {

                    // id del permiso recien creado para la bitacora
                    $id_nuevo = $conn->lastInsertId();

                    return['status' => true, 'msj' => 'Permiso registrado con exito.',
                           'data_bitacora' => ['id_permisos' => $id_nuevo, 'nombre_permiso' => $this->getNombrePermiso(), 'tipo' => $this->getTipo()]];
                } else {
                    return['status' => false, 'msj' => 'Error al registrar permiso.'];
                }
            }
            catch(PDOException $e) {

                error_log("Error registrar permiso: " . $e->getMessage());
                return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
            }
        }

    private function Obtener_Permiso() {

            try {

                $conn = self::$connSeguridad;

$query = "SELECT id_permisos, nombre_permiso, tipo
                        FROM permisos
                        WHERE id_permisos = :id";

                $stmt = $conn->prepare($query);
                $stmt->bindValue(":id", $this->getId());
                $stmt->execute();

                $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($resultado) {
                    return['status' => true, 'msj' => 'Permiso encontrado.', 'data' => $resultado, 'data_bitacora' => $resultado];
                } else {
                    return['status' => false, 'msj' => 'No se encontro el permiso.'];
                }
            }
            catch(PDOException $e) {

                error_log("Error obtener permiso: " . $e->getMessage());
                return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
            }
        }

    private function Modificar_Permiso_Nombre() {

            try {

                $conn = self::$connSeguridad;

                // Obtener datos actuales antes de modificar (para bitacora)
                $query_select = "SELECT id_permisos, nombre_permiso, tipo
                                  FROM permisos
                                  WHERE id_permisos = :id";

                $stmt_select = $conn->prepare($query_select);
                $stmt_select->bindValue(":id", $this->getId());
                $stmt_select->execute();
                $datos_anteriores = $stmt_select->fetch(PDO::FETCH_ASSOC);

                $query = "UPDATE permisos
                            SET nombre_permiso = :nombre,
                                tipo = :tipo
                            WHERE id_permisos = :id";

                $stmt = $conn->prepare($query);
                $stmt->bindValue(":id", $this->getId());
                $stmt->bindValue(":nombre", $this->getNombrePermiso());
                $stmt->bindValue(":tipo", $this->getTipo() !== null ? $this->getTipo() : 'Especial');

                if ($stmt->execute()) {
                    return['status' => true, 'msj' => 'Permiso actualizado con exito.', 'data_bitacora' => $datos_anteriores];
                } else {
                    return['status' => false, 'msj' => 'Error al modificar permiso.'];
                }
            }
            catch(PDOException $e) {

                error_log("Error modificar permiso: " . $e->getMessage());
                return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
            }
        }

    private function Eliminar_Permiso() {

            try {

                $conn = self::$connSeguridad;

                // Obtener datos actuales antes de eliminar (para bitacora)
                $query_select = "SELECT id_permisos, nombre_permiso, tipo
                                  FROM permisos
                                  WHERE id_permisos = :id";

                $stmt_select = $conn->prepare($query_select);
                $stmt_select->bindValue(":id", $this->getId());
                $stmt_select->execute();
                $datos_anteriores = $stmt_select->fetch(PDO::FETCH_ASSOC);

                if (!$datos_anteriores) {
                    return['status' => false, 'msj' => 'No se encontro el permiso.'];
                }

                // valida que el permiso no este asignado
                $query_ref = "SELECT (SELECT COUNT(*) FROM accesos WHERE id_permiso = :id)
                                    + (SELECT COUNT(*) FROM permisos_usuario WHERE id_permiso = :id) AS total";

                $stmt_ref = $conn->prepare($query_ref);
                $stmt_ref->bindValue(":id", $this->getId());
                $stmt_ref->execute();
                $total = (int)$stmt_ref->fetchColumn();

                if ($total > 0) {
                    return['status' => false, 'msj' => 'No se puede eliminar el permiso porque esta asignado a accesos o usuarios.'];
                }

                $query = "DELETE FROM permisos
                            WHERE id_permisos = :id";

                $stmt = $conn->prepare($query);
                $stmt->bindValue(":id", $this->getId());

                if ($stmt->execute()) {
                    return['status' => true, 'msj' => 'Permiso eliminado con exito.', 'data_bitacora' => $datos_anteriores];
                } else {
                    return['status' => false, 'msj' => 'Error al eliminar permiso.'];
                }
            }
            catch(PDOException $e) {

                error_log("Error eliminar permiso: " . $e->getMessage());
                return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
            }
        }

}

    ?>
