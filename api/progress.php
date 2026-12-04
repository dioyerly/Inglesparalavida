<?php
require dirname(__DIR__) . '/lib/bootstrap.php';
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
$u = current_user();
if (!$u) { http_response_code(401); echo '{"error":"auth"}'; exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (access_state($u) !== 'active') { http_response_code(403); echo '{"error":"expired"}'; exit; }
    $raw = file_get_contents('php://input');
    if (strlen($raw) > 400000) { http_response_code(413); echo '{"error":"size"}'; exit; }
    $j = json_decode($raw, true);
    if (!is_array($j) || !isset($j['state']) || !is_array($j['state'])) { http_response_code(400); echo '{"error":"bad"}'; exit; }
    q('UPDATE users SET progress_json=?, progress_updated=? WHERE id=?', [json_encode($j['state'], JSON_UNESCAPED_UNICODE), time(), $u['id']]);
    echo '{"ok":true}'; exit;
}
echo json_encode(['state' => $u['progress_json'] ? json_decode($u['progress_json'], true) : null]);
