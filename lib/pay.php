<?php
/* Pagos: pago único por N meses de acceso. Los precios SIEMPRE salen del servidor. */

if (!function_exists('http_json')) { function http_json(string $method, string $url, array $headers = [], $body = null, ?string $userpwd = null): array {
    $ch = curl_init($url);
    $h = array_merge(['Accept: application/json'], $headers);
    $opt = [CURLOPT_CUSTOMREQUEST => $method, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30, CURLOPT_HTTPHEADER => $h];
    if ($body !== null) { $opt[CURLOPT_POSTFIELDS] = is_array($body) ? json_encode($body) : $body; }
    if ($userpwd) $opt[CURLOPT_USERPWD] = $userpwd;
    curl_setopt_array($ch, $opt);
    $r = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch);
    return ['code' => $code, 'body' => json_decode((string)$r, true) ?: [], 'raw' => (string)$r, 'err' => $err];
} }
function price_for(string $provider): array {
    return $provider === 'paypal'
        ? ['amount' => (float)setting('price_usd', '29'), 'currency' => 'USD']
        : ['amount' => (float)setting('price_ars', '30000'), 'currency' => strtoupper((string)setting('mp_currency', 'ARS'))];
}
function provider_ready(string $p): bool {
    if ($p === 'paypal') return setting('paypal_enabled') === '1' && setting('paypal_client_id') !== '' && setting('paypal_secret') !== '';
    if ($p === 'mp') return setting('mp_enabled') === '1' && setting('mp_access_token') !== '';
    return false;
}
function create_order(int $uid, string $provider): array {
    $pr = price_for($provider);
    q('INSERT INTO orders (user_id, provider, product, amount, currency, status, created, months) VALUES (?,?,?,?,?,?,?,?)',
      [$uid, $provider, 'a1', $pr['amount'], $pr['currency'], 'pending', time(), (int)setting('access_months', '4')]);
    return row('SELECT * FROM orders WHERE id=?', [(int)db()->lastInsertId()]);
}
/* Activa o extiende el acceso. Es idempotente: un pago solo se acredita una vez. */
function fulfill(int $orderId, string $ref): bool {
    $pdo = db(); $pdo->beginTransaction();
    try {
        $o = row('SELECT * FROM orders WHERE id=?' . (is_mysql() ? ' FOR UPDATE' : ''), [$orderId]);
        if (!$o) { $pdo->rollBack(); return false; }
        if ($o['status'] === 'paid') { $pdo->commit(); return true; }
        $u = row('SELECT * FROM users WHERE id=?' . (is_mysql() ? ' FOR UPDATE' : ''), [(int)$o['user_id']]);
        $from = max(time(), (int)$u['access_until']);
        q('UPDATE users SET access_until=? WHERE id=?', [add_months($from, (int)$o['months']), (int)$u['id']]);
        q("UPDATE orders SET status='paid', paid_at=?, provider_ref=? WHERE id=?", [time(), $ref, $orderId]);
        $pdo->commit();
    } catch (Throwable $e) { $pdo->rollBack(); return false; }
    $u = row('SELECT * FROM users WHERE id=?', [(int)$o['user_id']]);
    send_mail($u['email'], 'Tu acceso a ' . setting('app_name', 'Inglés para la vida'),
        "Hola {$u['name']},\n\n¡Gracias por tu compra! Tu acceso está activo hasta el " . fmt_date((int)$u['access_until']) . ".\nEntra aquí: " . base_url() . "/app/\n\nTu progreso queda guardado en tu cuenta.");
    return true;
}

