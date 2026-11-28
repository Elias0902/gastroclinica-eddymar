<?php

namespace App\Natys\Controllers;

use App\Natys\Models\ListadoFinanzasClinica;
use App\Natys\Models\FormulariosClinicos;
use App\Natys\Models\GestionClinica;
use App\Natys\Models\OperacionesFinanzasClinica;

/** Listados de administración, cobros e inventario. */
class FinanzasClinicaController
{
    private const MODULOS = [
        'cobros_clinica', 'cargos_clinica', 'pagos_clinica',
        'servicios_clinica', 'metodos_pago_clinica', 'insumos_clinica',
        'movimientos_insumo_clinica', 'compras_insumos_clinica', 'proveedores_clinica',
    ];
    private const TRANSACCIONES = ['cargos_clinica','pagos_clinica','movimientos_insumo_clinica','compras_insumos_clinica'];

    public function __construct()
    {
        if (empty($_SESSION['s_usuario'])) {
            header('Location: index.php?url=autenticator');
            return;
        }
        if (strcasecmp((string) ($_SESSION['s_usuario']['rol_usuario'] ?? ''), 'Superusuario') !== 0) {
            http_response_code(403);
            require 'app/views/error/403.php';
            return;
        }
        $modulo = (string) ($_GET['url'] ?? '');
        if (!in_array($modulo, self::MODULOS, true)) {
            http_response_code(404);
            require 'app/views/error/404.php';
            return;
        }

        $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $accion = (string) ($_GET['action'] ?? '');
        $formularioClinico = FormulariosClinicos::modulo($modulo);
        $gestion = new GestionClinica();
        $operaciones = in_array($modulo, self::TRANSACCIONES, true) ? new OperacionesFinanzasClinica() : null;
        $_SESSION['csrf_clinica'] ??= bin2hex(random_bytes(32));
        $csrfClinica = $_SESSION['csrf_clinica'];

        if ($metodo === 'GET' && $accion === 'obtener' && $formularioClinico !== null) {
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store');
            echo json_encode(($operaciones ?? $gestion)->manejarAccion('obtener', ['modulo' => $modulo, 'id' => $_GET['id'] ?? 0]), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }
        if ($metodo === 'POST' && $formularioClinico !== null && in_array($accion, ['registrar','modificar','estado','recibir','revertir'], true)) {
            if (!is_string($_POST['csrf_clinica'] ?? null) || !hash_equals($csrfClinica, $_POST['csrf_clinica'])) {
                http_response_code(403);
                echo 'Solicitud no válida. Recarga la página.';
                return;
            }
            $respuesta = ($operaciones ?? $gestion)->manejarAccion($accion, [
                'modulo' => $modulo, 'id' => $_POST['id_registro'] ?? 0,
                'valor' => $_POST['valor_estado'] ?? -1, 'campos' => $_POST, 'archivos' => $_FILES,
                'usuario_actual' => $_SESSION['s_usuario']['id_usuario'] ?? 0,
            ]);
            $_SESSION['clinica_flash'] = ['tipo' => !empty($respuesta['status']) ? 'success' : 'error', 'texto' => (string) ($respuesta['msj'] ?? 'No se pudo completar la operación.')];
            $estado = in_array($_POST['filtro_actual'] ?? '', ['activos','inactivos','todos'], true) ? $_POST['filtro_actual'] : 'activos';
            header('Location: index.php?url=' . rawurlencode($modulo) . '&estado=' . $estado);
            return;
        }
        if ($metodo !== 'GET' || $accion !== '') {
            http_response_code(405);
            header('Allow: GET, POST');
            return;
        }

        $mensajeClinico = $_SESSION['clinica_flash'] ?? null;
        unset($_SESSION['clinica_flash']);
        $opcionesClinicas = [];
        if ($formularioClinico !== null) {
            $respuestaOpciones = ($operaciones ?? $gestion)->manejarAccion('opciones', ['modulo' => $modulo]);
            $opcionesClinicas = !empty($respuestaOpciones['status']) ? ($respuestaOpciones['data'] ?? []) : [];
        }

        $modelo = new ListadoFinanzasClinica();
        $listadoClinico = $modelo->manejarAccion('consultar', [
            'modulo' => $modulo,
            'pagina' => $_GET['pagina'] ?? 1,
            'filtro' => $_GET['estado'] ?? 'activos',
        ]);
        $esModuloFinanzas = true;
        if (empty($listadoClinico['status'])) {
            http_response_code(503);
        }
        require 'app/views/clinicaModulo.php';
    }
}
