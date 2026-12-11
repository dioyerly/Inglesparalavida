<?php
require dirname(__DIR__) . '/lib/bootstrap.php';
function admin_user(): ?array { $id = (int)($_SESSION['aid'] ?? 0); return $id ? row('SELECT * FROM admins WHERE id=?', [$id]) : null; }
function require_admin(): array { $a = admin_user(); if (!$a) redirect(base_url() . '/admin/login.php'); return $a; }
function admin_head(string $title, string $on): void {
    page_head($title . ' · Admin');
    echo '<div class="wrap wide"><div class="logo"><b>Admin</b> ' . e(setting('app_name', 'Inglés para la vida')) . '</div><div class="nav">';
    foreach (['index' => 'Resumen', 'settings' => 'Ajustes y pagos', 'users' => 'Usuarios', 'payments' => 'Pagos', 'gifts' => 'Regalos', 'comments' => 'Comentarios', 'waitlist' => 'Lista de espera', 'password' => 'Mi contraseña'] as $k => $l)
        echo '<a class="' . ($on === $k ? 'on' : '') . '" href="' . e(base_url()) . '/admin/' . ($k === 'index' ? '' : $k . '.php') . '">' . e($l) . '</a>';
    echo '<a href="' . e(base_url()) . '/admin/login.php?out=1">Salir</a></div>';
}
function admin_foot(): void { echo '</div>'; page_foot(); }
