<?php
/* Aviso automático de Mercado Pago. Se verifica siempre consultando la API. */
require dirname(__DIR__) . '/lib/bootstrap.php'; require dirname(__DIR__) . '/lib/pay.php';
$id = '';
$type = (string)($_GET['type'] ?? $_GET['topic'] ?? '');
if ($type === 'payment') $id = (string)($_GET['data_id'] ?? $_GET['data']['id'] ?? $_GET['id'] ?? '');
if ($id === '') { $j = json_decode((string)file_get_contents('php://input'), true) ?: []; if (($j['type'] ?? '') === 'payment') $id = (string)($j['data']['id'] ?? ''); }
if ($id !== '' && ctype_digit($id) && setting('mp_access_token') !== '') mp_verify_payment($id);
http_response_code(200); echo 'ok';
