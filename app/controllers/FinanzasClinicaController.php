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
        'billetera_clinica',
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
        if ($modulo === 'billetera_clinica') {
            $_SESSION['csrf_clinica'] ??= bin2hex(random_bytes(32));
            $csrfClinica = $_SESSION['csrf_clinica'];
            $mesBilletera = (string) ($_GET['mes'] ?? (new \DateTimeImmutable('now', new \DateTimeZone('America/Caracas')))->format('Y-m'));
            $modeloBilletera = new \App\Natys\Models\BilleteraClinica();
            if ($metodo === 'POST') {
                if (!is_string($_POST['csrf_clinica'] ?? null) || !hash_equals($csrfClinica, $_POST['csrf_clinica'])) { http_response_code(403); return; }
                try {
                    if ($accion === 'registrar') $modeloBilletera->registrar($_POST, (int) $_SESSION['s_usuario']['id_usuario']);
                    elseif ($accion === 'anular') $modeloBilletera->anular($_POST, (int) $_SESSION['s_usuario']['id_usuario']);
                    else throw new \InvalidArgumentException('Acción inválida.');
                    $_SESSION['clinica_flash'] = ['tipo'=>'success','texto'=>'Movimiento guardado.'];
                } catch (\InvalidArgumentException $e) {
                    $_SESSION['clinica_flash'] = ['tipo'=>'error','texto'=>$e->getMessage()];
                } catch (\Throwable $e) {
                    error_log('Billetera: ' . $e->getMessage());
                    $_SESSION['clinica_flash'] = ['tipo'=>'error','texto'=>'No se pudo guardar el movimiento.'];
                }
                header('Location: index.php?url=billetera_clinica&mes=' . rawurlencode($mesBilletera));
                return;
            }
            if ($metodo !== 'GET' || $accion !== '') { http_response_code(405); return; }
            $mensajeClinico = $_SESSION['clinica_flash'] ?? null;
            unset($_SESSION['clinica_flash']);
            try { $billetera = $modeloBilletera->resumen($mesBilletera, (int) ($_GET['pagina'] ?? 1), array_intersect_key($_GET,array_flip(['tipo','categoria','estado']))); }
            catch (\Throwable $e) { error_log('Billetera: ' . $e->getMessage()); http_response_code(503); $errorBilletera = 'No se pudo cargar la billetera.'; }
            $esModuloFinanzas = true;
            require 'app/views/clinicaModulo.php';
            return;
        }
        if ($metodo === 'GET' && $modulo === 'pagos_clinica' && $accion === 'comprobante') {
            $idPago = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (!$idPago) { http_response_code(400); return; }
            try {
                $datos = (new \App\Natys\Models\ComprobantePagoClinica())->datos($idPago);
                if (!$datos) { http_response_code(404); echo 'Pago no encontrado.'; return; }
                require_once dirname(__DIR__, 2) . '/lib/fpdf.php';
                require_once dirname(__DIR__) . '/utils/PlantillaComprobantePago.php';
                $pdf = new \App\Natys\utils\PlantillaComprobantePago('P', 'mm', 'Letter');
                $pdf->generar($datos);
                header('Cache-Control: private, no-store');
                $pdf->Output('I', 'Comprobante-pago-' . $idPago . '.pdf');
            } catch (\Throwable $e) {
                error_log('Comprobante de pago clínico: ' . $e->getMessage());
                http_response_code(503);
                echo 'No se pudo generar el comprobante.';
            }
            return;
        }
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
            if (!empty($respuesta['status']) && $modulo === 'pagos_clinica' && in_array($accion, ['registrar','modificar'], true) && (($_FILES['comprobante_pago']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE)) {
                try {
                    (new \App\Natys\Models\ComprobantePagoClinica())->guardarImagen((int) $respuesta['id'], $_FILES['comprobante_pago']);
                } catch (\Throwable $e) {
                    error_log('Imagen de pago: ' . $e->getMessage());
                    $respuesta['msj'] = 'Pago guardado. No se pudo adjuntar la imagen: ' . $e->getMessage();
                }
            }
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
