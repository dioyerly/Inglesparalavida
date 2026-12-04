<?php
/* Instalación inicial: crea las tablas y el usuario administrador. Se desactiva solo cuando ya existe un admin. */
require __DIR__ . '/lib/bootstrap.php'; require __DIR__ . '/lib/schema.php';
$err = ''; $done = false;
try { ensure_schema(); } catch (Throwable $ex) { http_response_code(500); exit('No se pudo conectar a la base de datos. Revisa los datos de config.php.'); }
if (row('SELECT id FROM admins LIMIT 1')) { http_response_code(404); exit('Not found'); }
if (cfg('setup_key', '') === '' || cfg('app_key', '') === '' || strlen((string)cfg('app_key')) < 32) {
    exit('Antes de continuar, completa en config.php: app_key (32+ caracteres) y setup_key.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim((string)($_POST['email'] ?? ''))); $pw = (string)($_POST['password'] ?? '');
    if (!hash_equals((string)cfg('setup_key'), (string)($_POST['key'] ?? ''))) $err = 'La clave de instalación no es correcta.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Email inválido.';
    elseif (strlen($pw) < 10) $err = 'La contraseña debe tener al menos 10 caracteres.';
    else { q('INSERT INTO admins (email, pass_hash, created) VALUES (?,?,?)', [$email, password_hash($pw, PASSWORD_DEFAULT), time()]); $done = true; }
}
page_head('Instalación');
?>
<div class="wrap"><h1>Instalación</h1>
<?php if ($done): ?><div class="card">Listo. Ya puedes entrar al <a href="admin/">panel de administración</a> y cargar tus datos de pago.</div>
<?php else: ?><?php if ($err): ?><div class="flash err" style="margin:10px 0"><?= e($err) ?></div><?php endif; ?>
<form class="card" method="post"><?= csrf_field() ?>
<label>Clave de instalación (la de config.php)</label><input type="password" name="key" required>
<label>Email del administrador</label><input type="email" name="email" required>
<label>Contraseña del administrador (mínimo 10)</label><input type="password" name="password" required minlength="10" autocomplete="new-password">
<button class="btn">Crear administrador</button></form><?php endif; ?></div>
<?php page_foot();
