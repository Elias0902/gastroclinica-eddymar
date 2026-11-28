<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Modulos - Larense C.A</title>
    <link rel="stylesheet" href="assets/css/table-responsive-standard.css" />
    <?php require_once 'components/links.php'; ?>
    <style>
        .modulo-enlace {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border: 1px solid #dee2e6;
            border-radius: 20px;
            background: #f8f9fa;
            color: #495057;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            max-width: 180px;
        }
        .modulo-enlace span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .modulo-enlace i { font-size: 0.75rem; color: #dc3545; }
        .modulo-enlace:hover {
            background: #dc3545;
            border-color: #dc3545;
            color: #fff;
        }
        .modulo-enlace:hover i { color: #fff; }
    </style>
</head>
<body>
    <?php require_once 'components/menu.php'; ?>
    <?php require_once 'components/header.php'; ?>

    <!-- Espaciado superior para evitar choque con header -->
    <div style="padding-top: 60px;"></div>

    <div class="container-fluid px-4">
        <div class="page-inner">

            <!-- Header de pagina estilizado -->
            <div class="page-header-custom mb-3">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center">
                        <div class="icon-circle me-3" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                            <i class="fas fa-th-large" style="color: white;"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color: var(--text-primary, #333); font-size: 1.1rem;">Seguridad</h4>
                            <p class="mb-0" style="color: var(--text-secondary, #6c757d); font-size: 0.8rem;">Gestion integral de la empresa Larense C.A</p>
                        </div>
                    </div>
                    <button id="tour-btn-ayuda" onclick="iniciarTour()" class="btn btn-dark shadow-sm ms-2" style="border-radius: 50%; width: 42px; height: 42px;" title="Ayuda / Recorrido guiado"><i class="fa fa-question"></i></button>
                </div>
            </div>

            <!-- Header de Modulos con boton de accion -->
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <h2 class="mb-0 modulos-title" style="font-weight: 800; font-size: 1.6rem; letter-spacing: -0.5px;">
                            <span>GESTION DE</span> <span style="color: #dc3545;">MODULOS</span>
                        </h2>
                        <div style="width: 40px; height: 3px; background: #dc3545; margin-top: 4px;"></div>
                        <p class="mb-0 modulos-subtitle" style="font-size: 0.75rem; letter-spacing: 1px; margin-top: 4px; text-transform: uppercase;">Modulos del Sistema</p>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button id="tour-btn-registrar" class="btn shadow-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#moduloModal"
                        style="background: #cc1d1d; border: none; padding: 10px 20px; color: white; border-radius: 32px;">
                        <i class="fas fa-plus me-1"></i>
                        REGISTRAR MODULO
                    </button>
                </div>
            </div>

            <!-- Nota informativa -->
            <div class="alert alert-info d-flex align-items-center mb-3" role="alert" style="border-radius: 8px; background: #d1ecf1; border: none;">
                <i class="fa fa-info-circle me-2" style="color: #0c5460;"></i>
                <small style="color: #0c5460;">Los modulos registrados aqui apareceran automaticamente en la <strong>Matriz de Permisos por Rol</strong> dentro de <strong>Roles y Permisos</strong>.</small>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow border-0" style="border-radius: 12px; overflow: hidden;">
                        <!-- Header de tabla con color -->
                        <div class="card-header py-3" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none;">
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="card-title mb-0" style="color: white; font-weight: 600;">
                                    <i class="fa fa-list me-2"></i>Consulta de Modulos
                                </h4>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive-standard">
                                <table id="add-row" class="display table table-hover table-standard mb-0" style="width: 100%;">
                                    <thead>
                                        <tr style="background: #f8f9fa;">
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">ID</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Nombre</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Descripcion</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545; text-align: center;">Tipo</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545; text-align: center;">Grupo</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545; text-align: center;">Enlace</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545; text-align: center;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // verifica si existen modulos y los muestra
                                        if(isset($modulos) && is_array($modulos) && !empty($modulos)){

                                            // Orden y agrupación igual al sidebar (por defecto)
                                            $orden_grupos = [
                                                'General'          => [20, 10, 6, 11],
                                                'Socios'           => [4, 3],
                                                'Catálogo'         => [2, 1],
                                                'Inventario'       => [13, 12],
                                                'Finanzas'         => [5, 7, 9, 8, 22, 23],
                                                'Documentos'       => [19],
                                                'Seguridad'        => [15, 21, 17, 18, 16, 14, 24, 25],
                                            ];
                                            // Ubicar el módulo "Modulos" (id variable) dentro de Seguridad
                                            foreach ($modulos as $mm) {
                                                if (strcasecmp($mm['nombre_modulo'], 'Modulos') === 0) {
                                                    $orden_grupos['Seguridad'][] = (int)$mm['id_modulo'];
                                                }
                                            }
                                            // Mapas id -> grupo y id -> orden
                                            $grupo_de = []; $orden_de = []; $oi = 0;
                                            foreach ($orden_grupos as $gnom => $gids) {
                                                foreach ($gids as $gid) { $grupo_de[$gid] = $gnom; $orden_de[$gid] = $oi++; }
                                            }
                                            // Ordenar como el sidebar; los no mapeados quedan al final (Otros)
                                            $mods_ordenados = $modulos;
                                            usort($mods_ordenados, function($a, $b) use ($orden_de) {
                                                $oa = $orden_de[(int)$a['id_modulo']] ?? 9999;
                                                $ob = $orden_de[(int)$b['id_modulo']] ?? 9999;
                                                if ($oa === $ob) return ((int)$a['id_modulo']) <=> ((int)$b['id_modulo']);
                                                return $oa <=> $ob;
                                            });

                                        foreach ($mods_ordenados as $modulo):
                                            $grupo_modulo = $grupo_de[(int)$modulo['id_modulo']] ?? 'Otros';
                                        ?>
                                        <tr style="transition: all 0.2s;" data-id="<?php echo e($modulo['id_modulo']); ?>">
                                            <td data-label="ID" style="padding: 15px; vertical-align: middle; font-weight: 500;">
                                                <span class="badge" style="background: #dc3545; color: white; padding: 6px 10px; border-radius: 6px;">
                                                    MD-<?php echo str_pad($modulo['id_modulo'], 2, '0', STR_PAD_LEFT); ?>
                                                </span>
                                            </td>
                                            <td data-label="Nombre" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                                                <span><i class="fa fa-th-large me-1" style="color: #dc3545;"></i><?php echo htmlspecialchars($modulo['nombre_modulo']); ?></span>
                                            </td>
                                            <td data-label="Descripcion" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                                                <span><?php echo htmlspecialchars($modulo['descripcion']); ?></span>
                                            </td>
                                            <td data-label="Tipo" style="padding: 15px; vertical-align: middle; text-align: center;">
                                                <?php $es_seguridad = ($modulo['tipo_modulo'] ?? '') === 'Seguridad'; ?>
                                                <span class="badge" style="background: <?php echo $es_seguridad ? '#dc3545' : '#28a745'; ?>; color: white; padding: 6px 12px; border-radius: 20px; font-weight: 600;">
                                                    <i class="fa <?php echo $es_seguridad ? 'fa-shield-alt' : 'fa-briefcase'; ?> me-1"></i><?php echo htmlspecialchars($modulo['tipo_modulo'] ?? ''); ?>
                                                </span>
                                            </td>
                                            <td data-label="Grupo" style="padding: 15px; vertical-align: middle; text-align: center;">
                                                <span class="badge" style="background: #495057; color: white; padding: 6px 12px; border-radius: 20px; font-weight: 600;">
                                                    <?php echo htmlspecialchars($grupo_modulo); ?>
                                                </span>
                                            </td>
                                            <td data-label="Enlace" style="padding: 15px; vertical-align: middle; text-align: center;">
                                                <?php $ruta_mod = trim($modulo['ruta'] ?? ''); ?>
                                                <?php if ($ruta_mod !== ''): ?>
                                                <a href="index.php?url=<?php echo htmlspecialchars($ruta_mod); ?>" class="modulo-enlace" title="Ir a /<?php echo htmlspecialchars($ruta_mod); ?>">
                                                    <i class="fa fa-external-link-alt"></i>
                                                    <span>/<?php echo htmlspecialchars($ruta_mod); ?></span>
                                                </a>
                                                <?php else: ?>
                                                <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td data-label="Acciones" style="padding: 15px; vertical-align: middle; text-align: center;">
                                                <div id="acciones" class="btn-group" role="group">
                                                    <a
                                                        onclick="VerDetalleModulo(<?php echo e($modulo['id_modulo']); ?>)"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#moduloDetalleModal"
                                                        type="button"
                                                        class="btn btn-sm"
                                                        title='Ver Detalle'
                                                        style="background: #cc1d1d; color: white; border-radius: 6px 0 0 6px; border: none;"
                                                    >
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                    <a
                                                        onclick="ObtenerModulo(<?php echo e($modulo['id_modulo']); ?>)"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#moduloModalModificar"
                                                        type="button"
                                                        class="btn btn-sm"
                                                        title='Modificar'
                                                        style="background: #cc1d1d; color: white; border: none;"
                                                    >
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <a href="#"
                                                        onclick="return EliminarModulo(event,<?php echo e($modulo['id_modulo']); ?>)"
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
                                            echo "<tr><td colspan='7'>No hay registros.</td></tr>";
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

    <!-- MODAL MODULO (Crear) -->
    <div class="modal fade" id="moduloModal" tabindex="-1" aria-labelledby="moduloModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
        <form id="formModulo" onsubmit="return validar_formulario()" method="post" action="index.php?url=modulos&action=registrar">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 20px 25px;">
            <h5 class="modal-title" id="moduloModalLabel" style="color: white; font-weight: 600;">
                <i class="fa fa-plus-circle me-2"></i>Nuevo Modulo
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" style="padding: 25px; background: #f8f9fa;">
            <div class="mb-3">
                <label for="nombreModulo" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-tag me-2" style="color: #dc3545;"></i>Nombre del Modulo *</label>
                <input maxlength="50" type="text" class="form-control" id="nombreModulo" name="nombreModulo" placeholder="Ingrese el nombre del modulo" style="border-radius: 8px;" oninput="validar_nombre()" required>
                <span id="errorModulo" class="error-messege text-danger small"></span>
            </div>
            <div class="mb-3">
                <label for="descripcionModulo" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-align-left me-2" style="color: #dc3545;"></i>Descripcion del Modulo *</label>
                <textarea maxlength="100" class="form-control" rows="4" cols="50" id="descripcionModulo" name="descripcionModulo" placeholder="Ingrese la descripcion" style="border-radius: 8px;" oninput="validar_descripcion()" required></textarea>
                <span id="errorDescripcion" class="error-messege text-danger small"></span>
            </div>
            <div class="mb-3">
                <label for="tipoModulo" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-layer-group me-2" style="color: #dc3545;"></i>Tipo de Modulo *</label>
                <select class="form-select" id="tipoModulo" name="tipoModulo" style="border-radius: 8px;" required>
                    <option value="">Seleccione un tipo</option>
                    <option value="Negocio">Negocio</option>
                    <option value="Seguridad">Seguridad</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="rutaModulo" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-link me-2" style="color: #dc3545;"></i>Ruta (URL) *</label>
                <input maxlength="50" type="text" class="form-control" id="rutaModulo" name="rutaModulo" placeholder="ej: dashboard1" style="border-radius: 8px;" oninput="formatear_ruta(this); validar_ruta()" required>
                <span id="errorRuta" class="error-messege text-danger small"></span>
                <small class="text-muted d-block">Se usa como index.php?url=<strong>ruta</strong>. Se ajusta solo (minúsculas, sin espacios ni símbolos).</small>
            </div>
            <div class="mb-3">
                <label for="iconoModulo" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-icons me-2" style="color: #dc3545;"></i>Icono *</label>
                <input maxlength="50" type="text" class="form-control" id="iconoModulo" name="iconoModulo" placeholder="ej: fa-cubes" value="fa-circle" style="border-radius: 8px;" required>
                <small class="text-muted">Clase FontAwesome (ej: fa-cubes, fa-users, fa-truck).</small>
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
                <i class="fa fa-save me-2"></i>Registrar Módulo
            </button>
            </div>
        </form>
        </div>
    </div>
    </div>

    <!-- MODAL MODULO (Modificar) -->
    <div class="modal fade" id="moduloModalModificar" tabindex="-1" aria-labelledby="moduloModalModificarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
        <form id="formModuloModificar" onsubmit="return validar_formulario_modificado()" method="post" action="index.php?url=modulos&action=modificar">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 20px 25px;">
            <h5 class="modal-title" id="moduloModalModificarLabel" style="color: white; font-weight: 600;">
                <i class="fa fa-edit me-2"></i>Modificar Modulo
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" style="padding: 25px; background: #f8f9fa;">
            <input type="hidden" class="form-control" id="id" name="id" required>
            <div class="mb-3">
                <label for="nombreModuloEdit" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-tag me-2" style="color: #dc3545;"></i>Nombre del Modulo *</label>
                <input maxlength="50" type="text" class="form-control" id="nombreModuloEdit" name="nombreModulo" placeholder="Ingrese el nombre" style="border-radius: 8px;" oninput="validar_nombre_modificado()" required>
                <span id="errorModuloEdit" class="error-messege text-danger small"></span>
            </div>
            <div class="mb-3">
                <label for="descripcionModuloEdit" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-align-left me-2" style="color: #dc3545;"></i>Descripcion del Modulo *</label>
                <textarea maxlength="100" class="form-control" rows="4" cols="50" id="descripcionModuloEdit" name="descripcionModulo" placeholder="Ingrese la descripcion" style="border-radius: 8px;" oninput="validar_descripcion_modificado()" required></textarea>
                <span id="errorDescripcionEdit" class="error-messege text-danger small"></span>
            </div>
            <div class="mb-3">
                <label for="tipoModuloEdit" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-layer-group me-2" style="color: #dc3545;"></i>Tipo de Modulo *</label>
                <select class="form-select" id="tipoModuloEdit" name="tipoModulo" style="border-radius: 8px;" required>
                    <option value="">Seleccione un tipo</option>
                    <option value="Negocio">Negocio</option>
                    <option value="Seguridad">Seguridad</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="rutaModuloEdit" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-link me-2" style="color: #dc3545;"></i>Ruta (URL) *</label>
                <input maxlength="50" type="text" class="form-control" id="rutaModuloEdit" name="rutaModulo" placeholder="ej: dashboard1" style="border-radius: 8px;" oninput="formatear_ruta(this); validar_ruta_modificado()" required>
                <span id="errorRutaEdit" class="error-messege text-danger small"></span>
                <small class="text-muted d-block">Se ajusta solo (minúsculas, sin espacios ni símbolos).</small>
            </div>
            <div class="mb-3">
                <label for="iconoModuloEdit" class="form-label" style="color: #333; font-weight: 500;"><i class="fa fa-icons me-2" style="color: #dc3545;"></i>Icono *</label>
                <input maxlength="50" type="text" class="form-control" id="iconoModuloEdit" name="iconoModulo" placeholder="ej: fa-cubes" style="border-radius: 8px;" required>
                <small class="text-muted">Clase FontAwesome (ej: fa-cubes, fa-users).</small>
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

    <!-- MODAL MODULO (Ver Detalle) -->
    <div class="modal fade" id="moduloDetalleModal" tabindex="-1" aria-labelledby="moduloDetalleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 20px 25px;">
                <h5 class="modal-title" id="moduloDetalleModalLabel" style="color: white; font-weight: 600;">
                    <i class="fa fa-eye me-2"></i>Detalle del Modulo
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" style="padding: 25px; background: #f8f9fa;">
                <div class="mb-3">
                    <label class="form-label" style="color: #6c757d; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">ID</label>
                    <p id="detalleModuloId" class="mb-0" style="color: #333; font-weight: 600;"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color: #6c757d; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;"><i class="fa fa-tag me-1" style="color: #dc3545;"></i>Titulo / Nombre</label>
                    <p id="detalleModuloNombre" class="mb-0" style="color: #333; font-weight: 600;"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color: #6c757d; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;"><i class="fa fa-layer-group me-1" style="color: #dc3545;"></i>Tipo</label>
                    <p class="mb-0"><span id="detalleModuloTipo" class="badge" style="color: white; padding: 6px 12px; border-radius: 20px; font-weight: 600;"></span></p>
                </div>
                <div class="mb-1">
                    <label class="form-label" style="color: #6c757d; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;"><i class="fa fa-align-left me-1" style="color: #dc3545;"></i>Descripcion</label>
                    <p id="detalleModuloDescripcion" class="mb-0" style="color: #333;"></p>
                </div>
            </div>
            <div class="modal-footer" style="background: #f8f9fa; border-top: 1px solid #dee2e6; padding: 20px 25px;">
                <button type="button" class="btn" data-bs-dismiss="modal" style="background: #6c757d; color: white; border-radius: 8px; padding: 10px 25px;">
                    <i class="fa fa-times me-2"></i>Cerrar
                </button>
            </div>
        </div>
    </div>
    </div>

    <script src="assets/js/ajax/modulos_ajax.js"></script>
    <script src="assets/js/validaciones/modulos_validaciones.js"></script>
    <script src="assets/js/driver/tour_modulo.js"></script>
    <script src="assets/js/animacionesJs/dashboard_perfiles.js"></script>
    <?php require_once 'components/footer.php'; ?>
    <?php require_once 'components/scripts.php'; ?>

    <!-- DataTable propio para Módulos: conserva el orden por grupo (como el sidebar) -->
    <script>
    $(function () {
        if (!$.fn || !$.fn.DataTable) return;

        // Quitar fila placeholder con colspan (DataTables no la soporta)
        $('#tabla-modulos tbody tr').filter(function () {
            return $(this).find('td[colspan]').length > 0;
        }).remove();

        if ($.fn.DataTable.isDataTable('#tabla-modulos')) {
            $('#tabla-modulos').DataTable().destroy();
        }

        $('#tabla-modulos').DataTable({
            "language": { "url": "assets/js/DataTables/spanish.json", 'info': true },
            responsive: true,
            pagingType: "simple_numbers",
            order: [],            // conserva el orden de PHP (agrupado como el sidebar)
            dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                 "<'row'<'col-sm-12'tr>>" +
                 "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        });
    });
    </script>
</body>
</html>
