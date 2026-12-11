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
$head = '<link rel="manifest" href="' . e(base_url()) . '/manifest.webmanifest"><link rel="apple-touch-icon" href="' . e(base_url()) . '/assets/icon-192.png"><meta name="apple-mobile-web-app-capable" content="yes"><meta name="mobile-web-app-capable" content="yes"><meta name="apple-mobile-web-app-title" content="Inglés para la vida"><meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">';
$html = preg_replace('~<title>[^<]*</title>~', '<title>Inglés para la vida</title>' . $head, $html, 1);
// Capa v2 «Tu inglés es un viaje» + curso v2 (con aviso de nueva versión): en el sitio real y en el de prueba
if (true) {
    $a = e(base_url()) . '/assets';
    $ver = @max(filemtime(dirname(__DIR__) . '/assets/v2/ipv2.js'), filemtime(dirname(__DIR__) . '/assets/v2/c2-add.js'), filemtime(dirname(__DIR__) . '/assets/v2/c2-lessons.js'), filemtime(dirname(__DIR__) . '/assets/v2/c2-engine.js')) ?: 1;
    $v2head = '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wght@500;700;800;900&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700&display=swap"><link rel="stylesheet" href="' . $a . '/v2/ipv2.css?v=' . $ver . '">';
    $hp = strpos($html, '</head>');
    if ($hp !== false) $html = substr($html, 0, $hp) . $v2head . substr($html, $hp);
    $v2foot = '<script>window.IPV2_ASSETS=' . json_encode(base_url() . '/assets') . ';</script><script src="' . $a . '/v2/c2-engine.js?v=' . $ver . '"></script><script src="' . $a . '/v2/c2-add.js?v=' . $ver . '"></script><script src="' . $a . '/v2/c2-lessons.js?v=' . $ver . '"></script><script src="' . $a . '/v2/ipv2.js?v=' . $ver . '"></script>';
    $end = strrpos($html, '</body>');
    if ($end !== false) $html = substr($html, 0, $end) . $v2foot . substr($html, $end);
}
$pos = strpos($html, $marker);
echo substr($html, 0, $pos) . $inject . substr($html, $pos);
