<?php
require __DIR__ . '/_auth.php'; require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $p = fn($k) => trim((string)($_POST[$k] ?? ''));
    $num = fn($k, $d) => (is_numeric(str_replace(',', '.', $p($k))) && (float)str_replace(',', '.', $p($k)) > 0) ? (string)(float)str_replace(',', '.', $p($k)) : $d;
    set_setting('app_name', $p('app_name') ?: 'Inglés para la vida');
    set_setting('access_months', (string)max(1, min(24, (int)$p('access_months'))));
    set_setting('price_usd', $num('price_usd', setting('price_usd', '29')));
    set_setting('price_ars', $num('price_ars', setting('price_ars', '30000')));
    set_setting('mp_currency', strtoupper(preg_replace('/[^A-Za-z]/', '', $p('mp_currency'))) ?: 'ARS');
    set_setting('paypal_enabled', isset($_POST['paypal_enabled']) ? '1' : '0');
    set_setting('paypal_mode', $p('paypal_mode') === 'live' ? 'live' : 'sandbox');
    set_setting('paypal_client_id', $p('paypal_client_id'));
    if ($p('paypal_secret') !== '') set_setting('paypal_secret', $p('paypal_secret'));
    if (isset($_POST['clear_paypal_secret'])) set_setting('paypal_secret', '');
    set_setting('mp_enabled', isset($_POST['mp_enabled']) ? '1' : '0');
    if ($p('mp_access_token') !== '') set_setting('mp_access_token', $p('mp_access_token'));
    if (isset($_POST['clear_mp_token'])) set_setting('mp_access_token', '');
    set_setting('a2_enabled', isset($_POST['a2_enabled']) ? '1' : '0');
    set_setting('a2_url', filter_var($p('a2_url'), FILTER_VALIDATE_URL) ? $p('a2_url') : '');
    set_setting('a2_promo_code', $p('a2_promo_code'));
    set_setting('a2_deadline', preg_match('/^\d{4}-\d{2}-\d{2}$/', $p('a2_deadline')) ? $p('a2_deadline') : '2027-04-01');
    set_setting('support_email', filter_var($p('support_email'), FILTER_VALIDATE_EMAIL) ? $p('support_email') : '');
    set_setting('mail_from', filter_var($p('mail_from'), FILTER_VALIDATE_EMAIL) ? $p('mail_from') : '');
    flash('Ajustes guardados.'); redirect(base_url() . '/admin/settings.php');
}
$s = fn($k, $d = '') => setting($k, $d);
admin_head('Ajustes', 'settings'); ?>
<form method="post"><?= csrf_field() ?>
<h2>Curso</h2><div class="card row2">
<div><label>Nombre de la app</label><input type="text" name="app_name" value="<?= e($s('app_name')) ?>"></div>
<div><label>Meses de acceso por pago</label><input type="number" name="access_months" min="1" max="24" value="<?= e($s('access_months', '4')) ?>"></div>
<div><label>Precio en USD (PayPal)</label><input type="text" name="price_usd" value="<?= e($s('price_usd', '29')) ?>"></div>
<div><label>Precio en moneda local (Mercado Pago)</label><input type="text" name="price_ars" value="<?= e($s('price_ars', '30000')) ?>"></div>
<div><label>Moneda de Mercado Pago</label><input type="text" name="mp_currency" maxlength="3" value="<?= e($s('mp_currency', 'ARS')) ?>"><div class="hint">ARS para Argentina.</div></div></div>

<h2>PayPal</h2><div class="card">
<div class="chk"><input type="checkbox" id="pe" name="paypal_enabled" <?= $s('paypal_enabled') === '1' ? 'checked' : '' ?>><label for="pe">Aceptar pagos con PayPal</label></div>
<div class="row2"><div><label>Modo</label><select name="paypal_mode"><option value="sandbox" <?= $s('paypal_mode') !== 'live' ? 'selected' : '' ?>>Pruebas (sandbox)</option><option value="live" <?= $s('paypal_mode') === 'live' ? 'selected' : '' ?>>Real (live)</option></select></div>
<div><label>Client ID</label><input type="text" name="paypal_client_id" value="<?= e($s('paypal_client_id')) ?>" autocomplete="off"></div></div>
<label>Secret <?= $s('paypal_secret') !== '' ? '<span class="pill ok">guardado</span>' : '<span class="pill warn">falta</span>' ?></label>
<input type="password" name="paypal_secret" placeholder="<?= $s('paypal_secret') !== '' ? 'Deja vacío para mantener el actual' : 'Pega aquí tu Secret' ?>" autocomplete="new-password">
<?php if ($s('paypal_secret') !== ''): ?><div class="chk"><input type="checkbox" id="cps" name="clear_paypal_secret"><label for="cps">Borrar el Secret guardado</label></div><?php endif; ?>
<div class="hint">Los datos se guardan cifrados y nunca se muestran de nuevo. Crea las credenciales en developer.paypal.com → Apps &amp; Credentials.</div></div>

<h2>Mercado Pago</h2><div class="card">
<div class="chk"><input type="checkbox" id="me" name="mp_enabled" <?= $s('mp_enabled') === '1' ? 'checked' : '' ?>><label for="me">Aceptar pagos con Mercado Pago</label></div>
<label>Access Token <?= $s('mp_access_token') !== '' ? '<span class="pill ok">guardado</span>' : '<span class="pill warn">falta</span>' ?></label>
<input type="password" name="mp_access_token" placeholder="<?= $s('mp_access_token') !== '' ? 'Deja vacío para mantener el actual' : 'APP_USR-… (producción) o TEST-… (pruebas)' ?>" autocomplete="new-password">
<?php if ($s('mp_access_token') !== ''): ?><div class="chk"><input type="checkbox" id="cmt" name="clear_mp_token"><label for="cmt">Borrar el Access Token guardado</label></div><?php endif; ?>
<div class="hint">Se obtiene en mercadopago.com.ar/developers → Tus integraciones. La URL de avisos (webhook) se envía sola con cada pago.</div></div>

<h2>Nivel A2 y soporte</h2><div class="card row2">
<div class="chk"><input type="checkbox" id="a2" name="a2_enabled" <?= $s('a2_enabled') === '1' ? 'checked' : '' ?>><label for="a2">El A2 ya está disponible</label></div><div></div>
<div><label>Enlace de compra del A2</label><input type="text" name="a2_url" value="<?= e($s('a2_url')) ?>" placeholder="https://…"></div>
<div><label>Código de descuento A2</label><input type="text" name="a2_promo_code" value="<?= e($s('a2_promo_code')) ?>"></div>
<div><label>Fecha límite para el descuento</label><input type="date" name="a2_deadline" value="<?= e($s('a2_deadline', '2027-04-01')) ?>"></div>
<div><label>Email de soporte</label><input type="text" name="support_email" value="<?= e($s('support_email')) ?>"></div>
<div><label>Email remitente de los avisos</label><input type="text" name="mail_from" value="<?= e($s('mail_from')) ?>" placeholder="no-reply@tudominio.com"></div></div>
<button class="btn" style="max-width:300px">Guardar ajustes</button></form>
<?php admin_foot();
