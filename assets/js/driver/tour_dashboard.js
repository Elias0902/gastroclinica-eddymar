// var global para el driver del tour del dashboard
let ObjDriver = null;

// funcion para cachear el tour del dashboard
function CacheTour() {

    // Leemos si ya existe la marca en localStorage
    const tourVisto = localStorage.getItem('tour_dashboard_visto');

    // Si NO lo ha visto, iniciamos el tour automáticamente
    if (!tourVisto) {
        iniciarTour();
    }
}

// funcion para iniciar el tour del dashboard
function iniciarTour() {

    // Verifica que la librería driver.js esté disponible
    if (!window.driver || !window.driver.js) {
        console.warn('driver.js aún no está disponible para el tour del dashboard');
        return;
    }

    // Si aún no se ha configurado el driver, lo inicializamos
    if (!ObjDriver) {
        tour();
    }

    // Iniciamos la navegación del tour
    ObjDriver.drive();

    // Guardamos en el localStorage que el usuario YA vio el tour
    localStorage.setItem('tour_dashboard_visto', 'true');
}

// funcion para configurar el tour
function tour() {

    // se obtiene el objeto driver de la ventana principal
    const { driver } = window.driver.js;

    // creamos el driver
    ObjDriver = driver({

        // configuracion general
        showProgress: true,
        animate: true,
        allowClose: true,
        nextBtnText: 'Siguiente',
        prevBtnText: 'Anterior',
        doneBtnText: 'Finalizar',
        progressText: 'Paso {{current}} de {{total}}',

        // configuracion de los pasos
        steps: [
            {
                popover: {
                    title: 'Bienvenido al Dashboard',
                    description: 'Este es el panel principal de Naty\'s. Desde aquí tienes una visión general del negocio en tiempo real: clientes, usuarios, ventas, pedidos y más. Te mostramos cada sección.',
                    side: 'center',
                    align: 'center'
                }
            },
            {
                element: '#tour-tarjetas-stats',
                popover: {
                    title: 'Indicadores principales',
                    description: 'Cuatro tarjetas con los totales clave y su tendencia real comparada con el mes anterior (verde sube, rojo baja). Haz clic en cualquier tarjeta para ir directamente a su módulo.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#tour-grafico',
                popover: {
                    title: 'Evolución mensual',
                    description: 'Gráfico con la evolución de los pedidos mes a mes durante el año. Se adapta automáticamente al modo claro u oscuro.',
                    side: 'bottom',
                    align: 'center'
                }
            },
            {
                element: '#tour-online',
                popover: {
                    title: 'Usuarios y actividad',
                    description: 'Resumen de usuarios registrados por rol. La hora de "Actualizado" te indica cuándo se refrescaron los datos por última vez (se actualiza solo cada 30 segundos).',
                    side: 'left',
                    align: 'start'
                }
            },
            {
                element: '#tour-cards',
                popover: {
                    title: 'Resúmenes rápidos',
                    description: 'Categorías de clientes, la galleta más vendida, los roles del sistema y las ventas por categoría. Cada uno tiene su botón de "Reporte".',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#tour-mapa',
                popover: {
                    title: 'Pedidos por dirección',
                    description: 'Las direcciones de entrega más frecuentes con su ubicación en el mapa de Barquisimeto. Útil para identificar las zonas con más demanda.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#tour-nuevos-clientes',
                popover: {
                    title: 'Nuevos clientes',
                    description: 'Los últimos clientes registrados en el sistema. El primero aparece marcado como NUEVO.',
                    side: 'top',
                    align: 'start'
                }
            },
            {
                element: '#tour-transacciones',
                popover: {
                    title: 'Historial de transacciones',
                    description: 'Los pagos más recientes con su fecha, monto y estado. Pulsa "Ver todas" para el detalle completo.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#tour-btn-exportar',
                popover: {
                    title: 'Exportar reporte',
                    description: 'Genera un reporte en PDF con todos los indicadores del dashboard y conclusiones automáticas, listo para imprimir o compartir.',
                    side: 'bottom',
                    align: 'end'
                }
            },
            {
                element: '#tour-btn-ayuda',
                popover: {
                    title: '¿Necesitas ayuda de nuevo?',
                    description: 'Puedes volver a ver este recorrido en cualquier momento pulsando este botón de ayuda. ¡Listo para empezar!',
                    side: 'bottom',
                    align: 'end'
                }
            }
        ]
    });
}

// se llama la funcion de cache automaticamente al cargar la pagina
document.addEventListener('DOMContentLoaded', CacheTour);
