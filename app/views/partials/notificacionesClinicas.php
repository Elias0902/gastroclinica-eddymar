<?php $avisos = $listadoNotificaciones ?? ['data' => [], 'total' => 0, 'no_leidas' => 0, 'pagina' => 1, 'paginas' => 1]; ?>
<div class="clinic-list-page">
    <div class="clinic-list-heading"><div><p class="clinic-eyebrow">Seguridad y sistema</p><h1>Notificaciones</h1><p>Avisos personales y actividad general que puedes consultar.</p></div></div>
    <?php if (isset($errorNotificaciones)): ?><p role="alert"><?= htmlspecialchars($errorNotificaciones, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <section class="clinic-list-card" aria-label="Bandeja de notificaciones">
        <div class="clinic-list-toolbar"><div><h2>Bandeja</h2><p><?= (int) $avisos['no_leidas'] ?> sin leer · <?= (int) $avisos['total'] ?> avisos</p></div></div>
        <?php if (!$avisos['data']): ?><p class="clinic-table-empty">No hay notificaciones para tu cuenta.</p><?php endif; ?>
        <?php foreach ($avisos['data'] as $aviso): ?>
            <article class="clinic-notice <?= empty($aviso['leido']) ? 'is-unread' : '' ?>">
                <div><small><?= htmlspecialchars((string) $aviso['fecha'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars((string) $aviso['tipo'], ENT_QUOTES, 'UTF-8') ?></small><h2><?= htmlspecialchars((string) $aviso['titulo'], ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars((string) $aviso['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php if (!empty($aviso['enlace']) && str_starts_with((string) $aviso['enlace'], 'index.php?url=')): ?><a href="<?= htmlspecialchars((string) $aviso['enlace'], ENT_QUOTES, 'UTF-8') ?>">Abrir módulo</a><?php endif; ?></div>
                <?php if (empty($aviso['leido'])): ?><form method="post" action="index.php?url=notificaciones_clinica"><input type="hidden" name="csrf_clinica" value="<?= htmlspecialchars($_SESSION['csrf_clinica'], ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="id" value="<?= htmlspecialchars((string) $aviso['id'], ENT_QUOTES, 'UTF-8') ?>"><button type="submit" class="clinic-register-button">Marcar leída</button></form><?php endif; ?>
            </article>
        <?php endforeach; ?>
        <footer class="clinic-table-footer"><span>Página <?= (int) $avisos['pagina'] ?> de <?= (int) $avisos['paginas'] ?></span><nav class="clinic-page-buttons" aria-label="Paginación de avisos"><?php for ($p = 1; $p <= $avisos['paginas']; $p++): ?><a href="index.php?url=notificaciones_clinica&amp;pagina=<?= $p ?>" <?= $p === $avisos['pagina'] ? 'aria-current="page"' : '' ?>><?= $p ?></a><?php endfor; ?></nav></footer>
    </section>
</div>
