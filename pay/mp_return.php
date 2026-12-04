<?php
require dirname(__DIR__) . '/lib/bootstrap.php'; require dirname(__DIR__) . '/lib/pay.php';
$pid = (string)($_GET['payment_id'] ?? $_GET['collection_id'] ?? '');
if ($pid === '' || $pid === 'null') { flash('Estamos esperando la confirmación del pago. Si ya pagaste, en unos minutos se activa solo.', 'ok'); redirect(base_url() . '/renew.php'); }
$r = mp_verify_payment($pid);
if ($r['ok']) redirect(base_url() . '/thanks.php?o=' . (int)$r['order']['id']);
flash(!empty($r['pending']) ? 'Tu pago está pendiente de aprobación. Cuando se apruebe, el acceso se activa solo.' : ($r['msg'] ?? 'No se pudo confirmar el pago.'), !empty($r['pending']) ? 'ok' : 'err');
redirect(base_url() . '/renew.php');
