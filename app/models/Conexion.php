<?php

namespace App\Natys\Models;

use PDO;
use PDOException;

require_once dirname(__DIR__, 2) . '/config/config.php';

abstract class Conexion {

    // Conexiones compartidas por todos los modelos (una por base de datos)
    protected static ?PDO $connNegocio = null;
    protected static ?PDO $connSeguridad = null;

    // Deja listas las conexiones; solo se abren la primera vez (Singleton)
    protected function __construct() {
        $this->getConnectionNegocio();
        $this->getConnectionSeguridad();
    }

    // Registra el detalle en el log y devuelve una respuesta generica al usuario
    protected function errorConsulta(PDOException $e): array {
        error_log('Error de base de datos: ' . $e->getMessage());
        return ['status' => false, 'msj' => 'Error al procesar la solicitud.'];
    }

    // Contrato: cada modelo define como atiende sus acciones
    abstract public function manejarAccion($action, $datos = null);

    // Devuelve la conexión a la base de datos del negocio; la crea si no existe
    protected function getConnectionNegocio(): PDO {
        return self::$connNegocio ??= $this->crearConexion(
            DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO, DB_USER_NEGOCIO, DB_PASS_NEGOCIO
        );
    }

    // Devuelve la conexión a la base de datos de seguridad; la crea si no existe
    protected function getConnectionSeguridad(): PDO {
        return self::$connSeguridad ??= $this->crearConexion(
            DB_HOST_SECURITY, DB_PORT_SECURITY, DB_NAME_SECURITY, DB_USER_SECURITY, DB_PASS_SECURITY
        );
    }

    // Único lugar del sistema que abre una conexión
    private function crearConexion(string $host, string $puerto, string $nombre, string $usuario, string $clave): PDO {
        try {
            return new PDO(
                natysMariaDbDsn($host, $puerto, $nombre),
                $usuario,
                $clave,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException | \InvalidArgumentException $e) {
            if (PHP_SAPI === 'cli') {
                throw $e;
            }
            $this->falloConexion($e);
        }
    }

    // Registra el detalle en el log y muestra un mensaje genérico al usuario
    private function falloConexion(\Exception $e): never {
        error_log('Error de conexión PDO: ' . $e->getMessage());
        http_response_code(500);
        die('Error de conexión con la base de datos. Intente más tarde.');
    }
}
