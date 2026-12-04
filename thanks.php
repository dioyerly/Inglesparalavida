<?php
require __DIR__ . '/lib/bootstrap.php';
$u = require_user();
$o = row('SELECT * FROM orders WHERE id=? AND user_id=?', [(int)($_GET['o'] ?? 0), $u['id']]);
page_head('¡Gracias!');
?>
<div class="wrap"><div class="logo"><b>Inglés</b> para la vida</div>
<?php if ($o && $o['status'] === 'paid'): $u = row('SELECT * FROM users WHERE id=?', [$u['id']]); ?>
<h1>¡Pago confirmado! 🎉</h1><p class="mut">Tu acceso está activo hasta el <b><?= e(fmt_date((int)$u['access_until'])) ?></b>.</p>
<a class="btn" href="app/">Entrar al curso</a>
<?php else: ?><h1>Estamos confirmando tu pago</h1><p class="mut">Si ya pagaste, el acceso se activa en unos minutos. Recarga esta página.</p><a class="btn ghost" href="">Recargar</a><?php endif; ?></div>
<?php page_foot();
