<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer contraseña — Natys</title>
    <link href="assets/css/verificar.css" type="text/css" rel="stylesheet">
    <?php
    require_once 'components/links.php';
    require_once 'components/alerts.php';
    $token = htmlspecialchars($_GET['token'] ?? '');
    $id = htmlspecialchars($_GET['id'] ?? '');
    ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="theme-toggle" id="themeToggle">
    <i class="fa fa-sun" style="font-size:14px;color:#f59e0b;"></i>
    <div class="sw"><div class="sl"></div></div>
    <i class="fa fa-moon" style="font-size:14px;color:#6b7280;"></i>
</div>

<div class="card">
    <div class="card-header">
        <div class="icon"><i class="fa fa-key"></i></div>
        <h1>Restablece tu contraseña</h1>
        <p>Ingresa el código que recibiste en tu correo<br>y elige una nueva contraseña.</p>
    </div>

    <div class="card-body">

        <div class="token-box" style="display:none;" aria-hidden="true">
            <i class="fa fa-fingerprint"></i>
            <div>
                <label>Token de seguridad</label>
                <div class="token-val"><?= $token ?></div>
            </div>
        </div>

        <div class="info-box">
            <i class="fa fa-info-circle" style="font-size:16px;flex-shrink:0;"></i>
            <span>Revisa tu correo. Encontrarás el código en el mensaje de recuperación.</span>
        </div>

        <form action="index.php?url=autenticator&action=cambiar" method="post" onsubmit="return validateForm()">
            <!-- Token oculto enviado con el formulario -->
            <input type="hidden" name="token" value="<?= $token ?>">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id); ?>">

            <div class="form-group">
                <label>Código de verificación</label>
                <div class="input-wrap">
                    <i style="margin-right: 2.5rem;" class="fa fa-hashtag left"></i>
                    <input style="padding-left: 2.5rem;" type="text" name="codigo" id="codigo" class="form-control"
                           placeholder="Ej: aB3xKn8z" maxlength="12" required
                           autocomplete="one-time-code" oninput="codigo_valido()">
                </div>
                <span id="icono-validacionCodigo" class="input-icon"></span>
                <span id="errorCodigo" class="error-messege"></span>
            </div>

            <div class="form-group">
                <label>Nueva contraseña</label>
                <div class="input-wrap">
                    <i class="fa fa-lock left"></i>
                    <input style="padding-left: 2.5rem;" type="password" name="password" id="password" class="form-control"
                           placeholder="Ej: Natys1." required oninput="password_validacion()">
                    <button type="button" class="toggle-pw" onclick="togglePw('password',this)">
                        <i style="margin-right: 1rem;"  class="fa fa-eye"></i>
                    </button>
                </div>
                <span id="icono-validacionPassword" class="input-icon"></span>
                <span id="errorPassword" class="error-messege"></span>
                <p class="pw-hint">Mín. 6 chars, 1 mayúscula y 1 punto. Ej: <em>Natys1.</em></p>
            </div>

            <div class="form-group">
                <label>Confirmar contraseña</label>
                <div class="input-wrap">
                    <i class="fa fa-lock left"></i>
                    <input style="padding-left: 2.5rem;" type="password" name="password2" id="password2" class="form-control"
                           placeholder="Repite la contraseña" required oninput="password_validacion2()">
                    <button type="button" class="toggle-pw" onclick="togglePw('password2',this)">
                        <i style="margin-right: 1rem;" class="fa fa-eye"></i>
                    </button>
                </div>
                <span id="icono-validacionPassword2" class="input-icon"></span>
                <span id="errorPassword2" class="error-messege"></span>
            </div>

            <button type="submit" style="width: 100%; flex: 1; padding: 10px; border: none; border-radius: 8px; background: linear-gradient(135deg, #cc1d1d, #a81717); color: white; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                <i class="fa fa-check me-2"></i> Cambiar contraseña
            </button>
        </form>

        <div class="link-center">
            <a href="index.php?url=autenticator">Iniciar sesión</a>
        </div>
    </div>
</div>
<script src="assets/js/sweetalert2.min.js"></script>
<script src="assets/js/validaciones/verificar.js?v=2"></script> 

<?php require_once 'components/scripts.php'; ?>
</body>
</html>
