<!-- End Sidebar -->
<?php
require_once "components/links.php";
//require_once "components/scripts.php";
require_once "components/alerts.php";

// Cargar modelo de roles si hay sesion activa
$roles_disponibles = [];
if (isset($_SESSION['s_usuario'])) {
    $perfilModel = new \App\Natys\Models\Rol();
    $roles_disponibles = $perfilModel->manejarAccion('obtenerRoles', null);
}

// Funcion para obtener icono segun nombre de rol
function getIconoRol($nombre_rol) {
    $nombre_lower = strtolower($nombre_rol);
    if (strpos($nombre_lower, 'admin') !== false) return 'fa-user-shield';
    if (strpos($nombre_lower, 'super') !== false) return 'fa-crown';
    if (strpos($nombre_lower, 'gerente') !== false || strpos($nombre_lower, 'manager') !== false) return 'fa-user-tie';
    if (strpos($nombre_lower, 'vendedor') !== false || strpos($nombre_lower, 'ventas') !== false) return 'fa-store';
    if (strpos($nombre_lower, 'despachador') !== false) return 'fa-truck';
    if (strpos($nombre_lower, 'finanz') !== false) return 'fa-coins';
    if (strpos($nombre_lower, 'cliente') !== false || strpos($nombre_lower, 'customer') !== false) return 'fa-user';
    if (strpos($nombre_lower, 'cajero') !== false || strpos($nombre_lower, 'cashier') !== false) return 'fa-cash-register';
    return 'fa-user-circle';
}
?>
<?php
// El asistente IA está disponible para todos los usuarios autenticados.
// Su alcance se limita según el rol en api/chatbot.php y en el servicio Python.
if (!empty($_SESSION['s_usuario']['id_usuario'])):
    require_once "components/chatbot.php";
endif;
?>

<!-- CSS del Header -->
<link rel="stylesheet" href="assets/css/header.css">

