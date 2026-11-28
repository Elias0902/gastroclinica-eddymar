// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_pedido_visto');

    // Si NO lo ha visto, iniciamos el tour automáticamente
    if (!tourVisto) {
        iniciarTour();
    }

}

// funcion para iniciarel tour de clientes
function iniciarTour() {

    // Si aún no se ha configurado el driver, lo inicializamos
    if (!ObjDriver) {
        tour();
    }

    // Iniciamos la navegación del tour
    ObjDriver.drive();

    // Guardamos en el localStorage que el usuario YA vio el tour
    localStorage.setItem('tour_pedido_visto', 'true');
}

// funcion para el tour
function tour(){

    // se obtiene el objeto driver de la ventana principal
    const { driver } = window.driver.js;

    // creamos el driver 
    ObjDriver = driver({

        // configuracion general
        showProgress: true,
        animate: true,
        nextBtnText: 'Siguiente',
        prevBtnText: 'Anterior',
        doneBtnText: 'Finalizar',

        // interceptar evento o indice para abrir un modal
        onHighlightStarted: (Element, step, {config, state}) => {
            
            // se almacena el paso actual
            const pasoActual = state.activeIndex;

            // verificamos el nro de paso actual para abrir modal correspondiente
            if (pasoActual === 2) {

                // Abrir el modal de agregar cliente
                AbrirModalReporte();
            }
            if (pasoActual === 4) {

                // Abrir el modal de agregar cliente
                AbrirModalEstadisticas();
            }
            if (pasoActual === 6) {

                // Abrir el modal de agregar cliente
                CerrarModalEstadisticas();
            }
            if (pasoActual === 7) {

                // cerrar el modal de reportes de clientes
                CerrarModalReporte();
            }
            if (pasoActual === 8) {

                // Abrir el modal de agregar cliente
                AbrirModalAgregar();
            }
            if (pasoActual === 10) {

                // Abrir el modal de agregar cliente
                AbrirModalAgregarCliente();
            }
            if (pasoActual === 12) {
                
                // abrir el modal de reportes de clientes
                CerrarModalAgregarCliente();

                AbrirModalAgregarTipoCliente();
            }
            if (pasoActual === 13) {
                
                // abrir el modal de reportes de clientes
                CerrarModalAgregarTipoCliente();
            }
            if (pasoActual === 14) {

                // abrir el modal de reportes de clientes
                AbrirModalAgregarPromocion();

            }
            if (pasoActual === 15) {
                
                CerrarModalAgregarPromocion();
            }
            if (pasoActual === 16) {
                
                AbrirModalAgregarProducto();
                
                
            }
            if (pasoActual === 18) {
                
                // cerrar el modal de reportes de clientes
                AbrirModalAgregarCategoria();
                CerrarModalAgregarProducto();
            }
            if (pasoActual === 19) {
                
                CerrarModalAgregarCategoria();
                CerrarModalAgregar();
            }
            if (pasoActual === 22) {
                
                AbrirModalEditar();
                CerrarModalEditar();

            }
            if (pasoActual === 23) {
                
                CerrarModalEditar();

            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Pedidos',
                    description: 'En este módulo podrás gestionar toda la información de tus pedidos, incluyendo los clientes, productos, cantidades y precios. Además, podrás agregar nuevos pedidos, editar la información existente y eliminar pedidos que ya no necesites.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-reportes',
                popover: {
                    title: 'Reportes de Pedidos',
                    description: 'Aquí puedes generar reportes detallados sobre tus pedidos, incluyendo información de clientes, productos, cantidades y precios.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#ReporteModal',
                popover: {
                    title: 'Modal de Reportes de Pedidos',
                    description: 'Este es el modal para generar reportes de pedidos en PDF y ver metricas estadisticas, filtrar según necesites y exportarlos .',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#VerReporteGrafico',
                popover: {
                    title: 'Reporte Gráfico de Pedidos',
                    description: 'Aquí puedes ver un reporte gráfico de los pedidos, mostrando información estadística visual.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#modalEstadisticasModulo',
                popover: {
                    title: 'Modal de Estadísticas de Pedidos',
                    description: 'Este es el modal para ver las estadísticas de pedidos en gráficos y métricas visuales.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnExportarPDF',
                popover: {
                    title: 'Exportar Reporte a PDF',
                    description: 'Aquí puedes exportar el reporte de pedidos a un archivo PDF para su posterior impresión o compartición.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#generarPDFBtn',
                popover: {
                    title: 'Generar PDF',
                    description: 'Aquí puedes generar un archivo PDF con el reporte de pedidos.',
                    side: 'bottom',
                    align: 'start'
                }   
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Nuevo Pedido',
                    description: 'Aquí puedes registrar un nuevo pedido ingresando su información básica.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#pedidoModal',
                popover: {
                    title: 'Modal de Registro de Pedido',
                    description: 'Este es el modal para registrar un nuevo pedido, donde puedes ingresar su información básica.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearCliente',
                popover: {
                    title: 'Crear Cliente',
                    description: 'Aquí puedes crear un nuevo cliente para gestionar tus ventas.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#clienteModal',
                popover: {
                    title: 'Modal de Cliente',
                    description: 'Este es el modal para crear un nuevo cliente, donde puedes ingresar su nombre, contacto y demás información relevante.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearTipoCliente',
                popover: {
                    title: 'Crear Tipo de Cliente',
                    description: 'Aquí puedes crear un nuevo tipo de cliente para gestionar tus ventas.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#tipoClienteModal',
                popover: {
                    title: 'Modal de Tipo de Cliente',
                    description: 'Este es el modal para crear un nuevo tipo de cliente, donde puedes ingresar su nombre y descripción.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearPromocion',
                popover: {
                    title: 'Crear Promoción',
                    description: 'Aquí puedes crear una nueva promoción para utilizar en tus ventas.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#promocionModal',
                popover: {
                    title: 'Modal de Promoción',
                    description: 'Este es el modal para crear una nueva promoción, donde puedes ingresar su nombre, descripción y condiciones.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearProducto',
                popover: {
                    title: 'Crear Producto',
                    description: 'Aquí puedes crear un nuevo producto para utilizar en tus ventas.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#productoModal',
                popover: {
                    title: 'Modal de Producto',
                    description: 'Este es el modal para crear un nuevo producto, donde puedes ingresar su nombre, descripción y precio.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearCategoria',
                popover: {
                    title: 'Crear Categoría',
                    description: 'Aquí puedes crear una nueva categoría para organizar tus productos.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#categoriaModal',
                popover: {
                    title: 'Modal de Categoría',
                    description: 'Este es el modal para crear una nueva categoría, donde puedes ingresar su nombre y descripción.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#filtrosPedidos',
                popover: {
                    title: 'Filtros de Pedidos',
                    description: 'Aquí puedes filtrar los pedidos por su estado, como pendientes, procesando, enviados o entregados.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Pedidos Registrados',
                    description: 'Aquí se muestra un listado de todos los pedidos registrados con toda su información, con opciones para editar o eliminar cada registro.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Pedido',
                    description: 'Aquí puedes realizar acciones sobre cada pedido, como ver detalles, editar información o eliminar el registro.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#pedidoModalModificar',
                popover: {
                    title: 'Modal de Edición de Pedido',
                    description: 'Este es el modal para editar la información de un pedido existente, donde puedes actualizar su nombre, cantidad, su proveedor y código.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de compras.',
                    side: 'bottom',
                    align: 'start'
                }
            }
        ]
    })

}

// funcion para abrir el modal de reportes
function AbrirModalReporte(){

    // muestra el modal de reporte
    const modalElement = document.getElementById('ReporteModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir modal de estadisticas
function AbrirModalEstadisticas(){

    // muestra el modal de estadisticas
    const modalElement = document.getElementById('modalEstadisticasModulo');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

    }

// funcion para abrir el modales de clientes
function AbrirModalAgregar(){

    // muestra el modal de agregar
    const modalElement = document.getElementById('pedidoModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

function AbrirModalAgregarCliente(){

    // muestra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('clienteModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modales de tipo clientes
function AbrirModalAgregarTipoCliente(){

    // muestra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('tipoClienteModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

function AbrirModalAgregarPromocion(){

    // muestra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('promocionModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

function AbrirModalAgregarProducto(){

    // muestra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('productoModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

function AbrirModalAgregarCategoria(){

    // muestra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('categoriaModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modal de editar
function AbrirModalEditar(){

    // muestra el modal de editar
    const modalElement = document.getElementById('pedidoModalModificar');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para cerrar el modal de reportes 
function CerrarModalReporte(){

    // cierra el modal de reporte 
    const modalElement = document.getElementById('ReporteModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modales de estadisticas
function CerrarModalEstadisticas(){

    // cierra el modal de estadisticas
    const modalElement = document.getElementById('modalEstadisticasModulo');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de agregar
function CerrarModalAgregar(){

    // cierra el modal de agregar cliente
    const modalElement = document.getElementById('pedidoModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

function CerrarModalAgregarCliente(){

    // cierra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('clienteModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modales de tipo clientes
function CerrarModalAgregarTipoCliente(){

    // cierra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('tipoClienteModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modales de tipo clientes
function CerrarModalAgregarPromocion(){

    // cierra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('promocionModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

function CerrarModalAgregarProducto(){

    // cierra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('productoModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

function CerrarModalAgregarCategoria(){

    // cierra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('categoriaModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar
function CerrarModalEditar(){

    // cierra el modal de editar
    const modalElement = document.getElementById('pedidoModalModificar');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);