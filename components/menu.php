<?php
$_rol_nombre     = strtolower(trim($_SESSION['s_usuario']['rol_usuario'] ?? ''));
$_es_repartidor  = strpos($_rol_nombre, 'repartidor') !== false || strpos($_rol_nombre, 'delivery') !== false;
$_es_despachador = strpos($_rol_nombre, 'despachador') !== false;
$_es_finanzas    = strpos($_rol_nombre, 'finanz') !== false;
$_es_cliente     = !$_es_repartidor && !$_es_despachador && !$_es_finanzas
                   && (($_rol_nombre === 'usuario' || $_rol_nombre === 'cliente') || strpos($_rol_nombre, 'cliente') !== false);
$_es_admin       = !$_es_repartidor && !$_es_despachador && !$_es_finanzas && !$_es_cliente;
?>
<input type="hidden" id="s_usuario" value="<?php echo $_SESSION['s_usuario']['id_rol_usuario']; ?>">
<?php if ($_es_admin): ?>
<div class="wrapper">
    <!-- Sidebar -->
<div class="sidebar" style="background-color: #000000ff;">
  <div class="sidebar-logo">
    <!-- Logo Header -->
    <div class="logo-header" style="background-color: #000000ff; display: flex; justify-content: center; align-items: center; flex-direction: column; padding: 10px 0;">
      <a href="index.php?url=dashboard" class="logo" style="display: block; text-align: center;" aria-label="Ir al dashboard"><img src="assets/img/gastroclinica/logo.png" alt="Dra. Eddymar Pérez Martos" width="70" height="70" style="object-fit:contain;border-radius:50%;"></a>
      <div class="nav-toggle" style="margin-top: 15px;">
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
  <div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar-content">
      <ul class="nav nav-secondary">

        <!-- Accesos directos -->
        <li class="nav-item">
          <a href="index.php?url=dashboard">
            <i class="fas fa-home"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=ecommerce">
            <i class="fas fa-store"></i>
            <p>Ecommerce</p>
          </a>
        </li>

        <!-- Administración -->

        <li class="nav-item">
          <a data-bs-toggle="collapse" href="#socios">
            <i class="fa fa-handshake" aria-hidden="true"></i>
            <p>Socios</p>
            <span class="caret"></span>
          </a>
          <div class="collapse" id="socios">
            <ul class="nav nav-collapse">
              <li>
                <a href="index.php?url=clientes">
                  <i class="fa fa-users"></i>
                  <span class="sub-item">Clientes</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=proveedores">
                  <i class="fa fa-truck"></i>
                  <span class="sub-item">Proveedores</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <li class="nav-item">
          <a data-bs-toggle="collapse" href="#catalogo">
            <i class="fa fa-th-list" aria-hidden="true"></i>
            <p>Catálogo</p>
            <span class="caret"></span>
          </a>
          <div class="collapse" id="catalogo">
            <ul class="nav nav-collapse">
              <li>
                <a href="index.php?url=categorias">
                  <i class="fa fa-list-alt"></i>
                  <span class="sub-item">Categorías</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=productos">
                  <i class="fa fa-cubes"></i>
                  <span class="sub-item">Productos</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <li class="nav-item">
          <a data-bs-toggle="collapse" href="#inventario">
            <i class="fa fa-warehouse" aria-hidden="true"></i>
            <p>Inventario</p>
            <span class="caret"></span>
          </a>
          <div class="collapse" id="inventario">
            <ul class="nav nav-collapse">
              <li>
                <a href="index.php?url=materias">
                  <i class="fa fa-archive"></i>
                  <span class="sub-item">Materias Primas</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=producciones">
                  <i class="fa fa-industry"></i>
                  <span class="sub-item">Producciones</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <li class="nav-item">
          <a data-bs-toggle="collapse" href="#factura">
            <i class="fa fa-cart-arrow-down" aria-hidden="true"></i>
            <p>Comercial</p>
            <span class="caret"></span>
          </a>
          <div class="collapse" id="factura">
            <ul class="nav nav-collapse">
              <li>
                <a href="index.php?url=pedidos">
                  <i class="fas fa-shopping-basket"></i>
                    <span class="sub-item">Pedidos</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=entregas">
                  <i class="fa fa-map-marker-alt"></i>
                  <span class="sub-item">Entregas</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=compras">
                  <i class="fas fa-shopping-cart"></i>
                    <span class="sub-item">Compras</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=promociones">
                  <i class="fa fa-gift"></i>
                  <span class="sub-item">Promociones</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <!-- Finanzas -->
        <li class="nav-item">
          <a data-bs-toggle="collapse" href="#finanzasMenu">
            <i class="fa fa-coins"></i>
            <p>Finanzas</p>
            <span class="caret"></span>
          </a>
          <div class="collapse" id="finanzasMenu">
            <ul class="nav nav-collapse">
              <li>
                <a href="index.php?url=pagos">
                  <i class="fa fa-dollar-sign"></i>
                  <span class="sub-item">Pagos</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=cobrar">
                  <i class="fa fa-file-invoice-dollar"></i>
                  <span class="sub-item">Cuentas por Cobrar</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=pagar">
                  <i class="fa fa-receipt"></i>
                  <span class="sub-item">Cuentas por Pagar</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="nav-item">
          <a data-bs-toggle="collapse" href="#reportesMenu">
            <i class="fa fa-file-alt"></i>
            <p>Reportes</p>
            <span class="caret"></span>
          </a>
          <div class="collapse" id="reportesMenu">
            <ul class="nav nav-collapse">
              <li>
                <a href="index.php?url=reportes_generales">
                  <i class="fa fa-chart-bar"></i>
                  <span class="sub-item">Reportes Generales</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=reportes_estadisticos">
                  <i class="fa fa-chart-line"></i>
                  <span class="sub-item">Reportes Estadísticos</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=inteligencia">
                  <i class="fa fa-brain"></i>
                  <span class="sub-item">Inteligencia de Negocio</span>
                </a>
              </li>
            </ul>
          </div>
        </li>

        <li class="nav-item">
          <a data-bs-toggle="collapse" href="#configMenu">
            <i class="fa fa-sliders-h"></i>
            <p>Configuración</p>
            <span class="caret"></span>
          </a>
          <div class="collapse" id="configMenu">
            <ul class="nav nav-collapse">
              <li>
                <a href="index.php?url=tipos_clientes">
                  <i class="fa fa-user-tag"></i>
                  <span class="sub-item">Tipos de Clientes</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=notificaciones">
                  <i class="fas fa-bell"></i>
                  <span class="sub-item">Notificaciones</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=tasa">
                  <i class="fas fa-dollar"></i>
                  <span class="sub-item">Tasa Cambiaria</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=moneda">
                  <i class="fas fa-coins"></i>
                  <span class="sub-item">Monedas</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=unidades">
                  <i class="fas fa-ruler"></i>
                  <span class="sub-item">Unidades de Medida</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=camiones">
                  <i class="fa fa-truck"></i>
                  <span class="sub-item">Camiones</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=roles">
                  <i class="fas fa-user-shield"></i>
                  <span class="sub-item">Roles y Permisos</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=modulos">
                  <i class="fas fa-tag"></i>
                  <span class="sub-item">Modulos</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=usuarios">
                  <i class="fas fa-users"></i>
                  <span class="sub-item">Usuarios</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=bitacora">
                  <i class="fa fa-file-text"></i>
                  <span class="sub-item">Bitácora</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=manual">
                  <i class="fa fa-book-open"></i>
                  <span class="sub-item">Manual de Usuario</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=respaldos">
                  <i class="fas fa-database"></i>
                  <span class="sub-item">Respaldos</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
                    <li class="nav-item">
              <a href="index.php?url=ayuda">
                <i class="fas fa-question"></i>
                <p>Centro de Ayuda</p>
              </a>
            </li>
      </ul>
    </div>
  </div>
