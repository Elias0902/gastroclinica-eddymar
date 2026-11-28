// var global para el driver del tour de camiones
let ObjDriver = null;

// funcion para cachear el tour de camiones
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_camion_visto');

    // Si NO lo ha visto, iniciamos el tour automáticamente
    if (!tourVisto) {
        iniciarTour();
    }

}

// funcion para iniciar el tour de camiones
function iniciarTour() {

    // Si aún no se ha configurado el driver, lo inicializamos
    if (!ObjDriver) {
        tour();
    }

    // Iniciamos la navegación del tour
    ObjDriver.drive();

    // Guardamos en el localStorage que el usuario YA vio el tour
    localStorage.setItem('tour_camion_visto', 'true');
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

                // Abrir el modal de agregar camion
                AbrirModalAgregar();
            }
            if (pasoActual === 3) {

                // cerrar el modal de agregar camion
                CerrarModalAgregar();

            }
            if (pasoActual === 5) {

                // abrir el modal de editar camion
                AbrirModalEditar();
            }
            if (pasoActual === 6) {

                // cerrar el modal de editar camion
                CerrarModalEditar();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Camiones',
                    description: 'En este módulo podrás gestionar la flota de camiones de la empresa, incluyendo su placa, modelo, capacidad de peso y capacidad de cajas. Además, podrás agregar nuevos camiones, editar la información existente y eliminar camiones que ya no necesites.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Camión',
                    description: 'Aquí puedes registrar un nuevo camión ingresando su placa, modelo/marca, capacidad de peso (kg) y capacidad de cajas.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#camionModal',
                popover: {
                    title: 'Modal de Registro de Camiones',
                    description: 'Este es el modal para registrar un nuevo camión, donde puedes ingresar su placa, modelo, capacidades y estado inicial.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Camiones',
                    description: 'Aquí se muestra un listado de todos los camiones registrados con toda su información, con opciones para editar o eliminar cada camión.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de camiones',
                    description: 'Aquí puedes realizar acciones sobre cada camión, como editar su información o eliminar el camión.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#camionModalModificar',
                popover: {
                    title: 'Modal de Edición de Camión',
                    description: 'Este es el modal para editar la información de un camión existente, donde puedes actualizar su placa, modelo, capacidades y estado.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de camiones.',
                    side: 'bottom',
                    align: 'start'
                }
            }
        ]
    })

}


// funcion para abrir el modal de agregar camion
function AbrirModalAgregar(){

    // muestra el modal de agregar
    const modalElement = document.getElementById('camionModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modal de editar camion
function AbrirModalEditar(){

    // muestra el modal de editar
    const modalElement = document.getElementById('camionModalModificar');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}



// funcion para cerrar el modal de agregar camion
function CerrarModalAgregar(){

    // cierra el modal de agregar camion
    const modalElement = document.getElementById('camionModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar camion
function CerrarModalEditar(){

    // cierra el modal de editar camion
    const modalElement = document.getElementById('camionModalModificar');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se llama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);