<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$paginaActual = $paginaActual ?? '';
$usuarioLogueado = isset($_SESSION['s_usuario']);
?>
<link rel="stylesheet" href="assets/css/header.css">
<link rel="stylesheet" href="assets/css/navbar_publico.css">

<nav class="navbar navbar-expand-lg navbar-publico-tienda fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php?url=landing">
            <img src="assets/img/gastroclinica/logo.png" alt="Naty's">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublico" aria-controls="navbarPublico" aria-expanded="false" aria-label="Menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarPublico">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link <?php echo $paginaActual === 'landing' ? 'active' : ''; ?>" href="index.php?url=landing">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?url=landing#nosotros">Nosotros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $paginaActual === 'tienda' ? 'active' : ''; ?>" href="index.php?url=ecommerce">
                        <i class="fas fa-store me-1"></i>Tienda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?url=landing#aliado">Ser Aliado</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?url=landing#contacto">Contacto</a>
                </li>
                <?php require_once __DIR__ . '/carrito_navbar_item.php'; ?>
                <!-- Toggle Theme -->
                <li class="nav-item">
                    <div class="theme-toggle" id="theme-toggle" onclick="toggleTheme()" title="Modo oscuro/claro">
                        <i class="fa fa-moon"></i>
                        <div class="toggle-switch">
                            <div class="toggle-slider"></div>
                        </div>
                        <i class="fa fa-sun"></i>
                    </div>
                </li>
                <li class="nav-item">
                    <?php if ($usuarioLogueado): ?>
                        <a class="nav-link btn-nav-publico" href="index.php?url=dashboard">
                            <i class="fas fa-user me-2"></i>Mi cuenta
                        </a>
                    <?php else: ?>
                        <a class="nav-link btn-nav-publico" href="index.php?url=autenticator">
                            <i class="fas fa-user me-2"></i>Iniciar sesión
                        </a>
                    <?php endif; ?>
                </li>
            </ul>
        </div>
    </div>
</nav>

<?php require_once __DIR__ . '/carrito_modal.php'; ?>
<script src="assets/js/header.js"></script>
<script src="assets/js/theme-manager.js?v=2"></script>
