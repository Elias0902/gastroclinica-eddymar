// var global para el driver del tour de pagos
let ObjDriver = null;

// funcion para cachear el tour de pagos
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_pago_visto');

    // Si NO lo ha visto, iniciamos el tour automáticamente
    // (sólo si existe el botón de reportes, que no se muestra para el rol Usuario)
    if (!tourVisto && document.getElementById('tour-btn-reportes')) {
        iniciarTour();
    }

}

// funcion para iniciar el tour de pagos
function iniciarTour() {

    // Si aún no se ha configurado el driver, lo inicializamos
    if (!ObjDriver) {
        tour();
    }

    // Iniciamos la navegación del tour
    ObjDriver.drive();

    // Guardamos en el localStorage que el usuario YA vio el tour
    localStorage.setItem('tour_pago_visto', 'true');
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

            // verificamos el nro de paso actual para abrir o cerrar el modal correspondiente
            if (pasoActual === 2) {

                // Abrir el modal de reportes
                AbrirModalReporte();
            }
            if (pasoActual === 3) {

                // Abrir el modal de estadisticas
                AbrirModalEstadisticas();
            }
            if (pasoActual === 5) {

                // Cerrar los modales de reportes y estadisticas
                CerrarModalEstadisticas();
                CerrarModalReporte();
            }
            if (pasoActual === 7) {

                // Abrir el modal de registro de pago
                AbrirModalAgregar();
            }
            if (pasoActual === 8) {

                // Cerrar el modal de registro y abrir el de detalle
                CerrarModalAgregar();
                AbrirModalVerDetalle();
            }
            if (pasoActual === 9) {

                // Cerrar el modal de detalle
                CerrarModalVerDetalle();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestión de Pagos',
                    description: 'En este módulo podrás gestionar todos los pagos realizados por tus clientes y los dirigidos a tus proveedores. Podrás consultar el listado de pagos, filtrarlos por tipo, ver sus detalles completos y registrar nuevos pagos.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-reportes',
                popover: {
                    title: 'Reportes de Pagos',
                    description: 'Aquí puedes generar reportes detallados sobre tus pagos, consultar estadísticas y exportar la información en PDF.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#ReporteModal',
                popover: {
                    title: 'Modal de Reportes de Pagos',
                    description: 'Este es el modal para generar reportes de pagos en PDF y ver las métricas estadísticas del módulo.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#modalEstadisticasModulo',
                popover: {
                    title: 'Modal de Estadísticas de Pagos',
                    description: 'Aquí puedes ver las estadísticas de tus pagos en gráficos y métricas visuales.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnExportarPDF',
                popover: {
                    title: 'Exportar Reporte a PDF',
                    description: 'Aquí puedes exportar el reporte de pagos a un archivo PDF para su posterior impresión o compartición.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#filtrosPagos',
                popover: {
                    title: 'Filtros por Tipo de Pago',
                    description: 'Aquí puedes filtrar el listado de pagos entre Clientes y Proveedores para consultar los registros que necesites.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#tablaClientes',
                popover: {
                    title: 'Listado de Pagos Registrados',
                    description: 'Aquí se muestra el listado de todos los pagos registrados con su información, incluyendo pedido, cliente, monto, método, referencia, concepto, fecha y estado.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#pagoModal',
                popover: {
                    title: 'Modal de Registro de Pago',
                    description: 'Este es el modal para registrar un nuevo pago, donde puedes ingresar el cliente, el pedido, el monto, el método de pago, la fecha, la referencia y las observaciones.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#PagoProveedorModal',
                popover: {
                    title: 'Modal de Detalle de Pago',
                    description: 'Este es el modal para ver el detalle completo de un pago, incluyendo el monto, el método, la referencia, los datos de auditoría y el comprobante de soporte.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de pagos.',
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

// funcion para abrir el modal de estadisticas
function AbrirModalEstadisticas(){

    // muestra el modal de estadisticas
    const modalElement = document.getElementById('modalEstadisticasModulo');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modal de registro de pago
function AbrirModalAgregar(){

    // muestra el modal de registro de pago
    const modalElement = document.getElementById('pagoModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modal de detalle de pago
function AbrirModalVerDetalle(){

    // muestra el modal de detalle de pago
    const modalElement = document.getElementById('PagoProveedorModal');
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

// funcion para cerrar el modal de estadisticas
function CerrarModalEstadisticas(){

    // cierra el modal de estadisticas
    const modalElement = document.getElementById('modalEstadisticasModulo');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de registro de pago
function CerrarModalAgregar(){

    // cierra el modal de registro de pago
    const modalElement = document.getElementById('pagoModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de detalle de pago
function CerrarModalVerDetalle(){

    // cierra el modal de detalle de pago
    const modalElement = document.getElementById('PagoProveedorModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se llama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);