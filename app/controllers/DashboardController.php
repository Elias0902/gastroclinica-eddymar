<?php

namespace App\Natys\Controllers;

use App\Natys\Models\Permiso;
use App\Natys\Models\Bitacora;
use App\Natys\Models\TipoCliente;
use App\Natys\Models\Producto;
use App\Natys\Models\Cliente;
use App\Natys\Models\Pedido;
use App\Natys\Models\Pago;
use App\Natys\Models\Usuario;
use App\Natys\Models\Entrega;
use DateTime;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_log("DashboardController: Sesión iniciada, verificando usuario...");

if (!isset($_SESSION['s_usuario'])) {
    error_log("DashboardController: No hay sesión, redirigiendo a autenticator");
    header('Location: index.php?url=autenticator');
    exit();
}

error_log("DashboardController: Usuario encontrado: " . $_SESSION['s_usuario']['nombre_usuario']);

// instancia los modelos
$tipoClienteModel = new TipoCliente(); // tipo de cliente
$productoModel = new Producto(); // producto
$clienteModel = new Cliente(); // cliente
$usuarioModel = new Usuario(); // usuario
$pedidoModel = new Pedido();// pedido
$pagoModel = new Pago();// pago

// llama y valida el permiso de la accion a realizar
if (!tienePermiso("Consultar")) {
    // Si está en modo de simulación, redirigir a ecommerce
    if (isset($_SESSION['simulando_rol']) && $_SESSION['simulando_rol'] === true) {
        // Evitar bucle de redirección verificando si ya estamos intentando ir a ecommerce
        $current_url = $_SERVER['REQUEST_URI'] ?? '';
        if (strpos($current_url, 'ecommerce') === false) {
            // redirige
            header('Location: index.php?url=ecommerce');
            // termina
            exit();
        }
    } 
    else {
        // Si no está en modo simulación, se llama a la funcion que deniega el acceso
        denegarAcceso();
        //termina
        exit();
    }
}

// Obtener categorías de clientes por compras acumuladas
$estadisticasCategorias = $tipoClienteModel->manejarAccion('categoria_compra', null);
// Obtener producto más vendido
$productoMasVendido = $productoModel->manejarAccion('mas_vendido', null);
// Obtener últimos clientes registrados
$ultimosClientesData = $clienteModel->manejarAccion('ultimos', null);
// inicializa var
$ultimosClientes = [];
// valida los datos recibidos
if ($ultimosClientesData['status'] && isset($ultimosClientesData['data'])) {
    // alamcena los ultimos clientes
    $ultimosClientes = $ultimosClientesData['data'];
}

// Preparar datos para la vista
$categoriasClientes = [];

//valida los datos
if ($estadisticasCategorias['status'] && isset($estadisticasCategorias['data'])) {
    // alamcena las caracteristicas
    $categoriasClientes = $estadisticasCategorias['data'];
}

// Datos del producto más vendido
$galletaTop = [
    'nombre' => 'Galletas de Chocolate',
    'categoria' => 'Chocolate',
    'unidades' => 1247,
    'ingresos' => 3740,
    'imagen' => null,
    'variacion' => '+18%'
];

// valida los datos del producto mas vendido
if ($productoMasVendido['status'] && isset($productoMasVendido['data'])) {
    // alamcena arry
    $data = $productoMasVendido['data'];
    // define los datos
    $galletaTop['nombre'] = $data['nombre_producto'];
    $galletaTop['categoria'] = $data['nombre_categoria'];
    $galletaTop['unidades'] = $data['total_vendido'];
    $galletaTop['ingresos'] = number_format($data['total_ingresos'], 2);
    $galletaTop['imagen'] = $data['img'];
}

// Definir colores y orden para las categorías (de más premium a más básico)
$ordenCategorias = ['Premium', 'Oro', 'Plata', 'Bronce'];
$coloresCategorias = [
    'Premium' => ['color' => '#9370DB', 'bg' => '#9370DB'], // Morado
    'Oro' => ['color' => '#FFD700', 'bg' => '#FFD700'],     // Dorado
    'Plata' => ['color' => '#C0C0C0', 'bg' => '#C0C0C0'],  // Plata
    'Bronce' => ['color' => '#CD7F32', 'bg' => '#CD7F32']  // Bronce
];

// Ordenar categorías según el orden definido
$categoriasOrdenadas = []; // inicializ la var

