<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;
use App\Natys\Helpers\ValidacionTrait;

class Moneda extends Conexion {

    use ValidacionTrait; // Activamos el Trait dinámico

    // Atributos
    private $id_moneda;
    private $nombre_moneda;
    private $descripcion_moneda;

    // construcor
    public function __construct() {
        parent::__construct();
    }

    // SETTERS
    // setters para moneda
    private function setMonedaData($moneda_json){

    $datos = is_string($moneda_json) ? json_decode($moneda_json, true) : $moneda_json;

        foreach ($datos as $llave => $valor) {
            if (empty($valor)) {
                // Aquí manejas el error como prefieras (un die, una excepción, un return, etc.)
                return ['status' => false, 'msj' => "Error: no puede estar vacío los datos"];
            }
        }   

         // 1. Validar usando el trait
    $res = $this->validarJsonDinamico($moneda_json, 'moneda');
    
    // Si no devuelve 'true', es porque hubo error de validación
    if ($res !== true) {
        return $res;
    }

    // 2. Extraer datos validados
    $datos = $this->datosValidados;

    // 3. Asignar propiedades del modelo
    $this->id_moneda    = $datos['id'] ?? '';
    $this->nombre_moneda    = $datos['nombre'] ?? '';
    $this->descripcion_moneda = $datos['descripcion'] ?? '';

    return [
        'status' => true,
        'msj' => 'Datos validados y asignados correctamente.'
    ];
}

    // GETTERS
    //getters para el id
    private function getMonedaData($key = null) {
        // 1. Definimos el mapa completo de datos
        $datos = [
            'id'           => $this->id_moneda,
            'nombre'       => $this->nombre_moneda,
            'descripcion'       => $this->descripcion_moneda
        ];

        // 2. Si pasaste una llave (ej: 'id') y esa llave existe en el array, devolvemos solo ese dato
        if ($key !== null && array_key_exists($key, $datos)) {
            return $datos[$key];
        }

        // 3. Si no pasaste ningún parámetro, devolvemos todo el array completo
        return $datos;
    }

    // Esta se encarga de procesar los action indiferentemente cual sea llama la funcion de 
    // validacio y luego al metodo correspondiente al action
    // donde primero recibe el action como primer parametro que son los de agregar etc.. 
    // y el objeto json como segundo parametro para las validaciones y asiganciones al objeto 
    public function manejarAccion($action, $moneda_json = null) {

        // maneja el action y carga la funcion correspondiente a la action
        switch($action){

            case 'registrar':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setMonedaData($moneda_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->Registrar_Moneda();

            // termina el script    
            break;

            case 'obtener':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setMonedaData($moneda_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->Obtener_Moneda();

            // termina el script    
            break;

            case 'modificar':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setMonedaData($moneda_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->modificar_Moneda();

            // termina el script    
            break;

            case 'eliminar':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setMonedaData($moneda_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->Eliminar_Moneda();

            // termina el script    
            break;

            case 'consultar':

                // llama la funcion y retorna los datos
                return $this->Mostrar_Moneda();

            // termina el script
            break;

            default:

                // retorna un mensaje de error en caso de no existir la accion
                return['status' => false, 'msj' => 'Accion Invalida.'];

            // termina el script
            break;
        }
    }

    // funcion para consultar unidades de medida
    private function Mostrar_Moneda() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connNegocio;

            // consulta los productos activos en la base de datos
            $query = "SELECT *
                        FROM monedas
                        WHERE status = 1"; //valida el estado si esta activo

            // prepar la sentencia 
            $stmt = $conn->prepare($query);

            // ejecuta la sentencia
            $stmt->execute(); 

             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->rowCount() > 0) {

                // almacena los datos extraidos de la base de datos 
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Monedas encontradas con exito.', 'data' => $data];
            }
            else {

                // retorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Monedas no encontradas o inactivas'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para registrar categoria
    private function Registrar_Moneda() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connNegocio;

            // inserta una categoria
            $query = "INSERT INTO monedas (nombre_moneda, descripcion_moneda)
                                            VALUES (:nombre, :descripcion)";

            // prepar la sentencia 
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(':nombre', $this->getMonedaData('nombre'));
            $stmt->bindValue(':descripcion', $this->getMonedaData('descripcion'));
             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                //retorna el status con el mensaje y los datos de usuario
                return['status' => true, 'msj' => 'Moneda registrada con exito.'];
            }
            else {

                // retorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Error al registrar moneda.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para obtener un registro
    private function Obtener_Moneda() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connNegocio;

            // actualiza el status la categoria
            $query = "SELECT *
                        FROM monedas
                        WHERE id_moneda = :id AND status = 1";

            // prepar la sentencia 
            $stmt = $conn->prepare($query); 

            // vincula los parametros
            $stmt->bindValue(":id", $this->getMonedaData('id'));

             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                // obtiene los datos de la consulta
                $data = $stmt->fetch(PDO::FETCH_ASSOC);

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Moneda encontrada con exito.', 'data' => $data, 'data_bitacora' => $data];
            }
            else {

                // retiorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Moneda no encontrada error.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para modificar categoria
    private function Modificar_Moneda() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connNegocio;

            // Obtener datos actuales antes de eliminar (para bitacora)
            $query_select = "SELECT * FROM monedas 
                                    WHERE id_moneda = :id 
                                    AND status = 1";

            // oeroara la sentencia
            $stmt_select = $conn->prepare($query_select);

            // vincula los parametros
            $stmt_select->bindValue(':id', $this->getMonedaData('id'));

            // ejecuta la sentencia
            $stmt_select->execute();

            // se almacena arry asocc en la var
            $datos_anteriores = $stmt_select->fetch(PDO::FETCH_ASSOC);

            // inserta una categoria
            $query = "UPDATE monedas 
                        SET nombre_moneda = :nombre, 
                        descripcion_moneda = :descripcion
                        WHERE id_moneda = :id ";

            // prepar la sentencia 
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(':id', $this->getMonedaData('id'));
            $stmt->bindValue(':nombre', $this->getMonedaData('nombre'));
            $stmt->bindValue(':descripcion', $this->getMonedaData('descripcion'));
             
            // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                //retorna el status con el mensaje y los datos de usuario
                return['status' => true, 'msj' => 'Moneda actualizada con exito.', 'data_bitacora' => $datos_anteriores];
            }
            else {

                // retorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Error al modificar moneda.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para elimanar un registro
    private function Eliminar_Moneda() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connNegocio;

            // Obtener datos actuales antes de eliminar (para bitacora)
            $query_select = "SELECT * FROM monedas 
                                    WHERE id_moneda = :id 
                                    AND status = 1";

            // oeroara la sentencia
            $stmt_select = $conn->prepare($query_select);

            // vincula los parametros
            $stmt_select->bindValue(':id', $this->getMonedaData('id'));

            // ejecuta la sentencia
            $stmt_select->execute();

            // se almacena arry asocc en la var
            $datos_anteriores = $stmt_select->fetch(PDO::FETCH_ASSOC);

            // actualiza el status la categoria
            $query = "UPDATE monedas
                        SET status = 0
                        WHERE id_moneda = :id";

            // prepar la sentencia 
            $stmt = $conn->prepare($query); 

            // vincula los parametros
            $stmt->bindValue(":id", $this->getMonedaData('id'));

             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Moneda eliminada con exito.', 'data_bitacora' => $datos_anteriores];
            }
            else {

                // retiorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Moneda no eliminada error.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }
    }

?>