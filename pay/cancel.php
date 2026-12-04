<?php
require dirname(__DIR__) . '/lib/bootstrap.php';
$o = (int)($_GET['o'] ?? 0);
if ($o && ($u = current_user())) q("UPDATE orders SET status='cancelled' WHERE id=? AND user_id=? AND status='pending'", [$o, $u['id']]);
flash('El pago fue cancelado. Puedes intentarlo de nuevo cuando quieras.', 'err');
redirect(base_url() . '/renew.php');
