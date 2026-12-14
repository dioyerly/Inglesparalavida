<?php
require __DIR__ . '/_auth.php'; require_admin();
require_once dirname(__DIR__) . '/lib/schema.php'; ensure_schema();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $id = (int)($_POST['id'] ?? 0); $a = (string)($_POST['action'] ?? '');
    if ($a === 'ok') { q("UPDATE comments SET status='ok' WHERE id=?", [$id]); flash('Comentario publicado.'); }
    elseif ($a === 'hide') { q("UPDATE comments SET status='pending' WHERE id=?", [$id]); flash('Comentario oculto.'); }
    elseif ($a === 'all') { q("UPDATE comments SET status='ok' WHERE status<>'ok'"); flash('Se publicaron todos los comentarios.'); }
    elseif ($a === 'del') { q('DELETE FROM comments WHERE id=?', [$id]); flash('Comentario eliminado.'); }
    redirect(base_url() . '/admin/comments.php');
}
$list = rows('SELECT * FROM comments ORDER BY (status=\'pending\') DESC, id DESC LIMIT 200');
admin_head('Comentarios', 'comments'); ?>
<h1>Comentarios</h1><p class="mut">Los comentarios nuevos se publican solos en la landing. Si alguno no te gusta, ocúltalo o elimínalo.</p>
<?php $np = count(array_filter($list, fn($c) => $c['status'] !== 'ok')); if ($np): ?><form method="post" class="card row" style="justify-content:space-between"><?= csrf_field() ?><span><b><?= $np ?></b> comentario<?= $np === 1 ? '' : 's' ?> sin publicar (de antes del cambio u ocultos).</span><button class="btn sm" name="action" value="all">Publicar todos</button></form><?php endif; ?>
<div class="card" style="overflow-x:auto"><table><tr><th>Fecha</th><th>Nombre</th><th>★</th><th>Comentario</th><th>Estado</th><th></th></tr>
<?php foreach ($list as $c): ?><tr><td><?= e(date('d/m/Y H:i', (int)$c['created'])) ?></td><td><?= e($c['name']) ?></td><td><?= (int)$c['rating'] ?></td><td style="max-width:360px"><?= e($c['body']) ?></td>
<td><span class="pill <?= $c['status'] === 'ok' ? 'ok' : 'warn' ?>"><?= $c['status'] === 'ok' ? 'publicado' : 'pendiente' ?></span></td>
<td style="white-space:nowrap"><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
<?php if ($c['status'] === 'ok'): ?><button class="btn sm ghost" name="action" value="hide">Ocultar</button><?php else: ?><button class="btn sm" name="action" value="ok">Publicar</button><?php endif; ?>
<button class="btn sm red" name="action" value="del" onclick="return confirm('¿Eliminar este comentario?')">Eliminar</button></form></td></tr>
<?php endforeach; if (!$list): ?><tr><td colspan="6" class="mut">Todavía no hay comentarios.</td></tr><?php endif; ?></table></div>
<?php admin_foot();