<style>
    .main-header {
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }
    .main-panel {
        padding-top: 0 !important;
        /* Layout en columna para que el footer quede siempre al fondo
           y no "se suba" dejando espacio vacío en páginas con poco contenido */
        display: flex !important;
        flex-direction: column !important;
        height: auto !important;
        min-height: 100vh !important;
    }
    /* Empuja el footer al fondo cuando el contenido es corto */
    .main-panel .natys-footer {
        margin-top: auto;
    }

    /* Header BLANCO con elementos grises en modo claro (menos rojo) */
    body:not(.dark-mode) .navbar-header {
        background: #ffffff !important;
        border-bottom: 1px solid #e5e7eb !important;
    }
    body:not(.dark-mode) .main-header-logo .logo-header {
        background: #ffffff !important;
        border-bottom: 1px solid #e5e7eb !important;
    }
    body:not(.dark-mode) .mobile-menu-header {
        background: linear-gradient(135deg, #cc1d1d 0%, #8b1515 100%) !important;
    }
    /* Modo oscuro: header negro */
    body.dark-mode .navbar-header {
        background: #000000 !important;
        border-bottom: 1px solid rgba(255,255,255,0.08) !important;
    }
    body.dark-mode .main-header-logo .logo-header {
        background: #000000 !important;
    }

    /* === Modo claro: textos e iconos del navbar en gris (no blanco) === */
    body:not(.dark-mode) .navbar-header .navbar-nav .nav-link,
    body:not(.dark-mode) .navbar-header .navbar-nav .nav-link i,
    body:not(.dark-mode) .navbar-header .btn-toggle,
    body:not(.dark-mode) .navbar-header .btn-toggle i {
        color: #4b5563 !important;
    }
    body:not(.dark-mode) .navbar-header .navbar-nav .nav-link:hover,
    body:not(.dark-mode) .navbar-header .navbar-nav .nav-link:hover i,
    body:not(.dark-mode) .navbar-header .btn-toggle:hover i {
        color: #cc1d1d !important;
    }
    /* Tasas (USDT/BCV) legibles en claro */
    body:not(.dark-mode) .dolar_group {
        background: #f3f4f6 !important;
        border: 1px solid #e5e7eb !important;
    }
    body:not(.dark-mode) .dolar_group .tasa_text,
    body:not(.dark-mode) .dolar_group .valor_text { color: #374151 !important; }
    /* Perfil (nombre y correo) legibles en claro */
    body:not(.dark-mode) .profile-username,
    body:not(.dark-mode) .profile-username .fw-bold { color: #1f2937 !important; }
    body:not(.dark-mode) .profile-username small { color: #6b7280 !important; }
    /* Toggles del logo-header en claro */
    body:not(.dark-mode) .main-header-logo .logo-header .btn-toggle i,
    body:not(.dark-mode) .main-header-logo .topbar-toggler i { color: #4b5563 !important; }

    /* Espaciado superior — separa el contenido del header en todos los módulos */
    .page-inner {
        padding-top: 60px !important;
    }
    .container-fluid.px-4 {
        padding-top: 0 !important;
    }
    .navbar-header .navbar-brand img {
        width: 60px !important;
        height: 60px !important;
    }
    .navbar-header .navbar-nav {
        gap: 0.5rem !important;
    }
    .navbar-header .navbar-nav .nav-link,
    .navbar-header .navbar-nav .btn {
        color: #ffffff !important;
    }

    /* ── Modal selector de idioma ── */
    .idioma-bandera {
        font-size: 26px;
        line-height: 1;
    }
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
    body.dark-mode #idiomaModal .modal-content {
        background: #2b2d31;
        color: #e0e0e0;
    }
    body.dark-mode #idiomaModal .text-muted { color: #9ca3af !important; }
    body.dark-mode .idioma-item {
        background: #23252a;
        border-color: #444 !important;
        color: #e0e0e0;
    }
    body.dark-mode .idioma-item h6 { color: #e0e0e0; }
    body.dark-mode .idioma-item:hover {
        background: #3a3a3a;
        border-color: #ff6b6b !important;
    }
    body.dark-mode .idioma-item.idioma-activa {
        background: #3a1a1e;
        border-color: #cc1d1d !important;
    }
</style>

<!-- Menú Móvil Superpuesto -->
<div id="mobileMenuOverlay" class="mobile-menu-overlay">
    <div class="mobile-menu-content">
        <div class="mobile-menu-header">
            <h3 class="mobile-menu-title">Menú de Módulos</h3>
            <button class="mobile-menu-close" onclick="toggleMobileMenu()" aria-label="Cerrar menú">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="mobile-menu-body">
            <ul class="mobile-menu-list">
                <?php
                $_h_rol = strtolower(trim($_SESSION['s_usuario']['rol_usuario'] ?? ''));
                $_h_es_repartidor = strpos($_h_rol, 'repartidor') !== false;
                $_h_es_cliente    = !$_h_es_repartidor && (($_h_rol === 'usuario' || $_h_rol === 'cliente') || strpos($_h_rol, 'cliente') !== false);
                ?>
                <?php if ($_h_es_cliente): ?>
                    <!-- Menú móvil CLIENTE -->
                    <li class="mobile-menu-item">
                        <a href="index.php?url=ecommerce">
                            <i class="fas fa-store"></i>
                            <span>Ecommerce</span>
                        </a>
                    </li>
                    <li class="mobile-menu-item">
                        <a href="index.php?url=pedidos">
                            <i class="fas fa-shopping-basket"></i>
                            <span>Mis Pedidos</span>
                        </a>
                    </li>
                    <li class="mobile-menu-item">
                        <a href="index.php?url=entregas">
                            <i class="fa fa-map-marker-alt"></i>
                            <span>Historial de Entregas</span>
                        </a>
                    </li>
                    <li class="mobile-menu-item">
                        <a href="index.php?url=perfil&action=ver">
                            <i class="fas fa-user-circle"></i>
                            <span>Mi Perfil</span>
                        </a>
                    </li>
                    <li class="mobile-menu-item">
                        <a href="index.php?url=autenticator&action=cerrar">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Cerrar Sesión</span>
                        </a>
                    </li>
                <?php elseif ($_h_es_repartidor): ?>
                    <!-- Menú móvil REPARTIDOR -->
                    <li class="mobile-menu-section">
                        <span class="mobile-menu-section-title"><i class="fa fa-dolly"></i> Logística</span>
                    </li>
                    <li class="mobile-menu-item">
                        <a href="index.php?url=entregas">
                            <i class="fa fa-truck"></i>
                            <span>Mis Entregas</span>
                        </a>
                    </li>
                    <li class="mobile-menu-item">
                        <a href="index.php?url=pedidos">
                            <i class="fas fa-shopping-basket"></i>
                            <span>Pedidos Asignados</span>
                        </a>
                    </li>
                    <li class="mobile-menu-section">
                        <span class="mobile-menu-section-title"><i class="fa fa-users"></i> Clientes</span>
                    </li>
                    <li class="mobile-menu-item">
                        <a href="index.php?url=clientes">
                            <i class="fa fa-address-book"></i>
                            <span>Directorio Clientes</span>
                        </a>
                    </li>
                    <li class="mobile-menu-section">
                        <span class="mobile-menu-section-title"><i class="fa fa-user-circle"></i> Mi Cuenta</span>
                    </li>
                    <li class="mobile-menu-item">
                        <a href="index.php?url=perfil&action=ver">
                            <i class="fa fa-id-card"></i>
                            <span>Mi Perfil</span>
                        </a>
                    </li>
                    <li class="mobile-menu-item">
                        <a href="index.php?url=autenticator&action=cerrar">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Cerrar Sesión</span>
                        </a>
                    </li>
                <?php else: ?>
                <li class="mobile-menu-item">
                    <a href="index.php?url=dashboard">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=ecommerce">
                        <i class="fas fa-store"></i>
                        <span>Ecommerce</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=notificaciones">
                        <i class="fas fa-bell"></i>
                        <span>Notificaciones</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=tasa">
                        <i class="fas fa-dollar"></i>
                        <span>Tasa Cambiaria</span>
                    </a>
                </li>
                <li class="mobile-menu-section">
                    <span class="mobile-menu-section-title"><i class="fa fa-briefcase"></i> Administración</span>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=tipos_clientes">
                        <i class="fa fa-user-tag"></i>
                        <span>Tipos de Clientes</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=clientes">
                        <i class="fa fa-users"></i>
                        <span>Clientes</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=categorias">
                        <i class="fa fa-list-alt"></i>
                        <span>Categorías</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=productos">
                        <i class="fa fa-cubes"></i>
                        <span>Productos</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=materias">
                        <i class="fa fa-archive"></i>
                        <span>Materias Primas</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=producciones">
                        <i class="fa fa-industry"></i>
                        <span>Producciones</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=proveedores">
                        <i class="fa fa-truck"></i>
                        <span>Proveedores</span>
                    </a>
                </li>
                <li class="mobile-menu-section">
                    <span class="mobile-menu-section-title"><i class="fa fa-file-invoice"></i> Facturación / Órdenes</span>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=pedidos">
                        <i class="fas fa-shopping-basket"></i>
                        <span>Pedidos</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=compras">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Compras</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=promociones">
                        <i class="fa fa-gift"></i>
                        <span>Promociones</span>
                    </a>
                </li>
                <li class="mobile-menu-section">
                    <span class="mobile-menu-section-title"><i class="fa fa-dollar-sign"></i> Finanzas</span>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=pagos">
                        <i class="fa fa-dollar-sign"></i>
                        <span>Pagos</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=cobrar">
                        <i class="fa fa-file-invoice-dollar"></i>
                        <span>Cuentas por Cobrar</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=pagar">
                        <i class="fa fa-receipt"></i>
                        <span>Cuentas por Pagar</span>
                    </a>
                </li>
                <li class="mobile-menu-section">
                    <span class="mobile-menu-section-title"><i class="fa fa-dolly"></i> Logística</span>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=entregas">
                        <i class="fa fa-map-marker-alt"></i>
                        <span>Entregas</span>
                    </a>
                </li>
                <li class="mobile-menu-section">
                    <span class="mobile-menu-section-title"><i class="fa fa-cog"></i> Configuración</span>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=roles">
                        <i class="fas fa-user-shield"></i>
                        <span>Roles y Permisos</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=usuarios">
                        <i class="fas fa-users"></i>
                        <span>Usuarios</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=bitacora">
                        <i class="fa fa-file-text"></i>
                        <span>Bitácora</span>
                    </a>
                </li>
                <li class="mobile-menu-section">
                    <span class="mobile-menu-section-title"><i class="fa fa-file-word"></i> Documentos</span>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=reportes_generales">
                        <i class="fa fa-chart-bar"></i>
                        <span>Reportes Generales</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=reportes_estadisticos">
                        <i class="fa fa-chart-line"></i>
                        <span>Reportes Estadísticos</span>
                    </a>
                </li>
                <li class="mobile-menu-section">
                    <span class="mobile-menu-section-title"><i class="fa fa-question-circle"></i> Ayuda</span>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=manual">
                        <i class="fa fa-book-open"></i>
                        <span>Manual de Usuario</span>
                    </a>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=ayuda">
                        <i class="fa fa-circle-question"></i>
                        <span>Centro de Ayuda</span>
                    </a>
                </li>
                <li class="mobile-menu-section">
                    <span class="mobile-menu-section-title"><i class="fas fa-shield-alt"></i> Seguridad</span>
                </li>
                <li class="mobile-menu-item">
                    <a href="index.php?url=respaldos">
                        <i class="fas fa-database"></i>
                        <span>Respaldos</span>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<div class="main-panel">
    <div class="main-header">
        <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
                <a href="index.php?url=dashboard" class="logo">
                    <img src="assets/img/gastroclinica/logo.png" width="100" alt="Dra. Eddymar Pérez Martos" class="navbar-brand" height="20" style="object-fit: contain;" />
                </a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar" aria-label="Abrir menú lateral">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler" aria-label="Contraer menú lateral">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more" aria-label="Más opciones">
                    <i class="gg-more-vertical-alt"></i>
                </button>
            </div>
            <!-- End Logo Header -->
        </div>
        <!-- Navbar Header -->
        <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
            <div class="container-fluid">
                <!-- Botones de toggle para menú móvil -->
                <div class="nav-toggle-mobile">
                    <button class="btn btn-toggle toggle-sidebar" aria-label="Abrir menú lateral">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler" aria-label="Contraer menú lateral">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <div class="d-flex align-items-center">
                    <a href="<?php echo (isset($_SESSION['s_usuario']['id_rol_usuario']) && $_SESSION['s_usuario']['id_rol_usuario'] == 1) ? 'index.php?url=dashboard' : 'index.php?url=ecommerce'; ?>" class="navbar-brand d-flex align-items-center text-decoration-none me-3">
                        <img src="assets/img/gastroclinica/logo.png" alt="Dra. Eddymar Pérez Martos" width="80" height="80" class="me-2" style="border-radius: 8px; object-fit: contain;">
                    </a>
                </div>
                <ul class="navbar-nav topbar-nav align-items-center">
                    <?php if (isset($_SESSION['s_usuario']['id_rol_usuario']) && $_SESSION['s_usuario']['id_rol_usuario'] != 1): ?>
                    <li class="nav-item me-3">
                        <a href="index.php?url=ecommerce" class="btn btn-sm" style="background: linear-gradient(135deg, #cc1d1d 0%, #8b1515 100%); border: none; padding: 10px 20px; font-size: 0.9rem; color: white; border-radius: 25px; box-shadow: 0 2px 8px rgba(204, 29, 29, 0.3); transition: all 0.3s ease;">
                            <i class="fas fa-store me-1"></i>E-commerce
                        </a>
                    </li>
                <?php endif; ?>
                    <li class="me-3">
                        <span class="dolar_group">
                            <span class="tasa_text">USDT <span id="binance_value">…</span></span>
                            <span class="tasa_text" style="opacity:.5;margin:0 4px;">|</span>
                            <span class="tasa_text">BCV <span id="dolar_value">…</span></span>
                        </span>
                    </li>
                    <li class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false" aria-haspopup="true" aria-label="Buscar">
                            <i class="fa fa-search"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-search animated fadeIn">
                            <form class="navbar-left navbar-form nav-search">
                                <div class="input-group">
                                    <input type="text" placeholder="Search ..." class="form-control" aria-label="Buscar" />
                                </div>
                            </form>
                        </ul>
                    </li>
                    
                    <!-- Carrito Dropdown -->
                    <li class="nav-item topbar-icon dropdown hidden-caret">
                        <a class="nav-link dropdown-toggle cart-icon" href="#" id="cartDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Mi carrito">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                            <span class="cart-badge" id="headerCartCount">0</span>
                        </a>
                        <ul class="dropdown-menu cart-dropdown animated fadeIn" aria-labelledby="cartDropdown" id="cartDropdownMenu">
                            <li>
                                <div class="cart-header">
                                    <span><i class="fas fa-shopping-cart me-2"></i>Mi Carrito</span>
                                    <button class="btn-vaciar" onclick="vaciarCarritoHeader()">
                                        <i class="fas fa-trash-alt me-1"></i>Vaciar
                                    </button>
                                </div>
                            </li>
                            <li>
                                <div class="cart-items" id="cartItemsList">
                                    <div class="cart-empty">
                                        <i class="fas fa-shopping-cart"></i>
                                        <p>Tu carrito está vacío</p>
                                        <small>¡Agrega algunos productos!</small>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div style="padding: 8px 12px;">
                                    <a href="index.php?url=carrito" class="btn-cart-checkout" style="display:block;text-align:center;text-decoration:none;background:#343a40;">
                                        <i class="fas fa-shopping-bag me-2"></i>Ver carrito
                                    </a>
                                </div>
                            </li>
                            <li>
                                <div class="cart-footer" id="cartFooter" style="display: none;">
                                    <div class="cart-total">
                                        <span>Total:</span>
                                        <span id="headerCartTotal">$0.00</span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </li>

                    <!-- Notificaciones -->
                    <li class="nav-item topbar-icon dropdown hidden-caret">
                        <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Notificaciones">
                            <i class="fa fa-bell"></i>
                            <span class="notification" id="notificationBadge">0</span>
                        </a>
                        <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
                            <li>
                                <div class="dropdown-title" style="display:flex;justify-content:space-between;align-items:center;">
                                    <span>Tienes <span id="notificationCount">0</span> nuevas</span>
                                    <button type="button" onclick="marcarTodasComoVistas()" style="background:transparent;border:none;color:#dc3545;font-size:11px;padding:0 4px;cursor:pointer;white-space:nowrap;" title="Marcar todas como leídas">
                                        <i class="fa fa-check-double"></i> Leer todas
                                    </button>
                                </div>
                            </li>
                            <li>
                                <div class="notif-scroll scrollbar-outer">
                                    <div class="notif-center" id="notificationList">
                                        <div class="text-center py-4" id="noNotifications">
                                            <i class="fas fa-bell-slash fa-2x text-muted mb-2"></i>
                                            <p class="text-muted">No tienes notificaciones nuevas</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <a class="see-all" href="index.php?url=notificaciones">
                                    Ver todas las notificaciones<i class="fa fa-angle-right"></i>
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    <!-- Toggle Theme -->
                    <li class="nav-item topbar-icon dropdown hidden-caret">
                        <button id="theme-toggle" type="button" class="btn btn-toggle theme-toggle-nav" title="Modo oscuro/claro" aria-label="Modo oscuro/claro" onclick="toggleTheme()">
                            <i class="fas fa-moon"></i>
                        </button>
                    </li>

                    <!-- Indicador de Simulación de Rol -->
                    <?php if (isset($_SESSION['simulando_rol']) && $_SESSION['simulando_rol'] === true): ?>
                    <li class="nav-item topbar-icon dropdown hidden-caret">
                        <button type="button" class="btn btn-toggle" style="background: #ff9800 !important; border: 1px solid #f57c00 !important; color: white !important;" onclick="restaurarRolOriginal()" title="Volver a tu rol original">
                            <i class="fas fa-undo me-2"></i>
                            <span style="font-size: 12px; font-weight: 600;">Volver a <?php echo htmlspecialchars($_SESSION['rol_original']['rol_usuario'] ?? 'Admin'); ?></span>
                        </button>
                    </li>
                    <?php endif; ?>
                    
                    <!-- Perfil Usuario -->
                    <li class=" topbar-user dropdown hidden-caret" style="margin-right: 1.5rem;">
                        <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                            <div class="avatar-sm">
                                <img src="<?php
                                if (!empty($_SESSION['s_usuario']['img_usuario']) && file_exists($_SESSION['s_usuario']['img_usuario'])) {
                                    echo ($_SESSION['s_usuario']['img_usuario']);
                                } else {
                                    echo 'assets/img/perfiles/default.png';
                                }
                                ?>" alt="Foto de perfil" width="40" height="40" class="avatar-img rounded-circle" id="headerAvatarImg" />
                            </div>
                            <div class="profile-username d-flex flex-column">
                                <span class="fw-bold"><?php echo $_SESSION['s_usuario']['nombre_usuario']?></span>
                                <small style="font-size: 0.75rem; color: rgba(255,255,255,0.88);"><?php echo $_SESSION['s_usuario']['email_usuario']?></small>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-user animated fadeIn">
                            <div class="dropdown-user-scroll scrollbar-outer">
                                <li>
                                    <a class="dropdown-item" href="index.php?url=perfil&action=ver#panel-perfil"><i class="fas fa-user-circle me-2"></i>Mi Perfil</a>
                                    <a class="dropdown-item" href="index.php?url=perfil&action=ver#panel-datos"><i class="fas fa-id-card me-2"></i>Datos Personales</a>
                                    <a class="dropdown-item" href="index.php?url=perfil&action=ver#panel-credito"><i class="fas fa-coins me-2"></i>Cr&eacute;dito y Balance</a>
                                    <a class="dropdown-item" href="index.php?url=perfil&action=ver#panel-seguridad"><i class="fas fa-shield-alt me-2"></i>Seguridad</a>
                                    <div class="dropdown-divider"></div>

                                    <!-- Botón Ver como - Modal -->
                                    <?php if (!$_h_es_cliente && !$_h_es_repartidor): ?>
                                    <a class="dropdown-item" href="#" onclick="abrirModalVerComo(); return false;">
                                        <i class="fas fa-eye me-2"></i>Ver como
                                    </a>
                                    <?php endif; ?>

                                    <!-- Selector de Idioma (abre modal) -->
                                    <a class="dropdown-item" href="#" onclick="abrirModalIdioma(); return false;">
                                        <i class="fas fa-globe me-2"></i>Idioma
                                    </a>

                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="index.php?url=autenticator&action=cerrar"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a>
                                </li>
                            </div>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End Navbar -->
    </div>

<!-- Modal del Carrito -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #cc1d1d 0%, #8b1515 100%); color: white;">
                <h5 class="modal-title" id="cartModalLabel">
                    <i class="fas fa-shopping-cart me-2"></i>Mi Carrito de Compras
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="cartModalBody">
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                    <h5>Tu carrito está vacío</h5>
                    <p class="text-muted">¡Agrega algunos productos para continuar!</p>
                </div>
            </div>
            <div class="modal-footer" id="cartModalFooter" style="display: none;">
                <!-- Se llena dinámicamente -->
            </div>
        </div>
    </div>
</div>

<!-- Modal Ver como -->
<div class="modal fade" id="verComoModal" tabindex="-1" aria-labelledby="verComoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #cc1d1d 0%, #8b1515 100%); color: white;">
                <h5 class="modal-title" id="verComoModalLabel">
                    <i class="fas fa-eye me-2"></i>Ver como
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Selecciona un rol para simular la vista del sistema:</p>
                <div class="list-group" id="rolesList">
                    <?php foreach ($roles_disponibles as $rol): ?>
                    <?php if ($rol['id_rol'] == $_SESSION['s_usuario']['id_rol_usuario']) continue; ?>
                    <?php if (stripos($rol['nombre_rol'], 'repartidor') !== false) continue; ?>
                    <a href="#" class="list-group-item list-group-item-action d-flex align-items-center" onclick="simularVista(<?php echo $rol['id_rol']; ?>, '<?php echo htmlspecialchars($rol['nombre_rol']); ?>'); return false;">
                        <div class="me-3">
                            <i class="fas <?php echo getIconoRol($rol['nombre_rol']); ?> fa-2x text-danger"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($rol['nombre_rol']); ?></h6>
                            <small class="text-muted">Simular vista como <?php echo htmlspecialchars($rol['nombre_rol']); ?></small>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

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

<!-- JavaScript del Header -->
<script src="assets/js/header.js" defer></script>
<!-- Selector de idioma (Español / English / 中文 / 普通话 / 日本語) -->
<script src="assets/js/i18n.js" defer></script>