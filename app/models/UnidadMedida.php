<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;
use App\Natys\Helpers\ValidacionTrait;

class UnidadMedida extends Conexion {

    use ValidacionTrait; // Activamos el Trait dinámico

    // Atributos
    private $id_unidad_medida;
    private $nombre_unidad_medida;
    private $descripcion_unidad_medida;

    // Constructor
    public function __construct() {
        parent::__construct();
    }

    // SETTER para datos completos
    private function setUnidadMedidaData($unidad_medida_json) {

        // 1. Validar usando el trait
        $res = $this->validarJsonDinamico($unidad_medida_json, 'unidad_medida');

        // Si no devuelve 'true', es porque hubo error de validación
        if ($res !== true) {
            return $res;
        }

        // 2. Extraer datos validados
        $datos = $this->datosValidados;

        // 3. Asignar propiedades del modelo (con valores por defecto)
        $this->id_unidad_medida          = $datos['id'] ?? null;
        $this->nombre_unidad_medida      = $datos['nombre'] ?? '';
        $this->descripcion_unidad_medida = $datos['descripcion'] ?? '';

        return [
            'status' => true,
            'msj'    => 'Datos validados y asignados correctamente.'
        ];
    }

    // GETTERS
    private function getUnidadMedidaData($key = null) {
        // 1. Definimos el mapa completo de datos
        $datos = [
            'id'          => $this->id_unidad_medida,
            'nombre'      => $this->nombre_unidad_medida,
            'descripcion' => $this->descripcion_unidad_medida
        ];

        // 2. Si pasaste una llave (ej: 'id') y esa llave existe en el array, devolvemos solo ese dato
        if ($key !== null && array_key_exists($key, $datos)) {
            return $datos[$key];
        }

        // 3. Si no pasaste ningún parámetro, devolvemos todo el array completo
        return $datos;
    }

    // Manejador de acciones
    public function manejarAccion($action, $unidad_medida_json = null) {

        switch ($action) {

            case 'registrar':
                // almacena y llama validacion
                $validacion = $this->setUnidadMedidaData($unidad_medida_json);
                // valida validacion
                if (!$validacion['status']) {
                    return $validacion;
                }
                // retorna valor de la funcion
                return $this->Registrar_UnidadMedida();
            break;

            case 'obtener':
                // almacena y llama validacion
                $validacion = $this->setUnidadMedidaData($unidad_medida_json);
                // valida validacion
                if (!$validacion['status']) {
                    return $validacion;
                }
                // retorna valor de la funcion
                return $this->Obtener_UnidadMedida();
            break;

            case 'modificar':
                // almacena y llama validacion
                $validacion = $this->setUnidadMedidaData($unidad_medida_json);
                // valida validacion
                if (!$validacion['status']) {
                    return $validacion;
                }
                // retorna valor de la funcion
                return $this->Modificar_UnidadMedida();
            break;

            case 'eliminar':
                // almacena y llama validacion
                $validacion = $this->setUnidadMedidaData($unidad_medida_json);
                // valida validacion
                if (!$validacion['status']) {
                    return $validacion;
                }
                // retorna valor de la funcion
                return $this->Eliminar_UnidadMedida();
            break;

            case 'consultar':
                // retorna valor de la funcion
                return $this->Mostrar_UnidadMedida();
            break;

            case 'consultarPDF':
                // retorna valor de la funcion
                return $this->Mostrar_UnidadMedidaPDF();
            break;

            case 'consultarUnidadMedidaGrafica':
                // retorna valor de la funcion
                return $this->Mostrar_UnidadMedidaGrafica($unidad_medida_json);
            break;

            default:
                // retorna mensaje de error en caso de no existir la accion
                return ['status' => false, 'msj' => 'Accion Invalida.'];
            break;
        }
    }

