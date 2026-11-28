<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;
use \App\Natys\Helpers\ValidacionTrait;

class Modulo extends Conexion {

    use ValidacionTrait;

    // Atributos
    private $id_modulo;
    private $nombre_modulo;
    private $descripcion;
    private $tipo_modulo;
    private $ruta;
    private $icono;

    // construcor
    public function __construct() {
        parent::__construct();
    }

    private function setModuloData($categoria_json) {

    $datos = is_string($categoria_json) ? json_decode($categoria_json, true) : $categoria_json;

        foreach ($datos as $llave => $valor) {
            if (empty($valor)) {
                // Aquí manejas el error como prefieras (un die, una excepción, un return, etc.)
                return ['status' => false, 'msj' => "Error: no puede estar vacío los datos"];
            }
        }
        
        // Llamamos al validador dinámico del trait
        $res = $this->validarJsonDinamico($categoria_json, 'modulo');
        
        // Si no devuelve un 'true' estricto, es porque ocurrió un error de validación
        if ($res !== true) {
            return $res; 
        }

        // Si es true, extraemos los datos validados con seguridad utilizando el operador ??
        $this->id_modulo     = $this->datosValidados['id'] ?? $this->id_modulo;
        $this->nombre_modulo = $this->datosValidados['nombre'] ?? $this->nombre_modulo;
        $this->descripcion   = $this->datosValidados['descripcion'] ?? $this->descripcion;
        $this->tipo_modulo   = $this->datosValidados['tipoModulo'] ?? $this->tipo_modulo;
        $this->ruta          = $this->datosValidados['ruta'] ?? $this->ruta;
        $this->icono         = $this->datosValidados['icono'] ?? $this->icono;

        return ['status' => true, 'msj' => 'Datos validados y asignados correctamente.']; 
    }

    // GETTERS
    private function getModuloData($key = null) {
        // 1. Definimos el mapa completo de datos
        $datos = [
            'id'           => $this->id_modulo,
            'nombre'       => $this->nombre_modulo,
            'descripcion'       => $this->descripcion,
            'tipoModulo'       => $this->tipo_modulo,
            'ruta'       => $this->ruta,
            'icono'       => $this->icono
        ];

        // 2. Si pasaste una llave (ej: 'id') y esa llave existe en el array, devolvemos solo ese dato
        if ($key !== null && array_key_exists($key, $datos)) {
            return $datos[$key];
        }

        // 3. Si no pasaste ningún parámetro, devolvemos todo el array completo
        return $datos;
    }

