<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;
use App\Natys\Helpers\ValidacionTrait;

class Rol extends Conexion {

use ValidacionTrait; // Activamos el Trait dinámico
    
    // Atributos
    private $id_rol;
    private $nombre_rol;
    private $descripcion_rol;

    // construcor
    public function __construct() {
        parent::__construct();
    }

    // SETTERS
    // Setters para los datos del permiso
    private function setRolData($rol_json) {

    $datos = is_string($rol_json) ? json_decode($rol_json, true) : $rol_json;

        foreach ($datos as $llave => $valor) {
            if (empty($valor)) {
                // Aquí manejas el error como prefieras (un die, una excepción, un return, etc.)
                return ['status' => false, 'msj' => "Error: no puede estar vacío los datos"];
            }
        }   
        
        // 1. El Trait valida dinámicamente la estructura para la entidad 'rol'
        $res = $this->validarJsonDinamico($rol_json, 'rol');
        
        // Si el Trait encuentra fallas en el JSON, formatos o tipos de datos, frena aquí
        if ($res !== true) {
            return $res; 
        }

        // 2. Mapeo inteligente con Null Coalescing (??)
        // Si el atributo no viene en el JSON, mantiene el valor que ya tenía el modelo
        $this->id_rol          = $this->datosValidados['id'] ?? $this->id_rol;
        $this->nombre_rol      = $this->datosValidados['nombre'] ?? $this->nombre_rol;
        $this->descripcion_rol = $this->datosValidados['descripcion'] ?? $this->descripcion_rol;

        return ['status' => true, 'msj' => 'Datos validados y asignados correctamente.']; 
    }

    //GETTERS
        private function getRolData($key = null) {
        // 1. Definimos el mapa completo de datos
        $datos = [
            'id'           => $this->id_rol,
            'nombre'       => $this->nombre_rol,
            'descripcion'       => $this->descripcion_rol
        ];

        // 2. Si pasaste una llave (ej: 'id') y esa llave existe en el array, devolvemos solo ese dato
        if ($key !== null && array_key_exists($key, $datos)) {
            return $datos[$key];
        }

        // 3. Si no pasaste ningún parámetro, devolvemos todo el array completo
        return $datos;
    }

    //Indiferentemente sea la accion primero la funcion manejar accion llama a la 
    //funcion setcliente data que validad todos los valores
    //luego de que todo los datos sean validados correctamente
    //verifica que la variable validacion que contiene el status de la funcion sea correcta 
    //si es incorrecta retorna el status de mensajes de errores 
    //si es correcta me llama la funcion correspondiente 
    public function manejarAccion($accion, $rol_json = null) {
        
        // dependiend de la accion
        switch ($accion) {

            case 'registrar':

                // asidna el resultado de la validacion
                $validacion = $this->setRolData($rol_json);

                // valida el estado de la valicacion
                if (!$validacion['status']) {

                    // retorna el status de la validacion
                    return $validacion;
                }

                // llama el metodo en caso de axito y retorna el status del metodo
                return $this->Registrar_Rol(); 
            break;    

            case 'modificar':

                // asidna el resultado de la validacion
                $validacion = $this->setRolData($rol_json);

                // valida el estado de la valicacion
                if (!$validacion['status']) {

                    // retorna el status de la validacion
                    return $validacion;
                }

                // llama el metodo en caso de axito y retorna el status del metodo
                return $this->modificar_Rol(); 
            break;

            case 'obtener':

                // asidna el resultado de la validacion
                $validacion = $this->setRolData($rol_json);

                // valida el estado de la valicacion
                if (!$validacion['status']) {

                    // retorna el status de la validacion
                    return $validacion;
                }

                // llama el metodo en caso de axito y retorna el status del metodo
                return $this->Obtener_Rol(); 
            break;

            case 'obtenerRol':

                // llama el metodo en caso de axito y retorna el status del metodo
                return $this->Mostrar_Roles(); 
            break;

            case 'eliminar':

                // asidna el resultado de la validacion
                $validacion = $this->setRolData($rol_json);

                // valida el estado de la valicacion
                if (!$validacion['status']) {

                    // retorna el status de la validacion
                    return $validacion;
                }

                // llama el metodo en caso de axito y retorna el status del metodo
                return $this->Eliminar_Rol(); 
            break;

            case 'consultar':

                // llama el metodo en caso de axito y retorna el status del metodo
                return $this->Mostrar_Rol(); 
            break;

            case 'obtenerRoles':

                // llama el metodo en caso de axito y retorna el status del metodo
                return $this->ObtenerRoles(); 
            break;

            default:
                return ['status' => false, 'msj' => 'Accion invalida'];
        }
    }

