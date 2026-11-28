// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){
    const tourVisto = localStorage.getItem('tour_manualUsuario_visto');
    if (!tourVisto) {
        iniciarTour();
    }
}

// funcion para iniciar el tour de clientes
function iniciarTour() {
    if (!ObjDriver) {
        tour();
    }
    ObjDriver.drive();
    localStorage.setItem('tour_manualUsuario_visto', 'true');
}

// funcion para el tour
function tour(){
    const { driver } = window.driver.js;

    ObjDriver = driver({
        showProgress: true,
        animate: true,
        nextBtnText: 'Siguiente',
        prevBtnText: 'Anterior',
        doneBtnText: 'Finalizar',

        steps: [
            {
                popover: {
                    title: 'Manual de Usuario Interactivo',
                    description: 'Bienvenido al nuevo centro operativo y documental del sistema Galletas Naty\'s.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#manualTabs',
                popover: {
                    title: 'Dos Modos de Consulta',
                    description: 'Alterna entre la Guía Interactiva por Roles/Procesos (paso a paso) y el Documento Oficial Formal (con salto a los 9 capítulos).',
                    side: 'bottom',
                    align: 'center'
                }
            },
            {
                element: '#scenarioSearchInput',
                popover: {
                    title: 'Buscador de Procesos en Tiempo Real',
                    description: 'Escribe lo que deseas realizar (ej. "factura", "lote de galletas", "inventario") para encontrar la ruta operativa inmediata.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#roleFilterGroup',
                popover: {
                    title: 'Filtro por Rol de Trabajo',
                    description: 'Filtra los escenarios según tu área operativa: Ventas, Producción, Logística o Administración.',
                    side: 'bottom',
                    align: 'center'
                }
            },
            {
                element: '#BtnDescargarPDF',
                popover: {
                    title: 'Descargas Oficiales',
                    description: 'Descarga en cualquier momento la versión oficial completa en formato PDF o Word editable.',
                    side: 'bottom',
                    align: 'end'
                }
            }
        ]
    });
}

document.addEventListener('DOMContentLoaded', CacheTour);
