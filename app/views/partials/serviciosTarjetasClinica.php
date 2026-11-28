<div class="clinic-service-grid" aria-label="Tarjetas de servicios y tarifas">
    <?php if (empty($resultadoListado['status'])): ?>
        <div class="clinic-service-empty">No se pudieron cargar los servicios. Comprueba la migración de imágenes y vuelve a intentar.</div>
    <?php elseif ($filas === []): ?>
        <div class="clinic-service-empty">No hay servicios en este filtro.</div>
    <?php else: ?>
        <?php foreach ($filas as $servicio): ?>
            <?php
            $nombreServicio = (string) ($servicio[0] ?? 'Servicio');
            $descripcionServicio = (string) ($servicio[1] ?? '');
            $precioServicio = $servicio[2] === null ? null : (float) $servicio[2];
            $monedaServicio = (string) ($servicio[3] ?? '');
            $estadoServicio = (string) ($servicio[4] ?? 'Activo');
            $idServicio = (int) ($servicio[5] ?? 0);
            $imagenServicio = (string) ($servicio[6] ?? '');
            $imagenValida = preg_match('#\Aassets/img/servicios/[a-f0-9]{32}\.(?:jpg|png|webp)\z#', $imagenServicio)
                && is_file(dirname(__DIR__, 3) . '/' . $imagenServicio);
            $inactivoServicio = $estadoServicio === 'Inactivo';
            ?>
            <article class="clinic-service-card">
                <div class="clinic-service-image">
                    <?php if ($imagenValida): ?><img src="<?= htmlspecialchars($imagenServicio, ENT_QUOTES, 'UTF-8') ?>" alt="Imagen de <?= htmlspecialchars($nombreServicio, ENT_QUOTES, 'UTF-8') ?>" loading="lazy"><?php else: ?><span aria-label="Sin imagen cargada">Sin imagen</span><?php endif; ?>
                    <span class="clinic-service-state <?= $inactivoServicio ? 'is-inactive' : '' ?>"><?= htmlspecialchars($estadoServicio, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="clinic-service-body">
                    <h3><?= htmlspecialchars($nombreServicio, ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= $descripcionServicio !== '' ? htmlspecialchars($descripcionServicio, ENT_QUOTES, 'UTF-8') : 'Sin descripción registrada.' ?></p>
                    <div class="clinic-service-bottom">
                        <strong><?php if ($precioServicio === null): ?>Precio por definir<?php elseif ($monedaServicio === 'USD'): ?><span data-precio-usd="<?= htmlspecialchars((string) $servicio[2], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(rtrim(rtrim(number_format($precioServicio, 2, ',', '.'), '0'), ',') . ' USD', ENT_QUOTES, 'UTF-8') ?></span><?php else: ?><?= htmlspecialchars(number_format($precioServicio, 2, ',', '.') . ' ' . $monedaServicio, ENT_QUOTES, 'UTF-8') ?><?php endif; ?></strong>
                        <div class="clinic-row-actions" aria-label="Acciones del servicio">
                            <button class="clinic-action-button clinic-action-edit" type="button" data-clinic-edit="<?= $idServicio ?>" aria-label="Modificar <?= htmlspecialchars($nombreServicio, ENT_QUOTES, 'UTF-8') ?>" title="Modificar"><svg><use href="#clinic-icon-edit"/></svg></button>
                            <button class="clinic-action-button <?= $inactivoServicio ? 'clinic-action-restore' : 'clinic-action-delete' ?>" type="button" data-clinic-state="<?= $inactivoServicio ? 1 : 0 ?>" data-clinic-id="<?= $idServicio ?>" aria-label="<?= $inactivoServicio ? 'Restaurar' : 'Desactivar' ?> <?= htmlspecialchars($nombreServicio, ENT_QUOTES, 'UTF-8') ?>" title="<?= $inactivoServicio ? 'Restaurar' : 'Desactivar' ?>"><svg><use href="#clinic-icon-<?= $inactivoServicio ? 'restore' : 'trash' ?>"/></svg></button>
                        </div>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
