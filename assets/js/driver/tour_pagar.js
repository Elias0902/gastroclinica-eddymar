// var global para el driver del tour de cuentas por pagar
let ObjDriver = null;

// funcion para cachear el tour de cuentas por pagar
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_pagar_visto');

    // Si NO lo ha visto, iniciamos el tour automáticamente
    if (!tourVisto) {
        iniciarTour();
    }

}

// funcion para iniciar el tour de cuentas por pagar
function iniciarTour() {

    // Si aún no se ha configurado el driver, lo inicializamos
    if (!ObjDriver) {
        tour();
    }

    // Iniciamos la navegación del tour
    ObjDriver.drive();

    // Guardamos en el localStorage que el usuario YA vio el tour
    localStorage.setItem('tour_pagar_visto', 'true');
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
            if (pasoActual === 6) {

                // Abrir el modal de registro de pago
                AbrirModalAgregar();
            }
            if (pasoActual === 7) {

                // Cerrar el modal de registro de pago
                CerrarModalAgregar();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestión de Cuentas por Pagar',
                    description: 'En este módulo podrás gestionar las deudas pendientes con tus proveedores. Podrás consultar el listado de cuentas por pagar, ver su monto, saldo, fechas de emisión y vencimiento, así como registrar los pagos correspondientes.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-reportes',
                popover: {
                    title: 'Reportes de Cuentas por Pagar',
                    description: 'Aquí puedes generar reportes detallados sobre tus cuentas por pagar, consultar estadísticas y exportar la información en PDF.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#ReporteModal',
                popover: {
                    title: 'Modal de Reportes de Cuentas por Pagar',
                    description: 'Este es el modal para generar reportes de cuentas por pagar en PDF y ver las métricas estadísticas del módulo.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#modalEstadisticasModulo',
                popover: {
                    title: 'Modal de Estadísticas de Cuentas por Pagar',
                    description: 'Aquí puedes ver las estadísticas de tus cuentas por pagar en gráficos y métricas visuales.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnExportarPDF',
                popover: {
                    title: 'Exportar Reporte a PDF',
                    description: 'Aquí puedes exportar el reporte de cuentas por pagar a un archivo PDF para su posterior impresión o compartición.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Cuentas por Pagar',
                    description: 'Aquí se muestra el listado de todas las cuentas por pagar con su información, incluyendo el proveedor, monto, saldo pendiente, fecha de emisión, fecha de vencimiento y estado.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#PagoModal',
                popover: {
                    title: 'Modal de Registro de Pago',
                    description: 'Este es el modal para registrar un pago a una cuenta por pagar, donde puedes ingresar el monto, la fecha, el número de referencia, el concepto, el método de pago y el comprobante.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de cuentas por pagar.',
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
    const modalElement = document.getElementById('PagoModal');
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
    const modalElement = document.getElementById('PagoModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se llama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);