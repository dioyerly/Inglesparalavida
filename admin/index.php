<?php
require __DIR__ . '/_auth.php'; require_admin();
require_once dirname(__DIR__) . '/lib/schema.php'; ensure_schema();
require_once dirname(__DIR__) . '/lib/admin_stats.php';
$now = time();
$S = active_students();
$segc = array_fill_keys(array_keys(SEGMENTS), 0); foreach ($S as $a) $segc[$a['seg']]++;
$nAct = count($S); $today = date('Y-m-d');
$studToday = count(array_filter($S, fn($a) => $a['last'] === $today));
$wau = count(array_filter($S, fn($a) => $a['w7'] > 0));
$risk = $segc['riesgo'] + $segc['abandonando'];
$soon = array_values(array_filter($S, fn($a) => $a['left'] <= 14)); usort($soon, fn($x, $y) => $x['left'] <=> $y['left']);
$tot = (int)row('SELECT COUNT(*) c FROM users')['c'];
$exp = (int)row('SELECT COUNT(*) c FROM users WHERE access_until>0 AND access_until<=?', [$now])['c'];
// actividad por día (alumnos que estudiaron)
$D = last_days(30); $act = array_fill_keys($D, 0);
foreach ($S as $a) foreach ($a['days'] as $k => $v) if (isset($act[$k]) && (float)$v > 0) $act[$k]++;
// web
$from = $D[0];
$vis = array_fill_keys($D, 0); foreach (rows("SELECT day, COUNT(DISTINCT vid) n FROM hits WHERE ev='view' AND day>=? GROUP BY day", [$from]) as $r) if (isset($vis[$r['day']])) $vis[$r['day']] = (int)$r['n'];
$em = array_fill_keys($D, 0); foreach (rows('SELECT created FROM waitlist WHERE created>=?', [strtotime($from)]) as $r) { $k = date('Y-m-d', (int)$r['created']); if (isset($em[$k])) $em[$k]++; }
$v7 = (int)(row("SELECT COUNT(DISTINCT vid) n FROM hits WHERE ev='view' AND ts>?", [$now - 7 * 86400])['n'] ?? 0);
$wl = (int)row('SELECT COUNT(*) c FROM waitlist')['c'];
$wl7 = (int)row('SELECT COUNT(*) c FROM waitlist WHERE created>?', [$now - 7 * 86400])['c'];
// embudo por unidad
$unitPass = array_fill(1, 15, 0); foreach ($S as $a) for ($i = 1; $i <= $a['units']; $i++) $unitPass[$i]++;
$toWrite = array_values(array_filter($S, fn($a) => in_array($a['seg'], ['riesgo', 'abandonando', 'sin_empezar'], true)));
usort($toWrite, fn($x, $y) => ($x['since'] ?? 999) <=> ($y['since'] ?? 999));
$rev = rows("SELECT currency, SUM(amount) s, COUNT(*) n FROM orders WHERE status='paid' GROUP BY currency");
$lbl = fn($d) => date('d/m', strtotime($d));
admin_head('Resumen', 'index'); ?>
<h1>¡Hola! 👋</h1><p class="mut">Así va <b>Inglés para la vida</b> hoy, <?= e(fmt_date($now)) ?>.</p>
<div class="grid" style="margin-top:14px">
  <div class="kpi hero"><b><?= $nAct ?></b><small>alumnos con acceso activo</small></div>
  <div class="kpi"><b><?= $studToday ?></b><small>estudiaron hoy</small></div>
  <div class="kpi"><b><?= $wau ?></b><small>estudiaron esta semana<?= $nAct ? ' · ' . round($wau / $nAct * 100) . '%' : '' ?></small></div>
  <div class="kpi red"><b><?= $risk ?></b><small>en riesgo o abandonando</small><a class="cover" href="estrategias.php"></a></div>
  <div class="kpi gold"><b><?= $wl ?></b><small>en la lista de espera<?= $wl7 ? " · +$wl7 esta semana" : '' ?></small><a class="cover" href="waitlist.php"></a></div>
  <div class="kpi"><b><?= $v7 ?></b><small>visitantes de la página (7 días)</small><a class="cover" href="web.php"></a></div>
