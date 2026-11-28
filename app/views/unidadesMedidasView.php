<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Unidades de Medida</title>
    <?php
    require_once 'components/links.php';
    ?>
    <style>
        body.dark-mode .contador-char { color: #aaa !important; }
        body.dark-mode .alert-info { background: #1e3a4a !important; border-color: #0c5460 !important; }
        body.dark-mode .alert-info small { color: #9be7ff !important; }
        body.dark-mode .alert-info i { color: #9be7ff !important; }
        body.dark-mode .modal-content { background: #2d2d2d; }
        body.dark-mode .modal-header { background: #1a1a1a !important; }
        body.dark-mode .modal-body { background: #2d2d2d !important; }
        body.dark-mode .modal-footer { background: #1a1a1a !important; border-top-color: #444 !important; }
        body.dark-mode .modal-header .btn-close { filter: invert(1); }
        body.dark-mode .form-label { color: #e0e0e0 !important; }
        body.dark-mode .form-control { background: #3a3a3a; color: #e0e0e0; border-color: #555; }
        body.dark-mode .form-select { background: #3a3a3a; color: #e0e0e0; border-color: #555; }
    </style>
    <link rel="stylesheet" href="assets/css/validaciones.css" />
    <link rel="stylesheet" href="assets/css/select.css" />
    <link rel="stylesheet" href="assets/css/stylesModules/materiasPrimas.css" />
    <link rel="stylesheet" href="assets/css/table-responsive-standard.css" />
    <link rel="stylesheet" href="assets/css/stylesModules/reportes_estadisticos.css" />

  </head>
  <body>
    <?php
    require_once 'components/menu.php';
    require_once 'components/header.php';
    ?>

    <!-- Espaciado superior para evitar choque con header -->
    <div style="padding-top: 60px;"></div>

    <div class="container-fluid px-4">
      <div class="page-inner">
        
        <!-- Header de página estilizado -->
        <div class="page-header-custom mb-4">
          <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
              <div class="icon-circle me-3" style="background: #dc3545; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fa fa-cubes" style="color: white; font-size: 20px;"></i>
              </div>
              <div>
                <h3 class="fw-bold mb-0" style="color: #333;">Gestión de Unidades de Medida</h3>
                <nav aria-label="breadcrumb" class="mt-1">
                  <ol class="breadcrumb mb-0" style="background: none; padding: 0;">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #dc3545;"><i class="icon-home"></i></a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #666;">Dashboard</a></li>
                    <li class="breadcrumb-item active" style="color: #333;">Unidades de Medida</li>
                  </ol>
                </nav>
              </div>
            </div>
            <div>
            <button
              id="tour-btn-reportes"
              class="btn btn-reporte shadow-sm d-inline-flex align-items-center"
              data-bs-toggle="modal"
              data-bs-target="#ReporteModal"
            >
            Ver Reportes
              <i class="fa fa-download ms-1"></i>
            </button>
            <button
              id="tour-btn-registrar"
              class="btn shadow-sm"
              data-bs-toggle="modal"
              data-bs-target="#unidadMedidaModal"
              style="background: #cc1d1d; border: none; padding: 10px 20px; color: white; border-radius: 32px;"
            >
              <i class="fa fa-plus me-2"></i>
              Registrar Unidad de Medida
            </button>
            <button id="tour-btn-ayuda" onclick="iniciarTour()" class="btn btn-dark shadow-sm ms-2" style="border-radius: 50%; width: 42px; height: 42px;" title="Ayuda / Recorrido guiado"><i class="fa fa-question"></i></button>
          </div>
        </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="card shadow border-0" style="border-radius: 12px; overflow: hidden;">
              <!-- Header de tabla con color -->
              <div class="card-header py-3 consulta-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none;">
                <div class="d-flex align-items-center justify-content-between">
                  <h4 class="card-title mb-0" style="color: white; font-weight: 600;">
                    <i class="fa fa-list me-2"></i>Consulta de Unidades de Medida
                  </h4>
                </div>
              </div>
              <div class="card-body p-0">
                <div class="table-responsive-standard">
                  <table
                    id="add-row"
                    class="display table table-hover table-standard mb-0"
                    style="width: 100%;"
                  >
                    <thead>
                      <tr style="background: #f8f9fa;">
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">ID</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Nombre</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Descripción</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545; text-align: center;">Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                          <?php 
                if(isset($unidadMedida) && is_array($unidadMedida) && !empty($unidadMedida)){
                foreach ($unidadMedida as $um): 
            ?>
                          <tr style="transition: all 0.2s;">
                            <td data-label="ID" data-order="<?php echo e((int)$um['id_unidad_medida']); ?>" data-sort="<?php echo e((int)$um['id_unidad_medida']); ?>" style="padding: 15px; vertical-align: middle; font-weight: 500;">
                              <span class="badge" style="background: #dc3545; color: white; padding: 6px 10px; border-radius: 6px;">
                                UM-<?php echo e($um['id_unidad_medida']); ?>
                              </span>
                            </td>
                            <td data-label="Nombre" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                              <span><i class="fa fa-cube me-1" style="color: #dc3545;"></i><?php echo e($um['nombre_medida']); ?></span>
                            </td>
                            <td data-label="Descripción" style="padding: 15px; vertical-align: middle; color: #666;">
                              <span><?php echo e($um['descripcion_medida']); ?></span>
                            </td>
                            <td data-label="Acciones" style="padding: 15px; vertical-align: middle; text-align: center;">
                              <div id='acciones' class="btn-group" role="group">
                                <a
                                onclick="ObtenerUnidadMedida(<?php echo e($um['id_unidad_medida']); ?>)"
                                data-bs-toggle="modal"
                                data-bs-target="#unidadMedidaModalModificar"      
                                type="button"
                                class="btn btn-sm"
                                title='Modificar'
                                style="background: #cc1d1d; color: white; border-radius: 6px 0 0 6px; border: none;"
                                >
                                  <i class="fa fa-edit"></i>
                                </a>
                                <a href="#"
                                  onclick="return EliminarUnidadMedida(event, <?php echo e($um['id_unidad_medida']); ?>);"
                                  type="button"
                                  data-bs-toggle="tooltip"
                                  class="btn btn-sm"
                                  title='Eliminar'
                                  style="background: #cc1d1d; color: white; border-radius: 0 6px 6px 0; border: none;"
                                >
                                  <i class="fa fa-trash"></i>
                                </a>
                              </div>
                            </td>
                          </tr>
                                      <?php
            endforeach; 
        } else {
            echo "<tr><td colspan='6' class='text-center py-4'><div class='alert alert-info'><i class='fa fa-info-circle me-2'></i>No hay unidades de medida registradas.</div></td></tr>";
        } ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

<?php
require_once 'components/footer.php';
require_once 'components/scripts.php';
?>


<!-- Modal Agregar -->
<div class="modal fade" id="unidadMedidaModal" tabindex="-1" aria-labelledby="unidadMedidaModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
      <form id="formUnidadMedida" enctype="multipart/form-data" onsubmit="return validar_formulario()" method="post" action="index.php?url=unidades&action=registrar">
        <div class="modal-header" style="background: #dc3545; border: none; padding: 20px 25px;">
          <h5 class="modal-title" id="unidadMedidaModalLabel" style="color: white; font-weight: 600;">
            <i class="fa fa-plus-circle me-2"></i>Nueva Unidad de Medida
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body" style="padding: 25px; background: #f8f9fa;">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nombreUnidadMedida" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-cube me-2" style="color: #dc3545;"></i>Nombre *</label>
              <input maxlength="50" type="text" class="form-control" id="nombreUnidadMedida" name="nombreUnidadMedida" placeholder="Ingrese el nombre" style="border-radius: 8px;" oninput="validar_nombre_medida();actualizarContador(this,50)" required>
              <span id="errorUnidadMedida" style="color:#dc3545"></span>
              <small class="contador-char" style="display:block;text-align:right;font-size:11px;color:#888;"><span>0</span>/50</small>
            </div>

            <div class="col-md-6 mb-3">
              <label for="descripcionUnidadMedida" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-align-left me-2" style="color: #dc3545;"></i>Descripción *</label>
              <input maxlength="100" type="text" class="form-control" id="descripcionUnidadMedida" name="descripcionUnidadMedida" placeholder="Ingrese la descripción" style="border-radius: 8px;" oninput="validar_descripcion_medida();actualizarContador(this,100)" required>
              <span id="errorDescripcionMedida" style="color:#dc3545"></span>
              <small class="contador-char" style="display:block;text-align:right;font-size:11px;color:#888;"><span>0</span>/100</small>
            </div>
          </div>

          <!-- Nota informativa -->
          <div class="alert alert-info d-flex align-items-center" role="alert" style="border-radius: 8px; background: #d1ecf1; border: none;">
            <i class="fa fa-info-circle me-2" style="color: #0c5460;"></i>
            <small style="color: #0c5460;"><strong>Nota:</strong> Los campos marcados con * son obligatorios.</small>
          </div>
        </div>
        <div class="modal-footer" style="background: #f8f9fa; border-top: 1px solid #dee2e6; padding: 20px 25px;">
          <button type="button" class="btn" data-bs-dismiss="modal" style="background: #6c757d; color: white; border-radius: 8px; padding: 10px 25px;">
            <i class="fa fa-times me-2"></i>Cancelar
          </button>
          <button type="submit" class="btn" style="background: #cc1d1d; color: white; border-radius: 8px; padding: 10px 25px;">
            <i class="fa fa-save me-2"></i>Registrar Unidad de Medida
          </button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Modal Modificar -->
<div class="modal fade" id="unidadMedidaModalModificar" tabindex="-1" aria-labelledby="unidadMedidaModalModificarLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
      <form id="formUnidadMedidaModificar" enctype="multipart/form-data" onsubmit="return validar_formulario_modificado()" method="post" action="index.php?url=unidades&action=modificar">
        <div class="modal-header" style="background: #dc3545; border: none; padding: 20px 25px;">
          <h5 class="modal-title" id="unidadMedidaModalModificarLabel" style="color: white; font-weight: 600;">
            <i class="fa fa-edit me-2"></i>Modificar Unidad de Medida
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body" style="padding: 25px; background: #f8f9fa;">
          <input type="hidden" class="form-control" id="idEdit" name="idEdit" required>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nombreUnidadMedidaEdit" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-cube me-2" style="color: #dc3545;"></i>Nombre *</label>
              <input maxlength="50" type="text" class="form-control" id="nombreUnidadMedidaEdit" name="nombreUnidadMedidaEdit" placeholder="Ingrese el nombre" style="border-radius: 8px;" oninput="validar_nombre_modificado();actualizarContador(this,50)" required>
              <span id="errorUnidadMedidaEdit" style="color:#dc3545"></span>
              <small class="contador-char" style="display:block;text-align:right;font-size:11px;color:#888;"><span>0</span>/50</small>
            </div>

            <div class="col-md-6 mb-3">
              <label for="descripcionUnidadMedidaEdit" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-align-left me-2" style="color: #dc3545;"></i>Descripción *</label>
              <input maxlength="100" type="text" class="form-control" id="descripcionUnidadMedidaEdit" name="descripcionUnidadMedidaEdit" placeholder="Ingrese la descripción" style="border-radius: 8px;" oninput="validar_descripcion_modificado();actualizarContador(this,100)" required>
              <span id="errorDescripcionEdit" style="color:#dc3545"></span>
              <small class="contador-char" style="display:block;text-align:right;font-size:11px;color:#888;"><span>0</span>/100</small>
            </div>
          </div>

          <!-- Nota informativa -->
          <div class="alert alert-info d-flex align-items-center" role="alert" style="border-radius: 8px; background: #d1ecf1; border: none;">
            <i class="fa fa-info-circle me-2" style="color: #0c5460;"></i>
            <small style="color: #0c5460;"><strong>Nota:</strong> Los campos marcados con * son obligatorios.</small>
          </div>
        </div>
        <div class="modal-footer" style="background: #f8f9fa; border-top: 1px solid #dee2e6; padding: 20px 25px;">
          <button type="button" class="btn" data-bs-dismiss="modal" style="background: #6c757d; color: white; border-radius: 8px; padding: 10px 25px;">
            <i class="fa fa-times me-2"></i>Cancelar
          </button>
          <button type="submit" class="btn" style="background: #dc3545; color: white; border-radius: 8px; padding: 10px 25px;">
            <i class="fa fa-edit me-2"></i>Modificar Unidad de Medida
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Reporte Modal -->
<div class="modal fade" id="ReporteModal" tabindex="-1" aria-labelledby="ReporteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content estadisticos-modal-content">
            <div class="modal-header estadisticos-modal-header">
                <h5 class="modal-title" id="ReporteModalLabel">
                    <i class="fa fa-chart-bar me-2"></i>Reportes de Sistema
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body estadisticos-modal-body">
                <!-- Materias Primas - Tarjeta de estadísticas -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h6 class="estadisticos-modal-subtitle"><i class="fa fa-chart-line me-2"></i>Reporte Estadístico</h6>
                        <article class="estadisticos-modulo-card">
                        <div class="estadisticos-modulo-body">
                            <div class="d-flex align-items-start gap-3">
                                <div class="estadisticos-modulo-icon">
                                    <i class="fa-solid fa-archive"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <h4 class="estadisticos-modulo-name">Unidades de Medida</h4>
                                    <p class="estadisticos-modulo-desc">Estadísticas de unidades de medida</p>
                                </div>
                            </div>
                        </div>
                        <div class="estadisticos-modulo-footer">
                            <button id="VerReporteGrafico" type="button" class="estadisticos-modulo-btn"
                                onclick="verReporteGraficoUnidadMedida()">
                                <span>Ver estadísticas</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </article>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6 class="estadisticos-modal-subtitle"><i class="fa fa-file-alt me-2"></i>Reportes Generales</h6>
                        <div class="card report-card h-100">
                        <div class="card-header" style="background: #f8f9fa; border-bottom: 2px solid #cc1d1d;">
                            <h5 class="mb-0"><i class="fa fa-industry me-2" style="color: #cc1d1d;"></i>Unidad de Medida</h5>
                        </div>
                        <div class="card-body">
                            <form action="index.php?url=reportesPDF&action=pdf" method="GET" target="_blank">
                                <input type="hidden" name="url" value="reportes_generales">
                                <input type="hidden" name="action" value="pdf">
                                <input type="hidden" name="tipo" value="unidad_medida">

                                <button type="submit" id="generarPDFBtn" class="btn w-100" style="background: #cc1d1d; color: white;">
                                    <i class="fas fa-file-pdf me-2"></i>Generar PDF
                                </button>
                            </form>
                </div>
                    </div>
                </div>
                </div>
            </div>
            <div class="modal-footer estadisticos-modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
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

<script src="assets/js/validaciones/unidadMedida_validaciones.js"></script>
<script src="assets/js/ajax/unidadMedida_ajax.js"></script>
<script src="assets/js/driver/tour_unidadMedida.js"></script>

    <script src="assets/js/ajax/reportes_estadisticos_ajax.js"></script>
    <script src="assets/js/mostrarModalEstadisticos.js"></script>
    <script src="assets/js/reportes/unidadMedida_reporte.js"></script>
    <script src="assets/js/exportarReportePDF.js"></script>

  </body>
</html>