// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_reporteEstadistico_visto');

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
    localStorage.setItem('tour_reporteEstadistico_visto', 'true');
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
            if (pasoActual === 3) {

                // Abrir el modal de agregar cliente
                AbrirModalEstadisticas();
            }
            if (pasoActual === 5) {

                // Abrir el modal de agregar cliente
                CerrarModalEstadisticas();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Generador de Reportes Estadisticos',
                    description: 'En este módulo podrás gestionar todos los reportes estadísticos.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tarjeta',
                popover: {
                    title: 'Reporte Estadistico',
                    description: 'Aquí puedes generar reportes esadisticos detallados sobre tu negocio, incluyendo información de contacto, historial de compras y cualquier otra información relevante que hayas registrado.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#VerReporteGrafico',
                popover: {
                    title: 'Reporte Gráfico',
                    description: 'Aquí puedes ver un reporte gráfico de tu negocio, mostrando información estadística visual.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#modalEstadisticasModulo',
                popover: {
                    title: 'Modal de Estadísticas',
                    description: 'Este es el modal para ver las estadísticas en gráficos y métricas visuales.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnExportarPDF',
                popover: {
                    title: 'Boton de Exportación en otros documentos',
                    description: 'Aquí puedes exportar reportes graficos y estadisticos en formatos PDF de tu negocio.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo.',
                    side: 'bottom',
                    align: 'start'
                }
            }
        ]
    })

}

// funcion para abrir modal de estadisticas
function AbrirModalEstadisticas(){

    // muestra el modal de estadisticas
    const modalElement = document.getElementById('modalEstadisticasModulo');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

    }

// funcion para cerrar el modales de estadisticas
function CerrarModalEstadisticas(){

    // cierra el modal de estadisticas
    const modalElement = document.getElementById('modalEstadisticasModulo');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);