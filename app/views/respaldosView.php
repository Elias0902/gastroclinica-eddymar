<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respaldos - Larense C.A</title>
    <?php require_once 'components/links.php'; ?>
    <link rel="stylesheet" href="assets/css/stylesModules/respaldos.css" />
    <link rel="stylesheet" href="assets/css/table-responsive-standard.css" />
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
                            <i class="fa fa-database" style="color: white; font-size: 20px;"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0" style="color: #333;">Gestión de Respaldos</h3>
                            <nav aria-label="breadcrumb" class="mt-1">
                                <ol class="breadcrumb mb-0" style="background: none; padding: 0;">
                                    <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #dc3545;"><i class="icon-home"></i></a></li>
                                    <li class="breadcrumb-item"><a href="index.php?url=dashboard" style="color: #666;">Dashboard</a></li>
                                    <li class="breadcrumb-item active" style="color: #333;">Respaldos</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <button id="tour-btn-registrar" class="btn shadow-sm" onclick="abrirModalRespaldo()"
                            style="background:#cc1d1d; border:none; padding:10px 20px; color:white; border-radius:32px;">
                            <i class="fa fa-plus me-2"></i>Registrar Respaldo
                        </button>
                        <button id="tour-btn-restaurar" class="btn shadow-sm" onclick="abrirModalRestaurar()"
                            style="background:#198754; border:none; padding:10px 20px; color:white; border-radius:32px;">
                            <i class="fa fa-undo me-2"></i>Restaurar
                        </button>
                        <button id="tour-btn-automatico" class="btn shadow-sm" onclick="abrirModalAutomatico()"
                            id="btnAutomatico"
                            style="background:#0d6efd; border:none; padding:10px 20px; color:white; border-radius:32px;">
                            <i class="fa fa-clock-o me-2"></i>Automático
                        </button>
                        <button id="tour-btn-ayuda" onclick="iniciarTour()" class="btn btn-dark shadow-sm ms-2" style="border-radius: 50%; width: 42px; height: 42px;" title="Ayuda / Recorrido guiado"><i class="fa fa-question"></i></button>
                    </div>
                </div>
            </div>

            <?php
            $fechaComprobacion = strtotime($estadoAutomatico['fecha'] ?? '');
            $estadoVigente = $fechaComprobacion !== false && abs(time() - $fechaComprobacion) <= 15 * 60;
            $inmutable = $estadoAutomatico['inmutable'] ?? [];
            ?>
            <section class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h4 class="card-title">Respaldos automáticos</h4>
                    <p class="mb-2">Completo los lunes a las 02:00, diferencial diario a las 02:15 e incremental cada hora.</p>
                    <dl class="row mb-0 small">
                        <dt class="col-sm-3">Cadena local</dt>
                        <dd class="col-sm-9">
                            <?php if (env('NATYS_BINLOG_GENERACION') === '' || env('NATYS_BACKUP_USUARIO_ID') === ''): ?>
                                <span class="badge bg-secondary">Sin configurar</span>
                            <?php elseif ($estadoVigente && (!empty($estadoAutomatico['puntos']) || ($estadoAutomatico['estado'] ?? '') === 'ok')): ?>
                                <span class="badge bg-success">Verificada</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Requiere revisión</span>
                            <?php endif; ?>
                            <?= $fechaComprobacion === false ? 'Sin comprobaciones registradas' : e(date('d/m/Y H:i', $fechaComprobacion)) ?>
                        </dd>
                        <dt class="col-sm-3">Copia dentro del proyecto</dt>
                        <dd class="col-sm-9">
                            <?php if (env('NATYS_BACKUP_PROYECTO') !== '1'): ?>
                                Sin configurar
                            <?php elseif ($estadoVigente && ($estadoAutomatico['proyecto']['estado'] ?? '') === 'verificado'): ?>
                                <span class="badge bg-success">Verificada</span>
                                <code><?= e(\App\Natys\Models\Backups\ReplicaLocalRespaldos::CARPETA_PROYECTO) ?>/</code>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Requiere revisión</span>
                            <?php endif; ?>
                        </dd>
                        <dt class="col-sm-3">Réplica en otro volumen</dt>
                        <dd class="col-sm-9">
                            <?= env('NATYS_BACKUP_REPLICA_DIR') === '' ? 'Sin configurar'
                                : ($estadoVigente && isset($estadoAutomatico['replicados']) ? 'Verificada' : 'Requiere revisión') ?>
                        </dd>
                        <dt class="col-sm-3">Retención inmutable (Object Lock)</dt>
                        <dd class="col-sm-9 mb-0">
                            <?php if (env('NATYS_BACKUP_LOCK_BUCKET') === ''): ?>
                                Sin configurar
                            <?php elseif ($estadoVigente && ($inmutable['estado'] ?? '') === 'protegido' && strtotime($inmutable['hasta'] ?? '') > time()): ?>
                                <span class="badge bg-success">Protegida</span>
                                hasta el <?= e(date('d/m/Y H:i', strtotime($inmutable['hasta']))) ?>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Requiere revisión</span>
                            <?php endif; ?>
                        </dd>
                    </dl>
                </div>
            </section>
            <?php if (env('NATYS_BINLOG_GENERACION') !== ''): ?>
                <form class="card shadow-sm border-0 mb-4" method="post" action="index.php?url=respaldos&amp;action=respaldar_cambios">
                    <div class="card-body">
                        <h4 class="card-title">Respaldar cambios</h4>
                        <div class="row g-3 align-items-end">
                            <div class="col-lg-3">
                                <label class="form-label" for="estrategiaCambios">Estrategia</label>
                                <select class="form-select" id="estrategiaCambios" name="estrategia">
                                    <option value="incremental">Incremental</option>
                                    <option value="diferencial">Diferencial</option>
                                </select>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label" for="idCompletoCambios">ID del respaldo completo</label>
                                <input class="form-control" id="idCompletoCambios" name="base" pattern="[a-f0-9]{32}" maxlength="32" required>
                            </div>
                            <div class="col-lg-4">
                                <label class="form-label" for="idAnteriorCambios">ID del incremental anterior</label>
                                <input class="form-control" id="idAnteriorCambios" name="anterior" pattern="[a-f0-9]{32}" maxlength="32"
                                       placeholder="Solo si continúa una cadena incremental">
                            </div>
                            <div class="col-lg-2">
                                <button class="btn btn-danger w-100" type="submit">Crear copia</button>
                            </div>
                        </div>
                        <p class="small text-muted mt-2 mb-0">El ID del completo está en su manifiesto. Las copias de cambios se guardan en la carpeta local de respaldos.</p>
                    </div>
                </form>
            <?php endif; ?>
            <?php if (!empty($copiasCambios)): ?>
                <section class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <h4 class="card-title">Copias de cambios</h4>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr><th>Archivo</th><th>Tipo</th><th>ID de la copia</th><th>Descargas</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($copiasCambios as $copia): ?>
                                        <tr>
                                            <td><?= e($copia['archivo']) ?></td>
                                            <td><?= e(ucfirst($copia['estrategia'])) ?></td>
                                            <td><code><?= e($copia['id']) ?></code></td>
                                            <td class="text-nowrap">
                                                <a class="btn btn-sm btn-danger"
                                                   href="index.php?url=respaldos&amp;action=descargar_cambios&amp;id=<?= e($copia['id']) ?>">SQL</a>
                                                <a class="btn btn-sm btn-outline-secondary"
                                                   href="index.php?url=respaldos&amp;action=descargar_cambios&amp;archivo=manifest&amp;id=<?= e($copia['id']) ?>">Manifiesto</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
            <div class="row mb-4">
                <div class="col-sm-6 col-md-3 mb-3">
                    <div class="card shadow border-0" style="border-radius: 12px; overflow: hidden; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle me-3" style="background: rgba(255,255,255,0.2); width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa fa-database" style="color: white; font-size: 18px;"></i>
                                </div>
                                <div>
                                    <p class="mb-0 small" style="color: rgba(255,255,255,0.8);">Total Respaldos</p>
                                    <h4 class="fw-bold mb-0" style="color: white;"><?php echo count($respaldos); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3 mb-3">
                    <div class="card shadow border-0" style="border-radius: 12px; overflow: hidden; background: linear-gradient(135deg, #28a745 0%, #218838 100%);">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle me-3" style="background: rgba(255,255,255,0.2); width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa fa-copy" style="color: white; font-size: 18px;"></i>
                                </div>
                                <div>
                                    <p class="mb-0 small" style="color: rgba(255,255,255,0.8);">Respaldos Completos</p>
                                    <h4 class="fw-bold mb-0" style="color: white;">
                                        <?php
                                        $completos = 0;
                                        foreach ($respaldos as $r) {
                                            if ($r['tipo_respaldo'] === 'completo') $completos++;
                                        }
                                        echo $completos;
                                        ?>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3 mb-3">
                    <div class="card shadow border-0" style="border-radius: 12px; overflow: hidden; background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle me-3" style="background: rgba(255,255,255,0.2); width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa fa-hdd" style="color: white; font-size: 18px;"></i>
                                </div>
                                <div>
                                    <p class="mb-0 small" style="color: rgba(255,255,255,0.8);">Espacio Usado</p>
                                    <h4 class="fw-bold mb-0" style="color: white;">
                                        <?php
                                        $total_kb = 0;
                                        foreach ($respaldos as $r) {
                                            $total_kb += floatval($r['peso_kb']);
                                        }
                                        echo round($total_kb, 2);
                                        ?> KB
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3 mb-3">
                    <div class="card shadow border-0" style="border-radius: 12px; overflow: hidden; background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%);">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="icon-circle me-3" style="background: rgba(255,255,255,0.2); width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fa fa-table" style="color: white; font-size: 18px;"></i>
                                </div>
                                <div>
                                    <p class="mb-0 small" style="color: rgba(255,255,255,0.8);">Total Registros</p>
                                    <h4 class="fw-bold mb-0" style="color: white;">
                                        <?php
                                        $total_registros = 0;
                                        foreach ($respaldos as $r) {
                                            $total_registros += intval($r['total_registros']);
                                        }
                                        echo number_format($total_registros);
                                        ?>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de Instantáneas -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow border-0" style="border-radius: 12px; overflow: hidden;">
                        <!-- Header de tabla con color -->
                        <div class="card-header py-3" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none;">
                            <div class="d-flex align-items-center justify-content-between">
                                <h4 class="card-title mb-0" style="color: white; font-weight: 600;">
                                    <i class="fa fa-archive me-2"></i>Consulta de Respaldos
                                </h4>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive-standard">
                                <table id="add-row" class="table table-hover table-standard mb-0" style="width: 100%;">
                                    <thead>
                                        <tr style="background: #f8f9fa;">
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">ID</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Nombre Archivo</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Formato</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Tipo Respaldo</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Fecha Creación</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Peso (KB)</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Total Registros</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Usuario</th>
                                            <th style="padding: 15px; color: #dc3545; font-weight: 600; border-bottom: 2px solid #dc3545;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($respaldos)): ?>
                                            <?php foreach ($respaldos as $respaldo): ?>
                                                <tr style="transition: all 0.2s;">
                                                    <td data-label="ID" style="padding: 15px; vertical-align: middle; font-weight: 500;">
                                                        <span class="badge" style="background: #dc3545; color: white; padding: 6px 10px; border-radius: 6px;">
                                                            #<?php echo e($respaldo['id_respaldo']); ?>
                                                        </span>
                                                    </td>
                                                    <td data-label="Nombre Archivo" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                                                        <span><i class="fa fa-file-code text-danger me-2"></i><?= e(empty($respaldo['respaldo_uid'])
                                                            ? $respaldo['nombre_archivo']
                                                            : \App\Natys\Models\RespaldoCompleto::nombreDescarga($respaldo)) ?></span>
                                                    </td>
                                                    <td data-label="Formato" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                                                        <span class="badge bg-light text-dark">.<?php echo e($respaldo['formato']); ?></span>
                                                    </td>
                                                    <td data-label="Tipo Respaldo" style="padding: 15px; vertical-align: middle;">
                                                        <span><?php if ($respaldo['tipo_respaldo'] === 'parcial'): ?>
                                                            <span class="badge" style="background: #ffc107; color: #000; padding: 6px 12px; border-radius: 6px; font-weight: 500;">
                                                                <i class="fa fa-project-diagram me-1"></i>PARCIAL
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge" style="background: #28a745; color: white; padding: 6px 12px; border-radius: 6px; font-weight: 500;">
                                                                <i class="fa fa-copy me-1"></i>COMPLETO
                                                            </span>
                                                        <?php endif; ?></span>
                                                        <?php if (!empty($respaldo['respaldo_uid'])): ?>
                                                            <small class="d-block mt-1"><?= e([
                                                                'ambas' => 'Negocio y seguridad',
                                                                'negocio' => 'Negocio',
                                                                'seguridad' => 'Seguridad',
                                                            ][$respaldo['tipo_bd']]) ?></small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td data-label="Fecha Creación" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                                                        <span><?php
                                                        $fecha = new DateTime($respaldo['fecha_creacion']);
                                                        echo $fecha->format('d/m/Y H:i:s');
                                                        ?></span>
                                                    </td>
                                                    <td data-label="Peso (KB)" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                                                        <span class="badge bg-light text-dark"><?php echo number_format($respaldo['peso_kb'], 2); ?> KB</span>
                                                    </td>
                                                    <td data-label="Total Registros" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                                                        <span><?= $respaldo['total_registros'] === null ? '—' : number_format($respaldo['total_registros']) ?></span>
                                                    </td>
                                                    <td data-label="Usuario" style="padding: 15px; vertical-align: middle; font-weight: 500; color: #333;">
                                                        <span><i class="fa fa-user text-secondary me-1"></i><?php echo htmlspecialchars($respaldo['nombre_usuario']); ?></span>
                                                    </td>
                                                    <td id="acciones" data-label="Acciones" style="padding: 15px; vertical-align: middle;">
                                                        <?php if (empty($respaldo['archivo_disponible'])): ?>
                                                            <span class="badge bg-warning text-dark">Archivo no disponible</span>
                                                        <?php elseif (!empty($respaldo['respaldo_uid'])): ?>
                                                            <a class="btn btn-sm btn-danger"
                                                               href="index.php?url=respaldos&amp;action=descargar&amp;id=<?= e($respaldo['id_respaldo']) ?>">
                                                                <i class="fa fa-download me-1"></i>Descargar
                                                            </a>
                                                            <a class="btn btn-sm btn-outline-secondary"
                                                               href="index.php?url=respaldos&amp;action=descargar&amp;archivo=manifest&amp;id=<?= e($respaldo['id_respaldo']) ?>">Manifiesto</a>
                                                        <?php else: ?>
                                                            <button type="button" class="btn btn-sm btn-danger"
                                                                    onclick="descargarRespaldo(<?= e($respaldo['id_respaldo']) ?>)">
                                                                <i class="fa fa-download me-1"></i>Descargar
                                                            </button>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="9" class="text-center text-muted py-5">
                                                    <i class="fa fa-inbox fa-3x mb-3" style="color: #dee2e6;"></i>
                                                    <p class="mb-0" style="color: #6c757d;">No hay respaldos disponibles</p>
                                                    <small style="color: #adb5bd;">Crea tu primer respaldo para comenzar</small>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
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

