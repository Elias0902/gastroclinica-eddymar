// Variable para almacenar el ID de la última notificación mostrada
let ultimaNotificacionId = null;

// Función para obtener la notificación de alerta
function ObtenerNotificacionAlerta() {

    // Realizar la solicitud al servidor para obtener la notificación
    fetch('index.php?url=notificaciones&action=obtener')

        // Convertir la respuesta a JSON
        .then(response => response.json())
        .then(res => {

            // Imprimir en consola para verificar exactamente qué responde el servidor
            //console.log('Respuesta del servidor:', res);

            // Desempaquetar la respuesta PHP en caso de venir dentro de 'data' o ser un Array
            let data = res;

            // Si la respuesta tiene una propiedad 'data', usarla
            if (res && res.data) {

                // Si 'data' es un array, tomar el primer elemento; si no, usarlo tal cual
                data = Array.isArray(res.data) ? res.data[0] : res.data;
            }

            // 1. Validar que la notificación exista y tenga un título
            if (!data || !data.titulo) {

                // Si no hay notificación o no tiene título, no hacer nada
                return;
            }

            // Actualizar ID de la última notificación mostrada
            ultimaNotificacionId = data.id_notificaciones;

            // Validar si contiene un enlace
            const tieneEnlace = Boolean(data.enlace && data.enlace.trim() !== '');

            // Desplegar SweetAlert2
            Swal.fire({
                title: data.titulo,
                text: data.descripcion_notificacion,
                icon: 'warning',
                showConfirmButton: tieneEnlace,
                confirmButtonText: 'Ir al enlace',
                showCancelButton: true,
                cancelButtonText: tieneEnlace ? 'Cerrar' : 'Entendido',
                customClass: {
                    confirmButton: 'btn btn-primary me-2',
                    cancelButton: 'btn btn-secondary'
                },
                buttonsStyling: false
            }).then((result) => {

                // Si el usuario confirma y hay un enlace, marcar como leída y redirigir
                if (result.isConfirmed && tieneEnlace) {

                    // Llamar a la función para marcar como leída y redirigir
                    MarcarComoLeida(data.id_notificaciones, data.enlace);
                    
                }
            });

        })
        .catch(error => {
            
            // Imprimir en consola el error para depuración
            console.error('Error al obtener la notificación:', error);
        })
        .finally(() => {
            // Llamar a la función nuevamente para continuar el ciclo
            ProgramarNotificacionPersistentemente(); 
        });
}

// Función para marcar la notificación como leída y redirigir al enlace
function MarcarComoLeida(id, enlace) {

        // Realizar la solicitud al servidor para marcar la notificación como leída
            fetch('index.php?url=notificaciones&action=marcar_vista', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + id
            })

            // Convertir la respuesta a JSON
            .then(r => r.json())
            .then(data => {
                
                // Validar si la notificación fue marcada como leída correctamente  
                if (data.status) {

                    // Redirigir al enlace si existe
                    window.location.href = enlace;
                } else {

                    // Redirigir al enlace si existe
                    window.location.href = enlace;

                    // Mostrar mensaje de error si no se pudo marcar como leída
                    Swal.fire({ title: 'Error', text: data.msj, icon: 'error' });
                }
            })
            .catch(() => Swal.fire({ title: 'Error', text: 'Error de conexión', icon: 'error' }));
        }

// Función para cargar notificaciones de manera periódica
// Definir el tiempo de intervalo 5 minutos = 300000 ms
const TIEMPO_INTERVALO = 300000; 

function ProgramarNotificacionPersistentemente() {

    // Obtener la hora actual en milisegundos
    const ahora = Date.now();

    // Obtener la hora objetivo de la próxima ejecución desde localStorage
    let proximaEjecucion = localStorage.getItem('proximaNotificacionTime');

    // Si es la primera vez que entra, programamos la hora objetivo en el futuro
    if (!proximaEjecucion) {

        // Calcular la próxima ejecución sumando el intervalo al tiempo actual
        proximaEjecucion = ahora + TIEMPO_INTERVALO;

        // Guardar la hora objetivo en localStorage
        localStorage.setItem('proximaNotificacionTime', proximaEjecucion);

    } else {

        // Convertir la hora objetivo de string a número
        proximaEjecucion = parseInt(proximaEjecucion, 10);
    }

    // Calcular cuánto tiempo falta restando la hora actual de la hora objetivo
    let tiempoRestante = proximaEjecucion - ahora;

    // Si el tiempo ya venció mientras navegaba entre páginas
    if (tiempoRestante <= 0) {

        // Ejecutar inmediatamente
        ObtenerNotificacionAlerta();

        // Calcular la siguiente ejecución
        const nuevoObjetivo = Date.now() + TIEMPO_INTERVALO;

        // Guardar la nueva hora objetivo en localStorage
        localStorage.setItem('proximaNotificacionTime', nuevoObjetivo);

        // Reiniciar el tiempo restante para la siguiente ejecución
        tiempoRestante = TIEMPO_INTERVALO;
    }

    // Esperar SOLO el tiempo restante exacto antes de llamar la función
    setTimeout(() => {
        ObtenerNotificacionAlerta();
        
        // Actualizar la fecha objetivo para la siguiente ronda
        localStorage.setItem('proximaNotificacionTime', Date.now() + TIEMPO_INTERVALO);
        
        // Mantener la ejecución continua
        ProgramarNotificacionPersistentemente();
    }, tiempoRestante);
}

document.addEventListener('DOMContentLoaded', function() {

    // Iniciar la programación de notificaciones persistentes
    ProgramarNotificacionPersistentemente();
});