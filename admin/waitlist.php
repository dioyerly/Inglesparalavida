<?php
require __DIR__ . '/_auth.php'; require_admin();
require_once dirname(__DIR__) . '/lib/schema.php'; ensure_schema();
require_once dirname(__DIR__) . '/lib/admin_stats.php';
if (($_GET['csv'] ?? '') === '1') {
    header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="lista-de-espera.csv"');
    $o = fopen('php://output', 'w'); fputcsv($o, ['email', 'fecha']);
    foreach (rows('SELECT email, created FROM waitlist ORDER BY id') as $r) fputcsv($o, [$r['email'], date('Y-m-d H:i', (int)$r['created'])]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'del') { q('DELETE FROM waitlist WHERE id=?', [$id]); flash('Email eliminado.'); }
    redirect(base_url() . '/admin/waitlist.php');
}
$list = rows('SELECT * FROM waitlist ORDER BY id DESC LIMIT 1000');
admin_head('Lista de espera', 'waitlist'); ?><?php $D = last_days(30); $em = array_fill_keys($D, 0); foreach ($list as $r) { $k = date('Y-m-d', (int)$r['created']); if (isset($em[$k])) $em[$k]++; } ?>
<h1>Lista de espera</h1><p class="mut">Personas que dejaron su email en la landing para que les avises cuando la app esté disponible. Total: <b><?= count($list) ?></b> · <a href="<?= e(base_url()) ?>/admin/waitlist.php?csv=1">Descargar CSV</a></p>
<div class="grid"><div class="kpi gold"><b><?= count($list) ?></b><small>personas esperando el lanzamiento</small></div><div class="kpi"><b><?= array_sum(array_slice($em, -7)) ?></b><small>se sumaron esta semana</small></div><div class="kpi"><b><?= $em[date('Y-m-d')] ?></b><small>hoy</small></div></div>
<div class="card"><h3>Emails nuevos por día <small>últimos 30 días</small></h3><?= svg_bars(array_values($em), array_map(fn($d) => date('d/m', strtotime($d)), $D), '#F4C15A') ?></div>
<div class="card" style="overflow-x:auto"><table><tr><th>Fecha</th><th>Email</th><th></th></tr>
<?php foreach ($list as $r): ?><tr><td><?= e(date('d/m/Y H:i', (int)$r['created'])) ?></td><td><?= e($r['email']) ?></td>
<td><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn sm red" name="action" value="del">Eliminar</button></form></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="3" class="mut">Todavía nadie dejó su email.</td></tr><?php endif; ?></table></div>
<?php admin_foot();
