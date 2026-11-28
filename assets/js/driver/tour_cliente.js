// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_clientes_visto');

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
    localStorage.setItem('tour_clientes_visto', 'true');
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
                AbrirModalAgregarTipoCliente();
            }
            if (pasoActual === 11) {

                // cerrar el modal de reportes de clientes
                CerrarModalAgregarTipoCliente();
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
                    title: 'Gestion de Clientes',
                    description: 'En este módulo podrás gestionar toda la información de tus clientes, incluyendo su nombre, correo electrónico, número de teléfono y dirección. Además, podrás agregar nuevos clientes, editar la información existente y eliminar clientes que ya no necesites y gestionar sus diferentes estados.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-reportes',
                popover: {
                    title: 'Reportes de Clientes',
                    description: 'Aquí puedes generar reportes detallados sobre tus clientes, incluyendo información de contacto, historial de compras y cualquier otra información relevante que hayas registrado.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#ReporteModal',
                popover: {
                    title: 'Modal de Reportes de Clientes',
                    description: 'Este es el modal para generar reportes de clientes en PDF y ver metricas estadisticas, filtrar según necesites y exportarlos .',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#VerReporteGrafico',
                popover: {
                    title: 'Reporte Gráfico de Clientes',
                    description: 'Aquí puedes ver un reporte gráfico de los clientes, mostrando información estadística visual.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#modalEstadisticasModulo',
                popover: {
                    title: 'Modal de Estadísticas de Clientes',
                    description: 'Este es el modal para ver las estadísticas de clientes en gráficos y métricas visuales.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnExportarPDF',
                popover: {
                    title: 'Exportar Reporte a PDF',
                    description: 'Aquí puedes exportar el reporte de clientes a un archivo PDF para su posterior impresión o compartición.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#generarPDFBtn',
                popover: {
                    title: 'Generar PDF',
                    description: 'Aquí puedes generar un archivo PDF con el reporte de clientes.',
                    side: 'bottom',
                    align: 'start'
                }   
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Cliente',
                    description: 'Aquí puedes registrar un nuevo cliente ingresando su información básica.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#clienteModal',
                popover: {
                    title: 'Modal de Registro de Cliente',
                    description: 'Este es el modal para registrar un nuevo cliente, donde puedes ingresar su nombre, correo electrónico, número de teléfono y dirección.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearTipoCliente',
                popover: {
                    title: 'Crear Tipo de Cliente',
                    description: 'Aquí puedes crear un nuevo tipo de cliente para clasificar a tus clientes según sus características o necesidades.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#tipoClienteModal',
                popover: {
                    title: 'Modal de Tipo de Cliente',
                    description: 'Este es el modal para crear un nuevo tipo de cliente, colocas un nombre y los dias de credito.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#filtrosClientes',
                popover: {
                    title: 'Filtro de Clientes',
                    description: 'Aquí puedes filtrar los clientes según diferentes criterios o estados, como Activos, Pendientes o Anulados.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Clientes',
                    description: 'Aquí se muestra un listado de todos los clientes registrados con toda su información, con opciones para editar o eliminar cada cliente.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Cliente',
                    description: 'Aquí puedes realizar acciones sobre cada cliente, como ver detalles, editar información o eliminar el cliente.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#clienteDetalleModal',
                popover: {
                    title: 'Modal de Detalle de Cliente',
                    description: 'Este es el modal para ver los detalles de un cliente específico, donde puedes consultar su información completa.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#clienteModalModificar',
                popover: {
                    title: 'Modal de Edición de Cliente',
                    description: 'Este es el modal para editar la información de un cliente existente, donde puedes actualizar su nombre, correo electrónico, número de teléfono y dirección.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de clientes.',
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

// funcion para abrir el modal de ver detalle
function AbrirModalVerDetalle(){

    // muestra el modal de ver detalle
    const modalElement = document.getElementById('clienteDetalleModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()
}

// funcion para abrir el modal de editar
function AbrirModalEditar(){

    // muestra el modal de editar
    const modalElement = document.getElementById('clienteModalModificar');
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

// funcion para cerrar el modal de ver detalle 
function CerrarModalVerDetalle(){

    // cierra el modal de ver detalle 
    const modalElement = document.getElementById('clienteDetalleModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar
function CerrarModalEditar(){

    // cierra el modal de editar
    const modalElement = document.getElementById('clienteModalModificar');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);