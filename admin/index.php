<?php
require __DIR__ . '/_auth.php'; require_admin();
$now = time();
$tot = (int)row('SELECT COUNT(*) c FROM users')['c'];
$act = (int)row('SELECT COUNT(*) c FROM users WHERE access_until>?', [$now])['c'];
$exp = (int)row('SELECT COUNT(*) c FROM users WHERE access_until>0 AND access_until<=?', [$now])['c'];
$soon = (int)row('SELECT COUNT(*) c FROM users WHERE access_until>? AND access_until<=?', [$now, $now + 14 * 86400])['c'];
$rev = rows("SELECT currency, SUM(amount) s, COUNT(*) n FROM orders WHERE status='paid' GROUP BY currency");
$last = rows("SELECT o.*, u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 8");
admin_head('Resumen', 'index'); ?>
<div class="grid"><div class="kpi"><b><?= $tot ?></b><small>usuarios</small></div><div class="kpi"><b><?= $act ?></b><small>con acceso activo</small></div>
<div class="kpi"><b><?= $soon ?></b><small>vencen en 14 días</small></div><div class="kpi"><b><?= $exp ?></b><small>suspendidos (vencidos)</small></div>
<?php foreach ($rev as $r): ?><div class="kpi"><b><?= e($r['currency']) ?> <?= e(number_format((float)$r['s'], 2, ',', '.')) ?></b><small><?= (int)$r['n'] ?> pagos</small></div><?php endforeach; ?></div>
<h2>Últimos pedidos</h2><div class="card"><table><tr><th>#</th><th>Usuario</th><th>Medio</th><th>Monto</th><th>Estado</th><th>Fecha</th></tr>
<?php foreach ($last as $o): ?><tr><td><?= (int)$o['id'] ?></td><td><?= e($o['email']) ?></td><td><?= e($o['provider']) ?></td><td><?= e($o['currency']) ?> <?= e($o['amount']) ?></td>
<td><span class="pill <?= $o['status'] === 'paid' ? 'ok' : ($o['status'] === 'pending' ? 'warn' : 'no') ?>"><?= e($o['status']) ?></span></td><td><?= e(date('d/m/Y H:i', (int)$o['created'])) ?></td></tr><?php endforeach; ?></table></div>
<?php admin_foot();
