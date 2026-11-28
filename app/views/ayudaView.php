<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Centro de Ayuda - Larense C.A.</title>
    <?php require_once 'components/links.php'; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root{
            --ayuda-rojo:#cc1d1d;
            --ayuda-rojo-osc:#8b1515;
            --ayuda-soft:#fdecec;
        }
        .ayuda-page .page-header-custom .icon-circle{
            width:50px;height:50px;border-radius:50%;
            display:flex;align-items:center;justify-content:center;
            background:linear-gradient(135deg, var(--ayuda-rojo) 0%, var(--ayuda-rojo-osc) 100%);
        }
        .ayuda-search{position:relative;margin-bottom:18px;}
        .ayuda-search i{
            position:absolute;left:16px;top:50%;transform:translateY(-50%);color:#9aa3ad;
            transition:color .2s;
        }
        .ayuda-search:focus-within i{color:var(--ayuda-rojo);}
        .ayuda-search input{
            width:100%;padding:13px 16px 13px 44px;border:1px solid #e2e6ec;
            border-radius:12px;font-size:.95rem;outline:none;transition:border .2s,box-shadow .2s;
        }
        .ayuda-search input:focus{border-color:var(--ayuda-rojo);box-shadow:0 0 0 .2rem rgba(204,29,29,.15);}
        .ayuda-search input::placeholder{transition:opacity .2s;}
        .ayuda-search input:focus::placeholder{opacity:.5;}
        .ayuda-chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:22px;}
        .ayuda-chip{
            border:1px solid #e2e6ec;background:#fff;color:#67727e;padding:7px 16px;
            border-radius:999px;font-size:.85rem;cursor:pointer;font-weight:500;transition:all .2s;
            user-select:none;
        }
        .ayuda-chip:hover{border-color:var(--ayuda-rojo);transform:translateY(-1px);}
        .ayuda-chip:active{transform:scale(.96);}
        .ayuda-chip.active{background:var(--ayuda-rojo);border-color:var(--ayuda-rojo);color:#fff;}
        .ayuda-result-count{font-size:.82rem;color:#9aa3ad;margin-bottom:12px;min-height:1.4em;transition:opacity .2s;}
        .ayuda-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;margin-bottom:24px;}
        .ayuda-card{
            background:#fff;border:1px solid #e9edf2;border-radius:12px;padding:1.25rem;
            cursor:pointer;box-shadow:0 1px 3px rgba(16,24,40,.05);transition:all .2s;overflow:hidden;
            user-select:none;
        }
        .ayuda-card:hover{border-color:var(--ayuda-rojo);box-shadow:0 3px 12px rgba(204,29,29,.10);transform:translateY(-2px);}
        .ayuda-card:active{transform:scale(.98);}
        .ayuda-card-top{display:flex;align-items:center;gap:14px;pointer-events:none;}
        .ayuda-card-icon{
            flex:none;width:42px;height:42px;border-radius:10px;display:flex;
            align-items:center;justify-content:center;font-size:1.15rem;color:#fff;
            background:linear-gradient(135deg,var(--ayuda-rojo),var(--ayuda-rojo-osc));
            transition:transform .2s;
        }
        .ayuda-card:hover .ayuda-card-icon{transform:scale(1.08);}
        .ayuda-card-info{flex:1;min-width:0;}
        .ayuda-card-title{font-weight:600;font-size:.95rem;color:#1b2733;margin-bottom:1px;}
        .ayuda-card-desc{font-size:.8rem;color:#67727e;line-height:1.35;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
        .ayuda-card-body{display:grid;grid-template-rows:0fr;transition:grid-template-rows .35s cubic-bezier(.4,0,.2,1);border-top:1px solid transparent;}
        .ayuda-card.open .ayuda-card-body{grid-template-rows:1fr;border-top-color:#eef1f5;}
        .ayuda-card-body-inner{overflow:hidden;padding-top:0;}
        .ayuda-card.open .ayuda-card-body-inner{padding-top:14px;}
        .ayuda-card-thread{
            background:#f8f9fb;border:1px solid #eef1f5;border-radius:10px;overflow:hidden;
            margin-bottom:8px;
        }
        .ayuda-card-thread:last-child{margin-bottom:0;}
        .ayuda-tq{display:flex;align-items:center;gap:10px;padding:12px 16px;cursor:pointer;user-select:none;transition:background .15s;}
        .ayuda-tq:hover{background:#f0f2f5;}
        .ayuda-tq-icon{flex:none;width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:.85rem;color:var(--ayuda-rojo);background:var(--ayuda-soft);}
        .ayuda-tqtext{flex:1;font-weight:500;font-size:.9rem;color:#1b2733;}
        .ayuda-tarrow{flex:none;transition:transform .3s;color:#9aa3ad;font-size:.75rem;}
        .ayuda-card-thread.open .ayuda-tarrow{transform:rotate(180deg);}
        .ayuda-thread-answer{display:grid;grid-template-rows:0fr;transition:grid-template-rows .3s;}
        .ayuda-card-thread.open .ayuda-thread-answer{grid-template-rows:1fr;}
        .ayuda-thread-answer-inner{overflow:hidden;padding:0 16px;}
        .ayuda-card-thread.open .ayuda-thread-answer-inner{padding:10px 16px 14px;border-top:1px solid #eef1f5;}
        .ayuda-thread-answer-inner p{margin-bottom:8px;}
        .ayuda-thread-answer-inner ul{margin:0 0 8px 18px;}
        .ayuda-thread-answer-inner li{margin-bottom:4px;}
        .ayuda-thread-answer-inner code{background:#e8ebf0;padding:2px 6px;border-radius:5px;font-size:.85em;}
        .ayuda-helpful{display:flex;align-items:center;gap:8px;margin-top:8px;padding-top:8px;border-top:1px dashed #e2e6ec;font-size:.8rem;color:#67727e;flex-wrap:wrap;}
        .ayuda-helpful button{
            border:1px solid #e2e6ec;background:#fff;padding:4px 12px;border-radius:7px;cursor:pointer;
            font-size:.8rem;color:#1b2733;display:inline-flex;align-items:center;gap:5px;transition:all .15s;
        }
        .ayuda-helpful button:hover{border-color:var(--ayuda-rojo);}
        .ayuda-helpful button.sel-yes{background:#e7f7f0;border-color:#1ca672;color:#1ca672;}
        .ayuda-helpful button.sel-no{background:var(--ayuda-soft);border-color:var(--ayuda-rojo);color:var(--ayuda-rojo);}
        .ayuda-helpful .thanks{color:#1ca672;font-weight:600;display:none;animation:fadeIn .3s;}
        .ayuda-nores{text-align:center;padding:50px 20px;display:none;animation:fadeIn .3s;}
        .ayuda-nores i{font-size:3rem;color:#d1d5db;margin-bottom:12px;}
        .ayuda-nores p{color:#9aa3ad;font-size:.95rem;}
        .ayuda-contact{background:#fff;border:1px solid #e9edf2;border-radius:12px;padding:1.75rem;margin-top:34px;box-shadow:0 1px 3px rgba(16,24,40,.05);}
        .ayuda-contact h5{color:var(--ayuda-rojo);font-weight:700;}
        .ayuda-form label{font-size:.85rem;font-weight:600;margin-bottom:6px;}
        .ayuda-form .form-control,.ayuda-form .form-select{border-radius:9px;transition:border .2s,box-shadow .2s;}
        .ayuda-form .form-control:focus,.ayuda-form .form-select:focus{border-color:var(--ayuda-rojo);box-shadow:0 0 0 .2rem rgba(204,29,29,.12);}
        .ayuda-form textarea{resize:vertical;min-height:100px;}
        .btn-ayuda{background:linear-gradient(135deg, var(--ayuda-rojo) 0%, var(--ayuda-rojo-osc) 100%);border:none;color:#fff;font-weight:600;border-radius:9px;padding:11px 24px;transition:opacity .2s,transform .15s;position:relative;}
        .btn-ayuda:hover{opacity:.92;color:#fff;transform:translateY(-1px);}
        .btn-ayuda:active{transform:scale(.97);}
        .btn-ayuda:disabled{opacity:.6;cursor:not-allowed;transform:none;}
        .ayuda-ok{display:none;background:#e7f7f0;color:#1ca672;border:1px solid #1ca672;border-radius:9px;padding:13px;font-weight:600;margin-top:10px;animation:fadeIn .3s;}
        .char-counter{font-size:.78rem;color:#9aa3ad;text-align:right;margin-top:4px;}
        .char-counter.warning{color:#e67e22;}
        .char-counter.danger{color:var(--ayuda-rojo);}
        .btn-scroll-top{
            position:fixed;bottom:30px;right:30px;width:44px;height:44px;border-radius:50%;
            background:linear-gradient(135deg,var(--ayuda-rojo),var(--ayuda-rojo-osc));color:#fff;
            border:none;font-size:18px;cursor:pointer;box-shadow:0 2px 12px rgba(204,29,29,.3);
            opacity:0;visibility:hidden;transform:translateY(20px);transition:all .3s;z-index:1000;
        }
        .btn-scroll-top.visible{opacity:1;visibility:visible;transform:translateY(0);}
        .btn-scroll-top:hover{transform:translateY(-3px);box-shadow:0 4px 16px rgba(204,29,29,.4);}
        @keyframes fadeIn{from{opacity:0;transform:translateY(6px);}to{opacity:1;transform:translateY(0);}}
        body.dark-mode{--ayuda-card-bg:#23252a;}
        body.dark-mode .ayuda-page .text-muted{color:#b0b5bd!important;}
        body.dark-mode .ayuda-card{background:#2b2d31;border-color:#3a3d44;}
        body.dark-mode .ayuda-card:hover{border-color:var(--ayuda-rojo);}
        body.dark-mode .ayuda-card-title{color:#e0e0e0;}
        body.dark-mode .ayuda-card-desc{color:#b0b5bd;}
        body.dark-mode .ayuda-card-thread{background:#23252a;border-color:#3a3d44;}
        body.dark-mode .ayuda-tqtext{color:#e0e0e0;}
        body.dark-mode .ayuda-tq:hover{background:#2b2d31;}
        body.dark-mode .ayuda-thread-answer-inner{color:#c7ccd3;}
        body.dark-mode .ayuda-thread-answer-inner code{background:#2b2d31;}
        body.dark-mode .ayuda-search input{background:#23252a;border-color:#3a3d44;color:#e0e0e0;}
        body.dark-mode .ayuda-chip{background:rgba(204,29,29,.15);border-color:var(--ayuda-rojo);color:#f0b0b0;}
        body.dark-mode .ayuda-chip:hover{background:rgba(204,29,29,.25);border-color:var(--ayuda-rojo);color:#fff;}
        body.dark-mode .ayuda-chip.active{background:var(--ayuda-rojo);color:#fff;}
        body.dark-mode .ayuda-form .form-control,body.dark-mode .ayuda-form .form-select{background:#23252a;border-color:#3a3d44;color:#e0e0e0;}
        body.dark-mode .ayuda-form .form-control:focus,body.dark-mode .ayuda-form .form-select:focus{background:#1e1f23;}
        body.dark-mode .ayuda-form label{color:#c7ccd3;}
        body.dark-mode .ayuda-contact h5{color:#e0e0e0;}
        body.dark-mode .ayuda-contact{background:#2b2d31;border-color:#3a3d44;}
        body.dark-mode .ayuda-helpful button{background:rgba(204,29,29,.12);border-color:var(--ayuda-rojo);color:#f0b0b0;}
        body.dark-mode .ayuda-helpful button:hover{background:rgba(204,29,29,.25);color:#fff;}
        body.dark-mode .ayuda-helpful button.sel-yes{background:#1ca672;border-color:#1ca672;color:#fff;}
        body.dark-mode .ayuda-helpful button.sel-no{background:var(--ayuda-rojo);color:#fff;}
    </style>
</head>
<body>
    <?php require_once 'components/menu.php'; ?>
    <?php require_once 'components/header.php'; ?>

    <div style="padding-top: 60px;"></div>
    <button class="btn-scroll-top" id="btnScrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})"><i class="fa fa-arrow-up"></i></button>

    <div class="container-fluid px-4 ayuda-page">
        <div class="page-inner">

            <div class="page-header-custom mb-4">
                <div class="d-flex align-items-center">
                    <div class="icon-circle me-3">
                        <i class="fa fa-circle-question" style="color: white; font-size: 22px;"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0" style="color: #cc1d1d;">Centro de Ayuda</h3>
                        <nav aria-label="breadcrumb" class="mt-1">
                            <ol class="breadcrumb mb-0" style="background: none; padding: 0;">
                                <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #cc1d1d;"><i class="icon-home"></i></a></li>
                                <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #666;">Dashboard</a></li>
                                <li class="breadcrumb-item active" style="color: #cc1d1d;">Ayuda</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="card shadow border-0" style="border-radius: 12px; background: var(--ayuda-card-bg, #fff);">
                <div class="card-body" style="padding: 1.75rem;">

                    <p class="text-muted mb-3">Encuentra respuestas a las preguntas más frecuentes. Haz clic en una pregunta para ver la respuesta.</p>

                    <div class="ayuda-search">
                        <i class="fa fa-search"></i>
                        <input id="ayudaSearch" type="text" placeholder="Busca tu pregunta… (ej. iniciar sesión, error, contraseña)" autocomplete="off">
                    </div>

                    <div class="ayuda-chips" id="ayudaChips">
                        <span class="ayuda-chip active" data-cat="all">Todas</span>
                        <span class="ayuda-chip" data-cat="acceso">Cuenta y acceso</span>
                        <span class="ayuda-chip" data-cat="uso">Uso general</span>
                        <span class="ayuda-chip" data-cat="soporte">Soporte técnico</span>
                        <span class="ayuda-chip" data-cat="modulo">Módulos</span>
                    </div>

                    <div class="ayuda-result-count" id="ayudaCount"></div>
                    <div id="ayudaThreads"></div>
                    <div class="ayuda-nores" id="ayudaNores">
                        <i class="fa fa-search"></i>
                        <p class="fw-bold mb-1">Sin resultados</p>
                        <p>Prueba con otras palabras o escríbenos en el formulario de abajo.</p>
                    </div>

                    <div class="ayuda-contact" id="soporte">
                        <h5 class="mb-1">¿No encontraste lo que buscabas?</h5>
                        <p class="text-muted mb-3" style="font-size:.9rem;">Escríbenos y el equipo de soporte te responderá a la brevedad.</p>
                        <form id="ayudaForm" class="ayuda-form">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nombre</label>
                                    <input class="form-control" name="nombre" type="text" required
                                        value="<?php echo htmlspecialchars($_SESSION['s_usuario']['nombre_usuario'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Correo</label>
                                    <input class="form-control" name="correo" type="email" required
                                        value="<?php echo htmlspecialchars($_SESSION['s_usuario']['email_usuario'] ?? ''); ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Tema</label>
                                    <select class="form-select" name="tema">
                                        <option>Cuenta y acceso</option>
                                        <option>Uso general</option>
                                        <option>Soporte técnico / error</option>
                                        <option>Otro</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Mensaje</label>
                                    <textarea class="form-control" name="mensaje" rows="4" required maxlength="1000"
                                        placeholder="Describe tu duda o el problema que tuviste…"></textarea>
                                    <div class="char-counter" id="charCounter">1000 caracteres disponibles</div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-ayuda mt-3" id="btnEnviar">
                                <i class="fa fa-paper-plane me-2"></i><span>Enviar mensaje</span>
                            </button>
                            <div class="ayuda-ok" id="ayudaOk"><i class="fa fa-check-circle me-1"></i> Mensaje enviado. Te responderemos a la brevedad.</div>
                        </form>
                    </div>

                    <!-- Derechos reservados / Copyright -->
                    <div class="ayuda-contact" id="derechos" style="margin-top:24px;">
                        <h5 class="mb-1"><i class="fa fa-copyright me-2"></i>Derechos reservados</h5>
                        <p class="text-muted mb-2" style="font-size:.9rem;">&copy; 2024 Naty's &mdash; Larense de Alimentos, C.A. Todos los derechos reservados.</p>
                        <p style="font-size:.88rem;line-height:1.7;">
                            El contenido, la marca, los logotipos y el sistema &ldquo;Galletas Naty's&rdquo; son propiedad de
                            <strong>Larense de Alimentos, C.A.</strong> Queda prohibida su reproducci&oacute;n total o parcial,
                            as&iacute; como su uso fuera de los fines internos de la empresa, sin autorizaci&oacute;n previa por escrito.
                            El uso de esta plataforma implica la aceptaci&oacute;n de las pol&iacute;ticas internas de seguridad y privacidad.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <?php require_once 'components/footer.php'; ?>
    <?php require_once 'components/scripts.php'; ?>

    <script>
    const AYUDA_DATA = [
      { cat:"acceso", label:"Cuenta y acceso", votes:42,
        q:"¿Cómo inicio sesión en el sistema?",
        a:`<p>Para <strong>entrar al sistema</strong>:</p><ul>
           <li>Abre la página principal y haz clic en <code>Iniciar sesión</code>.</li>
           <li>Escribe tu <strong>correo</strong> y <strong>contraseña</strong> registrados.</li>
           <li>Pulsa <code>Entrar</code>; si los datos son correctos irás al panel principal.</li></ul>
           <p>Si es tu primera vez, primero crea una cuenta desde <code>Registrarse</code>.</p>` },
      { cat:"acceso", label:"Cuenta y acceso", votes:38,
        q:"Olvidé mi contraseña, ¿cómo la recupero?",
        a:`<p>En la pantalla de inicio de sesión haz clic en <code>¿Olvidaste tu contraseña?</code>.</p><ul>
           <li>Ingresa el correo con el que te registraste.</li>
           <li>Revisa tu bandeja de entrada (y spam) por el enlace de recuperación.</li>
           <li>Crea una nueva contraseña y vuelve a iniciar sesión.</li></ul>
           <p>El enlace caduca a los 30 minutos por seguridad.</p>` },
      { cat:"acceso", label:"Cuenta y acceso", votes:21,
        q:"¿Cómo cierro sesión correctamente?",
        a:`<p>Haz clic en tu <strong>nombre/avatar</strong> en la esquina superior y selecciona <code>Cerrar Sesión</code>.</p>
           <p>Recomendado siempre que uses un equipo compartido.</p>` },
      { cat:"uso", label:"Uso general", votes:55,
        q:"¿Cómo empiezo a usar el sistema?",
        a:`<p>Una vez dentro verás el <strong>panel principal</strong>. Desde el menú lateral accedes a cada módulo.</p><ul>
           <li>Usa el menú de la izquierda para navegar entre módulos.</li>
           <li>El <strong>Manual de Usuario</strong> explica cada función en detalle.</li>
           <li>Este <strong>Centro de Ayuda</strong> resuelve dudas rápidas y problemas comunes.</li></ul>` },
      { cat:"uso", label:"Uso general", votes:33,
        q:"¿Dónde encuentro el Manual de Usuario?",
        a:`<p>El <strong>Manual de Usuario</strong> está en el menú, junto a la sección de Ayuda.</p>
           <p>El manual es una guía completa paso a paso; aquí en Ayuda encuentras respuestas cortas a lo más frecuente.</p>` },
      { cat:"uso", label:"Uso general", votes:18,
        q:"¿Mis cambios se guardan automáticamente?",
        a:`<p>Depende de la sección. En general:</p><ul>
           <li>Los formularios requieren pulsar <code>Guardar</code> para conservar los cambios.</li>
           <li>Si intentas salir sin guardar, el sistema te avisará.</li></ul>
           <p>Guarda con frecuencia para no perder información.</p>` },
      { cat:"soporte", label:"Soporte técnico", votes:61,
        q:"¿Qué hago si el sistema falla o se queda cargando?",
        a:`<p>Si algo <strong>falla</strong> o la pantalla se queda cargando, prueba en orden:</p><ul>
           <li><strong>Recarga la página</strong> con <code>F5</code> o <code>Ctrl + R</code>.</li>
           <li>Verifica tu <strong>conexión a internet</strong>.</li>
           <li>Borra la caché o abre en una <strong>ventana de incógnito</strong>.</li>
           <li>Prueba con otro navegador actualizado (Chrome, Edge, Firefox).</li></ul>
           <p>Si continúa, escríbenos en el formulario indicando qué hacías cuando ocurrió.</p>` },
      { cat:"soporte", label:"Soporte técnico", votes:29,
        q:"Me aparece un mensaje de error, ¿qué significa?",
        a:`<p>Los errores suelen indicar un problema con los datos o la conexión.</p><ul>
           <li><strong>Anota el texto exacto</strong> del error o toma una captura.</li>
           <li>Intenta repetir la acción tras recargar.</li>
           <li>Si persiste, envíanos la captura por el formulario.</li></ul>` },
      { cat:"soporte", label:"Soporte técnico", votes:24,
        q:"¿Perdí mi información si se cerró la sesión de golpe?",
        a:`<p>Por seguridad la sesión se cierra tras un tiempo de inactividad.</p><ul>
           <li>Los datos <strong>ya guardados</strong> permanecen intactos.</li>
           <li>Lo que escribías sin guardar podría perderse.</li></ul>
           <p>Vuelve a iniciar sesión; tu trabajo guardado sigue ahí.</p>` },
       { cat:"soporte", label:"Soporte técnico", votes:15,
        q:"¿Cómo contacto al soporte del sistema?",
        a:`<p>Usa el <strong>formulario de contacto</strong> al final de esta página.</p><ul>
           <li>Indica tu nombre, correo y el tema.</li>
           <li>Describe lo más claro posible tu duda o problema.</li></ul>
           <p>Te responderemos al correo que indiques.</p>` },
      { cat:"modulo", label:"Dashboard", votes:0,
        q:"Dashboard — Panel principal",
        a:`<p>El <strong>Dashboard</strong> es la pantalla principal al iniciar sesión. Muestra:</p><ul>
           <li>Tarjetas con <strong>indicadores clave</strong>: total de pedidos, clientes, productos, ingresos del día.</li>
           <li><strong>Gráficos interactivos</strong> de ventas mensuales, pedidos por mes y productos más vendidos.</li>
           <li>Enlaces rápidos a los módulos más usados.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li>Si los gráficos no cargan, <strong>recarga la página</strong> (F5).</li>
           <li>Si los números no se actualizan, <strong>verifica la conexión a internet</strong>.</li>
           <li>Si ves "Error al cargar datos", contacta a soporte.</li></ul>` },
      { cat:"modulo", label:"Categorías", votes:0,
        q:"Categorías — Gestión de categorías",
        a:`<p>El módulo <strong>Categorías</strong> permite clasificar los productos en grupos comerciales.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar:</strong> Abre un modal con nombre, descripción e imagen de la categoría.</li>
           <li><strong>Consultar:</strong> Tabla con todas las categorías, búsqueda por nombre.</li>
           <li><strong>Modificar:</strong> Modal precargado con los datos actuales para editar.</li>
           <li><strong>Eliminar:</strong> Confirma con SweetAlert antes de desactivar la categoría.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Nombre ya existe":</strong> Usa un nombre distinto para la categoría.</li>
           <li><strong>"Tiene productos asociados":</strong> No se puede eliminar una categoría con productos; reasigna los productos primero.</li>
           <li>Si la imagen no se ve, verifica que el archivo sea JPG/PNG y menor a 2MB.</li></ul>` },
      { cat:"modulo", label:"Productos", votes:0,
        q:"Productos — Inventario de productos terminados",
        a:`<p>El módulo <strong>Productos</strong> gestiona todo el inventario de productos terminados.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar:</strong> Modal con nombre, categoría, precio, imagen y tipo de producto (Unidad / Peso).</li>
           <li><strong>Consultar:</strong> Tabla con filtros por categoría, búsqueda por nombre y código.</li>
           <li><strong>Modificar:</strong> Edita los datos del producto, incluido el stock mínimo.</li>
           <li><strong>Ver detalle:</strong> Modal con información completa, histórico de precios y existencias.</li>
           <li><strong>Eliminar:</strong> Desactiva el producto (no lo borra físicamente).</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Stock insuficiente":</strong> Aparece al intentar vender más unidades de las disponibles.</li>
           <li><strong>"Código duplicado":</strong> El código del producto ya existe; usa uno diferente.</li>
           <li><strong>Imagen no válida:</strong> Solo se aceptan JPG, PNG y GIF de hasta 2MB.</li>
           <li>Si el precio no se guarda, verifica que uses punto (.) para decimales.</li></ul>` },
      { cat:"modulo", label:"Materias Primas", votes:0,
        q:"Materias Primas — Control de insumos",
        a:`<p>El módulo <strong>Materias Primas</strong> gestiona el inventario de insumos para producción.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar:</strong> Modal con nombre, unidad de medida, stock actual y stock mínimo.</li>
           <li><strong>Consultar:</strong> Tabla con alertas visuales de stock bajo (rojo) y filtros.</li>
           <li><strong>Entrada de inventario:</strong> Aumenta el stock (ej. después de una compra).</li>
           <li><strong>Salida de inventario:</strong> Disminuye el stock (ej. usado en producción).</li>
           <li><strong>Modificar / Eliminar:</strong> Edita o desactiva la materia prima.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Stock insuficiente para salida":</strong> No hay suficiente cantidad disponible.</li>
           <li><strong>"Unidad de medida inválida":</strong> Usa Kg, g, L, mL, Unidad, etc.</li>
           <li><strong>No puedes eliminar</strong> una materia prima que esté en uso en producciones activas.</li></ul>` },
      { cat:"modulo", label:"Producciones", votes:0,
        q:"Producciones — Control de fabricación",
        a:`<p>El módulo <strong>Producciones</strong> controla el proceso de fabricación de productos.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar:</strong> Selecciona el producto a fabricar, la cantidad y las materias primas usadas.</li>
           <li><strong>Iniciar producción:</strong> Cambia el estado a "En proceso" y descuenta materias primas.</li>
           <li><strong>Finalizar producción:</strong> Suma los productos terminados al inventario.</li>
           <li><strong>Cancelar:</strong> Revierte la producción si algo salió mal.</li>
           <li><strong>Consultar:</strong> Historial de producciones con filtros por fecha y estado.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Materia prima insuficiente":</strong> No hay suficiente insumo para la cantidad deseada.</li>
           <li><strong>"Producto no encontrado":</strong> El producto seleccionado no existe o está inactivo.</li>
           <li>Si una producción se queda en "En proceso" mucho tiempo, verifica que no falten insumos.</li></ul>` },
      { cat:"modulo", label:"Clientes", votes:0,
        q:"Clientes — Directorio de clientes",
        a:`<p>El módulo <strong>Clientes</strong> gestiona la información de todos los clientes.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar:</strong> Modal con nombre, RIF, teléfono, dirección, correo y tipo de cliente.</li>
           <li><strong>Consultar:</strong> Tabla con búsqueda por nombre, RIF o teléfono.</li>
           <li><strong>Modificar:</strong> Edita los datos del cliente.</li>
           <li><strong>Eliminar:</strong> Desactiva el cliente (no lo borra, para no perder histórico).</li>
           <li><strong>Ver perfil:</strong> Muestra toda la información y el historial de pedidos del cliente.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"RIF ya registrado":</strong> Ese número de RIF/documento ya pertenece a otro cliente.</li>
           <li><strong>"Correo duplicado":</strong> El correo electrónico ya está en uso.</li>
           <li><strong>Teléfono inválido:</strong> Debe tener 11 dígitos (ej. 04121234567).</li>
           <li>Si no encuentras un cliente, verifica que no esté desactivado (status = 0).</li></ul>` },
      { cat:"modulo", label:"Proveedores", votes:0,
        q:"Proveedores — Gestión de proveedores",
        a:`<p>El módulo <strong>Proveedores</strong> controla los proveedores de materia prima.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar:</strong> Modal con nombre, RIF, teléfono, dirección y correo.</li>
           <li><strong>Consultar:</strong> Tabla con búsqueda y filtros.</li>
           <li><strong>Modificar:</strong> Actualiza la información del proveedor.</li>
           <li><strong>Eliminar:</strong> Desactiva el proveedor.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"RIF duplicado":</strong> Ese RIF ya está registrado.</li>
           <li>Si tienes compras asociadas al proveedor, no podrás eliminarlo completamente.</li></ul>` },
      { cat:"modulo", label:"Pedidos", votes:0,
        q:"Pedidos — Procesamiento de pedidos",
        a:`<p>El módulo <strong>Pedidos</strong> gestiona todo el ciclo de ventas.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar:</strong> Selecciona el cliente, agrega productos con cantidad y aplica promociones.</li>
           <li><strong>Consultar:</strong> Tabla con filtros por fecha, estado y cliente.</li>
           <li><strong>Ver detalle:</strong> Modal con todos los productos, subtotales y total del pedido.</li>
           <li><strong>Cambiar estado:</strong> Pendiente → Aprobado → En preparación → Entregado.</li>
           <li><strong>Anular:</strong> Cancela el pedido (solo si está en Pendiente o Aprobado).</li>
           <li><strong>Imprimir factura:</strong> Genera un PDF con los datos del pedido.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Stock insuficiente":</strong> No hay suficiente inventario del producto seleccionado.</li>
           <li><strong>"Cliente no encontrado":</strong> El cliente no existe o está inactivo.</li>
           <li><strong>"Pedido ya anulado":</strong> No se puede modificar un pedido anulado.</li>
           <li>Si un pedido se queda en "Pendiente", verifica el stock antes de aprobarlo.</li></ul>` },
      { cat:"modulo", label:"Compras", votes:0,
        q:"Compras — Adquisiciones a proveedores",
        a:`<p>El módulo <strong>Compras</strong> registra las adquisiciones de materia prima a proveedores.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar:</strong> Selecciona proveedor, agrega materias primas con cantidad y precio.</li>
           <li><strong>Consultar:</strong> Historial de compras con filtros.</li>
           <li><strong>Ver detalle:</strong> Muestra los ítems de la compra y el total.</li>
           <li><strong>Anular:</strong> Revierte la compra y ajusta el inventario.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Proveedor inactivo":</strong> No se puede comprar a un proveedor desactivado.</li>
           <li><strong>"Cantidad inválida":</strong> Debe ser mayor a cero.</li>
           <li>Si anulas una compra, el stock de materias primas se ajusta automáticamente.</li></ul>` },
      { cat:"modulo", label:"Entregas", votes:0,
        q:"Entregas — Logística de envíos",
        a:`<p>El módulo <strong>Entregas</strong> gestiona la logística de reparto de pedidos.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Asignar repartidor:</strong> Vincula un repartidor a la entrega.</li>
           <li><strong>Cambiar estado:</strong> Pendiente → En ruta → Entregado.</li>
           <li><strong>Consultar:</strong> Mapa con las direcciones y filtros por repartidor y fecha.</li>
           <li><strong>Ver detalle:</strong> Dirección, teléfono del cliente y productos a entregar.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Sin repartidor disponible":</strong> No hay repartidores activos en ese momento.</li>
           <li><strong>"Dirección inválida":</strong> La dirección del cliente no está completa.</li>
           <li>Si el repartidor no inicia la ruta, verifica que tenga la app/notificaciones activas.</li></ul>` },
      { cat:"modulo", label:"Promociones", votes:0,
        q:"Promociones — Ofertas y descuentos",
        a:`<p>El módulo <strong>Promociones</strong> gestiona las ofertas comerciales.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar:</strong> Define nombre, tipo (descuento % / monto fijo / 2x1), fechas vigentes y productos incluidos.</li>
           <li><strong>Consultar:</strong> Tabla con promociones activas e inactivas.</li>
           <li><strong>Modificar:</strong> Edita las condiciones de la promoción.</li>
           <li><strong>Eliminar / Desactivar:</strong> Quita la promoción del catálogo activo.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Fechas inválidas":</strong> La fecha de fin debe ser posterior a la de inicio.</li>
           <li><strong>"Producto ya en otra promoción":</strong> Un producto no puede tener dos promociones activas simultáneas.</li>
           <li>Si una promoción no se aplica en el carrito, verifica que esté dentro de las fechas vigentes.</li></ul>` },
      { cat:"modulo", label:"Pagos", votes:0,
        q:"Pagos — Control financiero",
        a:`<p>El módulo <strong>Pagos</strong> registra los ingresos y cobros realizados.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar pago:</strong> Asocia el pago a un pedido, selecciona el método (efectivo, transferencia, punto) y el monto.</li>
           <li><strong>Consultar:</strong> Tabla con filtros por fecha, método y cliente.</li>
           <li><strong>Ver detalle:</strong> Muestra la información completa del pago.</li>
           <li><strong>Anular:</strong> Revierte el pago (solo si no está conciliado).</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Monto excede el total":</strong> El pago no puede ser mayor al total del pedido.</li>
           <li><strong>"Pedido ya pagado":</strong> El pedido ya tiene un pago registrado.</li>
           <li>Si el pago se queda en "Pendiente", verifica que la transferencia se haya recibido.</li></ul>` },
      { cat:"modulo", label:"Cuentas por Cobrar", votes:0,
        q:"Cuentas por Cobrar — Saldos pendientes",
        a:`<p>El módulo <strong>Cuentas por Cobrar</strong> da seguimiento a los saldos pendientes de los clientes.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Consultar:</strong> Tabla con clientes morosos, montos y días de vencimiento.</li>
           <li><strong>Registrar abono:</strong> Registra pagos parciales a una cuenta.</li>
           <li><strong>Ver detalle:</strong> Historial de abonos y saldo restante.</li>
           <li><strong>Cerrar cuenta:</strong> Marca la cuenta como saldada cuando el cliente paga todo.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Cliente sin deuda":</strong> El cliente no tiene cuentas pendientes.</li>
           <li><strong>"Abono mayor al saldo":</strong> El abono no puede exceder el saldo pendiente.</li>
           <li>Revisa regularmente las cuentas vencidas para gestionar cobros.</li></ul>` },
      { cat:"modulo", label:"Cuentas por Pagar", votes:0,
        q:"Cuentas por Pagar — Obligaciones con proveedores",
        a:`<p>El módulo <strong>Cuentas por Pagar</strong> controla las deudas con proveedores.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Consultar:</strong> Tabla con facturas pendientes, proveedor y fecha de vencimiento.</li>
           <li><strong>Registrar pago:</strong> Registra el pago de una factura.</li>
           <li><strong>Ver detalle:</strong> Información de la compra y estado de pago.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Factura ya pagada":</strong> La factura seleccionada ya tiene un pago registrado.</li>
           <li><strong>"Proveedor no encontrado":</strong> Verifica que el proveedor esté activo.</li></ul>` },
      { cat:"modulo", label:"Tasa Cambiaria", votes:0,
        q:"Tasa Cambiaria — Gestión de divisas",
        a:`<p>El módulo <strong>Tasa Cambiaria</strong> gestiona los tipos de cambio del día.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar:</strong> Ingresa la tasa del día para USD, EUR u otras divisas.</li>
           <li><strong>Consultar:</strong> Historial de tasas con fecha y usuario que la registró.</li>
           <li><strong>Modificar:</strong> Corrige la tasa si se ingresó mal.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Tasa duplicada":</strong> Ya existe una tasa registrada para esa fecha.</li>
           <li><strong>"Valor inválido":</strong> La tasa debe ser un número positivo.</li>
           <li>La tasa se usa en los precios del ecommerce y reportes financieros.</li></ul>` },
      { cat:"modulo", label:"Usuarios", votes:0,
        q:"Usuarios — Gestión de cuentas",
        a:`<p>El módulo <strong>Usuarios</strong> administra las cuentas de acceso al sistema.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar:</strong> Crea un nuevo usuario con nombre, correo, contraseña y rol.</li>
           <li><strong>Consultar:</strong> Tabla de usuarios activos e inactivos.</li>
           <li><strong>Modificar:</strong> Cambia datos del usuario, rol o imagen de perfil.</li>
           <li><strong>Restablecer contraseña:</strong> Envía un correo al usuario para que cree una nueva.</li>
           <li><strong>Eliminar:</strong> Desactiva el usuario (no lo borra).</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Correo ya registrado":</strong> Ese correo ya tiene una cuenta en el sistema.</li>
           <li><strong>"Nombre de usuario ya existe":</strong> El @usuario ya está en uso.</li>
           <li><strong>"Contraseña débil":</strong> Debe tener al menos 6 caracteres, 1 mayúscula y 1 punto.</li>
           <li>Si un usuario no puede acceder, verifica que esté activo (status = 1).</li></ul>` },
      { cat:"modulo", label:"Roles y Permisos", votes:0,
        q:"Roles y Permisos — Control de acceso",
        a:`<p>Este módulo configura los privilegios de cada tipo de usuario.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Roles:</strong> Registra, modifica o desactiva roles (Admin, Cliente, Repartidor, etc.).</li>
           <li><strong>Permisos:</strong> Asigna qué acciones (Consultar, Registrar, Modificar, Eliminar) puede hacer cada rol en cada módulo.</li>
           <li><strong>Accesos:</strong> Activa o desactiva módulos completos para cada rol.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Rol en uso":</strong> No se puede eliminar un rol que tenga usuarios asignados.</li>
           <li><strong>"Sin permisos":</strong> Si un usuario no puede ver un módulo, revisa sus accesos aquí.</li>
           <li>Los cambios de permisos afectan inmediatamente a todos los usuarios con ese rol.</li></ul>` },
      { cat:"modulo", label:"Bitácora", votes:0,
        q:"Bitácora — Registro de actividades",
        a:`<p>La <strong>Bitácora</strong> registra cronológicamente todas las acciones importantes del sistema.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Consultar:</strong> Tabla con filtros por fecha, usuario, módulo y tipo de acción.</li>
           <li><strong>Ver detalle:</strong> Muestra la descripción completa de la acción registrada.</li>
           <li><strong>Exportar:</strong> Descarga el registro en PDF o Excel para auditoría.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Sin resultados":</strong> Ajusta los filtros de fecha, puede que no haya registros en ese período.</li>
           <li>La bitácora es de solo lectura; no se pueden modificar ni eliminar registros.</li>
           <li>Úsala para auditar quién hizo qué y cuándo en el sistema.</li></ul>` },
      { cat:"modulo", label:"Notificaciones", votes:0,
        q:"Notificaciones — Alertas del sistema",
        a:`<p>El módulo <strong>Notificaciones</strong> muestra alertas automáticas para los usuarios.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Consultar:</strong> Lista de notificaciones recibidas, ordenadas por fecha.</li>
           <li><strong>Marcar como leída:</strong> Cambia el estado de "No leída" a "Leída".</li>
           <li><strong>Eliminar:</strong> Descarta notificaciones antiguas.</li>
           <li>Las notificaciones se generan automáticamente (stock bajo, pedidos nuevos, etc.).</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"No llegan notificaciones":</strong> Verifica tu correo registrado y la configuración de notificaciones.</li>
           <li>Las notificaciones importantes (stock crítico) no se pueden eliminar hasta que se resuelvan.</li></ul>` },
      { cat:"modulo", label:"Respaldos", votes:0,
        q:"Respaldos — Copias de seguridad",
        a:`<p>El módulo <strong>Respaldos</strong> gestiona las copias de seguridad de la base de datos.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Generar respaldo:</strong> Crea una copia completa de la base de datos al instante.</li>
           <li><strong>Descargar:</strong> Descarga un respaldo existente en formato SQL.</li>
           <li><strong>Restaurar:</strong> Restaura la base de datos desde un respaldo previo.</li>
           <li><strong>Programar:</strong> Configura respaldos automáticos diarios o semanales.</li>
           <li><strong>Consultar:</strong> Lista de respaldos generados con fecha, tamaño y tipo.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Espacio insuficiente":</strong> El servidor no tiene suficiente espacio para el respaldo.</li>
           <li><strong>"Error al generar":</strong> Verifica la conexión a la base de datos.</li>
           <li><strong>"Restauración fallida":</strong> Asegúrate de que el archivo SQL no esté corrupto.</li>
           <li>Solo el Superusuario y usuarios con permiso especial pueden generar y restaurar respaldos.</li></ul>` },
      { cat:"modulo", label:"Modulos", votes:0,
        q:"Módulos — Gestión de módulos del sistema",
        a:`<p>El módulo <strong>Módulos</strong> administra qué módulos están disponibles en el sistema.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Registrar:</strong> Agrega un nuevo módulo con nombre, ruta e ícono.</li>
           <li><strong>Consultar:</strong> Tabla con todos los módulos registrados y su estado.</li>
           <li><strong>Modificar:</strong> Cambia el nombre, ruta, ícono o descripción del módulo.</li>
           <li><strong>Activar / Desactivar:</strong> Habilita o deshabilita un módulo en todo el sistema.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Ruta duplicada":</strong> Ya existe un módulo con esa URL.</li>
           <li><strong>"No se puede desactivar":</strong> Algunos módulos son requeridos por el sistema.</li>
           <li>Desactivar un módulo afecta a todos los usuarios, no solo a un rol.</li></ul>` },
      { cat:"modulo", label:"Ecommerce", votes:0,
        q:"Ecommerce — Tienda online",
        a:`<p>El <strong>Ecommerce</strong> es la tienda online donde los clientes pueden hacer pedidos.</p>
           <p><strong>Acciones disponibles:</strong></p><ul>
           <li><strong>Ver productos:</strong> Catálogo de productos con precios, imágenes y promociones.</li>
           <li><strong>Agregar al carrito:</strong> Selecciona productos y cantidades.</li>
           <li><strong>Carrito de compras:</strong> Revisa los productos antes de confirmar.</li>
           <li><strong>Finalizar pedido:</strong> Confirma la dirección de entrega y el método de pago.</li>
           <li><strong>Ver promociones:</strong> Muestra ofertas y descuentos activos.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Producto agotado":</strong> El producto no tiene stock disponible.</li>
           <li><strong>"Error al agregar al carrito":</strong> Recarga la página e intenta de nuevo.</li>
           <li><strong>"No se puede procesar el pago":</strong> Verifica tu método de pago o contacta a soporte.</li>
            <li>Si el carrito se vacía solo, revisa tu conexión a internet.</li></ul>` },
      { cat:"modulo", label:"Clientes", votes:0,
        q:"Créditos — Crédito por tipo de cliente",
        a:`<p>El sistema maneja <strong>créditos</strong> según el <strong>tipo de cliente</strong>.</p>
           <p><strong>Tipos de cliente y su crédito:</strong></p><ul>
           <li><strong>Cliente Contado:</strong> Paga de inmediato, no aplica crédito.</li>
           <li><strong>Cliente Crédito:</strong> Tiene un límite de crédito asignado y días de plazo para pagar.</li></ul>
           <p><strong>¿Cómo funciona?</strong></p><ul>
           <li>Al registrar un cliente, seleccionas su <strong>tipo</strong> (Contado o Crédito).</li>
           <li>Si es <strong>Crédito</strong>, debes asignar un <strong>monto máximo</strong> y los <strong>días de plazo</strong>.</li>
           <li>Al hacer un pedido, el sistema valida que el monto no exceda el crédito disponible.</li>
           <li>Los pedidos a crédito se registran en <strong>Cuentas por Cobrar</strong> para su seguimiento.</li></ul>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Cliente sin crédito disponible":</strong> El cliente ya usó todo su límite de crédito o tiene cuentas vencidas.</li>
           <li><strong>"Tipo de cliente no válido":</strong> Solo se permite Contado o Crédito.</li>
           <li><strong>"Monto excede el límite de crédito":</strong> El pedido supera el crédito asignado al cliente.</li>
            <li>Para modificar el límite de crédito, ve a <strong>Clientes → Modificar</strong> y ajusta los campos de crédito.</li></ul>` },
      { cat:"modulo", label:"Pedidos", votes:0,
        q:"Ventas — Proceso de venta en pedidos",
        a:`<p>En el sistema, una <strong>venta</strong> se gestiona a través del módulo <strong>Pedidos</strong>.</p>
           <p><strong>¿Cómo se realiza una venta?</strong></p><ul>
           <li>Ve a <strong>Pedidos → Registrar</strong> y selecciona el cliente.</li>
           <li>Agrega los productos con sus cantidades; el sistema calcula subtotales y total.</li>
           <li>Si el cliente es de <strong>tipo Crédito</strong>, se valida su límite disponible.</li>
           <li>Si es <strong>Contado</strong>, el pago se procesa al registrar el pedido.</li>
           <li>Finaliza la venta y el stock se descuenta automáticamente.</li></ul>
           <p><strong>Estados de una venta:</strong> Pendiente → Aprobado → En preparación → Entregado</p>
           <p><strong>Errores comunes:</strong></p><ul>
           <li><strong>"Stock insuficiente":</strong> No hay suficiente producto para completar la venta.</li>
           <li><strong>"Sin promoción aplicable":</strong> La promoción no está vigente o no aplica al producto.</li>
           <li><strong>"Cliente sin crédito":</strong> El cliente crédito excedió su límite o tiene cuentas vencidas.</li>
           <li>Para ver el historial de ventas, consulta <strong>Pedidos</strong> con filtros por fecha y estado.</li></ul>` }
    ];

    const CARD_ICONS = {
      "Cuenta y acceso":"fa-user-lock","Uso general":"fa-compass","Soporte técnico":"fa-headset",
      "Dashboard":"fa-chart-pie","Categorías":"fa-tags","Productos":"fa-cubes",
      "Materias Primas":"fa-drumstick-bite","Producciones":"fa-industry","Clientes":"fa-users",
      "Proveedores":"fa-truck","Pedidos":"fa-shopping-cart","Compras":"fa-shopping-bag",
      "Entregas":"fa-truck-moving","Promociones":"fa-percent","Pagos":"fa-credit-card",
      "Cuentas por Cobrar":"fa-hand-holding-usd","Cuentas por Pagar":"fa-file-invoice-dollar",
      "Tasa Cambiaria":"fa-money-bill-wave","Usuarios":"fa-user-cog",
      "Roles y Permisos":"fa-shield-alt","Bitácora":"fa-clipboard-list",
      "Notificaciones":"fa-bell","Respaldos":"fa-database","Modulos":"fa-cubes",
      "Ecommerce":"fa-store"
    };
    const CARD_DESC = {
      "Cuenta y acceso":"Inicio de sesión, contraseña y seguridad de tu cuenta.",
      "Uso general":"Primeros pasos, navegación y cómo guardar tu trabajo.",
      "Soporte técnico":"Errores, fallas, sesión perdida y contacto con soporte.",
      "Dashboard":"Panel principal con indicadores, gráficos y acceso rápido.",
      "Categorías":"Clasifica productos con nombre, descripción e imagen.",
      "Productos":"Inventario completo: precio, stock, imágenes y tipo.",
      "Materias Primas":"Control de insumos con alertas de stock mínimo.",
      "Producciones":"Fabricación: inicia, finaliza o cancela producción.",
      "Clientes":"Registro, consulta y perfil con historial de pedidos.",
      "Proveedores":"Gestión de proveedores de materia prima.",
      "Pedidos":"Ciclo de venta: registrar, aprobar, entregar y facturar.",
      "Compras":"Adquisiciones a proveedores con ajuste de inventario.",
      "Entregas":"Logística de reparto con asignación de repartidores.",
      "Promociones":"Ofertas: descuento %, monto fijo y 2x1.",
      "Pagos":"Cobros: efectivo, transferencia y punto de venta.",
      "Cuentas por Cobrar":"Saldos pendientes de clientes y abonos.",
      "Cuentas por Pagar":"Deudas con proveedores y registro de pagos.",
      "Tasa Cambiaria":"Tipos de cambio del día para divisas.",
      "Usuarios":"Cuentas de acceso, roles y restablecer contraseña.",
      "Roles y Permisos":"Privilegios por rol en cada módulo.",
      "Bitácora":"Registro cronológico de actividades del sistema.",
      "Notificaciones":"Alertas automáticas de stock bajo y pedidos.",
      "Respaldos":"Copias de seguridad: generar, descargar y restaurar.",
      "Modulos":"Activa o desactiva módulos del sistema.",
      "Ecommerce":"Tienda online: catálogo, carrito y pedidos."
    };
    const THREAD_ICONS = [
      "fa-arrow-right","fa-key","fa-sign-out-alt","fa-compass","fa-book","fa-save",
      "fa-bug","fa-exclamation-triangle","fa-clock","fa-envelope",
      "fa-chart-line","fa-tag","fa-box","fa-cubes","fa-cog","fa-user","fa-truck",
      "fa-shopping-cart","fa-shopping-bag","fa-map-marker-alt","fa-gift","fa-credit-card",
      "fa-file-invoice-dollar","fa-file-invoice","fa-money-bill-wave","fa-user-cog",
      "fa-shield-alt","fa-history","fa-bell","fa-database","fa-store","fa-hand-holding-usd","fa-cash-register"
    ];

    const ayContainer = document.getElementById('ayudaThreads');
    let ti = 0;

    function ayRender(list){
      ayContainer.innerHTML = '';
      const groups = {};
      list.forEach(it => { (groups[it.label] = groups[it.label] || []).push(it); });
      const labels = Object.keys(groups);
      if(!labels.length) return;

      ti = 0;
      const grid = document.createElement('div');
      grid.className = 'ayuda-grid';
      labels.forEach((label, ci) => {
        const items = groups[label];
        const card = document.createElement('div');
        card.className = 'ayuda-card';
        card.style.animation = `fadeIn .3s ${ci * .04}s both`;
        const icon = CARD_ICONS[label] || 'fa-circle';
        const desc = CARD_DESC[label] || '';
        const threadsHtml = items.map(it => {
          const ticon = THREAD_ICONS[ti++ % THREAD_ICONS.length];
          return '<div class="ayuda-card-thread">' +
            '<div class="ayuda-tq">' +
              '<div class="ayuda-tq-icon"><i class="fa '+ticon+'"></i></div>' +
              '<div class="ayuda-tqtext">'+it.q+'</div>' +
              '<i class="fa fa-chevron-down ayuda-tarrow"></i>' +
            '</div>' +
            '<div class="ayuda-thread-answer"><div class="ayuda-thread-answer-inner">'+it.a+
              '<div class="ayuda-helpful"><span>¿Te pareció útil?</span>' +
                '<button class="ay-yes"><i class="fa fa-thumbs-up"></i> Sí</button>' +
                '<button class="ay-no"><i class="fa fa-thumbs-down"></i> No</button>' +
                '<span class="thanks">¡Gracias por tu opinión!</span>' +
              '</div>' +
            '</div></div></div>';
        }).join('');

        card.innerHTML =
          '<div class="ayuda-card-top">' +
            '<div class="ayuda-card-icon"><i class="fa '+icon+'"></i></div>' +
            '<div class="ayuda-card-info"><div class="ayuda-card-title">'+label+'</div>' +
            '<div class="ayuda-card-desc">'+desc+'</div></div>' +
          '</div>' +
          '<div class="ayuda-card-body"><div class="ayuda-card-body-inner">' + threadsHtml + '</div></div>';

        card.addEventListener('click', e => {
          const t = e.target.closest('.ayuda-card-thread');
          if(t){ e.stopPropagation(); t.classList.toggle('open'); return; }
          if(e.target.closest('.ayuda-helpful button')) return;
          card.classList.toggle('open');
          if(card.classList.contains('open'))
            setTimeout(() => card.scrollIntoView({behavior:'smooth',block:'nearest'}), 120);
        });
        card.querySelectorAll('.ay-yes').forEach(b => b.addEventListener('click', e => {
          e.stopPropagation(); const p = b.closest('.ayuda-helpful');
          p.querySelector('.ay-no').classList.remove('sel-no'); b.classList.add('sel-yes');
          p.querySelector('.thanks').style.display='inline';
        }));
        card.querySelectorAll('.ay-no').forEach(b => b.addEventListener('click', e => {
          e.stopPropagation(); const p = b.closest('.ayuda-helpful');
          p.querySelector('.ay-yes').classList.remove('sel-yes'); b.classList.add('sel-no');
          p.querySelector('.thanks').style.display='inline';
        }));
        grid.appendChild(card);
      });
      ayContainer.appendChild(grid);
    }
    ayRender(AYUDA_DATA);

    let ayCat = 'all';
    const aySearch = document.getElementById('ayudaSearch');
    const ayNores = document.getElementById('ayudaNores');
    const ayCount = document.getElementById('ayudaCount');
    function ayFilter(){
      const term = aySearch.value.trim().toLowerCase();
      const f = AYUDA_DATA.filter(d => (ayCat==='all'||d.cat===ayCat) && (!term || (d.q+' '+d.a).toLowerCase().includes(term)));
      ayRender(f);
      ayNores.style.display = f.length ? 'none' : 'block';
      ayCount.textContent = f.length ? (f.length === 1 ? '1 resultado encontrado' : f.length + ' resultados encontrados') : '';
    }
    document.getElementById('ayudaChips').addEventListener('click', e => {
      if(!e.target.classList.contains('ayuda-chip')) return;
      document.querySelectorAll('.ayuda-chip').forEach(c => c.classList.remove('active'));
      e.target.classList.add('active');
      ayCat = e.target.dataset.cat;
      ayFilter();
    });
    aySearch.addEventListener('input', ayFilter);

    // Scroll to top button
    window.addEventListener('scroll', () => {
      document.getElementById('btnScrollTop').classList.toggle('visible', window.scrollY > 400);
    });

    // Character counter
    const msgTextarea = document.querySelector('.ayuda-form textarea[name=mensaje]');
    const charCounter = document.getElementById('charCounter');
    msgTextarea.addEventListener('input', () => {
      const left = 1000 - msgTextarea.value.length;
      charCounter.textContent = left + ' caracteres disponibles';
      charCounter.className = 'char-counter' + (left < 100 ? ' warning' : '') + (left < 20 ? ' danger' : '');
    });

    // Auto-resize textarea
    msgTextarea.addEventListener('input', () => {
      msgTextarea.style.height = 'auto';
      msgTextarea.style.height = Math.max(msgTextarea.scrollHeight, 100) + 'px';
    });

    // Contact form
    document.getElementById('ayudaForm').addEventListener('submit', function(e){
      e.preventDefault();
      const btn = document.getElementById('btnEnviar');
      btn.disabled = true;
      btn.querySelector('span').textContent = 'Enviando…';
      const fd = new FormData(this);
      fetch('index.php?url=ayuda&action=contacto', { method:'POST', body:fd })
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            document.getElementById('ayudaOk').style.display = 'block';
            this.querySelector('textarea[name=mensaje]').value = '';
            msgTextarea.style.height = 'auto';
            charCounter.textContent = '1000 caracteres disponibles';
            charCounter.className = 'char-counter';
            setTimeout(() => document.getElementById('ayudaOk').style.display = 'none', 5000);
          } else {
            alert('Error: ' + (data.message || 'No se pudo enviar.'));
          }
        })
        .catch(() => alert('Error al enviar el mensaje.'))
        .finally(() => { btn.disabled = false; btn.querySelector('span').textContent = 'Enviar mensaje'; });
    });

    // Keyboard: Escape to close all
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        document.querySelectorAll('.ayuda-card.open').forEach(c => c.classList.remove('open'));
        document.querySelectorAll('.ayuda-card-thread.open').forEach(t => t.classList.remove('open'));
      }
    });

    // ── Deep-links desde el footer: abre/lleva a una parte de la Ayuda ──
    (function(){
      function irAlHash(){
        var h = location.hash || '';
        if(!h) return;
        var m = h.match(/^#q=(.+)$/);
        if(m){
          var term = decodeURIComponent(m[1].replace(/\+/g,' '));
          var s = document.getElementById('ayudaSearch');
          if(s){ s.value = term; s.dispatchEvent(new Event('input')); s.scrollIntoView({behavior:'smooth', block:'center'}); }
          return;
        }
        var el = document.getElementById(h.slice(1));
        if(el){ setTimeout(function(){ el.scrollIntoView({behavior:'smooth', block:'start'}); }, 250); }
      }
      window.addEventListener('load', irAlHash);
      window.addEventListener('hashchange', irAlHash);
    })();
    </script>
</body>
</html>
