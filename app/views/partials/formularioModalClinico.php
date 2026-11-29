<?php
$rutaFormulario = htmlspecialchars($rutaClinica, ENT_QUOTES, 'UTF-8');
$opcionesClinicas = $opcionesClinicas ?? [];
?>
<dialog class="clinic-form-dialog" id="clinic-form-dialog" aria-labelledby="clinic-form-title" data-module="<?= $rutaFormulario ?>">
    <div class="clinic-dialog-heading"><div><p class="clinic-eyebrow"><?= htmlspecialchars($tipoClinico, ENT_QUOTES, 'UTF-8') ?></p><h2 id="clinic-form-title">Registrar <?= htmlspecialchars(mb_strtolower($tituloClinico, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></h2></div><button type="button" class="clinic-dialog-close" data-clinic-close aria-label="Cerrar formulario">×</button></div>
    <p class="clinic-form-error" id="clinic-form-error" role="alert" hidden></p>
    <form id="clinic-record-form" method="post" enctype="multipart/form-data" action="index.php?url=<?= $rutaFormulario ?>&amp;action=registrar">
        <input type="hidden" name="csrf_clinica" value="<?= htmlspecialchars($csrfClinica, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="id_registro" value="0">
        <input type="hidden" name="filtro_actual" value="<?= htmlspecialchars($filtroActual, ENT_QUOTES, 'UTF-8') ?>">
        <div class="clinic-form-grid">
            <?php foreach ($formularioClinico['fields'] as $nombreCampo => $campo): ?>
                <?php if ($campo['section'] !== ''): ?><h3 class="clinic-form-section"><?= htmlspecialchars($campo['section'], ENT_QUOTES, 'UTF-8') ?></h3><?php endif; ?>
                <div <?= $campo['type'] === 'hidden' ? 'hidden' : '' ?> class="clinic-form-field <?= in_array($campo['type'], ['textarea', 'file'], true) ? 'clinic-form-wide' : '' ?>">
                    <label for="<?= $esPacientes && $nombreCampo === 'fecha_nacimiento' ? 'clinic-field-fecha_nacimiento-text' : 'clinic-field-' . htmlspecialchars($nombreCampo, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($campo['label'], ENT_QUOTES, 'UTF-8') ?><?= $campo['required'] ? ' *' : '' ?></label>
                    <?php if ($esPacientes && $nombreCampo === 'fecha_nacimiento'): ?>
                        <div class="clinic-date-input">
                            <input id="clinic-field-fecha_nacimiento-text" type="text" inputmode="numeric" autocomplete="bday" placeholder="DD/MM/AAAA" aria-describedby="clinic-patient-age" required>
                            <input id="clinic-field-fecha_nacimiento" name="fecha_nacimiento" type="hidden">
                            <label class="clinic-date-picker" title="Elegir fecha en el calendario">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                                <input id="clinic-field-fecha_nacimiento-picker" type="date" aria-label="Elegir fecha de nacimiento en el calendario" tabindex="0">
                            </label>
                        </div>
                    <?php elseif ($campo['type'] === 'checkbox'): ?>
                        <input type="hidden" name="<?= htmlspecialchars($nombreCampo, ENT_QUOTES, 'UTF-8') ?>" value="">
                        <div class="d-flex align-items-center gap-2">
                            <input type="checkbox" id="clinic-field-<?= htmlspecialchars($nombreCampo, ENT_QUOTES, 'UTF-8') ?>" data-clinic-boolean="<?= htmlspecialchars($nombreCampo, ENT_QUOTES, 'UTF-8') ?>" style="width:1.15rem;min-height:1.15rem;padding:0" aria-describedby="clinic-citologia-estado">
                            <span id="clinic-citologia-estado">Sin registrar</span>
                        </div>
                    <?php elseif ($campo['type'] === 'textarea'): ?>
                        <textarea id="clinic-field-<?= htmlspecialchars($nombreCampo, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars($nombreCampo, ENT_QUOTES, 'UTF-8') ?>" rows="3" <?= $campo['required'] ? 'required' : '' ?>></textarea>
                    <?php elseif ($campo['type'] === 'select'): ?>
                        <select id="clinic-field-<?= htmlspecialchars($nombreCampo, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars($nombreCampo, ENT_QUOTES, 'UTF-8') ?>" <?= $campo['required'] ? 'required' : '' ?>><option value="">Seleccionar...</option>
                            <?php $opcionesCampo = $campo['source'] !== null ? ($opcionesClinicas[$campo['source']] ?? []) : $campo['options']; ?>
                            <?php foreach ($opcionesCampo as $valorOpcion => $textoOpcion): ?><option value="<?= htmlspecialchars((string) $valorOpcion, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $textoOpcion, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input id="clinic-field-<?= htmlspecialchars($nombreCampo, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars($nombreCampo, ENT_QUOTES, 'UTF-8') ?>" type="<?= htmlspecialchars($campo['type'], ENT_QUOTES, 'UTF-8') ?>" <?= $campo['type'] === 'file' ? 'accept="image/jpeg,image/png,image/webp"' : '' ?> <?= $campo['type'] === 'number' ? 'min="0" step="any"' : '' ?> <?= $campo['type'] === 'password' ? 'minlength="12" autocomplete="new-password"' : '' ?> <?= $campo['required'] || $campo['type'] === 'password' || $campo['type'] === 'file' ? 'required' : '' ?>>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if ($rutaClinica === 'pagos_clinica'): ?>
            <div class="clinic-finance-lines"><label class="clinic-form-field" for="clinic-comprobante-pago">Captura del comprobante de Pago Móvil (opcional)<input id="clinic-comprobante-pago" name="comprobante_pago" type="file" accept="image/jpeg,image/png,image/webp"></label><p class="clinic-form-note">JPG, PNG o WebP. La imagen se reducirá para facilitar su almacenamiento.</p></div>
            <section class="clinic-finance-lines"><div class="clinic-finance-lines-title"><h3>Aplicar a cargos</h3><button type="button" class="clinic-dialog-secondary" data-finance-add="aplicacion">Añadir cargo</button></div><p class="clinic-form-note">Puedes repartir el pago entre varios cargos de la misma paciente. La suma aplicada no puede superar el monto recibido.</p><div data-finance-lines="aplicacion"></div></section>
            <template id="clinic-template-aplicacion"><div class="clinic-finance-line"><label>Cargo<select name="cargo_id[]" required><option value="">Seleccionar cargo</option><?php foreach ($opcionesClinicas['cargos'] ?? [] as $idCargo => $nombreCargo): ?><option value="<?= (int) $idCargo ?>"><?= htmlspecialchars((string) $nombreCargo, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></label><label>Monto USD<input name="monto_aplicado[]" type="number" min="0.01" step="0.01" required></label><button type="button" class="clinic-dialog-secondary" data-finance-remove aria-label="Quitar cargo">Quitar</button></div></template>
        <?php elseif ($rutaClinica === 'compras_insumos_clinica'): ?>
            <section class="clinic-finance-lines"><div class="clinic-finance-lines-title"><h3>Renglones de la compra</h3><button type="button" class="clinic-dialog-secondary" data-finance-add="detalle">Añadir insumo</button></div><div data-finance-lines="detalle"></div></section>
            <template id="clinic-template-detalle"><div class="clinic-finance-line"><label>Insumo<select name="detalle_insumo[]" required><option value="">Seleccionar insumo</option><?php foreach ($opcionesClinicas['insumos'] ?? [] as $idInsumo => $nombreInsumo): ?><option value="<?= (int) $idInsumo ?>"><?= htmlspecialchars((string) $nombreInsumo, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></label><label>Cantidad<input name="detalle_cantidad[]" type="number" min="0.001" step="0.001" required></label><label>Costo unitario USD<input name="detalle_costo[]" type="number" min="0.01" step="0.01" required></label><button type="button" class="clinic-dialog-secondary" data-finance-remove aria-label="Quitar insumo">Quitar</button></div></template>
        <?php endif; ?>
        <?php if ($esPacientes): ?><p class="clinic-form-note" id="clinic-patient-age" aria-live="polite">Escribe DD/MM/AAAA o selecciona la fecha en el calendario para calcular la edad automáticamente.</p><p class="clinic-form-note">Los pacientes menores de 18 años deben registrar un representante. Las alergias y antecedentes iniciales se agregan como registros separados; G/C/A se registra en cada consulta.</p><?php endif; ?>
        <?php if ($rutaClinica === 'consultas'): ?><p class="clinic-form-note">Esta atención forma parte de la historia clínica. La próxima cita indicada es el seguimiento recomendado; para reservarla, registra la cita en la agenda.</p><?php endif; ?>
        <?php if ($rutaClinica === 'informes'): ?>
            <section class="clinic-finance-lines" id="clinic-report-measurements"><div class="clinic-finance-lines-title"><h3>Mediciones y referencias</h3><button type="button" class="clinic-dialog-secondary" data-measure-preset>Plantilla ginecológica</button><button type="button" class="clinic-dialog-secondary" data-measure-add>Añadir medición</button></div><p class="clinic-form-note">La plantilla agrega endometrio, cuello uterino, útero y tres medidas para cada ovario, todas en centímetros. Puedes quitar o completar las que no correspondan.</p><div data-measure-rows></div></section>
            <script src="assets/js/informe-mediciones.js" defer></script>
            <p class="clinic-form-note">Los campos vacíos quedan como sin registrar. Se guarda un borrador. Un informe emitido conserva su versión; al modificarlo se crea un borrador nuevo.</p>
        <?php endif; ?>
        <?php if ($rutaClinica === 'estudios'): ?>
            <details class="clinic-finance-lines" id="clinic-study-measurements" open>
                <summary>Plantilla ginecológica</summary>
                <p class="clinic-form-note">Completa solo lo observado. Puedes dejar ejes vacíos o escribir únicamente una referencia.</p>
                <div data-study-groups></div>
            </details>
            <script src="assets/js/estudio-anatomia.js" defer></script>
        <?php endif; ?>
        <?php if ($rutaClinica === 'movimientos_insumo_clinica'): ?><p class="clinic-form-note">Al modificar un movimiento solo se cambia su motivo. Para corregir la cantidad se crea una reversión trazable.</p><?php endif; ?>
        <?php if ($rutaClinica === 'pagos_clinica'): ?><p class="clinic-form-note" id="clinic-finance-edit-note" hidden>Este pago ya está aplicado. Solo puedes corregir la referencia y las observaciones; para cambiar el monto o método, anúlalo y registra uno nuevo.</p><?php endif; ?>
        <?php if ($rutaClinica === 'compras_insumos_clinica'): ?><p class="clinic-form-note">La compra se guarda en borrador. Al recibirla se registran las entradas de stock una sola vez.</p><?php endif; ?>
        <div class="clinic-dialog-actions"><button type="button" class="clinic-dialog-secondary" data-clinic-close>Cancelar</button><button type="submit" class="clinic-dialog-primary">Guardar</button></div>
    </form>
</dialog>
<dialog class="clinic-confirm-dialog" id="clinic-state-dialog" aria-labelledby="clinic-state-title">
    <div class="clinic-dialog-heading"><h2 id="clinic-state-title">Cambiar estado</h2><button type="button" class="clinic-dialog-close" data-clinic-close aria-label="Cerrar">×</button></div>
    <p id="clinic-state-description">El registro conservará su información y podrá restaurarse.</p>
    <form method="post" action="index.php?url=<?= $rutaFormulario ?>&amp;action=estado">
        <input type="hidden" name="csrf_clinica" value="<?= htmlspecialchars($csrfClinica, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="id_registro" value="">
        <input type="hidden" name="valor_estado" value="">
        <input type="hidden" name="filtro_actual" value="<?= htmlspecialchars($filtroActual, ENT_QUOTES, 'UTF-8') ?>">
        <?php if (in_array($rutaClinica, ['cargos_clinica','pagos_clinica','compras_insumos_clinica'], true)): ?><label class="clinic-form-field">Motivo de anulación<textarea name="motivo_anulacion" rows="3" maxlength="500" required></textarea></label><?php endif; ?>
        <?php if ($rutaClinica === 'movimientos_insumo_clinica'): ?><label class="clinic-form-field">Motivo de reversión<textarea name="motivo_reversion" rows="3" maxlength="500" required></textarea></label><?php endif; ?>
        <div class="clinic-dialog-actions"><button type="button" class="clinic-dialog-secondary" data-clinic-close>Cancelar</button><button type="submit" class="clinic-dialog-primary" id="clinic-state-submit">Confirmar</button></div>
    </form>
</dialog>
<?php if ($rutaClinica === 'compras_insumos_clinica'): ?>
<dialog class="clinic-confirm-dialog" id="clinic-receive-dialog" aria-labelledby="clinic-receive-title">
    <div class="clinic-dialog-heading"><h2 id="clinic-receive-title">Recibir compra</h2><button type="button" class="clinic-dialog-close" data-clinic-close aria-label="Cerrar">×</button></div>
    <p>Se registrará una entrada de stock por cada renglón. Esta operación no se repetirá si la compra ya fue recibida.</p>
    <form method="post" action="index.php?url=<?= $rutaFormulario ?>&amp;action=recibir">
        <input type="hidden" name="csrf_clinica" value="<?= htmlspecialchars($csrfClinica, ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="id_registro" value=""><input type="hidden" name="filtro_actual" value="<?= htmlspecialchars($filtroActual, ENT_QUOTES, 'UTF-8') ?>">
        <div class="clinic-dialog-actions"><button type="button" class="clinic-dialog-secondary" data-clinic-close>Cancelar</button><button type="submit" class="clinic-dialog-primary">Recibir y actualizar stock</button></div>
    </form>
</dialog>
<?php endif; ?>
