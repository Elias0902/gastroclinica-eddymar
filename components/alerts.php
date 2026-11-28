<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (isset($_SESSION['message']) && isset($_SESSION['message_type'])) {
    $message      = is_array($_SESSION['message']) ? 'Error en datos' : (string)$_SESSION['message'];
    $message_type = (string)$_SESSION['message_type'];

    $js_message      = addslashes(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
    $js_icon         = $message_type === 'success' ? 'success' : ($message_type === 'warning' ? 'warning' : 'error');
    $js_title        = $message_type === 'success' ? '¡Exitoso!'  : ($message_type === 'warning' ? '¡Atención!' : '¡Error!');
    $btn_color       = $message_type === 'success' ? '#28a745'    : ($message_type === 'warning' ? '#f59e0b'    : '#cc1d1d');

    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            const isDark = document.body.classList.contains('dark-mode')
                        || localStorage.getItem('darkMode') === 'true';
            Swal.fire({
                icon:  '{$js_icon}',
                title: '{$js_title}',
                text:  '{$js_message}',
                toast:              true,
                position:           'top-end',
                confirmButtonText:  'Cerrar',
                confirmButtonColor: '{$btn_color}',
                timer:              6000,
                timerProgressBar:   true,
                backdrop:     false,
                background:   isDark ? '#232a45' : '#ffffff',
                color:        isDark ? '#f0f0f0' : '#1a1b2b',
                customClass: {
                    popup:        isDark ? 'swal-dark' : '',
                    timerProgressBar: 'swal-timer-bar',
                },
            });
        });
    </script>
    <style>
        .swal-dark { border: 1px solid rgba(255,255,255,0.12) !important; box-shadow: 0 10px 40px rgba(0,0,0,0.5) !important; }
        .swal-dark .swal2-title { color: #f0f0f0 !important; }
        .swal-dark .swal2-html-container { color: #cfd3dd !important; }
        .swal-dark .swal2-timer-progress-bar { background: rgba(255,255,255,0.25) !important; }
        .swal2-toast .swal2-title { font-size: 15px !important; }
        .swal2-toast .swal2-html-container { font-size: 13px !important; }
        .swal-timer-bar { background: rgba(255,255,255,0.3) !important; }
        /* Forzar que el container NO tenga fondo oscuro (matar backdrop) */
        body.dark-mode .swal2-container.swal2-backdrop-show,
        body.dark-mode .swal2-container.swal2-backdrop-hide,
        body[data-background-color=\"dark\"] .swal2-container.swal2-backdrop-show,
        body[data-background-color=\"dark\"] .swal2-container.swal2-backdrop-hide {
            background: transparent !important;
        }
    </style>";

    unset($_SESSION['message'], $_SESSION['message_type']);
}
?>
