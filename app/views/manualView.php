<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Manual de Usuario - Larense C.A.</title>
    <?php require_once 'components/links.php'; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/stylesModules/manual.css" />
</head>
<body>
    <?php require_once 'components/menu.php'; ?>
    <?php require_once 'components/header.php'; ?>

    <div style="padding-top: 60px;"></div>

    <div class="container-fluid px-4">
        <div class="page-inner">
            
            <!-- Header oficial estándar del sistema -->
            <div class="page-header-custom mb-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle me-3" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(220,53,69,0.3);">
                            <i class="fa fa-book-open" style="color: white; font-size: 20px;"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0" style="color: #dc3545;">Manual de Usuario</h3>
                            <nav aria-label="breadcrumb" class="mt-1">
                                <ol class="breadcrumb mb-0" style="background: none; padding: 0;">
                                    <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #dc3545;"><i class="icon-home"></i></a></li>
                                    <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #666;">Dashboard</a></li>
                                    <li class="breadcrumb-item active" style="color: #dc3545;">Manual de Usuario</li>
                                </ol>
                            </nav>
                        </div>
                    </div>

                    <!-- Botones de Acción Estándar -->
                    <div id="BtnDescargarPDF" class="d-flex align-items-center flex-wrap gap-2">
                        <?php if (file_exists('storage/manuales/manual_usuario.pdf')): ?>
                            <a href="storage/manuales/manual_usuario.pdf" download="Manual_Usuario_Natys_Larense.pdf" class="btn btn-outline-danger shadow-sm" style="border-radius: 30px; padding: 8px 18px; font-weight: 600;" title="Descargar manual oficial en PDF">
                                <i class="fa fa-file-pdf me-2"></i>Descargar PDF
                            </a>
                        <?php endif; ?>

                        <?php if (file_exists('storage/manuales/manual_usuario.docx')): ?>
                            <a href="storage/manuales/manual_usuario.docx" download="Manual_Usuario_Natys_Larense.docx" class="btn shadow-sm" style="background: #2b579a; border: none; padding: 8px 18px; color: white; border-radius: 30px; font-weight: 600;" title="Descargar versión editable en Word">
                                <i class="fa fa-file-word me-2"></i>Descargar Word
                            </a>
                        <?php endif; ?>

                        <button type="button" class="btn btn-secondary shadow-sm" style="border-radius: 30px; padding: 8px 16px; font-weight: 600;" data-bs-toggle="modal" data-bs-target="#uploadModal" title="Subir nueva versión del PDF">
                            <i class="fa fa-upload me-1"></i> Actualizar
                        </button>

                        <button id="tour-btn-ayuda" onclick="iniciarTour()" class="btn btn-dark shadow-sm ms-1" style="border-radius: 50%; width: 42px; height: 42px;" title="Recorrido guiado">
                            <i class="fa fa-question"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Pestañas de Navegación Bootstrap 5 -->
            <ul class="nav nav-pills nav-pills-natys justify-content-center mb-4" id="manualTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active shadow-sm" id="tab-procesos-btn" data-bs-toggle="pill" data-bs-target="#tab-procesos" type="button" role="tab" aria-controls="tab-procesos" aria-selected="true">
                        <i class="fa fa-tasks me-2"></i>Guía Interactiva por Roles & Procesos
                    </button>
                </li>
                <li class="nav-item ms-2" role="presentation">
                    <button class="nav-link shadow-sm" id="tab-documento-btn" data-bs-toggle="pill" data-bs-target="#tab-documento" type="button" role="tab" aria-controls="tab-documento" aria-selected="false">
                        <i class="fa fa-book me-2"></i>Documento Oficial Completo (Capítulos)
                    </button>
                </li>
            </ul>

            <!-- Contenido Principal -->
            <div class="tab-content" id="manualTabsContent">
                
                <!-- ========================================== -->
                <!-- PESTAÑA 1: GUÍA INTERACTIVA DE PROCESOS   -->
                <!-- ========================================== -->
                <div class="tab-pane fade show active" id="tab-procesos" role="tabpanel" aria-labelledby="tab-procesos-btn">
                    
                    <!-- Tarjeta de Búsqueda y Filtros con Bootstrap -->
                    <div class="card manual-card shadow-sm mb-4">
                        <div class="card-body p-3 p-md-4">
                            <div class="row g-3 align-items-center">
                                <div class="col-12 col-xl-5">
                                    <div class="input-group manual-search-group">
                                        <span class="input-group-text border-end-0"><i class="fa fa-search"></i></span>
                                        <input type="text" id="scenarioSearchInput" class="form-control border-start-0 ps-0" placeholder="Buscar proceso: pedido, lote de galletas, despacho, cliente..." autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-12 col-xl-7">
                                    <div class="d-flex flex-wrap gap-2 justify-content-start justify-content-xl-end align-items-center" id="roleFilterGroup">
                                        <span class="small text-muted me-1 d-none d-sm-inline"><i class="fa fa-filter me-1"></i>Filtrar:</span>
                                        <button class="btn btn-sm btn-danger filtro-rol-btn active" data-role="all" style="border-radius: 20px;">
                                            Todos
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger filtro-rol-btn" data-role="ventas" style="border-radius: 20px;">
                                            Ventas & Finanzas
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger filtro-rol-btn" data-role="produccion" style="border-radius: 20px;">
                                            Producción
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger filtro-rol-btn" data-role="logistica" style="border-radius: 20px;">
                                            Logística
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger filtro-rol-btn" data-role="admin" style="border-radius: 20px;">
                                            Administración
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger filtro-rol-btn" data-role="ecommerce" style="border-radius: 20px;">
                                            Ecommerce
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="noScenariosAlert" class="alert manual-callout-danger text-center py-4 mb-4" style="display: none;">
                        <i class="fa fa-info-circle text-danger fa-2x mb-2"></i>
                        <h6 class="fw-bold mb-1">No se encontraron procesos</h6>
                        <p class="small mb-0">Intenta con otros términos como <em>"factura", "pedido", "galleta", "producción"</em>.</p>
                    </div>

                    <!-- Acordeón Bootstrap 5 para Procesos -->
                    <div class="accordion accordion-manual shadow-sm mb-4" id="accordionProcesos">

                        <!-- PROCESO 1: VENTAS -->
                        <div class="accordion-item scenario-item" data-role="ventas" data-keywords="venta pedido factura cobrar cliente promocion orden bcv divisas">
                            <h2 class="accordion-header text-start" id="headingUno">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUno" aria-expanded="true" aria-controls="collapseUno" style="display: flex !important; justify-content: flex-start !important; align-items: center !important; text-align: left !important;">
                                    <span class="badge bg-primary px-3 py-2 role-badge-header" style="font-size: 0.75rem;">Ventas & Finanzas</span>
                                    <div class="d-flex flex-column accordion-title-box">
                                        <span class="fw-bold">Ciclo Completo: Registro, Facturación y Cobro de un Pedido</span>
                                        <small class="fw-normal">Desde la selección del cliente y aplicación de promociones hasta la emisión de la factura fiscal.</small>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapseUno" class="accordion-collapse collapse show" aria-labelledby="headingUno" data-bs-parent="#accordionProcesos">
                                <div class="accordion-body p-4 text-start">
                                    
                                    <div class="manual-callout-danger p-3 mb-4">
                                        <i class="fa fa-clipboard-check text-danger me-2"></i>
                                        <strong>Requisitos previos:</strong> Cliente registrado en el directorio (con RIF/Cédula y teléfono de 11 dígitos) y productos con existencias disponibles en stock.
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6 col-lg-3">
                                            <div class="step-card p-3">
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <span class="step-badge">1</span>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Clientes</span>
                                                </div>
                                                <h6 class="fw-bold mb-2">Selección del Cliente</h6>
                                                <p class="small mb-0">Selecciona al cliente en el catálogo de pedidos o regístralo al instante con su número fiscal (RIF SENIAT).</p>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-lg-3">
                                            <div class="step-card p-3">
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <span class="step-badge">2</span>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Pedidos</span>
                                                </div>
                                                <h6 class="fw-bold mb-2">Carga de Productos</h6>
                                                <p class="small mb-0">Agrega las variedades de galletas. El sistema calcula y aplica promociones automáticas (% descuento o 2x1).</p>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-lg-3">
                                            <div class="step-card p-3">
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <span class="step-badge">3</span>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Finanzas</span>
                                                </div>
                                                <h6 class="fw-bold mb-2">Conversión y Pago</h6>
                                                <p class="small mb-0">Se sincroniza la tasa oficial BCV del día. Registra el pago en bolívares, divisas o método mixto con referencia bancaria.</p>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-lg-3">
                                            <div class="step-card p-3">
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <span class="step-badge">4</span>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Entregas</span>
                                                </div>
                                                <h6 class="fw-bold mb-2">Emisión y Despacho</h6>
                                                <p class="small mb-0">Al generar factura, el pedido pasa a <code>Aprobado</code>, se rebaja inventario y se transfiere a logística de despacho.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-3 border-top border-secondary border-opacity-25">
                                        <div class="d-flex gap-2">
                                            <a href="index.php?url=pedidos" class="btn btn-sm btn-danger" style="border-radius: 20px;">
                                                <i class="fa fa-external-link-alt me-1"></i> Ir a Pedidos
                                            </a>
                                            <a href="index.php?url=clientes" class="btn btn-sm btn-outline-secondary" style="border-radius: 20px;">
                                                <i class="fa fa-users me-1"></i> Ir a Clientes
                                            </a>
                                        </div>
                                        <button onclick="goToChapter(5)" class="btn btn-sm btn-outline-danger" style="border-radius: 20px;">
                                            <i class="fa fa-book me-1"></i> Ver Capítulo 05 en el Manual
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- PROCESO 2: PRODUCCIÓN -->
                        <div class="accordion-item scenario-item" data-role="produccion" data-keywords="produccion fabricacion galletas materia prima harina receta formula lote orden stock insumos">
                            <h2 class="accordion-header text-start" id="headingDos">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDos" aria-expanded="false" aria-controls="collapseDos" style="display: flex !important; justify-content: flex-start !important; align-items: center !important; text-align: left !important;">
                                    <span class="badge bg-warning text-dark px-3 py-2 role-badge-header" style="font-size: 0.75rem;">Producción & Almacén</span>
                                    <div class="d-flex flex-column accordion-title-box">
                                        <span class="fw-bold">Fabricación de un Lote de Galletas y Actualización de Stock</span>
                                        <small class="fw-normal">Planificación de horneado, consumo de materias primas y entrada de producto terminado.</small>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapseDos" class="accordion-collapse collapse" aria-labelledby="headingDos" data-bs-parent="#accordionProcesos">
                                <div class="accordion-body p-4 text-start">
                                    
                                    <div class="manual-callout-warning p-3 mb-4">
                                        <i class="fa fa-box-open text-warning me-2"></i>
                                        <strong>Requisitos previos:</strong> Existencia suficiente de materias primas (harina, azúcar, cacao) según la fórmula del producto.
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="step-card p-3">
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <span class="step-badge">1</span>
                                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">Materias Primas</span>
                                                </div>
                                                <h6 class="fw-bold mb-2">Verificación de Insumos</h6>
                                                <p class="small mb-0">Revisa la tabla de stock de materia prima. Las alertas en rojo indican insumos por debajo del umbral mínimo de seguridad.</p>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="step-card p-3">
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <span class="step-badge">2</span>
                                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">Producciones</span>
                                                </div>
                                                <h6 class="fw-bold mb-2">Orden de Producción</h6>
                                                <p class="small mb-0">Selecciona el tipo de galleta a elaborar y el número de paquetes. El sistema calcula las proporciones de receta exactas.</p>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="step-card p-3">
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <span class="step-badge">3</span>
                                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">Cierre de Lote</span>
                                                </div>
                                                <h6 class="fw-bold mb-2">Finalización de Lote</h6>
                                                <p class="small mb-0">Al marcar <em>Finalizar</em>, se descuentan automáticamente los insumos y se suman los paquetes al inventario de venta.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-3 border-top border-secondary border-opacity-25">
                                        <div class="d-flex gap-2">
                                            <a href="index.php?url=producciones" class="btn btn-sm btn-danger" style="border-radius: 20px;">
                                                <i class="fa fa-industry me-1"></i> Ir a Producciones
                                            </a>
                                            <a href="index.php?url=materias_primas" class="btn btn-sm btn-outline-secondary" style="border-radius: 20px;">
                                                <i class="fa fa-cubes me-1"></i> Ver Materias Primas
                                            </a>
                                        </div>
                                        <button onclick="goToChapter(6)" class="btn btn-sm btn-outline-danger" style="border-radius: 20px;">
                                            <i class="fa fa-book me-1"></i> Ver Capítulo 06 en el Manual
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- PROCESO 3: LOGÍSTICA -->
                        <div class="accordion-item scenario-item" data-role="logistica" data-keywords="logistica entrega despacho repartidor ruta envio cliente transporte">
                            <h2 class="accordion-header text-start" id="headingTres">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTres" aria-expanded="false" aria-controls="collapseTres" style="display: flex !important; justify-content: flex-start !important; align-items: center !important; text-align: left !important;">
                                    <span class="badge bg-success px-3 py-2 role-badge-header" style="font-size: 0.75rem;">Logística & Despacho</span>
                                    <div class="d-flex flex-column accordion-title-box">
                                        <span class="fw-bold">Programación de Despacho y Confirmación de Entrega</span>
                                        <small class="fw-normal">Asignación de pedidos listos al repartidor, monitoreo en ruta y cierre con firma.</small>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapseTres" class="accordion-collapse collapse" aria-labelledby="headingTres" data-bs-parent="#accordionProcesos">
                                <div class="accordion-body p-4 text-start">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="step-card p-3">
                                                <span class="step-badge mb-2">1</span>
                                                <h6 class="fw-bold mb-2">Pedidos Pendientes</h6>
                                                <p class="small mb-0">El despachador visualiza los pedidos aprobados con dirección, volumen y zona de entrega.</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="step-card p-3">
                                                <span class="step-badge mb-2">2</span>
                                                <h6 class="fw-bold mb-2">Asignación de Repartidor</h6>
                                                <p class="small mb-0">Se asigna la ruta al repartidor. El pedido cambia a estado <code>En Ruta</code> automáticamente.</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="step-card p-3">
                                                <span class="step-badge mb-2">3</span>
                                                <h6 class="fw-bold mb-2">Confirmación de Entrega</h6>
                                                <p class="small mb-0">El repartidor marca <em>Entregado</em> registrando la hora y receptor, completando el pedido.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-3 border-top border-secondary border-opacity-25">
                                        <a href="index.php?url=entregas" class="btn btn-sm btn-danger" style="border-radius: 20px;">
                                            <i class="fa fa-truck me-1"></i> Ir a Entregas
                                        </a>
                                        <button onclick="goToChapter(8)" class="btn btn-sm btn-outline-danger" style="border-radius: 20px;">
                                            <i class="fa fa-book me-1"></i> Ver Capítulo 08 en el Manual
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PROCESO 4: ADMINISTRACIÓN -->
                        <div class="accordion-item scenario-item" data-role="admin" data-keywords="admin usuarios roles seguridad permisos respaldo base de datos auditoria">
                            <h2 class="accordion-header text-start" id="headingCuatro">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCuatro" aria-expanded="false" aria-controls="collapseCuatro" style="display: flex !important; justify-content: flex-start !important; align-items: center !important; text-align: left !important;">
                                    <span class="badge bg-secondary px-3 py-2 role-badge-header" style="font-size: 0.75rem;">Administración General</span>
                                    <div class="d-flex flex-column accordion-title-box">
                                        <span class="fw-bold">Gestión de Usuarios, Control de Accesos y Respaldo de BD</span>
                                        <small class="fw-normal">Configuración de roles (RBAC), control de permisos operativos y copias de seguridad de la BD.</small>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapseCuatro" class="accordion-collapse collapse" aria-labelledby="headingCuatro" data-bs-parent="#accordionProcesos">
                                <div class="accordion-body p-4 text-start">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="step-card p-3">
                                                <span class="step-badge mb-2">1</span>
                                                <h6 class="fw-bold mb-2">Roles y Permisos (RBAC)</h6>
                                                <p class="small mb-0">Asigna perfiles estrictos a cada empleado (Administrador, Finanzas, Producción o Repartidor) restringiendo las vistas autorizadas.</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="step-card p-3">
                                                <span class="step-badge mb-2">2</span>
                                                <h6 class="fw-bold mb-2">Respaldo de Base de Datos</h6>
                                                <p class="small mb-0">Genera respaldos completos o incrementales en formato SQL descargable para contingencias o auditorías.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-3 border-top border-secondary border-opacity-25">
                                        <a href="index.php?url=dashboard" class="btn btn-sm btn-danger" style="border-radius: 20px;">
                                            <i class="fa fa-home me-1"></i> Ir al Dashboard
                                        </a>
                                        <button onclick="goToChapter(1)" class="btn btn-sm btn-outline-danger" style="border-radius: 20px;">
                                            <i class="fa fa-book me-1"></i> Ver Capítulo 01 en el Manual
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PROCESO 5: ECOMMERCE -->
                        <div class="accordion-item scenario-item" data-role="ecommerce" data-keywords="ecommerce tienda carrito catalogo comprar online cliente galletas web">
                            <h2 class="accordion-header text-start" id="headingCinco">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCinco" aria-expanded="false" aria-controls="collapseCinco" style="display: flex !important; justify-content: flex-start !important; align-items: center !important; text-align: left !important;">
                                    <span class="badge bg-info text-dark px-3 py-2 role-badge-header" style="font-size: 0.75rem;">Clientes / Ecommerce</span>
                                    <div class="d-flex flex-column accordion-title-box">
                                        <span class="fw-bold">Experiencia de Compra Online en el Marketplace de Galletas</span>
                                        <small class="fw-normal">Exploración del catálogo, carrito interactivo, registro de pago y seguimiento de orden.</small>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapseCinco" class="accordion-collapse collapse" aria-labelledby="headingCinco" data-bs-parent="#accordionProcesos">
                                <div class="accordion-body p-4 text-start">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="step-card p-3">
                                                <span class="step-badge mb-2">1</span>
                                                <h6 class="fw-bold mb-2">Catálogo Online</h6>
                                                <p class="small mb-0">Navegación de galletas con precios en bolívares y divisas según la tasa del día, fotos y disponibilidad.</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="step-card p-3">
                                                <span class="step-badge mb-2">2</span>
                                                <h6 class="fw-bold mb-2">Carrito y Comprobante</h6>
                                                <p class="small mb-0">Adición de productos, aplicación de promociones y carga de comprobante de pago móvil para validación.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-3 border-top border-secondary border-opacity-25">
                                        <a href="index.php?url=ecommerce" class="btn btn-sm btn-danger" style="border-radius: 20px;">
                                            <i class="fa fa-shopping-bag me-1"></i> Ir al Ecommerce
                                        </a>
                                        <button onclick="goToChapter(3)" class="btn btn-sm btn-outline-danger" style="border-radius: 20px;">
                                            <i class="fa fa-book me-1"></i> Ver Capítulo 03 en el Manual
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ========================================== -->
                <!-- PESTAÑA 2: DOCUMENTO OFICIAL POR CAPÍTULOS -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="tab-documento" role="tabpanel" aria-labelledby="tab-documento-btn">
                    
                    <div class="row g-4">
                        <!-- Navegación lateral de Capítulos -->
                        <div class="col-lg-4 col-md-5">
                            <div class="card manual-card shadow-sm overflow-hidden">
                                <div class="card-header py-3" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none;">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <h6 class="card-title mb-0 text-white" style="font-weight: 600;">
                                            <i class="fa fa-list-ol me-2"></i>Capítulos del Manual
                                        </h6>
                                        <span class="badge bg-white text-danger fw-bold rounded-pill">01–09</span>
                                    </div>
                                </div>
                                <div class="list-group list-group-flush" id="chaptersList">
                                    
                                    <button type="button" class="list-group-item list-group-item-action chapter-item-btn active" onclick="selectChapter(1, this)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <strong class="d-block mb-1">01. Introducción General</strong>
                                            <i class="fa fa-chevron-right text-muted small"></i>
                                        </div>
                                        <small class="d-block">Propósito, roles, permisos y glosario básico.</small>
                                    </button>

                                    <button type="button" class="list-group-item list-group-item-action chapter-item-btn" onclick="selectChapter(2, this)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <strong class="d-block mb-1">02. Dashboard (Panel de Control)</strong>
                                            <i class="fa fa-chevron-right text-muted small"></i>
                                        </div>
                                        <small class="d-block">Métricas, indicadores de venta y stock crítico.</small>
                                    </button>

                                    <button type="button" class="list-group-item list-group-item-action chapter-item-btn" onclick="selectChapter(3, this)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <strong class="d-block mb-1">03. Módulo Ecommerce</strong>
                                            <i class="fa fa-chevron-right text-muted small"></i>
                                        </div>
                                        <small class="d-block">Marketplace web, carrito y notificaciones.</small>
                                    </button>

                                    <button type="button" class="list-group-item list-group-item-action chapter-item-btn" onclick="selectChapter(4, this)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <strong class="d-block mb-1">04. Administración de Socios</strong>
                                            <i class="fa fa-chevron-right text-muted small"></i>
                                        </div>
                                        <small class="d-block">Clientes, RIF, categorías y proveedores.</small>
                                    </button>

                                    <button type="button" class="list-group-item list-group-item-action chapter-item-btn" onclick="selectChapter(5, this)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <strong class="d-block mb-1">05. Facturación y Órdenes</strong>
                                            <i class="fa fa-chevron-right text-muted small"></i>
                                        </div>
                                        <small class="d-block">Gestión de pedidos, promociones y facturas.</small>
                                    </button>

                                    <button type="button" class="list-group-item list-group-item-action chapter-item-btn" onclick="selectChapter(6, this)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <strong class="d-block mb-1">06. Compras y Producción</strong>
                                            <i class="fa fa-chevron-right text-muted small"></i>
                                        </div>
                                        <small class="d-block">Insumos, recetas y lotes de galletas fabricadas.</small>
                                    </button>

                                    <button type="button" class="list-group-item list-group-item-action chapter-item-btn" onclick="selectChapter(7, this)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <strong class="d-block mb-1">07. Finanzas y Tasa Cambiaria</strong>
                                            <i class="fa fa-chevron-right text-muted small"></i>
                                        </div>
                                        <small class="d-block">Cuentas por cobrar, pagos y conversión BCV.</small>
                                    </button>

                                    <button type="button" class="list-group-item list-group-item-action chapter-item-btn" onclick="selectChapter(8, this)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <strong class="d-block mb-1">08. Logística y Entregas</strong>
                                            <i class="fa fa-chevron-right text-muted small"></i>
                                        </div>
                                        <small class="d-block">Despachos, rutas, repartidores y confirmación.</small>
                                    </button>

                                    <button type="button" class="list-group-item list-group-item-action chapter-item-btn" onclick="selectChapter(9, this)">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <strong class="d-block mb-1">09. Asistente Inteligente (IA)</strong>
                                            <i class="fa fa-chevron-right text-muted small"></i>
                                        </div>
                                        <small class="d-block">Chatbot integrado para soporte y consultas operativas.</small>
                                    </button>

                                </div>
                            </div>
                        </div>

                        <!-- Visor y Ficha de Capítulo -->
                        <div class="col-lg-8 col-md-7">
                            
                            <!-- Tarjeta Informativa del Capítulo -->
                            <div class="card chapter-info-card shadow-sm mb-3">
                                <div class="card-body p-3 text-start">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <span class="badge bg-danger mb-1" id="selectedChapterBadge">Capítulo 01</span>
                                            <h5 class="fw-bold mb-1" id="selectedChapterTitle">Introducción General & Roles del Sistema</h5>
                                            <p class="mb-0 small" id="selectedChapterDesc">Propósito del sistema de Galletas Naty's, matriz de roles y permisos (RBAC), glosario básico de términos y lineamientos de seguridad.</p>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm btn-outline-secondary" onclick="togglePdfFullscreen()" title="Pantalla completa" style="border-radius: 20px;">
                                                <i class="fa fa-expand me-1"></i> Pantalla Completa
                                            </button>
                                            <a href="storage/manuales/manual_usuario.pdf" target="_blank" class="btn btn-sm btn-outline-danger" title="Abrir en pestaña nueva" style="border-radius: 20px;">
                                                <i class="fa fa-external-link-alt me-1"></i> Abrir PDF
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Contenedor del PDF Oficial Canva -->
                            <div class="pdf-container shadow-sm" id="pdfContainer">
                                <?php if (file_exists('storage/manuales/manual_usuario.pdf')): ?>
                                    <iframe id="pdfFrame" src="storage/manuales/manual_usuario.pdf#toolbar=1&navpanes=1" class="pdf-viewer" title="Manual de Usuario Oficial PDF"></iframe>
                                <?php else: ?>
                                    <div class="no-pdf-message text-center p-5">
                                        <i class="fa fa-file-pdf fa-4x mb-3 text-muted"></i>
                                        <h4>No hay archivo PDF cargado</h4>
                                        <p class="text-muted">Sube el archivo PDF del manual para visualizarlo aquí.</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

    <!-- Modal para subir / actualizar PDF -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 12px; border: none; overflow: hidden;">
                <div class="modal-header py-3" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none;">
                    <h5 class="modal-title" id="uploadModalLabel" style="color: white; font-weight: 600;">
                        <i class="fa fa-upload me-2"></i>Actualizar Manual Oficial
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="uploadForm" enctype="multipart/form-data">
                        <div class="upload-area" id="dropZone">
                            <i class="fa fa-cloud-upload-alt text-danger fa-3x mb-3"></i>
                            <h6 class="fw-bold mb-1">Arrastra y suelta tu nuevo PDF aquí</h6>
                            <p class="text-muted small mb-3">o selecciona desde tu equipo</p>
                            <input type="file" name="pdf" id="pdfInput" accept=".pdf" style="display: none;">
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="document.getElementById('pdfInput').click()" style="border-radius: 20px;">
                                <i class="fa fa-folder-open me-1"></i> Seleccionar PDF
                            </button>
                            <p class="text-muted mt-3 mb-0 small">
                                <i class="fa fa-info-circle me-1"></i>Tamaño máximo: 50MB &bull; Formato PDF
                            </p>
                        </div>
                        <div id="fileInfo" class="mt-3 text-center" style="display: none;">
                            <div class="alert alert-info py-2 small mb-0" style="border-radius: 8px;">
                                <i class="fa fa-file-pdf text-danger me-2"></i>
                                <span id="fileName" class="fw-bold"></span>
                                <span id="fileSize" class="text-muted ms-2"></span>
                            </div>
                        </div>
                        <div id="uploadProgress" class="mt-3" style="display: none;">
                            <div class="progress" style="height: 8px; border-radius: 4px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" style="width: 100%"></div>
                            </div>
                            <p class="text-center mt-2 text-muted small">Cargando archivo al servidor...</p>
                        </div>
                    </form>
                </div>
                <div class="modal-footer border-0 py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal" style="border-radius: 20px;">Cancelar</button>
                    <button type="button" class="btn btn-sm btn-danger" id="btnSubir" onclick="subirPDF()" disabled style="border-radius: 20px;">
                        <i class="fa fa-upload me-1"></i> Guardar y Actualizar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/driver/tour_manualUsuario.js"></script>

    <?php require_once 'components/footer.php'; ?>
    <?php require_once 'components/scripts.php'; ?>
    
    <script>
        const CAPITULOS_INFO = {
            1: {
                badge: "Capítulo 01",
                titulo: "Introducción General & Roles del Sistema",
                desc: "Propósito del sistema de Galletas Naty's, matriz de roles y permisos (RBAC), glosario básico de términos y lineamientos de seguridad."
            },
            2: {
                badge: "Capítulo 02",
                titulo: "Dashboard (Panel de Control Principal)",
                desc: "Interpretación de indicadores en tiempo real, métricas clave de pedidos, ventas diarias/mensuales y alertas automáticas de inventario bajo."
            },
            3: {
                badge: "Capítulo 03",
                titulo: "Módulo Ecommerce y Tienda Online",
                desc: "Marketplace de galletas, navegación del catálogo, carrito de compras interactivo, generación de órdenes web y notificaciones."
            },
            4: {
                badge: "Capítulo 04",
                titulo: "Administración de Socios Comerciales",
                desc: "Gestión de Clientes (RIF, direcciones de despacho, límites de crédito) y Proveedores de materias primas con historial de compras."
            },
            5: {
                badge: "Capítulo 05",
                titulo: "Facturación, Pedidos y Promociones",
                desc: "Flujo completo de pedidos, estados de aprobación, aplicación de reglas de descuento comercial y emisión de facturas fiscales."
            },
            6: {
                badge: "Capítulo 06",
                titulo: "Compras y Lotes de Producción",
                desc: "Adquisición de insumos a proveedores, control de fórmulas/recetas, ejecución de órdenes de horneado y trazabilidad de lotes."
            },
            7: {
                badge: "Capítulo 07",
                titulo: "Finanzas y Tasa Cambiaria (BCV)",
                desc: "Registro de pagos multimoneda (Bs. y Divisas), cuentas por cobrar y pagar, y sincronización de la tasa oficial del día."
            },
            8: {
                badge: "Capítulo 08",
                titulo: "Logística y Control de Entregas",
                desc: "Asignación de despachos a repartidores, planificación de rutas de entrega y confirmación de recepción por el cliente."
            },
            9: {
                badge: "Capítulo 09",
                titulo: "Asistente Inteligente (Chatbot IA)",
                desc: "Interacción con el chatbot de soporte para resolución de dudas operativas y consultas rápidas del estado de pedidos e inventario."
            }
        };

        function selectChapter(num, element) {
            document.querySelectorAll('.chapter-item-btn').forEach(el => el.classList.remove('active'));
            if (element) element.classList.add('active');

            const info = CAPITULOS_INFO[num];
            if (info) {
                document.getElementById('selectedChapterBadge').textContent = info.badge;
                document.getElementById('selectedChapterTitle').textContent = info.titulo;
                document.getElementById('selectedChapterDesc').textContent = info.desc;
            }
        }

        function goToChapter(num) {
            const docTabBtn = document.getElementById('tab-documento-btn');
            const tabInstance = new bootstrap.Tab(docTabBtn);
            tabInstance.show();

            const chapterButtons = document.querySelectorAll('.chapter-item-btn');
            if (chapterButtons[num - 1]) {
                selectChapter(num, chapterButtons[num - 1]);
                chapterButtons[num - 1].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        // Búsqueda en tiempo real y filtrado por rol
        const searchInput = document.getElementById('scenarioSearchInput');
        const roleBtns = document.querySelectorAll('.filtro-rol-btn');
        const scenarioItems = document.querySelectorAll('.scenario-item');
        const noResAlert = document.getElementById('noScenariosAlert');
        let currentRole = 'all';

        function filterScenarios() {
            const query = (searchInput.value || '').toLowerCase().trim();
            let visibleCount = 0;

            scenarioItems.forEach(item => {
                const role = item.getAttribute('data-role');
                const keywords = item.getAttribute('data-keywords') || '';
                const text = item.textContent.toLowerCase();

                const matchesRole = (currentRole === 'all' || role === currentRole);
                const matchesQuery = !query || keywords.includes(query) || text.includes(query);

                if (matchesRole && matchesQuery) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            noResAlert.style.display = visibleCount === 0 ? 'block' : 'none';
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterScenarios);
        }

        roleBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                roleBtns.forEach(b => {
                    b.classList.remove('active', 'btn-danger');
                    b.classList.add('btn-outline-danger');
                });
                this.classList.remove('btn-outline-danger');
                this.classList.add('active', 'btn-danger');
                currentRole = this.getAttribute('data-role');
                filterScenarios();
            });
        });

        function togglePdfFullscreen() {
            const container = document.getElementById('pdfContainer');
            if (!document.fullscreenElement) {
                if (container.requestFullscreen) {
                    container.requestFullscreen();
                } else if (container.webkitRequestFullscreen) {
                    container.webkitRequestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            }
        }

        // Subida de PDF
        const dropZone = document.getElementById('dropZone');
        const pdfInput = document.getElementById('pdfInput');
        const fileInfo = document.getElementById('fileInfo');
        const fileName = document.getElementById('fileName');
        const fileSize = document.getElementById('fileSize');
        const btnSubir = document.getElementById('btnSubir');
        const uploadModal = document.getElementById('uploadModal');

        if (dropZone && pdfInput) {
            dropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropZone.style.borderColor = '#28a745';
                dropZone.style.background = 'rgba(40, 167, 69, 0.1)';
            });

            dropZone.addEventListener('dragleave', () => {
                dropZone.style.borderColor = '#dc3545';
                dropZone.style.background = '';
            });

            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZone.style.borderColor = '#dc3545';
                dropZone.style.background = '';
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    handleFile(files[0]);
                }
            });

            pdfInput.addEventListener('change', (e) => {
                if (e.target.files.length > 0) {
                    handleFile(e.target.files[0]);
                }
            });
        }

        function handleFile(file) {
            if (file.type !== 'application/pdf') {
                alert('Por favor, selecciona un archivo PDF válido.');
                return;
            }
            if (file.size > 50 * 1024 * 1024) {
                alert('El archivo excede el tamaño máximo permitido (50MB).');
                return;
            }

            fileName.textContent = file.name;
            fileSize.textContent = '(' + formatFileSize(file.size) + ')';
            fileInfo.style.display = 'block';
            btnSubir.disabled = false;

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            pdfInput.files = dataTransfer.files;
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function subirPDF() {
            const formData = new FormData(document.getElementById('uploadForm'));
            const progressDiv = document.getElementById('uploadProgress');
            
            progressDiv.style.display = 'block';
            btnSubir.disabled = true;

            fetch('index.php?url=manual&action=subir', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                progressDiv.style.display = 'none';
                if (data.success) {
                    const modal = bootstrap.Modal.getInstance(uploadModal);
                    if (modal) modal.hide();
                    alert('PDF subido y actualizado exitosamente');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                    btnSubir.disabled = false;
                }
            })
            .catch(error => {
                progressDiv.style.display = 'none';
                alert('Error al subir el archivo');
                btnSubir.disabled = false;
                console.error('Error:', error);
            });
        }

        if (uploadModal) {
            uploadModal.addEventListener('hidden.bs.modal', function () {
                document.getElementById('uploadForm').reset();
                fileInfo.style.display = 'none';
                btnSubir.disabled = true;
            });
        }
    </script>
</body>
</html>
