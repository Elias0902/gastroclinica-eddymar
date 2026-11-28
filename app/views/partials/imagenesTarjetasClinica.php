<div class="clinic-study-grid">
    <?php if (empty($resultadoListado['status'])): ?><p class="clinic-service-empty">No se pudieron consultar las imágenes.</p>
    <?php elseif (!$filas): ?><p class="clinic-service-empty">No hay imágenes en este filtro.</p>
    <?php else: ?>
        <?php foreach ($filas as $imagen): ?>
            <?php $idImagen = (int) ($imagen[6] ?? 0); $descripcion = trim((string) ($imagen[3] ?? '')) ?: 'Imagen de estudio'; ?>
            <article class="clinic-study-card">
                <div class="clinic-study-thumb"><img src="index.php?url=detalle_paciente_clinica&amp;action=imagen&amp;id=<?= $idImagen ?>" alt="<?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?>" loading="lazy" onerror="this.hidden=true;this.nextElementSibling.hidden=false"><span hidden>Archivo de imagen pendiente</span></div>
                <div class="clinic-study-body"><small>Estudio #<?= (int) ($imagen[2] ?? 0) ?> · <?= htmlspecialchars((string) ($imagen[0] ?? ''), ENT_QUOTES, 'UTF-8') ?></small><h3><?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?></h3><p><?= htmlspecialchars((string) ($imagen[1] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="clinic-study-actions"><button type="button" class="clinic-register-button" data-clinic-image="<?= $idImagen ?>" data-image-title="<?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?>" data-image-meta="<?= htmlspecialchars((string) ($imagen[1] ?? '') . ' · Estudio #' . (int) ($imagen[2] ?? 0), ENT_QUOTES, 'UTF-8') ?>">Ver detalle</button><button type="button" class="clinic-action-button clinic-action-edit" data-clinic-edit="<?= $idImagen ?>" aria-label="Modificar imagen" title="Modificar"><svg><use href="#clinic-icon-edit"/></svg></button><button type="button" class="clinic-action-button <?= ($imagen[5] ?? '') === 'Inactivo' ? 'clinic-action-restore' : 'clinic-action-delete' ?>" data-clinic-state="<?= ($imagen[5] ?? '') === 'Inactivo' ? 1 : 0 ?>" data-clinic-id="<?= $idImagen ?>" aria-label="<?= ($imagen[5] ?? '') === 'Inactivo' ? 'Restaurar imagen' : 'Enviar imagen a inactivos' ?>" title="<?= ($imagen[5] ?? '') === 'Inactivo' ? 'Restaurar' : 'Desactivar' ?>"><svg><use href="#clinic-icon-<?= ($imagen[5] ?? '') === 'Inactivo' ? 'restore' : 'trash' ?>"/></svg></button></div>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
