<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;
use App\Natys\Helpers\ValidacionTrait;

class Proveedor extends Conexion {

    use ValidacionTrait; // Activamos el Trait dinámico

    // Atributos
    private $id_proveedor;
    private $tipo_id;
    private $nombre_proveedor;
    private $direccion_proveedor;
    private $tlf_proveedor;
    private $email_proveedor;

    // constructor
    public function __construct() {
        parent::__construct();
    }

    // =========================================================
    // SETTER - Valida y asigna los datos del proveedor
    // =========================================================
    private function setProveedorData($proveedor_json) {
        $validacion = $this->validarJsonDinamico($proveedor_json, 'proveedor');

        // 1. Ejecutar la validación centralizada pasando la entidad 'proveedor'
        $validacion = $this->validarJsonDinamico($proveedor_json, 'proveedor');

        // 2. Si el trait detecta un fallo de estructura o de algún campo, lo retorna inmediatamente
        if ($validacion !== true) {
            return $validacion;
        }

        // 3. Asignar de forma segura los datos limpios a los atributos del objeto
        $this->id_proveedor        = $this->datosValidados['id']        ?? '';
        $this->nombre_proveedor    = $this->datosValidados['nombre']    ?? '';
        $this->tipo_id             = $this->datosValidados['tipo_id']   ?? '';
        $this->direccion_proveedor = $this->datosValidados['direccion'] ?? '';
        $this->tlf_proveedor       = $this->datosValidados['tlf']       ?? '';
        $this->email_proveedor     = $this->datosValidados['email']     ?? '';

        return [
            'status' => true,
            'msj'    => 'Datos validados y asignados correctamente.'
        ];
    }

    // =========================================================
    // GETTER - Acceso flexible a los atributos del modelo
    // =========================================================
    private function getProveedorData($key = null) {

        // 1. Mapa completo de datos del modelo
        $datos = [
            'id'        => $this->id_proveedor,
            'nombre'    => $this->nombre_proveedor,
            'tipo_id'   => $this->tipo_id,
            'direccion' => $this->direccion_proveedor,
            'tlf'       => $this->tlf_proveedor,
            'email'     => $this->email_proveedor
        ];

        // 2. Si se pasa una llave específica, devuelve solo ese dato
        if ($key !== null && array_key_exists($key, $datos)) {
            return $datos[$key];
        }

        // 3. Sin parámetro, devuelve el array completo
        return $datos;
    }

