<?php
/* Pantalla de acceso suspendido o sin activar. El progreso queda guardado. */
$ps = progress_summary($u['progress_json']);
$fin = $ps['final'];
$deadline = strtotime(setting('a2_deadline', '2027-04-01') . ' 23:59:59');
$finishedInTime = $fin && !empty($fin['date']) && strtotime($fin['date'] . ' 12:00') <= $deadline;
page_head('Acceso');
?>
<div class="wrap"><div class="logo"><b>Inglés</b> para la vida</div>
<?php if (access_state($u) === 'none'): ?>
<h1>Activa tu acceso</h1><p class="mut">Hola, <?= e($u['name']) ?>. Tu cuenta está lista; falta el pago para empezar.</p>
<a class="btn" href="<?= e(base_url()) ?>/renew.php">Activar mi acceso</a>
<?php else: ?>
<h1>Tu acceso está suspendido</h1>
<p class="mut">Hola, <?= e($u['name']) ?>. Tu acceso terminó el <?= e(fmt_date((int)$u['access_until'])) ?>. <b>Tu progreso está guardado</b> y sigue esperándote.</p>
<div class="card"><div class="grid">
<div class="kpi"><b><?= (int)$ps['units'] ?> / 15</b><small>unidades aprobadas</small></div>
<div class="kpi"><b><?= (int)$ps['lessons'] ?></b><small>lecciones hechas</small></div>
<div class="kpi"><b><?= (int)$ps['xp'] ?></b><small>XP</small></div>
<div class="kpi"><b><?= e(fmt_secs((int)$ps['secs'])) ?></b><small>de práctica</small></div></div></div>
<?php if ($fin): ?>
<div class="card"><b>¡Terminaste el A1!</b> (examen final <?= (int)$fin['pct'] ?>%).
<?php if (setting('a2_enabled') === '1' && setting('a2_url') !== ''): ?>
  <p class="mut" style="margin-top:6px">Ya puedes seguir con el nivel A2.<?php if ($finishedInTime && setting('a2_promo_code') !== ''): ?> Tu código de descuento: <b><?= e(setting('a2_promo_code')) ?></b><?php endif; ?></p>
  <a class="btn sun" href="<?= e(setting('a2_url')) ?>" target="_blank" rel="noopener">Comprar el A2</a>
<?php else: ?><p class="mut" style="margin-top:6px">El nivel A2 estará disponible pronto. <?php if ($finishedInTime): ?>Como terminaste a tiempo, conservas tu descuento.<?php endif; ?></p><?php endif; ?></div>
<?php endif; ?>
<a class="btn" href="<?= e(base_url()) ?>/renew.php">Renovar <?= e(setting('access_months', '4')) ?> meses y seguir donde lo dejé</a>
<?php endif; ?>
<p style="margin-top:18px"><a href="<?= e(base_url()) ?>/logout.php">Salir</a><?php if (setting('support_email') !== ''): ?> · <a href="mailto:<?= e(setting('support_email')) ?>">Soporte</a><?php endif; ?></p></div>
<?php page_foot();
