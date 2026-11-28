<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title> Tasas</title>
    <?php
    require_once 'components/links.php';
    ?>
    <link rel="stylesheet" href="assets/css/validaciones.css" />
    <link rel="stylesheet" href="assets/css/stylesModules/categorias.css" />
    <link rel="stylesheet" href="assets/css/stylesModules/tasa.css" />
    <link rel="stylesheet" href="assets/css/table-responsive-standard.css" />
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
              <div class="icon-circle me-3" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fa fa-tags" style="color: white; font-size: 20px;"></i>
              </div>
              <div>
                <h3 class="fw-bold mb-0" style="color: #333;">Gestión de Tasas Cambiarias</h3>
                <nav aria-label="breadcrumb" class="mt-1">
                  <ol class="breadcrumb mb-0" style="background: none; padding: 0;">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #dc3545;"><i class="icon-home"></i></a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #666;">Dashboard</a></li>
                    <li class="breadcrumb-item active" style="color: #333;">Tasa</li>
                  </ol>
                </nav>
              </div>
            </div>
            <div class="d-flex align-items-center">
              <button
                id="tour-btn-registrar"
                class="btn shadow-sm"
                data-bs-toggle="modal"
                data-bs-target="#tasaModal"
                style="background: #cc1d1d; border: none; padding: 10px 20px; color: white; border-radius: 32px;"
              >
                <i class="fa fa-plus me-2"></i>
                Registrar Tasa
              </button>
              <button onclick="iniciarTour()" id="tour-btn-ayuda" class="btn btn-dark shadow-sm ms-2" style="border-radius: 50%; width: 42px; height: 42px;" title="Ayuda / Recorrido guiado"><i class="fa fa-question"></i></button>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            <div class="card shadow border-0" style="border-radius: 12px; overflow: hidden;">
              <!-- Header de tabla con color -->
              <div class="card-header py-3" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none;">
                <div class="d-flex align-items-center justify-content-between">
                  <h4 class="card-title mb-0" style="color: white; font-weight: 600;">
                    <i class="fa fa-list me-2"></i>Consulta de Tasas Cambiarias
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
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Monto</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Moneda</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Fecha</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545; text-align: center;">Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                          <?php 
                //verifica si cliente existe o esta vacia en dado caso que este vacia muestra clientes no 
                // registrados ya que si el usuario que realizo la pedticion no tiene el permiso en cambio 
                // si lo tiene muestra la informacion
                if(isset($tasas) && is_array($tasas) && !empty($tasas)){
                foreach ($tasas as $tasa): 
            ?>
                          <tr style="transition: all 0.2s;" data-id="<?php echo e($tasa['id_tasa']); ?>">
                            <td data-label="ID" style="padding: 15px; vertical-align: middle; font-weight: 500;">
                              <span class="badge" style="background: #dc3545; color: white; padding: 6px 10px; border-radius: 6px;">
                                TS-00<?php echo e($tasa['id_tasa']); ?>
                              </span>
                            </td>
                            <td data-label="Monto" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                              <span><i class="fa fa-tag me-1" style="color: #dc3545;"></i><?php echo e($tasa['monto_tasa']); ?></span>
                            </td>
                            <td data-label="Monto" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                              <span><i class="fa fa-tag me-1" style="color: #dc3545;"></i><?php echo e($tasa['nombre_moneda']); ?></span>
                            </td>
                            <td data-label="Fecha" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                              <span><i class="fa fa-calendar me-1" style="color: #dc3545;"></i><?php echo e($tasa['fecha_tasa']); ?></span>
                            </td>
                            <td data-label="Acciones" style="padding: 15px; vertical-align: middle; text-align: center;">
                              <div id="acciones" class="btn-group" role="group">
                                <a
                                  onclick="ObtenerTasa(<?php echo e($tasa['id_tasa']); ?>)"
                                  data-bs-toggle="modal"
                                  data-bs-target="#tasaModalModificar"      
                                  type="button"
                                  class="btn btn-sm"
                                  title='Modificar'
                                  style="background: #cc1d1d; color: white; border: none;"
                                >
                                  <i class="fa fa-edit"></i>
                                </a>
                                <a href="#"
                                  onclick="return EliminarTasa(event,<?php echo e($tasa['id_tasa']); ?>)"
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
            //Imprime esta informacion en caso de estar vacia la variable             
            endforeach; 
        } else {
            echo "<tr><td colspan='6'>No hay registros.</td></tr>";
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


<!-- Modal -->
<div class="modal fade" id="tasaModal" tabindex="-1" aria-labelledby="tasaModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
      <form id="tasaCategoria" onsubmit="return validar_formulario_tasa()" method="post" action="index.php?url=tasa&action=registrar">
        <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 20px 25px;">
          <h5 class="modal-title" id="categoriaModalLabel" style="color: white; font-weight: 600;">
            <i class="fa fa-plus-circle me-2"></i>Nueva Tasa
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body" style="padding: 25px; background: #f8f9fa;">
          <div class="mb-3">
            <label for="nombreTasa" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-tag me-2" style="color: #dc3545;"></i>Monto *</label>
            <input type="number" class="form-control" id="monto_tasa" name="monto_tasa" step="0.01" min="0" placeholder="Ingrese el monto" style="border-radius: 8px;" oninput="validar_monto()" required>
            <span id="errorTasa" class="error-messege text-danger small"></span>
          </div>
          <div class="mb-3">
            <label for="moneda_tasa" class="form-label" style="color: #333; font-weight: 500;">
              <i class="fa fa-money-bill-wave me-2" style="color: #dc3545;"></i>Moneda *
            </label>
            <div class="d-flex gap-2">
            <select class="form-select" id="moneda_tasa" name="moneda_tasa" style="border-radius: 8px;" required>
              <option value="" disabled selected>Seleccione una moneda</option>
            </select>
            <button type="button" id="btnCrearMoneda" class="btn btn-outline-danger" title="Crear nueva moneda" onclick="AbrirModalMoneda()"><i class="fa fa-plus"></i></button>
            </div>
            <span id="errorTasa" class="error-messege text-danger small"></span>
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
            <i class="fa fa-save me-2"></i>Registrar Tasa
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

      <!-- Footer -->
      <div class="modal-footer" style="background: #f1f3f4; border-top: none; padding: 20px;">
        <button type="button" class="btn w-100 fw-bold" data-bs-dismiss="modal" style="background: #e8eaed; color: #5f6368; border: none; border-radius: 12px; padding: 12px; letter-spacing: 1px;">
          CERRAR DETALLE
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Modificar -->
<div class="modal fade" id="tasaModalModificar" tabindex="-1" aria-labelledby="tasaModalModificarLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
      <form id="forTasaModificar" onsubmit="return validar_formulario_modificado()" method="post" action="index.php?url=tasa&action=modificar">
        <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 20px 25px;">
          <h5 class="modal-title" id="categoriaModalModificarLabel" style="color: white; font-weight: 600;">
            <i class="fa fa-edit me-2"></i>Modificar Tasa
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body" style="padding: 25px; background: #f8f9fa;">
          <input type="hidden" class="form-control" id="id" name="id" placeholder="" required>
          <div class="mb-3">
            <label for="nombreCategoriaEdit" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-tag me-2" style="color: #dc3545;"></i>Nombre de categoría *</label>
            <input type="number" class="form-control" id="montoTasaEdit" name="montoTasaEdit" step="0.01" min="0" placeholder="Ingrese el monto" style="border-radius: 8px;" oninput="validar_monto_modificado()" required>
            <span id="errorTasaEdit" class="error-messege text-danger small"></span>
          </div>
          <div class="mb-3">
            <label for="moneda_tasa" class="form-label" style="color: #333; font-weight: 500;">
              <i class="fa fa-money-bill-wave me-2" style="color: #dc3545;"></i>Moneda *
            </label>
            <select class="form-select" id="monedaTasaEdit" name="monedaTasaEdit" style="border-radius: 8px;" required>
              <option value="" disabled selected>Seleccione una moneda</option>
            </select>
            <span id="errorTasa" class="error-messege text-danger small"></span>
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
            <i class="fa fa-edit me-2"></i>Modificar
          </button>
        </div>
      </form>
    </div>
  </div>
</div>



<!-- Modal Agregar -->
<div class="modal fade" id="monedaModal" tabindex="-1" aria-labelledby="monedaModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
      <form id="formMoneda" enctype="multipart/form-data" onsubmit="AgregarMoneda(event)">
        <div class="modal-header" style="background: #dc3545; border: none; padding: 20px 25px;">
          <h5 class="modal-title" id="monedaModalLabel" style="color: white; font-weight: 600;">
            <i class="fa fa-plus-circle me-2"></i>Nueva Moneda
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body" style="padding: 25px; background: #f8f9fa;">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nombreMoneda" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-cube me-2" style="color: #dc3545;"></i>Nombre *</label>
              <input maxlength="50" type="text" class="form-control" id="nombreMoneda" name="nombreMoneda" placeholder="Ingrese el nombre" style="border-radius: 8px;" oninput="validar_nombre();actualizarContador(this,50)" required>
              <span id="errorMoneda" style="color:#dc3545"></span>
              <small class="contador-char" style="display:block;text-align:right;font-size:11px;color:#888;"><span>0</span>/50</small>
            </div>

            <div class="col-md-6 mb-3">
              <label for="descripcionMoneda" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-align-left me-2" style="color: #dc3545;"></i>Descripción *</label>
              <input maxlength="100" type="text" class="form-control" id="descripcionMoneda" name="descripcionMoneda" placeholder="Ingrese la descripción" style="border-radius: 8px;" oninput="validar_descripcion();actualizarContador(this,100)" required>
              <span id="errorDescripcion" style="color:#dc3545"></span>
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
            <i class="fa fa-save me-2"></i>Registrar Moneda
          </button>
        </div>
      </form>
    </div>
  </div>
</div>


<script src="assets/js/validaciones/tasa_validaciones.js"></script>
<script src="assets/js/validaciones/moneda_validaciones.js"></script>
<script src="assets/js/ajax/tasa_ajax.js"></script>
<script src="assets/js/driver/tour_tasa.js"></script>
  </body>
</html>