<?php
// Lista de espera de la landing: guarda el email para avisar cuando la app esté disponible.
require dirname(__DIR__) . '/lib/bootstrap.php';
require_once dirname(__DIR__) . '/lib/schema.php';
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo '{"error":"method"}'; exit; }
try { ensure_schema(); } catch (Throwable $ex) { http_response_code(500); echo '{"error":"db"}'; exit; }
$in = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($in)) $in = $_POST;
if (trim((string)($in['website'] ?? '')) !== '') { echo '{"ok":true}'; exit; } // trampa para bots
$email = strtolower(trim((string)($in['email'] ?? '')));
if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) { http_response_code(400); echo '{"error":"invalid"}'; exit; }
$ip = hash('sha256', client_ip() . '|' . (string)cfg('app_key', ''));
$recent = row('SELECT COUNT(*) c FROM waitlist WHERE ip_hash=? AND created>?', [$ip, time() - 3600]);
if ((int)($recent['c'] ?? 0) >= 5) { http_response_code(429); echo '{"error":"rate"}'; exit; }
if (!row('SELECT id FROM waitlist WHERE email=?', [$email])) q('INSERT INTO waitlist (email, created, ip_hash) VALUES (?,?,?)', [$email, time(), $ip]);
echo '{"ok":true}';
