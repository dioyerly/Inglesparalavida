<?php
require __DIR__ . '/_auth.php'; require_admin();
$st = (string)($_GET['s'] ?? '');
$list = rows('SELECT o.*, u.email, u.name FROM orders o JOIN users u ON u.id=o.user_id' . ($st !== '' ? ' WHERE o.status=?' : '') . ' ORDER BY o.id DESC LIMIT 300', $st !== '' ? [$st] : []);
admin_head('Pagos', 'payments'); ?>
<div class="nav" style="border:0;margin:0 0 8px"><?php foreach (['' => 'Todos', 'paid' => 'Pagados', 'pending' => 'Pendientes', 'failed' => 'Fallidos', 'cancelled' => 'Cancelados', 'gift' => 'Regalos'] as $k => $l): ?><a class="<?= $st === (string)$k ? 'on' : '' ?>" href="?s=<?= e($k) ?>"><?= e($l) ?></a><?php endforeach; ?></div>
<div class="card" style="overflow-x:auto"><table><tr><th>#</th><th>Usuario</th><th>Medio</th><th>Monto</th><th>Estado</th><th>Creado</th><th>Pagado</th><th>Ref.</th></tr>
<?php foreach ($list as $o): ?><tr><td><?= (int)$o['id'] ?></td><td><a href="user.php?id=<?= (int)$o['user_id'] ?>"><?= e($o['email']) ?></a></td><td><?= e($o['provider']) ?></td><td><?= e($o['currency']) ?> <?= e($o['amount']) ?></td>
<td><span class="pill <?= in_array($o['status'], ['paid','gift']) ? 'ok' : ($o['status'] === 'pending' ? 'warn' : 'no') ?>"><?= e($o['status']) ?></span></td><td><?= e(date('d/m/Y H:i', (int)$o['created'])) ?></td><td><?= $o['paid_at'] ? e(date('d/m/Y H:i', (int)$o['paid_at'])) : '—' ?></td><td><?= e($o['provider_ref']) ?></td></tr><?php endforeach; if (!$list) echo '<tr><td colspan="8" class="mut">Sin pagos.</td></tr>'; ?></table></div>
<?php admin_foot();
