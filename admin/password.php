<?php
require __DIR__ . '/_auth.php'; $a = require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $new = (string)($_POST['new'] ?? '');
    if (!password_verify((string)($_POST['old'] ?? ''), $a['pass_hash'])) flash('La contraseña actual no es correcta.', 'err');
    elseif (strlen($new) < 10) flash('La nueva contraseña debe tener al menos 10 caracteres.', 'err');
    elseif ($new !== (string)($_POST['new2'] ?? '')) flash('Las contraseñas nuevas no coinciden.', 'err');
    else { q('UPDATE admins SET pass_hash=? WHERE id=?', [password_hash($new, PASSWORD_DEFAULT), $a['id']]); flash('Contraseña actualizada.'); }
    redirect(base_url() . '/admin/password.php');
}
admin_head('Mi contraseña', 'password'); ?>
<form class="card" method="post" style="max-width:440px"><?= csrf_field() ?><label>Contraseña actual</label><input type="password" name="old" required autocomplete="current-password">
<label>Contraseña nueva (mínimo 10)</label><input type="password" name="new" required minlength="10" autocomplete="new-password"><label>Repite la nueva</label><input type="password" name="new2" required minlength="10" autocomplete="new-password"><button class="btn">Cambiar</button></form>
<?php admin_foot();
