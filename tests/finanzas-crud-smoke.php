<?php
require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/config/config.php';

use App\Natys\Models\ListadoFinanzasClinica;
use App\Natys\Models\OperacionesFinanzasClinica;

$operaciones = new OperacionesFinanzasClinica();
$opciones = $operaciones->manejarAccion('opciones', ['modulo'=>'cargos_clinica']);
if (empty($opciones['status']) || empty($opciones['data']['pacientes']) || empty($opciones['data']['insumos'])) throw new RuntimeException('Opciones incompletas para formularios.');
$modelo = new ListadoFinanzasClinica();
foreach (['cobros_clinica','cargos_clinica','pagos_clinica','movimientos_insumo_clinica','compras_insumos_clinica'] as $modulo) {
    foreach (['activos','inactivos','todos'] as $filtro) {
        $lista = $modelo->manejarAccion('consultar', ['modulo'=>$modulo,'filtro'=>$filtro,'pagina'=>1]);
        if (empty($lista['status'])) throw new RuntimeException($modulo . '/' . $filtro . ': ' . ($lista['msj'] ?? 'error'));
        if ($filtro === 'todos' && $modulo !== 'cobros_clinica' && $lista['data']) {
            $columnas = ['cargos_clinica'=>7,'pagos_clinica'=>7,'movimientos_insumo_clinica'=>7,'compras_insumos_clinica'=>6][$modulo];
            $id = (int) ($lista['data'][0][$columnas] ?? 0);
            $detalle = $operaciones->manejarAccion('obtener', ['modulo'=>$modulo,'id'=>$id]);
            if (empty($detalle['status']) || empty($detalle['data'])) throw new RuntimeException('Obtener falló: ' . $modulo);
        }
    }
    $rutaClinica = $modulo;
    $tituloClinico = $modulo;
    $tipoClinico = 'Finanzas';
    $descripcionClinica = 'Prueba de interfaz';
    $formularioClinico = \App\Natys\Models\FormulariosClinicos::modulo($modulo);
    $opcionesClinicas = $opciones['data'];
    $listadoClinico = $modelo->manejarAccion('consultar', ['modulo'=>$modulo,'filtro'=>'todos','pagina'=>1]);
    $csrfClinica = str_repeat('a',64);
    $mensajeClinico = null;
    ob_start();
    require dirname(__DIR__) . '/app/views/partials/finanzasModulo.php';
    $html = ob_get_clean();
    if ($modulo === 'cobros_clinica') {
        if (!str_contains($html, 'Registrar o corregir cargos') || !str_contains($html, 'Registrar o corregir pagos')) throw new RuntimeException('Faltan acciones de cobros.');
    } elseif (!str_contains($html, 'data-clinic-open="registrar"') || !str_contains($html, 'clinic-record-form')) {
        throw new RuntimeException('Falta el formulario de ' . $modulo);
    }
    echo $modulo . ' listado y detalle OK' . PHP_EOL;
}
$tablas = ['cargos_clinica'=>'cargos_paciente','pagos_clinica'=>'pagos_paciente','movimientos_insumo_clinica'=>'movimientos_insumo','compras_insumos_clinica'=>'compras_insumos'];
$db = new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO), DB_USER_NEGOCIO, DB_PASS_NEGOCIO, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
foreach ($tablas as $modulo => $tabla) {
    $antes = (int) $db->query('SELECT COUNT(*) FROM ' . $tabla)->fetchColumn();
    $rechazo = $operaciones->manejarAccion('registrar', ['modulo'=>$modulo,'id'=>0,'campos'=>[],'usuario_actual'=>1]);
    $despues = (int) $db->query('SELECT COUNT(*) FROM ' . $tabla)->fetchColumn();
    if (!empty($rechazo['status']) || $antes !== $despues) throw new RuntimeException('Validación o reversión falló en ' . $modulo);
}
echo 'Validaciones rechazaron formularios vacíos sin cambiar registros', PHP_EOL;