// recorre las categorias en orden
foreach ($ordenCategorias as $nombreCat) {
    // recorre las categorias por cliente
    foreach ($categoriasClientes as $cat) {
        // valida datos
        if (strcasecmp($cat['categoria'], $nombreCat) === 0) {
            // define color
            $cat['color_config'] = $coloresCategorias[$nombreCat] ?? ['color' => '#6c757d', 'bg' => '#6c757d'];
            // almacena el arry
            $categoriasOrdenadas[] = $cat;
            // termina
            break;
        }
    }
}

// Si no hay datos de BD, usar datos por defecto con el orden correcto
if (empty($categoriasOrdenadas)) {
    //recorre por orden de categoria
    foreach ($ordenCategorias as $nombreCat) {
        // definde arry
        $categoriasOrdenadas[] = [
            'categoria' => $nombreCat,
            'total_clientes' => 0,
            'color_config' => $coloresCategorias[$nombreCat] ?? ['color' => '#6c757d', 'bg' => '#6c757d']
        ];
    }
}

// ============================================================
// ESTADÍSTICAS REALES PARA LAS TARJETAS DEL DASHBOARD
// ============================================================

// Total de clientes
$clientesData = $clienteModel->manejarAccion('consultar', '');
// almacena el total de cliente
$statTotalClientes = $clientesData['status'] ? count($clientesData['data']) : 0;
// Total de usuarios
$usuariosData = $usuarioModel->manejarAccion('consultarUsuarioGrafica', '');
// inicializa el yoyal
$statTotalUsuarios = 0;
// dalida el statud del resultado
if ($usuariosData['status'] && isset($usuariosData['data'])) {
    // recorre el arry
    foreach ($usuariosData['data'] as $u) {
        // almacena en el contador
        $statTotalUsuarios += intval($u['Total_Usuarios']);
    }
}

// Total de pedidos y ventas
$pedidosData = $pedidoModel->manejarAccion('consultar', '');

// inicializa var
$statTotalPedidos = 0; // pedido
$statVentasTotales = 0; // venta

// define por fecha
$pedidosPorMes = array_fill(0, 12, 0);

// valida el status del srry
if ($pedidosData['status'] && isset($pedidosData['data'])) {
    // recorre los pedidos
    foreach ($pedidosData['data'] as $p) {
        // suma el contador
        $statTotalPedidos++;
        // suma el contador
        $statVentasTotales += floatval($p['monto_total_pedido'] ?? 0);
        // Acumular por mes (si la fecha existe)
        if (!empty($p['fecha_pedido'])) {
            // define el mes
            $mes = (int) date('n', strtotime($p['fecha_pedido'])) - 1;
            // valida el mes
            if ($mes >= 0 && $mes < 12) {
                // define el pedido por mes
                $pedidosPorMes[$mes]++;
            }
        }
    }
}

// define total venta
$statVentasTotalesFormato = number_format($statVentasTotales, 2);

// ============================================================
// TENDENCIAS REALES (mes actual vs mes anterior)
// ============================================================

// Lista completa de usuarios (para calcular tendencia por fecha de registro)
$usuariosListaData = $usuarioModel->manejarAccion('consultar', '');
$usuariosLista = ($usuariosListaData['status'] && isset($usuariosListaData['data'])) ? $usuariosListaData['data'] : [];

// Calcula las tendencias reales de cada indicador
$trendClientesArr = calcularTendenciaDashboard($clientesData['status'] ? $clientesData['data'] : [], 'fecha_registro');
$trendUsuariosArr = calcularTendenciaDashboard($usuariosLista, 'fecha_registro');
$trendPedidosArr  = calcularTendenciaDashboard($pedidosData['status'] ? $pedidosData['data'] : [], 'fecha_pedido');
$trendVentasArr   = calcularTendenciaDashboard($pedidosData['status'] ? $pedidosData['data'] : [], 'fecha_pedido', 'monto_total_pedido');

// Ventas por categoría
$ventasPorCategoria = [];// inicializa var

try {
    // instacia el modelo
    $productoModelCat = new Producto();
    // obiene los producto por categorias
    $topProductos = $productoModelCat->manejarAccion('consultarProductoGrafico', 'productoMasVendido');
    // valida el resulado
    if ($topProductos['status'] && isset($topProductos['data'])) {
        // inicia el contador
        $catConteo = [];
        // recorre 
        foreach ($topProductos['data'] as $prod) {
            // define categoria
            $cat = $prod['nombre_categoria'] ?? 'Otros';
            // lo vendido
            $vendido = intval($prod['total_vendido'] ?? 0);
             // valida el conteo 
            if (!isset($catConteo[$cat])) $catConteo[$cat] = 0;
            // incrementar el contador
            $catConteo[$cat] += $vendido;
        }
        // conatador
        arsort($catConteo);
        // recorre
        foreach ($catConteo as $cat => $total) {
            // ventas por catefora
            $ventasPorCategoria[] = ['categoria' => $cat, 'total' => $total];
        }
    }
} catch (\Exception $e) {
    // inicializa var
    $ventasPorCategoria = [];
}

