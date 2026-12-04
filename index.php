<?php
require __DIR__ . '/lib/bootstrap.php';
$u = current_user();
page_head(setting('app_name', 'Inglés para la vida'));
?>
<div class="wrap">
  <div class="logo"><b>Inglés</b> para la vida</div>
  <h1>Aprende inglés A1 paso a paso</h1>
  <p class="mut">15 unidades, ejercicios, escucha, conversación y certificado. Un solo pago, <?= e(setting('access_months', '4')) ?> meses de acceso.</p>
  <?php if ($u): ?><a class="btn" href="app/">Entrar al curso</a><?php else: ?>
  <a class="btn" href="buy.php">Comprar acceso</a><a class="btn ghost" href="login.php">Ya tengo cuenta</a><?php endif; ?>
</div>
<?php page_foot();
