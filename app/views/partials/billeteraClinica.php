<?php
$esc = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$usd = static fn($v) => number_format((float)$v, 2, ',', '.') . ' USD';
$categorias = \App\Natys\Models\BilleteraClinica::CATEGORIAS;
?>
<h1>Billetera</h1>
<?php if (!empty($mensajeClinico)): ?><p role="status"><?= $esc($mensajeClinico['texto']) ?></p><?php endif; ?>
<?php if (!empty($errorBilletera)): ?><p role="alert"><?= $esc($errorBilletera) ?></p><?php else: ?>
<form method="get" class="clinic-finance-nav"><input type="hidden" name="url" value="billetera_clinica"><label>Mes <input type="month" name="mes" value="<?= $esc($mesBilletera) ?>" required></label><button type="submit">Consultar</button></form>
<div class="wallet-totals">
    <article><span>Saldo anterior</span><strong><?= $usd($billetera['saldoPrevio']) ?></strong></article>
    <article><span>Entradas del mes</span><strong><?= $usd($billetera['totales']['ingresos']) ?></strong></article>
    <article><span>Salidas del mes</span><strong><?= $usd($billetera['totales']['egresos']) ?></strong></article>
    <article><span>Saldo registrado al cierre del mes</span><strong><?= $usd($billetera['saldoPrevio'] + $billetera['totales']['ingresos'] - $billetera['totales']['egresos']) ?></strong></article>
</div>
<p>Los pagos confirmados de pacientes entran automáticamente. Registra aquí los desembolsos y otros ingresos. El saldo se calcula con los movimientos registrados en USD.</p>
<details class="clinic-finance-tools"><summary>Registrar entrada o salida</summary>
<form method="post" action="index.php?url=billetera_clinica&amp;action=registrar&amp;mes=<?= $esc($mesBilletera) ?>" class="clinic-form-grid" style="padding:1rem">
    <input type="hidden" name="csrf_clinica" value="<?= $esc($csrfClinica) ?>">
    <label class="clinic-form-field">Movimiento<select name="tipo" required><option value="egreso">Salida</option><option value="ingreso">Otra entrada</option></select></label>
    <label class="clinic-form-field">Categoría<select name="categoria" required><?php foreach ($categorias as $valor=>$texto): ?><option value="<?= $valor ?>"><?= $texto ?></option><?php endforeach; ?></select></label>
    <label class="clinic-form-field">Monto USD<input name="monto_usd" type="number" min="0.01" step="0.01" max="999999999999.99" required></label>
    <label class="clinic-form-field">Fecha<input name="fecha" type="datetime-local" value="<?= (new DateTimeImmutable('now', new DateTimeZone('America/Caracas')))->format('Y-m-d\TH:i') ?>" required></label>
    <label class="clinic-form-field clinic-form-wide">¿Qué se pagó o recibió?<textarea name="concepto" maxlength="500" required></textarea></label>
    <label class="clinic-form-field">Destinatario o procedencia<input name="destinatario" maxlength="150"></label>
    <label class="clinic-form-field">Referencia<input name="referencia" maxlength="120"></label>
    <label class="clinic-form-field clinic-form-wide">Compra de insumos relacionada (opcional)<select name="id_compra"><option value="">Sin compra relacionada</option><?php foreach ($billetera['compras'] as $c): ?><option value="<?= (int)$c['id_compra'] ?>">#<?= (int)$c['id_compra'] ?> · <?= $esc($c['nombre'] . ' · ' . $c['numero_factura']) ?></option><?php endforeach; ?></select></label>
    <button type="submit" class="clinic-dialog-primary">Guardar movimiento</button>
</form></details>
<details class="clinic-finance-tools"><summary>Insumos y compras</summary><nav class="clinic-finance-nav"><a href="index.php?url=insumos_clinica">Existencias</a><a href="index.php?url=movimientos_insumo_clinica">Consumos y ajustes</a><a href="index.php?url=compras_insumos_clinica">Compras</a><a href="index.php?url=proveedores_clinica">Proveedores</a><a href="index.php?url=servicios_clinica">Servicios y tarifas</a><a href="index.php?url=metodos_pago_clinica">Métodos de pago</a></nav><p>Vincula una salida a la compra cuando registres su desembolso.</p></details>
<div class="clinic-table-scroll"><table class="clinic-data-table"><thead><tr><th>Fecha</th><th>Movimiento</th><th>Concepto</th><th>Destinatario / método</th><th>Referencia</th><th>Entrada USD</th><th>Salida USD</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
<?php foreach ($billetera['filas'] as $m): ?>
<tr><th scope="row"><?= $esc((new DateTimeImmutable($m['fecha']))->format('d/m/Y H:i')) ?></th><td><?= $esc($m['codigo']) ?> · <?= $esc($categorias[$m['categoria']] ?? 'Pago de paciente') ?></td><td><?= $esc($m['concepto']) ?></td><td><?= $esc($m['destinatario']) ?></td><td><?= $esc($m['referencia']) ?></td><td><?= $m['tipo']==='ingreso' ? $usd($m['monto']) : '' ?></td><td><?= $m['tipo']==='egreso' ? $usd($m['monto']) : '' ?></td><td><?= $esc(ucfirst($m['estado'])) ?></td><td>
<?php if ($m['origen']==='pago'): ?><a href="index.php?url=pagos_clinica&amp;action=comprobante&amp;id=<?= (int)$m['id'] ?>" target="_blank" rel="noopener">Comprobante</a>
<?php elseif ($m['estado']==='vigente'): ?><details><summary>Anular</summary><form method="post" action="index.php?url=billetera_clinica&amp;action=anular&amp;mes=<?= $esc($mesBilletera) ?>"><input type="hidden" name="csrf_clinica" value="<?= $esc($csrfClinica) ?>"><input type="hidden" name="id_movimiento" value="<?= (int)$m['id'] ?>"><label>Motivo<input name="motivo" maxlength="500" required></label><button type="submit">Confirmar anulación</button></form></details><?php endif; ?>
</td></tr>
<?php endforeach; ?>
<?php if (!$billetera['filas']): ?><tr><td colspan="9">Sin movimientos en este mes.</td></tr><?php endif; ?>
</tbody></table></div>
<nav class="clinic-finance-nav" aria-label="Páginas de movimientos"><span>Página <?= $billetera['pagina'] ?> de <?= $billetera['paginas'] ?> · <?= $billetera['total'] ?> movimientos</span><?php if ($billetera['pagina'] > 1): ?><a href="index.php?url=billetera_clinica&amp;mes=<?= $esc($mesBilletera) ?>&amp;pagina=<?= $billetera['pagina']-1 ?>">Anterior</a><?php endif; ?><?php if ($billetera['pagina'] < $billetera['paginas']): ?><a href="index.php?url=billetera_clinica&amp;mes=<?= $esc($mesBilletera) ?>&amp;pagina=<?= $billetera['pagina']+1 ?>">Siguiente</a><?php endif; ?></nav>
<?php endif; ?>
