// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_moneda_visto');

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
    localStorage.setItem('tour_moneda_visto', 'true');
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
                AbrirModalAgregar();
            }
            if (pasoActual === 3) {

                // cerrar el modal de reportes de clientes
                CerrarModalAgregar();

            }
            if (pasoActual === 5) {

                // abrir el modal de reportes de clientes
                AbrirModalEditar();
            }
            if (pasoActual === 6) {

                // cerrar el modal de reportes de clientes
                CerrarModalEditar();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Monedas',
                    description: 'En este módulo podrás gestionar toda la información de tus monedas, incluyendo su nombre, descripción. Además, podrás agregar nuevas monedas, editar la información existente y eliminar monedas que ya no necesites.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Moneda',
                    description: 'Aquí puedes registrar una nueva moneda ingresando su información básica.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#monedaModal',
                popover: {
                    title: 'Modal de Registro de Monedas',
                    description: 'Este es el modal para registrar una nueva moneda, donde puedes ingresar su nombre, descripción y otros detalles.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Monedas',
                    description: 'Aquí se muestra un listado de todas las monedas registradas con toda su información, con opciones para editar o eliminar cada monedas.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de monedas',
                    description: 'Aquí puedes realizar acciones sobre cada moneda, como ver detalles, editar información o eliminar la moneda.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#monedaModalModificar',
                popover: {
                    title: 'Modal de Edición de Moneda',
                    description: 'Este es el modal para editar la información de una moneda existente, donde puedes actualizar su nombre, descripción y otros detalles.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de moneda.',
                    side: 'bottom',
                    align: 'start'
                }
            }
        ]
    })

}


// funcion para abrir el modales de clientes
function AbrirModalAgregar(){

    // muestra el modal de agregar
    const modalElement = document.getElementById('monedaModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modal de editar
function AbrirModalEditar(){

    // muestra el modal de editar
    const modalElement = document.getElementById('monedaModalModificar');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}



// funcion para cerrar el modal de agregar
function CerrarModalAgregar(){

    // cierra el modal de agregar categoria
    const modalElement = document.getElementById('monedaModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar
function CerrarModalEditar(){

    // cierra el modal de editar
    const modalElement = document.getElementById('monedaModalModificar');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);