    // funcion para mostrar roles
    private function Mostrar_Rol() {
            
            // para manejo de errores
            try {

                // usa la conexion compartida
                $conn = self::$connSeguridad;

                // consulta sql
                $query = "SELECT * 
                            FROM roles
                            WHERE status = 1";

                // prepara la sentencia
                $stmt = $conn->prepare($query);

                // se ejecuta la sentencia  
                $stmt->execute();

                // almacena el resultado de la sentencia
                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // valida si existe y si es true
                if ($resultado) {

                    // retorna un status 
                    return['status' => true, 'msj' => 'Roles encontrados.', 'data' => $resultado];
                }
                    
                // en caso de no tener permiso
                else {

                    // retorna el status de error
                    return['status' => false, 'msj' => 'Error no se encontraron roles.'];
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

            private function Mostrar_Roles() {
            
            // para manejo de errores
            try {

                // usa la conexion compartida
                $conn = self::$connSeguridad;

                // consulta sql
                $query = "SELECT id_rol, nombre_rol,  status 
                            FROM roles
                            WHERE status = 1";

                // prepara la sentencia
                $stmt = $conn->prepare($query);

                // se ejecuta la sentencia  
                $stmt->execute();

                // almacena el resultado de la sentencia
                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // valida si existe y si es true
                if ($resultado) {

                    // retorna un status 
                    return['status' => true, 'msj' => 'Roles encontrados.', 'data' => $resultado];
                }
                    
                // en caso de no tener permiso
                else {

                    // retorna el status de error
                    return['status' => false, 'msj' => 'Error no se encontraron roles.'];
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

        // funcion para mostrar roles
    private function Obtener_Rol() {
            
            // para manejo de errores
            try {

                // usa la conexion compartida
                $conn = self::$connSeguridad;

                // consulta sql
                $query = "SELECT id_rol, 
                                nombre_rol,
                                descripcion
                            FROM roles
                            WHERE id_rol = :id AND status = 1";

                // prepara la sentencia
                $stmt = $conn->prepare($query);

                // vincula
                $stmt->bindValue(':id', $this->getRolData('id'));

                // se ejecuta la sentencia  
                $stmt->execute();

                // almacena el resultado de la sentencia
                $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

                // valida si existe y si es true
                if ($resultado) {

                    // retorna un status 
                    return['status' => true, 'msj' => 'Roles encontrados.', 'data' => $resultado, 'data_bitacora' => $resultado];
                }
                    
                // en caso de no tener permiso
                else {

                    // retorna el status de error
                    return['status' => false, 'msj' => 'Error no se encontraron roles.'];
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

        // funcion para guardar un rol
        private function Registrar_Rol() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connSeguridad;

            // inserta una categoria
            $query = "INSERT INTO roles (nombre_rol, descripcion)
                                            VALUES (:nombre, :descripcion)";

            // prepar la sentencia 
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(':nombre', $this->getRolData('nombre'));
            $stmt->bindValue(':descripcion', $this->getRolData('descripcion'));

             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {
                
                // OBTENER ID recién creado 
                $id_rol_nuevo = $conn->lastInsertId();
        
                // VERIFICAR y completar los accesos del rol (módulos activos x todos los permisos)
                $precarga = $this->Verificar_Accesos_Rol($id_rol_nuevo);

                // almacena msj del precarga
                $msj = $precarga['msj'];

                //retorna el status con el mensaje y los datos de usuario
                return['status' => true, 'msj' => 'Rol Registrado con exito.' . $msj];
            }
            else {

                // retorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Error al registar rol.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    private function ObtenerRoles() {
            
            // para manejo de errores
            try {

                // usa la conexion compartida
                $conn = self::$connSeguridad;

                // consulta sql
                $sql = "SELECT MIN(id_rol) as id_rol, nombre_rol, status FROM roles WHERE status = 1 GROUP BY nombre_rol ORDER BY nombre_rol";
                
                // prepara consulta
                $stmt = self::$connSeguridad->prepare($sql);

                //ejecuta consulta
                $stmt->execute();

                // almacena y retorna los datos
                return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            // retorna vacio
            return [];
        }
        
        // para finalizar
    }

        // funcion para modificar un rol
        private function Modificar_Rol() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connSeguridad;
            
            // Obtener datos actuales antes de modificar (para bitacora)
            $query_select = "SELECT * FROM roles 
                                    WHERE id_rol = :id 
                                    AND status = 1";

            // prepara la consulta
            $stmt_select = $conn->prepare($query_select);

            // vincula los parametros
            $stmt_select->bindValue(':id', $this->getRolData('id'));
            
            // ejecuta la sentencia
            $stmt_select->execute();

            // el arry assoc se almacena en la var
            $datos_anteriores = $stmt_select->fetch(PDO::FETCH_ASSOC);

            // modificar un rol
            $query = "UPDATE roles 
                        SET nombre_rol = :nombre ,
                            descripcion = :descripcion
                        WHERE id_rol = :id ";

            // prepara la sentencia 
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(':id', $this->getRolData('id'));
            $stmt->bindValue(':nombre', $this->getRolData('nombre'));
            $stmt->bindValue(':descripcion', $this->getRolData('descripcion'));
             
            // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                // VERIFICAR y completar los accesos faltantes del rol (módulos activos x todos los permisos)
                $precarga = $this->Verificar_Accesos_Rol($this->getRolData('id'));

                //retorna el status con el mensaje y los datos de usuario
                return['status' => true, 'msj' => 'Rol Actualizado con exito.' . $precarga['msj'], 'data_bitacora' => $datos_anteriores];
            }
            else {

                // retorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Error al modificar rol.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para elimanar un registro
    private function Eliminar_Rol() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connSeguridad;
            
            // Obtener datos actuales antes de eliminar (para bitacora)
            $query_select = "SELECT * FROM roles 
                                    WHERE id_rol = :id 
                                    AND status = 1";

            // oeroara la sentencia
            $stmt_select = $conn->prepare($query_select);

            // vincula los parametros
            $stmt_select->bindValue(':id', $this->getRolData('id'));

            // ejecuta la sentencia
            $stmt_select->execute();

            // se almacena arry asocc en la var
            $datos_anteriores = $stmt_select->fetch(PDO::FETCH_ASSOC);

            // actualiza el status la categoria
            $query = "UPDATE roles
                        SET status = 0
                        WHERE id_rol = :id";

            // prepar la sentencia 
            $stmt = $conn->prepare($query); 

            // vincula los parametros
            $stmt->bindValue(":id", $this->getRolData('id'));

             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Rol Eliminado con exito.', 'data_bitacora' => $datos_anteriores];
            }
            else {

                // retiorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Rol no eliminado error.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion que verifica y completa los accesos de un rol:
    // inserta solo los accesos faltantes (módulos activos x todos los permisos)
    // con status 0, respetando las filas que ya existen
    private function Verificar_Accesos_Rol($id_rol) {
    
        try {
            $conn = self::$connSeguridad;
            
            // Inserta los accesos que aún no existen para el rol
            // respeta los existentes gracias a NOT EXISTS
            $query = "INSERT INTO accesos (id_rol, id_modulo, id_permiso, status)
                        SELECT :id_rol, m.id_modulo, p.id_permisos, 0
                        FROM modulos m
                        CROSS JOIN permisos p
                        WHERE m.status = 1
                        AND NOT EXISTS (
                            SELECT 1 
                            FROM accesos a
                            WHERE a.id_rol = :id_rol
                            AND a.id_modulo = m.id_modulo
                            AND a.id_permiso = p.id_permisos
                        )";
            
            // prepara la sentencia
            $stmt = $conn->prepare($query);
            
            // vincula los parametros
            $stmt->bindValue(':id_rol', $id_rol, PDO::PARAM_INT);
            
            // ejecuta la consulta
            $stmt->execute();
            
            // cantidad de accesos completados
            $total_accesos = $stmt->rowCount();
            
            // msj de exito
            return [
                'status' => true, 
                'msj' => " Con $total_accesos accesos verificados/completados."
            ];
            
        } catch (PDOException $e) {

            // msj de error
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

}
    
?>