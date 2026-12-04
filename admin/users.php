<?php
require __DIR__ . '/_auth.php'; require_admin();
$qs = trim((string)($_GET['q'] ?? '')); $now = time();
$list = $qs !== '' ? rows('SELECT * FROM users WHERE email LIKE ? OR name LIKE ? ORDER BY id DESC LIMIT 200', ["%$qs%", "%$qs%"]) : rows('SELECT * FROM users ORDER BY id DESC LIMIT 200');
admin_head('Usuarios', 'users'); ?>
<form method="get" class="card" style="display:flex;gap:8px"><input type="text" name="q" value="<?= e($qs) ?>" placeholder="Buscar por nombre o email"><button class="btn sm sky">Buscar</button></form>
<div class="card" style="overflow-x:auto"><table><tr><th>Usuario</th><th>Estado</th><th>Vence</th><th>Avance</th><th></th></tr>
<?php foreach ($list as $u): $st = access_state($u); $ps = progress_summary($u['progress_json']); ?>
<tr><td><b><?= e($u['name']) ?></b><br><span class="mut"><?= e($u['email']) ?></span></td>
<td><span class="pill <?= $st === 'active' ? 'ok' : ($st === 'expired' ? 'no' : 'warn') ?>"><?= $st === 'active' ? 'activo' : ($st === 'expired' ? 'suspendido' : 'sin pagar') ?></span></td>
<td><?= $u['access_until'] ? e(date('d/m/Y', (int)$u['access_until'])) : '—' ?></td><td><?= (int)$ps['units'] ?>/15 · <?= (int)$ps['xp'] ?> XP</td>
<td><a class="btn sm ghost" href="user.php?id=<?= (int)$u['id'] ?>">Ver</a></td></tr><?php endforeach; if (!$list) echo '<tr><td colspan="5" class="mut">Sin resultados.</td></tr>'; ?></table></div>
<?php admin_foot();
