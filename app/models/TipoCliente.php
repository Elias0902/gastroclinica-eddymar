<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;
use App\Natys\Helpers\ValidacionTrait;

class TipoCliente extends Conexion {

    use ValidacionTrait; // Activamos el Trait dinámico

    // Atributos
    private $tipo_cliente_id;
    private $tipo_cliente_nombre;
    private $dias_credito;

    // Constructor
    public function __construct() {
        parent::__construct();
    }

    // SETTER para datos completos
    private function setTipoClienteData($tipoCliente_json) {
        // Normalizar entrada si es JSON string o array
        $datos = is_string($tipoCliente_json) ? json_decode($tipoCliente_json, true) : $tipoCliente_json;

        if ($datos === null || !is_array($datos)) {
            return ['status' => false, 'msj' => 'JSON invalido.'];
        }

        $expre_numeric = '/^\d+$/';
        $regex_nombre  = '/^[a-zA-Z\s]+$/';

        // 1. Validar ID si está presente
        if (isset($datos['id']) || isset($datos['id_tipo_cliente'])) {
            $id = trim((string)($datos['id'] ?? $datos['id_tipo_cliente'] ?? ''));
            if ($id === '' || !preg_match($expre_numeric, $id) || (int)$id <= 0) {
                return ['status' => false, 'msj' => 'El id es invalido intentenlo de nuevo.'];
            }
            $this->tipo_cliente_id = (int)$id;
        }

        // 2. Validar Nombre si está presente
        if (isset($datos['nombre']) || isset($datos['nombre_tipo_cliente'])) {
            $nombre = trim((string)($datos['nombre'] ?? $datos['nombre_tipo_cliente'] ?? ''));
            if ($nombre === '' || !preg_match($regex_nombre, $nombre) || strlen($nombre) < 5 || strlen($nombre) > 20) {
                return [
                    'status' => false,
                    'msj'    => 'EL nombre del tipo de cliente es invalido debe tener minimo 5 y maximo 20 caracteres y no debe tener caracteres especiales _  ej:Bebida.'
                ];
            }
            $this->tipo_cliente_nombre = $nombre;
        }

        // 3. Validar Días de Crédito si está presente
        if (isset($datos['dias_credito']) || isset($datos['credito'])) {
            $dias = trim((string)($datos['dias_credito'] ?? $datos['credito'] ?? ''));
            if ($dias === '' || !preg_match($expre_numeric, $dias) || (int)$dias < 0) {
                return ['status' => false, 'msj' => 'Los días de crédito son inválidos.'];
            }
            $this->dias_credito = (int)$dias;
        }

        return [
            'status' => true,
            'msj'    => 'Datos validados y asignados correctamente.'
        ];
    }

    // GETTERS
    private function getTipoClienteData($key = null) {
        $datos = [
            'id'      => $this->tipo_cliente_id,
            'nombre'  => $this->tipo_cliente_nombre,
            'credito' => $this->dias_credito
        ];

        if ($key !== null && array_key_exists($key, $datos)) {
            return $datos[$key];
        }

        return $datos;
    }

