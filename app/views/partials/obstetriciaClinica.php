<?php
use App\Natys\Models\EmbarazoClinica;
$escOb = static fn($v) => htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$nombreOb = static fn($v) => ucfirst(str_replace('_',' ',(string)$v));
$baseOb = 'index.php?url=embarazos_clinica';
$eOb = $datosObstetricia['embarazo'] ?? null;
$camposOb = isset(EmbarazoClinica::TABLAS[$tipo]) ? EmbarazoClinica::campos($tipo) : [];
$mostrarFormulario = in_array($action,['nuevo','editar','guardar'],true) && $camposOb && ($tipo==='embarazo' || $eOb);
?>
<div class="clinic-list-heading"><div><h1>Obstetricia</h1><p>Embarazos y seguimiento de cada paciente</p></div><nav class="clinic-finance-nav"><a href="<?= $baseOb ?>">Ver embarazos</a><a href="<?= $baseOb ?>&amp;action=nuevo&amp;tipo=embarazo">Nuevo embarazo</a></nav></div>
<?php if ($errorObstetricia): ?><p class="clinic-form-error" role="alert"><?= $escOb($errorObstetricia) ?></p><?php endif; ?>
<?php if ($mostrarFormulario): ?>
<section class="clinic-finance-lines">
<h2><?= $action==='editar'?'Editar':'Registrar' ?> <?= $escOb(['embarazo'=>'embarazo','control'=>'control prenatal','eco'=>'estudio obstétrico'][$tipo]) ?></h2>
<?php if ($eOb && $tipo!=='embarazo'): ?><p><?= $escOb($eOb['nombres'].' '.$eOb['apellidos']) ?> · Embarazo #<?= $id ?></p><nav class="clinic-finance-nav"><a href="index.php?url=consultas&amp;crear=1&amp;paciente=<?= (int)$eOb['id_paciente'] ?>">Registrar consulta de la paciente</a><?php if ($tipo==='eco'): ?><a href="index.php?url=estudios&amp;crear=1">Registrar estudio</a><?php endif; ?></nav><?php endif; ?>
<form method="post" action="<?= $baseOb ?>&amp;action=guardar&amp;tipo=<?= $escOb($tipo) ?>&amp;embarazo=<?= $id ?>&amp;id=<?= $tipo==='embarazo' && $action==='editar' ? $id : $registro ?>" class="clinic-form-grid" style="padding:1rem 0">
<input type="hidden" name="csrf_obstetricia" value="<?= $escOb($csrfObstetricia) ?>"><input type="hidden" name="version" value="<?= $escOb($filaObstetricia['version']??'') ?>">
<?php foreach($camposOb as $clave=>[$titulo,$formato]): ?>
<?php $valor=$filaObstetricia[$clave]??($tipo==='embarazo'?(['tipo_fin'=>'en_curso','activo'=>'1','fecha_inicio_control'=>(new DateTimeImmutable('now',new DateTimeZone('America/Caracas')))->format('Y-m-d')][$clave]??''):''); $requerido=$camposOb[$clave][2]??false; ?>
<label class="clinic-form-field <?= $formato==='textarea'?'clinic-form-wide':'' ?>"><?= $escOb($titulo) ?><?= $requerido?' *':'' ?>
<?php if (is_array($formato) || in_array($formato,['pacientes','consultas','estudios'],true)): ?>
<select name="<?= $clave ?>" <?= $requerido?'required':'' ?>><option value="">Seleccionar</option>
<?php if (is_array($formato)): ?><?php foreach($formato as $opcion): ?><option value="<?= $opcion ?>" <?= (string)$valor===$opcion?'selected':'' ?>><?= $clave==='activo'?($opcion==='1'?'Activo':'Archivado'):($clave==='movimientos_fetales'?($opcion==='1'?'Sí':'No'):$nombreOb($opcion)) ?></option><?php endforeach; ?>
<?php else: ?><?php foreach($modeloObstetricia->opciones($tipo,$eOb) as $op): ?><option value="<?= (int)$op['id'] ?>" <?= $valor==$op['id']?'selected':'' ?>><?= $escOb($op['nombre']) ?></option><?php endforeach; ?><?php endif; ?></select>
<?php elseif($formato==='textarea'): ?><textarea name="<?= $clave ?>" rows="3" maxlength="10000"><?= $escOb($valor) ?></textarea>
<?php else: ?><input name="<?= $clave ?>" value="<?= $escOb($valor) ?>" type="<?= in_array($formato,['entero','decimal'],true)?'number':$formato ?>" <?= in_array($formato,['entero','decimal'],true)?'min="0" step="'.($formato==='entero'?'1':'0.01').'"':'' ?> <?= $requerido?'required':'' ?>>
<?php endif; ?></label>
<?php endforeach; ?>
<div class="clinic-dialog-actions clinic-form-wide"><a href="<?= $baseOb ?>&amp;embarazo=<?= $id ?>">Volver</a><button type="submit" class="clinic-dialog-primary">Guardar</button></div>
</form></section>
<?php elseif($action==='constancia' && $eOb): ?>
<section class="clinic-finance-lines"><h2>Constancia de embarazo</h2><p><?= $escOb($eOb['nombres'].' '.$eOb['apellidos']) ?> · Embarazo #<?= $id ?></p>
<form method="post" action="<?= $baseOb ?>&amp;action=constancia&amp;embarazo=<?= $id ?>" class="clinic-form-grid">
<input type="hidden" name="csrf_obstetricia" value="<?= $escOb($csrfObstetricia) ?>">
<label class="clinic-form-field">Consulta<select name="id_consulta" required><option value="">Seleccionar</option><?php foreach($modeloObstetricia->opciones('control',$eOb) as $op): ?><option value="<?= (int)$op['id'] ?>"><?= $escOb($op['nombre']) ?></option><?php endforeach; ?></select></label>
<label class="clinic-form-field clinic-form-wide">Texto revisado por la doctora<textarea name="contenido" maxlength="10000" rows="6" required><?= $escOb($filaObstetricia['contenido']??'') ?></textarea></label><button type="submit" class="clinic-dialog-primary">Guardar borrador</button>
</form></section>
<?php elseif($eOb): ?>
<section class="clinic-finance-lines">
<h2><?= $escOb($eOb['nombres'].' '.$eOb['apellidos']) ?> · Embarazo #<?= $id ?></h2>
<p><?= $escOb($eOb['numero_historia']) ?> · <?= $nombreOb($eOb['tipo_fin']) ?> · Riesgo <?= $escOb($eOb['riesgo']??'pendiente de registrar') ?></p>
<div class="wallet-totals">
<?php foreach(['fum'=>'FUM','fpp'=>'FPP estimada','fecha_inicio_control'=>'Inicio de control','fecha_fin'=>'Finalización'] as $k=>$label): ?><?php if ($eOb[$k]): ?><article><span><?= $label ?></span><strong><?= $escOb(EmbarazoClinica::fecha($eOb[$k])->format('d/m/Y')) ?></strong></article><?php endif; ?><?php endforeach; ?>
<?php if($datosObstetricia['calculos']['semanas']!==null): ?><article><span>EG por FUM <?= $eOb['fecha_fin']?'a la finalización':'hoy' ?></span><strong><?= $datosObstetricia['calculos']['semanas'] ?> sem + <?= $datosObstetricia['calculos']['dias'] ?> días</strong></article><?php endif; ?>
</div>
<?php foreach(['motivo_riesgo'=>'Motivo del riesgo','observaciones'=>'Observaciones'] as $k=>$label): ?><?php if($eOb[$k]): ?><p><strong><?= $label ?></strong> <?= nl2br($escOb($eOb[$k])) ?></p><?php endif; ?><?php endforeach; ?>
<nav class="clinic-finance-nav"><a href="<?= $baseOb ?>&amp;action=editar&amp;tipo=embarazo&amp;embarazo=<?= $id ?>">Editar embarazo</a><a href="<?= $baseOb ?>&amp;action=nuevo&amp;tipo=control&amp;embarazo=<?= $id ?>">Nuevo control prenatal</a><a href="<?= $baseOb ?>&amp;action=nuevo&amp;tipo=eco&amp;embarazo=<?= $id ?>">Nueva eco obstétrica</a><a href="<?= $baseOb ?>&amp;action=constancia&amp;embarazo=<?= $id ?>">Constancia de embarazo</a></nav>
</section>
<h2>Línea de tiempo</h2>
<?php if (!$datosObstetricia['eventos']): ?><p>Sin controles ni estudios vinculados.</p><?php endif; ?>
<?php foreach($datosObstetricia['eventos'] as $evento): ?>
<?php $rOb=$evento['datos'];$tOb=$evento['tipo'];$registroOb=$rOb[$tOb==='control'?'id_control':'id_dato']; ?>
<article class="clinic-finance-lines"><h3><?= $tOb==='control'?'Control prenatal':'Estudio obstétrico' ?> · <?= $escOb(substr($evento['fecha'],0,16)) ?></h3>
<dl class="clinic-obstetric-fields">
<?php foreach(EmbarazoClinica::campos($tOb) as $campo=>[$label]): ?><?php if(isset($rOb[$campo]) && $rOb[$campo]!==''): ?><div><dt><?= $escOb(preg_replace('/ \(vacío para.*$/','',$label)) ?></dt><dd><?= nl2br($escOb($rOb[$campo])) ?></dd></div><?php endif; ?><?php endforeach; ?>
<?php if($tOb==='control'): ?><?php foreach(['imc'=>'IMC materno','ganancia'=>'Ganancia de peso (kg)'] as $campo=>$label): ?><?php if($evento['calculos'][$campo]!==null): ?><div><dt><?= $label ?></dt><dd><?= $escOb($evento['calculos'][$campo]) ?></dd></div><?php endif; ?><?php endforeach; ?><?php endif; ?>
</dl>
<nav class="clinic-finance-nav"><a href="<?= $baseOb ?>&amp;action=editar&amp;tipo=<?= $tOb ?>&amp;embarazo=<?= $id ?>&amp;id=<?= $registroOb ?>">Editar registro</a><?php if($tOb==='eco'): ?><a href="<?= $baseOb ?>&amp;action=informe&amp;embarazo=<?= $id ?>&amp;id=<?= $registroOb ?>" target="_blank" rel="noopener">Ver informe PDF</a><a href="index.php?url=imagenes&amp;crear=1">Agregar imágenes al estudio</a><?php endif; ?></nav>
<?php if($tOb==='eco'): ?><form method="post" action="<?= $baseOb ?>&amp;action=emitir&amp;tipo=eco&amp;embarazo=<?= $id ?>&amp;id=<?= $registroOb ?>"><input type="hidden" name="csrf_obstetricia" value="<?= $escOb($csrfObstetricia) ?>"><button type="submit" class="clinic-dialog-secondary">Emitir informe revisado</button></form><?php endif; ?>
</article>
<?php endforeach; ?>
<h2>Constancias</h2>
<?php foreach($datosObstetricia['documentos'] as $dOb): ?><article class="clinic-finance-lines"><p>Constancia #<?= (int)$dOb['id_documento'] ?> · <?= $nombreOb($dOb['estado']) ?></p><a class="clinic-obstetric-document-link" href="<?= $baseOb ?>&amp;action=pdf&amp;embarazo=<?= $id ?>&amp;id=<?= (int)$dOb['id_documento'] ?>" target="_blank" rel="noopener">Abrir PDF</a><?php if($dOb['estado']==='borrador'): ?><form method="post" action="<?= $baseOb ?>&amp;action=emitir&amp;tipo=constancia&amp;embarazo=<?= $id ?>&amp;id=<?= (int)$dOb['id_documento'] ?>"><input type="hidden" name="csrf_obstetricia" value="<?= $escOb($csrfObstetricia) ?>"><button class="clinic-obstetric-issue-button" type="submit">Emitir constancia revisada</button></form><?php endif; ?></article><?php endforeach; ?>
<?php else: ?>
<div class="clinic-table-scroll"><table class="clinic-data-table"><thead><tr><th>Paciente</th><th>Inicio</th><th>FUM</th><th>FPP</th><th>Desenlace</th><th>Riesgo</th><th>Registro</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($listaEmbarazos??[] as $e): ?><tr><th scope="row"><?= $escOb($e['paciente']) ?></th><td><?= $escOb($e['fecha_inicio_control']) ?></td><td><?= $escOb($e['fum']) ?></td><td><?= $escOb($e['fpp']) ?></td><td><?= $nombreOb($e['tipo_fin']) ?></td><td><?= $escOb($e['riesgo']) ?></td><td><?= $e['activo']?'Activo':'Archivado' ?></td><td><a class="clinic-obstetric-followup-link" href="<?= $baseOb ?>&amp;embarazo=<?= (int)$e['id_embarazo'] ?>">Ver seguimiento</a></td></tr><?php endforeach; ?>
<?php if(empty($listaEmbarazos)): ?><tr><td colspan="8">Sin embarazos registrados.</td></tr><?php endif; ?></tbody></table></div>
<?php endif; ?>