// Pedidos por dirección (reemplaza distribución geográfica)
$pedidosPorDireccion = []; // inicializa var

// valida resultado
if ($pedidosData['status'] && isset($pedidosData['data'])) {
    // inicializa contador
    $dirConteo = [];
    // recoore
    foreach ($pedidosData['data'] as $p) {
        // define direccion
        $dir = trim($p['direccion_entrega'] ?? '');
        // valida direcion
        if ($dir === '') $dir = 'Sin dirección';
        // valida el contador de direcion
        if (!isset($dirConteo[$dir])) $dirConteo[$dir] = 0;
        // incrementa contador
        $dirConteo[$dir]++;
    }

    // contador
    arsort($dirConteo);

    // reccore el contador
    foreach ($dirConteo as $dir => $cnt) {        
         // define los pedidos por direccion
        $pedidosPorDireccion[] = ['direccion' => $dir, 'total' => $cnt];
    }
}

// Usuarios por rol (para tarjeta Usuarios en Línea)
$usuariosPorRol = [];// inicializa var
// define total en 0
$statTotalAdmins = 0; $statTotalVendedores = 0; $statTotalRepartidores = 0; $statTotalClientes2 = 0;

// valida el resultado
if ($usuariosData['status'] && isset($usuariosData['data'])) {
    // recorre
    foreach ($usuariosData['data'] as $u) {
        // define rol
        $rol = strtolower($u['Rol'] ?? '');
        // define cantidad
        $cant = intval($u['Total_Usuarios']);
        // usuarios por rol
        $usuariosPorRol[] = ['rol' => $u['Rol'], 'total' => $cant];
        
        // valida el rol
        if (strpos($rol, 'admin') !== false) $statTotalAdmins += $cant;
        elseif (strpos($rol, 'vendedor') !== false) $statTotalVendedores += $cant;
        elseif (strpos($rol, 'repartidor') !== false) $statTotalRepartidores += $cant;
        else $statTotalClientes2 += $cant;
    }
}

// Pagos recientes para historial de transacciones
$pagosData = $pagoModel->manejarAccion('consultar', '');
$pagosRecientes = [];// inicializa var

// valida el resultado
if ($pagosData['status'] && isset($pagosData['data_cliente'])) {
    // define los pagoss
    $pagosRecientes = array_slice($pagosData['data_cliente'], 0, 6);
}

// Manejar solicitud AJAX para estadísticas del dashboard
if (isset($_GET['ajax']) && $_GET['ajax'] === 'estadisticas') {
    // prepara qie recibe json
    header('Content-Type: application/json');
    // imprime el resultado de la funcoin
    echo json_encode(obtenerEstadisticasDashboard());
    // termina
    exit();
}

// llama la vista
require_once 'app/views/dashboardView.php';

/**
 * Calcula la tendencia real de un indicador comparando el mes calendario
 * actual contra el mes anterior.
 *
 * @param array       $items      Lista de registros
 * @param string      $campoFecha Nombre del campo de fecha en cada registro
 * @param string|null $campoMonto Si se indica, suma ese monto; si es null, cuenta registros
 * @return array ['pct' => string, 'positivo' => bool, 'neutro' => bool]
 */
