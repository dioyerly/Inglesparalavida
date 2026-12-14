<?php
// Comentarios públicos de la landing. Se publican al instante; el admin puede ocultarlos o eliminarlos.
require dirname(__DIR__) . '/lib/bootstrap.php';
require_once dirname(__DIR__) . '/lib/schema.php';
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
try { ensure_schema(); } catch (Throwable $ex) { http_response_code(500); echo '{"error":"db"}'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode((string)file_get_contents('php://input'), true);
    if (!is_array($in)) $in = $_POST;
    if (trim((string)($in['website'] ?? '')) !== '') { echo '{"ok":true}'; exit; } // trampa para bots
    $name = trim(preg_replace('/\s+/u', ' ', (string)($in['name'] ?? '')));
    $body = trim((string)($in['body'] ?? ''));
    $rate = max(1, min(5, (int)($in['rating'] ?? 5)));
    $len = fn(string $s) => function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
    if ($len($name) < 2 || $len($name) > 60 || $len($body) < 10 || $len($body) > 600) { http_response_code(400); echo '{"error":"invalid"}'; exit; }
    if (preg_match('~https?://|www\.~i', $body . ' ' . $name)) { http_response_code(400); echo '{"error":"links"}'; exit; }
    $ip = hash('sha256', client_ip() . '|' . (string)cfg('app_key', ''));
    $recent = row('SELECT COUNT(*) c FROM comments WHERE ip_hash=? AND created>?', [$ip, time() - 86400]);
    if ((int)($recent['c'] ?? 0) >= 3) { http_response_code(429); echo '{"error":"rate"}'; exit; }
    q('INSERT INTO comments (name, body, rating, status, created, ip_hash) VALUES (?,?,?,?,?,?)', [$name, $body, $rate, 'ok', time(), $ip]);
    echo '{"ok":true,"pending":false}'; exit;
}
$list = rows("SELECT name, body, rating, created FROM comments WHERE status='ok' ORDER BY id DESC LIMIT 30");
$avg = row("SELECT COUNT(*) c, AVG(rating) a FROM comments WHERE status='ok'");
echo json_encode(['count' => (int)$avg['c'], 'avg' => $avg['c'] ? round((float)$avg['a'], 1) : 0,
    'items' => array_map(fn($r) => ['name' => $r['name'], 'body' => $r['body'], 'rating' => (int)$r['rating'], 'ts' => (int)$r['created']], $list)], JSON_UNESCAPED_UNICODE);