</div>
<?php if (strpos($_rol_nombre, 'super') === false): ?>
<!-- El filtro de menu por permisos NO aplica al Superusuario (acceso total) -->
<script src="assets/js/ajax/menu_ajax.js" defer></script>
<?php endif; ?>

<style>
/* Solo estilos para el sidebar - no afecta al resto de la página */
.sidebar {
  background-color: #000000ff !important;
}

.sidebar .logo-header {
  background-color: #000000ff !important;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  padding: 20px 0;
}

.sidebar .logo {
  display: block;
  text-align: center;
}

.sidebar .navbar-brand {
  display: block;
  margin: 0 auto;
  width: 90px !important;
  height: 90px !important;
  object-fit: contain !important;
}

.sidebar .nav-item > a {
  transition: all 0.2s ease;
  border-left: 3px solid transparent;
}

.sidebar .nav-item > a:hover {
  background-color: rgba(255, 255, 255, 0.05);
  border-left-color: #cc1d1d;
  color: #cc1d1d !important;
}

.sidebar .nav-item > a:hover i {
  color: #cc1d1d !important;
}

/* Override Kaiadmin: el icono se ponia morado (#6861ce) al pasar el mouse o al
   seleccionar/expandir un titulo del menu. Forzamos el rojo de la marca. */
