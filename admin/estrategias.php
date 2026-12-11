<?php
require __DIR__ . '/_auth.php'; require_admin();
require_once dirname(__DIR__) . '/lib/schema.php'; ensure_schema();
require_once dirname(__DIR__) . '/lib/admin_stats.php';
$S = active_students(); $T = mail_templates();
$groups = [];
foreach ($S as $a) { $groups[$a['seg']][] = $a; if ($a['left'] <= 14) $groups['vence'][] = $a; }
$order = ['riesgo', 'abandonando', 'sin_empezar', 'perdido', 'vence', 'nuevo', 'activo', 'constante'];
$info = SEGMENTS + ['vence' => ['Vence pronto', '⏳', '#B07A00', 'Su acceso vence en 14 días o menos.']];
$recent = function (string $seg) { $r = row('SELECT MAX(ts) t, COUNT(*) n FROM mail_log WHERE segment=?', [$seg]); return $r && $r['t'] ? $r : null; };

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $seg = (string)($_POST['seg'] ?? '');
    if (!isset($T[$seg]) || empty($_POST['ok'])) { flash('Marca la casilla de confirmación para enviar.', 'err'); redirect(base_url() . '/admin/estrategias.php#' . $seg); }
    $subj = trim((string)($_POST['subject'] ?? $T[$seg][0])); $body = trim((string)($_POST['body'] ?? $T[$seg][1]));
    $sent = 0; $skip = 0; $fail = 0;
    foreach ($groups[$seg] ?? [] as $a) {
        if (row('SELECT id FROM mail_log WHERE user_id=? AND segment=? AND ok=1 AND ts>?', [$a['id'], $seg, time() - 5 * 86400])) { $skip++; continue; }
        $ok = send_mail($a['email'], fill_template($subj, $a), fill_template($body, $a));
        q('INSERT INTO mail_log (user_id, email, segment, ts, ok) VALUES (?,?,?,?,?)', [$a['id'], $a['email'], $seg, time(), $ok ? 1 : 0]);
        $ok ? $sent++ : $fail++;
    }
    flash("Enviados: $sent" . ($skip ? " · omitidos $skip (ya recibieron este email en los últimos 5 días)" : '') . ($fail ? " · fallaron $fail" : ''), $fail ? 'err' : 'ok');
    redirect(base_url() . '/admin/estrategias.php#' . $seg);
}
admin_head('Estrategias', 'estrategias'); ?>
<h1>Estrategias para que vuelvan y se queden ✉️</h1>
<p class="mut">Cada grupo tiene un email listo, con el estilo de la app. Puedes editarlo antes de enviar. Las palabras entre llaves ({nombre}, {dias}, {unidad}…) se reemplazan con los datos de cada alumno.</p>
<div class="tip">💡 <b>Ritmo recomendado:</b> bienvenida el día 1 · "En riesgo" a los 4 días sin estudiar · "Abandonando" a los 8 y otra vez a los 15 · "Inactivos" una vez por mes · aviso de vencimiento a los 14 y a los 3 días. Nadie recibe el mismo email dos veces en 5 días.</div>
<?php foreach ($order as $seg): $L = $groups[$seg] ?? []; $s = $info[$seg]; $t = $T[$seg]; $ex = $L[0] ?? ['name' => 'Alex', 'since' => 6, 'unit_now' => 3, 'units' => 2, 'xp' => 420, 'streak' => 5, 'left' => 10]; $r = $recent($seg); ?>
<div class="card" id="<?= $seg ?>">
  <h3><span><?= $s[1] ?> <?= e($s[0]) ?> · <?= count($L) ?> alumno<?= count($L) === 1 ? '' : 's' ?></span><small><?= $r ? 'Último envío: ' . e(date('d/m/Y H:i', (int)$r['t'])) : 'Sin envíos todavía' ?></small></h3>
  <p class="mut" style="margin:0 0 8px"><?= e($s[3]) ?></p>
  <div class="tip"><?= e($t[2]) ?></div>
  <div class="cols">
    <form method="post"><?= csrf_field() ?><input type="hidden" name="seg" value="<?= $seg ?>">
      <label>Asunto</label><input type="text" name="subject" value="<?= e($t[0]) ?>">
      <label>Mensaje</label><textarea name="body" rows="9"><?= e($t[1]) ?></textarea>
      <?php if ($L): ?><label style="display:flex;gap:8px;align-items:center;font-weight:600"><input type="checkbox" name="ok" value="1" style="width:auto"> Confirmo enviar a <?= count($L) ?> alumno<?= count($L) === 1 ? '' : 's' ?></label>
      <div class="row" style="margin-top:8px"><button class="btn sm">Enviar email</button>
      <button type="button" class="btn sm ghost" onclick="cp(this,<?= e(json_encode(implode(', ', array_column($L, 'email')))) ?>)">Copiar emails</button>
      <a class="btn sm ghost" href="users.php?<?= $seg === 'vence' ? 'sort=left' : 'seg=' . $seg ?>&csv=1">⬇ CSV</a></div><?php else: ?><p class="mut">No hay alumnos en este grupo ahora.</p><?php endif; ?>
    </form>
    <div><label>Así le llega a <?= e(trim(explode(' ', (string)$ex['name'])[0]) ?: 'un alumno') ?></label><div class="tpl"><b><?= e(fill_template($t[0], $ex)) ?></b><?= e(fill_template($t[1], $ex)) ?></div></div>
  </div>
</div>
<?php endforeach; ?>
<p class="mut" style="font-size:13px">Los emails salen desde tu servidor. Si no llegan o caen en spam, revisa en Ajustes el remitente o usa "Copiar emails" para enviarlos desde tu correo (pégalos en CCO).</p>
<script>function cp(b,t){(navigator.clipboard?navigator.clipboard.writeText(t):Promise.reject()).then(()=>{b.textContent='¡Copiados!'}).catch(()=>{prompt('Copia los emails:',t)})}</script>
<?php admin_foot();
