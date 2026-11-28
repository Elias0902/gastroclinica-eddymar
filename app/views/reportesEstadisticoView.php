<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Reportes Estadísticos - Sistema Larense</title>
    <?php require_once 'components/links.php'; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/stylesModules/reportes_estadisticos.css" />
    <!-- En el <head> o antes de cerrar el <body> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body>
    <?php require_once 'components/menu.php'; ?>
    <?php require_once 'components/header.php'; ?>

    <!-- Espaciado superior para evitar choque con header -->
    <div style="padding-top: 60px;"></div>

    <div class="container-fluid px-4" style="margin-top: 0;">
        <div class="page-inner estadisticos-panel">

            <div class="page-header-custom mb-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle me-3 estadisticos-icon-header">
                            <i class="fa fa-chart-pie"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0 text-dark">Reportes Estadísticos</h3>
                            <nav aria-label="breadcrumb" class="mt-1">
                                <ol class="breadcrumb mb-0 estadisticos-breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php?url=dashboard"><i class="icon-home"></i></a></li>
                                    <li class="breadcrumb-item"><a href="index.php?url=reportes_generales">Reportes Generales</a></li>
                                    <li class="breadcrumb-item active">Estadísticos</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    <button id="tour-btn-ayuda" onclick="iniciarTour()" class="btn btn-dark shadow-sm ms-2" style="border-radius: 50%; width: 42px; height: 42px;" title="Ayuda / Recorrido guiado"><i class="fa fa-question"></i></button>
                </div>
            </div>

            <div class="estadisticos-hero mb-4">
                <h2 class="h5 fw-bold mb-2"><i class="fa fa-chart-line me-2"></i>Panel de indicadores por módulo</h2>
                <p class="mb-0 small opacity-90">Selecciona un módulo para cargar sus métricas vía AJAX. Cada tarjeta consulta datos reales de la base de datos y muestra KPIs, gráfico y tabla en el modal.</p>
            </div>

            <div class="card shadow-sm border-0 mb-4 estadisticos-filtros-card">
                <div class="card-body p-3">
                    <div class="row align-items-end g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold mb-1">Fecha desde</label>
                            <input type="date" id="fecha_desde" class="form-control" value="<?php echo date('Y-m-01'); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold mb-1">Fecha hasta</label>
                            <input type="date" id="fecha_hasta" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold mb-1">Periodo rápido</label>
                            <select id="periodo" class="form-select">
                                <option value="hoy">Hoy</option>
                                <option value="semana">Esta semana</option>
                                <option value="mes" selected>Este mes</option>
                                <option value="trimestre">Último trimestre</option>
                                <option value="anio">Este año</option>
                                <option value="personalizado">Personalizado</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-primary w-100 estadisticos-btn-primary" id="aplicarFiltrosGlobales">
                                <i class="fa fa-filter me-2"></i>Aplicar a consultas
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <section class="estadisticos-seccion">
    <div class="estadisticos-seccion-header">
        <span class="estadisticos-seccion-badge"><i class="fa fa-briefcase"></i></span>
        <h3 class="estadisticos-seccion-title">Administracion</h3>
    </div>

    <div class="row">

        <!-- tipo cliente -->
        <div id="tarjeta" class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-user-tag"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Tipo Clientes</h4>
                            <p class="estadisticos-modulo-desc">segmentacion de clientes</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button id="VerReporteGrafico" type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoTipoClientes()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- cliente -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Clientes</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de clientes</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoClientes()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- categorias -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-list-alt"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Categorias</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de categorias</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoCategorias()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- productos -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-cubes"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Productos</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de productos</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoProductos()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- materias primas -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-archive"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Materias Primas</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de materias primas</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoMateriaPrimas()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- producciones -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-industry"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Producciones</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de producciones</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoProducciones()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- proveedores -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-truck"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Proveedores</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de proveedores</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoProveedores()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- usuarios -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Usuarios</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de usuarios</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoUsuarios()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>
    </div>

    <section class="estadisticos-seccion">
    <div class="estadisticos-seccion-header">
        <span class="estadisticos-seccion-badge"><i class="fa fa-file-invoice"></i></span>
        <h3 class="estadisticos-seccion-title">Facturacion / Ordenes</h3>
    </div>

    <div class="row">

        <!-- pedidos -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-shopping-basket"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Pedidos</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de pedidos</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoPedidos()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- compras -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-shopping-cart"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Compras</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de Compras</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoCompras()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- promociones -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-gift"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Promociones</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de promociones</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoPromociones()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>
    </div>

    <section class="estadisticos-seccion">
    <div class="estadisticos-seccion-header">
        <span class="estadisticos-seccion-badge"><i class="fa fa-dollar-sign"></i></span>
        <h3 class="estadisticos-seccion-title">Finanzas</h3>
    </div>

    <div class="row">

        <!-- papos -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-dollar-sign"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Pagos</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de pagos</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoPagos()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- cuenta cobrar -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Cuentas por Cobrar</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de Cuenta por cobrar</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoCuentaCobrar()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>

        <!-- cuenta pagar -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Cuentas por Pagar</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de cuenta por pagar</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoCuentaPagar()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>
    </div>

    <section class="estadisticos-seccion">
    <div class="estadisticos-seccion-header">
        <span class="estadisticos-seccion-badge"><i class="fa fa-dolly"></i></span>
        <h3 class="estadisticos-seccion-title">Logistica</h3>
    </div>

    <div class="row">

        <!-- entregas -->
        <div class="col-md-3 mb-3">
            <article class="estadisticos-modulo-card">
                <div class="estadisticos-modulo-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="estadisticos-modulo-icon">
                            <i class="fa-solid fa-map-marker-alt"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <h4 class="estadisticos-modulo-name">Entregas</h4>
                            <p class="estadisticos-modulo-desc">estadisticas de entregas</p>
                        </div>
                    </div>
                </div>

                <div class="estadisticos-modulo-footer">
                    <button type="button" class="estadisticos-modulo-btn"
                        onclick="verReporteGraficoEntregas()">
                        <span>Ver estadísticas</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </article>
        </div>
    </div>

    </div>
