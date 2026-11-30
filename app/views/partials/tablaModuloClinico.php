<?php
// Columnas de los listados; los formularios se definen en FormulariosClinicos.
$columnasPorModulo = [
    'pacientes' => ['N.º de historia', 'Paciente', 'Documento', 'Edad', 'Teléfono', 'Estado'],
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
    'historia' => ['N.º de historia', 'Paciente', 'Documento', 'Edad / nacimiento', 'Última consulta', 'Estado'],
    'anotaciones_historia' => ['Fecha', 'Paciente', 'Título', 'Profesional', 'Anotación', 'Registro'],
    'reportes_clinicos' => ['Período', 'Consultas', 'Estudios', 'Informes emitidos'],
    'cobros_clinica' => ['Paciente', 'Concepto', 'Total', 'Pagado', 'Pendiente', 'Moneda base', 'Estado'],
    'cargos_clinica' => ['Fecha', 'Paciente', 'Concepto', 'Cantidad', 'Precio unitario', 'Moneda base', 'Estado'],
    'pagos_clinica' => ['Fecha', 'Paciente', 'Monto', 'Moneda base', 'Método', 'Referencia', 'Estado'],
    'servicios_clinica' => ['Servicio', 'Descripción', 'Precio de referencia', 'Moneda base', 'Estado'],
    'metodos_pago_clinica' => ['Método', 'Estado'],
    'insumos_clinica' => ['Insumo', 'Unidad', 'Stock actual', 'Stock mínimo', 'Reposición', 'Estado'],
    'movimientos_insumo_clinica' => ['Fecha', 'Insumo', 'Tipo', 'Cantidad', 'Unidad', 'Consulta', 'Motivo'],
    'compras_insumos_clinica' => ['Fecha', 'Proveedor', 'Factura', 'Total', 'Moneda base', 'Estado'],
    'proveedores_clinica' => ['Proveedor', 'Documento', 'Teléfono', 'Correo', 'Estado'],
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
$indicesPrecio = ['cobros_clinica' => [2, 3, 4], 'cargos_clinica' => [4], 'pagos_clinica' => [2], 'compras_insumos_clinica' => [3]];
$paginaActual = (int) ($resultadoListado['pagina'] ?? 1);
$totalPaginas = (int) ($resultadoListado['paginas'] ?? 1);
$totalRegistros = (int) ($resultadoListado['total'] ?? 0);
$tamanoPagina = (int) ($resultadoListado['tamano_pagina'] ?? 10);
$filtrable = !empty($resultadoListado['filtrable']);
$filtroActual = $resultadoListado['filtro'] ?? 'activos';
$esPacientes = $rutaClinica === 'pacientes';
$esHistoria = $rutaClinica === 'historia';
$esImagenes = $rutaClinica === 'imagenes';
$esCobros = $rutaClinica === 'cobros_clinica';
$esTransaccionFinanciera = in_array($rutaClinica, ['cargos_clinica','pagos_clinica','movimientos_insumo_clinica','compras_insumos_clinica'], true);
$permiteAcciones = isset($formularioClinico) && is_array($formularioClinico);
$columnasExtra = ($esPacientes ? 1 : 0) + (($permiteAcciones || $esCobros || $esHistoria) ? 1 : 0);
$urlModulo = 'index.php?url=' . rawurlencode($rutaClinica) . ($filtrable ? '&estado=' . rawurlencode($filtroActual) : '') . '&pagina=';
$modulosConReporte = class_exists('App\\Natys\\Models\\ReportesPorModuloClinica')
    ? \App\Natys\Models\ReportesPorModuloClinica::definiciones()
    : [];
$puedeExportarReporte = isset($modulosConReporte[$rutaClinica]);
$urlReporteModulo = 'index.php?url=reportes_generales_clinica&modulo=' . rawurlencode($rutaClinica) . '&action=pdf&descargar=1';
?>
<svg class="clinic-table-icons" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <symbol id="clinic-icon-plus" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></symbol>
    <symbol id="clinic-icon-edit" viewBox="0 0 24 24"><path d="M4 20h4l11-11-4-4L4 16v4ZM13 7l4 4M15 5l2-2 4 4-2 2"/></symbol>
    <symbol id="clinic-icon-trash" viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M7 7l1 13h8l1-13M10 11v5M14 11v5"/></symbol>
    <symbol id="clinic-icon-restore" viewBox="0 0 24 24"><path d="M4 11a8 8 0 1 1 2 7M4 4v7h7M12 8v5l3 2"/></symbol>
    <symbol id="clinic-icon-eye" viewBox="0 0 24 24"><path d="M2 12s4-6 10-6 10 6 10 6-4 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/></symbol>
    <symbol id="clinic-icon-check" viewBox="0 0 24 24"><path d="M4 12l5 5L20 6"/></symbol>
</svg>
<div class="clinic-list-page">
    <?php if (is_array($mensajeClinico ?? null)): ?><div class="clinic-form-flash <?= ($mensajeClinico['tipo'] ?? '') === 'success' ? 'is-success' : 'is-error' ?>" role="status"><?= htmlspecialchars((string) ($mensajeClinico['texto'] ?? ''), ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <div class="clinic-list-heading">
        <div><p class="clinic-eyebrow"><?= htmlspecialchars($tipoClinico, ENT_QUOTES, 'UTF-8') ?></p><h1><?= htmlspecialchars($tituloTabla, ENT_QUOTES, 'UTF-8') ?></h1><p><?= htmlspecialchars($descripcionClinica, ENT_QUOTES, 'UTF-8') ?></p></div>
        <div class="clinic-heading-actions">
            <?php if ($puedeExportarReporte): ?><a class="clinic-report-module-button" href="<?= htmlspecialchars($urlReporteModulo, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" title="Generar reporte de este módulo" aria-label="Generar reporte de <?= htmlspecialchars($tituloClinico, ENT_QUOTES, 'UTF-8') ?>"><span aria-hidden="true">▣</span><span>Reporte</span></a><?php endif; ?>
            <?php if ($permiteAcciones): ?><button class="clinic-register-button" type="button" data-clinic-open="registrar" aria-label="Registrar <?= htmlspecialchars($tituloClinico, ENT_QUOTES, 'UTF-8') ?>"><svg><use href="#clinic-icon-plus"/></svg><span>Registrar</span></button><?php endif; ?>
        </div>
    </div>
    <?php if ($esCobros): ?><div class="clinic-finance-links"><a href="index.php?url=cargos_clinica">Registrar o corregir cargos</a><a href="index.php?url=pagos_clinica">Registrar o corregir pagos</a></div><p class="clinic-form-note">El saldo se recalcula al registrar o anular cargos y pagos; no se edita manualmente.</p><?php endif; ?>
    <?php if ($esHistoria): ?><div class="clinic-finance-links"><a href="index.php?url=consultas&amp;crear=1">Registrar atención clínica</a><a href="index.php?url=anotaciones_historia">Gestionar anotaciones adicionales</a></div><p class="clinic-form-note">Abre el detalle de la paciente para consultar su historia completa y exportarla a PDF. Cada atención conserva su motivo, examen físico, diagnóstico y seguimiento.</p><?php endif; ?>
    <?php if ($rutaClinica === 'anotaciones_historia'): ?><a class="profile-back" href="index.php?url=historia">Volver a historias clínicas</a><?php endif; ?>
    <section class="clinic-list-card" aria-label="Listado de <?= htmlspecialchars($tituloClinico, ENT_QUOTES, 'UTF-8') ?>">
        <div class="clinic-list-toolbar">
            <div><h2>Listado</h2><p><?= $totalRegistros ?> <?= $totalRegistros === 1 ? 'registro encontrado' : 'registros encontrados' ?></p></div>
            <div class="clinic-list-controls">
                <?php if (in_array($rutaClinica, ['cobros_clinica', 'cargos_clinica', 'pagos_clinica', 'servicios_clinica', 'compras_insumos_clinica'], true)): ?>
                    <div class="clinic-currency-toggle" role="group" aria-label="Mostrar precios en"><button type="button" data-moneda-visual="USD" aria-pressed="true">USD</button><button type="button" data-moneda-visual="VES" aria-pressed="false">Bs</button></div>
                <?php endif; ?>
                <label class="visually-hidden" for="buscar-<?= htmlspecialchars($rutaClinica, ENT_QUOTES, 'UTF-8') ?>">Buscar registros</label><input id="buscar-<?= htmlspecialchars($rutaClinica, ENT_QUOTES, 'UTF-8') ?>" type="search" placeholder="Buscar..." disabled title="Búsqueda disponible en la próxima etapa"><label class="visually-hidden" for="orden-<?= htmlspecialchars($rutaClinica, ENT_QUOTES, 'UTF-8') ?>">Ordenar registros</label><select id="orden-<?= htmlspecialchars($rutaClinica, ENT_QUOTES, 'UTF-8') ?>" disabled title="Ordenamiento disponible en la próxima etapa"><option>Más recientes</option></select>
            </div>
        </div>
        <?php if ($filtrable): ?>
            <nav class="clinic-status-filters" aria-label="Filtrar registros por estado">
                <?php foreach (['activos' => 'Activos', 'inactivos' => ($esTransaccionFinanciera ? 'Anulados / revertidos' : 'Inactivos · restaurar'), 'todos' => 'Todos'] as $claveFiltro => $etiquetaFiltro): ?>
                    <a href="<?= htmlspecialchars('index.php?url=' . rawurlencode($rutaClinica) . '&estado=' . $claveFiltro, ENT_QUOTES, 'UTF-8') ?>" class="<?= $filtroActual === $claveFiltro ? 'current' : '' ?>" <?= $filtroActual === $claveFiltro ? 'aria-current="page"' : '' ?>><?= $etiquetaFiltro ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
        <?php if ($rutaClinica === 'servicios_clinica'): ?>
            <?php require __DIR__ . '/serviciosTarjetasClinica.php'; ?>
        <?php elseif ($esImagenes): ?>
            <?php require __DIR__ . '/imagenesTarjetasClinica.php'; ?>
        <?php else: ?>
        <div class="clinic-table-scroll">
            <table class="clinic-data-table">
                <caption class="visually-hidden"><?= htmlspecialchars($tituloTabla, ENT_QUOTES, 'UTF-8') ?></caption>
                <thead><tr><?php foreach ($columnas as $indice => $columna): ?><th scope="col"><?= htmlspecialchars($columna, ENT_QUOTES, 'UTF-8') ?></th><?php if ($esPacientes && $indice === 0): ?><th scope="col">Foto</th><?php endif; ?><?php endforeach; ?><?php if ($permiteAcciones || $esCobros || $esHistoria): ?><th scope="col">Acciones</th><?php endif; ?></tr></thead>
                <tbody>
                    <?php if (empty($resultadoListado['status'])): ?>
                        <tr><td class="clinic-table-empty" colspan="<?= count($columnas) + $columnasExtra ?>"><div class="clinic-empty-state"><strong>No se pudo cargar el listado</strong><p><?= htmlspecialchars((string) ($resultadoListado['msj'] ?? 'Intenta actualizar la página.'), ENT_QUOTES, 'UTF-8') ?></p></div></td></tr>
                    <?php elseif ($filas === []): ?>
                        <tr><td class="clinic-table-empty" colspan="<?= count($columnas) + $columnasExtra ?>"><div class="clinic-empty-state"><span aria-hidden="true">▤</span><strong><?= $filtroActual === 'inactivos' && $filtrable ? ($esTransaccionFinanciera ? 'Sin registros anulados o revertidos' : 'Sin registros inactivos') : 'Sin registros' ?></strong><p><?= $filtroActual === 'inactivos' && $filtrable ? ($esTransaccionFinanciera ? 'No hay operaciones anuladas ni movimientos revertidos.' : 'No hay elementos pendientes de restauración.') : 'Este módulo aún no tiene datos en este filtro.' ?></p></div></td></tr>
                    <?php else: ?>
                        <?php foreach ($filas as $fila): ?>
                            <tr>
                                <?php foreach ($columnas as $indice => $columna): ?>
                                    <?php $valor = $fila[$indice] ?? null; $texto = $valor === null || $valor === '' ? '—' : (string) $valor; ?>
                                    <?php if ($indice === 0): ?><th scope="row"><?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></th>
                                    <?php elseif (in_array($columna, ['Estado', 'Registro', 'Reposición'], true)): ?>
                                        <?php $estado = mb_strtolower(trim($texto), 'UTF-8'); $tono = in_array($estado, ['activo', 'activa', 'confirmada', 'confirmado', 'atendida', 'finalizada', 'realizado', 'emitido', 'pagado', 'vigente', 'recibida', 'suficiente'], true) ? 'success' : (in_array($estado, ['inactivo', 'inactiva', 'cancelada', 'anulada', 'anulado', 'no_asistio', 'sin_pago', 'reponer'], true) ? 'danger' : 'pending'); ?>
                                        <td><span class="clinic-status-badge clinic-status-<?= $tono ?>"><?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <?php elseif (in_array($indice, $indicesPrecio[$rutaClinica] ?? [], true) && is_numeric($valor)): ?>
                                        <?php $indiceMoneda = ['cobros_clinica' => 5, 'cargos_clinica' => 5, 'pagos_clinica' => 3, 'compras_insumos_clinica' => 4][$rutaClinica]; $monedaFila = strtoupper((string) ($fila[$indiceMoneda] ?? '')); ?>
                                        <td><?php if ($monedaFila === 'USD'): ?><span data-precio-usd="<?= htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(rtrim(rtrim(number_format((float) $valor, 2, ',', '.'), '0'), ',') . ' USD', ENT_QUOTES, 'UTF-8') ?></span><?php else: ?><?= htmlspecialchars(number_format((float) $valor, 2, ',', '.') . ' ' . $monedaFila, ENT_QUOTES, 'UTF-8') ?><?php endif; ?></td>
                                    <?php else: ?><td><?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></td><?php endif; ?>
                                    <?php if ($esPacientes && $indice === 0): ?><td><span class="clinic-patient-photo"><img src="assets/img/gastroclinica/avatar-paciente.svg" alt="Avatar ilustrado de paciente" width="42" height="42"></span></td><?php endif; ?>
                                <?php endforeach; ?>
                                <?php if ($permiteAcciones || $esCobros || $esHistoria): ?>
                                    <?php
                                    $idFila = (int) ($fila[count($columnas)] ?? 0);
                                    $estadoFila = mb_strtolower((string) ($fila[count($columnas) - 1] ?? ''), 'UTF-8');
                                    $filaInactiva = $filtrable && $estadoFila === 'inactivo';
                                    $anulada = in_array($estadoFila, ['anulado','anulada'], true);
                                    $movimientoHistorico = $rutaClinica === 'movimientos_insumo_clinica' && (!empty($fila[count($columnas) + 2]) || !empty($fila[count($columnas) + 3]));
                                    $movimientoCompra = $rutaClinica === 'movimientos_insumo_clinica' && !empty($fila[count($columnas) + 1]);
                                    $cargoAplicado = $rutaClinica === 'cargos_clinica' && !empty($fila[count($columnas) + 1]);
                                    ?>
                                    <td><div class="clinic-row-actions">
                                        <?php if ($esHistoria): ?>
                                            <a class="clinic-action-button clinic-action-view" href="index.php?url=historia&amp;detalle=<?= $idFila ?>" data-patient-detail="<?= $idFila ?>" title="Ver historia clínica" aria-label="Ver historia clínica completa"><svg><use href="#clinic-icon-eye"/></svg></a>
                                            <a class="clinic-action-button clinic-action-view" href="index.php?url=detalle_paciente_clinica&amp;action=pdf&amp;id=<?= $idFila ?>" target="_blank" rel="noopener" title="Exportar historia a PDF" aria-label="Exportar historia clínica"><svg><use href="#clinic-icon-eye"/></svg></a>
                                        <?php else: ?>
                                        <?php if ($esCobros): ?><a class="clinic-action-button clinic-action-view" href="index.php?url=cargos_clinica" title="Gestionar cargo" aria-label="Gestionar cargo #<?= $idFila ?>"><svg><use href="#clinic-icon-eye"/></svg></a><a class="clinic-action-button clinic-action-edit" href="index.php?url=pagos_clinica" title="Gestionar pago" aria-label="Gestionar pago de este cargo"><svg><use href="#clinic-icon-plus"/></svg></a><?php endif; ?>
                                        <?php if ($esPacientes): ?><a class="clinic-action-button clinic-action-view" href="index.php?url=perfil_paciente_clinica&amp;id=<?= $idFila ?>" data-patient-detail="<?= $idFila ?>" title="Ver perfil completo" aria-label="Ver detalle del paciente"><svg><use href="#clinic-icon-eye"/></svg></a><a class="clinic-action-button clinic-action-view" href="index.php?url=detalle_paciente_clinica&amp;action=pdf&amp;id=<?= $idFila ?>" target="_blank" rel="noopener" title="Exportar reporte clínico de la paciente" aria-label="Exportar reporte clínico de la paciente"><svg><use href="#clinic-icon-check"/></svg></a><?php endif; ?>
                                        <?php if ($rutaClinica === 'informes'): ?><a class="clinic-action-button clinic-action-view" href="index.php?url=informe_pdf_clinica&amp;id=<?= $idFila ?>" target="_blank" rel="noopener" title="Abrir PDF con imágenes del estudio" aria-label="Abrir PDF del informe"><svg><use href="#clinic-icon-eye"/></svg></a><?php endif; ?>
                                        <?php if ($rutaClinica === 'pagos_clinica'): ?><a class="clinic-action-button clinic-action-view" href="index.php?url=pagos_clinica&amp;action=comprobante&amp;id=<?= $idFila ?>" target="_blank" rel="noopener" title="Imprimir comprobante de pago" aria-label="Abrir comprobante del pago #<?= $idFila ?>"><svg><use href="#clinic-icon-eye"/></svg></a><?php endif; ?>
                                        <?php if ($rutaClinica === 'informes' && !$filaInactiva && ($fila[4] ?? '') === 'borrador'): ?><form method="post" action="index.php?url=informes&amp;action=emitir"><input type="hidden" name="csrf_clinica" value="<?= htmlspecialchars($csrfClinica, ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="id_registro" value="<?= $idFila ?>"><input type="hidden" name="filtro_actual" value="<?= htmlspecialchars($filtroActual, ENT_QUOTES, 'UTF-8') ?>"><button class="clinic-action-button clinic-action-restore" type="submit" title="Emitir versión revisada para firma y sello" aria-label="Emitir informe revisado"><svg><use href="#clinic-icon-check"/></svg></button></form><?php endif; ?>
                                        <?php if ($permiteAcciones && !$anulada && !($rutaClinica === 'compras_insumos_clinica' && $estadoFila !== 'borrador') && !($rutaClinica === 'movimientos_insumo_clinica' && ($movimientoHistorico || $movimientoCompra)) && !$cargoAplicado): ?><button class="clinic-action-button clinic-action-edit" type="button" data-clinic-edit="<?= $idFila ?>" title="<?= $rutaClinica === 'movimientos_insumo_clinica' ? 'Modificar motivo' : 'Modificar' ?>" aria-label="Modificar registro"><svg><use href="#clinic-icon-edit"/></svg></button><?php endif; ?>
                                        <?php if ($cargoAplicado): ?><a class="clinic-action-button clinic-action-view" href="index.php?url=pagos_clinica" title="Tiene pagos aplicados; gestiona el pago antes de corregir" aria-label="Gestionar pagos aplicados"><svg><use href="#clinic-icon-eye"/></svg></a><?php endif; ?>
                                        <?php if ($rutaClinica === 'compras_insumos_clinica' && in_array($estadoFila, ['borrador','confirmada'], true)): ?><button class="clinic-action-button clinic-action-restore" type="button" data-clinic-receive="<?= $idFila ?>" title="Recibir compra y actualizar stock" aria-label="Recibir compra"><svg><use href="#clinic-icon-check"/></svg></button><?php endif; ?>
                                        <?php if ($permiteAcciones && $esTransaccionFinanciera && !$anulada && !$cargoAplicado && !($rutaClinica === 'movimientos_insumo_clinica' && ($movimientoHistorico || $movimientoCompra))): ?><button class="clinic-action-button clinic-action-delete" type="button" data-clinic-state="0" data-clinic-id="<?= $idFila ?>" title="<?= $rutaClinica === 'movimientos_insumo_clinica' ? 'Revertir' : 'Anular' ?>" aria-label="<?= $rutaClinica === 'movimientos_insumo_clinica' ? 'Revertir movimiento' : 'Anular registro' ?>"><svg><use href="#clinic-icon-trash"/></svg></button><?php endif; ?>
                                        <?php if ($permiteAcciones && !$esTransaccionFinanciera): ?><button class="clinic-action-button <?= $filaInactiva ? 'clinic-action-restore' : 'clinic-action-delete' ?>" type="button" data-clinic-state="<?= $filaInactiva ? 1 : 0 ?>" data-clinic-id="<?= $idFila ?>" title="<?= $filaInactiva ? 'Restaurar' : 'Enviar a inactivos' ?>" aria-label="<?= $filaInactiva ? 'Restaurar registro' : 'Enviar registro a inactivos' ?>"><svg><use href="#clinic-icon-<?= $filaInactiva ? 'restore' : 'trash' ?>"/></svg></button><?php endif; ?>
                                        <?php endif; ?>
                                    </div></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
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
    <?php if ($esPacientes || $esHistoria): ?><?php require __DIR__ . '/perfilPacienteModal.php'; ?><?php endif; ?>
    <?php if ($esPacientes || $esHistoria || $esImagenes): ?><?php require __DIR__ . '/visorImagenClinica.php'; ?><?php endif; ?>
</div>
