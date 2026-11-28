// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_modulos_visto');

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
    localStorage.setItem('tour_modulos_visto', 'true');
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

                // cerrar el modal de reportes de clientes
                AbrirModalVerDetalle();
            }
            if (pasoActual === 6) {

                // cerrar el modal de reportes de clientes
                CerrarModalVerDetalle();

                // abrir el modal de reportes de clientes
                AbrirModalEditar();
            }
            if (pasoActual === 7) {

                // cerrar el modal de reportes de clientes
                CerrarModalEditar();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Modulos',
                    description: 'En este módulo podrás gestionar toda la información de tus módulos, incluyendo su nombre, descripción, precio y categoría. Además, podrás agregar nuevos módulos, editar la información existente y eliminar módulos que ya no necesites.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Modulo',
                    description: 'Aquí puedes registrar un nuevo módulo ingresando su información básica.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#moduloModal',
                popover: {
                    title: 'Modal de Registro de Modulo',
                    description: 'Este es el modal para registrar un nuevo módulo, donde puedes ingresar su nombre, descripción, enlace y tipo.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Modulos',
                    description: 'Aquí se muestra un listado de todos los módulos registrados con toda su información, con opciones para editar o eliminar cada módulo.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Modulo',
                    description: 'Aquí puedes realizar acciones sobre cada módulo, como ver detalles, editar información o eliminar el módulo.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#moduloDetalleModal',
                popover: {
                    title: 'Modal de Detalle de Modulo',
                    description: 'Este es el modal para ver los detalles de un módulo específico, donde puedes consultar su información completa.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#moduloModalModificar',
                popover: {
                    title: 'Modal de Edición de Modulo',
                    description: 'Este es el modal para editar la información de un módulo existente, donde puedes actualizar su nombre, descripción, enlace y tipo.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de modulos.',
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
    const modalElement = document.getElementById('moduloModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}
// funcion para abrir el modal de ver detalle
function AbrirModalVerDetalle(){

    // muestra el modal de ver detalle
    const modalElement = document.getElementById('moduloDetalleModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()
}

// funcion para abrir el modal de editar
function AbrirModalEditar(){

    // muestra el modal de editar
    const modalElement = document.getElementById('moduloModalModificar');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para cerrar el modal de agregar
function CerrarModalAgregar(){

    // cierra el modal de agregar producto
    const modalElement = document.getElementById('moduloModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de ver detalle 
function CerrarModalVerDetalle(){

    // cierra el modal de ver detalle 
    const modalElement = document.getElementById('moduloDetalleModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar
function CerrarModalEditar(){

    // cierra el modal de editar
    const modalElement = document.getElementById('moduloModalModificar');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);