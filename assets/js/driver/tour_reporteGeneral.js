// var global para el driver del tour de clientes
let ObjDriver = null;

// funcion para cachear el tour de clientes
function CacheTour(){

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_reporteGeneral_visto');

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
    localStorage.setItem('tour_reporteGeneral_visto', 'true');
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


        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Generador de Reportes Generales PDF',
                    description: 'En este módulo podrás gestionar todos los reportes generales en PDF.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#acordion',
                popover: {
                    title: 'Reporte General',
                    description: 'Aquí puedes generar reportes PDF detallados sobre tu negocio, incluyendo información de contacto, historial de compras y cualquier otra información relevante que hayas registrado.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#generarPDFBtn',
                popover: {
                    title: 'Generar PDF',
                    description: 'Aquí puedes generar un archivo PDF con el reporte de tu negocio.',
                    side: 'bottom',
                    align: 'start'
                }   
            },
            {
                element: '#exportacionRapida',
                popover: {
                    title: 'Exportación Rápida',
                    description: 'Aquí puedes exportar reportes en formatos rápidos en otros como Excel.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#BtnExportacion',
                popover: {
                    title: 'Boton de Exportación en otros documentos',
                    description: 'Aquí puedes exportar reportes en formatos rápidos en otros como Excel de tu negocio.',
                    side: 'center',
                    align: 'start'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: 'Ayuda / Recorrido guiado',
                    description: 'Aquí puedes acceder a la ayuda y al recorrido guiado para aprender a utilizar el módulo de clientes.',
                    side: 'bottom',
                    align: 'start'
                }
            }
        ]
    })

}

// se lama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);