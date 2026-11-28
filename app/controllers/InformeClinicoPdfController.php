<?php
namespace App\Natys\Controllers;

use App\Natys\Models\InformeClinicoPdf;

class InformeClinicoPdfController {
    public function __construct() {
        if (empty($_SESSION['s_usuario'])) { header('Location: index.php?url=autenticator'); return; }
        if (strcasecmp((string) ($_SESSION['s_usuario']['rol_usuario'] ?? ''), 'Superusuario') !== 0) { http_response_code(403); require 'app/views/error/403.php'; return; }
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) { http_response_code(400); return; }
        try {
            $datos = (new InformeClinicoPdf())->datos($id);
            if (!$datos) { http_response_code(404); echo 'Informe no encontrado.'; return; }
            require_once dirname(__DIR__, 2) . '/lib/fpdf.php';
            require_once dirname(__DIR__) . '/utils/PlantillaInformeClinico.php';
            $pdf = new \App\Natys\utils\PlantillaInformeClinico('P','mm','Letter');
            $pdf->generar($datos);
            header('Cache-Control: private, no-store');
            $pdf->Output('I', 'Informe-clinico-' . $id . '.pdf');
        } catch (\Throwable $e) { error_log('PDF clínico: ' . $e->getMessage()); http_response_code(503); echo 'No se pudo generar el informe clínico.'; }
    }
}
