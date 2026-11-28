// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_respaldo_visto');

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
    localStorage.setItem('tour_respaldo_visto', 'true');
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

                // cierra el modal de agg
                CerrarModalAgregar();
            }
            if (pasoActual === 4) {

                // Abrir el modal de agregar cliente
                AbrirModalRestaurar();
            }
            if (pasoActual === 5) {

                // Abrir el modal de agregar cliente
                CerrarModalRestaurar();
            }
            if (pasoActual === 6) {

                // Abrir el modal de agregar cliente
                AbrirModalAutomatico();
            }
            if (pasoActual === 7) {

                // cerrar el modal de reportes de clientes
                CerrarModalAutomatico();

            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Respaldos',
                    description: 'En este módulo podrás gestionar toda la información de tus respaldos, incluyendo su fecha, descripción, peso y opciones. Además, podrás agregar nuevos respaldos, editar la información existente y eliminar respaldos que ya no necesites.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Respaldo',
                    description: 'Aquí puedes registrar un nuevo respaldo ingresando su información básica.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#modalCrearRespaldo',
                popover: {
                    title: 'Modal de Registro de Respaldo',
                    description: 'Este es el modal para registrar un nuevo Respaldo, donde puedes ingresar su fecha, descripción y formato.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-restaurar',
                popover: {
                    title: 'Restaurar Respaldo',
                    description: 'Aquí puedes restaurar los respaldo que tengas registrados en el sistema .',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#modalRestaurarRespaldo',
                popover: {
                    title: 'Modal de Restaurar respaldo',
                    description: 'Este es el modal para resaturar los respaldos seleccionados en el sistema.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-automatico',
                popover: {
                    title: 'Respaldo Automatico',
                    description: 'Aquí puedes programar los respaldo automatico por fecha o secuencia de tiempo.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#modalAutomatico',
                popover: {
                    title: 'Modal de Respaldo Automatico',
                    description: 'Este es el modal para generar o proframar los respaldos auomatico del sistema.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Respaldo',
                    description: 'Aquí se muestra un listado de todos los respaldos registrados con toda su información, con opciones para descargar.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Respaldo',
                    description: 'Aquí puedes realizar acciones sobre cada respaldo, como descargar.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de respaldos.',
                    side: 'bottom',
                    align: 'start'
                }
            }
        ]
    })

}

// funcion para abrir el modal de reportes
function AbrirModalRestaurar(){

    // muestra el modal de reporte
    const modalElement = document.getElementById('modalRestaurarRespaldo');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir modal de estadisticas
function AbrirModalAutomatico(){

    // muestra el modal de estadisticas
    const modalElement = document.getElementById('modalAutomatico');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

    }

// funcion para abrir el modales de clientes
function AbrirModalAgregar(){

    // muestra el modal de agregar
    const modalElement = document.getElementById('modalCrearRespaldo');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para cerrar el modales de tipo clientes
function CerrarModalAgregar(){

    // cierra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('modalCrearRespaldo');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de ver detalle 
function CerrarModalAutomatico(){

    // cierra el modal de ver detalle 
    const modalElement = document.getElementById('modalAutomatico');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar
function CerrarModalRestaurar(){

    // cierra el modal de editar
    const modalElement = document.getElementById('modalRestaurarRespaldo');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);