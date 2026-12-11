<?php
function ensure_schema(): void {
    $my = is_mysql();
    $id = $my ? 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $eng = $my ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4' : '';
    $txt = $my ? 'MEDIUMTEXT' : 'TEXT';
    $t = [
 "CREATE TABLE IF NOT EXISTS settings (k VARCHAR(64) PRIMARY KEY, v TEXT)$eng",
 "CREATE TABLE IF NOT EXISTS admins (id $id, email VARCHAR(190) NOT NULL UNIQUE, pass_hash VARCHAR(255) NOT NULL, created INT NOT NULL)$eng",
 "CREATE TABLE IF NOT EXISTS users (id $id, email VARCHAR(190) NOT NULL UNIQUE, name VARCHAR(120) NOT NULL, pass_hash VARCHAR(255) NOT NULL,
   created INT NOT NULL, access_until INT NOT NULL DEFAULT 0, last_login INT NOT NULL DEFAULT 0, progress_json $txt, progress_updated INT NOT NULL DEFAULT 0)$eng",
 "CREATE TABLE IF NOT EXISTS orders (id $id, user_id INT NOT NULL, provider VARCHAR(16) NOT NULL, product VARCHAR(16) NOT NULL,
   amount DECIMAL(12,2) NOT NULL, currency VARCHAR(8) NOT NULL, status VARCHAR(16) NOT NULL DEFAULT 'pending', provider_ref VARCHAR(80) NOT NULL DEFAULT '',
   created INT NOT NULL, paid_at INT NOT NULL DEFAULT 0, months INT NOT NULL DEFAULT 4)$eng",
 "CREATE TABLE IF NOT EXISTS login_attempts (id $id, k VARCHAR(255) NOT NULL, t INT NOT NULL)$eng",
 "CREATE TABLE IF NOT EXISTS comments (id $id, name VARCHAR(60) NOT NULL, body VARCHAR(700) NOT NULL, rating INT NOT NULL DEFAULT 5,
   status VARCHAR(10) NOT NULL DEFAULT 'pending', created INT NOT NULL, ip_hash VARCHAR(64) NOT NULL DEFAULT '')$eng",
 "CREATE TABLE IF NOT EXISTS resets (id $id, user_id INT NOT NULL, token_hash VARCHAR(64) NOT NULL, expires INT NOT NULL)$eng",
 "CREATE TABLE IF NOT EXISTS waitlist (id $id, email VARCHAR(190) NOT NULL UNIQUE, created INT NOT NULL, ip_hash VARCHAR(64) NOT NULL DEFAULT '')$eng",
 "CREATE TABLE IF NOT EXISTS hits (id $id, day CHAR(10) NOT NULL, ts INT NOT NULL, ev VARCHAR(24) NOT NULL, path VARCHAR(120) NOT NULL DEFAULT '', src VARCHAR(24) NOT NULL DEFAULT '', ref VARCHAR(120) NOT NULL DEFAULT '', vid VARCHAR(40) NOT NULL DEFAULT '', mobile INT NOT NULL DEFAULT 0)$eng",
 "CREATE TABLE IF NOT EXISTS mail_log (id $id, user_id INT NOT NULL DEFAULT 0, email VARCHAR(190) NOT NULL, segment VARCHAR(24) NOT NULL, ts INT NOT NULL, ok INT NOT NULL DEFAULT 1)$eng",
    ];
    foreach ($t as $sql) db()->exec($sql);
    $defaults = ['app_name' => 'Inglés para la vida', 'access_months' => '4', 'price_usd' => '29', 'price_ars' => '30000', 'mp_currency' => 'ARS',
        'paypal_enabled' => '0', 'paypal_mode' => 'sandbox', 'mp_enabled' => '0', 'a2_enabled' => '0', 'a2_deadline' => '2027-04-01'];
    foreach ($defaults as $k => $v) if (!row('SELECT k FROM settings WHERE k=?', [$k])) q('INSERT INTO settings (k, v) VALUES (?, ?)', [$k, $v]);
}
