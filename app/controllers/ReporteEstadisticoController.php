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
use DateTime;

date_default_timezone_set('America/Caracas');

// almacena la peticion http
$action = isset($_GET['action']) ? $_GET['action'] : '';
// mediante el case se llama la funcion
switch($action) {
    case 'grafica':
        generarGrafica();
        break;
    default:
        mostrarDashboard();
        break;
}

// funcion que me llama la vista
function mostrarDashboard() {

    if (!tienePermiso("Consultar")) {
        denegarAcceso();// si no tiene permiso se llama a la funcion que deniega el acceso
        exit();// termina el script
    }

    // Ejecutar acción permitida*/
    // para manejo de errores
    try {
        // llama a la funcion que registra la bitacora
        registrarBitacora('Consultar', null, null);
        // llama la vista
        require_once 'app/views/reportesEstadisticoView.php';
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

// funcion que genera los reporte estadisticos
function generarGrafica() {
    // se obtiene y establece el modulo a reportar 
    $tipo = $_GET['tipo'] ?? '';
    // Obtener parametros de filtro
    $orden = $_GET['orden'] ?? ''; // para ordenar por modulo
    
    // mediante el tipo con el case se llama a la funcion del modelo y se 
    // obtiene los datos del modelo
    switch($tipo) {
        case 'clientes':
            // instancia modelo
            $modelo = new Cliente();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarClienteGrafica', $orden);
            }
            // condicion final
            else{
                // define defult 
                $resultado = 'Error en cargar los datos intente de nuevo';
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprime
            echo json_encode($datos);
        // termina
        break;
        case 'tipo_clientes':
            // instancia modelo
            $modelo = new TipoCliente();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarTipoClienteGrafica', $orden);
            
            }
            // condicion final
            else{
                // define defaul 
                $resultado = 'Error en cargar los datos intente de nuevo';
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprime los datos
            echo json_encode($datos);
        // termina
        break;
        case 'productos':
            //instancia el modelo
            $modelo = new Producto();
            // valida si existe
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarProductoGrafico', $orden);
            }
            // condicion final
            else{
                // obtiene los datos
                $resultado = 'Error en la carga de datos intentelo de nuevo';
            }
            // valida y adigna los datos
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprime
            echo json_encode($datos);
        // termina
        break;
        case 'categorias':
            // instancia modelo
            $modelo = new Categoria();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarCategoriaGrafica', $orden);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = 'Error en la carga de datos';
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprime datos
            echo json_encode($datos);
        // termina
        break;
        case 'materia_prima':
            // instancia modelo
            $modelo = new MateriaPrima();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarMateriaPrimaGrafica', $orden);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = 'Error en la carga de datos intentelo de nuevo';
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprimir
            echo json_encode($datos);
        // termina
        break;
        case 'unidad_medida':
            // instancia modelo
            $modelo = new UnidadMedida();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarUnidadMedidaGrafica', $orden);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = 'Error en la carga de datos intentelo de nuevo';
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprimir
            echo json_encode($datos);
        // termina
        break;
        case 'produccion':
            // instancia modelo
            $modelo = new Produccion();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarProduccionGrafica', $orden);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = 'Error en la carga de datos intentelo de nuevo';
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprimir
            echo json_encode($datos);
        // termina
        break;
        case 'proveedores':
            // instancia modelo
            $modelo = new Proveedor();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarProveedorGrafica', $orden);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = 'Error en la cargar de datos intentelo de nuevo';
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            //imprime
            echo json_encode($datos);

        // termina
        break;
        case 'usuarios':
            // instancia modelo
            $modelo = new Usuario();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarUsuarioGrafica', $orden);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = 'Error en la carga de datos intentelo de nuevo';
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprime
            echo json_encode($datos);
        // termina
        break;
        case 'pedidos':
            //instancia el modelo
            $modelo = new Pedido();
            // valida si existe
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarPedidoGrafica', $orden);
            }
            // condicion final
            else{
                // obtiene los datos
                $resultado = 'Error en la carga de datos intentelo de nuevo';
            }
            // valida y adigna los datos
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprime
            echo json_encode($datos);
        // termina
        break;
        case 'promociones':
            //instancia el modelo
            $modelo = new Promocion();
            // valida si existe
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarPromocionGrafica', $orden);
            }
            // condicion final
            else{
                
                // obtiene los datos
                $resultado = 'Error en la carga de datos intentelo de nuevo';
            }
            // valida y adigna los datos
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprime
            echo json_encode($datos);
        // termina
        break;
        case 'compras':
            // instancia modelo
            $modelo = new Compra();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarCompraGrafica', $orden);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = 'Error en la carga de datos intentelo de nuevo';
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprime
            echo json_encode($datos);
        // termina
        break;
        case 'pagos':
            // instancia modelo
            $modelo = new Pago();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos 
                $resultado = $modelo->manejarAccion('consultarGrafica', null);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = 'Error en la carga de datos intentelo de nuevo';
            }
            // valida y asigna los datos obtenidos 
            $datosClientes = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data_cliente'] : [];
            $datosProveedores = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data_proveedor'] : [];
            // unifica para una sola tabla
            $datos = array_merge($datosClientes, $datosProveedores);
            // imprime
            echo json_encode($datos);
        // termina
        break;
        case 'cobrar':
            // instancia modelo
            $modelo = new CuentaCobrar();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarCuentaGrafica', $orden);
            }
            // condicion final
            else{
                // obtiene los datos 
                $resultado = 'Error en la carga de datos intentelo de nuevo';
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imrime
            echo json_encode($datos);
        // termina
        break;
        case 'pagar':
            // instancia modelo
            $modelo = new CuentaPagar();
            // valida si esxixte 
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarCuentaGrafica', $orden);
            }
            // condicion final
            else{
                    
                // obtiene los datos 
                $resultado = 'Error en la carga de datos intentelo de nuevo';
            }
            // valida y asigna los datos obtenidos 
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprime
            echo json_encode($datos);
        // termina
        break;
        case 'entregas':
            //instancia el modelo
            $modelo = new Entrega();
            // valida si existe
            if(!empty($orden)){
                // obtiene los datos
                $resultado = $modelo->manejarAccion('consultarEntregaGrafica', $orden);
            }
            // condicion final
            else{
                // obtiene los datos
                $resultado = 'Error en la carga de datos intentelo de nuevo';
            }
            // valida y adigna los datos
            $datos = (isset($resultado['status']) && $resultado['status'] === true) ? $resultado['data'] : [];
            // imprime
            echo json_encode($datos);
        // termina
        break;
        default:
            // inicializa en vacio
            $datos = [];
    //termina
    exit;
}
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