function calcularTendenciaDashboard($items, $campoFecha, $campoMonto = null) {
    // sin datos: tendencia neutra
    if (!is_array($items) || empty($items)) {
        return ['pct' => '0%', 'positivo' => true, 'neutro' => true];
    }

    // límites de los periodos a comparar
    $inicioMesActual   = strtotime(date('Y-m-01 00:00:00'));
    $inicioMesAnterior = strtotime(date('Y-m-01 00:00:00', strtotime('-1 month')));

    // acumuladores
    $actual = 0;
    $anterior = 0;

    // recorre los registros
    foreach ($items as $it) {
        // obtiene la fecha del registro
        $fecha = $it[$campoFecha] ?? null;
        if (empty($fecha)) continue;
        // convierte a timestamp
        $ts = strtotime($fecha);
        if ($ts === false) continue;
        // valor a acumular: monto o conteo
        $valor = $campoMonto ? floatval($it[$campoMonto] ?? 0) : 1;
        // clasifica por periodo
        if ($ts >= $inicioMesActual) {
            $actual += $valor;
        } elseif ($ts >= $inicioMesAnterior && $ts < $inicioMesActual) {
            $anterior += $valor;
        }
    }

    // sin base de comparación (mes anterior en cero)
    if ($anterior <= 0) {
        $positivo = $actual > 0;
        $pct = $actual > 0 ? '+100%' : '0%';
        return ['pct' => $pct, 'positivo' => $positivo, 'neutro' => ($actual == 0)];
    }

    // variación porcentual real
    $variacion = (($actual - $anterior) / $anterior) * 100;
    $positivo = $variacion >= 0;
    $pct = ($positivo ? '+' : '') . number_format($variacion, 1) . '%';

    return ['pct' => $pct, 'positivo' => $positivo, 'neutro' => false];
}

// Función para obtener estadísticas generales del dashboard
function obtenerEstadisticasDashboard() {

    // instancia los modelos
    $clienteModel = new Cliente();
    $usuarioModel = new Usuario();
    $pedidoModel = new Pedido();
    $entregaModel = new Entrega();
    $pagoModel = new Pago();
    
    // Obtener total de clientes
    $clientesData = $clienteModel->manejarAccion('consultar', '');
    // define total de cliente
    $totalClientes = $clientesData['status'] ? count($clientesData['data']) : 0;
    // Obtener usuarios por rol
    $usuariosData = $usuarioModel->manejarAccion('consultarUsuarioGrafica', '');
    
    // inicializa las var
    $usuariosPorRol = [];
    $totalUsuarios = 0;
    $totalAdmins = 0;
    $totalRepartidores = 0;
    $totalVendedores = 0;
    
    // valida el reultado
    if ($usuariosData['status']) {
        // recorre
        foreach ($usuariosData['data'] as $usuario) {
            // define rol
            $rol = strtolower($usuario['Rol']);
            // total por rol
            $usuariosPorRol[$rol] = $usuario['Total_Usuarios'];
            // incrementa
            $totalUsuarios += $usuario['Total_Usuarios'];

            // valida el rol
            if (strpos($rol, 'admin') !== false || strpos($rol, 'administrador') !== false) {
                $totalAdmins = $usuario['Total_Usuarios'];
            } elseif (strpos($rol, 'repartidor') !== false) {
                $totalRepartidores = $usuario['Total_Usuarios'];
            } elseif (strpos($rol, 'vendedor') !== false) {
                $totalVendedores = $usuario['Total_Usuarios'];
            }
        }
    }
    
    // Obtener total de pedidos
    $pedidosData = $pedidoModel->manejarAccion('consultar', '');
    // define total
    $totalPedidos = $pedidosData['status'] ? count($pedidosData['data']) : 0;
    // Calcular ventas totales
    $ventasTotales = 0;

    // valida resultado
    if ($pedidosData['status']) {
        // recoore
        foreach ($pedidosData['data'] as $pedido) {
            // define el total
            $ventasTotales += floatval($pedido['monto_total_pedido']);
        }
    }
    
    // Obtener entregas por ubicación
    $entregasData = $entregaModel->manejarAccion('consultar', '');
    // inicializa las var
    $entregasPorZona = [];
    $totalEntregas = 0;
    

    // valida el resultado
    if ($entregasData['status']) {
        // totaol
        $totalEntregas = count($entregasData['data']);
        // recorre
        foreach ($entregasData['data'] as $entrega) {
            // define la direcion
            $direccion = $entrega['direccion'] ?? '';
            // Extraer zona/parroquia de la dirección (simplificado)
            $zona = 'Otra';
            // valida
            if (stripos($direccion, 'el cují') !== false) $zona = 'El Cují';
            elseif (stripos($direccion, 'santa rosa') !== false) $zona = 'Santa Rosa';
            elseif (stripos($direccion, 'juan de villegas') !== false) $zona = 'Juan de Villegas';
            elseif (stripos($direccion, 'concepción') !== false) $zona = 'Concepción';
            elseif (stripos($direccion, 'unión') !== false) $zona = 'Unión';
            elseif (stripos($direccion, 'tamaca') !== false) $zona = 'Tamaca';
            elseif (stripos($direccion, 'agua viva') !== false) $zona = 'Agua Viva';
            
            // valida la entrega completa
            if (!isset($entregasPorZona[$zona])) {
                // define
                $entregasPorZona[$zona] = 0;
            }
            // incrementa
            $entregasPorZona[$zona]++;
        }
    }
    
    // Obtener pagos recientes
    $pagosData = $pagoModel->manejarAccion('consultar', '');
    // inicializa var
    $pagosRecientes = [];
    $totalPagos = 0;
    
    // valida resultaso
    if ($pagosData['status'] && isset($pagosData['data_cliente'])) {
        // define total
        $totalPagos = count($pagosData['data_cliente']);
        // define los pagos
        $pagosRecientes = array_slice($pagosData['data_cliente'], 0, 6);
    }
    
    // Calcular tendencias REALES (mes actual vs mes anterior)
    $usuariosListaAjax = $usuarioModel->manejarAccion('consultar', '');
    $listaUsuariosAjax = ($usuariosListaAjax['status'] && isset($usuariosListaAjax['data'])) ? $usuariosListaAjax['data'] : [];

    $tClientes = calcularTendenciaDashboard($clientesData['status'] ? $clientesData['data'] : [], 'fecha_registro');
    $tUsuarios = calcularTendenciaDashboard($listaUsuariosAjax, 'fecha_registro');
    $tPedidos  = calcularTendenciaDashboard($pedidosData['status'] ? $pedidosData['data'] : [], 'fecha_pedido');
    $tVentas   = calcularTendenciaDashboard($pedidosData['status'] ? $pedidosData['data'] : [], 'fecha_pedido', 'monto_total_pedido');

    $trendVisitantes = $tClientes['pct'];
    $trendSuscriptores = $tUsuarios['pct'];
    $trendVentas = $tVentas['pct'];
    $trendOrdenes = $tPedidos['pct'];
    
    // retorna datos
    return [
        'status' => true,
        'data' => [
            'visitantes_totales' => $totalClientes,
            'suscriptores' => $totalUsuarios,
            'ventas_totales' => number_format($ventasTotales, 2),
            'ordenes_activas' => $totalPedidos,
            'trend_visitantes' => $trendVisitantes,
            'trend_suscriptores' => $trendSuscriptores,
            'trend_ventas' => $trendVentas,
            'trend_ordenes' => $trendOrdenes,
            'usuarios_por_rol' => $usuariosPorRol,
            'total_admins' => $totalAdmins,
            'total_repartidores' => $totalRepartidores,
            'total_vendedores' => $totalVendedores,
            'entregas_por_zona' => $entregasPorZona,
            'total_entregas' => $totalEntregas,
            'pagos_recientes' => $pagosRecientes,
            'total_pagos' => $totalPagos
        ]
    ];
}