</div>
<div class="cols" style="margin-top:6px">
  <div class="card"><h3>Alumnos que estudiaron cada día <small>últimos 30 días</small></h3><?= svg_bars(array_values($act), array_map($lbl, $D), '#D2102E') ?></div>
  <div class="card"><h3>¿Cómo están tus alumnos? <small>toca para ver la lista</small></h3>
  <?= hbars(array_map(fn($k) => [SEGMENTS[$k][1] . ' ' . SEGMENTS[$k][0], $segc[$k], SEGMENTS[$k][2], 'users.php?seg=' . $k], array_keys(SEGMENTS)), max(1, $nAct)) ?>
  <p class="mut" style="font-size:13px;margin:12px 0 0">Constantes: 3+ días en la semana · En riesgo: 4–7 días sin estudiar · Abandonando: 8–20 · Inactivos: más de 20.</p></div>
</div>
<div class="cols">
  <div class="card"><h3>La página: visitantes y emails <small>últimos 30 días</small></h3><?= svg_bars(array_values($vis), array_map($lbl, $D), '#0A1A3F', 170, array_values($em), '#F4C15A') ?>
  <div class="legend"><span><i style="background:#0A1A3F"></i>Visitantes únicos</span><span><i style="background:#F4C15A"></i>Emails en la lista de espera</span></div></div>
  <div class="card"><h3>¿Hasta qué unidad llegan? <small>alumnos que aprobaron cada unidad</small></h3><?= svg_bars(array_values($unitPass), array_map(fn($i) => 'U' . $i, range(1, 15)), '#1F9E7A', 170) ?>
  <p class="mut" style="font-size:13px;margin:6px 0 0">Si una barra cae mucho respecto a la anterior, esa unidad es donde más se traban.</p></div>
</div>
<div class="cols">
  <div class="card"><h3>📌 Para escribirles hoy <a class="btn sm" href="estrategias.php">Ver estrategias</a></h3>
  <?php if (!$toWrite): ?><div class="empty">Nadie en riesgo. ¡Todo en orden! 🎉</div><?php else: ?>
  <div class="table-wrap"><table><tr><th>Alumno</th><th>Estado</th><th>Última vez</th><th>Unidad</th></tr>
  <?php foreach (array_slice($toWrite, 0, 8) as $a): ?><tr><td><a href="user.php?id=<?= $a['id'] ?>"><b><?= e($a['name']) ?></b></a><br><span class="mut"><?= e($a['email']) ?></span></td><td><?= seg_pill($a['seg']) ?></td><td><?= e(days_ago_str($a['last'])) ?></td><td><?= $a['unit_now'] ?></td></tr><?php endforeach; ?>
  </table></div><?php endif; ?></div>
  <div class="card"><h3>⏳ Vencen en 14 días</h3>
  <?php if (!$soon): ?><div class="empty">Ningún acceso vence pronto.</div><?php else: ?><div class="table-wrap"><table><tr><th>Alumno</th><th>Vence</th><th>Avance</th></tr>
  <?php foreach (array_slice($soon, 0, 8) as $a): ?><tr><td><a href="user.php?id=<?= $a['id'] ?>"><b><?= e($a['name']) ?></b></a></td><td><?= $a['left'] ?> días</td><td><?= $a['units'] ?>/15</td></tr><?php endforeach; ?></table></div><?php endif; ?></div>
</div>
<h2>Cuentas y pagos</h2>
<div class="grid"><div class="kpi"><b><?= $tot ?></b><small>cuentas en total</small></div><div class="kpi"><b><?= $exp ?></b><small>suspendidas (vencidas)</small></div>
<?php foreach ($rev as $r): ?><div class="kpi"><b><?= e($r['currency']) ?> <?= e(number_format((float)$r['s'], 0, ',', '.')) ?></b><small><?= (int)$r['n'] ?> pagos</small></div><?php endforeach; ?></div>
<?php admin_foot();
