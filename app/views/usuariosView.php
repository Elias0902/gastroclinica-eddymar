<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios - Larense C.A</title>
    <?php require_once 'components/links.php'; ?>
    <link rel="stylesheet" href="assets/css/usuarioStyle.css">
    <link rel="stylesheet" href="assets/css/stylesModules/usuarios.css" />
    <link rel="stylesheet" href="assets/css/table-responsive-standard.css" />
    <link rel="stylesheet" href="assets/css/stylesModules/reportes_estadisticos.css" />

</head>
<body>
    <?php require_once 'components/menu.php'; ?>
    <?php require_once 'components/header.php'; ?>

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
                <h3 class="fw-bold mb-0" style="color: #333;">Gestión de Usuarios</h3>
                <nav aria-label="breadcrumb" class="mt-1">
                  <ol class="breadcrumb mb-0" style="background: none; padding: 0;">
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #dc3545;"><i class="icon-home"></i></a></li>
                    <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #666;">Dashboard</a></li>
                    <li class="breadcrumb-item active" style="color: #333;">Usuarios</li>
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
              data-bs-target="#usuarioModal"
              style="background: #cc1d1d; border: none; padding: 10px 20px; color: white; border-radius: 32px;"
            >
              <i class="fa fa-plus me-2"></i>
              Registrar Usuario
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
                    <i class="fa fa-list me-2"></i>Consulta de Usuarios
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
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">IMG</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Nombre</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Email</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Rol</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545; text-align: center;">Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                          <?php 
                //verifica si cliente existe o esta vacia en dado caso que este vacia muestra clientes no 
                // registrados ya que si el usuario que realizo la pedticion no tiene el permiso en cambio 
                // si lo tiene muestra la informacion
                if(isset($usuarios) && is_array($usuarios) && !empty($usuarios)){
                foreach ($usuarios as $usuario): 
            ?>
                          <tr style="transition: all 0.2s;" data-id="<?php echo e($usuario['id_usuario']); ?>">
                            <td data-label="ID" data-order="<?php echo e((int)$usuario['id_usuario']); ?>" data-sort="<?php echo e((int)$usuario['id_usuario']); ?>" style="padding: 15px; vertical-align: middle; font-weight: 500;">
                              <span class="badge" style="background: #dc3545; color: white; padding: 6px 10px; border-radius: 6px;">
                                US-<?php echo e($usuario['id_usuario']); ?>
                              </span>
                            </td>
                            <td data-label="IMG" style="padding: 15px; vertical-align: middle;">
                              <span><img src="<?php echo !empty($usuario['avatar']) ? $usuario['avatar'] : 'assets/img/perfiles/default.png'; ?>"
                                   onerror="this.src='assets/img/perfiles/default.png'"
                                   style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 2px solid #f0f0f0; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"></span>
                            </td>
                            <td data-label="Nombre" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                              <span><?php echo e($usuario['nombre_usuario']); ?></span>
                            </td>
                            <td data-label="Email" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                              <span><?php echo e($usuario['email_usuario']); ?></span>
                            </td>
                            <td data-label="Rol" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                              <span><?php echo e($usuario['nombre_rol']); ?></span>
                            </td>
                            <td data-label="Acciones" style="padding: 15px; vertical-align: middle; text-align: center;">
                              <div id='acciones' class="btn-group" role="group">
                                <!-- Ver Detalle -->
                                <a
                                  onclick="VerDetalleUsuario(<?php echo e($usuario['id_usuario']); ?>)"
                                  data-bs-toggle="modal"
                                  data-bs-target="#usuarioDetalleModal"      
                                  type="button"
                                  class="btn btn-sm"
                                  title='Ver Detalle'
                                  style="background: #cc1d1d; color: white; border-radius: 6px 0 0 6px; border: none;"
                                >
                                  <i class="fa fa-eye"></i>
                                </a>
                                <a
                                  onclick="ObtenerUsuario(<?php echo e($usuario['id_usuario']); ?>)"
                                  data-bs-toggle="modal"
                                  data-bs-target="#usuarioModalModificar"      
                                  type="button"
                                  class="btn btn-sm"
                                  title='Modificar'
                                  style="background: #cc1d1d; color: white; border: none;"
                                >
                                  <i class="fa fa-edit"></i>
                                </a>
                                <a href="#"
                                  onclick="return EliminarUsuario(event,<?php echo e($usuario['id_usuario']); ?>)"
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

    <!-- Modal Crear/Editar Usuario -->
    <div class="modal fade" id="usuarioModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitulo">
                        <i class="fas fa-user-plus me-2"></i>Nuevo Usuario
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="formUsuario" onsubmit="return validar_formulario_usuario()" method="post" action="index.php?url=usuarios&action=registrar">
                        <input type="hidden" name="id_usuario" id="id_usuario">

                        <div class="mb-3">
                            <label class="form-label">Nombre de Usuario</label>
                            <input maxlength="50" type="text" class="form-control" name="nombre_usuario" id="nombre_usuario" oninput='username_validacion()' required>
                            <span id="errorUsername" class="error-messege text-danger small"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo Electronico</label>
                            <input maxlength="50" type="email" class="form-control" name="email_usuario" id="email_usuario" oninput='email_validacion()' required>
                            <span id="errorEmail" class="error-messege text-danger small"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Rol</label>
                            <div class="d-flex gap-2">
                            <select class="form-select" name="id_rol" id="id_rol" oninput='validar_rol()' required>
                                <option value="">Selecciona un rol</option>
                            </select>
                            <button type="button" id="btnCrearRol" class="btn btn-outline-danger" title="Crear nuevo rol" onclick="AbrirModalRol()"><i class="fa fa-plus"></i></button>
                            </div>
                            <span id="errorRolSelect" class="error-messege text-danger small"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contrasena <small class="text-muted" id="passwordHelp">(Dejar en blanco para mantener actual)</small></label>
                            <input maxlength="50" type="password" class="form-control" name="password" id="password" oninput='password_validacion()' required>
                            <span id="errorPW" class="error-messege text-danger small"></span>
                            <small class="text-muted">Minimo 6 caracteres, una mayuscula y un punto</small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-save">
                                <i class="fas fa-save me-2"></i>Registrar Usuario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal MODIFICAR Usuario -->
<div class="modal fade" id="usuarioModalModificar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTituloModificar">
                    <i class="fas fa-user-edit me-2"></i>Modificar Usuario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formUsuarioModificar" onsubmit="return validar_formulario_modificado()" method="post" action="index.php?url=usuarios&action=modificar">
                    <!-- ID OCULTO (IMPORTANTE) -->
                    <input type="hidden" name="id_usuarioEdit" id="id_usuarioEdit">

                    <div class="mb-3">
                        <label class="form-label">Nombre de Usuario</label>
                        <input maxlength="50" type="text" class="form-control" name="nombre_usuarioEdit" id="nombre_usuarioEdit" oninput='validar_nombre_modificado()' required>
                        <span id="errorUsernameEdit" class="error-messege text-danger small"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Correo Electrónico</label>
                        <input maxlength="50" type="email" class="form-control" name="email_usuarioEdit" id="email_usuarioEdit" oninput='validar_email_modificado()' required>
                        <span id="errorEmailEdit" class="error-messege text-danger small"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Rol</label>
                        <select class="form-select" name="id_rolEdit" id="id_rolEdit" oninput='validar_rol_modificado()' required>
                            <option value="">Selecciona un rol</option>
                        </select>
                        <span id="errorRolEdit" class="error-messege text-danger small"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nueva Contraseña 
                            <small class="text-muted">(Dejar en blanco para NO cambiar)</small>
                        </label>
                        <input maxlength="50" type="password" class="form-control" name="passwordEdit" id="passwordEdit" placeholder="Nueva contraseña" oninput='validar_password_modificado()' required>
                        <span id="errorPWMod" class="error-messege text-danger small"></span>
                        <small class="text-muted">Mínimo 6 caracteres (solo si cambias contraseña)</small>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="limpiarModalModificar()">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-2"></i>Modificar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Ver Detalle Usuario -->
<div class="modal fade" id="usuarioDetalleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">

      <!-- Header -->
      <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 25px; position: relative;">
        <div class="d-flex align-items-center w-100 gap-3">
          <img id="detalleImgUsuario" src="" alt=""
               onerror="this.src='assets/img/perfiles/default.png'"
               style="width: 70px; height: 70px; border-radius: 50%; border: 4px solid white; object-fit: cover; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
          <div style="color: white;">
            <h4 class="mb-0 fw-bold" id="detalleNombreUsuario">—</h4>
            <small class="opacity-75" id="detalleIdUsuario">US-000</small>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar" style="position: absolute; top: 20px; right: 20px;"></button>
      </div>

      <!-- Body -->
      <div class="modal-body p-4" style="background: #f8f9fa;">
        <div class="row g-3 mb-3">
          <div class="col-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
              <div class="card-body text-center p-3">
                <small class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">Correo</small>
                <span class="fw-semibold" id="detalleEmailUsuario" style="font-size: 0.85rem; word-break: break-all;">—</span>
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
              <div class="card-body text-center p-3">
                <small class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">Rol</small>
                <span class="badge" id="detalleRolUsuario" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; padding: 6px 16px; border-radius: 20px; font-size: 0.85rem;">—</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="modal-footer" style="background: #f1f3f4; border-top: none; padding: 16px 20px;">
        <button type="button" class="btn w-100 fw-bold" data-bs-dismiss="modal"
                style="background: #e8eaed; color: #5f6368; border: none; border-radius: 12px; padding: 12px; letter-spacing: 1px;">
          CERRAR DETALLE
        </button>
      </div>
    </div>
  </div>
</div>



    <!-- MODAL ROL (Crear/Editar) -->
    <div class="modal fade" id="rolModal" tabindex="-1" aria-labelledby="rolModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
        <form id="formRol" onsubmit="AgregarRol(event)">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 20px 25px;">
            <h5 class="modal-title" id="rolModalLabel" style="color: white; font-weight: 600;">
                <i class="fa fa-plus-circle me-2"></i>Nuevo Rol
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" style="padding: 25px; background: #f8f9fa;">
            <div class="mb-3">
                <label for="nombreRol" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-tag me-2" style="color: #dc3545;"></i>Nombre de Rol *</label>
                <input maxlength="50" type="text" class="form-control" id="nombreRol" name="nombreRol" placeholder="Ingrese el nombre del rol" style="border-radius: 8px;" oninput="validar_nombre()" required>
                <span id="errorRol" class="error-messege text-danger small"></span>
            </div>
            <div class="mb-3">
                <label for="nombreRol" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-tag me-2" style="color: #dc3545;"></i>Descripcion de Rol *</label>
                <textarea maxlength="80" class="form-control" rows="4" cols="50" id="descripcionRol" name="descripcionRol" placeholder="Ingrese la descripcion" style="border-radius: 8px;" oninput="validar_descripciono()" required></textarea>
                <span id="errorDescripcion" class="error-messege text-danger small"></span>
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
                <i class="fa fa-save me-2"></i>Registrar Permiso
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
                <!-- Usuarios - Tarjeta de estadísticas -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h6 class="estadisticos-modal-subtitle"><i class="fa fa-chart-line me-2"></i>Reporte Estadístico</h6>
                        <article class="estadisticos-modulo-card">
                        <div class="estadisticos-modulo-body">
                            <div class="d-flex align-items-start gap-3">
                                <div class="estadisticos-modulo-icon">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <h4 class="estadisticos-modulo-name">Usuarios</h4>
                                    <p class="estadisticos-modulo-desc">Estadísticas de usuarios</p>
                                </div>
                            </div>
                        </div>
                        <div class="estadisticos-modulo-footer">
                            <button type="button" id="VerReporteGrafico" class="estadisticos-modulo-btn"
                                onclick="verReporteGraficoUsuarios()">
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
                            <h5 class="mb-0"><i class="fa fa-users-cog me-2" style="color: #cc1d1d;"></i>Usuarios</h5>
                        </div>
                        <div class="card-body">
                            <form action="index.php?url=reportesPDF&action=pdf" method="GET" target="_blank">
                                <input type="hidden" name="url" value="reportes_generales">
                                <input type="hidden" name="action" value="pdf">
                                <input type="hidden" name="tipo" value="usuarios">
                                
                                <div class="filter-section">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Fecha Desde</label>
                                            <input type="date" name="fecha_desde" class="form-control">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Fecha Hasta</label>
                                            <input type="date" name="fecha_hasta" class="form-control">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Rol</label>
                                        <select name="filtro" id="rolReport" class="form-select">
                                            <option value="">Seleccione una opción</option>
                                        </select>
                                    </div>
                                </div>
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

    <script src="assets/js/validaciones/usuarios_validaciones.js"></script>
    <script src="assets/js/validaciones/roles_validaciones.js"></script>
    <script src="assets/js/ajax/usuarios_ajax.js"></script>
    <script src="assets/js/driver/tour_usuario.js"></script>

        <script src="assets/js/ajax/reportes_estadisticos_ajax.js"></script>
    <script src="assets/js/mostrarModalEstadisticos.js"></script>
    <script src="assets/js/reportes/usuarios_reporte.js"></script>
    <script src="assets/js/exportarReportePDF.js"></script>

    <?php require_once 'components/scripts.php'; ?>
    <?php require_once 'components/footer.php'; ?>
</body>
</html>
