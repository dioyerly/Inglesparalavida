<?php
declare(strict_types=1);
define('ROOT', dirname(__DIR__));
$cfgFile = ROOT . '/config.php';
/* Sitio de prueba (prueba-ingles.estrategia.site): usa la configuración del sitio real que ya está en el
   servidor, así no hay claves en GitHub, y solo deja entrar a las cuentas de prueba. */
define('IS_TEST_SITE', str_starts_with(strtolower((string)($_SERVER['HTTP_HOST'] ?? '')), 'prueba-ingles.'));
const TEST_EMAILS = ['dioyer0321@gmail.com'];
if (IS_TEST_SITE && !is_file($cfgFile)) $cfgFile = dirname(ROOT, 2) . '/inglesparalavida.estrategia.site/public_html/config.php';
if (IS_TEST_SITE) header('X-Robots-Tag: noindex, nofollow');
if (!is_file($cfgFile)) {
    http_response_code(503);
    echo '<!doctype html><meta charset="utf-8"><body style="font:16px system-ui;padding:40px"><h2>Falta config.php</h2><p>Copia <code>config.sample.php</code> como <code>config.php</code> en el servidor y completa tus datos.</p>';
    exit;
}
$CFG = require $cfgFile;
date_default_timezone_set($CFG['timezone'] ?? 'UTC');

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_name('ipv_sess');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
session_start();