.sidebar .nav.nav-secondary > .nav-item a:focus i,
.sidebar .nav.nav-secondary > .nav-item a:hover i,
.sidebar .nav.nav-secondary > .nav-item a[data-toggle="collapse"][aria-expanded="true"] i,
.sidebar .nav.nav-secondary > .nav-item a[data-bs-toggle="collapse"][aria-expanded="true"] i,
.sidebar[data-background-color="white"] .nav.nav-secondary > .nav-item a:focus i,
.sidebar[data-background-color="white"] .nav.nav-secondary > .nav-item a:hover i,
.sidebar[data-background-color="white"] .nav.nav-secondary > .nav-item a[data-toggle="collapse"][aria-expanded="true"] i,
.sidebar[data-background-color="white"] .nav.nav-secondary > .nav-item a[data-bs-toggle="collapse"][aria-expanded="true"] i {
  color: #cc1d1d !important;
}

.sidebar .nav-collapse a:hover {
  background-color: rgba(255, 255, 255, 0.03);
  color: #ffffff !important;
}

/* Scrollbar solo para el sidebar */
.sidebar-wrapper::-webkit-scrollbar {
  width: 5px;
}

.sidebar-wrapper::-webkit-scrollbar-track {
  background: #000000ff;
}

.sidebar-wrapper::-webkit-scrollbar-thumb {
  background: #000000ff;
  border-radius: 3px;
}

.sidebar-wrapper::-webkit-scrollbar-thumb:hover {
  background: #cc1d1d;
}
</style>
<?php endif; ?>



<?php if ($_es_cliente): ?>
<div class="wrapper">
<div class="sidebar sidebar-cliente" style="background-color: #000000;">
  <div class="sidebar-logo">
    <div class="logo-header" style="background-color: #000000; display: flex; justify-content: center; align-items: center; flex-direction: column; padding: 10px 0;">
      <a href="index.php?url=ecommerce" class="logo" style="display: block; text-align: center;" aria-label="Ir a la tienda"><img src="assets/img/gastroclinica/logo.png" alt="Dra. Eddymar Pérez Martos" width="70" height="70" style="object-fit:contain;border-radius:50%;"></a>
      <div class="nav-toggle" style="margin-top: 15px;">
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
  <div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar-content">
      <ul class="nav nav-secondary">
        <li class="nav-section">
          <span class="sidebar-mini-icon">
            <i class="fa fa-ellipsis-h"></i>
          </span>
          <h4 class="text-section"><i class="fa fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['s_usuario']['nombre_usuario'] ?? 'Cliente'); ?></h4>
        </li>
        <li class="nav-item">
          <a href="index.php?url=ecommerce">
            <i class="fas fa-store"></i>
            <p>Ecommerce</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=pedidos">
            <i class="fas fa-shopping-basket"></i>
            <p>Mis Pedidos</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=entregas">
            <i class="fa fa-map-marker-alt"></i>
            <p>Historial de Entregas</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=pagos">
            <i class="fa fa-dollar-sign"></i>
            <p>Mis Pagos</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=perfil&action=ver">
            <i class="fas fa-user-circle"></i>
            <p>Mi Perfil</p>
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>


