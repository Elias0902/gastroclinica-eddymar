<?php
$enlacesFinanzas = [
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
        <a href="index.php?url=<?= rawurlencode($rutaFinanzas) ?>" <?= $rutaClinica === $rutaFinanzas ? 'aria-current="page"' : '' ?>><?= htmlspecialchars($etiquetaFinanzas, ENT_QUOTES, 'UTF-8') ?></a>
    <?php endforeach; ?>
</nav>
<?php require __DIR__ . '/tablaModuloClinico.php'; ?>
