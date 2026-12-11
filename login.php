<?php
require __DIR__ . '/lib/bootstrap.php';
if (current_user()) redirect(base_url() . '/app/');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim((string)($_POST['email'] ?? ''))); $key = client_ip() . '|' . $email;
    if (too_many_attempts($key)) $err = 'Demasiados intentos. Espera 15 minutos.';
    else {
        $u = row('SELECT * FROM users WHERE email=?', [$email]);
        if ($u && !test_allowed((string)$u['email'])) { $u = null; $err = 'Este es el sitio de prueba: solo pueden entrar las cuentas de prueba.'; }
        if ($u && password_verify((string)($_POST['password'] ?? ''), $u['pass_hash'])) {
            clear_attempts($key); session_regenerate_id(true); $_SESSION['uid'] = (int)$u['id'];
            q('UPDATE users SET last_login=? WHERE id=?', [time(), $u['id']]);
            redirect(base_url() . '/app/');
        }
        note_attempt($key); usleep(400000); if (!$err) $err = 'Email o contraseña incorrectos.';
    }
}
page_head('Ingresar');
?>
<div class="wrap"><div class="logo"><b>Inglés</b> para la vida</div><h1>Ingresar</h1>
<?php if ($err): ?><div class="flash err" style="margin:10px 0"><?= e($err) ?></div><?php endif; ?>
<form class="card" method="post"><?= csrf_field() ?>
<label>Email</label><input type="email" name="email" required autocomplete="username" value="<?= e($_POST['email'] ?? '') ?>">
<label>Contraseña</label><input type="password" name="password" required autocomplete="current-password">
<button class="btn">Entrar</button></form>
<p><a href="forgot.php">Olvidé mi contraseña</a> · <a href="buy.php">Crear cuenta y comprar</a></p></div>
<?php page_foot();
