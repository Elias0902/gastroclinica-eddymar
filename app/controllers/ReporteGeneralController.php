<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Pago;
use App\Natys\Models\TipoCliente;
use App\Natys\Models\Cliente;
use App\Natys\Models\Rol;
use App\Natys\Models\UnidadMedida;
use App\Natys\Models\Producto;
use App\Natys\Models\Produccion;
use App\Natys\Models\Pedido;
use App\Natys\Models\Compra;
use App\Natys\Models\Proveedor;
use App\Natys\Models\Usuario;
use App\Natys\Models\Categoria;
use App\Natys\Models\MateriaPrima;
use App\Natys\Models\Promocion;
use App\Natys\Models\Entrega;
use App\Natys\Models\CuentaCobrar;
use App\Natys\Models\CuentaPagar;
use App\Natys\Models\Notificacion;
use App\Natys\Models\Bitacora;
use App\Natys\Models\Permiso;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Pdf\Dompdf;
use PhpOffice\PhpWord\PhpWord;
use DateTime;
use PhpOffice\PhpWord\IOFactory;

// define zona horaria
date_default_timezone_set('America/Caracas');

// almacena la peticion http
$action = isset($_GET['action']) ? $_GET['action'] : '';
// mediante el case se llama la funcion
switch($action) {
    case 'excel':
        generarExcel();
        break;
    case 'preview':
        previsualizarExcel();
        break;
    case 'word':
        generarWord();
        break;
    case 'pdf':
        generarPDF();
        break;
    default:
        mostrarDashboard();
        break;

}

// funcion que me llama la vista
function mostrarDashboard() {

    //instancia los modelos 
    $tipoCliente = new TipoCliente();
    $categoria = new Categoria();
    $rol = new Rol();
    $unidadMedida = new UnidadMedida();
    $pedido = new Pedido();
    $pago = new Pago();
    $entrega = new Entrega();

    //verifica si el usuario logueado tiene permiso de realizar la ccion requerida mendiante 
    //la funcion que esta en el modulo admin donde envia el nombre del modulo luego la 
    //action y el rol de usuario
    if (!tienePermiso("Consultar")) {
        denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
        exit();// termina el script
    }

    // Ejecutar acción permitida*/
    // para manejo de errores
    try {
        // obtienes los datos para select
        //tipos
        $tipos = (isset($tipoCliente->manejarAccion('consultar', null)['data'])) ? $tipoCliente->manejarAccion('consultar', null)['data'] : [];
        // categorias
        $categorias = (isset($categoria->manejarAccion('consultar', null)['data'])) ? $categoria->manejarAccion('consultar', null)['data'] : [];
        // roles
        $roles = (isset($rol->manejarAccion('consultar', null)['data'])) ? $rol->manejarAccion('consultar', null)['data'] : [];
        // unidad de medida
        $unidadMedidas = (isset($unidadMedida->manejarAccion('consultar', null)['data'])) ? $unidadMedida->manejarAccion('consultar', null)['data'] : [];
        //estado pedido
        $resultadoEstadoPedido = $pedido->manejarAccion('consultar_estado', null);
        $estadoPedido = (isset($resultadoEstadoPedido['data'])) ? $resultadoEstadoPedido['data'] : [];
        //estado pago
        $resultadoEstadoPago = $pago->manejarAccion('consultar_estado', null);
        $estadoPago = (isset($resultadoEstadoPago['data'])) ? $resultadoEstadoPago['data'] : [];
        //estado entrega
        $resultadoEstadoEntrega = $entrega->manejarAccion('consultar_estado', null);
        $estadoEntrega = (isset($resultadoEstadoEntrega['data'])) ? $resultadoEstadoEntrega['data'] : [];
        // llama a la funcion que registra la bitacora
        registrarBitacora('Consultar', null, null);
        // llama la vista
        require_once 'app/views/reportesGeneralView.php';
        // termina el script
        exit();
    }
    catch (\Exception $e) {
        //mensaje del exception de pdo
        error_log('Error al registrar...' . $e->getMessage());
        // carga la alerta
        setError('Error en operacion.');
        //termina el script
        exit();
    }

}

