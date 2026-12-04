<?php
require __DIR__ . '/_auth.php';
if (isset($_GET['out'])) { unset($_SESSION['aid']); redirect(base_url() . '/admin/login.php'); }
if (admin_user()) redirect(base_url() . '/admin/');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $email = strtolower(trim((string)($_POST['email'] ?? ''))); $key = 'adm|' . client_ip();
    if (too_many_attempts($key)) $err = 'Demasiados intentos. Espera 15 minutos.';
    else {
        $a = row('SELECT * FROM admins WHERE email=?', [$email]);
        if ($a && password_verify((string)($_POST['password'] ?? ''), $a['pass_hash'])) { clear_attempts($key); session_regenerate_id(true); $_SESSION['aid'] = (int)$a['id']; redirect(base_url() . '/admin/'); }
        note_attempt($key); usleep(500000); $err = 'Datos incorrectos.';
    }
}
page_head('Admin');
?>
<div class="wrap"><div class="logo"><b>Admin</b></div><h1>Panel de administración</h1>
<?php if ($err): ?><div class="flash err" style="margin:10px 0"><?= e($err) ?></div><?php endif; ?>
<form class="card" method="post"><?= csrf_field() ?><label>Email</label><input type="email" name="email" required autocomplete="username">
<label>Contraseña</label><input type="password" name="password" required autocomplete="current-password"><button class="btn">Entrar</button></form></div>
<?php page_foot();
