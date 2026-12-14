<?php
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/pay.php'; require __DIR__ . '/lib/checkout.php';
$u = require_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_check(); start_checkout($u, (string)($_POST['provider'] ?? '')); }
$st = access_state($u);
$paid = (int)(row("SELECT COUNT(*) c FROM orders WHERE user_id=? AND status='paid'", [(int)$u['id']])['c'] ?? 0);
$m = e(setting('access_months', '4')); $first = trim(explode(' ', (string)$u['name'])[0] ?? '');
$hi = $first !== '' ? e($first) . ', ' : '';
if (!$paid) {            // nunca pagó: es su primera compra (aunque tenga un acceso de prueba o de regalo)
    $title = 'Activa tu curso'; $kick = 'Tu lugar en el curso';
    $h1 = $hi . 'activa tu curso <em>completo</em>.';
    $lead = $st === 'active' ? 'Ahora tienes un acceso de prueba hasta el ' . e(fmt_date((int)$u['access_until'])) . '. Con tu pago sumas ' . $m . ' meses más y te aseguras el precio de oferta.' : 'Un solo pago y tienes ' . $m . ' meses del curso A1 completo, con juegos, Lazzy y certificado.';
} elseif ($st === 'active') {
    $title = 'Suma más meses'; $kick = 'Sigue a tu ritmo';
    $h1 = $hi . 'suma <em>' . $m . ' meses más</em>.';
    $lead = 'Tu acceso vence el ' . e(fmt_date((int)$u['access_until'])) . '. Si pagas ahora, los ' . $m . ' meses se suman a esa fecha: no pierdes ni un día.';
} else {
    $title = 'Vuelve al curso'; $kick = 'Tu avance te espera';
    $h1 = $hi . 'vuelve <em>donde lo dejaste</em>.';
    $lead = 'Tu progreso sigue guardado. Con un pago tienes ' . $m . ' meses más y sigues justo donde estabas… antes de que Lazzy se coma tus palabras.';
}
$form = '<form class="card" method="post">' . csrf_field() . '<h2>Elige cómo pagar</h2><p class="sub">Pagas una vez y listo. El acceso se activa solo, apenas se confirma el pago.</p>' . pay_buttons() . checkout_legal() . '</form>';
checkout_page($title, $kick, $h1, $lead, $form, '<a href="app/">Volver al curso</a><a href="logout.php">Salir</a>');
