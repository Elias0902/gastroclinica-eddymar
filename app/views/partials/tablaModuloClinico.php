<?php
// Columnas de los listados; los formularios se definen en FormulariosClinicos.
$columnasPorModulo = [
    'pacientes' => ['N.º de historia', 'Paciente', 'Documento', 'Nacimiento', 'Teléfono', 'Representante', 'Estado'],
    'profesionales' => ['Profesional', 'Especialidad', 'MPPS', 'Colegio médico', 'Teléfono', 'Estado'],
    'tipos_estudio' => ['Tipo de estudio', 'Descripción', 'Estado'],
    'medicamentos' => ['Medicamento', 'Presentación', 'Estado'],
    'citas' => ['Fecha y hora', 'Paciente', 'Profesional', 'Motivo', 'Estado', 'Registro'],
    'consultas' => ['Fecha de atención', 'Paciente', 'Profesional', 'Motivo', 'Estado', 'Registro'],
    'estudios' => ['Fecha del estudio', 'Paciente', 'Tipo de estudio', 'Consulta', 'Estado', 'Registro'],
    'informes' => ['Fecha de emisión', 'Paciente', 'Tipo de informe', 'Versión', 'Estado', 'Registro'],
    'imagenes' => ['Fecha de registro', 'Paciente', 'Estudio', 'Descripción', 'Tipo de archivo', 'Registro'],
    'prescripciones' => ['Fecha', 'Paciente', 'Profesional', 'Medicamentos', 'Observaciones', 'Registro'],
    'documentos' => ['Fecha de emisión', 'Paciente', 'Tipo de documento', 'Vigencia', 'Estado', 'Registro'],
    'historia' => ['Fecha', 'Paciente', 'Evento clínico', 'Profesional', 'Referencia'],
    'reportes_clinicos' => ['Período', 'Consultas', 'Estudios', 'Informes emitidos'],
    'seguridad_clinica' => ['Módulo', 'Tipo', 'Usuarios autorizados', 'Estado'],
    'usuarios_clinica' => ['Usuario', 'Correo', 'Rol', 'Último acceso', 'Estado'],
    'roles_clinica' => ['Rol', 'Descripción', 'Estado'],
    'permisos_clinica' => ['Permiso', 'Tipo', 'Estado'],
    'modulos_clinica' => ['Módulo', 'Tipo', 'Ruta', 'Estado'],
    'accesos_clinica' => ['Rol', 'Módulo', 'Permiso', 'Estado'],
    'bitacora_clinica' => ['Fecha', 'Usuario', 'Módulo', 'Acción', 'Descripción'],
    'notificaciones_clinica' => ['Fecha', 'Destinatario', 'Título', 'Tipo', 'Leído', 'Estado'],
];
$columnas = $columnasPorModulo[$rutaClinica] ?? ['Registro', 'Estado'];
$tituloTabla = 'Gestión de ' . mb_strtolower($tituloClinico, 'UTF-8');
$resultadoListado = $listadoClinico ?? ['status' => true, 'data' => [], 'total' => 0, 'pagina' => 1, 'paginas' => 1, 'tamano_pagina' => 10];
$filas = $resultadoListado['data'] ?? [];
$paginaActual = (int) ($resultadoListado['pagina'] ?? 1);
$totalPaginas = (int) ($resultadoListado['paginas'] ?? 1);
$totalRegistros = (int) ($resultadoListado['total'] ?? 0);
$tamanoPagina = (int) ($resultadoListado['tamano_pagina'] ?? 10);
$filtrable = !empty($resultadoListado['filtrable']);
$filtroActual = $resultadoListado['filtro'] ?? 'activos';
$esPacientes = $rutaClinica === 'pacientes';
$permiteAcciones = isset($formularioClinico) && is_array($formularioClinico);
$columnasExtra = ($esPacientes ? 1 : 0) + ($permiteAcciones ? 1 : 0);
$urlModulo = 'index.php?url=' . rawurlencode($rutaClinica) . ($filtrable ? '&estado=' . rawurlencode($filtroActual) : '') . '&pagina=';
?>
<svg class="clinic-table-icons" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <symbol id="clinic-icon-plus" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></symbol>
    <symbol id="clinic-icon-edit" viewBox="0 0 24 24"><path d="M4 20h4l11-11-4-4L4 16v4ZM13 7l4 4M15 5l2-2 4 4-2 2"/></symbol>
    <symbol id="clinic-icon-trash" viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M7 7l1 13h8l1-13M10 11v5M14 11v5"/></symbol>
    <symbol id="clinic-icon-restore" viewBox="0 0 24 24"><path d="M4 11a8 8 0 1 1 2 7M4 4v7h7M12 8v5l3 2"/></symbol>
    <symbol id="clinic-icon-eye" viewBox="0 0 24 24"><path d="M2 12s4-6 10-6 10 6 10 6-4 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/></symbol>
