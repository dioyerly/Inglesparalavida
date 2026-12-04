<?php
require __DIR__ . '/lib/bootstrap.php';
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim((string)($_POST['email'] ?? ''))); $key = 'fg|' . client_ip();
    if (!too_many_attempts($key)) {
        note_attempt($key);
        $u = row('SELECT * FROM users WHERE email=?', [$email]);
        if ($u) {
            $tok = bin2hex(random_bytes(24));
            q('DELETE FROM resets WHERE user_id=?', [$u['id']]);
            q('INSERT INTO resets (user_id, token_hash, expires) VALUES (?,?,?)', [$u['id'], hash('sha256', $tok), time() + 3600]);
            send_mail($email, 'Restablecer tu contraseña', "Hola {$u['name']},\n\nPara crear una contraseña nueva entra aquí (vale 1 hora):\n" . base_url() . "/reset.php?t=$tok\n\nSi no lo pediste, ignora este mensaje.");
        }
    }
    $sent = true;
}
page_head('Olvidé mi contraseña');
?>
<div class="wrap"><div class="logo"><b>Inglés</b> para la vida</div><h1>Olvidé mi contraseña</h1>
<?php if ($sent): ?><div class="card">Si el email tiene cuenta, te enviamos un enlace para crear una contraseña nueva. Revisa también el correo no deseado.</div>
<?php else: ?><form class="card" method="post"><?= csrf_field() ?><label>Email</label><input type="email" name="email" required><button class="btn">Enviar enlace</button></form><?php endif; ?>
<p><a href="login.php">Volver a ingresar</a></p></div>
<?php page_foot();
