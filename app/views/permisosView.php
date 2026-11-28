<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Roles y Permisos - Larense C.A</title>
    <link rel="stylesheet" href="assets/css/permisoStyle.css?v=2">
    <link rel="stylesheet" href="assets/css/stylesModules/permisos.css" />
    <link rel="stylesheet" href="assets/css/table-responsive-standard.css" />
    <?php require_once 'components/links.php'; ?>
</head>
<body>
    <?php require_once 'components/menu.php'; ?>
    <?php require_once 'components/header.php'; ?>

    <!-- Espaciado superior para evitar choque con header -->
    <div style="padding-top: 60px;"></div>

    <div class="container-fluid px-4">
        <div class="page-inner">

            <!-- Header de página estilizado -->
            <div class="page-header-custom mb-3">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle me-3" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                            <i class="fas fa-user-shield" style="color: white;"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color: #333; font-size: 1.1rem;">Seguridad</h4>
                            <p class="mb-0" style="color: #6c757d; font-size: 0.8rem;">Gestión integral de la empresa Larense C.A</p>
                        </div>
                    </div>
                    <button onclick="iniciarTour()" id="tour-btn-ayuda" class="btn btn-dark shadow-sm ms-2" style="border-radius: 50%; width: 42px; height: 42px;" title="Ayuda / Recorrido guiado"><i class="fa fa-question"></i></button>
                </div>
            </div>

            <!-- Header de Roles y Permisos con botones de acción -->
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <h2 class="mb-0 permisos-titulo" style="font-weight: 800; font-size: 1.6rem; letter-spacing: -0.5px;">
                            <span class="permisos-titulo">ROLES</span> <span style="color: #dc3545;">Y PERMISOS</span>
                        </h2>
                        <div style="width: 40px; height: 3px; background: #dc3545; margin-top: 4px;"></div>
                        <p class="mb-0" style="color: #6c757d; font-size: 0.75rem; letter-spacing: 1px; margin-top: 4px; text-transform: uppercase;">Gestión de Acceso y Seguridad</p>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button id="tour-btn-registrar" class="btn shadow-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#rolModal"
                        style="background: #cc1d1d; border: none; padding: 10px 20px; color: white; border-radius: 32px;">
                        <i class="fas fa-user-plus me-1"></i>
                        REGISTRAR ROL
                    </button>
                </div>
            </div>

            <div class="row">
          <div class="col-md-12">
            <div class="card shadow border-0" style="border-radius: 12px; overflow: hidden;">
              <!-- Header de tabla con color -->
              <div class="card-header py-3" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none;">
                <div class="d-flex align-items-center justify-content-between">
                  <h4 class="card-title mb-0" style="color: white; font-weight: 600;">
                    <i class="fa fa-list me-2"></i>Consulta de Roles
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
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Descripcion</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545; text-align: center;">Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                          <?php 
                //verifica si cliente existe o esta vacia en dado caso que este vacia muestra clientes no 
                // registrados ya que si el usuario que realizo la pedticion no tiene el permiso en cambio 
                // si lo tiene muestra la informacion
                if(isset($roles) && is_array($roles) && !empty($roles)){
                foreach ($roles as $rol): 
            ?>
                          <tr style="transition: all 0.2s;" data-id="<?php echo e($rol['id_rol']); ?>">
                            <td data-label="ID" style="padding: 15px; vertical-align: middle; font-weight: 500;">
                              <span class="badge" style="background: #dc3545; color: white; padding: 6px 10px; border-radius: 6px;">
                                RL-00<?php echo e($rol['id_rol']); ?>
                              </span>
                            </td>
                            <td data-label="Nombre" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                              <span><i class="fa fa-tag me-1" style="color: #dc3545;"></i><?php echo e($rol['nombre_rol']); ?></span>
                            </td>
                            <td data-label="Nombre" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                              <span><i class="fa fa-tag me-1" style="color: #dc3545;"></i><?php echo e($rol['descripcion']); ?></span>
                            </td>
                            <td data-label="Acciones" style="padding: 15px; vertical-align: middle; text-align: center;">
                              <div id="acciones" class="btn-group" role="group">
                                <!-- Ver Detalle -->
                                <a
                                  onclick="VerDetalleRol(<?php echo e($rol['id_rol']); ?>)"
                                  data-bs-toggle="modal"
                                  data-bs-target="#rolDetalleModal"      
                                  type="button"
                                  class="btn btn-sm"
                                  title='Ver Detalle'
                                  style="background: #cc1d1d; color: white; border-radius: 6px 0 0 6px; border: none;"
                                >
                                  <i class="fa fa-eye"></i>
                                </a>
                                <a
                                  onclick="ObtenerRol(<?php echo e($rol['id_rol']); ?>)"
                                  data-bs-toggle="modal"
                                  data-bs-target="#rolModalModificar"      
                                  type="button"
                                  class="btn btn-sm"
                                  title='Modificar'
                                  style="background: #cc1d1d; color: white; border: none;"
                                >
                                  <i class="fa fa-edit"></i>
                                </a>
                                <a href="#"
                                  onclick="return EliminarRol(event,<?php echo e($rol['id_rol']); ?>)"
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

    <!-- GESTION DE PERMISOS (CRUD) -->
    <div class="permisos-container mt-4">
        <div class="permisos-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2" style="background: #f8f9fa; color: #333; padding: 15px 20px;">
            <div>
                <h4 class="permisos-titulo" style="font-size: 0.95rem; font-weight: 700; margin: 0; text-transform: uppercase;">GESTIÓN DE PERMISOS</h4>
                <small style="color: #6c757d; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">Administración de Permisos y Permisos Especiales</small>
            </div>
            <button id="tour-btn-registrar-permiso" class="btn shadow-sm"
                data-bs-toggle="modal"
                data-bs-target="#permisoModal"
                style="background: #cc1d1d; border: none; padding: 10px 20px; color: white; border-radius: 32px;">
                <i class="fas fa-plus me-1"></i>
                REGISTRAR PERMISO
            </button>
        </div>
        <div class="table-responsive">
            <table id="tablaPermisos" class="table table-custom mb-0">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 15px; color: #dc3545; font-weight: 600;">ID</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600;">Nombre del Permiso</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600;" class="text-center">Tipo</th>
                        <th style="padding: 15px; color: #dc3545; font-weight: 600;" class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbodyPermisosCrud">
                    <tr>
                        <td colspan="4" class="text-center py-4" style="color: #6c757d;">Cargando permisos...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

                    <!-- Tabla Permisos -->
                    <div class="permisos-container">
                        <div class="permisos-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2" style="background: #f8f9fa; color: #333; padding: 15px 20px;">
                            <div>
                                <h4 class="permisos-titulo" style="font-size: 0.95rem; font-weight: 700; margin: 0; text-transform: uppercase;">MATRIZ DE PERMISOS POR ROL (CRUD)</h4>
                                <small style="color: #6c757d; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">Configuración Global de Accesos</small>
                            </div>
                            <select id="rolSelectPermisos" class="form-select" style="width: auto; background: white; color: #333; border: 1px solid #dee2e6; font-size: 0.8rem; font-weight: 600; padding: 6px 30px 6px 12px;" oninput="ObtenerPermisosRol(this.value)">
                                <option value="">Seleccione un Rol</option>
                                <option id='id_rol' value=""></option>
                            </select>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-custom mb-0">
                                <thead id="theadPermisos">
                                    <tr>
                                        <th>Módulo</th>
                                        <th class="text-center">Agregar</th>
                                        <th class="text-center">Consultar</th>
                                        <th class="text-center">Modificar</th>
                                        <th class="text-center">Eliminar</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyPermisos">

                                </tbody>
                            </table>
                        </div>
                    </div>

    <!-- PERMISOS ESPECIALES POR USUARIO -->
    <div class="permisos-container mt-4">
        <div class="permisos-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2" style="background: #f8f9fa; color: #333; padding: 15px 20px;">
            <div>
                <h4 class="permisos-titulo" style="font-size: 0.95rem; font-weight: 700; margin: 0; text-transform: uppercase;">PERMISOS ESPECIALES POR USUARIO</h4>
                <small style="color: #6c757d; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">Configuración Individual de Accesos</small>
            </div>
            <select id="usuarioSelectPermisos" class="form-select" style="width: auto; background: white; color: #333; border: 1px solid #dee2e6; font-size: 0.8rem; font-weight: 600; padding: 6px 30px 6px 12px;">
                <option value="">Cargando usuarios...</option>
            </select>
        </div>
        <div id="permisosEspecialesContainer" style="min-height: 100px;">
            <div class="text-center py-5" style="color: #6c757d;">
                <i class="fas fa-user-check fa-3x mb-3" style="color: #dee2e6;"></i>
                <p>Seleccione un usuario para ver sus permisos especiales.</p>
            </div>
        </div>
    </div>


                </div>
            </div>
        </div>
    </div>



    <!-- MODAL ROL (Crear/Editar) -->
    <div class="modal fade" id="rolModal" tabindex="-1" aria-labelledby="rolModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
        <form id="formCategoria" onsubmit="return validar_formulario()" method="post" action="index.php?url=roles&action=registrar">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 20px 25px;">
            <h5 class="modal-title" id="categoriaModalLabel" style="color: white; font-weight: 600;">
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
                <i class="fa fa-save me-2"></i>Registrar Rol
            </button>
            </div>
        </form>
        </div>
    </div>
    </div>

        <!-- Modal Modificar -->
    <div class="modal fade" id="rolModalModificar" tabindex="-1" aria-labelledby="rolModalModificarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
        <form id="formRolModificar" onsubmit="return validar_formulario_modificado()" method="post" action="index.php?url=roles&action=modificar">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 20px 25px;">
            <h5 class="modal-title" id="categoriaModalModificarLabel" style="color: white; font-weight: 600;">
                <i class="fa fa-edit me-2"></i>Modificar Rol
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" style="padding: 25px; background: #f8f9fa;">
            <input type="hidden" class="form-control" id="id" name="id" placeholder="" required>
            <div class="mb-3">
                <label for="nombreRolEdit" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-tag me-2" style="color: #dc3545;"></i>Nombre de Rol *</label>
                <input maxlength="50" type="text" class="form-control" id="nombreRolEdit" name="nombreRol" placeholder="Ingrese el nombre" style="border-radius: 8px;" oninput="validar_nombre_modificado()" required>
                <span id="errorCategoriaEdit" class="error-messege text-danger small"></span>
            </div>
            <div class="mb-3">
                <label for="nombreRolEdit" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-tag me-2" style="color: #dc3545;"></i>Descripcion de Rol *</label>
                <textarea maxlength="80" class="form-control" rows="4" cols="50" id="descripcionRolEdit" name="descripcionRol" placeholder="Ingrese la descripcion" style="border-radius: 8px;" oninput="validar_descripcion_modificado()" required></textarea>
                <span id="errorDescripcionEdit" class="error-messege text-danger small"></span>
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

    <!-- MODAL REGISTRAR PERMISO -->
    <div class="modal fade" id="permisoModal" tabindex="-1" aria-labelledby="permisoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
        <form id="formPermiso" onsubmit="return guardarPermiso(event)">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 20px 25px;">
            <h5 class="modal-title" id="permisoModalLabel" style="color: white; font-weight: 600;">
                <i class="fa fa-plus-circle me-2"></i>Nuevo Permiso
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" style="padding: 25px; background: #f8f9fa;">
            <div class="mb-3">
                <label for="nombrePermiso" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-lock me-2" style="color: #dc3545;"></i>Nombre del Permiso *</label>
                <input maxlength="50" type="text" class="form-control" id="nombrePermiso" name="nombrePermiso" placeholder="Ej: Exportar, Imprimir, Anular..." style="border-radius: 8px;" oninput="validar_nombre_permiso()" required>
                <span id="errorPermiso" class="error-messege text-danger small"></span>
            </div>
            <div class="mb-3">
                <label for="tipoPermiso" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-sliders-h me-2" style="color: #dc3545;"></i>Tipo de Permiso *</label>
                <select id="tipoPermiso" name="tipoPermiso" class="form-select" style="border-radius: 8px;" onchange="validar_tipo_permiso()" required>
                    <option value="CRUD">CRUD</option>
                    <option value="Especial" selected>Especial</option>
                </select>
                <span id="errorTipoPermiso" class="error-messege text-danger small"></span>
            </div>
            <div class="alert alert-info d-flex align-items-center" role="alert" style="border-radius: 8px; background: #d1ecf1; border: none;">
                <i class="fa fa-info-circle me-2" style="color: #0c5460;"></i>
                <small style="color: #0c5460;"><strong>Nota:</strong> Los permisos tipo <strong>CRUD</strong> aparecerán en la matriz de permisos por rol. Los tipo <strong>Especial</strong> aparecerán en los permisos especiales por usuario.</small>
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

    <!-- MODAL MODIFICAR PERMISO -->
    <div class="modal fade" id="permisoModalModificar" tabindex="-1" aria-labelledby="permisoModalModificarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
        <form id="formPermisoModificar" onsubmit="return guardarPermisoEdit(event)">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 20px 25px;">
            <h5 class="modal-title" id="permisoModalModificarLabel" style="color: white; font-weight: 600;">
                <i class="fa fa-edit me-2"></i>Modificar Permiso
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" style="padding: 25px; background: #f8f9fa;">
            <input type="hidden" class="form-control" id="idPermisoMod" name="idPermisoMod" required>
            <div class="mb-3">
                <label for="nombrePermisoEdit" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-lock me-2" style="color: #dc3545;"></i>Nombre del Permiso *</label>
                <input maxlength="50" type="text" class="form-control" id="nombrePermisoEdit" name="nombrePermisoEdit" placeholder="Ingrese el nombre del permiso" style="border-radius: 8px;" oninput="validar_nombre_permiso_edit()" required>
                <span id="errorPermisoEdit" class="error-messege text-danger small"></span>
            </div>
            <div class="mb-3">
                <label for="tipoPermisoEdit" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-sliders-h me-2" style="color: #dc3545;"></i>Tipo de Permiso *</label>
                <select id="tipoPermisoEdit" name="tipoPermisoEdit" class="form-select" style="border-radius: 8px;" onchange="validar_tipo_permiso_edit()" required>
                    <option value="CRUD">CRUD</option>
                    <option value="Especial">Especial</option>
                </select>
                <span id="errorTipoPermisoEdit" class="error-messege text-danger small"></span>
            </div>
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

    <script src="assets/js/ajax/permisos_ajax.js"></script>
    <script src="assets/js/ajax/permisos_especiales_ajax.js"></script>
    <script src="assets/js/ajax/permisos_crud_ajax.js"></script>
    <script src="assets/js/ajax/roles_ajax.js"></script>
    <script src="assets/js/validaciones/roles_validaciones.js"></script>
    <script src="assets/js/validaciones/permisos_validaciones.js"></script>
    <script src="assets/js/driver/tour_permisos.j"></script>
    <script src="assets/js/animacionesJs/dashboard_perfiles.js"></script>
    <?php require_once 'components/scripts.php'; ?>
    <?php require_once 'components/footer.php'; ?>
</body>
</html>
