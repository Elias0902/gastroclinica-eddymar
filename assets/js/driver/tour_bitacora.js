// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_bitacora_visto');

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
    localStorage.setItem('tour_bitacora_visto', 'true');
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
            if (pasoActual === 4) {

                // Abrir el modal de agregar cliente
                AbrirModalVerDetalle();
            }
            if (pasoActual === 5) {

                // Abrir el modal de agregar cliente
                CerrarModalVerDetalle();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Bitácora',
                    description: 'En este módulo podrás gestionar toda la información de la bitácora, incluyendo registros de actividades, fechas y descripciones. Además, podrás agregar nuevos registros, editar la información existente y eliminar registros que ya no necesites.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-actualizar',
                popover: {
                    title: 'Actualizar Bitácora',
                    description: 'Aquí puedes actualizar la información de la bitácora, incluyendo registros de actividades, fechas y descripciones.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Bitácora',
                    description: 'Aquí se muestra un listado de todos los registros de la bitácora con toda su información, con opciones para editar o eliminar cada registro.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Bitácora',
                    description: 'Aquí puedes realizar acciones sobre cada registro de la bitácora, como ver detalles, editar información o eliminar el registro.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#bitacoraModal',
                popover: {
                    title: 'Modal de Detalle de Bitácora',
                    description: 'Este es el modal para ver los detalles de un registro de la bitácora específico, donde puedes consultar su información completa.',
                    side: 'center',
                    align: 'start'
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

// funcion para abrir el modal de reportes
function AbrirModalVerDetalle(){

    // muestra el modal de ver detalle
    const modalElement = document.getElementById('bitacoraModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()
}

// funcion para cerrar el modal de ver detalle 
function CerrarModalVerDetalle(){

    // cierra el modal de ver detalle 
    const modalElement = document.getElementById('bitacoraModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);