<style>
.sidebar.sidebar-cliente {
  background-color: #000000 !important;
}
.sidebar.sidebar-cliente .logo-header {
  background-color: #000000 !important;
}
.sidebar.sidebar-cliente .nav-item > a,
.sidebar.sidebar-cliente .nav-section .text-section {
  color: #cccccc !important;
}
.sidebar.sidebar-cliente .nav-item > a i {
  color: #cccccc !important;
}
.sidebar.sidebar-cliente .nav-item > a {
  border-left: 3px solid transparent;
  transition: all 0.2s ease;
}
.sidebar.sidebar-cliente .nav-item > a:hover {
  background-color: rgba(255, 255, 255, 0.05) !important;
  border-left-color: #cc1d1d !important;
  color: #ffffff !important;
}
.sidebar.sidebar-cliente .nav-item > a:hover i {
  color: #cc1d1d !important;
}
.sidebar-wrapper::-webkit-scrollbar { width: 5px; }
.sidebar-wrapper::-webkit-scrollbar-track { background: #000000; }
.sidebar-wrapper::-webkit-scrollbar-thumb { background: #222; border-radius: 3px; }
.sidebar-wrapper::-webkit-scrollbar-thumb:hover { background: #cc1d1d; }
</style>
<?php endif; ?>

<?php if ($_es_despachador): ?>
<div class="wrapper">
<div class="sidebar sidebar-repartidor" style="background-color:#000000;">
  <div class="sidebar-logo">
    <div class="logo-header" style="background-color:#000000; display:flex; justify-content:center; align-items:center; flex-direction:column; padding:10px 0;">
      <a href="index.php?url=entregas" class="logo" style="display:block; text-align:center;" aria-label="Ir a entregas"><img src="assets/img/gastroclinica/logo.png" alt="Dra. Eddymar Pérez Martos" width="70" height="70" style="object-fit:contain;border-radius:50%;"></a>
      <div class="nav-toggle" style="margin-top:15px;">
        <button class="btn btn-toggle toggle-sidebar" aria-label="Abrir menú lateral"><i class="gg-menu-right"></i></button>
        <button class="btn btn-toggle sidenav-toggler" aria-label="Contraer menú lateral"><i class="gg-menu-left"></i></button>
      </div>
      <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
    </div>
  </div>
  <div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar-content">
      <ul class="nav nav-secondary">
        <li class="nav-section">
          <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
          <h4 class="text-section"><i class="fa fa-truck"></i> <?php echo htmlspecialchars($_SESSION['s_usuario']['nombre_usuario'] ?? 'Despachador'); ?></h4>
        </li>
        <li class="nav-item">
          <a href="index.php?url=entregas">
            <i class="fa fa-truck"></i>
            <p>Entregas</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=pedidos">
            <i class="fas fa-shopping-basket"></i>
            <p>Pedidos Asignados</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=clientes">
            <i class="fa fa-address-book"></i>
            <p>Directorio Clientes</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=perfil&action=ver">
            <i class="fas fa-user-circle"></i>
            <p>Mi Perfil</p>
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if ($_es_finanzas): ?>
<div class="wrapper">
<div class="sidebar sidebar-finanzas" style="background-color:#000000;">
  <div class="sidebar-logo">
    <div class="logo-header" style="background-color:#000000; display:flex; justify-content:center; align-items:center; flex-direction:column; padding:10px 0;">
      <a href="index.php?url=dashboard" class="logo" style="display:block; text-align:center;" aria-label="Ir al dashboard"><img src="assets/img/gastroclinica/logo.png" alt="Dra. Eddymar Pérez Martos" width="70" height="70" style="object-fit:contain;border-radius:50%;"></a>
      <div class="nav-toggle" style="margin-top:15px;">
        <button class="btn btn-toggle toggle-sidebar" aria-label="Abrir menú lateral"><i class="gg-menu-right"></i></button>
        <button class="btn btn-toggle sidenav-toggler" aria-label="Contraer menú lateral"><i class="gg-menu-left"></i></button>
      </div>
      <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
    </div>
  </div>
  <div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar-content">
      <ul class="nav nav-secondary">
        <li class="nav-section">
          <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
          <h4 class="text-section"><i class="fa fa-coins"></i> Finanzas</h4>
        </li>
        <li class="nav-item">
          <a data-bs-toggle="collapse" href="#cuentasFinanzas">
            <i class="fa fa-bank"></i>
            <p>Cuentas</p>
            <span class="caret"></span>
          </a>
          <div class="collapse" id="cuentasFinanzas">
            <ul class="nav nav-collapse">
              <li>
                <a href="index.php?url=cobrar">
                  <i class="fa fa-file-invoice-dollar"></i>
                  <span class="sub-item">Cuentas por Cobrar</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=pagar">
                  <i class="fa fa-receipt"></i>
                  <span class="sub-item">Cuentas por Pagar</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <li class="nav-item">
          <a href="index.php?url=pagos">
            <i class="fa fa-dollar-sign"></i>
            <p>Pagos</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=promociones">
            <i class="fa fa-gift"></i>
            <p>Promociones</p>
          </a>
        </li>
        <li class="nav-item">
          <a data-bs-toggle="collapse" href="#reportesFinanzas">
            <i class="fa fa-file-alt"></i>
            <p>Reportes</p>
            <span class="caret"></span>
          </a>
          <div class="collapse" id="reportesFinanzas">
            <ul class="nav nav-collapse">
              <li>
                <a href="index.php?url=reportes_generales">
                  <i class="fa fa-chart-bar"></i>
                  <span class="sub-item">Reportes Generales</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=reportes_estadisticos">
                  <i class="fa fa-chart-line"></i>
                  <span class="sub-item">Reportes Estadísticos</span>
                </a>
              </li>
              <li>
                <a href="index.php?url=inteligencia">
                  <i class="fa fa-brain"></i>
                  <span class="sub-item">Inteligencia de Negocio</span>
                </a>
              </li>
            </ul>
          </div>
        </li>
        <li class="nav-item">
          <a href="index.php?url=manual">
            <i class="fa fa-book-open"></i>
            <p>Manual de Usuario</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=ayuda">
            <i class="fa fa-circle-question"></i>
            <p>Centro de Ayuda</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=perfil&action=ver">
            <i class="fas fa-user-circle"></i>
            <p>Mi Perfil</p>
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>
<style>
.sidebar.sidebar-finanzas .nav-item > a:hover { border-left-color: #f59e0b !important; color: #f59e0b !important; }
.sidebar.sidebar-finanzas .nav-item > a:hover i { color: #f59e0b !important; }
</style>
<?php endif; ?>

<?php if ($_es_repartidor): ?>
<div class="wrapper">
<div class="sidebar sidebar-repartidor" style="background-color:#000000;">
  <div class="sidebar-logo">
    <div class="logo-header" style="background-color:#000000; display:flex; justify-content:center; align-items:center; flex-direction:column; padding:10px 0;">
      <a href="index.php?url=entregas" class="logo" style="display:block; text-align:center;" aria-label="Ir a entregas"><img src="assets/img/gastroclinica/logo.png" alt="Dra. Eddymar Pérez Martos" width="70" height="70" style="object-fit:contain;border-radius:50%;"></a>
      <div class="nav-toggle" style="margin-top:15px;">
        <button class="btn btn-toggle toggle-sidebar" aria-label="Abrir menú lateral"><i class="gg-menu-right"></i></button>
        <button class="btn btn-toggle sidenav-toggler" aria-label="Contraer menú lateral"><i class="gg-menu-left"></i></button>
      </div>
      <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
    </div>
  </div>
  <div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar-content">
      <ul class="nav nav-secondary">
        <li class="nav-section">
          <span class="sidebar-mini-icon">
            <i class="fa fa-ellipsis-h"></i>
          </span>
          <h4 class="text-section"><i class="fa fa-truck"></i> <?php echo htmlspecialchars($_SESSION['s_usuario']['nombre_usuario'] ?? 'Repartidor'); ?></h4>
        </li>
        <li class="nav-item">
          <a href="index.php?url=entregas">
            <i class="fa fa-truck"></i>
            <p>Mis Entregas</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=pedidos">
            <i class="fas fa-shopping-basket"></i>
            <p>Pedidos Asignados</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=clientes">
            <i class="fa fa-address-book"></i>
            <p>Directorio Clientes</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="index.php?url=perfil&action=ver">
            <i class="fas fa-user-circle"></i>
            <p>Mi Perfil</p>
          </a>
        </li>
        <li class="nav-item" style="margin-top: 20px;">
          <a href="index.php?url=autenticator&action=cerrar" style="display: flex; align-items: center; padding: 10px 15px; color: #dc3545; text-decoration: none; transition: all 0.2s ease;">
            <i class="fas fa-sign-out-alt" style="margin-right: 10px; width: 20px; text-align: center;"></i>
            <p style="margin: 0; font-size: 13px;">Cerrar Sesión</p>
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>

<style>
.sidebar.sidebar-repartidor {
  background-color: #000000 !important;
}
.sidebar.sidebar-repartidor .logo-header {
  background-color: #000000 !important;
}
.sidebar.sidebar-repartidor .nav-item > a,
.sidebar.sidebar-repartidor .nav-section .text-section {
  color: #cccccc !important;
}
.sidebar.sidebar-repartidor .nav-item > a:hover {
  background-color: rgba(255,255,255,0.06) !important;
  border-left-color: #ffffff !important;
  color: #ffffff !important;
}
.sidebar.sidebar-repartidor .nav-item > a:hover i {
  color: #ffffff !important;
}
</style>
<?php endif; ?>

<style>
/* Fix global (todos los roles): el tema en modo claro pinta de rojo el
   encabezado del sidebar; se fuerza el negro de la marca en cualquier sidebar */
.sidebar,
.sidebar .logo-header,
.sidebar .sidebar-logo {
  background-color: #000000 !important;
}
</style>
