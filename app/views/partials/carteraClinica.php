<?php
$saldoWallet=(float)$billetera['saldoPrevio']+(float)$billetera['totales']['ingresos']-(float)$billetera['totales']['egresos'];
$gastosWallet=[];
$ingresosWallet=0;
foreach($billetera['categorias'] as $sector) {
    if ($sector['tipo']==='egreso') $gastosWallet[$sector['categoria']]=$sector['total'];
    else $ingresosWallet+=(float)$sector['total'];
}
$coloresWallet=['insumos'=>'#44acaa','administracion'=>'#cc80bc','mantenimiento'=>'#edb45f','servicios'=>'#749be5','otros'=>'#a7a1b4'];
$finMesWallet=(new DateTimeImmutable($mesBilletera.'-01'))->modify('last day of this month')->format('d/m/Y');
?>
<details class="wallet-book" <?= $billetera['categoria']!==''?'open':'' ?>>
<summary aria-label="Abrir o cerrar cartera">
    <span class="wallet-leather"><span class="wallet-seam"></span><span class="wallet-stamp">GASTROCLÍNICA</span><span class="wallet-fold"></span><span class="wallet-caption">Saldo registrado</span><strong><?= $usd($saldoWallet) ?></strong><span class="wallet-clasp"></span></span>
    <span class="wallet-open-label"><span class="wallet-open-text">Ver categorías</span><span class="wallet-close-text">Cerrar categorías</span></span>
</summary>
<div class="wallet-leaves">
    <nav class="wallet-sectors" aria-label="Categorías de la cartera">
        <a href="<?= $esc($urlWallet(['tipo'=>'ingreso'])) ?>#wallet-movimientos" class="wallet-sector wallet-sector-income"><span class="wallet-sector-icon">↙</span><span>Entradas<strong><?= $usd($ingresosWallet) ?></strong></span><span>↗</span></a>
        <?php foreach($categorias as $k=>$label): ?>
        <a href="<?= $esc($urlWallet(['tipo'=>'egreso','categoria'=>$k])) ?>#wallet-movimientos" class="wallet-sector <?= $billetera['categoria']===$k?'is-selected':'' ?>" style="--sector-color:<?= $coloresWallet[$k]??'#a7a1b4' ?>"><span class="wallet-sector-icon">↗</span><span><?= $label ?><strong><?= $usd($gastosWallet[$k]??0) ?></strong></span><span>›</span></a>
        <?php endforeach; ?>
    </nav>
    <section class="wallet-distribution"><h3>Salidas de <?= $esc($mesBilletera) ?></h3>
    <?php if((float)$billetera['totales']['egresos']<=0): ?><p>Aún no hay salidas registradas este mes.</p><?php else: ?>
        <?php foreach($categorias as $k=>$label): ?><?php $importe=(float)($gastosWallet[$k]??0);if($importe<=0)continue;$porcentaje=100*$importe/(float)$billetera['totales']['egresos']; ?>
        <div class="wallet-distribution-row" style="--sector-color:<?= $coloresWallet[$k]??'#a7a1b4' ?>"><span><?= $label ?></span><strong><?= $usd($importe) ?></strong><progress max="100" value="<?= $esc($porcentaje) ?>" aria-label="<?= $esc($label) ?>"></progress></div>
        <?php endforeach; ?>
    <?php endif; ?>
    <a href="<?= $esc($urlWallet()) ?>#wallet-movimientos">Ver todos los movimientos →</a>
    <p class="wallet-note">Importes por categoría del mes seleccionado. Los movimientos anulados se conservan en el historial y se excluyen del saldo.</p>
    </section>
</div>
</details>
<div class="wallet-summary" aria-label="Resumen de la cartera">
    <span>Saldo al <?= $finMesWallet ?> <strong><?= $usd($saldoWallet) ?></strong></span>
    <span>Entradas del mes <strong><?= $usd($billetera['totales']['ingresos']) ?></strong></span>
    <span>Salidas del mes <strong><?= $usd($billetera['totales']['egresos']) ?></strong></span>
    <span class="wallet-equivalent" data-wallet-dual="<?= $esc($saldoWallet) ?>"><?= $usd($saldoWallet) ?> · Tasa BCV pendiente</span>
</div>
<div class="wallet-main-action"><button type="button" class="wallet-register" data-wallet-register aria-haspopup="dialog" aria-controls="wallet-registro">Registrar movimiento</button></div>
