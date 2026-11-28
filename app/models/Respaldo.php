<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use DateTime;
use DOMDocument;
use App\Natys\Models\Conexion;
use App\Natys\Helpers\ValidacionTrait;

class Respaldo extends Conexion {

    use ValidacionTrait; // Activamos el Trait dinámico

    // Atributos de entidad Respaldo
    private $id_respaldo;
    private $nombre_archivo;
    private $tipo_respaldo;
    private $ruta_almacenamiento;
    private $peso_kb;
    private $total_registros;
    private $id_usuario;
    private $fecha_creacion;
    private $tipo_bd;

    // Propiedades adicionales para el proceso de respaldo / restauración
    private $base_datos;
    private $formato;
    private $tablas_seleccionadas = [];
    private $respaldar_todas = false;
    private $ruta_base;

    // Constructor
    public function __construct() {
        parent::__construct();
    }

    // SETTER para datos completos
    private function setRespaldoData($respaldo_json) {
        // Normalizar entrada si es JSON string o array
        $respaldo = is_string($respaldo_json) ? json_decode($respaldo_json, true) : $respaldo_json;

        if ($respaldo === null || !is_array($respaldo)) {
            return ['status' => false, 'msj' => 'JSON invalido.'];
        }

        $expre_numeric = '/^\d+$/';

        // 1. Validar y asignar id_usuario
        $id_usuario = trim((string)($respaldo['usuario_id'] ?? $respaldo['id_usuario'] ?? ''));
        if ($id_usuario === '' || !preg_match($expre_numeric, $id_usuario) || (int) $id_usuario <= 0) {
            return ['status' => false, 'msj' => 'El id_usuario es invalido.'];
        }
        $this->id_usuario = (int)$id_usuario;

        // 2. Validar y asignar tipo_respaldo
        $tipo_respaldo = trim((string)($respaldo['tipo_respaldo'] ?? ''));
        if ($tipo_respaldo === '' || !in_array($tipo_respaldo, ['completo', 'parcial', 'estructura'])) {
            return ['status' => false, 'msj' => 'El tipo_respaldo debe ser "completo", "parcial" o "estructura".'];
        }
        $this->tipo_respaldo = $tipo_respaldo;

        // 3. Validar y asignar base_datos
        $base_datos = trim((string)($respaldo['base_datos'] ?? ''));
        if (!in_array($base_datos, ['negocio', 'seguridad', 'ambas'], true)) {
            return ['status' => false, 'msj' => 'La base_datos es invalida.'];
        }
        $this->base_datos = $base_datos;
        $this->tipo_bd    = $base_datos;

        // 4. Validar y asignar formato
        $formato = trim((string)($respaldo['formato'] ?? ''));
        if ($formato === '' || !in_array($formato, ['sql', 'json', 'csv', 'xml', 'zip'])) {
            return ['status' => false, 'msj' => 'El formato es invalido.'];
        }
        $this->formato = $formato;
        if ($base_datos === 'ambas' && ($tipo_respaldo !== 'completo' || $formato !== 'sql')) {
            return ['status' => false, 'msj' => 'Ambas bases requieren un respaldo completo en SQL.'];
        }

        // 5. Asignar configuraciones de tablas y rutas
        $this->respaldar_todas      = (bool)($respaldo['respaldar_todas'] ?? false);
        $this->tablas_seleccionadas = is_array($respaldo['tablas'] ?? null) ? $respaldo['tablas'] : [];
        $this->ruta_base            = $base_datos === 'negocio' ? 'bd/negocioBD/backups/' : 'bd/seguridadBD/backups/';

        return ['status' => true, 'msj' => 'Datos validados y asignados correctamente.'];
    }

    // SETTER solo para validacion de ID
    private function setRespaldoID($respaldo_json) {
        $respaldo = is_string($respaldo_json) ? json_decode($respaldo_json, true) : $respaldo_json;

        if ($respaldo === null || !is_array($respaldo)) {
            return ['status' => false, 'msj' => 'JSON invalido.'];
        }

        $expre_numeric = '/^\d+$/';
        $id_respaldo = trim((string)($respaldo['id_respaldo'] ?? $respaldo['id'] ?? ''));
        if ($id_respaldo === '' || !preg_match($expre_numeric, $id_respaldo) || (int)$id_respaldo <= 0) {
            return ['status' => false, 'msj' => 'El id_respaldo es invalido.'];
        }

        $this->id_respaldo = (int)$id_respaldo;
        return ['status' => true, 'msj' => 'Datos validados y asignados correctamente.'];
    }

    /**
     * Valida tipo de base de datos para filtrado
     */
    private function setTipoBDData($json) {
        $data = is_string($json) ? json_decode($json, true) : $json;
        if ($data === null || !is_array($data)) {
            return ['status' => false, 'msj' => 'JSON invalido.'];
        }

        $tipo_bd = trim((string)($data['tipo_bd'] ?? ''));
        if (!in_array($tipo_bd, ['negocio', 'seguridad'])) {
            return ['status' => false, 'msj' => 'tipo_bd invalido. Debe ser "negocio" o "seguridad".'];
        }
        $this->tipo_bd = $tipo_bd;
        return ['status' => true, 'msj' => 'OK'];
    }