<!-- Modal Crear Respaldo  -->
<div class="modal fade" id="modalCrearRespaldo" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; border-radius: 12px 12px 0 0;">
                <h5 class="modal-title fw-bold" style="color: white;">
                    <i class="fa fa-database me-2"></i>Crear Nuevo Respaldo
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?url=respaldos&action=crear_respaldo" method="POST" id="formRespaldo">
                <div class="modal-body p-4">
                    <!-- Paso 1: Selección de Base de Datos -->
                    <div class="mb-4" id="step1">
                        <label class="form-label fw-bold" style="color: #333;">
                            <i class="fa fa-server me-2 text-danger"></i>Seleccionar Base de Datos
                        </label>
                        <select class="form-select" name="base_datos" id="baseDatos" required style="border-radius: 8px; border: 1px solid #dee2e6; padding: 10px;">
                            <option value="">Seleccione una base de datos...</option>
                            <option value="ambas">Negocio y seguridad (respaldo completo SQL)</option>
                            <option value="negocio">Base de Datos del Negocio</option>
                            <option value="seguridad">Base de Datos de Seguridad</option>
                        </select>
                    </div>

                    <!-- Paso 2: Tipo de Respaldo (se muestra dinámicamente) -->
                    <div class="mb-4" id="step2" style="display: none;">
                        <label class="form-label fw-bold" style="color: #333;">
                            <i class="fa fa-cog me-2 text-danger"></i>Tipo de Respaldo
                        </label>
                        <select class="form-select" name="tipo_respaldo" id="tipoRespaldo" required style="border-radius: 8px; border: 1px solid #dee2e6; padding: 10px;">
                            <option value="">Seleccione un tipo...</option>
                            <option value="completo">Respaldo Completo (Todas las tablas)</option>
                            <option value="parcial">Respaldo Parcial (Seleccionar tablas específicas)</option>
                        </select>
                    </div>

                    <!-- Paso 3: Selección de Tablas (se muestra solo para respaldo parcial) -->
                    <div class="mb-3" id="step3" style="display: none;">
                        <label class="form-label fw-bold" style="color: #333;">
                            <i class="fa fa-table me-2 text-danger"></i>Seleccionar Tablas a Respaldar
                        </label>
                        <div class="card" style="border-radius: 8px; border: 1px solid #dee2e6;">
                            <div class="card-body p-3" id="tablasContainer">
                                <!-- Las tablas se cargarán dinámicamente según la base de datos seleccionada -->
                                <div class="text-center text-muted">Seleccione primero el tipo de respaldo</div>
                            </div>
                        </div>
                    </div>

                    <!-- Paso 4: Formato de Respaldo -->
                    <div class="mb-3" id="step4" style="display: none;">
                        <label class="form-label fw-bold" style="color: #333;">
                            <i class="fa fa-file-code-o me-2 text-danger"></i>Formato de Respaldo
                        </label>
                        <select class="form-select" name="formato" id="formatoRespaldo" required style="border-radius: 8px; border: 1px solid #dee2e6; padding: 10px;">
                            <option value="">Seleccione un formato...</option>
                            <option value="sql">SQL (.sql)</option>
                            <option value="json">JSON (.json)</option>
                            <option value="csv">CSV (.csv)</option>
                            <option value="xml">XML (.xml)</option>
                            <option value="zip">ZIP Comprimido</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="border: none; background: #f8f9fa; border-radius: 0 0 12px 12px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px; padding: 10px 20px;">Cancelar</button>
                    <button type="submit" class="btn btn-danger" id="btnCrearRespaldo" disabled style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; padding: 10px 20px; border-radius: 8px;">
                        <i class="fa fa-save me-2"></i>Crear Respaldo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- Modal Ver Detalle Respaldo -->
    <div class="modal fade" id="modalVerDetalle" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
                <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border: none; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title fw-bold" style="color: white;">
                        <i class="fa fa-code me-2"></i>Detalle del Respaldo
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="color: #333;">
                            <i class="fa fa-info-circle me-2 text-info"></i>Información del Respaldo
                        </label>
                        <div id="detalle-info" class="card p-3" style="background: #f8f9fa; border-radius: 8px;"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="color: #333;">
                            <i class="fa fa-database me-2 text-info"></i>Contenido JSON
                        </label>
                        <pre id="detalle-json" style="background: #2d2d2d; color: #f8f8f2; padding: 15px; border-radius: 8px; max-height: 500px; overflow-y: auto; font-size: 13px; line-height: 1.5;"></pre>
                    </div>
                </div>
                <div class="modal-footer" style="border: none; background: #f8f9fa; border-radius: 0 0 12px 12px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px; padding: 10px 20px;">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

