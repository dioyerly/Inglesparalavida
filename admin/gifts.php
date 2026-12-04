<?php
// Cuentas de regalo: acceso gratis por N meses. Se registran en orders con provider 'gift' y status 'gift' (no suman ingresos).
require __DIR__ . '/_auth.php'; $admin = require_admin();
$newLink = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim((string)($_POST['name'] ?? '')); $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $months = max(1, min(24, (int)($_POST['months'] ?? 4))); $note = mb_substr(trim((string)($_POST['note'] ?? '')), 0, 60);
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { flash('Completa nombre y un email válido.', 'err'); redirect(base_url() . '/admin/gifts.php'); }
    $u = row('SELECT * FROM users WHERE email=?', [$email]);
    if ($u) {
        q('UPDATE users SET access_until=? WHERE id=?', [add_months(max(time(), (int)$u['access_until']), $months), $u['id']]);
        $uid = (int)$u['id']; $msg = "Ya tenía cuenta: se le sumaron $months meses de regalo.";
    } else {
        q('INSERT INTO users (email, name, pass_hash, created, access_until) VALUES (?,?,?,?,?)',
          [$email, $name, password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT), time(), add_months(time(), $months)]);
        $uid = (int)db()->lastInsertId(); $msg = "Cuenta de regalo creada por $months meses.";
    }
    q('INSERT INTO orders (user_id, provider, product, amount, currency, status, provider_ref, created, paid_at, months) VALUES (?,?,?,?,?,?,?,?,?,?)',
      [$uid, 'gift', 'a1', 0, 'ARS', 'gift', $note, time(), time(), $months]);
    // enlace para que elija su contraseña (vale 7 días)
    $tok = bin2hex(random_bytes(24)); q('DELETE FROM resets WHERE user_id=?', [$uid]);
    q('INSERT INTO resets (user_id, token_hash, expires) VALUES (?,?,?)', [$uid, hash('sha256', $tok), time() + 7 * 86400]);
    $newLink = base_url() . '/reset.php?t=' . $tok;
    $app = setting('app_name', 'Inglés para la vida');
    $sent = send_mail($email, "Te regalaron $app", "¡Hola $name!\n\nTienes $months meses de acceso gratis a $app.\nCrea tu contraseña aquí (el enlace vale 7 días):\n$newLink\n\nDespués entra en " . base_url() . "/login.php con tu email.");
    flash($msg . ($sent ? ' Se envió el email.' : ' No se pudo enviar el email: copia el enlace y pásaselo.'));
    $_SESSION['gift_link'] = $newLink; $_SESSION['gift_email'] = $email;
    redirect(base_url() . '/admin/gifts.php');
}
$link = $_SESSION['gift_link'] ?? ''; $linkEmail = $_SESSION['gift_email'] ?? ''; unset($_SESSION['gift_link'], $_SESSION['gift_email']);
$list = rows("SELECT o.*, u.name, u.email, u.access_until FROM orders o JOIN users u ON u.id=o.user_id WHERE o.provider='gift' ORDER BY o.id DESC LIMIT 300");
admin_head('Cuentas de regalo', 'gifts'); ?>
<h1>Cuentas de regalo</h1>
<p class="mut">Regala acceso sin pago. Si el email ya tiene cuenta, se le suman los meses. La persona recibe un enlace para crear su contraseña.</p>
<?php if ($link): ?><div class="card" style="border-color:#38C172"><b>Enlace para <?= e($linkEmail) ?></b> (vale 7 días):
<input type="text" readonly value="<?= e($link) ?>" onclick="this.select()" style="margin-top:8px"><div class="hint">Cópialo y envíalo por WhatsApp o mail si no le llegó el email.</div></div><?php endif; ?>
<form class="card" method="post"><?= csrf_field() ?>
<div class="row2"><div><label>Nombre</label><input type="text" name="name" required maxlength="120"></div>
<div><label>Email</label><input type="email" name="email" required></div></div>
<div class="row2"><div><label>Meses de regalo</label><input type="number" name="months" min="1" max="24" value="<?= (int)setting('access_months', '4') ?>"></div>
<div><label>Nota (opcional)</label><input type="text" name="note" maxlength="60" placeholder="Ej.: probador, sorteo, amiga"></div></div>
<button class="btn">Regalar acceso</button></form>
<div class="card" style="overflow-x:auto"><table><tr><th>Fecha</th><th>Persona</th><th>Meses</th><th>Nota</th><th>Vence</th><th></th></tr>
<?php foreach ($list as $g): ?><tr><td><?= e(date('d/m/Y', (int)$g['created'])) ?></td><td><?= e($g['name']) ?><br><span class="mut"><?= e($g['email']) ?></span></td>
<td><?= (int)$g['months'] ?></td><td><?= e($g['provider_ref']) ?></td><td><?= $g['access_until'] ? e(date('d/m/Y', (int)$g['access_until'])) : '—' ?></td>
<td><a class="btn sm ghost" href="user.php?id=<?= (int)$g['user_id'] ?>">Ver</a></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="6" class="mut">Todavía no regalaste cuentas.</td></tr><?php endif; ?></table></div>
<?php admin_foot();
