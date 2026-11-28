// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_produccion_visto');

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
    localStorage.setItem('tour_produccion_visto', 'true');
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
                AbrirModalAgregarProducto();
            }
            if (pasoActual === 11) {

                // Abrir el modal de agregar cliente
                AbrirModalAgregar();
            }

            if (pasoActual === 12) {

                 // Abrir el modal de agregar cliente
                AbrirModalAgregarCategoria();
            }
            if (pasoActual === 13) {

                 // Abrir el modal de agregar cliente
                CerrarModalAgregarProducto();
                CerrarModalAgregarCategoria();
            }
            if (pasoActual === 14) {

                // abrir el modal de reportes de clientes
                AbrirModalAgregarMateriaPrima();
            }
            if (pasoActual === 16) {

                // abrir el modal de reportes de clientes
                AbrirModalAgregarUnidadMedida();

            }
            if (pasoActual === 17) {

                // cerrar el modal de reportes de clientes
                CerrarModalAgregarUnidadMedida();
            }
            if (pasoActual === 18) {

                AbrirModalAgregarProveedor();
            }
            if (pasoActual === 19) {

                // cerrar el modal de reportes de clientes
                CerrarModalAgregarProveedor();
                CerrarModalAgregarMateriaPrima();
                CerrarModalAgregar();
            }
            if (pasoActual === 21) {

                // cerrar el modal de reportes de clientes
                AbrirModalEditar();
            }
            if (pasoActual === 22) {

                // cerrar el modal de reportes de clientes
                CerrarModalEditar();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Produccion',
                    description: 'En este módulo podrás gestionar toda la información de tus producciones terminados, incluyendo su nombre, stock, su proveedor y código. Además, podrás agregar nuevos productos terminados, editar la información existente y eliminar producciones que ya no necesites y gestionar sus diferentes estados.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-reportes',
                popover: {
                    title: 'Reportes de Producciones',
                    description: 'Aquí puedes generar reportes detallados sobre tus producciones terminadas, incluyendo información de stock, historial de registros y cualquier otra información relevante que hayas registrado.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#ReporteModal',
                popover: {
                    title: 'Modal de Reportes de Producciones',
                    description: 'Este es el modal para generar reportes de producciones en PDF y ver metricas estadisticas, filtrar según necesites y exportarlos .',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#VerReporteGrafico',
                popover: {
                    title: 'Reporte Gráfico de Producciones',
                    description: 'Aquí puedes ver un reporte gráfico de las producciones, mostrando información estadística visual.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#modalEstadisticasModulo',
                popover: {
                    title: 'Modal de Estadísticas de Producciones',
                    description: 'Este es el modal para ver las estadísticas de producciones en gráficos y métricas visuales.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnExportarPDF',
                popover: {
                    title: 'Exportar Reporte a PDF',
                    description: 'Aquí puedes exportar el reporte de producciones a un archivo PDF para su posterior impresión o compartición.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#generarPDFBtn',
                popover: {
                    title: 'Generar PDF',
                    description: 'Aquí puedes generar un archivo PDF con el reporte de producciones.',
                    side: 'bottom',
                    align: 'start'
                }   
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Nueva Producción',
                    description: 'Aquí puedes registrar una nueva producción ingresando su información básica.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#produccionModal',
                popover: {
                    title: 'Modal de Registro de Producción',
                    description: 'Este es el modal para registrar una nueva producción, donde puedes ingresar su nombre, stock inicial, proveedor y código.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearProducto',
                popover: {
                    title: 'Crear Producto',
                    description: 'Aquí puedes crear un nuevo producto para clasificar tus producciones según sus características o necesidades.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#productoModal',
                popover: {
                    title: 'Modal de Producto',
                    description: 'Este es el modal para crear un nuevo producto, donde puedes ingresar su nombre, descripción y otras características.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearCategoria',
                popover: {
                    title: 'Crear Categoría',
                    description: 'Aquí puedes crear una nueva categoría para organizar tus productos según sus características o necesidades.',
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
                element: '#btnCrearMateriaPrima',
                popover: {
                    title: 'Crear Materia Prima',
                    description: 'Aquí puedes crear una nueva materia prima para utilizar en tus producciones.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#materiaPrimaModal',
                popover: {
                    title: 'Modal de Materia Prima',
                    description: 'Este es el modal para crear una nueva materia prima, donde puedes ingresar su nombre, descripción y otras características.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearUnidadMedida',
                popover: {
                    title: 'Crear Unidad de Medida',
                    description: 'Aquí puedes crear una nueva unidad de medida para utilizar en tus producciones.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#unidadMedidaModal',
                popover: {
                    title: 'Modal de Unidad de Medida',
                    description: 'Este es el modal para crear una nueva unidad de medida, donde puedes ingresar su nombre y descripción.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearProveedor',
                popover: {
                    title: 'Crear Proveedor',
                    description: 'Aquí puedes crear un nuevo proveedor para gestionar tus compras y relaciones comerciales.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#proveedorModal',
                popover: {
                    title: 'Modal de Proveedor',
                    description: 'Este es el modal para crear un nuevo proveedor, donde puedes ingresar su nombre, descripción y otras características.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Producciones',
                    description: 'Aquí se muestra un listado de todas las producciones registradas con toda su información, con opciones para editar o eliminar cada registro.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Producción',
                    description: 'Aquí puedes realizar acciones sobre cada producción, como ver detalles, editar información o eliminar el registro.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#produccionModalModificar',
                popover: {
                    title: 'Modal de Edición de Producción',
                    description: 'Este es el modal para editar la información de una producción existente, donde puedes actualizar su nombre, stock, su proveedor y código.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de materias primas.',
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
    const modalElement = document.getElementById('produccionModal');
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

function AbrirModalAgregarMateriaPrima(){

    // muestra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('materiaPrimaModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modales de tipo clientes
function AbrirModalAgregarUnidadMedida(){

    // muestra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('unidadMedidaModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

function AbrirModalAgregarProveedor(){

    // muestra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('proveedorModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modal de editar
function AbrirModalEditar(){

    // muestra el modal de editar
    const modalElement = document.getElementById('produccionModalModificar');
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
    const modalElement = document.getElementById('produccionModal');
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

function CerrarModalAgregarMateriaPrima(){

    // cierra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('materiaPrimaModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modales de tipo clientes
function CerrarModalAgregarUnidadMedida(){

    // cierra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('unidadMedidaModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modales de tipo clientes
function CerrarModalAgregarProveedor(){

    // cierra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('proveedorModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar
function CerrarModalEditar(){

    // cierra el modal de editar
    const modalElement = document.getElementById('produccionModalModificar');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);