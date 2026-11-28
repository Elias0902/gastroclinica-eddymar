<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;
use App\Natys\Helpers\ValidacionTrait;

class Tasa extends Conexion {

    use ValidacionTrait; // Activamos el Trait dinámico

    // Atributos
    private $id_tasa;
    private $monto_tasa;
    private $moneda_tasa;
    private $fecha_tasa;

    // construcor
    public function __construct() {
        parent::__construct();
    }

    // SETTERS
    // setters para categoria
private function setTasaData($tasa_json) {

    $datos = is_string($tasa_json) ? json_decode($tasa_json, true) : $tasa_json;

        foreach ($datos as $llave => $valor) {
            if (empty($valor)) {
                // Aquí manejas el error como prefieras (un die, una excepción, un return, etc.)
                return ['status' => false, 'msj' => "Error: no puede estar vacío los datos"];
            }
        } 

    // 1. Validar usando el trait
    $res = $this->validarJsonDinamico($tasa_json, 'tasa');
    
    // Si no devuelve 'true', es porque hubo error de validación
    if ($res !== true) {
        return $res;
    }

    // 2. Extraer datos validados
    $datos = $this->datosValidados;

    // 3. Asignar propiedades del modelo
    $this->id_tasa = $datos['id'] ?? 0;
    $this->monto_tasa = $datos['monto'] ?? 0;
    $this->moneda_tasa = $datos['moneda'] ?? 0;
    $this->fecha_tasa = $datos['fecha'] ?? date('Y-m-d');

    return ['status' => true, 'msj' => 'Datos validados y asignados correctamente.'];
}

