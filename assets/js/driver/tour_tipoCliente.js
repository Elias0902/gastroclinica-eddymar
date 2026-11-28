// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_tipoCliente_visto');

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
    localStorage.setItem('tour_tipoCliente_visto', 'true');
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
            if (pasoActual === 9) {

                // cerrar el modal de reportes de clientes
                CerrarModalAgregar();

            }
            if (pasoActual === 11) {

                // abrir el modal de reportes de clientes
                AbrirModalVerDetalles();
            }
            if (pasoActual === 12) {

                AbrirModalEditar();

                // cerrar el modal de reportes de clientes
                CerrarModalVerDetalles();
            }
            if (pasoActual === 13) {

                // cerrar el modal de reportes de clientes
                CerrarModalEditar();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Tipos de Clientes',
                    description: 'En este módulo podrás gestionar toda la información de los tipos de clientes, incluyendo su nombre, descripción y otros detalles. Además, podrás agregar nuevos tipos de clientes, editar la información existente y eliminar tipos de clientes que ya no necesites.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-reportes',
                popover: {
                    title: 'Reportes de Tipos de Clientes',
                    description: 'Aquí puedes generar reportes detallados sobre tus tipos de clientes, incluyendo información de contacto, historial de compras y cualquier otra información relevante que hayas registrado.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#ReporteModal',
                popover: {
                    title: 'Modal de Reportes de Tipos de Clientes',
                    description: 'Este es el modal para generar reportes de tipos de clientes en PDF y ver metricas estadisticas, filtrar según necesites y exportarlos .',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#VerReporteGrafico',
                popover: {
                    title: 'Reporte Gráfico de Tipos de Clientes',
                    description: 'Aquí puedes ver un reporte gráfico de los tipos de clientes, mostrando información estadística visual.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#modalEstadisticasModulo',
                popover: {
                    title: 'Modal de Estadísticas de Tipos de Clientes',
                    description: 'Este es el modal para ver las estadísticas de tipos de clientes en gráficos y métricas visuales.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnExportarPDF',
                popover: {
                    title: 'Exportar Reporte a PDF',
                    description: 'Aquí puedes exportar el reporte de tipos de clientes a un archivo PDF para su posterior impresión o compartición.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#generarPDFBtn',
                popover: {
                    title: 'Generar PDF',
                    description: 'Aquí puedes generar un archivo PDF con el reporte de tipos de clientes.',
                    side: 'bottom',
                    align: 'start'
                }   
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Tipo de Cliente',
                    description: 'Aquí puedes registrar un nuevo tipo de cliente ingresando su información básica.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#tipoClienteModal',
                popover: {
                    title: 'Modal de Registro de Tipo de Cliente',
                    description: 'Este es el modal para registrar un nuevo tipo de cliente  , donde puedes ingresar su nombre, descripción y otros detalles.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Tipos de Clientes',
                    description: 'Aquí se muestra un listado de todos los tipos de clientes registrados con toda su información, con opciones para editar o eliminar cada tipo de cliente.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Tipo de Cliente',
                    description: 'Aquí puedes realizar acciones sobre cada tipo de cliente, como ver detalles, editar información o eliminar el tipo de cliente.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#tipoClienteDetalleModal',
                popover: {
                    title: 'Modal de Ver Detalles de Tipo de Cliente',
                    description: 'Este es el modal para ver los detalles de un tipo de cliente existente, donde puedes visualizar su nombre, descripción y otros detalles.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tipoClienteModalModificar',
                popover: {
                    title: 'Modal de Edición de Tipo de Cliente',
                    description: 'Este es el modal para editar la información de un tipo de cliente existente, donde puedes actualizar su nombre, descripción y otros detalles.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de tipos de clientes.',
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
    const modalElement = document.getElementById('tipoClienteModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

function AbrirModalVerDetalles(){

    // muestra el modal de agregar
    const modalElement = document.getElementById('tipoClienteDetalleModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modal de editar
function AbrirModalEditar(){

    // muestra el modal de editar
    const modalElement = document.getElementById('tipoClienteModalModificar');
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

    // cierra el modal de agregar categoria
    const modalElement = document.getElementById('tipoClienteModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

function CerrarModalVerDetalles(){

    // cierra el modal de ver detalles
    const modalElement = document.getElementById('tipoClienteDetalleModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar
function CerrarModalEditar(){

    // cierra el modal de editar
    const modalElement = document.getElementById('tipoClienteModalModificar');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);