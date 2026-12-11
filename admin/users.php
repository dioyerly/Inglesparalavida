<?php
require __DIR__ . '/_auth.php'; require_admin();
require_once dirname(__DIR__) . '/lib/admin_stats.php';
$qs = trim((string)($_GET['q'] ?? '')); $seg = (string)($_GET['seg'] ?? ''); $sort = (string)($_GET['sort'] ?? 'last');
if ($seg === 'vencidos') {
    $L = [];
    foreach (rows('SELECT * FROM users WHERE access_until<=? ORDER BY access_until DESC LIMIT 500', [time()]) as $u) { $a = user_activity($u); $a += ['id' => (int)$u['id'], 'email' => $u['email'], 'until' => (int)$u['access_until'], 'left' => 0, 'created' => (int)$u['created']]; $a['seg'] = $a['seg']; $a['expired'] = true; $L[] = $a; }
} else $L = active_students();
$all = $seg === 'vencidos' ? active_students() : $L;
$cnt = array_fill_keys(array_keys(SEGMENTS), 0); foreach ($all as $a) $cnt[$a['seg']]++;
$nExp = (int)row('SELECT COUNT(*) c FROM users WHERE access_until<=?', [time()])['c'];
if ($seg !== '' && $seg !== 'vencidos') $L = array_values(array_filter($L, fn($a) => $a['seg'] === $seg));
if ($qs !== '') $L = array_values(array_filter($L, fn($a) => stripos($a['email'] . ' ' . $a['name'], $qs) !== false));
$sorts = ['last' => fn($x, $y) => strcmp((string)$y['last'], (string)$x['last']), 'units' => fn($x, $y) => $y['units'] <=> $x['units'], 'w30' => fn($x, $y) => $y['w30'] <=> $x['w30'], 'left' => fn($x, $y) => $x['left'] <=> $y['left'], 'new' => fn($x, $y) => $y['created'] <=> $x['created']];
usort($L, $sorts[$sort] ?? $sorts['last']);
if (($_GET['csv'] ?? '') === '1') {
    header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="alumnos' . ($seg ? '-' . $seg : '') . '.csv"');
    $o = fopen('php://output', 'w'); fputcsv($o, ['nombre', 'email', 'segmento', 'ultima_vez', 'dias_sin_estudiar', 'dias_estudiados_30', 'racha', 'unidades', 'unidad_actual', 'millas', 'minutos', 'vence']);
    foreach ($L as $a) fputcsv($o, [$a['name'], $a['email'], SEGMENTS[$a['seg']][0] ?? $a['seg'], $a['last'] ?? '', $a['since'] ?? '', $a['w30'], $a['streak'], $a['units'], $a['unit_now'], $a['xp'], round($a['secs'] / 60), $a['until'] ? date('Y-m-d', $a['until']) : '']);
    exit;
}
$link = fn(array $p) => 'users.php?' . http_build_query(array_filter(array_merge(['q' => $qs, 'seg' => $seg, 'sort' => $sort], $p), fn($v) => $v !== ''));
admin_head('Alumnos', 'users'); ?>
<h1>Alumnos</h1><p class="mut">Progreso y actividad de cada cuenta activa. La actividad sale de los días en que sumaron millas en la app.</p>
<div class="chips"><a class="<?= $seg === '' ? 'on' : '' ?>" href="<?= e($link(['seg' => ''])) ?>">Todos <b><?= count($all) ?></b></a>
<?php foreach (SEGMENTS as $k => $s): ?><a class="<?= $seg === $k ? 'on' : '' ?>" href="<?= e($link(['seg' => $k])) ?>"><?= $s[1] ?> <?= e($s[0]) ?> <b><?= $cnt[$k] ?></b></a><?php endforeach; ?>
<a class="<?= $seg === 'vencidos' ? 'on' : '' ?>" href="<?= e($link(['seg' => 'vencidos'])) ?>">⛔ Vencidos <b><?= $nExp ?></b></a></div>
<form method="get" class="card row"><input type="hidden" name="seg" value="<?= e($seg) ?>"><input type="text" name="q" value="<?= e($qs) ?>" placeholder="Buscar por nombre o email" style="flex:1;min-width:180px">
<select name="sort" style="width:auto"><?php foreach (['last' => 'Última actividad', 'w30' => 'Más constantes', 'units' => 'Más avanzados', 'left' => 'Vencen antes', 'new' => 'Más nuevos'] as $k => $l): ?><option value="<?= $k ?>" <?= $sort === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select>
<button class="btn sm sky">Filtrar</button><a class="btn sm ghost" href="<?= e($link(['csv' => '1'])) ?>">⬇ CSV</a></form>
<div class="card table-wrap"><table><tr><th>Alumno</th><th>Estado</th><th>Última vez</th><th>Últimos 30 días</th><th>Avance</th><th>Millas</th><th>Vence</th></tr>
<?php foreach ($L as $a): ?><tr>
<td><a href="user.php?id=<?= $a['id'] ?>"><b><?= e($a['name'] ?: '—') ?></b></a><br><span class="mut"><?= e($a['email']) ?></span></td>
<td><?= empty($a['expired']) ? seg_pill($a['seg']) : '<span class="pill no">vencido</span>' ?></td>
<td><?= e(days_ago_str($a['last'])) ?><?= $a['streak'] > 1 ? '<br><span class="mut">🔥 ' . $a['streak'] . ' seguidos</span>' : '' ?></td>
<td class="mini"><?= heat($a['days'], 30) ?><span class="mut" style="font-size:12px"><?= $a['w30'] ?> días</span></td>
<td><div class="prog"><span><i style="width:<?= round($a['units'] / 15 * 100) ?>%"></i></span><small><?= $a['units'] ?>/15</small></div><span class="mut" style="font-size:12px">en unidad <?= $a['unit_now'] ?> · <?= $a['lessons'] ?> lecciones</span></td>
<td><b><?= $a['xp'] ?></b><br><span class="mut" style="font-size:12px"><?= e(fmt_secs($a['secs'])) ?></span></td>
<td><?= $a['until'] ? e(date('d/m/Y', $a['until'])) : '—' ?><?= empty($a['expired']) && $a['left'] <= 14 ? '<br><span class="pill warn">' . $a['left'] . ' días</span>' : '' ?></td></tr>
<?php endforeach; if (!$L): ?><tr><td colspan="7" class="empty">No hay alumnos en este grupo.</td></tr><?php endif; ?></table></div>
<?php admin_foot();