/* ---------------- PayPal (Orders v2) ---------------- */
function paypal_base(): string { return setting('paypal_mode', 'sandbox') === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com'; }
function paypal_token(): ?string {
    $r = http_json('POST', paypal_base() . '/v1/oauth2/token', ['Content-Type: application/x-www-form-urlencoded'], 'grant_type=client_credentials', setting('paypal_client_id') . ':' . setting('paypal_secret'));
    return $r['body']['access_token'] ?? null;
}
function paypal_start(array $o): ?string {
    $tk = paypal_token(); if (!$tk) return null;
    $body = ['intent' => 'CAPTURE',
      'purchase_units' => [['reference_id' => 'o' . $o['id'], 'custom_id' => (string)$o['id'], 'description' => setting('app_name', 'Inglés para la vida') . ' - ' . $o['months'] . ' meses',
         'amount' => ['currency_code' => $o['currency'], 'value' => number_format((float)$o['amount'], 2, '.', '')]]],
      'payment_source' => ['paypal' => ['experience_context' => ['return_url' => base_url() . '/pay/paypal_return.php', 'cancel_url' => base_url() . '/pay/cancel.php?o=' . $o['id'],
         'user_action' => 'PAY_NOW', 'shipping_preference' => 'NO_SHIPPING', 'brand_name' => setting('app_name', 'Inglés para la vida')]]]];
    $r = http_json('POST', paypal_base() . '/v2/checkout/orders', ['Authorization: Bearer ' . $tk, 'Content-Type: application/json', 'PayPal-Request-Id: ipv-' . $o['id']], $body);
    $pid = $r['body']['id'] ?? '';
    if (!$pid) return null;
    q('UPDATE orders SET provider_ref=? WHERE id=?', [$pid, $o['id']]);
    foreach ($r['body']['links'] ?? [] as $l) if (in_array($l['rel'] ?? '', ['payer-action', 'approve'], true)) return $l['href'];
    return null;
}
function paypal_capture(string $paypalOrderId): array {
    $o = row("SELECT * FROM orders WHERE provider='paypal' AND provider_ref=?", [$paypalOrderId]);
    if (!$o) return ['ok' => false, 'msg' => 'Pedido no encontrado.'];
    if ($o['status'] === 'paid') return ['ok' => true, 'order' => $o];
    $tk = paypal_token(); if (!$tk) return ['ok' => false, 'msg' => 'No se pudo conectar con PayPal.', 'order' => $o];
    $r = http_json('POST', paypal_base() . '/v2/checkout/orders/' . rawurlencode($paypalOrderId) . '/capture', ['Authorization: Bearer ' . $tk, 'Content-Type: application/json', 'PayPal-Request-Id: ipv-cap-' . $o['id']], '{}');
    $b = $r['body'];
    if (($b['status'] ?? '') !== 'COMPLETED') return ['ok' => false, 'msg' => 'PayPal no confirmó el pago.', 'order' => $o];
    $cap = $b['purchase_units'][0]['payments']['captures'][0] ?? [];
    $okAmt = ($cap['status'] ?? '') === 'COMPLETED' && ($cap['amount']['currency_code'] ?? '') === $o['currency'] && abs((float)($cap['amount']['value'] ?? 0) - (float)$o['amount']) < 0.01
             && (string)($b['purchase_units'][0]['custom_id'] ?? $cap['custom_id'] ?? '') === (string)$o['id'];
    if (!$okAmt) return ['ok' => false, 'msg' => 'El pago no coincide con el pedido. Escríbenos y lo revisamos.', 'order' => $o];
    fulfill((int)$o['id'], (string)($cap['id'] ?? $paypalOrderId));
    return ['ok' => true, 'order' => row('SELECT * FROM orders WHERE id=?', [$o['id']])];
}

/* ---------------- Mercado Pago (Checkout Pro) ---------------- */
function mp_start(array $o, array $u): ?string {
    $body = ['items' => [['title' => setting('app_name', 'Inglés para la vida') . ' - acceso ' . $o['months'] . ' meses', 'quantity' => 1, 'unit_price' => (float)$o['amount'], 'currency_id' => $o['currency']]],
      'external_reference' => (string)$o['id'], 'payer' => ['email' => $u['email'], 'name' => $u['name']],
      'back_urls' => ['success' => base_url() . '/pay/mp_return.php', 'failure' => base_url() . '/pay/cancel.php?o=' . $o['id'], 'pending' => base_url() . '/pay/mp_return.php'],
      'auto_return' => 'approved', 'notification_url' => base_url() . '/pay/mp_webhook.php'];
    $r = http_json('POST', 'https://api.mercadopago.com/checkout/preferences', ['Authorization: Bearer ' . setting('mp_access_token'), 'Content-Type: application/json'], $body);
    $pid = $r['body']['id'] ?? '';
    if (!$pid) return null;
    q('UPDATE orders SET provider_ref=? WHERE id=?', ['pref:' . $pid, $o['id']]);
    $test = str_starts_with(setting('mp_access_token'), 'TEST-');
    return $test ? ($r['body']['sandbox_init_point'] ?? $r['body']['init_point'] ?? null) : ($r['body']['init_point'] ?? null);
}
/* Verifica un pago directamente con Mercado Pago (nunca se confía en lo que llega por la URL). */
function mp_verify_payment(string $paymentId): array {
    $r = http_json('GET', 'https://api.mercadopago.com/v1/payments/' . rawurlencode($paymentId), ['Authorization: Bearer ' . setting('mp_access_token')]);
    $p = $r['body']; if (empty($p['id'])) return ['ok' => false, 'msg' => 'No se pudo verificar el pago.'];
    $o = row('SELECT * FROM orders WHERE id=?', [(int)($p['external_reference'] ?? 0)]);
    if (!$o || $o['provider'] !== 'mp') return ['ok' => false, 'msg' => 'Pedido no encontrado.'];
    if (($p['status'] ?? '') !== 'approved') return ['ok' => false, 'pending' => in_array($p['status'] ?? '', ['pending', 'in_process', 'authorized'], true), 'msg' => 'El pago todavía no está aprobado.', 'order' => $o];
    if (strtoupper((string)($p['currency_id'] ?? '')) !== $o['currency'] || (float)($p['transaction_amount'] ?? 0) + 0.01 < (float)$o['amount'])
        return ['ok' => false, 'msg' => 'El pago no coincide con el pedido. Escríbenos y lo revisamos.', 'order' => $o];
    fulfill((int)$o['id'], 'mp:' . $p['id']);
    return ['ok' => true, 'order' => row('SELECT * FROM orders WHERE id=?', [$o['id']])];
}
