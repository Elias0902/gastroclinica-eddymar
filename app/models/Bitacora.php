<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;
use App\Natys\Helpers\ValidacionTrait;

class Bitacora extends Conexion {

    use ValidacionTrait; // Activamos el Trait dinámico

    //Atributos
    private $id_bitacora;
    private $id_usuario;
    private $fecha_bitacora;
    private $modulo_bitacora;
    private $accion_bitacora;
    private $descripcion_bitacora;

    // Constructor
    public function __construct() {
        parent::__construct();
    }

    // SETTERS
    // set para la bitacora
    private function setBitacoraData($bitacora_json){

    $datos = is_string($bitacora_json) ? json_decode($bitacora_json, true) : $bitacora_json;

        foreach ($datos as $llave => $valor) {
            if (empty($valor)) {
                // Aquí manejas el error como prefieras (un die, una excepción, un return, etc.)
                return ['status' => false, 'msj' => "Error: no puede estar vacío los datos"];
            }
        }   

        // 1. El Trait valida dinámicamente la estructura para la entidad 'bitacora'
        $res = $this->validarJsonDinamico($bitacora_json, 'bitacora');
        
        // Si el Trait detecta problemas de formato o de expresiones regulares, frena aquí
        if ($res !== true) {
            return $res; 
        }

        // 2. Mapeo inteligente con Null Coalescing (??)
        // Si no se envía la llave en el JSON, se conserva el valor actual del atributo.
        $this->id_bitacora          = $this->datosValidados['id'] ?? $this->id_bitacora;
        $this->fecha_bitacora       = $this->datosValidados['fecha'] ?? $this->fecha_bitacora;
        $this->modulo_bitacora      = $this->datosValidados['modulo'] ?? $this->modulo_bitacora;
        $this->accion_bitacora      = $this->accion_bitacora = $this->datosValidados['accion'] ?? $this->accion_bitacora;
        $this->descripcion_bitacora = $this->datosValidados['descripcion'] ?? $this->descripcion_bitacora;

        // 3. Manejo especial para el ID del Usuario (Permite nulos de forma segura)
        if (array_key_exists('id_usuario', $this->datosValidados)) {
            $usuario = $this->datosValidados['id_usuario'];
            // Si viene explícitamente vacío, 'null' en texto o null real, lo seteamos como null nativo
            $this->id_usuario = ($usuario === '' || $usuario === 'null' || $usuario === null) ? null : $usuario;
        }

        return ['status' => true, 'msj' => 'Datos validados y asignados correctamente.']; 
    }

    // GETTERRS
           private function getBitacoraData($key = null) {
        // 1. Definimos el mapa completo de datos
        $datos = [
            'id'           => $this->id_bitacora,
            'usuario'           => $this->id_usuario,
            'fecha'       => $this->fecha_bitacora,
            'modulo'       => $this->modulo_bitacora,
            'accion'       => $this->accion_bitacora,
            'descripcion'       => $this->descripcion_bitacora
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
    public function manejarAccion($action, $bitacora_json = null){

        // maneja el action y carga la funcion correspondiente a la action
        switch($action){

            case 'registrar':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setBitacoraData($bitacora_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->Registrar_Bitacora();

            // termina el script    
            break;

            case 'obtener':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setBitacoraData($bitacora_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->Obtener_Bitacora();

            // termina el script    
            break;

            case 'consultar':

                // llama la funcion y retorna los datos
                return $this->Mostrar_Bitacora();

            // termina el script
            break;

            default:

                // retorna un mensaje de error en caso de no existir la accion
                return['status' => false, 'msj' => 'Accion Invalida.'];

            // termina el script
            break;
        }
    }

    // Funcion para mostrar los registro de la bitacora
    private function Mostrar_Bitacora() {

        // para manejo de errores
        try{

            // llamo la funcion y creo la conexion
            $conn = self::$connSeguridad;
            
            // Consulta — últimos 500 registros, evita cargar miles de filas
            $query = "SELECT b.id_bitacora, b.id_usuario, b.modulo, b.accion,
                             b.descripcion, b.fecha_bitacora, u.nombre_usuario
                      FROM bitacoras b
                      LEFT JOIN usuarios u ON b.id_usuario = u.id_usuario
                      ORDER BY b.id_bitacora DESC
                      LIMIT 500";
            
            // prepara la sentencia
            $stmt = $conn->prepare($query);

            //ejecuta la sentencia
            $stmt->execute();
            
            // se valida si se ejecuto la sentencia y si es true
            if ($stmt->rowCount() > 0) {

                // almacena los datos extraidos de la base de datos 
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Bitacora encontradas con exito.', 'data' => $data];
            }
            else {

                // retorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Bitacora no encontradas o inactivas'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para guardar los registro de la bitacoras
    private function Registrar_Bitacora()
    {
        // la conxecion es null por defecto

        // para manejo de errores
        try {

            // para la coneccion a la bd de seguridad
            $conn = self::$connSeguridad;

            // consulta la para la insercion de la bitacora en la bd
            $query = "INSERT INTO bitacoras (id_usuario, modulo, accion, descripcion, fecha_bitacora) 
                      VALUES (:id_usuario, :modulo, :accion, :descripcion, :fecha)";
            
            // prepara la sentencia
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(":id_usuario", $this->getBitacoraData('usuario'));
            $stmt->bindValue(":modulo", $this->getBitacoraData('modulo'));
            $stmt->bindValue(":accion", $this->getBitacoraData('accion'));
            $stmt->bindValue(":descripcion", $this->getBitacoraData('descripcion'));
            $stmt->bindValue(":fecha", $this->getBitacoraData('fecha'));
            
            // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                //retorna el status con el mensaje y los datos de usuario
                return['status' => true, 'msj' => 'Bitacora Registrado con exito.'];
            }
            else {

                // retorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Error al registrar bitacora.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // Método para obtener bitacora
    private function Obtener_Bitacora(){

        // para manejo de errores
        try{

            // llamo la funcion y creo la conexion
            $conn = self::$connSeguridad;
            
            // Consulta
            $query = "SELECT b.*, u.nombre_usuario
                      FROM bitacoras b
                      LEFT JOIN usuarios u ON b.id_usuario = u.id_usuario
                      WHERE id_bitacora = :id";
            
            // prepara la sentencia
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(":id", $this->getBitacoraData('id'));

            //ejecuta la sentencia
            $stmt->execute();
            
            // se valida si se ejecuto la sentencia y si es true
            if ($stmt->rowCount() > 0) {

                // almacena los datos extraidos de la base de datos 
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Bitacora encontradas con exito.', 'data' => $data];
            }
            else {

                // retorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Bitacora no encontradas'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }
    
}
?>  