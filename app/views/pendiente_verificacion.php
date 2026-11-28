<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifica tu correo — Natys</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/penddiente_verificacion.css" type="text/css" rel="stylesheet">
    <?php require_once 'components/links.php'; ?>
</head>
<body>
    <?php require_once 'components/alerts.php'; ?>

    <div class="card">
        <div class="card-header">
            <div class="icon"><i class="fa fa-envelope-open-text"></i></div>
            <h1>¡Revisa tu correo!</h1>
            <p>Te enviamos un enlace de confirmación</p>
        </div>
        <div class="card-body">

            <div class="steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <div class="step-text">Abre tu <strong>bandeja de entrada</strong> (o carpeta de spam).</div>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <div class="step-text">Busca un correo de <strong>Natys</strong> con el asunto <em>"Confirma tu cuenta"</em>.</div>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <div class="step-text">Haz clic en el botón <strong>"Confirmar mi cuenta"</strong> dentro del correo.</div>
                </div>
                <div class="step">
                    <div class="step-num">4</div>
                    <div class="step-text">¡Listo! Serás redirigido automáticamente para <strong>iniciar sesión</strong>.</div>
                </div>
            </div>

            <div class="alert-info">
                <i class="fa fa-info-circle" style="font-size:18px; flex-shrink:0;"></i>
                <span>El enlace es de un solo uso. Si no ves el correo en unos minutos, revisa la carpeta de <strong>spam o correo no deseado</strong>.</span>
            </div>

            <?php
            if (session_status() === PHP_SESSION_NONE) session_start();
            // Persistir el fallback URL: se actualiza si viene uno nuevo, pero no se borra en recargas
            if (!empty($_SESSION['verify_url_fallback'])) {
                $_SESSION['verify_url_persistent'] = $_SESSION['verify_url_fallback'];
                unset($_SESSION['verify_url_fallback']);
            }
            if (!empty($_SESSION['verify_url_persistent'])):
                $fallbackUrl = $_SESSION['verify_url_persistent'];
            ?>
            <div class="smtp-fallback">
                <p><i class="fa fa-exclamation-triangle me-1"></i> SMTP bloqueado — usa este enlace para confirmar tu cuenta:</p>
                <a href="<?php echo htmlspecialchars($fallbackUrl); ?>" class="url">
                    <?php echo htmlspecialchars($fallbackUrl); ?>
                </a>
                <a href="<?php echo htmlspecialchars($fallbackUrl); ?>" class="btn-confirm">
                    <i class="fa fa-check-circle"></i> Confirmar mi cuenta ahora
                </a>
            </div>
            <?php endif; ?>

            <a href="index.php?url=autenticator&action=" class="btn-login">
                <i class="fa fa-sign-in-alt me-2"></i> Ir al inicio de sesión
            </a>

            <hr class="divider">

            <?php
            if (session_status() === PHP_SESSION_NONE) session_start();
            $pending = $_SESSION['pending_verification_email'] ?? '';
            ?>

            <div class="resend-box">
                <p>¿No recibiste el correo?</p>
                <?php if ($pending): ?>
                    <p style="font-size:12px; color:#9ca3af; margin-bottom:10px;">
                        <i class="fa fa-envelope me-1"></i><?php echo htmlspecialchars($pending); ?>
                    </p>
                <?php endif; ?>
                <form id="resendForm" action="index.php?url=autenticator&action=reenviar_verificacion" method="post">
                    <?php if ($pending): ?>
                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($pending); ?>">
                    <?php endif; ?>
                    <button type="submit" class="btn-resend" id="resendBtn">
                        <i class="fa fa-paper-plane" id="resendIcon"></i>
                        <span id="resendText">Reenviar correo</span>
                    </button>
                </form>
                <div id="resend-cooldown"></div>
            </div>

            <br>
            <a href="index.php?url=autenticator&action=register" class="link-secondary">
                ← Volver al registro
            </a>
        </div>
    </div>
<script src="assets/js/sweetalert2.min.js"></script>
<script src="assets/js/validaciones/pendiente_verificacion.js?v=2"></script> 
</body>
</html>
