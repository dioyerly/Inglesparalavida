<?php
require dirname(__DIR__) . '/lib/bootstrap.php'; require dirname(__DIR__) . '/lib/pay.php';
$tok = (string)($_GET['token'] ?? '');
if ($tok === '') redirect(base_url() . '/renew.php');
$r = paypal_capture($tok);
if ($r['ok']) redirect(base_url() . '/thanks.php?o=' . (int)$r['order']['id']);
flash($r['msg'] ?? 'No se pudo confirmar el pago.', 'err');
redirect(base_url() . '/renew.php');
