<?php
require __DIR__ . '/_auth.php'; require_admin();
require_once dirname(__DIR__) . '/lib/schema.php'; ensure_schema();
require_once dirname(__DIR__) . '/lib/admin_stats.php';
$n = (int)($_GET['d'] ?? 30); if (!in_array($n, [7, 30, 90], true)) $n = 30;
$D = last_days($n); $from = $D[0]; $fromTs = strtotime($from);
$vis = array_fill_keys($D, 0); foreach (rows("SELECT day, COUNT(DISTINCT vid) c FROM hits WHERE ev='view' AND day>=? GROUP BY day", [$from]) as $r) if (isset($vis[$r['day']])) $vis[$r['day']] = (int)$r['c'];
$em = array_fill_keys($D, 0); foreach (rows('SELECT created FROM waitlist WHERE created>=?', [$fromTs]) as $r) { $k = date('Y-m-d', (int)$r['created']); if (isset($em[$k])) $em[$k]++; }
$views = (int)(row("SELECT COUNT(*) c FROM hits WHERE ev='view' AND day>=?", [$from])['c'] ?? 0);
$uniq = (int)(row("SELECT COUNT(DISTINCT vid) c FROM hits WHERE ev='view' AND day>=?", [$from])['c'] ?? 0);
$evc = fn($e) => (int)(row('SELECT COUNT(DISTINCT vid) c FROM hits WHERE ev=? AND day>=?', [$e, $from])['c'] ?? 0);
$notify = $evc('notify') + $evc('buy'); $lazzy = $evc('lazzy'); $logins = $evc('login');
$emails = array_sum($em);
$pct = fn($a, $b) => $b ? round($a / $b * 100, 1) . '%' : '—';
$src = rows("SELECT src, COUNT(DISTINCT vid) c FROM hits WHERE ev='view' AND day>=? GROUP BY src ORDER BY c DESC LIMIT 10", [$from]);
$srcColors = ['TikTok' => '#0d1b3d', 'Instagram' => '#ff3b57', 'Facebook' => '#23408F', 'WhatsApp' => '#1F9E7A', 'Google' => '#F4C15A', 'directo' => '#8a93ad'];
$dev = row("SELECT SUM(mobile) m, COUNT(*) t FROM (SELECT vid, MAX(mobile) mobile FROM hits WHERE ev='view' AND day>=? GROUP BY vid) x", [$from]);
$mob = (int)($dev['m'] ?? 0); $tot = (int)($dev['t'] ?? 0);
$refs = rows("SELECT ref, COUNT(DISTINCT vid) c FROM hits WHERE ev='view' AND ref<>'' AND day>=? GROUP BY ref ORDER BY c DESC LIMIT 8", [$from]);
$ret = (int)(row("SELECT COUNT(*) c FROM (SELECT vid FROM hits WHERE ev='view' AND day>=? GROUP BY vid HAVING COUNT(DISTINCT day)>1) x", [$from])['c'] ?? 0);
$hours = array_fill(0, 24, 0); foreach (rows("SELECT ts FROM hits WHERE ev='view' AND day>=?", [$from]) as $r) $hours[(int)date('G', (int)$r['ts'])]++;
$lbl = fn($d) => date('d/m', strtotime($d));
admin_head('La página', 'web'); ?>
<h1>La página 🌐</h1><p class="mut">Visitas a la landing (inglesparalavida.estrategia.site). Se cuentan de forma anónima, sin cookies, y sin contar robots.</p>
<div class="chips"><?php foreach ([7 => '7 días', 30 => '30 días', 90 => '90 días'] as $k => $l): ?><a class="<?= $n === $k ? 'on' : '' ?>" href="web.php?d=<?= $k ?>"><?= $l ?></a><?php endforeach; ?></div>
<div class="grid" style="margin-top:10px">
  <div class="kpi hero"><b><?= $uniq ?></b><small>visitantes únicos</small></div>
  <div class="kpi"><b><?= $views ?></b><small>visitas en total</small></div>
  <div class="kpi"><b><?= $ret ?></b><small>volvieron más de un día</small></div>
  <div class="kpi gold"><b><?= $emails ?></b><small>dejaron su email · <?= $pct($emails, $uniq) ?> de conversión</small></div>
  <div class="kpi"><b><?= $tot ? round($mob / $tot * 100) : 0 ?>%</b><small>desde el celular</small></div>
</div>
<div class="card"><h3>Visitantes y emails por día</h3><?= svg_bars(array_values($vis), array_map($lbl, $D), '#0A1A3F', 190, array_values($em), '#F4C15A') ?>
<div class="legend"><span><i style="background:#0A1A3F"></i>Visitantes únicos</span><span><i style="background:#F4C15A"></i>Emails nuevos</span></div></div>
<div class="card"><h3>Del visitante al email <small>personas únicas en el período</small></h3>
<div class="funnel"><div><b><?= $uniq ?></b><small>entraron</small></div><div><b><?= $lazzy ?></b><small>tocaron "Conoce a Lazzy"</small><em><?= $pct($lazzy, $uniq) ?></em></div><div><b><?= $notify ?></b><small>tocaron "Comprar"</small><em><?= $pct($notify, $uniq) ?></em></div><div><b><?= $emails ?></b><small>dejaron su email</small><em><?= $pct($emails, $uniq) ?></em></div></div>
<p class="mut" style="font-size:13px;margin:10px 0 0">Además, <?= $logins ?> persona<?= $logins === 1 ? '' : 's' ?> tocaron "Ya tengo cuenta".</p></div>
<div class="cols">
  <div class="card"><h3>¿De dónde vienen?</h3><?= $src ? hbars(array_map(fn($r) => [e($r['src']), (int)$r['c'], $srcColors[$r['src']] ?? '#D2102E'], $src), max(1, $uniq)) : '<div class="empty">Todavía no hay visitas registradas.</div>' ?>
  <p class="mut" style="font-size:13px;margin:10px 0 0">Tip: en tus links de TikTok o Instagram agrega <b>?utm_source=tiktok</b> (o instagram) al final para que se cuenten siempre bien.</p></div>
  <div class="card"><h3>¿A qué hora entran?</h3><?= svg_bars($hours, array_map(fn($h) => $h . 'h', range(0, 23)), '#D2102E', 170) ?>
  <?php if ($refs): ?><h3 style="margin-top:14px">Sitios que te mandan visitas</h3><?= hbars(array_map(fn($r) => [e($r['ref']), (int)$r['c'], '#23408F'], $refs)) ?><?php endif; ?></div>
</div>
<?php admin_foot();
