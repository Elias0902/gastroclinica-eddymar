<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña — Natys</title>
    <link href="assets/css/recuperar.css" type="text/css" rel="stylesheet">
    <?php
    require_once 'components/links.php';
    require_once 'components/alerts.php';
    ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="top-controls">
    <div class="theme-toggle" id="themeToggle">
        <i class="fa fa-sun" style="font-size:14px;color:#f59e0b;"></i>
        <div class="sw"><div class="sl"></div></div>
        <i class="fa fa-moon" style="font-size:14px;color:#6b7280;"></i>
    </div>
</div>

<div class="container">
    <div class="left-panel">
        <button class="back-btn" onclick="window.location.href='index.php?url=autenticator&action='">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Volver al inicio de sesión
        </button>
        <div class="form-wrapper">
        <form action="index.php?url=autenticator&action=recuperar_usuario" method="post" onsubmit="return formulario_validaciones_recuperar()">
            <div class="step-view active" id="step1">
                <h1>Recuperar contraseña</h1>
                <p class="subtitle">Ingresa tu correo y te enviaremos un código de verificación.</p>
                <div class="form-group">
                    <label>Correo Electrónico</label>
                    <div class="input-group">
                        <i class="fa fa-envelope input-icon-left" style="top:50%;transform:translateY(-50%);"></i>
                        <input type="email" class="form-control" name='email' id="email" placeholder="tu@correo.com" autocomplete="email" oninput="email_validacion()">
                        <span id="icono-validacionEmail" class="input-icon-right"></span>
                    </div>
                    <span id="errorEmail" class="error-messege"></span>
                </div>
                <button class="submit-btn" id="btn_enviar">
                    <i class="fa fa-paper-plane me-2"></i>Enviar código
                </button>
                <div class="bottom-text">
                    ¿Ya tienes cuenta? <a href="index.php?url=autenticator&action=" class="link-red">Inicia sesión</a>
                </div>
            </div>
        </form>
        </div>
    </div>
    <div class="right-panel">
        <div class="system-info">
            <h3>🏢 La Larense C.A. (Natys)</h3>
            <p>Sistema de Gestión de Pedidos, Créditos y Compras.</p>
        </div>
        <div class="illustration-container">
            <img src="assets/img/gastroclinica/logo.png" alt="Natys" style="max-width:100%;opacity:.9;">
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/sweetalert2.min.js"></script>
<script src="assets/js/validaciones/recuperar.js?v=2"></script> 

<?php require_once 'components/scripts.php'; ?>
</body>
</html>
