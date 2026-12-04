<?php
require __DIR__ . '/lib/bootstrap.php';
$tok = (string)($_GET['t'] ?? $_POST['t'] ?? '');
$r = $tok ? row('SELECT * FROM resets WHERE token_hash=? AND expires>?', [hash('sha256', $tok), time()]) : null;
$err = '';
if ($r && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $pw = (string)($_POST['password'] ?? '');
    if (strlen($pw) < 8) $err = 'La contraseña debe tener al menos 8 caracteres.';
    elseif ($pw !== (string)($_POST['password2'] ?? '')) $err = 'Las contraseñas no coinciden.';
    else {
        q('UPDATE users SET pass_hash=? WHERE id=?', [password_hash($pw, PASSWORD_DEFAULT), $r['user_id']]);
        q('DELETE FROM resets WHERE user_id=?', [$r['user_id']]);
        flash('Contraseña actualizada. Ya puedes ingresar.'); redirect(base_url() . '/login.php');
    }
}
page_head('Nueva contraseña');
?>
<div class="wrap"><div class="logo"><b>Inglés</b> para la vida</div><h1>Nueva contraseña</h1>
<?php if (!$r): ?><div class="card">El enlace no es válido o venció. <a href="forgot.php">Pide otro</a>.</div>
<?php else: ?><?php if ($err): ?><div class="flash err" style="margin:10px 0"><?= e($err) ?></div><?php endif; ?>
<form class="card" method="post"><?= csrf_field() ?><input type="hidden" name="t" value="<?= e($tok) ?>">
<label>Contraseña nueva (mínimo 8)</label><input type="password" name="password" required minlength="8" autocomplete="new-password">
<label>Repite la contraseña</label><input type="password" name="password2" required minlength="8" autocomplete="new-password"><button class="btn">Guardar</button></form><?php endif; ?></div>
<?php page_foot();