function cfg(string $k, $d = null) { global $CFG; return $CFG[$k] ?? $d; }
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $drv = cfg('db_driver', 'mysql');
    if ($drv === 'sqlite') {
        $pdo = new PDO('sqlite:' . cfg('db_path', ROOT . '/data/test.sqlite'));
        $pdo->exec('PRAGMA foreign_keys=ON');
    } else {
        $pdo = new PDO('mysql:host=' . cfg('db_host', 'localhost') . ';dbname=' . cfg('db_name') . ';charset=utf8mb4', cfg('db_user'), cfg('db_pass'));
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
}
function is_mysql(): bool { return cfg('db_driver', 'mysql') !== 'sqlite'; }
function q(string $sql, array $p = []): PDOStatement { $s = db()->prepare($sql); $s->execute($p); return $s; }
function row(string $sql, array $p = []) { $r = q($sql, $p)->fetch(); return $r ?: null; }
function rows(string $sql, array $p = []): array { return q($sql, $p)->fetchAll(); }

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function base_url(): string {
    if (IS_TEST_SITE) return 'https://' . strtolower((string)$_SERVER['HTTP_HOST']);
    return rtrim((string)cfg('base_url', ''), '/');
}
function test_allowed(string $email): bool { return !IS_TEST_SITE || in_array(strtolower(trim($email)), TEST_EMAILS, true); }
function redirect(string $to): never { header('Location: ' . $to); exit; }
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf()) . '">'; }
function csrf_check(): void {
    $t = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF'] ?? '');
    if (!$t || !hash_equals(csrf(), (string)$t)) { http_response_code(419); exit('Sesión vencida. Vuelve atrás y recarga la página.'); }
}
function flash(?string $m = null, string $type = 'ok') {
    if ($m !== null) { $_SESSION['flash'] = [$m, $type]; return; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function client_ip(): string { return substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45); }

/* ---------- ajustes (los secretos se guardan cifrados) ---------- */
const SECRET_KEYS = ['paypal_secret', 'mp_access_token'];
function crypt_key(): string { return hash('sha256', (string)cfg('app_key', ''), true); }
function enc(string $s): string {
    if (function_exists('sodium_crypto_secretbox')) {
        $n = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        return base64_encode($n . sodium_crypto_secretbox($s, $n, crypt_key()));
    }
    // servidor sin la extensión sodium: AES-256-GCM con OpenSSL (marcado con «g1:»)
    $iv = random_bytes(12); $tag = '';
    $c = openssl_encrypt($s, 'aes-256-gcm', crypt_key(), OPENSSL_RAW_DATA, $iv, $tag);
    return 'g1:' . base64_encode($iv . $tag . $c);
}
function dec(string $s): string {
    if (str_starts_with($s, 'g1:')) {
        $b = base64_decode(substr($s, 3), true); if ($b === false || strlen($b) < 29) return '';
        $r = openssl_decrypt(substr($b, 28), 'aes-256-gcm', crypt_key(), OPENSSL_RAW_DATA, substr($b, 0, 12), substr($b, 12, 16));
        return $r === false ? '' : $r;
    }
    if (!function_exists('sodium_crypto_secretbox_open')) return '';
    $b = base64_decode($s, true); if ($b === false || strlen($b) < SODIUM_CRYPTO_SECRETBOX_NONCEBYTES) return '';
    $n = substr($b, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
    $r = sodium_crypto_secretbox_open(substr($b, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES), $n, crypt_key());
    return $r === false ? '' : $r;
}
function settings_all(): array {
    static $c = null; if ($c !== null) return $c;
    $c = [];
    try { $all = rows('SELECT k, v FROM settings'); } catch (Throwable $e) { $all = []; }
    foreach ($all as $r) $c[$r['k']] = in_array($r['k'], SECRET_KEYS, true) ? dec((string)$r['v']) : $r['v'];
    return $c;
}
function setting(string $k, $d = '') { $a = settings_all(); return (isset($a[$k]) && $a[$k] !== '') ? $a[$k] : $d; }
function set_setting(string $k, string $v): void {
    $val = in_array($k, SECRET_KEYS, true) ? ($v === '' ? '' : enc($v)) : $v;
    if (row('SELECT k FROM settings WHERE k=?', [$k])) q('UPDATE settings SET v=? WHERE k=?', [$val, $k]);
    else q('INSERT INTO settings (k, v) VALUES (?, ?)', [$k, $val]);
}

/* ---------- usuarios y acceso ---------- */
function current_user(): ?array {
    static $u = false;
    if ($u !== false) return $u;
    $id = (int)($_SESSION['uid'] ?? 0);
    $u = $id ? row('SELECT * FROM users WHERE id=?', [$id]) : null;
    if ($u && !test_allowed((string)$u['email'])) $u = null;
    if (!$u) unset($_SESSION['uid']);
    return $u;
}
function require_user(): array { $u = current_user(); if (!$u) redirect(base_url() . '/login.php'); return $u; }
function access_state(array $u): string {
    $t = (int)($u['access_until'] ?? 0);
    if ($t <= 0) return 'none';
    return $t > time() ? 'active' : 'expired';
}
function days_left(array $u): int { return max(0, (int)ceil(((int)$u['access_until'] - time()) / 86400)); }
function fmt_date(int $t): string {
    $m = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    return (int)date('j', $t) . ' de ' . $m[(int)date('n', $t) - 1] . ' de ' . date('Y', $t);
}
function add_months(int $from, int $months): int { return (int)strtotime('+' . $months . ' months', $from); }
function progress_summary(?string $json): array {
    $s = $json ? (json_decode($json, true) ?: []) : [];
    $ex = $s['exams'] ?? []; $mastered = $s['test']['mastered'] ?? [];
    $units = 0; for ($i = 1; $i <= 15; $i++) if ((int)($ex[(string)$i] ?? 0) >= 80 || in_array($i, $mastered, true)) $units++;
    return ['units' => $units, 'xp' => (int)($s['xp'] ?? 0), 'lessons' => count($s['lessons'] ?? []), 'final' => $s['final'] ?? null, 'secs' => (int)($s['secs'] ?? 0), 'name' => $s['profile']['name'] ?? ''];
}
function fmt_secs(int $s): string { $h = intdiv($s, 3600); $m = (int)round(($s % 3600) / 60); return $h ? "$h h $m min" : "$m min"; }

/* ---------- limitar intentos de login ---------- */
function too_many_attempts(string $key): bool {
    q('DELETE FROM login_attempts WHERE t < ?', [time() - 900]);
    return (int)row('SELECT COUNT(*) c FROM login_attempts WHERE k=?', [$key])['c'] >= 8;
}
function note_attempt(string $key): void { q('INSERT INTO login_attempts (k, t) VALUES (?, ?)', [$key, time()]); }
function clear_attempts(string $key): void { q('DELETE FROM login_attempts WHERE k=?', [$key]); }

/* ---------- correo (mejor esfuerzo) ---------- */
function send_mail(string $to, string $subject, string $body): bool {
    $from = setting('mail_from', 'no-reply@' . preg_replace('~^https?://~', '', base_url()));
    $h = "From: " . setting('app_name', 'Inglés para la vida') . " <$from>\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $h);
}

/* ---------- plantilla ---------- */
function page_head(string $title, string $extra = ''): void {
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($title) . '</title><link rel="stylesheet" href="' . e(base_url()) . '/assets/ui.css">' . $extra . '</head><body>';
    $f = flash(); if ($f) echo '<div class="flash ' . e($f[1]) . '">' . e($f[0]) . '</div>';
}
function page_foot(): void { echo '</body></html>'; }

/* En el sitio de prueba no se compra ni se paga: es solo para probar lo nuevo. */
if (IS_TEST_SITE && in_array(basename((string)($_SERVER['SCRIPT_NAME'] ?? '')), ['buy.php', 'renew.php', 'setup.php', 'forgot.php', 'reset.php', 'mp_return.php', 'mp_webhook.php', 'paypal_return.php', 'cancel.php', 'thanks.php'], true)) {
    http_response_code(403);
    echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><body style="font:16px system-ui;padding:40px;max-width:520px;margin:auto"><h2>Sitio de prueba</h2><p>Acá no se compra ni se paga. Para eso usá <a href="https://inglesparalavida.estrategia.site">inglesparalavida.estrategia.site</a>.</p><p><a href="/login.php">Ingresar a la prueba</a></p>';
    exit;
}
