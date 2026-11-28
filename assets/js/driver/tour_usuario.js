// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_usuarios_visto');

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
    localStorage.setItem('tour_usuarios_visto', 'true');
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
            if (pasoActual === 10) {

                // cerrar el modal de reportes de clientes
                CerrarModalAgregar();

                // Abrir el modal de agregar cliente
                AbrirModalAgregarRol();
            }
            if (pasoActual === 11) {

                // cerrar el modal de reportes de clientes
                CerrarModalAgregarRol();
            }
            if (pasoActual === 13) {

                // abrir el modal de reportes de clientes
                AbrirModalVerDetalle();
            }
            if (pasoActual === 14) {
                
                // cerrar el modal de reportes de clientes
                CerrarModalVerDetalle();

                // abrir el modal de reportes de clientes
                AbrirModalEditar();
            }
            if (pasoActual === 15) {

                // cerrar el modal de reportes de clientes
                CerrarModalEditar();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Usuarios',
                    description: 'En este módulo podrás gestionar toda la información de tus usuarios, incluyendo su nombre, correo electrónico, rol y estado. Además, podrás agregar nuevos usuarios, editar la información existente y eliminar usuarios que ya no necesites.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-reportes',
                popover: {
                    title: 'Reportes de Usuarios',
                    description: 'Aquí puedes generar reportes detallados sobre tus usuarios, incluyendo información de contacto, historial de actividades y cualquier otra información relevante que hayas registrado.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#ReporteModal',
                popover: {
                    title: 'Modal de Reportes de Usuarios',
                    description: 'Este es el modal para generar reportes de usuarios en PDF y ver metricas estadisticas, filtrar según necesites y exportarlos .',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#VerReporteGrafico',
                popover: {
                    title: 'Reporte Gráfico de Usuarios',
                    description: 'Aquí puedes ver un reporte gráfico de los usuarios, mostrando información estadística visual.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#modalEstadisticasModulo',
                popover: {
                    title: 'Modal de Estadísticas de Usuarios',
                    description: 'Este es el modal para ver las estadísticas de usuarios en gráficos y métricas visuales.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnExportarPDF',
                popover: {
                    title: 'Exportar Reporte a PDF',
                    description: 'Aquí puedes exportar el reporte de usuarios a un archivo PDF para su posterior impresión o compartición.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#generarPDFBtn',
                popover: {
                    title: 'Generar PDF',
                    description: 'Aquí puedes generar un archivo PDF con el reporte de usuarios.',
                    side: 'bottom',
                    align: 'start'
                }   
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Usuario',
                    description: 'Aquí puedes registrar un nuevo usuario ingresando su información básica.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#usuarioModal',
                popover: {
                    title: 'Modal de Registro de Usuario',
                    description: 'Este es el modal para registrar un nuevo usuario, donde puedes ingresar su nombre, correo electrónico, contraseña y otros detalles.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#btnCrearRol',
                popover: {
                    title: 'Crear Rol de Usuario',
                    description: 'Aquí puedes crear un nuevo rol de usuario para asignar permisos y responsabilidades.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#rolModal',
                popover: {
                    title: 'Modal de Rol de Usuario',
                    description: 'Este es el modal para crear un nuevo rol de usuario, donde puedes ingresar el nombre y la descripción.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Usuarios',
                    description: 'Aquí se muestra un listado de todos los usuarios registrados con toda su información, con opciones para editar o eliminar cada usuario.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Usuario',
                    description: 'Aquí puedes realizar acciones sobre cada usuario, como ver detalles, editar información o eliminar el usuario.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#usuarioDetalleModal',
                popover: {
                    title: 'Modal de Detalle de Usuario',
                    description: 'Este es el modal para ver los detalles de un usuario específico, donde puedes consultar su información completa.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#usuarioModalModificar',
                popover: {
                    title: 'Modal de Edición de Usuario',
                    description: 'Este es el modal para editar la información de un usuario existente, donde puedes actualizar su nombre, correo electrónico, contraseña y otros detalles.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de productos.',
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
    const modalElement = document.getElementById('usuarioModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modales de tipo clientes
function AbrirModalAgregarRol(){

    // muestra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('rolModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modal de ver detalle
function AbrirModalVerDetalle(){

    // muestra el modal de ver detalle
    const modalElement = document.getElementById('usuarioDetalleModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()
}

// funcion para abrir el modal de editar
function AbrirModalEditar(){

    // muestra el modal de editar
    const modalElement = document.getElementById('usuarioModalModificar');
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

    // cierra el modal de agregar usuario
    const modalElement = document.getElementById('usuarioModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modales de tipo clientes
function CerrarModalAgregarRol(){

    // cierra el modal de agregar tipo de cliente
    const modalElement = document.getElementById('rolModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de ver detalle 
function CerrarModalVerDetalle(){

    // cierra el modal de ver detalle 
    const modalElement = document.getElementById('usuarioDetalleModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar
function CerrarModalEditar(){

    // cierra el modal de editar
    const modalElement = document.getElementById('usuarioModalModificar');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);