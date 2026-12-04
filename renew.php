<?php
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/pay.php'; require __DIR__ . '/lib/checkout.php';
$u = require_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_check(); start_checkout($u, (string)($_POST['provider'] ?? '')); }
$st = access_state($u);
page_head($st === 'active' ? 'Extender mi acceso' : 'Renovar mi acceso');
?>
<div class="wrap"><div class="logo"><b>Inglés</b> para la vida</div>
<h1><?= $st === 'none' ? 'Activa tu acceso' : ($st === 'active' ? 'Extender mi acceso' : 'Renovar mi acceso') ?></h1>
<p class="mut"><?php if ($st === 'active'): ?>Tu acceso vence el <?= e(fmt_date((int)$u['access_until'])) ?>. Si renuevas ahora, se suman <?= e(setting('access_months', '4')) ?> meses a esa fecha.
<?php else: ?>Pago único: <?= e(setting('access_months', '4')) ?> meses de acceso. Tu progreso sigue guardado.<?php endif; ?></p>
<form class="card" method="post"><?= csrf_field() ?><?= pay_buttons() ?><p class="hint" style="text-align:center">Pago único, sin renovación automática. Al pagar aceptas los <a href="terminos.html" target="_blank">términos y condiciones</a> y la <a href="privacidad.html" target="_blank">política de privacidad</a>. Tienes 10 días para arrepentirte.</p></form>
<p><a href="app/">Volver</a> · <a href="logout.php">Salir</a></p></div>
<?php page_foot();