    public function manejarAccion($accion, $modulo_json = null) {

        switch ($accion) {

            case 'registrar':

                $validacion = $this->setModuloData($modulo_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                return $this->Registrar_Modulo();
            break;

            case 'modificar':

                $validacion = $this->setModuloData($modulo_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                return $this->modificar_Modulo();

            break;

            case 'obtener':

                $validacion = $this->setModuloData($modulo_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                return $this->Obtener_Modulo();

            break;

            case 'eliminar':

                $validacion = $this->setModuloData($modulo_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }

                return $this->Eliminar_Modulo();

            break;

            case 'consultar':

                return $this->Mostrar_Modulos();
            break;

            default:
                return ['status' => false, 'msj' => 'Accion invalida'];
        }
    }

    // Valida la ruta: no vacía, no reservada (403/404), no solo números.
    // Devuelve un mensaje de error o null si es válida.
    private function validarRuta($ruta) {
        $ruta = trim((string)$ruta);
        if ($ruta === '') {
            return 'La ruta es requerida.';
        }
        if (ctype_digit($ruta)) {
            return 'La ruta no puede ser solo números.';
        }
        if ($ruta === '403' || $ruta === '404') {
            return 'Esa ruta está reservada y no se puede usar.';
        }
        return null;
    }

    // funcion para mostrar todos los modulos activos
    private function Mostrar_Modulos() {

        // para manejo de errores
        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // consulta sql
            $query = "SELECT id_modulo, nombre_modulo, descripcion, tipo_modulo, ruta, icono, status
                        FROM modulos
                        WHERE status = 1
                        ORDER BY id_modulo";

            // prepara la sentencia
            $stmt = $conn->prepare($query);

            // se ejecuta la sentencia
            $stmt->execute();

            // almacena el resultado de la sentencia
            $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // valida si existe y si es true
            if ($resultado) {

                // retorna un status
                return['status' => true, 'msj' => 'Modulos encontrados.', 'data' => $resultado];
            }

            // en caso de no encontrar
            else {

                // retorna el status de error
                return['status' => false, 'msj' => 'No se encontraron modulos.'];
            }
        }

        // en caso de error en la consulta
        catch(PDOException $e) {

            // imprime el error en el log
            error_log("Error de modulos: " . $e->getMessage());

            // retorna estatus de error
            return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
        }

        // para finalizar
    }

    // funcion para obtener un modulo por id
    private function Obtener_Modulo() {

        // para manejo de errores
        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // consulta sql
            $query = "SELECT id_modulo, nombre_modulo, descripcion, tipo_modulo, ruta, icono
                        FROM modulos
                        WHERE id_modulo = :id AND status = 1";

            // prepara la sentencia
            $stmt = $conn->prepare($query);

            // vincula
            $stmt->bindValue(':id', $this->getModuloData('id'));

            // se ejecuta la sentencia
            $stmt->execute();

            // almacena el resultado de la sentencia
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            // valida si existe y si es true
            if ($resultado) {

                // retorna un status
                return['status' => true, 'msj' => 'Modulo encontrado.', 'data' => $resultado, 'data_bitacora' => $resultado];
            }

            // en caso de no encontrar
            else {

                // retorna el status de error
                return['status' => false, 'msj' => 'No se encontro el modulo.'];
            }
        }

        // en caso de error en la consulta
        catch(PDOException $e) {

            // imprime el error en el log
            error_log("Error de modulos: " . $e->getMessage());

            // retorna estatus de error
            return['status' => false, 'msj' => 'Error intentelo mas tarde' . $e->getMessage()];
        }

        // para finalizar
    }

    // funcion para guardar un modulo
    private function Registrar_Modulo() {

        // la conexion es null por defecto

        // para manejo de errores
        try {

            // llamo la funcion y creo la conexion
            $conn = self::$connSeguridad;

            // inserta un modulo
            $query = "INSERT INTO modulos (nombre_modulo, descripcion, tipo_modulo, ruta, icono, status)
                                    VALUES (:nombre, :descripcion, :tipo, :ruta, :icono, 1)";

            // prepara la sentencia
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(':nombre', $this->getModuloData('nombre'));
            $stmt->bindValue(':descripcion', $this->getModuloData('descripcion'));
            $stmt->bindValue(':tipo', $this->getModuloData('tipoModulo'));
            $stmt->bindValue(':ruta', $this->getModuloData('ruta'));
            $stmt->bindValue(':icono', $this->getModuloData('icono'));

            // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                //retorna el status con el mensaje
                return['status' => true, 'msj' => 'Modulo registrado con exito.'];
            }
            else {

                // retorna un status de error con un mensaje
                return['status' => false, 'msj' => 'Error al registrar modulo.'];
            }

        } catch (PDOException $e) {

            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para modificar un modulo
    private function Modificar_Modulo() {

        // la conexion es null por defecto

        // para manejo de errores
        try {

            // llamo la funcion y creo la conexion
            $conn = self::$connSeguridad;

            // Obtener datos actuales antes de modificar (para bitacora)
            $query_select = "SELECT * FROM modulos
                                    WHERE id_modulo = :id
                                    AND status = 1";

            // prepara la consulta
            $stmt_select = $conn->prepare($query_select);

            // vincula los parametros
            $stmt_select->bindValue(':id', $this->getModuloData('id'));

            // ejecuta la sentencia
            $stmt_select->execute();

            // el array assoc se almacena en la var
            $datos_anteriores = $stmt_select->fetch(PDO::FETCH_ASSOC);

            // modificar un modulo
            $query = "UPDATE modulos
                        SET nombre_modulo = :nombre ,
                            descripcion = :descripcion ,
                            tipo_modulo = :tipo ,
                            ruta = :ruta ,
                            icono = :icono
                        WHERE id_modulo = :id ";

            // prepara la sentencia
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(':id', $this->getModuloData('id'));
            $stmt->bindValue(':nombre', $this->getModuloData('nombre'));
            $stmt->bindValue(':descripcion', $this->getModuloData('descripcion'));
            $stmt->bindValue(':tipo', $this->getModuloData('tipoModulo'));
            $stmt->bindValue(':ruta', $this->getModuloData('ruta'));
            $stmt->bindValue(':icono', $this->getModuloData('icono'));

            // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Modulo actualizado con exito.', 'data_bitacora' => $datos_anteriores];
            }
            else {

                // retorna un status de error con un mensaje
                return['status' => false, 'msj' => 'Error al modificar modulo.'];
            }

        } catch (PDOException $e) {

            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para eliminar (logico) un modulo
    private function Eliminar_Modulo() {

        // la conexion es null por defecto

        // para manejo de errores
        try {

            // llamo la funcion y creo la conexion
            $conn = self::$connSeguridad;

            // Obtener datos actuales antes de eliminar (para bitacora)
            $query_select = "SELECT * FROM modulos
                                    WHERE id_modulo = :id
                                    AND status = 1";

            // prepara la sentencia
            $stmt_select = $conn->prepare($query_select);

            // vincula los parametros
            $stmt_select->bindValue(':id', $this->getModuloData('id'));

            // ejecuta la sentencia
            $stmt_select->execute();

            // se almacena array asocc en la var
            $datos_anteriores = $stmt_select->fetch(PDO::FETCH_ASSOC);

            // actualiza el status del modulo (borrado logico)
            $query = "UPDATE modulos
                        SET status = 0
                        WHERE id_modulo = :id";

            // prepara la sentencia
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(":id", $this->getModuloData('id'));

            // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                // desactiva tambien los accesos asociados al modulo
                $query_accesos = "UPDATE accesos SET status = 0 WHERE id_modulo = :id";
                $stmt_accesos = $conn->prepare($query_accesos);
                $stmt_accesos->bindValue(":id", $this->getModuloData('id'));
                $stmt_accesos->execute();

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Modulo eliminado con exito.', 'data_bitacora' => $datos_anteriores];
            }
            else {

                // retorna un status de error con un mensaje
                return['status' => false, 'msj' => 'Modulo no eliminado error.'];
            }

        } catch (PDOException $e) {

            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

}

?>
