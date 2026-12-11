<?php
require __DIR__ . '/_auth.php'; require_admin();
require_once dirname(__DIR__) . '/lib/schema.php'; ensure_schema();
if (($_GET['csv'] ?? '') === '1') {
    header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="lista-de-espera.csv"');
    $o = fopen('php://output', 'w'); fputcsv($o, ['email', 'fecha']);
    foreach (rows('SELECT email, created FROM waitlist ORDER BY id') as $r) fputcsv($o, [$r['email'], date('Y-m-d H:i', (int)$r['created'])]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'del') { q('DELETE FROM waitlist WHERE id=?', [$id]); flash('Email eliminado.'); }
    redirect(base_url() . '/admin/waitlist.php');
}
$list = rows('SELECT * FROM waitlist ORDER BY id DESC LIMIT 1000');
admin_head('Lista de espera', 'waitlist'); ?>
<h1>Lista de espera</h1><p class="mut">Personas que dejaron su email en la landing para que les avises cuando la app esté disponible. Total: <b><?= count($list) ?></b> · <a href="<?= e(base_url()) ?>/admin/waitlist.php?csv=1">Descargar CSV</a></p>
<div class="card" style="overflow-x:auto"><table><tr><th>Fecha</th><th>Email</th><th></th></tr>
<?php foreach ($list as $r): ?><tr><td><?= e(date('d/m/Y H:i', (int)$r['created'])) ?></td><td><?= e($r['email']) ?></td>
<td><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn sm red" name="action" value="del">Eliminar</button></form></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="3" class="mut">Todavía nadie dejó su email.</td></tr><?php endif; ?></table></div>
<?php admin_foot();