    // =========================================================
    // MANEJADOR DE ACCIONES - Delega al método correspondiente
    // =========================================================
    public function manejarAccion($action, $proveedor_json = null) {

        switch ($action) {

            case 'registrar':

                // Valida y asigna los datos
                $validacion = $this->setProveedorData($proveedor_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                return $this->Registrar_Proveedor();
            break;

            case 'obtener':

                // Valida y asigna los datos
                $validacion = $this->setProveedorData($proveedor_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                return $this->Obtener_Proveedor();
            break;

            case 'modificar':

                // Valida y asigna los datos
                $validacion = $this->setProveedorData($proveedor_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                return $this->Modificar_Proveedor();
            break;

            case 'eliminar':

                // Valida y asigna los datos
                $validacion = $this->setProveedorData($proveedor_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                return $this->Eliminar_Proveedor();
            break;

            case 'consultar':

                // Lista todos los proveedores activos
                return $this->Mostrar_Proveedor();
            break;

            case 'consultarPDF':

                // Reporte general en PDF
                return $this->Mostrar_ProveedorPDF();
            break;

            case 'consultarProveedorMateriaPDF':

                // Reporte con conteo de materias primas por proveedor
                return $this->Mostrar_ProveedorMateriaPDF($proveedor_json);
            break;

            case 'consultarProveedorGrafica':

                // Datos para gráfica estadística
                return $this->Mostrar_ProveedorGrafica($proveedor_json);
            break;

            default:

                // Acción no reconocida
                return ['status' => false, 'msj' => 'Accion Invalida.'];
            break;
        }
    }

    // =========================================================
    // MÉTODO AUXILIAR - Obtiene un proveedor por ID
    //                   para reutilizar en varias acciones
    // =========================================================
    private function Obtener_Proveedor_Por_Id($id, $connExistente = null) {
        try {
            // Reutiliza la conexión existente si está dentro de una transacción
            $conn = $connExistente ?? self::$connNegocio;

            // Consulta el proveedor activo por ID
            $querySelect = "SELECT * FROM proveedores
                            WHERE id_proveedor = :id
                            AND status = 1";

            $stmtSelect = $conn->prepare($querySelect);
            $stmtSelect->bindValue(':id', $id);
            $stmtSelect->execute();

            // Devuelve el registro o null si no existe
            return $stmtSelect->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    // =========================================================
    // MÉTODO AUXILIAR - Verifica si un proveedor ya existe
    //                   por su ID (RIF) incluyendo inactivos
    // =========================================================
    private function Verificar_Existencia_Proveedor($id, $connExistente) {
        try {
            $querySelect = "SELECT id_proveedor FROM proveedores WHERE id_proveedor = :id";
            $stmtSelect  = $connExistente->prepare($querySelect);
            $stmtSelect->bindValue(':id', $id);
            $stmtSelect->execute();

            return $stmtSelect->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    // =========================================================
    // CRUD - Mostrar todos los proveedores activos
    // =========================================================
    private function Mostrar_Proveedor() {

        try {

            $conn = self::$connNegocio;

            // Consulta todos los proveedores activos
            $query = "SELECT *
                        FROM proveedores
                        WHERE status = 1";

            $stmt = $conn->prepare($query);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {

                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

                return [
                    'status' => true,
                    'msj'    => 'Proveedores encontrados con exito.',
                    'data'   => $data
                ];
            } else {

                return ['status' => false, 'msj' => 'Proveedores no encontrados o inactivos'];
            }

        } catch (PDOException $e) {

            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];

        }
    }

    // =========================================================
    // CRUD - Registrar nuevo proveedor (con transacción)
    // =========================================================
    private function Registrar_Proveedor() {

        try {

            $conn = self::$connNegocio;

            // Iniciar transacción
            $conn->beginTransaction();

            // Verificar si ya existe un proveedor con el mismo RIF usando el método auxiliar
            $proveedorExistente = $this->Verificar_Existencia_Proveedor($this->getProveedorData('id'), $conn);

            if ($proveedorExistente) {

                // Revertir transacción y notificar duplicado
                $conn->rollBack();
                return ['status' => false, 'msj' => 'Ya existe un proveedor con ese RIF.'];
            }

            // Insertar el nuevo proveedor
            $query = "INSERT INTO proveedores (id_proveedor, tipo_id, nombre_proveedor, direccion_proveedor, tlf_proveedor, email_proveedor)
                                            VALUES (:id, :tipo_id, :nombre, :direccion, :telefono, :email)";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(':id',        $this->getProveedorData('id'));
            $stmt->bindValue(':tipo_id',   $this->getProveedorData('tipo_id'));
            $stmt->bindValue(':nombre',    $this->getProveedorData('nombre'));
            $stmt->bindValue(':direccion', $this->getProveedorData('direccion'));
            $stmt->bindValue(':telefono',  $this->getProveedorData('tlf'));
            $stmt->bindValue(':email',     $this->getProveedorData('email'));

            if ($stmt->execute()) {

                // Confirmar transacción
                $conn->commit();

                return [
                    'status' => true,
                    'msj'    => 'Proveedor Registrado con exito.',
                ];
            } else {

                $conn->rollBack();
                return ['status' => false, 'msj' => 'Error al registrar proveedor.'];
            }

        } catch (PDOException $e) {

            if (isset($conn) && $conn->inTransaction()) {
                $conn->rollBack();
            }

            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];

        }
    }

    // =========================================================
    // CRUD - Obtener un proveedor por ID
    // =========================================================
    private function Obtener_Proveedor() {

        try {

            $conn = self::$connNegocio;

            // Reutiliza el método auxiliar para obtener el registro
            $data = $this->Obtener_Proveedor_Por_Id($this->getProveedorData('id'), $conn);

            if ($data) {

                return [
                    'status'        => true,
                    'msj'           => 'Proveedor encontrado con exito.',
                    'data'          => $data,
                    'data_bitacora' => $data
                ];
            } else {

                return ['status' => false, 'msj' => 'Proveedor no encontrado.'];
            }

        } catch (PDOException $e) {

            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];

        }
    }

    // =========================================================
    // CRUD - Modificar proveedor existente (con transacción)
    // =========================================================
    private function Modificar_Proveedor() {

        try {

            $conn = self::$connNegocio;

            // Iniciar transacción
            $conn->beginTransaction();

            // Obtener datos anteriores para bitácora usando el método auxiliar
            $datos_anteriores = $this->Obtener_Proveedor_Por_Id($this->getProveedorData('id'), $conn);

            if (!$datos_anteriores) {

                $conn->rollBack();
                return ['status' => false, 'msj' => 'El proveedor no existe o está inactivo.'];
            }

            // Actualizar el proveedor
            $query = "UPDATE proveedores
                        SET tipo_id              = :tipo_id,
                            nombre_proveedor     = :nombre,
                            direccion_proveedor  = :direccion,
                            tlf_proveedor        = :telefono,
                            email_proveedor      = :email
                        WHERE id_proveedor = :id";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(':id',        $this->getProveedorData('id'));
            $stmt->bindValue(':tipo_id',   $this->getProveedorData('tipo_id'));
            $stmt->bindValue(':nombre',    $this->getProveedorData('nombre'));
            $stmt->bindValue(':direccion', $this->getProveedorData('direccion'));
            $stmt->bindValue(':telefono',  $this->getProveedorData('tlf'));
            $stmt->bindValue(':email',     $this->getProveedorData('email'));

            if ($stmt->execute()) {

                // Confirmar transacción
                $conn->commit();

                return [
                    'status'        => true,
                    'msj'           => 'Proveedor Actualizado con exito.',
                    'data_bitacora' => $datos_anteriores,
                    'notif'         => [
                        'tipo'        => 'info',
                        'titulo'      => 'Proveedor Modificado',
                        'alcance'     => 'global',
                        'descripcion' => 'El proveedor "' . $this->getProveedorData('nombre') . '" fue modificado exitosamente.'
                    ]
                ];
            } else {

                $conn->rollBack();
                return ['status' => false, 'msj' => 'Error al modificar proveedor.'];
            }

        } catch (PDOException $e) {

            if (isset($conn) && $conn->inTransaction()) {
                $conn->rollBack();
            }

            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];

        }
    }

    // =========================================================
    // CRUD - Eliminar (desactivar) proveedor (con transacción)
    // =========================================================
    private function Eliminar_Proveedor() {

        try {

            $conn = self::$connNegocio;

            // Iniciar transacción
            $conn->beginTransaction();

            // Obtener datos anteriores para bitácora usando el método auxiliar
            $datos_anteriores = $this->Obtener_Proveedor_Por_Id($this->getProveedorData('id'), $conn);

            if (!$datos_anteriores) {

                $conn->rollBack();
                return ['status' => false, 'msj' => 'El proveedor no existe o ya fue eliminado.'];
            }

            // Desactivar el proveedor (soft delete)
            $query = "UPDATE proveedores
                        SET status = 0
                        WHERE id_proveedor = :id";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(':id', $this->getProveedorData('id'));

            if ($stmt->execute()) {

                // Confirmar transacción
                $conn->commit();

                return [
                    'status'        => true,
                    'msj'           => 'Proveedor Eliminado con exito.',
                    'data_bitacora' => $datos_anteriores,
                    'notif'         => [
                        'tipo'        => 'alerta',
                        'titulo'      => 'Proveedor Eliminado',
                        'alcance'     => 'global',
                        'descripcion' => 'El proveedor "' . ($datos_anteriores['nombre_proveedor'] ?? '') . '" fue eliminado del sistema.'
                    ]
                ];
            } else {

                $conn->rollBack();
                return ['status' => false, 'msj' => 'Proveedor no eliminado, error.'];
            }

        } catch (PDOException $e) {

            if (isset($conn) && $conn->inTransaction()) {
                $conn->rollBack();
            }

            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];

        }
    }

    //=============================
    // FUNCIONES PARA LOS REPORTES
    //=============================

    // Reporte general de proveedores
    private function Mostrar_ProveedorPDF() {

        try {

            $conn = self::$connNegocio;

            $query = "SELECT
                            CONCAT(tipo_id, ' ', id_proveedor, ' ', nombre_proveedor) as Proveedor,
                            direccion_proveedor as Direccion,
                            tlf_proveedor       as Telefono,
                            email_proveedor     as Email,
                            fecha_registro
                        FROM proveedores
                        WHERE status = 1";

            $stmt = $conn->prepare($query);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {

                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Proveedores encontrados con exito.', 'data' => $data];
            } else {

                return ['status' => false, 'msj' => 'Proveedores no encontrados o inactivos'];
            }

        } catch (PDOException $e) {

            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];

        }
    }

    // Reporte con conteo de materias primas por proveedor
    private function Mostrar_ProveedorMateriaPDF($matria) {

        try {

            $conn = self::$connNegocio;

            $query = "SELECT
                            CONCAT(p.tipo_id, ' ', p.id_proveedor, ' ', p.nombre_proveedor) AS Proveedor,
                            p.direccion_proveedor AS Direccion,
                            p.tlf_proveedor       AS Telefono,
                            p.email_proveedor     AS Email,
                            COUNT(m.id_materia_prima) AS TotalMateriasPrimas,
                            p.fecha_registro
                        FROM proveedores p
                        LEFT JOIN materia_prima m ON m.id_proveedor = p.id_proveedor AND m.status = 1
                        WHERE p.status = 1
                        GROUP BY p.id_proveedor";

            $stmt = $conn->prepare($query);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {

                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Proveedores encontrados con exito.', 'data' => $data];
            } else {

                return ['status' => false, 'msj' => 'Proveedores no encontrados o inactivos'];
            }

        } catch (PDOException $e) {

            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];

        }
    }

    //=========================================
    // FUNCIONES PARA LOS REPORTES ESTADISTICOS
    //=========================================

    // Datos para gráfica: proveedores por compras o por mes
    private function Mostrar_ProveedorGrafica($orden) {

        try {

            $conn = self::$connNegocio;

            // Selecciona la consulta según el tipo de gráfica
            if ($orden == 'proveedorPorCompra') {

                // Proveedores ordenados por monto total gastado
                $query = "SELECT
                                CONCAT(p.tipo_id, ' ', p.id_proveedor, ' ', p.nombre_proveedor) AS Proveedor,
                                p.direccion_proveedor AS Direccion,
                                p.tlf_proveedor       AS Telefono,
                                p.email_proveedor     AS Email,
                                COUNT(DISTINCT m.id_materia_prima)       AS TotalMateriasPrimas,
                                COUNT(DISTINCT c.id_compra)              AS TotalCompras,
                                COUNT(DISTINCT dc.id_detalle_compra)     AS TotalItemsComprados,
                                SUM(dc.cantidad * dc.precio_unitario)    AS MontoTotalComprado,
                                COALESCE(SUM(dc.cantidad * dc.precio_unitario), 0) AS TotalGastado,
                                MAX(c.fecha_compra) AS UltimaCompra
                            FROM proveedores p
                            LEFT JOIN materia_prima m ON m.id_proveedor = p.id_proveedor AND m.status = 1
                            LEFT JOIN compras c ON c.id_proveedor = p.id_proveedor AND c.status = 1
                            LEFT JOIN detalle_compras dc ON dc.id_compra = c.id_compra
                            WHERE p.status = 1
                            GROUP BY p.id_proveedor
                            ORDER BY TotalGastado DESC";

            } else {

                // Proveedores por gasto mensual en el año actual
                $query = "SELECT
                                CONCAT(p.tipo_id, ' ', p.id_proveedor, ' ', p.nombre_proveedor) AS Proveedor,
                                p.direccion_proveedor AS Direccion,
                                p.tlf_proveedor       AS Telefono,
                                p.email_proveedor     AS Email,
                                COUNT(DISTINCT m.id_materia_prima) AS TotalMateriasPrimas,
                                COUNT(DISTINCT c.id_compra)        AS TotalCompras,
                                COALESCE(SUM(dc.cantidad * dc.precio_unitario), 0) AS TotalGastado,
                                MONTH(c.fecha_compra) AS Mes
                            FROM proveedores p
                            LEFT JOIN materia_prima m ON m.id_proveedor = p.id_proveedor AND m.status = 1
                            LEFT JOIN compras c ON c.id_proveedor = p.id_proveedor
                                AND c.status = 1
                                AND YEAR(c.fecha_compra) = YEAR(CURDATE())
                            LEFT JOIN detalle_compras dc ON dc.id_compra = c.id_compra
                            WHERE p.status = 1
                            GROUP BY p.id_proveedor, Mes
                            ORDER BY TotalGastado DESC";
            }

            $stmt = $conn->prepare($query);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {

                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return ['status' => true, 'msj' => 'Proveedores encontrados con exito.', 'data' => $data];
            } else {

                return ['status' => false, 'msj' => 'Proveedores no encontrados o inactivos'];
            }

        } catch (PDOException $e) {

            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];

        }
    }
}

?>