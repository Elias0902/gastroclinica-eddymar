<?php
$enlacesFinanzas = [
    'billetera_clinica' => 'Billetera',
    'cobros_clinica' => 'Cobros y saldos',
    'cargos_clinica' => 'Cargos',
    'pagos_clinica' => 'Pagos',
    'servicios_clinica' => 'Servicios',
    'metodos_pago_clinica' => 'Métodos de pago',
    'insumos_clinica' => 'Insumos y stock',
    'movimientos_insumo_clinica' => 'Movimientos',
    'compras_insumos_clinica' => 'Compras',
    'proveedores_clinica' => 'Proveedores',
];
?>
<nav class="clinic-finance-nav" aria-label="Módulos de administración y finanzas">
    <?php foreach ($enlacesFinanzas as $rutaFinanzas => $etiquetaFinanzas): ?>
        <?php if (!in_array($rutaFinanzas, ['billetera_clinica','pagos_clinica','cargos_clinica'], true)) continue; ?>
        <a href="index.php?url=<?= rawurlencode($rutaFinanzas) ?>" <?= $rutaClinica === $rutaFinanzas ? 'aria-current="page"' : '' ?>><?= htmlspecialchars($etiquetaFinanzas, ENT_QUOTES, 'UTF-8') ?></a>
    <?php endforeach; ?>
</nav>
<?php if ($rutaClinica === 'billetera_clinica'): ?>
    <?php require __DIR__ . '/billeteraClinica.php'; ?>
<?php else: ?>
    <?php if ($rutaClinica === 'pagos_clinica'): ?><?php require __DIR__ . '/resumenPagosPacientes.php'; ?><?php endif; ?>
    <details class="clinic-finance-tools"><summary>Insumos, compras y configuración</summary><nav class="clinic-finance-nav"><?php foreach ($enlacesFinanzas as $rutaFinanzas => $etiquetaFinanzas): ?><?php if (in_array($rutaFinanzas, ['billetera_clinica','pagos_clinica','cargos_clinica'], true)) continue; ?><a href="index.php?url=<?= $rutaFinanzas ?>"><?= $etiquetaFinanzas ?></a><?php endforeach; ?></nav></details>
    <?php require __DIR__ . '/tablaModuloClinico.php'; ?>
<?php endif; ?>