</section>

        </div>
    </div>

    <!-- Modal estadísticas por módulo -->
<div class="modal fade estadisticos-modal-root" id="modalEstadisticasModulo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content estadisticos-modal-content">
            <div class="modal-header estadisticos-modal-header text-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="estadisticos-modal-icon-wrap" id="modalIconWrap">
                        <i class="fa fa-chart-line" id="modalIcon"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0" id="modalTitle">Estadísticas del módulo</h5>
                        <p class="mb-0 small opacity-75" id="modalSubtitle">Cargando datos...</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body estadisticos-modal-body">
                <div id="modalLoading" class="estadisticos-loading text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-3 estadisticos-loading-text mb-0">Consultando estadísticas del módulo...</p>
                </div>
                <div id="modalError" class="alert alert-danger d-none" role="alert"></div>
                
                <!-- Contenedor dinámico para múltiples gráficas -->
                <div id="modalContent" class="d-none">
                    <div class="row g-3 mb-4" id="modalKpis"></div>
                    
                    <!-- Aquí se insertarán dinámicamente las gráficas -->
                    <div id="chartsContainer" class="row g-4"></div>
                    
                    <div class="estadisticos-nota mt-3">
                        <i class="fa fa-circle-info me-2"></i>
                        <span>Los valores se calculan en tiempo real desde los modelos del sistema según el periodo seleccionado.</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer estadisticos-modal-footer">
                <button type="button" class="btn btn-outline-secondary" id="btnExportarPDF" onclick="exportarPDF()">
                    <i class="fa fa-print me-1"></i> Exportar en PDF
                </button>
                <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

    <script src="assets/js/driver/tour_reporteEstadistico.js"></script>
    <script src="assets/js/ajax/reportes_estadisticos_ajax.js"></script>
    <script src="assets/js/mostrarModalEstadisticos.js"></script>
    <script src="assets/js/reportes/clientes_reporte.js"></script>
    <script src="assets/js/reportes/tipoClientes_reporte.js"></script>
    <script src="assets/js/reportes/categorias_reporte.js"></script>
    <script src="assets/js/reportes/productos_reporte.js"></script>
    <script src="assets/js/reportes/materiaPrimas_reporte.js"></script>
    <script src="assets/js/reportes/producciones_reporte.js"></script>
    <script src="assets/js/reportes/usuarios_reporte.js"></script>
    <script src="assets/js/reportes/proveedores_reporte.js"></script>
    <script src="assets/js/reportes/pedidos_reporte.js"></script>
    <script src="assets/js/reportes/compras_reporte.js"></script>
    <script src="assets/js/reportes/promociones_reporte.js"></script>
    <script src="assets/js/reportes/pagos_reporte.js"></script>
    <script src="assets/js/reportes/cuentaCobrar_reporte.js"></script>
    <script src="assets/js/reportes/cuentaPagar_reporte.js"></script>
    <script src="assets/js/reportes/entregas_reporte.js"></script>
    <script src="assets/js/exportarReportePDF.js"></script>
    <?php require_once 'components/footer.php'; ?>
    <?php require_once 'components/scripts.php'; ?>
</body>
</html>