</svg>
<div class="clinic-list-page">
    <?php if (is_array($mensajeClinico ?? null)): ?><div class="clinic-form-flash <?= ($mensajeClinico['tipo'] ?? '') === 'success' ? 'is-success' : 'is-error' ?>" role="status"><?= htmlspecialchars((string) ($mensajeClinico['texto'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <div class="clinic-list-heading">
        <div><p class="clinic-eyebrow"><?= htmlspecialchars($tipoClinico, ENT_QUOTES, 'UTF-8') ?></p><h1><?= htmlspecialchars($tituloTabla, ENT_QUOTES, 'UTF-8') ?></h1><p><?= htmlspecialchars($descripcionClinica, ENT_QUOTES, 'UTF-8') ?></p></div>
        <?php if ($permiteAcciones): ?><button class="clinic-register-button" type="button" data-clinic-open="registrar" aria-label="Registrar <?= htmlspecialchars($tituloClinico, ENT_QUOTES, 'UTF-8') ?>"><svg><use href="#clinic-icon-plus"/></svg><span>Registrar</span></button><?php endif; ?>
    </div>
    <section class="clinic-list-card" aria-label="Listado de <?= htmlspecialchars($tituloClinico, ENT_QUOTES, 'UTF-8') ?>">
        <div class="clinic-list-toolbar">
            <div><h2>Listado</h2><p><?= $totalRegistros ?> <?= $totalRegistros === 1 ? 'registro encontrado' : 'registros encontrados' ?></p></div>
            <div class="clinic-list-controls"><label class="visually-hidden" for="buscar-<?= htmlspecialchars($rutaClinica, ENT_QUOTES, 'UTF-8') ?>">Buscar registros</label><input id="buscar-<?= htmlspecialchars($rutaClinica, ENT_QUOTES, 'UTF-8') ?>" type="search" placeholder="Buscar..." disabled title="Búsqueda disponible en la próxima etapa"><label class="visually-hidden" for="orden-<?= htmlspecialchars($rutaClinica, ENT_QUOTES, 'UTF-8') ?>">Ordenar registros</label><select id="orden-<?= htmlspecialchars($rutaClinica, ENT_QUOTES, 'UTF-8') ?>" disabled title="Ordenamiento disponible en la próxima etapa"><option>Más recientes</option></select></div>
        </div>
        <?php if ($filtrable): ?>
            <nav class="clinic-status-filters" aria-label="Filtrar registros por estado">
                <?php foreach (['activos' => 'Activos', 'inactivos' => 'Inactivos · restaurar', 'todos' => 'Todos'] as $claveFiltro => $etiquetaFiltro): ?>
                    <a href="<?= htmlspecialchars('index.php?url=' . rawurlencode($rutaClinica) . '&estado=' . $claveFiltro, ENT_QUOTES, 'UTF-8') ?>" class="<?= $filtroActual === $claveFiltro ? 'current' : '' ?>" <?= $filtroActual === $claveFiltro ? 'aria-current="page"' : '' ?>><?= $etiquetaFiltro ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
        <div class="clinic-table-scroll">
            <table class="clinic-data-table">
                <caption class="visually-hidden"><?= htmlspecialchars($tituloTabla, ENT_QUOTES, 'UTF-8') ?></caption>
                <thead><tr><?php foreach ($columnas as $indice => $columna): ?><th scope="col"><?= htmlspecialchars($columna, ENT_QUOTES, 'UTF-8') ?></th><?php if ($esPacientes && $indice === 0): ?><th scope="col">Foto</th><?php endif; ?><?php endforeach; ?><?php if ($permiteAcciones): ?><th scope="col">Acciones</th><?php endif; ?></tr></thead>
                <tbody>
                    <?php if (empty($resultadoListado['status'])): ?>
                        <tr><td class="clinic-table-empty" colspan="<?= count($columnas) + $columnasExtra ?>"><div class="clinic-empty-state"><strong>No se pudo cargar el listado</strong><p>Intenta actualizar la página.</p></div></td></tr>
                    <?php elseif ($filas === []): ?>
                        <tr><td class="clinic-table-empty" colspan="<?= count($columnas) + $columnasExtra ?>"><div class="clinic-empty-state"><span aria-hidden="true">▤</span><strong><?= $filtroActual === 'inactivos' && $filtrable ? 'Sin registros inactivos' : 'Sin registros' ?></strong><p><?= $filtroActual === 'inactivos' && $filtrable ? 'No hay elementos pendientes de restauración.' : 'Este módulo aún no tiene datos en este filtro.' ?></p></div></td></tr>
                    <?php else: ?>
                        <?php foreach ($filas as $fila): ?>
                            <tr>
                                <?php foreach ($columnas as $indice => $columna): ?>
                                    <?php $valor = $fila[$indice] ?? null; $texto = $valor === null || $valor === '' ? '—' : (string) $valor; ?>
                                    <?php if ($indice === 0): ?><th scope="row"><?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></th>
                                    <?php elseif ($columna === 'Estado' || $columna === 'Registro'): ?>
                                        <?php $estado = mb_strtolower(trim($texto), 'UTF-8'); $tono = in_array($estado, ['activo', 'activa', 'confirmada', 'atendida', 'finalizada', 'realizado', 'emitido'], true) ? 'success' : (in_array($estado, ['inactivo', 'inactiva', 'cancelada', 'anulada', 'anulado', 'no_asistio'], true) ? 'danger' : 'pending'); ?>
                                        <td><span class="clinic-status-badge clinic-status-<?= $tono ?>"><?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <?php else: ?><td><?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></td><?php endif; ?>
                                    <?php if ($esPacientes && $indice === 0): ?><td><span class="clinic-patient-photo" role="img" aria-label="Espacio reservado para foto del paciente"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.5-4 3-6 7-6s6.5 2 7 6"/></svg></span></td><?php endif; ?>
                                <?php endforeach; ?>
                                <?php if ($permiteAcciones): ?>
                                    <?php $idFila = (int) ($fila[count($columnas)] ?? 0); $filaInactiva = $filtrable && mb_strtolower((string) ($fila[count($columnas) - 1] ?? ''), 'UTF-8') === 'inactivo'; ?>
                                    <td><div class="clinic-row-actions">
                                        <?php if ($esPacientes): ?><a class="clinic-action-button clinic-action-view" href="index.php?url=perfil_paciente_clinica&amp;id=<?= $idFila ?>" title="Ver perfil completo" aria-label="Ver detalle del paciente"><svg><use href="#clinic-icon-eye"/></svg></a><?php endif; ?>
                                        <button class="clinic-action-button clinic-action-edit" type="button" data-clinic-edit="<?= $idFila ?>" title="Modificar" aria-label="Modificar registro"><svg><use href="#clinic-icon-edit"/></svg></button>
                                        <button class="clinic-action-button <?= $filaInactiva ? 'clinic-action-restore' : 'clinic-action-delete' ?>" type="button" data-clinic-state="<?= $filaInactiva ? 1 : 0 ?>" data-clinic-id="<?= $idFila ?>" title="<?= $filaInactiva ? 'Restaurar' : 'Enviar a inactivos' ?>" aria-label="<?= $filaInactiva ? 'Restaurar registro' : 'Enviar registro a inactivos' ?>"><svg><use href="#clinic-icon-<?= $filaInactiva ? 'restore' : 'trash' ?>"/></svg></button>
                                    </div></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <footer class="clinic-table-footer">
            <div class="clinic-page-size">Mostrando <?= $totalRegistros === 0 ? 0 : (($paginaActual - 1) * $tamanoPagina + 1) ?>–<?= min($paginaActual * $tamanoPagina, $totalRegistros) ?> de <?= $totalRegistros ?></div>
            <div class="clinic-pagination">
                <span>Página <strong><?= $paginaActual ?> de <?= $totalPaginas ?></strong></span>
                <nav class="clinic-page-buttons" aria-label="Paginación">
                    <?php if ($paginaActual > 1): ?><a href="<?= htmlspecialchars($urlModulo . ($paginaActual - 1), ENT_QUOTES, 'UTF-8') ?>" aria-label="Página anterior">‹</a><?php else: ?><span aria-disabled="true">‹</span><?php endif; ?>
                    <?php for ($numeroPagina = max(1, $paginaActual - 2); $numeroPagina <= min($totalPaginas, $paginaActual + 2); $numeroPagina++): ?>
                        <?php if ($numeroPagina === $paginaActual): ?><span class="current" aria-current="page"><?= $numeroPagina ?></span><?php else: ?><a href="<?= htmlspecialchars($urlModulo . $numeroPagina, ENT_QUOTES, 'UTF-8') ?>"><?= $numeroPagina ?></a><?php endif; ?>
                    <?php endfor; ?>
                    <?php if ($paginaActual < $totalPaginas): ?><a href="<?= htmlspecialchars($urlModulo . ($paginaActual + 1), ENT_QUOTES, 'UTF-8') ?>" aria-label="Página siguiente">›</a><?php else: ?><span aria-disabled="true">›</span><?php endif; ?>
                </nav>
            </div>
        </footer>
    </section>
    <?php if ($permiteAcciones): ?><?php require __DIR__ . '/formularioModalClinico.php'; ?><?php endif; ?>
</div>
