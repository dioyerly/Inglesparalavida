<?php
require dirname(__DIR__) . '/lib/bootstrap.php';
function admin_user(): ?array { $id = (int)($_SESSION['aid'] ?? 0); return $id ? row('SELECT * FROM admins WHERE id=?', [$id]) : null; }
function require_admin(): array { $a = admin_user(); if (!$a) redirect(base_url() . '/admin/login.php'); return $a; }
function admin_head(string $title, string $on): void {
    $b = e(base_url()); $v = @filemtime(dirname(__DIR__) . '/assets/admin.css') ?: 1;
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . e($title) . ' · Admin</title>'
       . '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;800;900&family=DM+Sans:wght@400;500;700&display=swap">'
       . '<link rel="stylesheet" href="' . $b . '/assets/ui.css"><link rel="stylesheet" href="' . $b . '/assets/admin.css?v=' . $v . '"></head><body class="adm">';
    $nav = ['index' => ['📊', 'Resumen'], 'users' => ['🎓', 'Alumnos'], 'estrategias' => ['✉️', 'Estrategias'], 'web' => ['🌐', 'La página'], 'waitlist' => ['📮', 'Lista de espera'],
            'payments' => ['💳', 'Pagos'], 'gifts' => ['🎁', 'Regalos'], 'comments' => ['💬', 'Comentarios'], 'settings' => ['⚙️', 'Ajustes'], 'password' => ['🔑', 'Contraseña']];
    echo '<aside class="side"><a class="brand" href="' . $b . '/admin/"><span>🇬🇧</span><b><em>Inglés</em> para la vida</b><small>Panel</small></a><nav>';
    foreach ($nav as $k => $l) echo '<a class="' . ($on === $k ? 'on' : '') . '" href="' . $b . '/admin/' . ($k === 'index' ? '' : $k . '.php') . '"><i>' . $l[0] . '</i>' . e($l[1]) . '</a>';
    echo '<a href="' . $b . '/admin/login.php?out=1"><i>🚪</i>Salir</a></nav></aside><main class="main">';
    $f = flash(); if ($f) echo '<div class="flash ' . e($f[1]) . '">' . e($f[0]) . '</div>';
}
function admin_foot(): void { echo '</main>'; page_foot(); }
