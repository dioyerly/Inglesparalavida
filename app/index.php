<?php
require dirname(__DIR__) . '/lib/bootstrap.php';
$u = require_user();
$st = access_state($u);
if ($st !== 'active') { require dirname(__DIR__) . '/lib/suspended.php'; exit; }
$html = file_get_contents(dirname(__DIR__) . '/private/app.html');
$state = $u['progress_json'] ? json_decode($u['progress_json'], true) : null;
$ipv = ['uid' => (int)$u['id'], 'name' => $u['name'], 'email' => $u['email'], 'until' => (int)$u['access_until'] * 1000, 'daysLeft' => days_left($u),
        'csrf' => csrf(), 'state' => $state, 'api' => base_url() . '/api/progress.php', 'renew' => base_url() . '/renew.php', 'logout' => base_url() . '/logout.php'];
$inject = '<script>window.IPV=' . str_replace('</', '<\/', json_encode($ipv, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP)) . ';</script>' . "\n";
$marker = "<script>\nconst IMG=";
$pos = strpos($html, $marker);
if ($pos === false) { http_response_code(500); exit('Archivo de la app inválido.'); }
header('Content-Type: text/html; charset=utf-8'); header('Cache-Control: no-store');
echo substr($html, 0, $pos) . $inject . substr($html, $pos);
