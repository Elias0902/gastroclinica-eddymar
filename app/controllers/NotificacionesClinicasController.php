<?php
namespace App\Natys\Controllers;

use App\Natys\Models\BandejaNotificacionesClinica;
use Throwable;

class NotificacionesClinicasController
{
    public function __construct()
    {
        if (empty($_SESSION['s_usuario']['id_usuario'])) { header('Location: index.php?url=autenticator'); return; }
        $usuario = (int) $_SESSION['s_usuario']['id_usuario'];
        $_SESSION['csrf_clinica'] ??= bin2hex(random_bytes(32));
        try {
            $modelo = new BandejaNotificacionesClinica();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (!hash_equals($_SESSION['csrf_clinica'], (string) ($_POST['csrf_clinica'] ?? ''))) { http_response_code(403); return; }
                $modelo->marcarLeida($usuario, (string) ($_POST['id'] ?? ''));
                header('Location: index.php?url=notificaciones_clinica'); return;
            }
            $listadoNotificaciones = $modelo->listar($usuario, (int) ($_GET['pagina'] ?? 1));
            if (($_GET['action'] ?? '') === 'resumen') {
                header('Content-Type: application/json; charset=utf-8');
                header('Cache-Control: no-store');
                echo json_encode(['no_leidas' => $listadoNotificaciones['no_leidas'], 'recientes' => array_slice($listadoNotificaciones['data'], 0, 3)], JSON_UNESCAPED_UNICODE);
                return;
            }
        } catch (Throwable $e) {
            if (($_GET['action'] ?? '') === 'resumen') { http_response_code(503); header('Content-Type: application/json'); echo '{"no_leidas":0,"recientes":[]}'; return; }
            $errorNotificaciones = 'No se pudieron cargar los avisos. Comprueba la base de seguridad.';
            $listadoNotificaciones = ['data' => [], 'total' => 0, 'pagina' => 1, 'paginas' => 1, 'no_leidas' => 0];
        }
        require 'app/views/clinicaModulo.php';
    }
}