    /**
     * Valida datos para la programación automática de respaldos
     */
    private function setProgramarData($json) {
        $data = is_string($json) ? json_decode($json, true) : $json;
        if ($data === null || !is_array($data)) {
            return ['status' => false, 'msj' => 'JSON invalido.'];
        }

        $frecuencias = ['semanal', 'quincenal', 'mensual', 'anual'];
        $frecuencia  = trim((string)($data['frecuencia'] ?? ''));
        if (!in_array($frecuencia, $frecuencias)) {
            return ['status' => false, 'msj' => 'Frecuencia invalida.'];
        }

        $bases = ['negocio', 'seguridad', 'ambas'];
        $bd    = trim((string)($data['base_datos'] ?? ''));
        if (!in_array($bd, $bases)) {
            return ['status' => false, 'msj' => 'base_datos invalida.'];
        }

        $this->tipo_bd       = $bd;
        $this->tipo_respaldo = $frecuencia;
        $this->formato       = trim((string)($data['formato'] ?? 'sql'));
        $this->id_usuario    = intval($data['id_usuario'] ?? 0);

        if ($this->formato !== 'sql' || $this->id_usuario <= 0) {
            return ['status' => false, 'msj' => 'La programación requiere un usuario válido y formato SQL.'];
        }

        return ['status' => true, 'msj' => 'OK'];
    }

    /**
     * Valida base de datos y ruta para restauración desde archivo subido
     */
    private function setRestaurarArchivoData($json) {
        $data = is_string($json) ? json_decode($json, true) : $json;
        if ($data === null || !is_array($data)) {
            return ['status' => false, 'msj' => 'JSON invalido.'];
        }

        $base_datos = trim((string)($data['base_datos'] ?? ''));
        if (!in_array($base_datos, ['negocio', 'seguridad'])) {
            return ['status' => false, 'msj' => 'La base_datos es invalida.'];
        }
        $this->base_datos = $base_datos;

        $ruta = trim((string)($data['ruta_archivo'] ?? ''));
        if (empty($ruta) || !file_exists($ruta)) {
            return ['status' => false, 'msj' => 'El archivo temporal no existe.'];
        }
        $this->ruta_almacenamiento = $ruta;

        return ['status' => true, 'msj' => 'Datos validados correctamente.'];
    }

    /**
     * Valida datos para restauración de un respaldo existente en el sistema
     */
    private function setRestaurarData($json) {
        $data = is_string($json) ? json_decode($json, true) : $json;
        if ($data === null || !is_array($data)) {
            return ['status' => false, 'msj' => 'JSON invalido.'];
        }

        $expre_numeric = '/^\d+$/';
        $id_respaldo = trim((string)($data['id_respaldo'] ?? ''));
        if ($id_respaldo === '' || !preg_match($expre_numeric, $id_respaldo)) {
            return ['status' => false, 'msj' => 'El id_respaldo es invalido.'];
        }
        $this->id_respaldo = (int)$id_respaldo;

        $base_datos = trim((string)($data['base_datos'] ?? ''));
        if (!in_array($base_datos, ['negocio', 'seguridad'])) {
            return ['status' => false, 'msj' => 'La base_datos es invalida.'];
        }
        $this->base_datos = $base_datos;

        return ['status' => true, 'msj' => 'Datos validados correctamente.'];
    }

    // GETTERS
    private function getRespaldoData($key = null) {
        $datos = [
            'id'                  => $this->id_respaldo,
            'nombre_archivo'      => $this->nombre_archivo,
            'tipo_respaldo'       => $this->tipo_respaldo,
            'ruta_almacenamiento' => $this->ruta_almacenamiento,
            'peso_kb'             => $this->peso_kb,
            'total_registros'     => $this->total_registros,
            'id_usuario'          => $this->id_usuario,
            'fecha_creacion'      => $this->fecha_creacion,
            'tipo_bd'             => $this->tipo_bd,
            'formato'             => $this->formato,
            'base_datos'          => $this->base_datos
        ];

        if ($key !== null && array_key_exists($key, $datos)) {
            return $datos[$key];
        }

        return $datos;
    }

    // Getters individuales para compatibilidad directa
    private function getID() {
        return $this->getRespaldoData('id');
    }

    private function getNombreArchivo() {
        return $this->getRespaldoData('nombre_archivo');
    }

    private function getTipoRespaldo() {
        return $this->getRespaldoData('tipo_respaldo');
    }

    private function getRutaAlmacenamiento() {
        return $this->getRespaldoData('ruta_almacenamiento');
    }

    private function getPesoKB() {
        return $this->getRespaldoData('peso_kb');
    }

    private function getTotalRegistros() {
        return $this->getRespaldoData('total_registros');
    }

    private function getIdUsuario() {
        return $this->getRespaldoData('id_usuario');
    }

    private function getFechaCreacion() {
        return $this->getRespaldoData('fecha_creacion');
    }

    private function getTipoBD() {
        return $this->getRespaldoData('tipo_bd');
    }

    private function getFormato() {
        return $this->getRespaldoData('formato');
    }

