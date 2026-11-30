<?php
$esc = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$usd = static fn($v) => number_format((float)$v, 2, ',', '.') . ' USD';
$categorias = \App\Natys\Models\BilleteraClinica::CATEGORIAS;
$urlWallet = static fn(array $params = []) => 'index.php?' . http_build_query(array_merge(['url'=>'billetera_clinica','mes'=>$mesBilletera],$params));
?>
<div class="clinic-wallet">
<div class="wallet-heading"><h1>Billetera</h1><button type="button" class="wallet-help-button" data-wallet-help aria-label="Ayuda paso a paso de la billetera" aria-haspopup="dialog">?</button></div>
<?php if (!empty($mensajeClinico)): ?><p role="status"><?= $esc($mensajeClinico['texto']) ?></p><?php endif; ?>
<?php if (!empty($errorBilletera)): ?><p role="alert"><?= $esc($errorBilletera) ?></p><?php else: ?>
<?php require __DIR__ . '/carteraClinica.php'; ?>
<dialog class="clinic-form-dialog wallet-register-dialog" id="wallet-registro" aria-labelledby="wallet-register-title">
<div class="clinic-dialog-heading"><h2 id="wallet-register-title">Registrar entrada o salida</h2><button type="button" class="clinic-dialog-close" data-wallet-close aria-label="Cerrar formulario">×</button></div>
<form method="post" action="index.php?url=billetera_clinica&amp;action=registrar&amp;mes=<?= $esc($mesBilletera) ?>">
<div class="clinic-form-grid">
    <input type="hidden" name="csrf_clinica" value="<?= $esc($csrfClinica) ?>">
    <label class="clinic-form-field">Movimiento<select name="tipo" required><option value="egreso">Salida</option><option value="ingreso">Otra entrada</option></select></label>
    <label class="clinic-form-field">Categoría<select name="categoria" required><?php foreach ($categorias as $valor=>$texto): ?><option value="<?= $valor ?>"><?= $texto ?></option><?php endforeach; ?></select></label>
    <label class="clinic-form-field">Monto USD<input name="monto_usd" type="number" min="0.01" step="0.01" max="999999999999.99" required></label>
    <label class="clinic-form-field">Fecha<input name="fecha" type="datetime-local" value="<?= (new DateTimeImmutable('now', new DateTimeZone('America/Caracas')))->format('Y-m-d\TH:i') ?>" required></label>
    <label class="clinic-form-field clinic-form-wide">¿Qué se pagó o recibió?<textarea name="concepto" maxlength="500" required></textarea></label>
    <label class="clinic-form-field">Destinatario o procedencia<input name="destinatario" maxlength="150"></label>
    <label class="clinic-form-field">Referencia<input name="referencia" maxlength="120"></label>
    <label class="clinic-form-field clinic-form-wide">Compra de insumos relacionada (opcional)<select name="id_compra"><option value="">Sin compra relacionada</option><?php foreach ($billetera['compras'] as $c): ?><option value="<?= (int)$c['id_compra'] ?>">#<?= (int)$c['id_compra'] ?> · <?= $esc($c['nombre'] . ' · ' . $c['numero_factura']) ?></option><?php endforeach; ?></select></label>
</div>
    <div class="clinic-dialog-actions"><button type="button" class="clinic-dialog-secondary" data-wallet-close>Cancelar</button><button type="submit" class="clinic-dialog-primary">Guardar movimiento</button></div>
