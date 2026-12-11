<?php
require __DIR__ . '/lib/bootstrap.php';
// Lanzamiento: hasta el 14/12/2026 no se puede comprar; se muestra «Próximamente» en la landing.
if (time() < (new DateTimeImmutable('2026-12-14 00:00:00', new DateTimeZone('America/Argentina/Buenos_Aires')))->getTimestamp()) redirect(base_url() . '/#pronto');
require __DIR__ . '/lib/pay.php'; require __DIR__ . '/lib/checkout.php';
if (current_user()) redirect(base_url() . '/renew.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim((string)($_POST['name'] ?? '')); $email = strtolower(trim((string)($_POST['email'] ?? ''))); $pw = (string)($_POST['password'] ?? '');
    if ($name === '' || mb_strlen($name) > 120) $err = 'Escribe tu nombre.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'El email no es válido.';
    elseif (strlen($pw) < 8) $err = 'La contraseña debe tener al menos 8 caracteres.';
    elseif ($pw !== (string)($_POST['password2'] ?? '')) $err = 'Las contraseñas no coinciden.';
    elseif (row('SELECT id FROM users WHERE email=?', [$email])) $err = 'Ese email ya tiene cuenta. Ingresa y renueva desde tu cuenta.';
    elseif (!provider_ready((string)($_POST['provider'] ?? ''))) $err = 'Elige un medio de pago.';
    else {
        q('INSERT INTO users (email, name, pass_hash, created) VALUES (?,?,?,?)', [$email, $name, password_hash($pw, PASSWORD_DEFAULT), time()]);
        $u = row('SELECT * FROM users WHERE email=?', [$email]);
        session_regenerate_id(true); $_SESSION['uid'] = (int)$u['id'];
        start_checkout($u, (string)$_POST['provider']);
    }
}
page_head('Comprar acceso');
?>
<div class="wrap"><div class="logo"><b>Inglés</b> para la vida</div><h1>Crea tu cuenta</h1>
<p class="mut">Pago único. Acceso por <?= e(setting('access_months', '4')) ?> meses. Tu progreso queda guardado en tu cuenta.</p>
<?php if ($err): ?><div class="flash err" style="margin:10px 0"><?= e($err) ?></div><?php endif; ?>
<form class="card" method="post"><?= csrf_field() ?>
<label>Nombre y apellido</label><input type="text" name="name" required maxlength="120" value="<?= e($_POST['name'] ?? '') ?>" autocomplete="name">
<label>Email</label><input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email">
<label>Contraseña (mínimo 8)</label><input type="password" name="password" required minlength="8" autocomplete="new-password">
<label>Repite la contraseña</label><input type="password" name="password2" required minlength="8" autocomplete="new-password">
<?= pay_buttons() ?><p class="hint" style="text-align:center">Pago único, sin renovación automática. Al pagar aceptas los <a href="terminos.html" target="_blank">términos y condiciones</a> y la <a href="privacidad.html" target="_blank">política de privacidad</a>. Tienes 10 días para arrepentirte.</p></form>
<p><a href="login.php">Ya tengo cuenta</a></p></div>
<?php page_foot();
