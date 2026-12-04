<?php
/* Inicia el pago de un usuario con el proveedor elegido y redirige a su pantalla de pago. */
function start_checkout(array $u, string $provider): never {
    if (!in_array($provider, ['paypal', 'mp'], true) || !provider_ready($provider)) { flash('Ese medio de pago no está disponible por ahora.', 'err'); redirect($_SERVER['HTTP_REFERER'] ?? base_url() . '/renew.php'); }
    $o = create_order((int)$u['id'], $provider);
    $url = $provider === 'paypal' ? paypal_start($o) : mp_start($o, $u);
    if (!$url) {
        q("UPDATE orders SET status='failed' WHERE id=?", [$o['id']]);
        flash('No se pudo iniciar el pago. Inténtalo de nuevo en unos minutos.', 'err');
        redirect(base_url() . ((current_user() && access_state($u) !== 'none') ? '/renew.php' : '/buy.php'));
    }
    redirect($url);
}
function pay_buttons(): string {
    $h = '';
    if (provider_ready('paypal')) { $p = price_for('paypal'); $h .= '<button class="btn sky" name="provider" value="paypal">Pagar con PayPal · ' . e($p['currency']) . ' ' . e(rtrim(rtrim(number_format($p['amount'], 2, '.', ''), '0'), '.')) . '</button>'; }
    if (provider_ready('mp')) { $p = price_for('mp'); $h .= '<button class="btn" name="provider" value="mp">Pagar con Mercado Pago · ' . e($p['currency']) . ' ' . e(number_format($p['amount'], 0, ',', '.')) . '</button>'; }
    return $h ?: '<p class="mut">Los pagos todavía no están habilitados.</p>';
}
