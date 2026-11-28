// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_notificaciones_visto');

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
    localStorage.setItem('tour_notificaciones_visto', 'true');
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

        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Notificaciones',
                    description: 'En este módulo podrás gestionar todas las notificaciones, incluyendo su visualización, marcado como leídas y eliminación.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-limpiar',
                popover: {
                    title: 'Limpiar Notificaciones',
                    description: 'Aquí puedes limpiar las notificaciones ya leídas, ocultándolas de tu vista.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-todas-vistas',
                popover: {
                    title: 'Marcar Todas como Vistas',
                    description: 'Aquí puedes marcar todas las notificaciones como vistas.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Notificaciones',
                    description: 'Aquí se muestra un listado de todas las notificaciones con toda su información, con opciones para editar o eliminar cada notificación.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Notificaciones',
                    description: 'Aquí puedes realizar acciones sobre cada notificación, como marcarla como vista o ir al sitio de la notificación.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de bitácora.',
                    side: 'bottom',
                    align: 'start'
                }
            }
        ]
    })

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);