<!-- Modal Restaurar Respaldo -->
<div class="modal fade" id="modalRestaurarRespaldo" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #198754 0%, #146c43 100%); border: none; border-radius: 12px 12px 0 0;">
                <h5 class="modal-title fw-bold" style="color: white;">
                    <i class="fa fa-undo me-2"></i>Restaurar Base de Datos
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?url=respaldos&action=restaurar" method="POST"
                  id="formRestaurar" enctype="multipart/form-data">

                <input type="hidden" name="modo_restaurar" id="restModo" value="guardado">

                <div class="modal-body p-4">

                    <!-- Advertencia general -->
                    <div class="alert-warning-dark d-flex align-items-start gap-2 mb-3 p-3" style="background:#fff3cd; border:1px solid #ffc107; border-radius:8px;">
                        <i class="fa fa-exclamation-triangle text-warning mt-1" style="font-size:16px; flex-shrink:0;"></i>
                        <div style="font-size:13px;">
                            <strong>Atención:</strong> La restauración reemplazará <strong>todos los datos actuales</strong> con los del respaldo. Tablas eliminadas, campos borrados y registros perdidos serán recuperados.
                        </div>
                    </div>

                    <!-- Toggle: modo de restauración -->
                    <div class="d-flex gap-2 mb-3">
                        <button type="button" id="btnModoGuardado" onclick="setModoRestaurar('guardado')"
                            class="btn btn-sm flex-fill"
                            style="border-radius:8px; border:2px solid #198754; background:#198754; color:white; padding:8px;">
                            <i class="fa fa-archive me-1"></i>Respaldo guardado
                        </button>
                        <button type="button" id="btnModoArchivo" onclick="setModoRestaurar('archivo')"
                            class="btn btn-sm flex-fill"
                            style="border-radius:8px; border:2px solid #198754; background:transparent; color:#198754; padding:8px;">
                            <i class="fa fa-upload me-1"></i>Subir archivo .sql
                        </button>
                    </div>

                    <!-- Selector de base de datos (siempre visible) -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fa fa-server me-2 text-success"></i>Base de Datos a Restaurar
                        </label>
                        <select class="form-select" name="base_datos" id="restBaseDatos" required style="border-radius:8px; padding:10px;">
                            <option value="">Seleccione una base de datos...</option>
                            <option value="negocio">Base de Datos del Negocio</option>
                            <option value="seguridad">Base de Datos de Seguridad</option>
                        </select>
                    </div>

                    <!-- Alerta: BD actualmente en uso -->
                    <div id="restDbAlert" style="display:none;" class="d-flex align-items-start gap-2 mb-3 p-3" style="border-radius:8px;">
                        <i class="fa fa-info-circle mt-1" style="flex-shrink:0;"></i>
                        <div id="restDbAlertText"></div>
                    </div>

                    <!-- PANEL: Respaldo guardado -->
                    <div id="panelGuardado">
                        <div class="mb-3" id="restStep2" style="display:none;">
                            <label class="form-label fw-bold">
                                <i class="fa fa-archive me-2 text-success"></i>Seleccionar Respaldo
                            </label>
                            <div id="restListaContainer"></div>
                            <input type="hidden" name="id_respaldo" id="restIdRespaldo">
                        </div>
                    </div>

                    <!-- PANEL: Subir archivo .sql -->
                    <div id="panelArchivo" style="display:none;">
                        <label class="form-label fw-bold">
                            <i class="fa fa-file-code-o me-2 text-success"></i>Archivo SQL desde tu PC
                        </label>
                        <div id="restDropZone"
                             style="border:2px dashed #198754; border-radius:10px; padding:24px; text-align:center; cursor:pointer; transition:background 0.2s;"
                             onclick="document.getElementById('restArchivoInput').click()">
                            <i class="fa fa-cloud-upload" style="font-size:28px; color:#198754;"></i>
                            <p class="mb-1 mt-2" style="font-weight:600;">Haz clic o arrastra tu archivo aquí</p>
                            <small class="text-muted">Solo archivos <strong>.sql</strong></small>
                        </div>
                        <input type="file" name="archivo_sql" id="restArchivoInput"
                               accept=".sql" style="display:none;">
                        <!-- Preview del archivo seleccionado -->
                        <div id="restArchivoPreview" style="display:none; margin-top:10px; padding:10px 14px;
                             border-radius:8px; background:#f0fff4; border:1px solid #a3cfbb; font-size:13px;">
                            <i class="fa fa-file-code-o me-2 text-success"></i>
                            <span id="restArchivoNombre"></span>
                            <span id="restArchivoPeso" class="text-muted ms-2"></span>
                            <button type="button" onclick="limpiarArchivoRest()"
                                class="btn btn-sm btn-outline-danger ms-2" style="border-radius:6px; padding:1px 8px;">
                                <i class="fa fa-times"></i>
                            </button>
                        </div>
                    </div>

                </div>
                <div class="modal-footer" style="border:none; background:#f8f9fa; border-radius:0 0 12px 12px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius:8px; padding:10px 20px;">Cancelar</button>
                    <button type="submit" class="btn" id="btnRestaurar" disabled
                        style="background:linear-gradient(135deg,#198754 0%,#146c43 100%); border:none; padding:10px 20px; border-radius:8px; color:white;">
                        <i class="fa fa-undo me-2"></i>Restaurar Base de Datos
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Automático Temporal -->
<div class="modal fade" id="modalAutomatico" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content" style="border-radius:12px; border:none; box-shadow:0 10px 40px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background:linear-gradient(135deg,#0d6efd 0%,#0a58ca 100%); border:none; border-radius:12px 12px 0 0;">
                <h5 class="modal-title fw-bold" style="color:white;">
                    <i class="fa fa-clock-o me-2"></i>Respaldo Automático
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">

                <!-- Estado actual de la programación -->
                <div id="autoEstadoContainer" class="mb-3"></div>

                <form action="index.php?url=respaldos&action=programar" method="POST" id="formAutomatico">

                    <p style="font-size:13px;" class="text-muted mb-3">
                        El Programador de tareas del servidor ejecutará la copia completa según la frecuencia que elijas.
                    </p>

                    <!-- Frecuencia -->
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fa fa-refresh me-2 text-primary"></i>Frecuencia</label>
                        <div class="row g-2" id="frecuenciaOpciones">
                            <?php
                            $opciones = [
                                'semanal'   => ['icon' => 'fa-calendar',       'label' => 'Cada semana',       'desc' => 'Cada 7 días'],
                                'quincenal' => ['icon' => 'fa-calendar-o',     'label' => 'Cada 2 semanas',    'desc' => 'Cada 14 días'],
                                'mensual'   => ['icon' => 'fa-calendar-check-o','label'=> 'Mensual',           'desc' => 'Cada mes'],
                                'anual'     => ['icon' => 'fa-star',           'label' => 'Anual',             'desc' => 'Una vez al año'],
                            ];
                            foreach ($opciones as $val => $op): ?>
                            <div class="col-6">
                                <label class="auto-freq-card d-block p-3 text-center" data-val="<?= $val ?>"
                                    style="border:2px solid #dee2e6; border-radius:10px; cursor:pointer; transition:all 0.2s;">
                                    <i class="fa <?= $op['icon'] ?>" style="font-size:22px; color:#0d6efd;"></i>
                                    <div class="fw-bold mt-1" style="font-size:13px;"><?= e($op['label']) ?></div>
                                    <small class="text-muted"><?= e($op['desc']) ?></small>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" name="frecuencia" id="autoFrecuencia">
                    </div>

                    <!-- Base de datos -->
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fa fa-database me-2 text-primary"></i>¿Qué respaldar?</label>
                        <select class="form-select" name="base_datos" style="border-radius:8px; padding:10px;">
                            <option value="ambas">Ambas bases de datos (recomendado)</option>
                            <option value="negocio">Solo Base de Datos del Negocio</option>
                            <option value="seguridad">Solo Base de Datos de Seguridad</option>
                        </select>
                    </div>

                    <input type="hidden" name="formato" value="sql">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn flex-fill" id="btnGuardarAuto" disabled
                            style="background:linear-gradient(135deg,#0d6efd,#0a58ca); border:none; border-radius:8px; color:white; padding:10px;">
                            <i class="fa fa-check me-2"></i>Activar Programación
                        </button>
                        <button type="button" onclick="desactivarProgramacion()" id="btnDesactivarAuto" style="display:none;"
                            class="btn btn-outline-danger" style="border-radius:8px; padding:10px;">
                            <i class="fa fa-ban me-1"></i>Desactivar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    <script src="assets/js/ajax/respaldos.js"></script>
    <script src="assets/js/driver/tour_respaldo.js"></script>

<?php if (isset($_SESSION['restore_summary'])): ?>
<?php
    $rs         = $_SESSION['restore_summary'];
    $diff       = $rs['diff'] ?? [];
    $bd_nombre  = $rs['base_datos'] === 'negocio' ? 'Base de Datos del Negocio' : 'Base de Datos de Seguridad';
    $id_resp    = $rs['id_respaldo'];
    $usuario    = htmlspecialchars($rs['usuario']);
    $fecha      = $rs['fecha'];

    // clasifica el diff
    $con_cambios = array_filter($diff, function ($d) { return $d['estado'] !== 'igual'; });
    $sin_cambios = array_filter($diff, function ($d) { return $d['estado'] === 'igual'; });
    $todo_igual  = empty($con_cambios);

    $total_despues   = array_sum(array_column($diff, 'despues'));
    $n_tablas        = count($diff);

    // construye filas del diff
    $filas = '';
    // primero los que cambiaron (ordenados: nueva > aumentado > reducido)
    $orden = ['nueva' => 0, 'aumentado' => 1, 'reducido' => 2, 'igual' => 3];
    usort($diff, function ($a, $b) use ($orden) { return $orden[$a['estado']] <=> $orden[$b['estado']]; });

    foreach ($diff as $d) {
        $tabla   = htmlspecialchars($d['tabla']);
        $estado  = $d['estado'];
        $antes   = $d['antes'];
        $despues = $d['despues'];
        $cambio  = $d['cambio'];

        switch ($estado) {
            case 'nueva':
                $icono      = 'fa-plus-circle';
                $color_row  = '#fff0f0';
                $color_dark = '#2a1a1a';
                $color_icon = '#dc3545';
                $badge_bg   = '#dc3545';
                $detalle    = "Tabla completa restaurada &mdash; {$despues} " . ($despues === 1 ? 'registro' : 'registros');
                break;
            case 'aumentado':
                $icono      = 'fa-arrow-up';
                $color_row  = '#fff0f0';
                $color_dark = '#2a1a1a';
                $color_icon = '#dc3545';
                $badge_bg   = '#dc3545';
                $faltaban   = $cambio === 1 ? 'faltaba 1 registro' : "faltaban {$cambio} registros";
                $detalle    = ucfirst($faltaban) . " (antes: {$antes} &rarr; ahora: {$despues})";
                break;
            case 'reducido':
                $icono      = 'fa-arrow-down';
                $color_row  = '#fff8e1';
                $color_dark = '#2a2510';
                $color_icon = '#f59e0b';
                $badge_bg   = '#f59e0b';
                $detalle    = "El respaldo tenía menos registros (antes: {$antes} &rarr; ahora: {$despues})";
                break;
            default: // igual
                $icono      = 'fa-check';
                $color_row  = 'transparent';
                $color_dark = 'transparent';
                $color_icon = '#198754';
                $badge_bg   = '#6c757d';
                $detalle    = "{$despues} " . ($despues === 1 ? 'registro' : 'registros') . " (sin cambios)";
                break;
        }

        $filas .= "
        <li class='rst-row' data-dark-bg='{$color_dark}' data-light-bg='{$color_row}'
            style='padding:5px 6px; border-radius:6px; margin-bottom:3px; display:flex; justify-content:space-between; align-items:center; gap:8px; background:{$color_row};'>
            <span style='display:flex; align-items:center; gap:6px; min-width:0;'>
                <i class='fa {$icono}' style='color:{$color_icon}; flex-shrink:0;'></i>
                <code style='font-size:12px; word-break:break-all;'>{$tabla}</code>
            </span>
            <span style='font-size:11px; color:#6c757d; white-space:nowrap; flex-shrink:0;'>{$detalle}</span>
        </li>";
    }

    if (empty($filas)) {
        $filas = "<li style='color:#6c757d; padding:6px;'>Sin tablas detectadas.</li>";
    }

    unset($_SESSION['restore_summary']);
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isDark = document.body.classList.contains('dark-mode') || localStorage.getItem('darkMode') === 'true';
    const listBg = isDark ? '#1e2535' : '#f8f9fa';

    <?php if ($todo_igual): ?>
    // Sin cambios reales
    Swal.fire({
        icon: 'info',
        title: 'Sin cambios necesarios',
        html: `<p style="font-size:14px;">La base de datos <strong><?= $bd_nombre ?></strong> ya tenía los mismos datos que el respaldo <strong>#<?= $id_resp ?></strong>.<br><br>No se realizó ningún cambio.</p>`,
        confirmButtonColor: '#0d6efd',
        confirmButtonText: 'Entendido',
        width: '460px',
        background: isDark ? '#1a1f2e' : '#ffffff',
        color:      isDark ? '#e7e9f0' : '#1a1b2b',
    });
    <?php else: ?>
    // Aplica colores dark a las filas después de que el DOM del Swal exista
    Swal.fire({
        icon: 'success',
        title: '✅ Restauración Completada',
        html: `
            <div style="text-align:left; font-size:13px;">
                <div style="display:flex; gap:6px; flex-wrap:wrap; margin-bottom:10px;">
                    <span style="background:#d1e7dd; color:#0a3622; padding:3px 9px; border-radius:20px; font-size:11px;">
                        <i class="fa fa-database me-1"></i><?= $bd_nombre ?>
                    </span>
                    <span style="background:#cff4fc; color:#055160; padding:3px 9px; border-radius:20px; font-size:11px;">
                        <i class="fa fa-archive me-1"></i>Respaldo #<?= $id_resp ?>
                    </span>
                    <span style="background:#f8d7da; color:#842029; padding:3px 9px; border-radius:20px; font-size:11px;">
                        <i class="fa fa-exclamation-triangle me-1"></i><?= count($con_cambios) ?> tabla(s) con cambios
                    </span>
                    <span style="background:#d1e7dd; color:#0a3622; padding:3px 9px; border-radius:20px; font-size:11px;">
                        <i class="fa fa-check me-1"></i><?= count($sin_cambios) ?> sin cambios
                    </span>
                </div>
                <p style="margin-bottom:5px; font-weight:600;">Detalle de cambios:</p>
                <ul id="rst-list" style="list-style:none; padding:6px; margin:0; max-height:220px; overflow-y:auto; background:${listBg}; border-radius:8px;">
                    <?= $filas ?>
                </ul>
                <p style="margin-top:8px; margin-bottom:0; color:#6c757d; font-size:11px;">
                    <i class="fa fa-user me-1"></i><?= $usuario ?> &nbsp;|&nbsp;
                    <i class="fa fa-clock me-1"></i><?= $fecha ?>
                </p>
            </div>`,
        confirmButtonColor: '#198754',
        confirmButtonText: '<i class="fa fa-check me-1"></i> Entendido',
        width: '560px',
        background: isDark ? '#1a1f2e' : '#ffffff',
        color:      isDark ? '#e7e9f0' : '#1a1b2b',
        didOpen: () => {
            if (isDark) {
                document.querySelectorAll('.rst-row').forEach(row => {
                    const bg = row.getAttribute('data-dark-bg');
                    if (bg && bg !== 'transparent') row.style.background = bg;
                });
                const list = document.getElementById('rst-list');
                if (list) list.style.background = '#1e2535';
            }
        }
    });
    <?php endif; ?>
});
</script>
<?php endif; ?>

</body>
</html>
