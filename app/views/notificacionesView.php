<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Notificaciones</title>
    <?php
    require_once 'components/links.php';
    ?>
    <link rel="stylesheet" href="assets/css/validaciones.css" />
    <link rel="stylesheet" href="assets/css/stylesModules/notificaciones.css" />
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
              <div class="icon-circle me-3" style="background: #dc3545; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fa fa-bell" style="color: white; font-size: 20px;"></i>
              </div>
              <div>
                <h3 class="fw-bold mb-0" style="color: #333;">Gestión de Notificaciones</h3>
                <nav aria-label="breadcrumb" class="mt-1">
                  <ol class="breadcrumb mb-0" style="background: none; padding: 0;">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #dc3545;"><i class="icon-home"></i></a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #666;">Dashboard</a></li>
                    <li class="breadcrumb-item active" style="color: #333;">Notificaciones</li>
                  </ol>
                </nav>
              </div>
            </div>
            <div class="d-flex gap-2">
              <button id="tour-btn-limpiar" onclick="LimpiarLeidas()" class="btn shadow-sm"
                style="background: #6c757d; border: none; padding: 10px 20px; color: white; border-radius: 32px;">
                <i class="fa fa-trash me-2"></i>Limpiar leídas
              </button>
              <button id="tour-btn-todas-vistas" onclick="modificarTodasNotificaciones()" class="btn shadow-sm"
                style="background: #cc1d1d; border: none; padding: 10px 20px; color: white; border-radius: 32px;">
                <i class="fa fa-check-double me-2"></i>Marcar todas leídas
              </button>
              <button id="tour-btn-ayuda" onclick="iniciarTour()" class="btn btn-dark shadow-sm ms-2" style="border-radius: 50%; width: 42px; height: 42px;" title="Ayuda / Recorrido guiado"><i class="fa fa-question"></i></button>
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
                    <i class="fa fa-list me-2"></i>Consulta de Notificaciones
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
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Titulo</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Descripción</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Fecha</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545; text-align: center;">Estado</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545; text-align: center;">Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                          <?php 
                if(isset($notificaciones) && is_array($notificaciones) && !empty($notificaciones)){
                foreach ($notificaciones as $notificacion): 
            ?>
                          <tr style="transition: all 0.2s; <?php echo $notificacion['visto'] == 1 ? 'background: #fff8f8;' : ''; ?>">
                            <td data-label="ID" style="padding: 15px; vertical-align: middle; font-weight: 500;">
                              <span class="badge" style="background: #dc3545; color: white; padding: 6px 10px; border-radius: 6px;">
                                NOT-<?php echo str_pad($notificacion['id_notificaciones'], 4, '0', STR_PAD_LEFT); ?>
                              </span>
                            </td>
                            <td data-label="Titulo" style="padding: 15px; vertical-align: middle; color: #666; max-width: 350px;">
                              <span><?php echo htmlspecialchars($notificacion['titulo']); ?></span>
                              <?php $__alcance = $notificacion['alcance'] ?? 'especifica'; ?>
                              <?php if ($__alcance === 'global'): ?>
                                <span class="badge" style="background:#0d6efd;color:#fff;padding:3px 8px;border-radius:12px;font-size:.65rem;margin-left:6px;" title="Notificación de todo el sistema">
                                  <i class="fa fa-globe me-1"></i>Global
                                </span>
                              <?php else: ?>
                                <span class="badge" style="background:#6f42c1;color:#fff;padding:3px 8px;border-radius:12px;font-size:.65rem;margin-left:6px;" title="Notificación personal">
                                  <i class="fa fa-user me-1"></i>Específica
                                </span>
                              <?php endif; ?>
                            </td>
                            <td data-label="Descripción" style="padding: 15px; vertical-align: middle; color: #666; max-width: 350px;">
                              <span><?php echo htmlspecialchars($notificacion['descripcion_notificacion']); ?></span>
                            </td>
                            <td data-label="Fecha" style="padding: 15px; vertical-align: middle; color: #666;">
                              <span><i class="fa fa-clock me-1" style="color: #dc3545;"></i><?php echo date('d/m/Y H:i', strtotime($notificacion['fecha_notificacion'])); ?></span>
                            </td>
                            <td data-label="Estado" style="padding: 15px; vertical-align: middle; text-align: center;">
                              <?php if ($notificacion['visto'] == 0): ?>
                                <span style="background: #28a745; color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; display: inline-block;">
                                  <i class="fa fa-check-circle me-1"></i>Leída
                                </span>
                              <?php else: ?>
                                <span style="background: #ffc107; color: #333; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; display: inline-block;">
                                  <i class="fa fa-bell me-1"></i>Nueva
                                </span>
                              <?php endif; ?>
                            </td>
                            <td data-label="Acciones" style="padding: 15px; vertical-align: middle; text-align: center;">
                              <div id="acciones" class="btn-group" role="group">
                                <?php if ($notificacion['visto'] == 1): ?>
                                <button
                                  onclick="MarcarComoLeida(event,<?php echo e($notificacion['id_notificaciones']); ?>)"
                                  type="button"
                                  class="btn btn-sm"
                                  title='Marcar como leída'
                                  style="background: #28a745; color: white; border-radius: 6px 0 0 6px; border: none;"
                                >
                                  <i class="fa fa-check"></i>
                                </button>
                                <?php else: ?>
                                <button type="button" class="btn btn-sm" disabled style="background: #6c757d; color: white; border-radius: 6px 0 0 6px; border: none;" title="Ya leída">
                                  <i class="fa fa-check-double"></i>
                                </button>
                                <?php endif; ?>
                                <a
                                  href="#"
                                  onclick="return VerNotificacion(event, <?php echo e($notificacion['id_notificaciones']); ?>, '<?php echo htmlspecialchars($notificacion['enlace'] ?? '', ENT_QUOTES); ?>')"
                                  type="button"
                                  class="btn btn-sm"
                                  title='Ir al módulo'
                                  style="background: #cc1d1d; color: white; border-radius: 0 6px 6px 0; border: none;"
                                >
                                  <i class="fa fa-external-link-alt"></i>
                                </a>
                              </div>
                            </td>
                          </tr>
                                      <?php
            endforeach; 
        } else {
            echo "<tr><td colspan='5' class='text-center py-4'><div class='alert alert-info'><i class='fa fa-info-circle me-2'></i>No hay notificaciones registradas.</div></td></tr>";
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

<script src="assets/js/ajax/notificaciones_ajax.js"></script>
<script src="assets/js/driver/tour_notificaciones.js"></script>

  </body>
</html>