    // Función para consultar unidades de medida
    private function Mostrar_UnidadMedida() {

        try {
            // usa la conexion compartida
            $conn = self::$connNegocio;

            // consulta los registros activos en la base de datos
            $query = "SELECT * FROM unidad_medidas WHERE status = 1 ORDER BY id_unidad_medida DESC";

            // prepara la sentencia 
            $stmt = $conn->prepare($query);

            // ejecuta la sentencia
            $stmt->execute();

            // valida si se ejecuto la sentencia
            if ($stmt->rowCount() > 0) {
                // almacena los datos extraidos
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Unidades de medida encontradas con exito.', 'data' => $data];
            } else {
                return ['status' => false, 'msj' => 'No hay unidades de medida registradas o activas.', 'data' => []];
            }

        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    // Función para registrar unidad de medida
    private function Registrar_UnidadMedida() {

        try {
            // usa la conexion compartida
            $conn = self::$connNegocio;

            // inserta una unidad de medida
            $query = "INSERT INTO unidad_medidas (nombre_medida, descripcion_medida)
                      VALUES (:nombre, :descripcion)";

            // prepara la sentencia 
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(':nombre', $this->getUnidadMedidaData('nombre'));
            $stmt->bindValue(':descripcion', $this->getUnidadMedidaData('descripcion'));

            // ejecuta y valida
            if ($stmt->execute()) {
                return ['status' => true, 'msj' => 'Unidad de medida registrada con exito.'];
            } else {
                return ['status' => false, 'msj' => 'Error al registrar unidad de medida.'];
            }

        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    // Función para obtener una unidad de medida
    private function Obtener_UnidadMedida($connExistente = null) {

        $esConexionExterna = ($connExistente !== null);

        try {
            // Reutiliza la conexión de la transacción o crea una nueva
            $conn = $esConexionExterna ? $connExistente : self::$connNegocio;

            // consulta para obtener el registro activo
            $query = "SELECT * FROM unidad_medidas WHERE id_unidad_medida = :id AND status = 1";

            // prepara la sentencia 
            $stmt = $conn->prepare($query); 

            // vincula los parametros
            $stmt->bindValue(':id', $this->getUnidadMedidaData('id'));

            // ejecuta la consulta
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                // obtiene los datos de la consulta
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Unidad de medida encontrada con exito.', 'data' => $data, 'data_bitacora' => $data];
            } else {
                return ['status' => false, 'msj' => 'Unidad de medida no encontrada.'];
            }

        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    // Función para modificar unidad de medida
    private function Modificar_UnidadMedida() {

        try {
            // usa la conexion compartida
            $conn = self::$connNegocio;
            // Iniciar transaccion
            $conn->beginTransaction();

            // obtener registro anterior para bitacora reutilizando Obtener_UnidadMedida
            $data_bitacora = $this->Obtener_UnidadMedida($conn)['data_bitacora'] ?? null;

            // actualiza la unidad de medida
            $query = "UPDATE unidad_medidas 
                      SET nombre_medida = :nombre, 
                          descripcion_medida = :descripcion
                      WHERE id_unidad_medida = :id";

            // prepara la sentencia 
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(':id', $this->getUnidadMedidaData('id'));
            $stmt->bindValue(':nombre', $this->getUnidadMedidaData('nombre'));
            $stmt->bindValue(':descripcion', $this->getUnidadMedidaData('descripcion'));

            // ejecuta y valida
            if (!$stmt->execute()) {
                $conn->rollBack();
                return ['status' => false, 'msj' => 'Error al modificar unidad de medida.'];
            }

            // confirma transaccion
            $conn->commit();

            return [
                'status'        => true,
                'msj'           => 'Unidad de medida actualizada con exito.',
                'data_bitacora' => $data_bitacora
            ];

        } catch (PDOException $e) {
            if (isset($conn) && $conn->inTransaction()) {
                $conn->rollBack();
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    // Función para eliminar (desactivar) un registro
    private function Eliminar_UnidadMedida() {

        try {
            // usa la conexion compartida
            $conn = self::$connNegocio;
            // Iniciar transaccion
            $conn->beginTransaction();

            // obtener registro anterior para bitacora reutilizando Obtener_UnidadMedida
            $data_bitacora = $this->Obtener_UnidadMedida($conn)['data_bitacora'] ?? null;

            // actualiza el status a inactivo (0)
            $query = "UPDATE unidad_medidas SET status = 0 WHERE id_unidad_medida = :id";

            // prepara la sentencia 
            $stmt = $conn->prepare($query); 

            // vincula los parametros
            $stmt->bindValue(':id', $this->getUnidadMedidaData('id'));

            // ejecuta y valida
            if (!$stmt->execute()) {
                $conn->rollBack();
                return ['status' => false, 'msj' => 'Error al eliminar unidad de medida.'];
            }

            // confirma transaccion
            $conn->commit();

            return [
                'status'        => true,
                'msj'           => 'Unidad de medida eliminada con exito.',
                'data_bitacora' => $data_bitacora
            ];

        } catch (PDOException $e) {
            if (isset($conn) && $conn->inTransaction()) {
                $conn->rollBack();
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    // Función para reporte general PDF
    private function Mostrar_UnidadMedidaPDF() {

        try {
            // usa la conexion compartida
            $conn = self::$connNegocio;

            // consulta los registros activos para PDF
            $query = "SELECT u.id_unidad_medida AS Nro,
                             u.nombre_medida AS Nombre,
                             u.descripcion_medida AS Descripcion
                      FROM unidad_medidas u
                      WHERE u.status = 1
                      ORDER BY u.id_unidad_medida DESC";

            // prepara la sentencia 
            $stmt = $conn->prepare($query);

            // ejecuta la sentencia
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Unidades de medida encontradas con exito.', 'data' => $data];
            } else {
                return ['status' => false, 'msj' => 'No hay unidades de medida registradas o activas.', 'data' => []];
            }

        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    // Función para reporte estadístico
    private function Mostrar_UnidadMedidaGrafica($orden) {

        try {
            // usa la conexion compartida
            $conn = self::$connNegocio;

            // consulta las unidades de medida con materias primas
            $query = "SELECT 
                        u.id_unidad_medida AS Id_Medida,
                        u.nombre_medida AS Medida,
                        COUNT(m.id_materia_prima) AS Total_Materias_Primas,
                        COALESCE(SUM(m.stock_actual), 0) AS Stock_Total
                      FROM unidad_medidas u
                      INNER JOIN materia_prima m ON u.id_unidad_medida = m.id_unidad_medida
                      WHERE m.status = 1 AND m.stock_actual < 50
                      GROUP BY u.id_unidad_medida, u.nombre_medida
                      ORDER BY Stock_Total ASC
                      LIMIT 20";

            // prepara la sentencia 
            $stmt = $conn->prepare($query);

            // ejecuta la sentencia
            $stmt->execute();

            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Retornar status true para evitar romper Promise.all en frontend
            return ['status' => true, 'msj' => 'Consulta ejecutada con éxito.', 'data' => $data];

        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }
}
?>