    // Manejador de acciones
    public function manejarAccion($action, $tipoCliente_json = null) {
        switch ($action) {

            case 'registrar':
                $validacion = $this->setTipoClienteData($tipoCliente_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Registrar_TipoCliente();

            case 'obtener':
                $validacion = $this->setTipoClienteData($tipoCliente_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Obtener_TipoCliente();

            case 'modificar':
                $validacion = $this->setTipoClienteData($tipoCliente_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Modificar_TipoCliente();

            case 'eliminar':
                $validacion = $this->setTipoClienteData($tipoCliente_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Eliminar_TipoCliente();

            case 'categoria_compra':
                return $this->Categorias_Por_Compras();

            case 'consultar':
                return $this->Mostrar_TipoCliente();

            case 'consultarPDF':
                return $this->Mostrar_TipoClientePDF();

            case 'consultarTipoClienteDiasPDF':
                return $this->Mostrar_TipoClienteDiasPDF($tipoCliente_json);

            case 'consultarTipoClienteGrafica':
                return $this->Mostrar_TipoClienteGrafica($tipoCliente_json);

            case 'obtener_tipos_clientes':
                return $this->Obtener_Tipos_Clientes();

            default:
                return ['status' => false, 'msj' => 'Accion Invalida.'];
        }
    }

    // FUNCIONES PARA LOS METODOS
    private function Mostrar_TipoCliente() {

        try {
            $conn = self::$connNegocio;

            $query = "SELECT *
                        FROM tipos_clientes
                        WHERE status = 1";

            $stmt = $conn->prepare($query);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Tipos de cliente encontrados con exito.', 'data' => $data];
            } else {
                return ['status' => false, 'msj' => 'Tipos de cliente no encontrados o inactivos'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Registra un nuevo tipo de cliente
     */
    private function Registrar_TipoCliente() {

        try {
            $conn = self::$connNegocio;

            if ($this->Insertar_TipoCliente($conn)) {
                return ['status' => true, 'msj' => 'Tipo de cliente Registrado con exito.'];
            } else {
                return ['status' => false, 'msj' => 'Error al registar tipo de cliente.'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Ejecuta el INSERT de tipo de cliente
     */
    private function Insertar_TipoCliente($conn) {
        try {
            $query = "INSERT INTO tipos_clientes (nombre_tipo_cliente, dias_credito)
                      VALUES (:nombre, :dias)";
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
        $stmt = $conn->prepare($query);
        $stmt->bindValue(':nombre', $this->getTipoClienteData('nombre'));
        $stmt->bindValue(':dias',   $this->getTipoClienteData('credito'));

        return $stmt->execute();
    }

    /**
     * Obtiene un registro individual por ID (admite conexión existente para bitácora)
     */
    private function Obtener_TipoCliente($connExistente = null) {

        try {
            $conn = $connExistente ?? self::$connNegocio;

            $query = "SELECT *
                        FROM tipos_clientes
                        WHERE id_tipo_cliente = :id AND status = 1";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(":id", $this->getTipoClienteData('id'));

            if ($stmt->execute()) {
                $data = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($data) {
                    return ['status' => true, 'msj' => 'Tipo de cliente encontrado con exito.', 'data' => $data, 'data_bitacora' => $data];
                }
                return ['status' => false, 'msj' => 'Tipos de clientes no encontrados error.'];
            } else {
                return ['status' => false, 'msj' => 'Tipos de clientes no encontrados error.'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Obtiene todos los tipos de cliente activos para selects y selects dinámicos
     */
    private function Obtener_Tipos_Clientes() {

        try {
            $conn = self::$connNegocio;

            $query = "SELECT *
                        FROM tipos_clientes
                        WHERE status = 1";

            $stmt = $conn->prepare($query);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Tipos de cliente encontrados con exito.', 'data' => $data];
            } else {
                return ['status' => false, 'msj' => 'Tipos de cliente no encontrados o inactivos'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Modifica los datos de un tipo de cliente
     */
    private function Modificar_TipoCliente() {

        try {
            $conn = self::$connNegocio;

            // Obtener datos actuales antes de modificar (para bitacora)
            $resObtener = $this->Obtener_TipoCliente($conn);
            $datos_anteriores = ($resObtener['status'] && isset($resObtener['data'])) ? $resObtener['data'] : null;

            if ($this->Actualizar_TipoCliente($conn)) {
                return ['status' => true, 'msj' => 'Tipo de cliente Actualizado con exito.', 'data_bitacora' => $datos_anteriores];
            } else {
                return ['status' => false, 'msj' => 'Error al modificar tipo de cliente.'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Ejecuta el UPDATE de tipo de cliente
     */
    private function Actualizar_TipoCliente($conn) {
        try {
            $query = "UPDATE tipos_clientes 
                        SET nombre_tipo_cliente = :nombre, 
                            dias_credito = :dias
                        WHERE id_tipo_cliente = :id ";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(':id',     $this->getTipoClienteData('id'));
            $stmt->bindValue(':nombre', $this->getTipoClienteData('nombre'));
            $stmt->bindValue(':dias',   $this->getTipoClienteData('credito'));

            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    /**
     * Realiza el borrado lógico de un tipo de cliente
     */
    private function Eliminar_TipoCliente() {

        try {
            $conn = self::$connNegocio;

            // Obtener datos actuales antes de eliminar (para bitacora)
            $resObtener = $this->Obtener_TipoCliente($conn);
            $datos_anteriores = ($resObtener['status'] && isset($resObtener['data'])) ? $resObtener['data'] : null;

            if ($this->Desactivar_TipoCliente($conn)) {
                return ['status' => true, 'msj' => 'Tipo de cliente Eliminado con exito.', 'data_bitacora' => $datos_anteriores];
            } else {
                return ['status' => false, 'msj' => 'Tipos de clientes no eliminados error.'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Ejecuta el borrado lógico de tipo de cliente
     */
    private function Desactivar_TipoCliente($conn) {
        try {
            $query = "UPDATE tipos_clientes
                        SET status = 0
                        WHERE id_tipo_cliente = :id";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(":id", $this->getTipoClienteData('id'));
            return $stmt->execute();
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    // FUNCIONES PARA REPORTES
    private function Mostrar_TipoClientePDF() {

        try {
            $conn = self::$connNegocio;

            $query = "SELECT tc.id_tipo_cliente as Nro,
                             tc.nombre_tipo_cliente as Nombre,
                             tc.dias_credito as Credito
                        FROM tipos_clientes tc
                        WHERE tc.status = 1";

            $stmt = $conn->prepare($query);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Tipos de cliente encontrados con exito.', 'data' => $data];
            } else {
                return ['status' => false, 'msj' => 'Tipos de cliente no encontrados o inactivos'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    private function Mostrar_TipoClienteDiasPDF($dias) {

        try {
            $conn = self::$connNegocio;

            $query = "SELECT tc.id_tipo_cliente as Nro,
                             tc.nombre_tipo_cliente as Nombre,
                             tc.dias_credito as Credito
                        FROM tipos_clientes tc
                        WHERE tc.status = 1 AND tc.dias_credito = :dias";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(':dias', $dias);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Tipos de cliente encontrados con exito.', 'data' => $data];
            } else {
                return ['status' => false, 'msj' => 'Tipos de cliente no encontrados o inactivos'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // FUNCIONES PARA LOS REPORTES ESTADISTICOS
    private function Mostrar_TipoClienteGrafica($orden = null) {

        try {
            $conn = self::$connNegocio;

            if ($orden === 'creditoTipoCliente') {
                $query = "SELECT tc.id_tipo_cliente as Nro,
                                 tc.nombre_tipo_cliente as Nombre,
                                 tc.dias_credito as Credito
                            FROM tipos_clientes tc
                            WHERE tc.status = 1";
            } else {
                $query = "SELECT tc.id_tipo_cliente AS Nro,
                                 tc.nombre_tipo_cliente AS Nombre,
                                 tc.dias_credito AS Credito,
                                 COUNT(c.id_cliente) AS CantidadClientes
                          FROM tipos_clientes tc
                          LEFT JOIN clientes c ON c.id_tipo_cliente = tc.id_tipo_cliente AND c.status = 1
                          WHERE tc.status = 1
                          GROUP BY tc.id_tipo_cliente, tc.nombre_tipo_cliente, tc.dias_credito";
            }

            $stmt = $conn->prepare($query);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Tipos de cliente encontrados con exito.', 'data' => $data];
            } else {
                return ['status' => false, 'msj' => 'Tipos de cliente no encontrados o inactivos'];
            }

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    /**
     * Clasifica clientes por volumen acumulado de compras
     */
    private function Categorias_Por_Compras() {

        try {
            $conn = self::$connNegocio;

            $query = "SELECT categoria, COUNT(*) as total_clientes
                      FROM (
                          SELECT c.id_cliente,
                              CASE
                                  WHEN COALESCE(SUM(p.monto_total_pedido), 0) >= 50 THEN 'Premium'
                                  WHEN COALESCE(SUM(p.monto_total_pedido), 0) >= 25 THEN 'Oro'
                                  WHEN COALESCE(SUM(p.monto_total_pedido), 0) >= 10 THEN 'Plata'
                                  ELSE 'Bronce'
                              END AS categoria
                          FROM clientes c
                          LEFT JOIN pedidos p ON c.id_cliente = p.id_cliente AND p.status = 1
                          WHERE c.status = 1
                          GROUP BY c.id_cliente
                      ) AS clasificacion
                      GROUP BY categoria";

            $stmt = $conn->prepare($query);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return ['status' => true, 'data' => $data];

        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }
}
?>