    // Manejador de acciones
    public function manejarAccion($action, $respaldo_json = null) {
        switch ($action) {

            case 'crear_respaldo':
                $validacion = $this->setRespaldoData($respaldo_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                if ($this->tipo_respaldo === 'completo' && $this->formato === 'sql') {
                    try {
                        return (new RespaldoCompleto(self::$connSeguridad))->generar($this->base_datos, $this->id_usuario);
                    } catch (\Exception $e) {
                        return $this->errorRespaldoCompleto($e);
                    }
                }
                return $this->Registrar_Respaldo();

            case 'obtener':
                $validacion = $this->setRespaldoID($respaldo_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Obtener_Respaldo();

            case 'obtenerTablasNegocio':
                return $this->Obtener_Tablas_Negocio();

            case 'obtenerTablasSeguridad':
                return $this->Obtener_Tablas_Seguridad();

            case 'consultar':
                return $this->Mostrar_Respaldos();

            case 'obtener_descarga':
                $validacion = $this->setRespaldoID($respaldo_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Obtener_Respaldo_Descarga();

            case 'programar_respaldo':
                $validacion = $this->setProgramarData($respaldo_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Registrar_Programacion();

            case 'obtener_programacion':
                return $this->Obtener_Programacion();

            case 'desactivar_programacion':
                return $this->Desactivar_Programacion();

            case 'verificar_y_ejecutar':
                return $this->Verificar_Y_Ejecutar_Programado();

            case 'respaldar_cambios':
                try {
                    $servicio = new \App\Natys\Models\Backups\RespaldoBinlog(self::$connSeguridad);
                    return ['status' => true, 'manifiesto' => $servicio->generar(
                        $respaldo_json['estrategia'], $respaldo_json['base'], $respaldo_json['anterior']
                    )];
                } catch (\Exception $e) {
                    error_log('Error al respaldar cambios: ' . $e->getMessage());
                    return ['status' => false, 'msj' => $e instanceof \PDOException
                        ? 'No se pudo capturar el binlog. Revisa la configuración y el registro del servidor.'
                        : $e->getMessage()];
                }

            case 'restaurar_archivo':
                $validacion = $this->setRestaurarArchivoData($respaldo_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Restaurar_Desde_Ruta();

            case 'obtener_por_bd':
                $validacion = $this->setTipoBDData($respaldo_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Obtener_Respaldos_Por_BD();

            case 'restaurar':
                $validacion = $this->setRestaurarData($respaldo_json);
                if (!$validacion['status']) {
                    return $validacion;
                }
                return $this->Restaurar_Respaldo();

            default:
                return ['status' => false, 'msj' => 'Accion Invalida.'];
        }
    }

    private function errorRespaldoCompleto(\Exception $e): array {
        error_log('Error de respaldo completo: ' . $e->getMessage());
        return ['status' => false, 'msj' => 'No se pudo completar el respaldo. Revisa la configuración y el registro del servidor.'];
    }

    // FUNCIONES PARA LOS METODOS
    private function Registrar_Respaldo() {

        try {
            $raiz_proyecto = realpath(__DIR__ . '/../../');
            $directorio_respaldo = $raiz_proyecto . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $this->ruta_base);

            // Crear carpeta si no existe
            if (!is_dir($directorio_respaldo)) {
                mkdir($directorio_respaldo, 0755, true);
            }

            // Conectar a la base de datos destino
            $conn = $this->conectarBaseDatos($this->base_datos);

            // Generar nombre de archivo único
            $fecha = date('Y-m-d_H-i-s');
            $nombre_archivo = "respaldo_{$this->base_datos}_{$this->tipo_respaldo}_{$fecha}.{$this->formato}";
            $ruta_completa = $directorio_respaldo . $nombre_archivo;

            // Obtener tablas a respaldar
            $tablas = $this->obtenerTablasARespaldar($conn);

            if (empty($tablas)) {
                return ['status' => false, 'msj' => 'No hay tablas para respaldar.'];
            }

            // Contar registros totales
            $total_registros = $this->contarRegistrosTotales($conn, $tablas);

            // Generar contenido por formato
            $contenido = $this->generarRespaldoPorFormato($conn, $tablas);

            if ($contenido === false) {
                return ['status' => false, 'msj' => 'Error al generar el contenido del respaldo.'];
            }

            // Guardar archivo en disco
            file_put_contents($ruta_completa, $contenido);

            if (!file_exists($ruta_completa)) {
                return ['status' => false, 'msj' => 'Error al guardar el archivo de respaldo.'];
            }

            $peso_bytes = filesize($ruta_completa);
            $peso_kb = round($peso_bytes / 1024, 2);

            // Asignar valores para inserción en BD
            $this->nombre_archivo      = $nombre_archivo;
            $this->ruta_almacenamiento = rtrim($this->ruta_base, '/\\') . '/' . $nombre_archivo;
            $this->peso_kb             = $peso_kb;
            $this->total_registros     = $total_registros;
            $this->fecha_creacion      = date('Y-m-d H:i:s');
            $this->tipo_bd             = $this->base_datos;

            $resultado_db = $this->insertarRespaldoDB();

            if (!$resultado_db['status']) {
                error_log("Error al registrar respaldo en BD: " . $resultado_db['msj']);
            }

            return [
                'status'          => true,
                'msj'             => 'Respaldo creado exitosamente.',
                'archivo'         => $nombre_archivo,
                'ruta_completa'   => $ruta_completa,
                'ruta_relativa'   => $this->ruta_almacenamiento,
                'peso_kb'         => $peso_kb,
                'total_registros' => $total_registros
            ];

        } catch (\Exception $e) {
            error_log('Error en Registrar_Respaldo: ' . $e->getMessage());
            return ['status' => false, 'msj' => 'Error al generar respaldo: ' . $e->getMessage()];
        }
    }

    /**
     * Retorna conexión según la base de datos solicitada
     */
    private function conectarBaseDatos($base_datos) {
        if ($base_datos === 'negocio') {
            return self::$connNegocio;
        }
        return self::$connSeguridad;
    }

    /**
     * Extrae las tablas físicas a respaldar según configuración
     */
    private function obtenerTablasARespaldar($conn) {
        try {
            if ($this->respaldar_todas || $this->tipo_respaldo === 'completo') {
                try {
                    $dbNameActual = $conn->query("SELECT DATABASE()")->fetchColumn();

                    if (!$dbNameActual) {
                        $stmtSchema = $conn->query("SELECT SCHEMA()");
                        $dbNameActual = $stmtSchema ? $stmtSchema->fetchColumn() : $this->base_datos;
                    }

                    $query = "SELECT TABLE_NAME 
                            FROM INFORMATION_SCHEMA.TABLES 
                            WHERE TABLE_SCHEMA = :db_name 
                            AND TABLE_TYPE = 'BASE TABLE'";

                    $stmt = $conn->prepare($query);
                    $stmt->execute([':db_name' => $dbNameActual]);

                    return $stmt->fetchAll(PDO::FETCH_COLUMN);

                } catch (\Exception $e) {
                    error_log("Error en obtenerTablasARespaldar: " . $e->getMessage());
                    return [];
                }
            }
            return $this->tablas_seleccionadas;
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    /**
     * Cuenta el total de filas de todas las tablas seleccionadas
     */
    private function contarRegistrosTotales($conn, $tablas) {
        try {
            $total = 0;
            foreach ($tablas as $tabla) {
                try {
                    $stmt = $conn->query("SELECT COUNT(*) as total FROM `{$tabla}`");
                    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
                    $total += $resultado['total'];
                } catch (\Exception $e) {
                    error_log("Error al contar registros de {$tabla}: " . $e->getMessage());
                }
            }
            return $total;
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    /**
     * Enrutador para generar el contenido en el formato seleccionado
     */
    private function generarRespaldoPorFormato($conn, $tablas) {
        switch ($this->formato) {
            case 'sql':
                return $this->generarSQL($conn, $tablas);
            case 'json':
                return $this->generarJSON($conn, $tablas);
            case 'csv':
                return $this->generarCSV($conn, $tablas);
            case 'xml':
                return $this->generarXML($conn, $tablas);
            default:
                return false;
        }
    }

    /**
     * Genera respaldo en formato SQL estándar
     */
    private function generarSQL($conn, $tablas) {
        try {
            $sql = "-- Respaldo generado: " . date('Y-m-d H:i:s') . "\n";
            $sql .= "-- Base de datos: " . $this->base_datos . "\n";
            $sql .= "-- Tipo: " . $this->tipo_respaldo . "\n\n";

            foreach ($tablas as $tabla) {
                try {
                    $stmt = $conn->query("SHOW CREATE TABLE `{$tabla}`");
                    $createTable = $stmt->fetch(PDO::FETCH_ASSOC);

                    $sql .= "DROP TABLE IF EXISTS `{$tabla}`;\n";
                    $sql .= $createTable['Create Table'] . ";\n\n";

                    if ($this->tipo_respaldo === 'completo') {
                        $stmt = $conn->query("SELECT * FROM `{$tabla}`");
                        $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if (!empty($datos)) {
                            foreach ($datos as $fila) {
                                $sql .= "INSERT INTO `{$tabla}` VALUES (";
                                $valores = [];
                                foreach ($fila as $valor) {
                                    $valores[] = $valor === null ? "NULL" : $conn->quote($valor);
                                }
                                $sql .= implode(', ', $valores) . ");\n";
                            }
                            $sql .= "\n";
                        }
                    }
                } catch (\Exception $e) {
                    error_log("Error al procesar tabla {$tabla}: " . $e->getMessage());
                }
            }

            return $sql;
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    /**
     * Genera respaldo en formato JSON
     */
    private function generarJSON($conn, $tablas) {
        try {
            $respaldo = [
                'metadata' => [
                    'fecha'         => date('Y-m-d H:i:s'),
                    'base_datos'    => $this->base_datos,
                    'tipo_respaldo' => $this->tipo_respaldo,
                    'formato'       => 'json',
                    'total_tablas'  => count($tablas)
                ],
                'datos' => []
            ];

            foreach ($tablas as $tabla) {
                try {
                    $datos = ($this->tipo_respaldo === 'completo')
                        ? $conn->query("SELECT * FROM `{$tabla}`")->fetchAll(PDO::FETCH_ASSOC)
                        : [];

                    $respaldo['datos'][$tabla] = [
                        'registros'       => $datos,
                        'total_registros' => count($datos)
                    ];
                } catch (\Exception $e) {
                    error_log("Error al procesar tabla {$tabla}: " . $e->getMessage());
                    $respaldo['datos'][$tabla] = ['error' => $e->getMessage()];
                }
            }

            return json_encode($respaldo, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    /**
     * Genera respaldo en formato CSV
     */
    private function generarCSV($conn, $tablas) {
        try {
            $output = fopen('php://temp', 'r+');

            foreach ($tablas as $tabla) {
                try {
                    fputcsv($output, ["--- TABLA: {$tabla} ---"]);

                    if ($this->tipo_respaldo === 'completo') {
                        $columnas = $conn->query("SHOW COLUMNS FROM `{$tabla}`")->fetchAll(PDO::FETCH_COLUMN);
                        fputcsv($output, $columnas);

                        $stmt = $conn->query("SELECT * FROM `{$tabla}`");
                        while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            fputcsv($output, $fila);
                        }
                    }

                    fputcsv($output, []);
                } catch (\Exception $e) {
                    error_log("Error al procesar tabla {$tabla}: " . $e->getMessage());
                }
            }

            rewind($output);
            $csv = stream_get_contents($output);
            fclose($output);

            return $csv;
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    /**
     * Genera respaldo en formato XML
     */
    private function generarXML($conn, $tablas) {
        try {
            $xml = new DOMDocument('1.0', 'UTF-8');
            $xml->formatOutput = true;

            $root = $xml->createElement('respaldo');
            $root->setAttribute('fecha', date('Y-m-d H:i:s'));
            $root->setAttribute('base_datos', $this->base_datos);
            $root->setAttribute('tipo_respaldo', $this->tipo_respaldo);
            $xml->appendChild($root);

            foreach ($tablas as $tabla) {
                $tablaElement = $xml->createElement('tabla');
                $tablaElement->setAttribute('nombre', $tabla);

                if ($this->tipo_respaldo === 'completo') {
                    try {
                        $stmt = $conn->query("SELECT * FROM `{$tabla}`");
                        $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($datos as $fila) {
                            $registro = $xml->createElement('registro');
                            foreach ($fila as $campo => $valor) {
                                $campoElement = $xml->createElement($campo);
                                $campoElement->appendChild($xml->createCDATASection((string)$valor));
                                $registro->appendChild($campoElement);
                            }
                            $tablaElement->appendChild($registro);
                        }
                    } catch (\Exception $e) {
                        error_log("Error al procesar tabla {$tabla}: " . $e->getMessage());
                    }
                }

                $root->appendChild($tablaElement);
            }

            return $xml->saveXML();
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    // Inserta metadatos del respaldo en la BD de seguridad
    private function Insertar_Registro_Respaldo($conn) {
        try {
            $query = "INSERT INTO respaldos
                        (nombre_archivo, tipo_respaldo, ruta_almacenamiento, peso_kb, total_registros, id_usuario, fecha_creacion, tipo_bd, formato)
                    VALUES
                        (:nombre, :tipo, :ruta, :peso, :registros, :usuario, NOW(), :bd, :formato)";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(":nombre",    $this->getNombreArchivo());
            $stmt->bindValue(":tipo",      $this->getTipoRespaldo());
            $stmt->bindValue(":ruta",      $this->getRutaAlmacenamiento());
            $stmt->bindValue(":peso",      $this->getPesoKB());
            $stmt->bindValue(":registros", $this->getTotalRegistros());
            $stmt->bindValue(":usuario",   $this->getIdUsuario());
            $stmt->bindValue(":bd",        $this->getTipoBD());
            $stmt->bindValue(":formato",   $this->getFormato());

            $stmt->execute();
            $this->id_respaldo = (int)$conn->lastInsertId();
            return $this->id_respaldo;
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    private function insertarRespaldoDB() {

        try {
            $conn = self::$connSeguridad;
            $id = $this->Insertar_Registro_Respaldo($conn);

            return ['status' => true, 'msj' => 'Respaldo registrado en BD', 'id' => $id];

        } catch (PDOException $e) {
            error_log('Error al insertar respaldo: ' . $e->getMessage());
            return ['status' => false, 'msj' => 'Error en BD: ' . $e->getMessage()];
        }
    }

    /**
     * Obtiene el listado de tablas de la base de datos de Negocio
     */
    private function Obtener_Tablas_Negocio() {

        try {
            $conn = self::$connNegocio;
            $stmt = $conn->prepare("SHOW TABLES");

            if ($stmt->execute()) {
                $tablas = $stmt->fetchAll(PDO::FETCH_COLUMN);
                $tablasFormateadas = [];

                foreach ($tablas as $tabla) {
                    $tablasFormateadas[] = [
                        'nombre' => $tabla,
                        'label'  => ucwords(str_replace('_', ' ', $tabla))
                    ];
                }

                return ['status' => true, 'msj' => 'Tablas obtenidas', 'data' => $tablasFormateadas];
            }

            return ['status' => false, 'msj' => 'Error al obtener tablas'];

        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * Obtiene el listado de tablas de la base de datos de Seguridad
     */
    private function Obtener_Tablas_Seguridad() {

        try {
            $conn = self::$connSeguridad;
            $stmt = $conn->prepare("SHOW TABLES");

            if ($stmt->execute()) {
                $tablas = $stmt->fetchAll(PDO::FETCH_COLUMN);
                $tablasFormateadas = [];

                foreach ($tablas as $tabla) {
                    $tablasFormateadas[] = [
                        'nombre' => $tabla,
                        'label'  => ucwords(str_replace('_', ' ', $tabla))
                    ];
                }

                return ['status' => true, 'msj' => 'Tablas obtenidas', 'data' => $tablasFormateadas];
            }

            return ['status' => false, 'msj' => 'Error al obtener tablas'];

        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    /**
     * Lista el historial completo de respaldos
     */
    private function Mostrar_Respaldos() {

        try {
            $conn = self::$connSeguridad;

            $query = "SELECT r.*, u.nombre_usuario
                        FROM respaldos r 
                        LEFT JOIN usuarios u ON u.id_usuario = r.id_usuario
                        ORDER BY fecha_creacion DESC";

            $stmt = $conn->prepare($query);

            if ($stmt->execute()) {
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($data as &$respaldo) {
                    $respaldo['archivo_disponible'] = $this->respaldoDisponible($respaldo);
                }
                unset($respaldo);
                return ['status' => true, 'msj' => 'Respaldos encontrados', 'data' => $data];
            }

            return ['status' => false, 'msj' => 'No se encontraron respaldos'];

        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    // Consulta un respaldo por su ID
    private function Consultar_Respaldo_Por_ID($conn, $id) {
        try {
            $query = "SELECT * FROM respaldos WHERE id_respaldo = :id";
            $stmt = $conn->prepare($query);
            $stmt->bindValue(":id", $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    // Obtiene un respaldo por ID (activo)
    private function Obtener_Respaldo() {

        try {
            $conn = self::$connSeguridad;
            $data = $this->Consultar_Respaldo_Por_ID($conn, $this->getID());

            if (isset($data['id_respaldo'])) {
                return ['status' => true, 'msj' => 'Respaldo encontrado', 'data' => $data];
            }
            return ['status' => false, 'msj' => 'Respaldo no encontrado'];

        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    // Obtiene metadatos de un respaldo para descarga directa
    private function Obtener_Respaldo_Descarga() {

        try {
            $conn = self::$connSeguridad;
            $data = $this->Consultar_Respaldo_Por_ID($conn, $this->getID());

            if (isset($data['id_respaldo'])) {
                return ['status' => true, 'msj' => 'Respaldo encontrado', 'data' => $data];
            }
            return ['status' => false, 'msj' => 'Respaldo no encontrado'];

        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    // Obtiene respaldos filtrados por el tipo de base de datos
    private function Obtener_Respaldos_Por_BD() {

        try {
            $conn = self::$connSeguridad;

            $query = "SELECT r.id_respaldo, r.nombre_archivo, r.formato, r.tipo_respaldo, r.ruta_almacenamiento,
                             r.fecha_creacion, r.peso_kb, r.total_registros, r.tipo_bd,
                             u.nombre_usuario
                      FROM respaldos r
                      LEFT JOIN usuarios u ON u.id_usuario = r.id_usuario
                      WHERE r.tipo_bd = :tipo_bd AND r.formato = 'sql' AND r.ruta_almacenamiento NOT LIKE 'respaldos-v2/%'
                      ORDER BY r.fecha_creacion DESC";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(":tipo_bd", $this->getTipoBD());

            if ($stmt->execute()) {
                $data = [];
                while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    if ($this->respaldoDisponible($fila)) {
                        unset($fila['ruta_almacenamiento']);
                        $data[] = $fila;
                    }
                }
                return ['status' => true, 'msj' => 'Respaldos encontrados', 'data' => $data];
            }

            return ['status' => false, 'msj' => 'No se encontraron respaldos'];

        } catch (PDOException $e) {
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    private function respaldoDisponible(array $respaldo): bool {
        if (empty($respaldo['respaldo_uid'])) {
            return self::resolverExportacion($respaldo['ruta_almacenamiento']) !== null;
        }
        try {
            RespaldoCompleto::resolverArchivo($respaldo['ruta_almacenamiento'], $respaldo['respaldo_uid']);
            RespaldoCompleto::resolverArchivo($respaldo['ruta_almacenamiento'], $respaldo['respaldo_uid'], true);
            return true;
        } catch (\RuntimeException $e) {
            return false;
        }
    }

    public static function resolverExportacion(string $ubicacion): ?string {
        $partes = explode('/', str_replace('\\', '/', $ubicacion));
        if (count($partes) !== 4 || $partes[0] !== 'bd'
            || !in_array($partes[1], ['negocioBD', 'seguridadBD'], true) || $partes[2] !== 'backups'
            || !preg_match('/\Arespaldo_[a-z0-9_.-]+\z/i', $partes[3])) {
            return null;
        }

        $directorio = realpath(dirname(__DIR__, 2) . '/' . implode('/', array_slice($partes, 0, 3)));
        if ($directorio === false) {
            return null;
        }
        $ruta = realpath($directorio . DIRECTORY_SEPARATOR . $partes[3]);
        return $ruta !== false && dirname($ruta) === $directorio && is_file($ruta) ? $ruta : null;
    }

    // Restaura la base de datos a partir de un registro de respaldo
    private function Restaurar_Respaldo() {

        try {
            $conn_seg = self::$connSeguridad;
            $respaldo = $this->Consultar_Respaldo_Por_ID($conn_seg, $this->getID());

            if (!isset($respaldo['id_respaldo'])) {
                return ['status' => false, 'msj' => 'Respaldo no encontrado en la base de datos.'];
            }

            if (!empty($respaldo['respaldo_uid']) || $respaldo['tipo_bd'] !== $this->base_datos) {
                return ['status' => false, 'msj' => 'Este archivo requiere el procedimiento de restauración correspondiente a su respaldo.'];
            }

            $ruta_absoluta = self::resolverExportacion($respaldo['ruta_almacenamiento']);

            if ($ruta_absoluta === null) {
                return ['status' => false, 'msj' => 'El archivo de respaldo no existe en el servidor.'];
            }

            $formato = strtolower($respaldo['formato']);
            if ($formato !== 'sql') {
                return ['status' => false, 'msj' => 'Solo se pueden restaurar archivos en formato SQL.'];
            }

            $conn_target = $this->conectarBaseDatos($this->base_datos);

            $snapshot_antes = $this->snapshotDB($conn_target);
            $resultado = $this->Ejecutar_SQL($conn_target, $ruta_absoluta);

            if (isset($resultado['status']) && $resultado['status'] === true) {
                $resultado['diff'] = $this->compararSnapshot($snapshot_antes, $resultado['tablas']);
            }

            return $resultado;

        } catch (\Exception $e) {
            error_log('Error en Restaurar_Respaldo: ' . $e->getMessage());
            return ['status' => false, 'msj' => 'Error al restaurar: ' . $e->getMessage()];
        }
    }

    /**
     * Restaura una base de datos directamente desde una ruta de archivo local
     */
    private function Restaurar_Desde_Ruta() {

        try {
            $conn_target = $this->conectarBaseDatos($this->base_datos);
            $snapshot_antes = $this->snapshotDB($conn_target);

            $resultado = $this->Ejecutar_SQL($conn_target, $this->ruta_almacenamiento);

            if (isset($resultado['status']) && $resultado['status'] === true) {
                $resultado['diff'] = $this->compararSnapshot($snapshot_antes, $resultado['tablas']);
            }

            return $resultado;

        } catch (\Exception $e) {
            error_log('Error en Restaurar_Desde_Ruta: ' . $e->getMessage());
            return ['status' => false, 'msj' => 'Error al restaurar: ' . $e->getMessage()];
        }
    }

    /**
     * Captura el estado actual de conteo de registros por tabla
     */
    private function snapshotDB($conn) {
        try {
            $snapshot = [];
            try {
                $tablas = $conn->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
                foreach ($tablas as $tabla) {
                    $row = $conn->query("SELECT COUNT(*) as total FROM `{$tabla}`")->fetch(PDO::FETCH_ASSOC);
                    $snapshot[$tabla] = intval($row['total']);
                }
            } catch (\Exception $e) {
                error_log('Error en snapshotDB: ' . $e->getMessage());
            }
            return $snapshot;
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                return ['status' => false, 'msj' => $e->errorInfo[2] ?? $e->getMessage()];
            }
            return ['status' => false, 'msj' => 'Error en la consulta: ' . $e->getMessage()];
        }
    }

    /**
     * Compara los conteos antes y después de restaurar para generar el diff
     */
    private function compararSnapshot($antes, $tablas_despues) {
        $diff = [];
        foreach ($tablas_despues as $item) {
            $tabla   = $item['tabla'];
            $despues = $item['registros'];

            if (!array_key_exists($tabla, $antes)) {
                $diff[] = ['tabla' => $tabla, 'estado' => 'nueva', 'antes' => 0, 'despues' => $despues, 'cambio' => $despues];
            } elseif ($despues > $antes[$tabla]) {
                $diff[] = ['tabla' => $tabla, 'estado' => 'aumentado', 'antes' => $antes[$tabla], 'despues' => $despues, 'cambio' => $despues - $antes[$tabla]];
            } elseif ($despues < $antes[$tabla]) {
                $diff[] = ['tabla' => $tabla, 'estado' => 'reducido', 'antes' => $antes[$tabla], 'despues' => $despues, 'cambio' => $antes[$tabla] - $despues];
            } else {
                $diff[] = ['tabla' => $tabla, 'estado' => 'igual', 'antes' => $antes[$tabla], 'despues' => $despues, 'cambio' => 0];
            }
        }
        return $diff;
    }

    /**
     * Ejecuta sentencias SQL de restauración delimitadas
     */
    private function Ejecutar_SQL($conn, $ruta) {
        try {
            $sql_contenido = file_get_contents($ruta);
            if ($sql_contenido === false) {
                return ['status' => false, 'msj' => 'No se pudo leer el archivo SQL.'];
            }

            if (preg_match('/^\h*(?:USE\h+|CREATE\h+DATABASE\h+|DELIMITER\h+)/im', $sql_contenido)) {
                return ['status' => false, 'msj' => 'Este volcado requiere el procedimiento de restauración con el cliente de MariaDB.'];
            }

            // Eliminar comentarios de una línea y de bloque
            $sql_limpio = preg_replace('/^--[^\n]*\n?/m', '', $sql_contenido);
            $sql_limpio = preg_replace('/\/\*.*?\*\//s', '', $sql_limpio);

            $sentencias = [];
            $buffer = '';
            foreach (explode("\n", $sql_limpio) as $linea) {
                $linea = trim($linea);
                if ($linea === '') continue;
                $buffer .= ' ' . $linea;
                if (substr(rtrim($buffer), -1) === ';') {
                    $stmt_text = trim(substr(rtrim($buffer), 0, -1));
                    if (!empty($stmt_text)) {
                        $sentencias[] = $stmt_text;
                    }
                    $buffer = '';
                }
            }

            $conn->exec('SET FOREIGN_KEY_CHECKS = 0');
            $conn->exec('SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO"');

            $ejecutadas = 0;
            $tablas_restauradas = [];

            foreach ($sentencias as $sentencia) {
                $stmt_trim = trim($sentencia);
                if (empty($stmt_trim)) continue;

                $conn->exec($stmt_trim);
                $ejecutadas++;

                if (preg_match('/DROP\s+TABLE\s+IF\s+EXISTS\s+`?(\w+)`?/i', $stmt_trim, $match)) {
                    $tablas_restauradas[] = $match[1];
                }
            }

            $conn->exec('SET FOREIGN_KEY_CHECKS = 1');

            $detalle_tablas = [];
            foreach ($tablas_restauradas as $tabla) {
                try {
                    $stmt = $conn->query("SELECT COUNT(*) as total FROM `{$tabla}`");
                    $row  = $stmt->fetch(PDO::FETCH_ASSOC);
                    $detalle_tablas[] = [
                        'tabla'     => $tabla,
                        'registros' => intval($row['total'])
                    ];
                } catch (\Exception $ex) {
                    $detalle_tablas[] = ['tabla' => $tabla, 'registros' => 0];
                }
            }

            return [
                'status'           => true,
                'msj'              => 'Base de datos restaurada exitosamente.',
                'tablas'           => $detalle_tablas,
                'total_sentencias' => $ejecutadas
            ];

        } catch (PDOException $e) {
            try { $conn->exec('SET FOREIGN_KEY_CHECKS = 1'); } catch (\Exception $ex) {}
            error_log('Error al ejecutar SQL de restauracion: ' . $e->getMessage());
            return ['status' => false, 'msj' => 'Error al ejecutar el SQL: ' . $e->getMessage()];
        }
    }

    // RESPALDO PROGRAMADO
    private function calcularProxima($frecuencia, $desde = null) {
        $base = $desde ? new DateTime($desde) : new DateTime();

        switch ($frecuencia) {
            case 'semanal':   $base->modify('+7 days');  break;
            case 'quincenal': $base->modify('+14 days'); break;
            case 'mensual':   $base->modify('+1 month'); break;
            case 'anual':     $base->modify('+1 year');  break;
        }

        return $base->format('Y-m-d H:i:s');
    }

    private function Desactivar_Programaciones_Activas($conn) {
        $conn->exec("UPDATE respaldo_programado SET activo = 0 WHERE activo = 1");
    }

    private function Insertar_Programacion(PDO $conn, string $proxima, string $ahora): void {
        $query = "INSERT INTO respaldo_programado
                    (frecuencia, base_datos, formato, activo, ultima_ejecucion, proxima_ejecucion, id_usuario, fecha_creacion)
                VALUES
                    (:frecuencia, :bd, :formato, 1, NULL, :proxima, :usuario, :ahora)";

        $stmt = $conn->prepare($query);
        $stmt->execute([
            'frecuencia' => $this->tipo_respaldo,
            'bd' => $this->tipo_bd,
            'formato' => $this->formato,
            'proxima' => $proxima,
            'usuario' => $this->id_usuario,
            'ahora' => $ahora,
        ]);
    }

    private function Consultar_Programacion_Activa($conn) {
        $query = "SELECT rp.*, u.nombre_usuario
                    FROM respaldo_programado rp
                    LEFT JOIN usuarios u ON u.id_usuario = rp.id_usuario
                    WHERE rp.activo = 1
                    ORDER BY rp.fecha_creacion DESC
                    LIMIT 1";

        return $conn->query($query)->fetch(PDO::FETCH_ASSOC);
    }

    private function Obtener_Programacion_Pendiente(PDO $conn) {
        $stmt = $conn->prepare(
            "SELECT * FROM respaldo_programado
             WHERE activo = 1 AND proxima_ejecucion <= :ahora
             ORDER BY proxima_ejecucion, id_programado
             LIMIT 1"
        );
        $stmt->execute(['ahora' => (new DateTime())->format('Y-m-d H:i:s')]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function Actualizar_Ejecucion_Programada(PDO $conn, int $id, string $ahora, string $proxima): void {
        $stmt = $conn->prepare(
            "UPDATE respaldo_programado
             SET ultima_ejecucion = :ultima, proxima_ejecucion = :proxima
             WHERE id_programado = :id"
        );
        $stmt->execute(['ultima' => $ahora, 'proxima' => $proxima, 'id' => $id]);
    }

    private function conBloqueoProgramacion(callable $accion, array $ocupado): array {
        $conn = self::$connSeguridad;
        $nombre = "SHA2(CONCAT(DATABASE(), ':natys:programacion-respaldos'), 256)";
        $bloqueo = $conn->query("SELECT GET_LOCK($nombre, 0)")->fetchColumn();
        if ((string) $bloqueo === '0') {
            return $ocupado;
        }
        if ((string) $bloqueo !== '1') {
            throw new \RuntimeException('No se pudo bloquear la programación de respaldos.');
        }

        try {
            return $accion($conn);
        } finally {
            try {
                $conn->query("SELECT RELEASE_LOCK($nombre)")->closeCursor();
            } catch (PDOException $e) {
                error_log('No se pudo liberar el bloqueo de respaldos: ' . $e->getMessage());
            }
        }
    }

    private function Registrar_Programacion() {
        try {
            return $this->conBloqueoProgramacion(function (PDO $conn): array {
                $conn->beginTransaction();
                try {
                    $ahora = (new DateTime())->format('Y-m-d H:i:s');
                    $proxima = $this->calcularProxima($this->tipo_respaldo, $ahora);
                    $this->Desactivar_Programaciones_Activas($conn);
                    $this->Insertar_Programacion($conn, $proxima, $ahora);
                    $conn->commit();
                    return ['status' => true, 'msj' => 'Programación guardada correctamente.', 'proxima' => $proxima];
                } catch (\Throwable $e) {
                    if ($conn->inTransaction()) {
                        $conn->rollBack();
                    }
                    throw $e;
                }
            }, ['status' => false, 'msj' => 'Hay un respaldo programado en ejecución.']);
        } catch (\Exception $e) {
            error_log('Error al programar respaldo: ' . $e->getMessage());
            return ['status' => false, 'msj' => 'No se pudo guardar la programación.'];
        }
    }

    private function Obtener_Programacion() {
        try {
            $data = $this->Consultar_Programacion_Activa(self::$connSeguridad);
            return ['status' => true, 'data' => $data ?: null];
        } catch (PDOException $e) {
            error_log('Error al consultar la programación de respaldos: ' . $e->getMessage());
            return ['status' => false, 'msj' => 'No se pudo consultar la programación.'];
        }
    }

    private function Desactivar_Programacion() {
        try {
            return $this->conBloqueoProgramacion(function (PDO $conn): array {
                $this->Desactivar_Programaciones_Activas($conn);
                return ['status' => true, 'msj' => 'Programación desactivada.'];
            }, ['status' => false, 'msj' => 'Hay un respaldo programado en ejecución.']);
        } catch (\Exception $e) {
            error_log('Error al desactivar respaldo programado: ' . $e->getMessage());
            return ['status' => false, 'msj' => 'No se pudo desactivar la programación.'];
        }
    }

    private function Verificar_Y_Ejecutar_Programado() {
        try {
            return $this->conBloqueoProgramacion(function (PDO $conn): array {
                $prog = $this->Obtener_Programacion_Pendiente($conn);
                if (!$prog) {
                    return ['status' => true, 'msj' => 'Sin respaldo pendiente.', 'ejecutado' => false];
                }

                if ($prog['formato'] === 'sql') {
                    $uid = substr(hash('sha256', implode(':', [
                        DB_NAME_SECURITY, $prog['id_programado'], $prog['proxima_ejecucion'],
                    ])), 0, 32);
                    $respaldo = (new RespaldoCompleto($conn))->generar(
                        $prog['base_datos'], (int) $prog['id_usuario'], $uid
                    );
                    $archivos = [$respaldo['archivo']];
                } else {
                    $archivos = $this->generarExportacionesProgramadas($prog);
                }

                $ahora = (new DateTime())->format('Y-m-d H:i:s');
                $proxima = $this->calcularProxima($prog['frecuencia'], $ahora);
                $this->Actualizar_Ejecucion_Programada($conn, (int) $prog['id_programado'], $ahora, $proxima);

                return [
                    'status' => true,
                    'msj' => 'Respaldo automático ejecutado.',
                    'archivos' => $archivos,
                    'proxima' => $proxima,
                    'ejecutado' => true,
                ];
            }, ['status' => true, 'msj' => 'Ya hay una ejecución en curso.', 'ejecutado' => false]);
        } catch (\Exception $e) {
            return $this->errorRespaldoCompleto($e) + ['ejecutado' => false];
        }
    }

    private function generarExportacionesProgramadas(array $prog): array {
        $bases = $prog['base_datos'] === 'ambas' ? ['negocio', 'seguridad'] : [$prog['base_datos']];
        $archivos = [];
        foreach ($bases as $bd) {
            $this->base_datos = $bd;
            $this->tipo_respaldo = 'completo';
            $this->formato = $prog['formato'];
            $this->respaldar_todas = true;
            $this->tablas_seleccionadas = [];
            $this->id_usuario = $prog['id_usuario'];
            $this->ruta_base = $bd === 'negocio' ? 'bd/negocioBD/backups/' : 'bd/seguridadBD/backups/';
            $res = $this->Registrar_Respaldo();
            if (!$res['status']) {
                throw new \RuntimeException($res['msj']);
            }
            $archivos[] = $res['archivo'];
        }
        return $archivos;
    }
}
?>
