<?php
namespace App\Natys\Controllers;

use App\Natys\Models\DetallePacienteClinico;

class DetallePacienteClinicoController
{
    public function __construct()
    {
        if (empty($_SESSION['s_usuario'])) { header('Location: index.php?url=autenticator'); return; }
        if (strcasecmp((string) ($_SESSION['s_usuario']['rol_usuario'] ?? ''), 'Superusuario') !== 0) { http_response_code(403); require 'app/views/error/403.php'; return; }
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (($_GET['url'] ?? '') === 'perfil_paciente_clinica') {
            header('Location: index.php?url=pacientes' . ($id ? '&detalle=' . $id : ''));
            return;
        }
        if (!$id) { http_response_code(400); return; }
        try {
            $modelo = new DetallePacienteClinico();
            if (($_GET['action'] ?? '') === 'imagen') {
                $imagen = $modelo->imagen($id);
                if (!$imagen) { http_response_code(404); return; }
                header('Content-Type: ' . $imagen['mime']);
                header('Cache-Control: private, max-age=300');
                header('X-Content-Type-Options: nosniff');
                readfile($imagen['archivo']);
                return;
            }
            $perfil = $modelo->perfil($id);
            if (($_GET['action'] ?? '') === 'pdf') {
                if (!$perfil) { http_response_code(404); return; }
                require_once dirname(__DIR__, 2) . '/lib/fpdf.php';
                require_once dirname(__DIR__) . '/utils/PlantillaInformeClinico.php';
                require_once dirname(__DIR__) . '/utils/PlantillaHistoriaClinica.php';
                $pdf = new \App\Natys\utils\PlantillaHistoriaClinica('P','mm','Letter');
                $pdf->generarHistoria($perfil);
                header('Cache-Control: private, no-store');
                $pdf->Output('I', 'Historia-clinica-' . $id . '.pdf');
                return;
            }
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store');
            if (!$perfil) { http_response_code(404); echo json_encode(['status' => false, 'msj' => 'Paciente no encontrada.']); return; }
            echo json_encode(['status' => true, 'data' => $perfil], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        } catch (\Throwable $e) {
            error_log('Detalle clínico: ' . $e->getMessage());
            http_response_code(503);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['status' => false, 'msj' => 'No se pudieron consultar los datos clínicos.']);
        }
    }
}
