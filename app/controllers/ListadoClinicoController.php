<?php

namespace App\Natys\Controllers;

use App\Natys\Models\ListadoNegocioClinico;
use App\Natys\Models\ListadoSeguridadClinica;
use App\Natys\Models\GestionClinica;
use App\Natys\Models\FormulariosClinicos;

/** Enruta los módulos de lectura hacia su base de datos y su vista compartida. */
class ListadoClinicoController
{
    private const NEGOCIO = [
        'pacientes', 'profesionales', 'tipos_estudio', 'medicamentos',
        'citas', 'consultas', 'estudios', 'informes', 'imagenes',
        'prescripciones', 'documentos', 'historia', 'anotaciones_historia', 'reportes_clinicos',
    ];

    private const SEGURIDAD = [
        'seguridad_clinica', 'usuarios_clinica', 'roles_clinica',
        'permisos_clinica', 'modulos_clinica', 'accesos_clinica',
        'bitacora_clinica', 'notificaciones_clinica',
    ];

    public function __construct()
    {
        if (empty($_SESSION['s_usuario'])) {
            header('Location: index.php?url=autenticator');
            return;
        }

        // Los permisos de lectura por rol y por paciente aún no están definidos
        // para todos los módulos. Limitar la consulta clínica al superusuario.
        if (strcasecmp((string) ($_SESSION['s_usuario']['rol_usuario'] ?? ''), 'Superusuario') !== 0) {
            http_response_code(403);
            require 'app/views/error/403.php';
            return;
        }

        $modulo = (string) ($_GET['url'] ?? '');
        $esNegocio = in_array($modulo, self::NEGOCIO, true);
        if (!$esNegocio && !in_array($modulo, self::SEGURIDAD, true)) {
            http_response_code(404);
            require 'app/views/error/404.php';
            return;
        }

        $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $accion = (string) ($_GET['action'] ?? '');
        $formularioClinico = FormulariosClinicos::modulo($modulo);
        $gestion = new GestionClinica();
        $_SESSION['csrf_clinica'] ??= bin2hex(random_bytes(32));
        $csrfClinica = $_SESSION['csrf_clinica'];

        if ($metodo === 'GET' && $accion === 'obtener' && $formularioClinico !== null) {
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store');
            $respuesta = $gestion->manejarAccion('obtener', ['modulo' => $modulo, 'id' => $_GET['id'] ?? 0]);
            echo json_encode($respuesta, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
            return;
        }

        if ($metodo === 'POST' && $formularioClinico !== null && in_array($accion, ['registrar', 'modificar', 'estado', 'emitir'], true)) {
            if (!is_string($_POST['csrf_clinica'] ?? null) || !hash_equals($csrfClinica, $_POST['csrf_clinica'])) {
                http_response_code(403);
                echo 'Solicitud no válida. Recarga la página.';
                return;
            }
            $respuesta = $gestion->manejarAccion($accion, [
                'modulo' => $modulo,
                'id' => $_POST['id_registro'] ?? 0,
                'valor' => $_POST['valor_estado'] ?? -1,
                'usuario_actual' => $_SESSION['s_usuario']['id_usuario'] ?? 0,
                'campos' => $_POST,
                'archivos' => $_FILES,
            ]);
            $_SESSION['clinica_flash'] = [
                'tipo' => !empty($respuesta['status']) ? 'success' : 'error',
                'texto' => (string) ($respuesta['msj'] ?? 'No se pudo completar la operación.'),
            ];
            $estado = in_array($_POST['filtro_actual'] ?? '', ['activos', 'inactivos', 'todos'], true) ? $_POST['filtro_actual'] : 'activos';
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
            $resultadoOpciones = $gestion->manejarAccion('opciones', ['modulo' => $modulo]);
            $opcionesClinicas = $resultadoOpciones['data'] ?? [];
        }

        $modelo = $esNegocio ? new ListadoNegocioClinico() : new ListadoSeguridadClinica();
        $listadoClinico = $modelo->manejarAccion('consultar', [
            'modulo' => $modulo,
            'pagina' => $_GET['pagina'] ?? 1,
            'filtro' => $_GET['estado'] ?? 'activos',
        ]);

        if (!$listadoClinico['status']) {
            http_response_code(500);
        }
        require 'app/views/clinicaModulo.php';
    }
}
