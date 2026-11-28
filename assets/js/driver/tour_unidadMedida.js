// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_unidadMedida_visto');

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
    localStorage.setItem('tour_unidadMedida_visto', 'true');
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
                AbrirModalEditar();
            }
            if (pasoActual === 12) {

                // cerrar el modal de reportes de clientes
                CerrarModalEditar();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Unidades de Medidas',
                    description: 'En este módulo podrás gestionar toda la información de tus unidades de medidas, incluyendo su nombre, descripción y otros detalles. Además, podrás agregar nuevas unidades de medidas, editar la información existente y eliminar unidades de medidas que ya no necesites.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-reportes',
                popover: {
                    title: 'Reportes de Unidades de medidas',
                    description: 'Aquí puedes generar reportes detallados sobre tus unidades de medidas, incluyendo información de historial de materia prima y cualquier otra información relevante que hayas registrado.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#ReporteModal',
                popover: {
                    title: 'Modal de Reportes de Unidades de Medida',
                    description: 'Este es el modal para generar reportes de unidades de medida en PDF y ver metricas estadisticas, filtrar según necesites y exportarlos .',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#VerReporteGrafico',
                popover: {
                    title: 'Reporte Gráfico de Unidades de Medidas',
                    description: 'Aquí puedes ver un reporte gráfico de las undades de medida, mostrando información estadística visual.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#modalEstadisticasModulo',
                popover: {
                    title: 'Modal de Estadísticas de Unidades de Medidas',
                    description: 'Este es el modal para ver las estadísticas de unidades de medida en gráficos y métricas visuales.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnExportarPDF',
                popover: {
                    title: 'Exportar Reporte a PDF',
                    description: 'Aquí puedes exportar el reporte de unidades de medida a un archivo PDF para su posterior impresión o compartición.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#generarPDFBtn',
                popover: {
                    title: 'Generar PDF',
                    description: 'Aquí puedes generar un archivo PDF con el reporte de unidades de medida.',
                    side: 'bottom',
                    align: 'start'
                }   
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Unidade de Medida',
                    description: 'Aquí puedes registrar una nueva unidad de medida ingresando su información básica.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#unidadMedidaModal',
                popover: {
                    title: 'Modal de Registro de Unidad de Medida',
                    description: 'Este es el modal para registrar una nueva unudad de medida, donde puedes ingresar su nombre, descripción y otros detalles.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Unidades de Medidas',
                    description: 'Aquí se muestra un listado de todas las unidades de medeidas registradas con toda su información, con opciones para editar o eliminar cada unidad de medida.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Unidades de Medida',
                    description: 'Aquí puedes realizar acciones sobre cada unidad de medida, como ver detalles, editar información o eliminar la unidad de medida.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#unidadMedidaModalModificar',
                popover: {
                    title: 'Modal de Edición de Unidad de medida',
                    description: 'Este es el modal para editar la información de una unidad de medida existente, donde puedes actualizar su nombre, descripción y otros detalles.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de unidade de medida.',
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
    const modalElement = document.getElementById('unidadMedidaModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modal de editar
function AbrirModalEditar(){

    // muestra el modal de editar
    const modalElement = document.getElementById('unidadMedidaModalModificar');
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
    const modalElement = document.getElementById('unidadMedidaModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar
function CerrarModalEditar(){

    // cierra el modal de editar
    const modalElement = document.getElementById('unidadMedidaModalModificar');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);