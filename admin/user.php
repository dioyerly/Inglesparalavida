<?php
require __DIR__ . '/_auth.php'; require_admin();
require_once dirname(__DIR__) . '/lib/admin_stats.php';
$id = (int)($_GET['id'] ?? 0); $u = row('SELECT * FROM users WHERE id=?', [$id]); if (!$u) redirect(base_url() . '/admin/users.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $a = (string)($_POST['action'] ?? ''); $cur = (int)$u['access_until'];
    if ($a === 'days') { $d = max(-3650, min(3650, (int)($_POST['days'] ?? 0))); q('UPDATE users SET access_until=? WHERE id=?', [max(time(), $cur) + $d * 86400, $id]); flash("Se sumaron $d días."); }
    elseif ($a === 'months') { q('UPDATE users SET access_until=? WHERE id=?', [add_months(max(time(), $cur), (int)setting('access_months', '4')), $id]); flash('Acceso extendido.'); }
    elseif ($a === 'date') { $t = strtotime((string)($_POST['date'] ?? '') . ' 23:59:59'); if ($t) { q('UPDATE users SET access_until=? WHERE id=?', [$t, $id]); flash('Fecha actualizada.'); } else flash('Fecha inválida.', 'err'); }
    elseif ($a === 'suspend') { q('UPDATE users SET access_until=? WHERE id=?', [time() - 1, $id]); flash('Usuario suspendido. Su progreso se conserva.'); }
    elseif ($a === 'reset') {
        $tok = bin2hex(random_bytes(24)); q('DELETE FROM resets WHERE user_id=?', [$id]);
        q('INSERT INTO resets (user_id, token_hash, expires) VALUES (?,?,?)', [$id, hash('sha256', $tok), time() + 86400]);
        $link = base_url() . '/reset.php?t=' . $tok; send_mail($u['email'], 'Restablecer tu contraseña', "Crea una contraseña nueva aquí (vale 24 horas):\n$link");
        flash('Enlace enviado por email. También puedes copiarlo: ' . $link);
    }
    elseif ($a === 'wipe') { q('UPDATE users SET progress_json=NULL, progress_updated=0 WHERE id=?', [$id]); flash('Progreso borrado.'); }
    elseif ($a === 'delete' && ($_POST['confirm'] ?? '') === $u['email']) { q('DELETE FROM resets WHERE user_id=?', [$id]); q('DELETE FROM orders WHERE user_id=?', [$id]); q('DELETE FROM users WHERE id=?', [$id]); flash('Usuario eliminado.'); redirect(base_url() . '/admin/users.php'); }
    redirect(base_url() . '/admin/user.php?id=' . $id);
}
$st = access_state($u); $ps = progress_summary($u['progress_json']); $ords = rows('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC', [$id]);
admin_head('Usuario', 'users'); ?>
<h1><?= e($u['name']) ?></h1><p class="mut"><?= e($u['email']) ?> · alta <?= e(date('d/m/Y', (int)$u['created'])) ?> · último ingreso <?= $u['last_login'] ? e(date('d/m/Y H:i', (int)$u['last_login'])) : '—' ?></p>
<div class="grid"><div class="kpi"><b><?= $st === 'active' ? 'Activo' : ($st === 'expired' ? 'Suspendido' : 'Sin pagar') ?></b><small>estado</small></div>
<div class="kpi"><b><?= $u['access_until'] ? e(date('d/m/Y', (int)$u['access_until'])) : '—' ?></b><small>vence</small></div>
<div class="kpi"><b><?= (int)$ps['units'] ?>/15</b><small>unidades</small></div><div class="kpi"><b><?= (int)$ps['xp'] ?></b><small>millas</small></div>
<div class="kpi"><b><?= e(fmt_secs((int)$ps['secs'])) ?></b><small>práctica</small></div><div class="kpi"><b><?= $ps['final'] ? (int)$ps['final']['pct'] . '%' : '—' ?></b><small>examen final</small></div></div>
<?php $A = user_activity($u); ?>
<h2>Actividad</h2><div class="card"><div class="row" style="justify-content:space-between"><div><?= seg_pill($A['seg']) ?> <span class="mut">· última vez: <b><?= e(days_ago_str($A['last'])) ?></b> · racha: <b><?= $A['streak'] ?></b> días · estudió <b><?= $A['w30'] ?></b> de los últimos 30 días</span></div>
<a class="btn sm" href="estrategias.php#<?= e($A['seg']) ?>">Ver email sugerido</a></div>
<div style="margin-top:14px"><?= heat($A['days'], 60) ?></div><p class="mut" style="font-size:12.5px;margin:6px 0 0">Últimos 60 días: cada cuadrito es un día; más rojo = más millas ese día.</p>
<div class="grid" style="margin-top:12px"><div class="kpi"><b>U<?= $A['unit_now'] ?></b><small>unidad en la que está</small></div><div class="kpi"><b><?= $A['lessons'] ?></b><small>lecciones hechas</small></div>
<div class="kpi"><b><?= $A['eaten'] ?></b><small>palabras que le comió Lazzy</small></div><div class="kpi"><b><?= e($A['from'] ?: '—') ?></b><small>país</small></div>
<div class="kpi"><b><?= $A['cv'] === 2 ? 'Nueva' : ($A['cv'] === 1 ? 'Anterior' : '—') ?></b><small>versión del curso</small></div></div></div>
<h2>Acceso</h2><div class="card">
<form method="post" style="display:flex;gap:8px;flex-wrap:wrap;align-items:end"><?= csrf_field() ?><input type="hidden" name="action" value="months"><button class="btn sm">Sumar <?= e(setting('access_months', '4')) ?> meses</button></form>
<form method="post" style="display:flex;gap:8px;margin-top:10px;align-items:end"><?= csrf_field() ?><input type="hidden" name="action" value="days"><div><label>Sumar/restar días</label><input type="number" name="days" value="30"></div><button class="btn sm sky">Aplicar</button></form>
<form method="post" style="display:flex;gap:8px;margin-top:10px;align-items:end"><?= csrf_field() ?><input type="hidden" name="action" value="date"><div><label>Vence el</label><input type="date" name="date" value="<?= $u['access_until'] ? e(date('Y-m-d', (int)$u['access_until'])) : '' ?>"></div><button class="btn sm sky">Fijar fecha</button></form>
<form method="post" style="margin-top:10px" onsubmit="return confirm('¿Suspender el acceso ahora? Su progreso se conserva.')"><?= csrf_field() ?><input type="hidden" name="action" value="suspend"><button class="btn sm red">Suspender ahora</button></form></div>
<h2>Cuenta</h2><div class="card"><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="reset"><button class="btn sm ghost">Enviar enlace para nueva contraseña</button></form>
<form method="post" style="display:inline" onsubmit="return confirm('¿Borrar el progreso de este usuario?')"><?= csrf_field() ?><input type="hidden" name="action" value="wipe"><button class="btn sm ghost">Borrar progreso</button></form>
<form method="post" style="margin-top:14px" onsubmit="return confirm('Esto elimina al usuario y sus pedidos. No se puede deshacer.')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><label>Para eliminar, escribe su email</label><input type="text" name="confirm"><button class="btn sm red" style="margin-top:8px">Eliminar usuario</button></form></div>
<h2>Pedidos</h2><div class="card"><table><tr><th>#</th><th>Medio</th><th>Monto</th><th>Estado</th><th>Fecha</th><th>Ref.</th></tr>
<?php foreach ($ords as $o): ?><tr><td><?= (int)$o['id'] ?></td><td><?= e($o['provider']) ?></td><td><?= e($o['currency']) ?> <?= e($o['amount']) ?></td><td><?= e($o['status']) ?></td><td><?= e(date('d/m/Y H:i', (int)$o['created'])) ?></td><td><?= e($o['provider_ref']) ?></td></tr><?php endforeach; if (!$ords) echo '<tr><td colspan="6" class="mut">Sin pedidos.</td></tr>'; ?></table></div>
<?php admin_foot();
