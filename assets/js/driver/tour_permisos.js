// var global para el driver del tour de roles y permisos
let ObjDriver = null;

// funcion para cachear el tour de roles y permisos
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_permisos_visto');

    // Si NO lo ha visto, iniciamos el tour automáticamente
    if (!tourVisto) {
        iniciarTour();
    }

}

// funcion para iniciar el tour de roles y permisos
function iniciarTour() {

    // Si aún no se ha configurado el driver, lo inicializamos
    if (!ObjDriver) {
        tour();
    }

    // Iniciamos la navegación del tour
    ObjDriver.drive();

    // Guardamos en el localStorage que el usuario YA vio el tour
    localStorage.setItem('tour_permisos_visto', 'true');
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

                // Abrir el modal de agregar rol
                AbrirModalAgregar();
            }
            if (pasoActual === 3) {

                // cerrar el modal de agregar rol
                CerrarModalAgregar();
            }
            if (pasoActual === 5) {

                // Abrir el modal de editar rol
                AbrirModalEditar();
            }
            if (pasoActual === 6) {

                // cerrar el modal de editar rol
                CerrarModalEditar();
            }
            if (pasoActual === 11) {

                // Abrir el modal de registrar permiso
                AbrirModalPermiso();
            }
            if (pasoActual === 12) {

                // cerrar el modal de registrar permiso
                CerrarModalPermiso();
            }
        },

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Gestion de Roles y Permisos',
                    description: 'En este módulo podrás gestionar los roles del sistema y sus permisos de acceso, incluyendo el nombre, la descripción y la asignación de permisos por módulo. Además, podrás registrar nuevos roles, editar la información existente, eliminar roles que ya no necesites, configurar permisos especiales por usuario y administrar el catálogo de permisos (CRUD y especiales).',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-registrar',
                popover: {
                    title: 'Registrar Rol',
                    description: 'Aquí puedes registrar un nuevo rol ingresando su nombre y descripción para luego asignarle los permisos correspondientes.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#rolModal',
                popover: {
                    title: 'Modal de Registro de Rol',
                    description: 'Este es el modal para registrar un nuevo rol, donde puedes ingresar el nombre y la descripción del rol.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#add-row',
                popover: {
                    title: 'Listado de Roles',
                    description: 'Aquí se muestra un listado de todos los roles registrados con toda su información, con opciones para ver detalles, editar o eliminar cada rol.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#acciones',
                popover: {
                    title: 'Acciones de Rol',
                    description: 'Aquí puedes realizar acciones sobre cada rol, como ver detalles, editar información o eliminar el rol.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#rolModalModificar',
                popover: {
                    title: 'Modal de Edición de Rol',
                    description: 'Este es el modal para editar la información de un rol existente, donde puedes actualizar su nombre y descripción.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#rolSelectPermisos',
                popover: {
                    title: 'Matriz de Permisos por Rol',
                    description: 'Aquí puedes seleccionar un rol para visualizar y modificar los permisos que tiene asignados en la matriz CRUD.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#tbodyPermisos',
                popover: {
                    title: 'Matriz de Permisos (CRUD)',
                    description: 'Esta es la matriz de permisos que muestra, por cada módulo, los permisos configurados. Las columnas se generan automáticamente con los permisos de tipo CRUD del catálogo, por lo que cualquier permiso CRUD que registres aparecerá aquí también. Los permisos tipo Especial no se muestran en esta matriz. Puedes activar o desactivar cada permiso haciendo clic sobre él.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#usuarioSelectPermisos',
                popover: {
                    title: 'Permisos Especiales por Usuario',
                    description: 'Aquí puedes seleccionar un usuario específico para gestionar sus permisos especiales de forma individual.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#permisosEspecialesContainer',
                popover: {
                    title: 'Permisos Especiales del Usuario',
                    description: 'Aquí se muestran los permisos especiales asignados al usuario seleccionado, permitiendo configurar accesos individuales por módulo.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#tour-btn-registrar-permiso',
                popover: {
                    title: 'Registrar Permiso',
                    description: 'Aquí puedes registrar un nuevo permiso (por ejemplo Exportar, Imprimir, Anular). Se debe indicar el tipo: CRUD (aparecerá en la matriz de permisos por rol) o Especial (aparecerá en los permisos especiales por usuario).',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#permisoModal',
                popover: {
                    title: 'Modal de Registro de Permiso',
                    description: 'Ingresa el nombre del nuevo permiso y selecciona su tipo: CRUD o Especial. Al registrarlo, se agregará automáticamente al catálogo de permisos del sistema.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tablaPermisos',
                popover: {
                    title: 'Gestión de Permisos',
                    description: 'Aquí puedes ver todos los permisos del sistema con sus acciones para editar o eliminar. Los permisos asignados a accesos o usuarios no se pueden eliminar.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de roles y permisos.',
                    side: 'bottom',
                    align: 'start'
                }
            }
        ]
    })

}

// funcion para abrir el modal de agregar rol
function AbrirModalAgregar(){

    // muestra el modal de agregar rol
    const modalElement = document.getElementById('rolModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para abrir el modal de editar rol
function AbrirModalEditar(){

    // muestra el modal de editar rol
    const modalElement = document.getElementById('rolModalModificar');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para cerrar el modal de agregar rol
function CerrarModalAgregar(){

    // cierra el modal de agregar rol
    const modalElement = document.getElementById('rolModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para cerrar el modal de editar rol
function CerrarModalEditar(){

    // cierra el modal de editar rol
    const modalElement = document.getElementById('rolModalModificar');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// funcion para abrir el modal de registrar permiso
function AbrirModalPermiso(){

    // muestra el modal de registrar permiso
    const modalElement = document.getElementById('permisoModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show()

}

// funcion para cerrar el modal de registrar permiso
function CerrarModalPermiso(){

    // cierra el modal de registrar permiso
    const modalElement = document.getElementById('permisoModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) modal.hide();

}

// se llama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);