<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dra. Eddymar Pérez Martos | Gastroclínica</title>
    <link href="assets/css/login.css" type="text/css" rel="stylesheet">
    <style>
    /* ── Notificación flotante Google ── */
    #google-notify-card {
        position: fixed;
        top: 20px;
        right: -360px;
        width: 320px;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 8px 32px rgba(0,0,0,.22), 0 2px 8px rgba(0,0,0,.10);
        z-index: 99999;
        transition: right .35s cubic-bezier(.4,0,.2,1);
        overflow: hidden;
        font-family: 'Inter', 'Google Sans', sans-serif;
    }
    #google-notify-card.show { right: 20px; }
    .gnc-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px 10px;
        border-bottom: 1px solid #f0f0f0;
    }
    .gnc-header-left { display: flex; align-items: center; gap: 10px; }
    .gnc-header-left svg { flex-shrink: 0; }
    .gnc-header-title { font-size: 13px; font-weight: 600; color: #202124; }
    .gnc-header-sub   { font-size: 11px; color: #5f6368; margin-top: 1px; }
    .gnc-close {
        background: none; border: none; cursor: pointer;
        color: #5f6368; font-size: 18px; padding: 0 2px; line-height: 1;
    }
    .gnc-close:hover { color: #202124; }
    .gnc-body {
        padding: 18px 16px;
    }
    /* estados */
    .gnc-state { display: none; flex-direction: column; align-items: center; gap: 10px; text-align: center; }
    .gnc-spinner {
        width: 36px; height: 36px;
        border: 3px solid #e8eaed;
        border-top-color: #4285F4;
        border-radius: 50%;
        animation: gnc-spin .8s linear infinite;
    }
    @keyframes gnc-spin { to { transform: rotate(360deg); } }
    .gnc-state-text { font-size: 13px; color: #5f6368; }
    .gnc-state-title { font-size: 15px; font-weight: 600; color: #202124; }
    .gnc-check { font-size: 36px; color: #34a853; }
    .gnc-warn  { font-size: 36px; color: #ea4335; }
    .gnc-btn {
        width: 100%; padding: 9px;
        border: 1.5px solid #dadce0; border-radius: 8px;
        background: #fff; color: #3c4043;
        font-size: 13px; font-weight: 500; cursor: pointer;
        transition: background .15s;
    }
    .gnc-btn:hover { background: #f8f9fa; }
    .gnc-btn-blue {
        background: #4285F4; border-color: #4285F4; color: #fff;
    }
    .gnc-btn-blue:hover { background: #3b78e7; }
    </style>
    <?php
    require_once 'components/links.php';
    require_once 'components/alerts.php';
    ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php
    require_once 'config/config.php';
    ?>
    <style>
        .dev-toggle {
            display: inline-flex; align-items: center; justify-content: center;
            width: 34px; height: 34px; border-radius: 50%; border: 1px solid #ddd;
            background: transparent; color: #888; cursor: pointer; transition: all .2s;
            font-size: 15px; text-decoration: none;
        }
        .dev-toggle:hover { border-color: #cc1d1d; color: #cc1d1d; }
        .dev-toggle.active { background: #cc1d1d; color: #fff; border-color: #cc1d1d; }
        body.dark-mode .dev-toggle { border-color: #555; color: #999; }
        body.dark-mode .dev-toggle:hover { border-color: #ff6b6b; color: #ff6b6b; }
        body.dark-mode .dev-toggle.active { background: #cc1d1d; color: #fff; border-color: #cc1d1d; }

        /* ── Captcha simple ── */
        .simple-captcha {
            margin-bottom: 14px;
        }
        .captcha-label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            user-select: none;
            padding: 8px 12px;
            border: 1.5px solid var(--border, #d1d5db);
            border-radius: 8px;
            background: var(--bg-input, #fff);
            transition: border-color .2s, background .2s;
        }
        .captcha-label:hover {
            border-color: #4285F4;
        }
        .captcha-label input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        .captcha-checkmark {
            width: 22px;
            height: 22px;
            border: 2px solid var(--border, #d1d5db);
            border-radius: 4px;
            position: relative;
            flex-shrink: 0;
            transition: all .2s;
        }
        .captcha-label input:checked + .captcha-checkmark {
            background: #4285F4;
            border-color: #4285F4;
        }
        .captcha-label input:checked + .captcha-checkmark::after {
            content: '';
            position: absolute;
            left: 6px;
            top: 2px;
            width: 6px;
            height: 11px;
            border: solid #fff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }
        .captcha-text {
            font-size: 13px;
            color: var(--text, #333);
            font-weight: 500;
        }
        body.dark-mode .captcha-label {
            border-color: #555;
            background: #2b2d31;
        }
        body.dark-mode .captcha-text {
            color: #e0e0e0;
        }
        body.dark-mode .captcha-checkmark {
            border-color: #777;
        }
        .captcha-error {
            border-color: #dc3545 !important;
        }

        /* ── Captcha matemático ── */
        .math-captcha {
            margin-bottom: 14px;
        }
        .math-captcha-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border: 1.5px solid var(--border, #d1d5db);
            border-radius: 8px;
            background: var(--bg-input, #fff);
            transition: border-color .2s, background .2s;
        }
        .math-captcha-op {
            font-size: 15px;
            font-weight: 600;
            color: var(--text, #333);
            white-space: nowrap;
        }
        .math-captcha-input {
            flex: 1;
            min-width: 0;
            width: 100%;
            height: 36px;
            padding: 0 10px;
            border: 1px solid var(--border, #d1d5db);
            border-radius: 6px;
            background: var(--bg-input, #fff);
            color: var(--text, #333);
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .math-captcha-input:focus {
            border-color: var(--red, #cc1d1d);
            box-shadow: 0 0 0 3px rgba(204, 29, 29, .1);
        }
        .math-captcha-refresh {
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 6px;
            background: var(--bg-tabs, #f4f6f9);
            color: var(--gray, #6b7280);
            font-size: 14px;
            cursor: pointer;
            transition: all .2s;
        }
        .math-captcha-refresh:hover {
            background: var(--red, #cc1d1d);
            color: #fff;
        }
        .math-captcha.captcha-error .math-captcha-box {
            border-color: #dc3545 !important;
            animation: captcha-shake .4s;
        }
        @keyframes captcha-shake {
            0%, 100% { transform: translateX(0); }
            25%      { transform: translateX(-6px); }
            75%      { transform: translateX(6px); }
        }
        body.dark-mode .math-captcha-box {
            border-color: #555;
            background: #2b2d31;
        }
        body.dark-mode .math-captcha-op {
            color: #e0e0e0;
        }
        body.dark-mode .math-captcha-input {
            border-color: #555;
            background: #23252a;
            color: #e0e0e0;
        }
        body.dark-mode .math-captcha-refresh {
            background: #3a3a3a;
            color: #c0c4cc;
        }
    </style>
</head>
<body>

<!-- Controles superiores -->
<div class="top-controls">

    <a href="index.php?url=landing" class="landing-btn" title="Ir al inicio">
        <i class="fa fa-home"></i>
    </a>

    <a href="#" class="landing-btn" title="Idioma" onclick="abrirModalIdioma(); return false;">
        <i class="fa fa-globe"></i>
    </a>

    <button class="theme-toggle-nav" id="themeToggle" onclick="toggleTheme()" title="Modo oscuro/claro">
        <i class="fas fa-moon"></i>
    </button>

</div>

<div class="container login-container">

    <!-- ── Panel izquierdo ── -->
    <div class="left-panel">

        <!-- Logo -->
        <div class="brand">
            <img src="assets/img/gastroclinica/logo.png" onerror="this.style.display='none'" alt="logo">
            <div>
                <div class="brand-name">Dra. Eddymar Pérez Martos</div>
                <div class="brand-sub">Ginecología y Obstetricia</div>
            </div>
        </div>

        <!-- Pestañas -->
        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('login')">Iniciar sesión</button>
            <button class="tab-btn" onclick="showTab('register')">Registrarse</button>
        </div>

        <!-- ════════════════ TAB: LOGIN ════════════════ -->
        <div class="tab-view active" id="tab-login">
            <h2>Bienvenido</h2>
            <p class="subtitle">Ingresa tus credenciales para continuar</p>
            <!-- Herramienta exclusiva de desarrollo local: quitar antes de publicar. -->
            <button type="button" class="dev-quick-login" onclick="quickLoginGastro()"><i class="fa fa-code me-1"></i> Acceso desarrollador local</button>
            <form action="index.php?url=autenticator&action=ingresar" method="post" onsubmit="return false">
                <input type="hidden" name="dev_login" id="dev_login" value="0">
                <div class="form-group">
                    <label>Usuario</label>
                    <div class="input-wrap">
                        <i class="fa fa-user left"></i>
                        <input style="padding-left: 2.5rem;" type="text" name="usernameLogin" id="usernameLogin" class="form-control"
                               placeholder="@tu_usuario" autocomplete="username" oninput="username_validacion_login()" required>
                    </div>
                    <span id="icono-validacionUsernameLogin" class="input-icon"></span>
                    <span id="errorUsernameLogin" class="error-messege"></span>
                </div>

                <div class="form-group">
                    <label>Contraseña</label>
                    <div class="input-wrap">
                        <i class="fa fa-lock left"></i>
                        <input style="padding-left: 2.5rem;"type="password" name="passwordLogin" id="passwordLogin" class="form-control"
                               placeholder="••••••••" autocomplete="current-password" oninput="password_validacion_login()" required>
                        <button type="button" class="toggle-pw" onclick="togglePw('passwordLogin',this)">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                    <span id="icono-validacionPasswordLogin" class="input-icon"></span>
                    <span id="errorPasswordLogin" class="error-messege"></span>
                </div>

                <!-- Captcha del inicio de sesión pausado durante la adaptación clínica. -->
                <button type="button" onclick="enviarLogin()" id="login-submit" class="btn-primary" style="width: 100%; padding: 10px; border: none; border-radius: 8px; color: white; font-size: 13px; font-weight: 600; cursor: pointer;">
                    <i class="fa fa-sign-in-alt me-2"></i> Iniciar sesión
                </button>
            </form>

            <div class="link-row" style="margin-top:12px;">
                <a href="index.php?url=autenticator&action=recuperar">¿Olvidaste tu contraseña?</a>
            </div>

        </div>

        <!-- ════════════════ TAB: REGISTRO ════════════════ -->
        <div class="tab-view" id="tab-register">
            <h2>Crear cuenta</h2>
            <p class="subtitle">Regístrate como cliente para hacer pedidos</p>

            <!-- Indicador de pasos -->
            <div style="display:flex;align-items:center;gap:0;margin-bottom:20px;">
                <div id="step-ind-1" style="display:flex;flex-direction:column;align-items:center;gap:4px;flex:1;">
                    <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#A3185B,#D34F86);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;transition:all .3s;">1</div>
                    <span style="font-size:11px;font-weight:600;color:#A3185B;">Cuenta</span>
                </div>
                <div style="flex:2;height:2px;background:var(--border);margin-bottom:16px;transition:background .3s;" id="step-line"></div>
                <div id="step-ind-2" style="display:flex;flex-direction:column;align-items:center;gap:4px;flex:1;opacity:.45;transition:opacity .3s;">
                    <div style="width:30px;height:30px;border-radius:50%;background:var(--border);color:var(--gray);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;transition:all .3s;" id="step2-num">2</div>
                    <span style="font-size:11px;font-weight:600;color:var(--gray);transition:color .3s;" id="step2-label">Datos</span>
                </div>
            </div>

            <form id="form-register" action="index.php?url=autenticator&action=registrar" method="post"
                  enctype="multipart/form-data" onsubmit="return validarPaso2()">
                <input type="hidden" name="rol" value="3">

                <!-- ═══ PASO 1: Credenciales ═══ -->
                <div id="reg-step-1">
                    <div class="form-group">
                        <div class="alert alert-info" style="font-size:.85rem;padding:.55rem .8rem;margin-bottom:10px;border-color:#b8daff;background:#e9f7ff;color:#31708f;">
                            El usuario se genera automáticamente desde el correo.
                        </div>
                        <label>Usuario</label>
                        <div class="input-wrap">
                            <i class="fa fa-user left"></i>
                            <input style="padding-left:2.5rem;" type="text" name="usernameRegister" id="usernameRegister"
                                   class="form-control" placeholder="@superusuario_24." readonly>
                        </div>
                        <span id="icono-validacionUsernameRegister" class="input-icon"></span>
                        <span id="errorUsernameRegister" class="error-messege"></span>
                    </div>

                    <div class="form-group">
                        <label>Correo electrónico</label>
                        <div class="input-wrap">
                            <i class="fa fa-envelope left"></i>
                            <input style="padding-left:2.5rem;" type="email" name="email" id="email" class="form-control"
                                   placeholder="correo@ejemplo.com" required oninput="generateUsernameFromEmail()">
                        </div>
                        <span id="errorEmail" class="error-messege"></span>
                    </div>

                    <div class="form-group">
                        <label>Contraseña</label>
                        <div class="input-wrap">
                            <i class="fa fa-lock left"></i>
                            <input style="padding-left:2.5rem;" type="password" name="password" id="password"
                                   class="form-control" placeholder="Ej: Clinica1." required>
                            <button type="button" class="toggle-pw" onclick="togglePw('password',this)"><i class="fa fa-eye"></i></button>
                        </div>
                        <p class="pw-hint">Mín. 6 chars, 1 mayúscula y 1 punto. Ej: <em>Clinica1.</em></p>
                        <span id="errorPasswordRegister" class="error-messege"></span>
                    </div>

                    <div class="form-group">
                        <label>Confirmar contraseña</label>
                        <div class="input-wrap">
                            <i class="fa fa-lock left"></i>
                            <input style="padding-left:2.5rem;" type="password" name="password2" id="password2"
                                   class="form-control" placeholder="Repite tu contraseña" required>
                            <button type="button" class="toggle-pw" onclick="togglePw('password2',this)"><i class="fa fa-eye"></i></button>
                        </div>
                        <span id="errorPassword2Register" class="error-messege"></span>
                    </div>

                    <button type="button" id="register-next" onclick="irPaso2()"
                            style="width:100%;padding:10px;border:none;border-radius:8px;background:linear-gradient(135deg,#A3185B,#D34F86);color:#fff;font-size:13px;font-weight:600;cursor:pointer;transition:all .2s;">
                        Siguiente <i class="fa fa-arrow-right ms-2"></i>
                    </button>
                </div>

                <!-- ═══ PASO 2: Datos de cliente ═══ -->
                <div id="reg-step-2" style="display:none;">

                    <a href="javascript:void(0)" onclick="volverPaso1()"
                       style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:var(--gray);margin-bottom:14px;text-decoration:none;">
                        <i class="fa fa-arrow-left"></i> Volver
                    </a>

                    <!-- RIF -->
                    <div class="form-group">
                        <label>RIF / Cédula *</label>
                        <div style="display:flex;gap:6px;">
                            <select name="tipo_id" id="tipo_id" class="form-control"
                                    style="width:70px;flex-shrink:0;padding:0 8px;border:1.5px solid var(--border);border-radius:8px;background:var(--bg-input);color:var(--text);">
                                <option value="V">V</option>
                                <option value="J">J</option>
                                <option value="G">G</option>
                                <option value="E">E</option>
                            </select>
                            <input type="text" name="rifCliente" id="rifCliente" class="form-control"
                                   style="flex:1;" placeholder="Ej: 12345678" required
                                   oninput="this.value=this.value.replace(/\D/g,'')">
                        </div>
                        <span id="errorRif" class="error-messege"></span>
                    </div>

                    <!-- Nombre -->
                    <div class="form-group">
                        <label>Nombre completo *</label>
                        <div class="input-wrap">
                            <i class="fa fa-id-card left"></i>
                            <input style="padding-left:2.5rem;" type="text" name="nombreCliente" id="nombreCliente"
                                   class="form-control" placeholder="Ej: Juan Perez" required>
                        </div>
                        <span id="errorNombre" class="error-messege"></span>
                    </div>

                    <!-- Tipo de cliente -->
                    <div class="form-group">
                        <label>Tipo de cliente</label>
                        <div class="input-wrap">
                            <i class="fa fa-tag left"></i>
                            <select name="tipoCliente" id="tipoCliente" class="form-control"
                                    style="padding-left:2.5rem;border:1.5px solid var(--border);border-radius:8px;background:var(--bg-input);color:var(--text);width:100%;height:44px;">
                                <option value="">-- Sin tipo (opcional) --</option>
                                <?php if (!empty($tiposClientes)): ?>
                                    <?php foreach ($tiposClientes as $tc): ?>
                                        <option value="<?= htmlspecialchars($tc['id_tipo_cliente'] ?? '') ?>">
                                            <?= htmlspecialchars($tc['nombre_tipo_cliente'] ?? $tc['tipo_cliente'] ?? '') ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Teléfono -->
                    <div class="form-group">
                        <label>Teléfono *</label>
                        <div class="input-wrap">
                            <i class="fa fa-phone left"></i>
                            <input style="padding-left:2.5rem;" type="text" name="tlfCliente" id="tlfCliente"
                                   class="form-control" placeholder="Ej: 04121234567" required maxlength="11"
                                   oninput="this.value=this.value.replace(/\D/g,'')">
                        </div>
                        <p class="pw-hint">Formato: 0412XXXXXXX (11 dígitos)</p>
                        <span id="errorTlf" class="error-messege"></span>
                    </div>

                    <!-- Dirección -->
                    <div class="form-group">
                        <label>Dirección *</label>
                        <div class="input-wrap">
                            <i class="fa fa-map-marker-alt left"></i>
                            <input style="padding-left:2.5rem;" type="text" name="direccionCliente" id="direccionCliente"
                                   class="form-control" placeholder="Calle, Sector, Ciudad" required minlength="5">
                        </div>
                        <span id="errorDir" class="error-messege"></span>
                    </div>

                    <!-- Sector -->
                    <div class="form-group">
                        <label for="sectorEntrega" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-map-signs me-2" style="color: #dc3545;"></i>Sector <span class="text-danger">*</span></label>
                            <select class="form-select" id="sectorCliente" name="sector" style="border-radius: 8px;"  required>
                                <option value="">Seleccione un sector...</option>
                                <option value="Norte">Norte</option>
                                <option value="Sur">Sur</option>
                                <option value="Este">Este</option>
                                <option value="Oeste">Oeste</option>
                            </select>
                        <span id="errorSector" class="error-messege"></span>
                    </div>

                    <!-- Imagen (opcional) -->
                    <div class="form-group">
                        <label>Imagen de perfil <span style="font-size:11px;opacity:.6;">(opcional)</span></label>
                        <input type="file" name="imgCliente" id="imgCliente" accept=".jpg,.jpeg,.png,.gif"
                               class="form-control" style="padding:8px;border:1.5px solid var(--border);border-radius:8px;background:var(--bg-input);color:var(--text);">
                    </div>

                    <!-- Estado oculto -->
                    <input type="hidden" name="estadoCliente" value="Pendiente">

                    <!-- Captcha simple (oculto en modo dev) -->
                    <div class="simple-captcha" style="margin-bottom:12px;" id="captcha-reg-wrap">
                        <label class="captcha-label">
                            <input type="checkbox" name="captcha_check_reg" id="captcha_check_reg" value="1">
                            <span class="captcha-checkmark"></span>
                            <span class="captcha-text">No soy un robot</span>
                        </label>
                        <span id="errorCaptchaReg" class="error-messege"></span>
                    </div>

                    <button type="submit" id="register-submit"
                            style="width:100%;padding:10px;border:none;border-radius:8px;background:linear-gradient(135deg,#A3185B,#D34F86);color:#fff;font-size:13px;font-weight:600;cursor:pointer;transition:all .2s;margin-top:4px;">
                        <i class="fa fa-user-plus me-2"></i> Crear cuenta
                    </button>
                </div>
            </form>

            <div class="link-row">
                ¿Ya tienes cuenta? <a onclick="showTab('login')">Iniciar sesión</a>
            </div>
        </div>

        

    </div><!-- /left-panel -->

    <!-- ── Panel derecho ── -->
    <div class="right-panel">
        <div style="text-align:center; margin-bottom:24px;">
            <img src="assets/img/gastroclinica/logo.png"
                 alt="Dra. Eddymar Pérez Martos"
                 style="max-width:220px; width:100%; object-fit:contain; margin-bottom:20px;
                        filter:drop-shadow(0 4px 16px rgba(204,29,29,0.18));">
            <h3>Dra. Eddymar Pérez Martos</h3>
            <p>Sistema integral de gestión clínica.</p>
        </div>
        <ul class="feature-list">
            <li><i class="fa fa-calendar-check"></i> Agenda y seguimiento de citas</li>
            <li><i class="fa fa-user-injured"></i> Gestión y fichas de pacientes</li>
            <li><i class="fa fa-notes-medical"></i> Historial y atención médica</li>
            <li><i class="fa fa-shield-alt"></i> Acceso seguro y protegido</li>
        </ul>
    </div>

</div><!-- /container -->

<script src="assets/js/sweetalert2.min.js"></script>
<script src="assets/js/validaciones/login.js"></script>
<script>
// ── Registro 2 pasos ─────────────────────────────────────────────────────────

function irPaso2() {
    const email    = document.getElementById('email').value.trim();
    const pw       = document.getElementById('password').value;
    const pw2      = document.getElementById('password2').value;
    const username = document.getElementById('usernameRegister').value.trim();

    // validaciones básicas paso 1
    if (!email || !validateEmail(email)) {
        document.getElementById('errorEmail').textContent = 'Ingresa un correo válido.';
        return;
    }
    document.getElementById('errorEmail').textContent = '';

    const pwRegex = /^(?=.*[A-Z])(?=.*\.)[a-zA-Z0-9.]{6,}$/;
    if (!pwRegex.test(pw)) {
        document.getElementById('errorPasswordRegister').textContent =
            'Mín. 6 chars, 1 mayúscula y 1 punto. Ej: Clinica1.';
        return;
    }
    document.getElementById('errorPasswordRegister').textContent = '';

    if (pw !== pw2) {
        document.getElementById('errorPassword2Register').textContent =
            'Las contraseñas no coinciden.';
        return;
    }
    document.getElementById('errorPassword2Register').textContent = '';

    if (!username || username.length < 5) {
        Swal.fire({ icon: 'warning', title: 'Usuario inválido',
            text: 'El correo no genera un usuario válido. Verifica el correo.',
            confirmButtonColor: '#A3185B' });
        return;
    }

    // mostrar paso 2 / ocultar paso 1
    document.getElementById('reg-step-1').style.display = 'none';
    document.getElementById('reg-step-2').style.display = 'block';

    // modificar indicador visual
    document.getElementById('step-ind-2').style.opacity = '1';
    document.getElementById('step2-num').style.background =
        'linear-gradient(135deg,#A3185B,#D34F86)';
    document.getElementById('step2-num').style.color = '#fff';
    document.getElementById('step2-label').style.color = '#A3185B';
    document.getElementById('step-line').style.background = '#D34F86';
}

function volverPaso1() {
    document.getElementById('reg-step-2').style.display = 'none';
    document.getElementById('reg-step-1').style.display  = 'block';

    // restablecer indicador visual
    document.getElementById('step-ind-2').style.opacity = '.45';
    document.getElementById('step2-num').style.background = 'var(--border)';
    document.getElementById('step2-num').style.color = 'var(--gray)';
    document.getElementById('step2-label').style.color = 'var(--gray)';
    document.getElementById('step-line').style.background = 'var(--border)';
}

function validarPaso2() {
    const rif   = document.getElementById('rifCliente').value.trim();
    const nom   = document.getElementById('nombreCliente').value.trim();
    const tlf   = document.getElementById('tlfCliente').value.trim();
    const dir   = document.getElementById('direccionCliente').value.trim();

    if (!rif || rif.length < 6) {
        document.getElementById('errorRif').textContent = 'RIF inválido (mín. 6 dígitos).';
        return false;
    }
    document.getElementById('errorRif').textContent = '';

    if (!nom || nom.length < 2) {
        document.getElementById('errorNombre').textContent = 'Ingresa el nombre completo.';
        return false;
    }
    document.getElementById('errorNombre').textContent = '';

    const tlfRegex = /^(0251|0212|0412|0414|0416|0422|0424|0426)\d{7}$/;
    if (!tlfRegex.test(tlf)) {
        document.getElementById('errorTlf').textContent =
            'Teléfono inválido. Ej: 04121234567';
        return false;
    }
    document.getElementById('errorTlf').textContent = '';

    if (!dir || dir.length < 5) {
        document.getElementById('errorDir').textContent =
            'Ingresa una dirección válida (mín. 5 caracteres).';
        return false;
    }
    document.getElementById('errorDir').textContent = '';

    // Validar captcha
    const captchaReg = document.getElementById('captcha_check_reg');
    if (!captchaReg || !captchaReg.checked) {
        document.getElementById('errorCaptchaReg').textContent = 'Marca "No soy un robot" para continuar.';
        return false;
    }
    document.getElementById('errorCaptchaReg').textContent = '';

    return true;
}

function validateEmail(e) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e);
}

// ══════════════════════════════════════════════
//  Google OAuth — notificación flotante derecha
// ══════════════════════════════════════════════
function googleLoginPopup() {
    const card = document.getElementById('google-notify-card');
    card.classList.add('show');
    setGoogleCardState('loading');

    const w = 480, h = 580;
    const left = window.screen.width  - w - 24;
    const top  = 64;
    const popup = window.open(
        'index.php?url=autenticator&action=google_login&popup=1',
        'google_oauth',
        `width=${w},height=${h},left=${left},top=${top},scrollbars=yes,resizable=no`
    );

    if (!popup || popup.closed || typeof popup.closed === 'undefined') {
        setGoogleCardState('blocked');
        return;
    }

    let autenticado = false;

    // Escuchar respuesta del popup (postMessage)
    function msgHandler(event) {
        if (event.origin !== window.location.origin) return;
        if (!event.data || event.data.type !== 'google_auth_success') return;
        autenticado = true;
        window.removeEventListener('message', msgHandler);
        clearInterval(closedCheck);
        clearInterval(sessionPoll);
        setGoogleCardState('success', event.data.nombre);
        setTimeout(() => { window.location.href = event.data.redirect; }, 1800);
    }
    window.addEventListener('message', msgHandler);

    // Poll de sesión cada 2s (funciona aunque postMessage/popup.close fallen)
    const sessionPoll = setInterval(() => {
        if (autenticado) return;
        fetch('index.php?url=autenticator&action=verificar_sesion')
            .then(r => r.json())
            .then(d => {
                if (d.session) {
                    autenticado = true;
                    clearInterval(sessionPoll);
                    clearInterval(closedCheck);
                    window.removeEventListener('message', msgHandler);
                    window.location.reload();
                }
            })
            .catch(() => {});
    }, 2000);

    // Detectar si el popup se cierra sin autenticar
    const closedCheck = setInterval(() => {
        if (popup.closed) {
            clearInterval(closedCheck);
        }
    }, 600);
}

function setGoogleCardState(state, nombre) {
    const card = document.getElementById('google-notify-card');
    card.dataset.state = state;
    document.getElementById('gnc-loading').style.display = state === 'loading'  ? 'flex' : 'none';
    document.getElementById('gnc-success').style.display = state === 'success'  ? 'flex' : 'none';
    document.getElementById('gnc-blocked').style.display = state === 'blocked'  ? 'flex' : 'none';
    document.getElementById('gnc-idle').style.display    = state === 'idle'     ? 'flex' : 'none';
    if (state === 'idle') { setTimeout(() => card.classList.remove('show'), 300); }
    if (state === 'success' && nombre) {
        document.getElementById('gnc-nombre').textContent = nombre;
    }
}

function cerrarGoogleCard() {
    const card = document.getElementById('google-notify-card');
    card.classList.remove('show');
}

document.addEventListener('DOMContentLoaded', () => {
    // Quitar error del captcha al marcarlo
    document.querySelectorAll('.captcha-label input[type=checkbox]').forEach(cb => {
        cb.addEventListener('change', function() {
            this.closest('.captcha-label')?.classList.remove('captcha-error');
            const errEl = this.closest('.simple-captcha')?.querySelector('.error-messege');
            if (errEl) errEl.textContent = '';
        });
    });
});
</script>
<script src="assets/js/theme-manager.js?v=2"></script>
<?php require_once 'components/scripts.php'; ?>

<!-- Modal Seleccionar Idioma -->
<div class="modal fade" id="idiomaModal" tabindex="-1" aria-labelledby="idiomaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #cc1d1d 0%, #8b1515 100%); color: white;">
                <h5 class="modal-title" id="idiomaModalLabel">
                    <i class="fas fa-globe me-2"></i>Seleccionar Idioma
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Selecciona el idioma del sistema:</p>
                <div class="list-group">

                    <a href="#" id="idiomaOpt_es" class="list-group-item list-group-item-action d-flex align-items-center idioma-item" onclick="seleccionarIdioma('es'); return false;">
                        <span class="idioma-bandera me-3">&#127466;&#127480;</span>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">Español</h6>
                            <small class="text-muted">Idioma base del sistema</small>
                        </div>
                        <i class="fas fa-check-circle text-success fa-lg" id="idiomaCheck_es" style="display:none;"></i>
                    </a>

                    <a href="#" id="idiomaOpt_en" class="list-group-item list-group-item-action d-flex align-items-center idioma-item" onclick="seleccionarIdioma('en'); return false;">
                        <span class="idioma-bandera me-3">&#127482;&#127480;</span>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">English <span class="text-muted fw-normal">&mdash; Inglés</span></h6>
                            <small class="text-muted">Traducción automática</small>
                        </div>
                        <i class="fas fa-check-circle text-success fa-lg" id="idiomaCheck_en" style="display:none;"></i>
                    </a>

                    <a href="#" id="idiomaOpt_zh" class="list-group-item list-group-item-action d-flex align-items-center idioma-item" onclick="seleccionarIdioma('zh'); return false;">
                        <span class="idioma-bandera me-3">&#127464;&#127475;</span>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">中文 <span class="text-muted fw-normal">&mdash; Chino</span></h6>
                            <small class="text-muted">Traducción automática</small>
                        </div>
                        <i class="fas fa-check-circle text-success fa-lg" id="idiomaCheck_zh" style="display:none;"></i>
                    </a>

                    <a href="#" id="idiomaOpt_mandarin" class="list-group-item list-group-item-action d-flex align-items-center idioma-item" onclick="seleccionarIdioma('mandarin'); return false;">
                        <span class="idioma-bandera me-3">&#127464;&#127475;</span>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">普通话 <span class="text-muted fw-normal">&mdash; Mandarín</span></h6>
                            <small class="text-muted">Traducción automática</small>
                        </div>
                        <i class="fas fa-check-circle text-success fa-lg" id="idiomaCheck_mandarin" style="display:none;"></i>
                    </a>

                    <a href="#" id="idiomaOpt_ja" class="list-group-item list-group-item-action d-flex align-items-center idioma-item" onclick="seleccionarIdioma('ja'); return false;">
                        <span class="idioma-bandera me-3">&#127471;&#127477;</span>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">日本語 <span class="text-muted fw-normal">&mdash; Japonés</span></h6>
                            <small class="text-muted">Traducción automática</small>
                        </div>
                        <i class="fas fa-check-circle text-success fa-lg" id="idiomaCheck_ja" style="display:none;"></i>
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Modal selector de idioma (login) */
    .idioma-bandera { font-size: 26px; line-height: 1; }
    .idioma-item {
        border-radius: 8px !important;
        margin-bottom: 6px;
        border: 1px solid #dee2e6 !important;
        transition: all .15s ease;
    }
    .idioma-item:hover {
        background: #fff5f5;
        border-color: #cc1d1d !important;
    }
    .idioma-item.idioma-activa {
        background: #fdecec;
        border-color: #cc1d1d !important;
        box-shadow: 0 0 0 1px #cc1d1d inset;
    }
    body.dark-mode #idiomaModal .modal-content,
    body.dark #idiomaModal .modal-content {
        background: #2b2d31;
        color: #e0e0e0;
    }
    body.dark-mode #idiomaModal .text-muted,
    body.dark #idiomaModal .text-muted { color: #9ca3af !important; }
    body.dark-mode .idioma-item,
    body.dark .idioma-item {
        background: #23252a;
        border-color: #444 !important;
        color: #e0e0e0;
    }
    body.dark-mode .idioma-item h6,
    body.dark .idioma-item h6 { color: #e0e0e0; }
    body.dark-mode .idioma-item:hover,
    body.dark .idioma-item:hover {
        background: #3a3a3a;
        border-color: #ff6b6b !important;
    }
    body.dark-mode .idioma-item.idioma-activa,
    body.dark .idioma-item.idioma-activa {
        background: #3a1a1e;
        border-color: #cc1d1d !important;
    }
</style>

<!-- Selector de idioma (Español / English / 中文 / 普通话 / 日本語) -->
<script src="assets/js/i18n.js"></script>

<!-- ── Tarjeta flotante Google (esquina derecha) ── -->
<div id="google-notify-card" data-state="idle">
    <div class="gnc-header">
        <div class="gnc-header-left">
            <!-- Logo Google -->
            <svg width="20" height="20" viewBox="0 0 48 48">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.36-8.16 2.36-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            <div>
                <div class="gnc-header-title">Iniciar sesión con Google</div>
                <div class="gnc-header-sub">Dra. Eddymar Pérez Martos</div>
            </div>
        </div>
        <button class="gnc-close" onclick="cerrarGoogleCard()" title="Cerrar">&times;</button>
    </div>
    <div class="gnc-body">

        <!-- Estado: cargando -->
        <div id="gnc-loading" class="gnc-state" style="display:none;">
            <div class="gnc-spinner"></div>
            <div class="gnc-state-title">Conectando con Google</div>
            <div class="gnc-state-text">Completa el inicio de sesión en la ventana que se abrió.</div>
        </div>

        <!-- Estado: éxito -->
        <div id="gnc-success" class="gnc-state" style="display:none;">
            <div class="gnc-check">✓</div>
            <div class="gnc-state-title">¡Bienvenido, <span id="gnc-nombre"></span>!</div>
            <div class="gnc-state-text">Redirigiendo al sistema...</div>
        </div>

        <!-- Estado: popup bloqueado -->
        <div id="gnc-blocked" class="gnc-state" style="display:none;">
            <div class="gnc-warn">⚠</div>
            <div class="gnc-state-title">Ventana emergente bloqueada</div>
            <div class="gnc-state-text">Permite las ventanas emergentes para este sitio o usa el botón de abajo.</div>
            <a href="index.php?url=autenticator&action=google_login" class="gnc-btn gnc-btn-blue" style="display:block;text-align:center;text-decoration:none;margin-top:4px;">
                Continuar en esta pestaña
            </a>
        </div>

        <!-- Estado: cerrado sin autenticar -->
        <div id="gnc-idle" class="gnc-state" style="display:none;">
            <div class="gnc-state-text">Autenticación cancelada.</div>
        </div>

    </div>
</div>

<?php if (!empty($welcomeData)): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark' 
                || document.documentElement.classList.contains('dark-mode')
                || document.body.classList.contains('dark-mode')
                || localStorage.getItem('natys_theme_mode') === 'dark';

    Swal.fire({
        icon: 'success',
        title: '¡Bienvenido, <?= addslashes(htmlspecialchars($welcomeData['nombre'] ?? 'Usuario', ENT_QUOTES, 'UTF-8')) ?>!',
        text: 'Sesión iniciada correctamente.',
        confirmButtonText: 'Entrar',
        confirmButtonColor: '#A3185B',
        customClass: { popup: 'login-welcome-alert' },
        background: isDark ? '#1a1f2e' : '#ffffff',
        color: isDark ? '#e7e9f0' : '#545454',
        allowOutsideClick: false,
        showCloseButton: false,
        timer: 2000,
        timerProgressBar: true,
    }).then(() => {
        window.location.href = '<?= addslashes($welcomeData['redirect'] ?? 'index.php?url=dashboard') ?>';
    });
});
</script>
<?php endif; ?>
</body>
</html>