// funcion que genera los reporte PDF
function generarPDF() {
    // se obtiene y establece el modulo a reportar 
    $tipo = $_GET['tipo'] ?? '';
    
    // valida si esxixte fpdf
    if (!class_exists('FPDF')) {
        require_once __DIR__ . '/../../lib/fpdf.php';
    }

    if (!class_exists('PDFTemplate')) {
        require_once __DIR__ . '/../helpers/PDFTemplate.php';
    }
    
    // Obtener parametros de filtro
    $mes = $_GET['mes'] ?? '';
    $fecha_desde = $_GET['fecha_desde'] ?? '';
    $fecha_hasta = $_GET['fecha_hasta'] ?? '';
    $tiposCliente = $_GET['tipo_cliente'] ?? ''; // para cliente
    $dias = $_GET['dias'] ?? ''; // para tipos clientes
    $cat = $_GET['categoria'] ?? ''; // para producto
    $orden = $_GET['orden'] ?? ''; // para ordenar por modulo
    $fecha = $_GET['fecha'] ?? ''; // para fechas de modulos
    $filtro = $_GET['filtro'] ?? ''; // filtro de los mudulos
    $estado = $_GET['estado'] ?? ''; // estado de los modulos

    // Crear PDF con plantilla
    $pdf = new \PDFTemplate();
    $pdf->AliasNbPages();

    // Configurar titulo y subtitulo segun tipo
    $tituloReporte = '';
    $filtros = [];

    // agrega el rango de fechas al subtitulo del reporte
    if (!empty($fecha_desde)) {
        $filtros[] = 'Desde: ' . date('d/m/Y', strtotime($fecha_desde));
    }
    if (!empty($fecha_hasta)) {
        $filtros[] = 'Hasta: ' . date('d/m/Y', strtotime($fecha_hasta));
    }
    
    // establece el titulo del reporte por case
    switch($tipo) {
        case 'clientes':
            // define titulo
            $tituloReporte = 'Reporte de Clientes';
        // termina
        break;
        case 'tipo_clientes':
            // establece titulo
            $tituloReporte = 'Reporte de Tipos de Clientes';
        // termina
        break;
        case 'categorias':
            // establece titulo
            $tituloReporte = 'Reporte de Categorias';
        // trmina
        break;
        case 'productos':
            // establece titulo
            $tituloReporte = 'Reporte de Productos';
        // termina
        break;
        case 'materia_prima':
            // establece titulo
            $tituloReporte = 'Reporte de Materias Primas';
        // termina
        break;
        case 'unidad_medida':
            // establece titulo
            $tituloReporte = 'Reporte de Unidades de Medida';
        // termina
        break;
        case 'produccion':
            // establece titulo
            $tituloReporte = 'Reporte de Produccion';
        // termina
        break;
        case 'proveedores':
            // establece titulo
            $tituloReporte = 'Reporte de Proveedores';
        // termina
        break;
        case 'usuarios':
            // establece titulo
            $tituloReporte = 'Reporte de Usuarios';
        // termina
        break;
        case 'pedidos':
            // establece titulo
            $tituloReporte = 'Reporte de Pedidos';
        // termina
        break;
        case 'promociones':
            // establece titulo
            $tituloReporte = 'Reporte de Promociones';
        // termina
        break;
        case 'compras':
            // establece titulo
            $tituloReporte = 'Reporte de Compras';
        // termina
        break;
        case 'pagos':
            // establece titulo
            $tituloReporte = 'Reporte de Pagos';
        // termina
        break;
        case 'cobrar':
            // establece titulo
            $tituloReporte = 'Reporte de Cuentas por Cobrar';
        // termina
        break;
        case 'pagar':
            // establece titulo
            $tituloReporte = 'Reporte de Cuentas por Pagar';
        // termina
        break;
        case 'entregas':
            // establece titulo
            $tituloReporte = 'Reporte de Entregas';
        // termina    
        break;
        case 'notificaciones':
            // establece titulo
            $tituloReporte = 'Reporte de Notificaciones';
        // termina
        break;
        case 'dashboard':
            //establece titulo
            $tituloReporte = 'Resumen General del Sistema';
        //termina
        break;
        case 'ecommerce':
            // establece titulo
            $tituloReporte = 'Reporte Ecommerce';
        //termina
        break;
        default:
            // establece titulo
            $tituloReporte = 'Reporte del Sistema';
    }
    // apunta a la funcion de titulo del reporte 
    $pdf->setTitulo($tituloReporte);
    // valida si exixte filtros
    if(!empty($filtros)) {
        // apunta a la funcion de filtros en el reporte
        $pdf->setSubtitulo('Filtros: ' . implode(' | ', $filtros));
    }

    // mediante el tipo con el case se llama a la funcion del modelo y se 
    // obtiene los datos del modelo
    switch($tipo) {
        case 'clientes':
            // instancia modelo
            $modelo = new Cliente();
            // valida si esxixte 
            if(!empty($estado)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarClienteEstadoPDF', $estado);
            }
            //valida si existe
            elseif(!empty($tiposCliente)){
                // obtiene datos
                $resultado = $modelo->manejarAccion('consultarClienteTipoPDF', $tiposCliente);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'tipo_clientes':
            // instancia modelo
            $modelo = new TipoCliente();
            // valida si esxixte 
            if(!empty($dias)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarTipoClienteDiasPDF', $dias);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'productos':
            //instancia el modelo
            $modelo = new Producto();
            // valida si existe
            if(!empty($cat)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarProductoCategoriaPDF', $cat);
            }
            // valida si existe
            elseif(!empty($filtro)){
                //obtiene los datos
                $resultado = $modelo->manejarAccion('consultarProductoFiltroPDF', $filtro);
            }
            // condicion final
            else{
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y adigna los datos
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'categorias':
            // instancia modelo
            $modelo = new Categoria();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarCategoriaOrdenPDF', $orden);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'materia_prima':
            // instancia modelo
            $modelo = new MateriaPrima();
            // valida si esxixte 
            if(!empty($filtro)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarMateriaPrimaStockPDF', $filtro);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'unidad_medida':
            // instancia modelo
            $modelo = new UnidadMedida();
            // obtiene los datos 
            $resultado = $modelo->manejarAccion('consultarPDF', null);
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'produccion':
            // instancia modelo
            $modelo = new Produccion();
            // valida si esxixte 
            if(!empty($fecha)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarProduccionFechaPDF', $fecha);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'proveedores':
            // instancia modelo
            $modelo = new Proveedor();
            // valida si esxixte 
            if(!empty($filtro)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarProveedorMateriaPDF', $filtro);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'usuarios':
            // instancia modelo
            $modelo = new Usuario();
            // valida si esxixte 
            if(!empty($filtro)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarUsuarioRolPDF', $filtro);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'pedidos':
            //instancia el modelo
            $modelo = new Pedido();
            // valida si existe
            if(!empty($estado)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarPedidoEstadoPDF', $estado);
            }
            // valida si existe
            elseif(!empty($filtro)){
                //obtiene los datos
                $resultado = $modelo->manejarAccion('consultarPedidoFiltroPDF', $filtro);
            }
            // condicion final
            else{
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y adigna los datos
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'promociones':
            //instancia el modelo
            $modelo = new Promocion();
            // valida si existe
            if(!empty($estado)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarPromocionEstadoPDF', $estado);
            }
            // valida si existe
            elseif(!empty($filtro)){
                //obtiene los datos
                $resultado = $modelo->manejarAccion('consultarPromocionFiltroPDF', $filtro);
            }
            // condicion final
            else{
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y adigna los datos
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'compras':
            // instancia modelo
            $modelo = new Compra();
            // valida si esxixte 
            if(!empty($estado)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarCompraEstadoPDF', $estado);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'pagos':
            // instancia modelo
            $modelo = new Pago();
            // obtiene los datos 
            $resultado = $modelo->manejarAccion('consultarPDF', null);
            // valida y asigna los datos obtenidos 
            $datosClientes = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data_cliente'] : [];
            $datosProveedores = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data_proveedor'] : [];
            // unific para una sola tabla
            $datos = array_merge($datosClientes, $datosProveedores);
        // termina
        break;
        case 'cobrar':
            // instancia modelo
            $modelo = new CuentaCobrar();
            // valida si esxixte 
            if(!empty($estado)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarCuentaEstadoPDF', $estado);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'pagar':
            // instancia modelo
            $modelo = new CuentaPagar();
            // valida si esxixte 
            if(!empty($estado)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarCuentaEstadoPDF', $estado);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'entregas':
            //instancia el modelo
            $modelo = new Entrega();
            // valida si existe
            if(!empty($estado)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarEntregaEstadoPDF', $estado);
            }
            // valida si existe
            elseif(!empty($fecha)){
                //obtiene los datos
                $resultado = $modelo->manejarAccion('consultarEntregaFechaPDF', $fecha);
            }
            // condicion final
            else{
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarPDF', null);
            }
            // valida y adigna los datos
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina
        break;
        case 'notificaciones':
            // instacia el modelo
            $modelo = new Notificacion();
            //obtiene los resultados
            $resultado = $modelo->manejarAccion('consultar', null);
            // valida y asigna los datos
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
        // termina    
        break;
        default:
            // inicializa en vacio
            $datos = [];
    }

    // aplica el filtro de rango de fechas (comun a todos los reportes)
    if ($fecha_desde !== '' || $fecha_hasta !== '') {
        $datos = filtrarPorRangoFechas($datos, $tipo, $fecha_desde, $fecha_hasta);
    }

    // llama a la funcion de agg una pagina
    $pdf->AddPage();
    
    // almacena los datos preparados
    $datosProcesados = prepararDatosParaPDF($datos, $tipo);
    
    // valida si existen los datos preparados
    if(!empty($datosProcesados['datos'])) {
        // Generar tabla profesional con labels amigables
        $pdf->TablaProfesional($datosProcesados['headers'], $datosProcesados['datos']);
        // Agregar resumen si es aplicable
        $pdf->Ln(10);
        $pdf->Seccion('Resumen del Reporte');
        // arry de resumen
        $resumen = [
            'Total de registros' => count($datos) . ' items',
            'Fecha de generacion' => date('d/m/Y H:i:s'),
            'Generado por' => isset($_SESSION['s_usuario']) ? $_SESSION['s_usuario']['nombre_usuario'] : 'Sistema'
        ];
        
        // bucle se resumen
        foreach($resumen as $label => $valor) {
            $pdf->SetFont('Arial', 'B', 10);
            $pdf->SetTextColor(108, 117, 125);
            $pdf->Cell(60, 7, utf8_decode($label . ':'), 0, 0, 'L');
            $pdf->SetFont('Arial', '', 10);
            $pdf->SetTextColor(33, 37, 41);
            $pdf->Cell(0, 7, utf8_decode($valor), 0, 1, 'L');
        }
    } 
    else {
        $pdf->SetFont('Arial', 'I', 12);
        $pdf->SetTextColor(150, 150, 150);
        $pdf->Cell(0, 20, utf8_decode('No se encontraron datos para los filtros seleccionados.'), 0, 1, 'C');
    }
    // llama la funcion salida
    $pdf->Output('I', 'Reporte_' . ucfirst($tipo) . '_' . date('Y-m-d') . '.pdf');
    //termina
    exit;
}

// funcion que filtra los datos de cualquier reporte por rango de fechas (desde/hasta)
function filtrarPorRangoFechas(array $datos, string $tipo, string $desde, string $hasta): array {

    // sin datos no hay nada que filtrar
    if (empty($datos)) {
        return $datos;
    }

    // columna de fecha que usa cada tipo de reporte (segun el alias del SELECT)
    $columnaFechaPorTipo = [
        'pedidos'        => 'Fecha',
        'compras'        => 'Fecha',
        'produccion'     => 'Fecha',
        'pagos'          => 'Fecha',
        'usuarios'       => 'Fecha',
        'cobrar'         => 'Inicio',
        'pagar'          => 'Inicio',
        'promociones'    => 'Inicio',
        'entregas'       => 'Programada',
        'productos'      => 'fecha_registro',
        'clientes'       => 'fecha_registro',
        'materia_prima'  => 'fecha_registro',
        'proveedores'    => 'fecha_registro',
        'notificaciones' => 'fecha_notificacion',
    ];

    $claves = array_keys($datos[0]);
    $colFecha = $columnaFechaPorTipo[$tipo] ?? null;

    // si la columna mapeada no existe en el resultado, busca una generica que contenga "fecha"
    if ($colFecha === null || !in_array($colFecha, $claves, true)) {
        $colFecha = null;
        foreach ($claves as $clave) {
            if (stripos($clave, 'fecha') !== false) {
                $colFecha = $clave;
                break;
            }
        }
    }

    // el reporte no maneja fechas: se devuelven los datos sin filtrar
    if ($colFecha === null) {
        return $datos;
    }

    // limites del rango (dia completo)
    $tsDesde = ($desde !== '') ? strtotime($desde . ' 00:00:00') : null;
    $tsHasta = ($hasta !== '') ? strtotime($hasta . ' 23:59:59') : null;

    // filtra las filas dentro del rango
    $filtrados = array_filter($datos, function ($fila) use ($colFecha, $tsDesde, $tsHasta) {

        $valor = $fila[$colFecha] ?? '';

        // fila sin fecha queda fuera del rango solicitado
        if ($valor === '' || $valor === null) {
            return false;
        }

        $ts = strtotime($valor);

        // fecha no interpretable: no se excluye la fila
        if ($ts === false) {
            return true;
        }

        if ($tsDesde !== null && $ts < $tsDesde) {
            return false;
        }
        if ($tsHasta !== null && $ts > $tsHasta) {
            return false;
        }

        return true;
    });

    return array_values($filtrados);
}

// funcion que me prepara la tabla del PDF
function prepararDatosParaPDF(array $datos, string $tipo): array {
   
    // establece cabecera header 
    $friendlyHeaders = [
        'id_producto' => 'ID',
        'nombre_producto' => 'Nombre',
        'precio_venta' => 'Precio',
        'stock' => 'Stock',
        'fecha_registro' => 'Fecha registro',
        'fecha_vencimiento' => 'Fecha vencimiento',
        'id_categoria' => 'ID categoría',
        'nombre_categoria' => 'Categoría',
        'img' => 'Imagen',
        'status' => 'Estado',
        'id_cliente' => 'ID',
        'nombre_cliente' => 'Cliente',
        'direccion_cliente' => 'Dirección',
        'tlf_cliente' => 'Teléfono',
        'id_usuario' => 'ID',
        'nombre_usuario' => 'Usuario',
        'id_rol' => 'Rol',
        'id_proveedor' => 'Proveedor',
        'fecha_emision' => 'Fecha emisión',
        'monto' => 'Monto',
        'saldo' => 'Saldo',
        'estado' => 'Estado',
        'nombre_categoría' => 'Categoría',
    ];

    // establece img
    $skipColumns = ['img'];
    
    // establece columns
    $keepColumnsPerTipo = [
        'productos' => ['nombre_producto', 'precio_venta', 'stock', 'fecha_registro', 'fecha_vencimiento', 'nombre_categoria'],
    ];

    //inicializa parte de la tabla
    $allowedColumns = $keepColumnsPerTipo[$tipo] ?? null;
    $headers = [];
    $datosTabla = [];

    // valida si existe datos
    if (!empty($datos)) {
        // almacena arry de datos
        $firstRowKeys = array_keys($datos[0]);
        // bucle que valida 
        foreach ($firstRowKeys as $key) {
            // valida si es null o no es arry
            if ($allowedColumns !== null && !in_array($key, $allowedColumns, true)) {
                // avanza
                continue;
            }
            //valida si no es null y si no es arry
            if ($allowedColumns === null && in_array($key, $skipColumns, true)) {
                //avanza
                continue;
            }
            // almacana header
            $headers[] = $friendlyHeaders[$key] ?? ucwords(str_replace('_', ' ', $key));
        }

        // bucle que recorre datos a fila
        foreach ($datos as $fila) {
            // inicia fila
            $row = [];
            // recorre 
            foreach ($firstRowKeys as $key) {
                // valida si es null y arry
                if ($allowedColumns !== null && !in_array($key, $allowedColumns, true)) {
                    // avanza
                    continue;
                }
                // valida si es null y arry
                if ($allowedColumns === null && in_array($key, $skipColumns, true)) {
                    // avanza
                    continue;
                }

                // almacena valor
                $valor = $fila[$key] ?? '';

                // valida si se trata de precio
                if ($key === 'precio_venta' && is_numeric($valor)) {
                    // acomoda valor
                    $valor = number_format($valor, 2, ',', '.');
                }

                // trunca campos de dirección largos
                if (in_array($key, ['direccion_cliente', 'direccion_proveedor', 'Direccion']) && mb_strlen($valor) > 25) {
                    $valor = mb_substr($valor, 0, 25) . '...';
                }

                // guarda valor
                $row[] = $valor;
            }
            // guarda en tabla
            $datosTabla[] = $row;
        }
    }

    // retorna arry de datos procesados
    return ['headers' => $headers, 'datos' => $datosTabla];
}

// funcion que muestra la previsualización antes de descargar
function previsualizarExcel() {

    $tipo = $_GET['tipo'] ?? '';

    $titulos = [
        'clientes'  => 'Clientes',
        'productos' => 'Productos',
        'pedidos'   => 'Pedidos',
        'ventas'    => 'Ventas',
    ];
    $titulo = $titulos[$tipo] ?? ucfirst($tipo);

    $headers = [];
    $filas   = [];

    switch($tipo) {
        case 'clientes':
            $resultado = (new Cliente())->manejarAccion('consultar', null);
            $datos = ($resultado['status'] ?? false) ? $resultado['data'] : [];
            $headers = ['ID', 'Nombre', 'Apellido', 'Cédula', 'Teléfono', 'Email', 'Dirección', 'Tipo Cliente'];
            foreach($datos as $d) {
                $filas[] = [
                    $d['id_cliente'] ?? '', $d['nombre_cliente'] ?? '', $d['apellido_cliente'] ?? '',
                    $d['tipo_id'] ?? '', $d['tlf_cliente'] ?? '', $d['email_cliente'] ?? '',
                    $d['direccion_cliente'] ?? '', $d['nombre_tipo_cliente'] ?? '',
                ];
            }
        break;
        case 'productos':
            $resultado = (new Producto())->manejarAccion('consultar', null);
            $datos = ($resultado['status'] ?? false) ? $resultado['data'] : [];
            $headers = ['ID', 'Código', 'Nombre', 'Descripción', 'Precio USD', 'Stock', 'Categoría'];
            foreach($datos as $d) {
                $filas[] = [
                    $d['id_producto'] ?? '', $d['codigo_producto'] ?? '', $d['nombre_producto'] ?? '',
                    $d['descripcion_producto'] ?? '', $d['precio_producto'] ?? '',
                    $d['stock_producto'] ?? '', $d['nombre_categoria'] ?? '',
                ];
            }
        break;
        case 'pedidos':
            $resultado = (new Pedido())->manejarAccion('consultar', null);
            $datos = ($resultado['status'] ?? false) ? $resultado['data'] : [];
            $headers = ['ID', 'Cliente', 'Cédula', 'Fecha', 'Total USD', 'Estado Pedido', 'Estado Pago', 'Productos'];
            foreach($datos as $d) {
                $filas[] = [
                    $d['id_pedido'] ?? '', $d['nombre_cliente'] ?? '', $d['tipo_id'] ?? '',
                    $d['fecha_pedido'] ?? '', $d['monto_total_pedido'] ?? '',
                    $d['nombre_estado'] ?? '', $d['pago'] ?? '',
                    strip_tags(str_replace('<br>', ', ', $d['productos'] ?? '')),
                ];
            }
        break;
        case 'ventas':
            $resultado = (new Pago())->manejarAccion('consultar', null);
            $datos = ($resultado['status'] ?? false) ? $resultado['data'] : [];
            $headers = ['ID Pago', 'ID Pedido', 'Cliente', 'Cédula', 'Monto Pagado', 'Método', 'Estado', 'Fecha Pago'];
            foreach($datos as $d) {
                $filas[] = [
                    $d['pago'] ?? $d['id_pago'] ?? '', $d['ID'] ?? $d['id_pedido'] ?? '',
                    $d['nombre'] ?? '', $d['tipo_id'] ?? '', $d['monto_pago'] ?? '',
                    $d['nombre_metodo'] ?? '', $d['nombre_estado'] ?? '', $d['fecha_pago'] ?? '',
                ];
            }
        break;
    }

    // Guardamos datos en sesión para que la vista los use
    $_SESSION['excel_preview'] = [
        'titulo'  => $titulo,
        'tipo'    => $tipo,
        'headers' => $headers,
        'filas'   => $filas,
    ];

    require_once __DIR__ . '/../views/excelPreviewView.php';
    exit;
}

// funcion que me genera los reportes de excel (CSV compatible con Excel)
function generarExcel() {

    $tipo = $_GET['tipo'] ?? '';

    $headers = [];
    $filas   = [];

    switch($tipo) {

        case 'clientes':
            $resultado = (new Cliente())->manejarAccion('consultar', null);
            $datos = ($resultado['status'] ?? false) ? $resultado['data'] : [];
            $headers = ['ID', 'Nombre', 'Apellido', 'Cédula', 'Teléfono', 'Email', 'Dirección', 'Tipo Cliente'];
            foreach($datos as $d) {
                $filas[] = [
                    $d['id_cliente']          ?? '',
                    $d['nombre_cliente']      ?? '',
                    $d['apellido_cliente']    ?? '',
                    $d['tipo_id']             ?? '',
                    $d['tlf_cliente']         ?? '',
                    $d['email_cliente']       ?? '',
                    $d['direccion_cliente']   ?? '',
                    $d['nombre_tipo_cliente'] ?? '',
                ];
            }
        break;

        case 'productos':
            $resultado = (new Producto())->manejarAccion('consultar', null);
            $datos = ($resultado['status'] ?? false) ? $resultado['data'] : [];
            $headers = ['ID', 'Código', 'Nombre', 'Descripción', 'Precio USD', 'Stock', 'Categoría'];
            foreach($datos as $d) {
                $filas[] = [
                    $d['id_producto']          ?? '',
                    $d['codigo_producto']      ?? '',
                    $d['nombre_producto']      ?? '',
                    $d['descripcion_producto'] ?? '',
                    $d['precio_producto']      ?? '',
                    $d['stock_producto']       ?? '',
                    $d['nombre_categoria']     ?? '',
                ];
            }
        break;

        case 'pedidos':
            $resultado = (new Pedido())->manejarAccion('consultar', null);
            $datos = ($resultado['status'] ?? false) ? $resultado['data'] : [];
            $headers = ['ID', 'Cliente', 'Cédula', 'Fecha', 'Total USD', 'Estado Pedido', 'Estado Pago', 'Productos'];
            foreach($datos as $d) {
                $filas[] = [
                    $d['id_pedido']         ?? '',
                    $d['nombre_cliente']    ?? '',
                    $d['tipo_id']           ?? '',
                    $d['fecha_pedido']      ?? '',
                    $d['monto_total_pedido'] ?? '',
                    $d['nombre_estado']     ?? '',
                    $d['pago']              ?? '',
                    strip_tags(str_replace('<br>', ', ', $d['productos'] ?? '')),
                ];
            }
        break;

        case 'ventas':
            $resultado = (new Pago())->manejarAccion('consultar', null);
            $datos = ($resultado['status'] ?? false) ? $resultado['data'] : [];
            $headers = ['ID Pago', 'ID Pedido', 'Cliente', 'Cédula', 'Monto Pagado', 'Método', 'Estado', 'Fecha Pago'];
            foreach($datos as $d) {
                $filas[] = [
                    $d['pago']          ?? $d['id_pago']   ?? '',
                    $d['ID']            ?? $d['id_pedido'] ?? '',
                    $d['nombre']        ?? '',
                    $d['tipo_id']       ?? '',
                    $d['monto_pago']    ?? '',
                    $d['nombre_metodo'] ?? '',
                    $d['nombre_estado'] ?? '',
                    $d['fecha_pago']    ?? '',
                ];
            }
        break;

        default:
            $headers = [];
            $filas   = [];
    }

    $filename = 'Reporte_' . ucfirst($tipo) . '_' . date('Y-m-d') . '.csv';

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $out = fopen('php://output', 'w');
    // BOM para que Excel reconozca UTF-8
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

    fputcsv($out, $headers, ';');
    foreach($filas as $fila) {
        fputcsv($out, $fila, ';');
    }
    fclose($out);
    exit;
}

//funcion que me genera los reportes en word
function generarWord() {
    $tipo = $_GET['tipo'] ?? 'clientes';
    $phpWord = new PhpWord();
    $section = $phpWord->addSection();
    
    $section->addText('Reporte de ' . ucfirst($tipo), ['bold' => true, 'size' => 16]);
    $section->addText('Fecha: ' . date('d/m/Y H:i:s'));
    $section->addTextBreak();
    
    switch($tipo) {
        case 'clientes':
            $modelo = new Cliente();
            $resultado = $modelo->manejarAccion('consultar', null);
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            break;
        case 'productos':
            $modelo = new Producto();
            $resultado = $modelo->manejarAccion('consultar', null);
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            break;
        case 'pedidos':
            $modelo = new Pedido();
            $resultado = $modelo->manejarAccion('consultar', null);
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            break;
        case 'proveedores':
            $modelo = new Proveedor();
            $resultado = $modelo->manejarAccion('consultar', null);
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            break;
        case 'usuarios':
            $modelo = new Usuario();
            $resultado = $modelo->manejarAccion('consultar', null);
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            break;
        case 'categorias':
            $modelo = new Categoria();
            $resultado = $modelo->manejarAccion('consultar', null);
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            break;
        case 'materia_prima':
            $modelo = new MateriaPrima();
            $resultado = $modelo->manejarAccion('consultar', null);
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            break;
        case 'promociones':
            $modelo = new Promocion();
            $resultado = $modelo->manejarAccion('consultar', null);
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            break;
        case 'entregas':
            $modelo = new Entrega();
            $resultado = $modelo->manejarAccion('consultar', null);
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            break;
        case 'cobros':
            $modelo = new CuentaCobrar();
            $resultado = $modelo->manejarAccion('consultar', null);
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            break;
        case 'pagos':
            $modelo = new CuentaPagar();
            $resultado = $modelo->manejarAccion('consultar', null);
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            break;
        case 'notificaciones':
            $modelo = new Notificacion();
            $resultado = $modelo->manejarAccion('consultar', null);
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            break;
        default:
            $datos = [];
    }
    
    $table = $section->addTable(['borderSize' => 6, 'borderColor' => '000000']);
    
    if(!empty($datos)) {
        // Header
        $table->addRow();
        foreach(array_keys($datos[0]) as $header) {
            $table->addCell(2000)->addText(strtoupper($header), ['bold' => true]);
        }
        
        // Data
        foreach($datos as $fila) {
            $table->addRow();
            foreach($fila as $valor) {
                $table->addCell(2000)->addText($valor);
            }
        }
    }
    
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: inline; filename="Reporte_' . ucfirst($tipo) . '_' . date('Y-m-d') . '.docx"');
    header('Cache-Control: public, max-age=0');
    header('Pragma: public');
    
    $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
    $objWriter->save('php://output');
    exit;
}

function reporteClientes() {
    echo json_encode(['status' => 200, 'message' => 'Reporte de clientes']);
}

function reporteProductos() {
    echo json_encode(['status' => 200, 'message' => 'Reporte de productos']);
}

function reportePedidos() {
    echo json_encode(['status' => 200, 'message' => 'Reporte de pedidos']);
}

function reporteVentas() {
    echo json_encode(['status' => 200, 'message' => 'Reporte de ventas']);
}

function reporteInventario() {
    echo json_encode(['status' => 200, 'message' => 'Reporte de inventario']);
}

// funcion para registrar la bitacora
function registrarBitacora($accion, $datosPrevios, $datosNuevos) {
    // instacia el modelo
    $bitacora = new Bitacora();
    // obtiene la fecha actual en formato Y-m-d H:i:s
    $fecha = (new DateTime())->format('Y-m-d H:i:s');

    // obtiene el nombre del usuario y el id del usuario desde la sesión, con fallback seguro
    $usuarioNombre = $_SESSION['s_usuario']['nombre_usuario'] ?? 'Usuario';
    $idUsuario     = $_SESSION['s_usuario']['id_usuario'] ?? 0;

    // Si los datos vienen en JSON (String), convertirlos a Array asociativo
    if (is_string($datosPrevios)) {
        $datosPrevios = json_decode($datosPrevios, true) ?? [];
    }
    if (is_string($datosNuevos)) {
        $datosNuevos = json_decode($datosNuevos, true) ?? [];
    }

    // este módulo no requiere datos previos ni nuevos en sus acciones

    // Construcción dinámica de la descripción según la acción
    $descripcion = match($accion) {
        'Consultar' => 'El usuario:' . ' ' . $usuarioNombre . ' ' .
            'ha consultado los datos en el dashboard de reportes en el sistema',
        default => 'El usuario: ' . $usuarioNombre . ' ejecutó la acción ' . $accion . ' en el módulo de reportes.'
    };

    // Se arma el json para la bitacora
    $bitacora_json = json_encode([
        'id_usuario'  => $idUsuario,
        'modulo'      => 'Reportes',
        'accion'      => $accion,
        'descripcion' => $descripcion,
        'fecha'       => $fecha
    ]);

    // Se llama al método del modelo para registrar la acción en la bitácora
    $bitacora->manejarAccion('registrar', $bitacora_json);
}

// funcion para verificar el permiso de un usuario para una accion en un modulo
function tienePermiso($accion, $modulo = 'Reportes') {
    $permiso = new Permiso();// instacia el modelo
    // se arma el json
    $permiso_json = json_encode([
        'modulo' => $modulo,
        'permiso' => $accion,
        'rol' => $_SESSION['s_usuario']['id_rol_usuario']
    ]);
    // se llama al metodo del modelo retorna un array con el status y el mensaje
    $resultado = $permiso->manejarAccion('verificar', $permiso_json);
    // Retorna un booleano real según el estado del resultado
    return isset($resultado['status']) && $resultado['status'] === true;
}

// funcion para denegar el acceso a un usuario que no tiene permiso para una accion en un modulo
function denegarAcceso() {
    //muestra un modal de info que dice acceso no permitido
    setError("Error accion no permitida");
    //redirect
    header('Location: index.php?url=403');
    // termina el script
    exit();
}
?>