</form></dialog>
<h2 id="wallet-movimientos">Movimientos</h2>
<form method="get" class="wallet-filters"><input type="hidden" name="url" value="billetera_clinica">
<label>Mes<input type="month" name="mes" value="<?= $esc($mesBilletera) ?>" required></label>
<label>Tipo<select name="tipo"><?php foreach([''=>'Todos','ingreso'=>'Entradas','egreso'=>'Salidas'] as $k=>$v): ?><option value="<?= $k ?>" <?= $billetera['tipo']===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></label>
<label>Categoría<select name="categoria"><?php foreach([''=>'Todas','pagos_pacientes'=>'Pagos de pacientes']+$categorias as $k=>$v): ?><option value="<?= $k ?>" <?= $billetera['categoria']===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></label>
<label>Estado<select name="estado"><?php foreach([''=>'Todos','vigente'=>'Vigentes','anulado'=>'Anulados'] as $k=>$v): ?><option value="<?= $k ?>" <?= $billetera['estado']===$k?'selected':'' ?>><?= $v ?></option><?php endforeach; ?></select></label>
<button type="submit" class="wallet-filter-submit">Filtrar</button><a class="clinic-text-action" href="<?= $esc($urlWallet()) ?>">Limpiar</a></form>
<div class="clinic-table-scroll"><table class="clinic-data-table"><thead><tr><th>Fecha</th><th>Movimiento</th><th>Concepto</th><th>Destinatario / método</th><th>Referencia</th><th>Entrada USD</th><th>Salida USD</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
<?php foreach ($billetera['filas'] as $m): ?>
<tr><th scope="row"><?= $esc((new DateTimeImmutable($m['fecha']))->format('d/m/Y H:i')) ?></th><td><?= $esc($m['codigo']) ?> · <?= $esc($categorias[$m['categoria']] ?? 'Pago de paciente') ?></td><td><?= $esc($m['concepto']) ?></td><td><?= $esc($m['destinatario']) ?></td><td><?= $esc($m['referencia']) ?></td><td><?= $m['tipo']==='ingreso' ? $usd($m['monto']) : '' ?></td><td><?= $m['tipo']==='egreso' ? $usd($m['monto']) : '' ?></td><td><?= $esc(ucfirst($m['estado'])) ?></td><td>
<?php if ($m['origen']==='pago'): ?><a class="clinic-text-action" href="index.php?url=pagos_clinica&amp;action=comprobante&amp;id=<?= (int)$m['id'] ?>" target="_blank" rel="noopener">Comprobante</a>
<?php elseif ($m['estado']==='vigente'): ?><details><summary>Anular</summary><form method="post" action="index.php?url=billetera_clinica&amp;action=anular&amp;mes=<?= $esc($mesBilletera) ?>"><input type="hidden" name="csrf_clinica" value="<?= $esc($csrfClinica) ?>"><input type="hidden" name="id_movimiento" value="<?= (int)$m['id'] ?>"><label>Motivo<input name="motivo" maxlength="500" required></label><button type="submit">Confirmar anulación</button></form></details><?php endif; ?>
</td></tr>
<?php endforeach; ?>
<?php if (!$billetera['filas']): ?><tr><td colspan="9">Sin movimientos en este mes.</td></tr><?php endif; ?>
</tbody></table></div>
<nav class="clinic-finance-nav" aria-label="Páginas de movimientos"><span>Página <?= $billetera['pagina'] ?> de <?= $billetera['paginas'] ?> · <?= $billetera['total'] ?> movimientos</span><?php foreach ([-1=>'Anterior',1=>'Siguiente'] as $paso=>$label): ?><?php $p=$billetera['pagina']+$paso; if($p>=1 && $p<=$billetera['paginas']): ?><a href="<?= $esc($urlWallet(['pagina'=>$p,'tipo'=>$billetera['tipo'],'categoria'=>$billetera['categoria'],'estado'=>$billetera['estado']])) ?>"><?= $label ?></a><?php endif; ?><?php endforeach; ?></nav>
<details class="clinic-finance-tools"><summary>Insumos y compras</summary><nav class="clinic-finance-nav"><a href="index.php?url=insumos_clinica">Existencias</a><a href="index.php?url=movimientos_insumo_clinica">Consumos y ajustes</a><a href="index.php?url=compras_insumos_clinica">Compras</a><a href="index.php?url=proveedores_clinica">Proveedores</a><a href="index.php?url=servicios_clinica">Servicios y tarifas</a><a href="index.php?url=metodos_pago_clinica">Métodos de pago</a></nav></details>
<?php endif; ?>
</div>
