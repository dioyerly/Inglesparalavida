<?php
// Estadísticas de la landing: visitas y eventos anónimos (sin cookies; el visitante es un id al azar guardado en su navegador).
require dirname(__DIR__) . '/lib/bootstrap.php';
require_once dirname(__DIR__) . '/lib/schema.php';
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('{}'); }
$ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
if ($ua === '' || preg_match('~bot|crawl|spider|slurp|preview|facebookexternalhit|headless|lighthouse|monitor~i', $ua)) exit('{"ok":true}');
try { ensure_schema(); } catch (Throwable $ex) { http_response_code(500); exit('{}'); }
$in = json_decode((string)file_get_contents('php://input'), true); if (!is_array($in)) exit('{}');
$ev = in_array($in['ev'] ?? '', ['view', 'notify', 'lazzy', 'how', 'email', 'login', 'buy'], true) ? $in['ev'] : 'view';
$vid = preg_replace('/[^a-z0-9]/', '', strtolower((string)($in['vid'] ?? ''))); $vid = substr($vid, 0, 40);
if ($vid === '') exit('{}');
$cnt = row('SELECT COUNT(*) c FROM hits WHERE vid=? AND ts>?', [$vid, time() - 86400]);
if ((int)($cnt['c'] ?? 0) > 200) exit('{"ok":true}');
$ref = (string)($in['ref'] ?? ''); $host = strtolower((string)(parse_url($ref, PHP_URL_HOST) ?? ''));
$self = strtolower((string)(parse_url(base_url(), PHP_URL_HOST) ?? ''));
if ($host === $self) $host = '';
$utm = strtolower(preg_replace('/[^a-z0-9_.-]/i', '', (string)($in['utm'] ?? '')));
$src = 'directo';
$map = ['tiktok' => 'TikTok', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'fb' => 'Facebook', 'whatsapp' => 'WhatsApp', 'wa.me' => 'WhatsApp', 'google' => 'Google', 'youtube' => 'YouTube', 'linkedin' => 'LinkedIn', 'lnkd' => 'LinkedIn', 't.co' => 'X / Twitter', 'twitter' => 'X / Twitter', 'x.com' => 'X / Twitter', 'bing' => 'Bing'];
foreach ($map as $k => $v) if (($utm !== '' && str_contains($utm, $k)) || ($host !== '' && str_contains($host, $k))) { $src = $v; break; }
if ($src === 'directo' && $utm !== '') $src = substr($utm, 0, 24); elseif ($src === 'directo' && $host !== '') $src = 'otro sitio';
$mobile = preg_match('~Mobi|Android|iPhone|iPad~i', $ua) ? 1 : 0;
q('INSERT INTO hits (day, ts, ev, path, src, ref, vid, mobile) VALUES (?,?,?,?,?,?,?,?)', [date('Y-m-d'), time(), $ev, substr(preg_replace('~[^\w/.#-]~', '', (string)($in['path'] ?? '/')), 0, 120), $src, substr($host, 0, 120), $vid, $mobile]);
echo '{"ok":true}';