// funcion para registrar la bitacora
function registrarBitacora($accion, $datosPrevios = null, $datosNuevos = null) {
    // instacia el modelo
    $bitacora = new Bitacora();
    // obtiene la fecha actual en formato Y-m-d H:i:s
    $fecha = (new DateTime())->format('Y-m-d H:i:s');

    // obtiene el nombre del usuario y el id del usuario desde la sesión, con fallback seguro
    $usuarioNombre = $_SESSION['s_usuario']['nombre_usuario'] ?? 'Usuario';
    $idUsuario     = $_SESSION['s_usuario']['id_usuario'] ?? 0;

    // Construcción dinámica de la descripción según la acción
    $descripcion = match($accion) {
        'Consultar' => 'El usuario: ' . $usuarioNombre . ' consultó el dashboard en el sistema.',
        default     => 'El usuario: ' . $usuarioNombre . ' ejecutó la acción ' . $accion . ' en el módulo de dashboard.'
    };

    // Se arma el json para la bitacora
    $bitacora_json = json_encode([
        'id_usuario'  => $idUsuario,
        'modulo'      => 'Dashboard',
        'accion'      => $accion,
        'descripcion' => $descripcion,
        'fecha'       => $fecha
    ]);

    // Se llama al método del modelo para registrar la acción en la bitácora
    $bitacora->manejarAccion('registrar', $bitacora_json);
}

// funcion para verificar el permiso de un usuario para una accion en un modulo
function tienePermiso($accion) {
    $permiso = new Permiso();// instacia el modelo
    // se arma el json
    $permiso_json = json_encode([
        'modulo' => 'Dashboard',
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
    // Si no está en modo simulación, mostrar 403
    header('Location: index.php?url=403');
    // termina el script
    exit();
}

?>