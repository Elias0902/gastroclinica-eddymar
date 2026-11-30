<?php
$escPago = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$usdPago = static fn($v) => number_format((float)$v, 2, ',', '.') . ' USD';
try { $resumenPacientes = (new \App\Natys\Models\BilleteraClinica())->pacientes(); }
catch (\Throwable $e) { error_log('Resumen de pagos: ' . $e->getMessage()); $resumenPacientes = null; }
?>
<section class="clinic-table-card" style="padding:1rem;margin-bottom:1rem">
    <h2>Estado de pago por paciente</h2>
    <p>El pendiente corresponde a los cargos que aún necesitan pago aplicado. El crédito disponible corresponde a abonos recibidos por aplicar.</p>
    <?php if ($resumenPacientes === null): ?><p>No se pudo consultar el resumen.</p>
    <?php else: ?>
    <div class="clinic-table-scroll"><table class="clinic-data-table"><thead><tr><th>Paciente</th><th>Cargos</th><th>Pagado aplicado</th><th>Pendiente</th><th>Crédito disponible</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
    <?php foreach ($resumenPacientes as $r): ?>
        <?php $pendiente = max(0, round($r['cargos'] - $r['aplicado'], 2)); $credito = max(0, round($r['recibido'] - $r['aplicado'], 2)); $estadoPago = $r['cargos'] == 0 ? 'Sin cargos' : ($pendiente < .01 ? 'Pagado' : ($r['aplicado'] > 0 ? 'Abono parcial' : 'Pendiente')); ?>
        <tr><th scope="row"><?= $escPago($r['paciente']) ?></th><td><?= $usdPago($r['cargos']) ?></td><td><?= $usdPago($r['aplicado']) ?></td><td><?= $usdPago($pendiente) ?></td><td><?= $usdPago($credito) ?></td><td><?= $estadoPago ?></td><td><a class="clinic-text-action" href="index.php?url=pagos_clinica&amp;crear=1&amp;paciente=<?= (int)$r['id_persona'] ?>">Registrar pago</a></td></tr>
    <?php endforeach; ?>
    <?php if (!$resumenPacientes): ?><tr><td colspan="7">Sin cargos ni pagos registrados.</td></tr><?php endif; ?>
    </tbody></table></div>
    <?php endif; ?>
</section>
