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
                <div class="clinic-form-field <?= in_array($campo['type'], ['textarea', 'file'], true) ? 'clinic-form-wide' : '' ?>">
                    <label for="clinic-field-<?= htmlspecialchars($nombreCampo, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($campo['label'], ENT_QUOTES, 'UTF-8') ?><?= $campo['required'] ? ' *' : '' ?></label>
                    <?php if ($campo['type'] === 'textarea'): ?>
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
        <?php if ($esPacientes): ?><p class="clinic-form-note">Las alergias y antecedentes iniciales se agregan como registros separados. G/C/A se registra en cada consulta.</p><?php endif; ?>
        <?php if ($rutaClinica === 'informes'): ?><p class="clinic-form-note">Se guarda un borrador. Un informe emitido conserva su versión; al modificarlo se crea un borrador nuevo.</p><?php endif; ?>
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
        <div class="clinic-dialog-actions"><button type="button" class="clinic-dialog-secondary" data-clinic-close>Cancelar</button><button type="submit" class="clinic-dialog-primary" id="clinic-state-submit">Confirmar</button></div>
    </form>
</dialog>
