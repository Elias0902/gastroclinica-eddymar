<?php
/**
 * Configuración de Timeout de Inactividad
 * Maneja el temporizador de inactividad para usuarios logueados.
 * Tiempo por defecto: 5 minutos (300 segundos).
 */

/**
 * Obtiene el código JavaScript del temporizador de inactividad.
 *
 * @param int $inactivitySeconds Tiempo total en segundos antes del logout (por defecto 300).
 * @param int $warningSeconds    Tiempo en segundos antes de mostrar advertencia (por defecto 285).
 * @return string Código HTML con el script.
 */
function getInactivityTimerScript($inactivitySeconds = 300, $warningSeconds = 295) {
    $inactivityMs = $inactivitySeconds * 1000;
    $warningMs   = $warningSeconds * 1000;
    
    // Usar la ruta base actual del navegador para evitar errores de rutas relativas
    $logoutUrl   = 'index.php?url=autenticator&action=cerrar&motivo=inactividad';

    ob_start();
    ?>
    <script>
    (function() {
        const INACTIVITY_MS = <?php echo (int)$inactivityMs; ?>;
        const WARNING_MS   = <?php echo (int)$warningMs; ?>;
        const LOGOUT_URL   = '<?php echo $logoutUrl; ?>';

        let inactivityTimer = null;
        let warningTimer = null;
        let isWarningShown = false;

        // Función para cerrar la sesión en el servidor y redirigir
        function logoutDueToInactivity() {
            // 1. Enviar petición AJAX al servidor para DESTRUIR la sesión inmediatamente
            fetch(LOGOUT_URL, { method: 'GET', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .finally(() => {
                    // 2. Obtener la ruta base absoluta de la aplicación
                    const basePath = window.location.pathname; // Ej: /mi_proyecto/index.php
                    const redirectDestination = basePath + '?url=autenticator&msg=inactividad';

                    // 3. Mostrar la alerta SweetAlert2
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Sesión expirada',
                            text: 'Ha sido deslogueado por inactividad.',
                            icon: 'info',
                            confirmButtonText: 'Ir al Login',
                            confirmButtonColor: '#cc1d1d',
                            customClass: { popup: 'swal-inactividad' },
                            allowOutsideClick: false,
                            allowEscapeKey: false
                        }).then(() => {
                            // Redirigir limpiamente
                            window.location.href = redirectDestination;
                        });
                    } else {
                        window.location.href = redirectDestination;
                    }
                });
        }

        // Mostrar advertencia de inactividad
        function showInactivityWarning() {
            if (isWarningShown) return;
            isWarningShown = true;

            if (inactivityTimer) clearTimeout(inactivityTimer);

            if (typeof Swal === 'undefined') {
                const msg = '⚠️ ¡Inactividad detectada!\n\nSe cerrará la sesión por seguridad.';
                alert(msg);
                logoutDueToInactivity();
                return;
            }

            Swal.fire({
                title: '¡Inactividad detectada!',
                text: 'Se cerrará la sesión en 5 segundos por inactividad. ¿Desea continuar?',
                icon: 'warning',
                timer: 5000,
                timerProgressBar: true,
                showConfirmButton: true,
                confirmButtonText: 'Sí, continuar',
                confirmButtonColor: '#cc1d1d',
                customClass: { popup: 'swal-inactividad' },
                showCancelButton: false,
                allowOutsideClick: false
            }).then((result) => {
                if (result.dismiss === Swal.DismissReason.timer) {
                    // Tiempo agotado -> Destruir sesión y redirigir
                    logoutDueToInactivity();
                } else if (result.isConfirmed) {
                    // Usuario presiona "Continuar"
                    isWarningShown = false;
                    resetInactivityTimer();
                }
            });
        }

        // Reiniciar temporizadores
        function resetInactivityTimer() {
            // SI LA ADVERTENCIA YA ESTÁ EN PANTALLA, IGNORAR EVENTOS DE MOVIMIENTO
            if (isWarningShown) return;

            if (inactivityTimer) clearTimeout(inactivityTimer);
            if (warningTimer) clearTimeout(warningTimer);

            warningTimer = setTimeout(() => {
                showInactivityWarning();
            }, WARNING_MS);

            inactivityTimer = setTimeout(() => {
                logoutDueToInactivity();
            }, INACTIVITY_MS);
        }

        // Registrar eventos de actividad del usuario
        const activityEvents = ['click', 'keydown', 'scroll', 'touchstart', 'mousedown'];
        activityEvents.forEach(event => {
            document.addEventListener(event, resetInactivityTimer);
        });

        // Iniciar temporizador
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', resetInactivityTimer);
        } else {
            resetInactivityTimer();
        }
    })();
    </script>
    <?php
    return ob_get_clean();
}

/**
 * Imprime el script de temporizador solo si el usuario está logueado.
 * Opcionalmente puede recibir tiempos personalizados.
 */
function printInactivityTimerScript($inactivitySeconds = 300, $warningSeconds = 295) {
    if (isset($_SESSION['s_usuario'])) {
        echo getInactivityTimerScript($inactivitySeconds, $warningSeconds);
    }
}
?>