    // GETTERS
        private function getTasaData($key = null) {
        // 1. Definimos el mapa completo de datos
        $datos = [
            'id'           => $this->id_tasa,
            'moneda'       => $this->moneda_tasa,
            'monto'       => $this->monto_tasa,
            'fecha'       => $this->fecha_tasa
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
    public function manejarAccion($action, $tasa_json = null){

        // maneja el action y carga la funcion correspondiente a la action
        switch($action){

            case 'registrar':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setTasaData($tasa_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->Registrar_Tasa();

            // termina el script    
            break;

            case 'obtener':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setTasaData($tasa_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->Obtener_Tasa();

            // termina el script    
            break;

            case 'obtenerUltima':
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->Obtener_Ultima_Tasa();

            // termina el script    
            break;

            case 'modificar':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setTasaData($tasa_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->modificar_Tasa();

            // termina el script    
            break;

            case 'eliminar':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setTasaData($tasa_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->Eliminar_Tasa();

            // termina el script    
            break;

            case 'consultar':

                // llama la funcion y retorna los datos
                return $this->Mostrar_Tasa();

            // termina el script
            break;

            default:

                // retorna un mensaje de error en caso de no existir la accion
                return['status' => false, 'msj' => 'Accion Invalida.'];

            // termina el script
            break;
        }
    }

    // funcion para consultar categorias
    private function Mostrar_Tasa() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connNegocio;

            // consulta las categorias
            $query = "SELECT t.*, m.nombre_moneda
                        FROM tasa_dia t
                        JOIN monedas m ON t.id_moneda = m.id_moneda
                        WHERE t.status = 1"; //valida el estado si esta activo

            // prepar la sentencia 
            $stmt = $conn->prepare($query);

            // ejecuta la sentencia
            $stmt->execute(); 

             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->rowCount() > 0) {

                // almacena los datos extraidos de la base de datos 
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Tasa encontradas con exito.', 'data' => $data];
            }
            else {

                // reti=rona un status de error con un mensaje 
                return['status' => false, 'msj' => 'Tasa no encontradas o inactivas'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para registrar categoria
    private function Registrar_Tasa() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connNegocio;

            // inserta una categoria
            $query = "INSERT INTO tasa_dia (monto_tasa, id_moneda, fecha_tasa)
                                            VALUES (:monto, :moneda, :fecha)";

            // prepar la sentencia 
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(':monto', $this->getTasaData('monto'));
            $stmt->bindValue(':moneda', $this->getTasaData('moneda'));
            $stmt->bindValue(':fecha', $this->getTasaData('fecha'));

             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {
                
                // Obtener el ID del registro creado
                $id_creado = $conn->lastInsertId();

                //retorna el status con el mensaje y los datos de usuario
                return['status' => true, 'msj' => 'Tasa Registrada con exito.'];
            }
            else {

                // retorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Error al registar tasa.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para obtener un registro
    private function Obtener_Tasa() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connNegocio;

            // actualiza el status la categoria
            $query = "SELECT *
                        FROM tasa_dia
                        WHERE id_tasa = :id AND status = 1";

            // prepar la sentencia 
            $stmt = $conn->prepare($query); 

            // vincula los parametros
            $stmt->bindValue(":id", $this->getTasaData('id'));

             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                // obtiene los datos de la consulta
                $data = $stmt->fetch(PDO::FETCH_ASSOC);

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Tasa encontrada con exito.', 'data' => $data, 'data_bitacora' => $data];
            }
            else {

                // retiorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Tasa no encontrada error.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

        // funcion para obtener un registro
    private function Obtener_Ultima_Tasa() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connNegocio;

            // actualiza el status la categoria
            $query = "SELECT * 
                        FROM tasa_dia 
                        WHERE status = 1 
                        ORDER BY id_tasa 
                        DESC LIMIT 1";

            // prepar la sentencia 
            $stmt = $conn->prepare($query); 

             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                // obtiene los datos de la consulta
                $data = $stmt->fetch(PDO::FETCH_ASSOC);

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Tasa encontrada con exito.', 'data' => $data, 'data_bitacora' => $data];
            }
            else {

                // retiorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Tasa no encontrada error.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para modificar categoria
    private function Modificar_Tasa() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connNegocio;
            
            // Obtener datos actuales antes de modificar (para bitacora)
            $query_select = "SELECT * FROM tasa_dia 
                                    WHERE id_tasa = :id 
                                    AND status = 1";

            // prepara la consulta
            $stmt_select = $conn->prepare($query_select);

            // vincula los parametros
            $stmt_select->bindValue(':id', $this->getTasaData('id'));
            
            // ejecuta la sentencia
            $stmt_select->execute();

            // el arry assoc se almacena en la var
            $datos_anteriores = $stmt_select->fetch(PDO::FETCH_ASSOC);

            // modificar una categoria
            $query = "UPDATE tasa_dia 
                        SET monto_tasa = :monto,
                            id_moneda = :moneda
                        WHERE id_tasa = :id ";

            // prepara la sentencia 
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(':id', $this->getTasaData('id'));
            $stmt->bindValue(':monto', $this->getTasaData('monto'));
            $stmt->bindValue(':moneda', $this->getTasaData('moneda'));
             
            // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                //retorna el status con el mensaje y los datos de usuario
                return['status' => true, 'msj' => 'Tasa Actualizada con exito.', 'data_bitacora' => $datos_anteriores];
            }
            else {

                // retorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Error al modificar tasa.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para elimanar un registro
    private function Eliminar_Tasa() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connNegocio;
            
            // Obtener datos actuales antes de eliminar (para bitacora)
            $query_select = "SELECT * FROM tasa_dia 
                                    WHERE id_tasa = :id 
                                    AND status = 1";

            // oeroara la sentencia
            $stmt_select = $conn->prepare($query_select);

            // vincula los parametros
            $stmt_select->bindValue(':id', $this->getTasaData('id'));

            // ejecuta la sentencia
            $stmt_select->execute();

            // se almacena arry asocc en la var
            $datos_anteriores = $stmt_select->fetch(PDO::FETCH_ASSOC);

            // actualiza el status la categoria
            $query = "UPDATE tasa_dia
                        SET status = 0
                        WHERE id_Tasa = :id";

            // prepar la sentencia 
            $stmt = $conn->prepare($query); 

            // vincula los parametros
            $stmt->bindValue(":id", $this->getTasaData('id'));

             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Tasa Eliminada con exito.', 'data_bitacora' => $datos_anteriores];
            }
            else {

                // retiorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Tasa no eliminada error.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }
}

?>