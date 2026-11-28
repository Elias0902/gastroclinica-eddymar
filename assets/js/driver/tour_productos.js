// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_productos_visto');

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
    localStorage.setItem('tour_productos_visto', 'true');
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

                // cerrar el modal de reportes de clientes
                CerrarModalAgregar();

                // Abrir el modal de agregar cliente
                AbrirModalAgregarCategoria();
            }
            if (pasoActual === 11) {

                // cerrar el modal de reportes de clientes
                CerrarModalAgregarCategoria();
            }
            if (pasoActual === 14) {

                // abrir el modal de reportes de clientes
                AbrirModalVerDetalle();
            }
            if (pasoActual === 15) {
                
                // cerrar el modal de reportes de clientes
                CerrarModalVerDetalle();

                // abrir el modal de reportes de clientes
                AbrirModalEditar();
            }
            if (pasoActual === 16) {

                // cerrar el modal de reportes de clientes
                CerrarModalEditar();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Productos',
                    description: 'En este módulo podrás gestionar toda la información de tus productos, incluyendo su nombre, descripción, precio y categoría. Además, podrás agregar nuevos productos, editar la información existente y eliminar productos que ya no necesites.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-reportes',
                popover: {
                    title: 'Reportes de Productos',
                    description: 'Aquí puedes generar reportes detallados sobre tus productos, incluyendo información de contacto, historial de compras y cualquier otra información relevante que hayas registrado.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#ReporteModal',
                popover: {
                    title: 'Modal de Reportes de Productos',
                    description: 'Este es el modal para generar reportes de productos en PDF y ver metricas estadisticas, filtrar según necesites y exportarlos .',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#VerReporteGrafico',
                popover: {
                    title: 'Reporte Gráfico de Productos',
                    description: 'Aquí puedes ver un reporte gráfico de los productos, mostrando información estadística visual.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#modalEstadisticasModulo',
                popover: {
                    title: 'Modal de Estadísticas de Productos',
                    description: 'Este es el modal para ver las estadísticas de productos en gráficos y métricas visuales.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnExportarPDF',
                popover: {
                    title: 'Exportar Reporte a PDF',
                    description: 'Aquí puedes exportar el reporte de productos a un archivo PDF para su posterior impresión o compartición.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#generarPDFBtn',
                popover: {
                    title: 'Generar PDF',
                    description: 'Aquí puedes generar un archivo PDF con el reporte de productos.',
                    side: 'bottom',
                    align: 'start'
                }   
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Producto',
                    description: 'Aquí puedes registrar un nuevo producto ingresando su información básica.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#productoModal',
                popover: {
                    title: 'Modal de Registro de Producto',
                    description: 'Este es el modal para registrar un nuevo producto, donde puedes ingresar su nombre, descripción, precio y categoría.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearCategoria',
                popover: {
                    title: 'Crear Categoría de Producto',
                    description: 'Aquí puedes crear una nueva categoría de producto para organizar tus productos.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#categoriaModal',
                popover: {
                    title: 'Modal de Categoría de Producto',
                    description: 'Este es el modal para crear una nueva categoría de producto, donde puedes ingresar el nombre y la descripción.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnConversion',
                popover: {
                    title: 'Conversión de Precios de Productos',
                    description: 'Aquí puedes convertir los precios de los productos a diferentes monedas o ratios.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Productos',
                    description: 'Aquí se muestra un listado de todos los productos registrados con toda su información, con opciones para editar o eliminar cada producto.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Producto',
                    description: 'Aquí puedes realizar acciones sobre cada producto, como ver detalles, editar información o eliminar el producto.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#productoDetalleModal',
                popover: {
                    title: 'Modal de Detalle de Producto',
                    description: 'Este es el modal para ver los detalles de un producto específico, donde puedes consultar su información completa.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#productoModalModificar',
                popover: {
                    title: 'Modal de Edición de Producto',
                    description: 'Este es el modal para editar la información de un producto existente, donde puedes actualizar su nombre, descripción, precio y categoría.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de productos.',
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
    const modalElement = document.getElementById('productoModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modales de tipo clientes
function AbrirModalAgregarCategoria(){

    // muestra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('categoriaModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modal de ver detalle
function AbrirModalVerDetalle(){

    // muestra el modal de ver detalle
    const modalElement = document.getElementById('productoDetalleModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()
}

// funcion para abrir el modal de editar
function AbrirModalEditar(){

    // muestra el modal de editar
    const modalElement = document.getElementById('productoModalModificar');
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

    // cierra el modal de agregar producto
    const modalElement = document.getElementById('productoModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modales de tipo clientes
function CerrarModalAgregarCategoria(){

    // cierra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('categoriaModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de ver detalle 
function CerrarModalVerDetalle(){

    // cierra el modal de ver detalle 
    const modalElement = document.getElementById('productoDetalleModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar
function CerrarModalEditar(){

    // cierra el modal de editar
    const modalElement = document.getElementById('productoModalModificar');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);