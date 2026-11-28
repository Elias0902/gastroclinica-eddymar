// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_tasa_visto');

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
    localStorage.setItem('tour_tasa_visto', 'true');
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
            if (pasoActual === 4) {

                // Abrir el modal de agregar cliente
                AbrirModalAgregarMoneda();
            }
            if (pasoActual === 5) {

                // Abrir el modal de agregar cliente
                CerrarModalAgregarMoneda();
                CerrarModalAgregar();
            }
            if (pasoActual === 7) {

                // abrir el modal de reportes de clientes
                AbrirModalEditar();
            }
            if (pasoActual === 8) {

                // cerrar el modal de reportes de clientes
                CerrarModalEditar();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Tasa',
                    description: 'En este módulo podrás gestionar toda la información de las tasas, incluyendo su nombre, monto, moneda y otros detalles. Además, podrás agregar nuevas tasas, editar la información existente y eliminar tasas que ya no necesites.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Tasa',
                    description: 'Aquí puedes registrar una nueva tasa ingresando su información básica.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#tasaModal',
                popover: {
                    title: 'Modal de Registro de Tasa',
                    description: 'Este es el modal para registrar una nueva tasa, donde puedes ingresar su nombre, monto, moneda y otros detalles.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearMoneda',
                popover: {
                    title: 'Crear Moneda',
                    description: 'Aquí puedes crear una nueva moneda para usar en las tasas.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#monedaModal',
                popover: {
                    title: 'Modal de Creación de Moneda',
                    description: 'Este es el modal para crear una nueva moneda, donde puedes ingresar su nombre y código.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Tasas',
                    description: 'Aquí se muestra un listado de todas las tasas registradas con toda su información, con opciones para editar o eliminar cada tasa.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Tasa',
                    description: 'Aquí puedes realizar acciones sobre cada tasa, como ver detalles, editar información o eliminar la tasa.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#tasaModalModificar',
                popover: {
                    title: 'Modal de Edición de Tasa',
                    description: 'Este es el modal para editar la información de una tasa existente, donde puedes actualizar su nombre, monto, moneda y otros detalles.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de tasas.',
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
    const modalElement = document.getElementById('tasaModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modales de tipo clientes
function AbrirModalAgregarMoneda(){

    // muestra el modal de agregar moneda
    const modalElement = document.getElementById('monedaModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modal de editar
function AbrirModalEditar(){

    // muestra el modal de editar
    const modalElement = document.getElementById('tasaModalModificar');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para cerrar el modal de agregar
function CerrarModalAgregar(){

    // cierra el modal de agregar cliente
    const modalElement = document.getElementById('tasaModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modales de tipo clientes
function CerrarModalAgregarMoneda(){

    // cierra el modal de agregar moneda
    const modalElement = document.getElementById('monedaModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar
function CerrarModalEditar(){

    // cierra el modal de editar
    const modalElement = document.getElementById('tasaModalModificar');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);