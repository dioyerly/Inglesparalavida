<?php
/* Panel admin: actividad de alumnos, segmentos y gráficos (SVG sin librerías externas). */

const SEGMENTS = [
    'constante'   => ['Constantes',        '🔥', '#1F9E7A', 'Estudiaron 3 días o más en la última semana.'],
    'activo'      => ['Activos',           '✅', '#23408F', 'Estudiaron en los últimos 3 días, pero no tan seguido.'],
    'riesgo'      => ['En riesgo',         '⚠️', '#F4C15A', 'Hace 4 a 7 días que no estudian. Es el mejor momento para escribirles.'],
    'abandonando' => ['Abandonando',       '🧊', '#ff3b57', 'Hace 8 a 20 días que no estudian.'],
    'perdido'     => ['Inactivos',         '💤', '#8a93ad', 'Más de 20 días sin estudiar.'],
    'sin_empezar' => ['No empezaron',      '🚪', '#B07A00', 'Tienen acceso pero nunca hicieron una lección.'],
    'nuevo'       => ['Recién llegados',   '🆕', '#7c5cff', 'Se registraron hace menos de 3 días y todavía no estudiaron.'],
];

function day_key(int $ts): string { return date('Y-m-d', $ts); }
function days_ago_str(?string $d): string {
    if (!$d) return 'nunca';
    $n = (int)floor((strtotime(date('Y-m-d')) - strtotime($d)) / 86400);
    return $n <= 0 ? 'hoy' : ($n === 1 ? 'ayer' : "hace $n días");
}

/* Lee el progreso guardado por la app y calcula la actividad de un alumno. */
function user_activity(array $u): array {
    $s = $u['progress_json'] ? (json_decode((string)$u['progress_json'], true) ?: []) : [];
    $days = is_array($s['days'] ?? null) ? $s['days'] : [];
    $study = array_keys(array_filter($days, fn($v) => (float)$v > 0)); sort($study);
    $last = $study ? end($study) : null;
    $today = strtotime(date('Y-m-d'));
    $inLast = function (int $n) use ($study, $today) { $from = date('Y-m-d', $today - ($n - 1) * 86400); return count(array_filter($study, fn($d) => $d >= $from)); };
    $since = $last ? (int)floor(($today - strtotime($last)) / 86400) : null;
    $streak = 0; $d = $today; if (!isset($days[date('Y-m-d', $d)])) $d -= 86400;
    while (isset($days[date('Y-m-d', $d)]) && (float)$days[date('Y-m-d', $d)] > 0) { $streak++; $d -= 86400; }
    $ps = progress_summary($u['progress_json']);
    $lessons = count($s['lessons'] ?? []);
    $created = (int)$u['created'];
    $w7 = $inLast(7);
    if (!$study && !$lessons) $seg = (time() - $created < 3 * 86400) ? 'nuevo' : 'sin_empezar';
    elseif ($w7 >= 3) $seg = 'constante';
    elseif ($since !== null && $since <= 3) $seg = 'activo';
    elseif ($since !== null && $since <= 7) $seg = 'riesgo';
    elseif ($since !== null && $since <= 20) $seg = 'abandonando';
    else $seg = 'perdido';
    // unidad en la que está (primera no aprobada)
    $ex = $s['exams'] ?? []; $cur = 15; for ($i = 1; $i <= 15; $i++) if ((int)($ex[(string)$i] ?? 0) < 80) { $cur = $i; break; }
    $lz = $s['lz'] ?? [];
    return ['seg' => $seg, 'last' => $last, 'since' => $since, 'w7' => $w7, 'w30' => $inLast(30), 'streak' => $streak, 'days' => $days,
        'units' => $ps['units'], 'xp' => $ps['xp'], 'lessons' => $lessons, 'secs' => $ps['secs'], 'unit_now' => $cur,
        'eaten' => count($lz['eaten'] ?? []), 'cv' => $s['v2']['cv'] ?? null, 'from' => $s['v2']['from'] ?? '', 'final' => $ps['final'],
        'name' => $u['name'] ?: ($ps['name'] ?? '')];
}

/* Todos los alumnos con acceso activo, con su actividad calculada. */
function active_students(): array {
    $out = [];
    foreach (rows('SELECT id, email, name, created, access_until, last_login, progress_json, progress_updated FROM users WHERE access_until>? ORDER BY id DESC', [time()]) as $u) {
        $a = user_activity($u); $a['id'] = (int)$u['id']; $a['email'] = $u['email']; $a['until'] = (int)$u['access_until']; $a['created'] = (int)$u['created']; $a['last_login'] = (int)$u['last_login'];
        $a['left'] = max(0, (int)ceil(((int)$u['access_until'] - time()) / 86400));
        $out[] = $a;
    }
    return $out;
}

function seg_pill(string $k): string { $s = SEGMENTS[$k] ?? ['—', '', '#999']; return '<span class="seg" style="--c:' . $s[2] . '">' . $s[1] . ' ' . e($s[0]) . '</span>'; }

/* ---------- gráficos SVG ---------- */
function svg_bars(array $vals, array $labels, string $color = '#D2102E', int $h = 170, ?array $vals2 = null, string $color2 = '#F4C15A'): string {
    $n = max(1, count($vals)); $max = max(1, max($vals ?: [0]), $vals2 ? max($vals2) : 0);
    $w = 640; $pad = 26; $bw = ($w - $pad) / $n; $ih = $h - 26;
    $o = '<svg class="chart" viewBox="0 0 ' . $w . ' ' . $h . '" preserveAspectRatio="none" role="img">';
    foreach ([0.5, 1] as $g) { $y = $ih - $ih * $g + 4; $o .= '<line x1="' . $pad . '" x2="' . $w . '" y1="' . $y . '" y2="' . $y . '" class="gl"/><text x="0" y="' . ($y + 4) . '" class="ax">' . round($max * $g) . '</text>'; }
    foreach (array_values($vals) as $i => $v) {
        $bh = $v / $max * $ih; $x = $pad + $i * $bw + 2;
        $o .= '<rect x="' . round($x, 1) . '" y="' . round($ih - $bh + 4, 1) . '" width="' . round(max(2, $bw - ($vals2 ? $bw / 2 : 4)), 1) . '" height="' . round(max($v ? 2 : 0, $bh), 1) . '" rx="3" fill="' . $color . '"><title>' . e((string)($labels[$i] ?? '')) . ': ' . $v . '</title></rect>';
        if ($vals2) { $v2 = $vals2[$i] ?? 0; $bh2 = $v2 / $max * $ih; $o .= '<rect x="' . round($x + $bw / 2 - 2, 1) . '" y="' . round($ih - $bh2 + 4, 1) . '" width="' . round(max(2, $bw / 2 - 2), 1) . '" height="' . round(max($v2 ? 2 : 0, $bh2), 1) . '" rx="3" fill="' . $color2 . '"><title>' . e((string)($labels[$i] ?? '')) . ': ' . $v2 . '</title></rect>'; }
        if ($n <= 15 || $i % (int)ceil($n / 10) === 0) $o .= '<text x="' . round($x + $bw / 2 - 2, 1) . '" y="' . ($h - 4) . '" class="ax" text-anchor="middle">' . e((string)($labels[$i] ?? '')) . '</text>';
    }
    return $o . '</svg>';
}
function hbars(array $rows, int $total = 0): string { // [[label, value, color, link?]]
    $max = max(1, $total ?: max(array_column($rows, 1) ?: [1]));
    $o = '<div class="hb">';
    foreach ($rows as $r) {
        $pct = round($r[1] / $max * 100);
        $lab = isset($r[3]) ? '<a href="' . e($r[3]) . '">' . $r[0] . '</a>' : $r[0];
        $o .= '<div class="hbr"><span class="hbl">' . $lab . '</span><span class="hbt"><i style="width:' . $pct . '%;background:' . ($r[2] ?? '#D2102E') . '"></i></span><b>' . (int)$r[1] . '</b></div>';
    }
    return $o . '</div>';
}
function heat(array $days, int $n = 60): string { // calendario de actividad
    $o = '<div class="heat" title="Últimos ' . $n . ' días">'; $t = strtotime(date('Y-m-d'));
    for ($i = $n - 1; $i >= 0; $i--) { $k = date('Y-m-d', $t - $i * 86400); $v = (float)($days[$k] ?? 0); $l = $v <= 0 ? 0 : ($v < 15 ? 1 : ($v < 40 ? 2 : 3));
        $o .= '<i class="h' . $l . '" title="' . e(date('d/m', $t - $i * 86400)) . ': ' . (int)$v . ' millas"></i>'; }
    return $o . '</div>';
}
function last_days(int $n): array { $t = strtotime(date('Y-m-d')); $o = []; for ($i = $n - 1; $i >= 0; $i--) $o[] = date('Y-m-d', $t - $i * 86400); return $o; }

/* ---------- estrategias de mail por segmento ---------- */
function mail_templates(): array {
    return [
        'riesgo' => ['¿Seguimos, {nombre}? Lazzy ya se despertó 😈',
            "Hola, {nombre}:\n\nHace {dias} días que no entras a Inglés para la vida y Lazzy, el monstruo de la pereza, ya abrió un ojo 👀\n\nNo hace falta una hora: con 10 minutos hoy lo vuelves a dormir y sigues en la unidad {unidad}.\n\n👉 {link}\n\n¡Te esperamos!",
            'Escríbeles hoy: todavía tienen el hábito fresco. Un solo email corto, con un pedido chico (10 minutos).'],
        'abandonando' => ['{nombre}, Lazzy se está comiendo tus palabras 🍽️',
            "Hola, {nombre}:\n\nHace {dias} días que no estudias y Lazzy aprovechó para comerse algunas palabras que ya sabías.\n\nLa buena noticia: no perdiste nada de tu avance. Entra, juega un rato y las rescatas en un par de minutos.\n\nEstás en la unidad {unidad}. ¡Falta menos de lo que crees!\n\n👉 {link}",
            'Recuérdales lo que ya lograron y que no pierden nada. Si no vuelven en 5 días, un segundo email más corto.'],
        'perdido' => ['Te guardamos tu lugar, {nombre}',
            "Hola, {nombre}:\n\nTu curso sigue ahí, con todo tu avance guardado: {unidades} unidades aprobadas y {millas} millas.\n\nSi te cuesta arrancar, prueba esto: una sola lección hoy, sin presión. Después vemos.\n\n👉 {link}\n\nSi algo no te gustó de la app, respóndeme este email y me lo cuentas: me ayuda muchísimo.",
            'Tono suave y pide feedback: te sirve para saber por qué se fueron.'],
        'sin_empezar' => ['Tu primera lección te lleva 5 minutos, {nombre} ✈️',
            "Hola, {nombre}:\n\nYa tienes tu acceso a Inglés para la vida, pero todavía no hiciste tu primera lección.\n\nEmpezar es fácil: entra, toca la primera estación del mapa y en 5 minutos ya sabes saludar en inglés.\n\n👉 {link}\n\nConsejo: agrégala a la pantalla de inicio de tu celular para tenerla a mano.",
            'Muchos no empiezan porque no saben por dónde. Dales un primer paso concreto.'],
        'nuevo' => ['¡Bienvenido/a a bordo, {nombre}! ✈️',
            "Hola, {nombre}:\n\n¡Bienvenido/a a Inglés para la vida! Tu tarjeta de embarque ya está lista.\n\nTres consejos para aprovecharla:\n1. Estudia un poco cada día (con 10 minutos alcanza).\n2. Juega los juegos de cada lección: ahí se te queda el vocabulario.\n3. No dejes que Lazzy te alcance 😈\n\n👉 {link}",
            'Email de bienvenida: el primer día define si arrancan.'],
        'constante' => ['¡Vas volando, {nombre}! 🔥',
            "Hola, {nombre}:\n\n¡Qué constancia! Llevas {racha} días seguidos y ya vas por la unidad {unidad}.\n\nSigue así: cada unidad aprobada es un sello nuevo en tu pasaporte.\n\n¿Me ayudas con algo? Si te está gustando la app, deja tu comentario en la página o compártela con alguien que quiera aprender inglés 🙌\n\n👉 {link}",
            'Reconocimiento + pedido de reseña o recomendación. Son tus mejores embajadores.'],
        'activo' => ['Un empujoncito, {nombre} 💪',
            "Hola, {nombre}:\n\nVas muy bien. Si sumas un día más de estudio esta semana, Lazzy no te va a alcanzar ni de cerca.\n\nEstás en la unidad {unidad}.\n\n👉 {link}",
            'Ayúdalos a pasar a "Constantes": un objetivo semanal concreto.'],
        'vence' => ['Tu acceso vence en {vence} días, {nombre}',
            "Hola, {nombre}:\n\nTe aviso que tu acceso a Inglés para la vida vence en {vence} días. Tu avance no se pierde: si renuevas, sigues justo donde estás (unidad {unidad}).\n\n👉 {link}",
            'Avísales con 14 y con 3 días de anticipación.'],
    ];
}
function fill_template(string $t, array $a): string {
    $first = trim(explode(' ', trim((string)$a['name']))[0] ?? '') ?: 'hola';
    return strtr($t, ['{nombre}' => $first, '{dias}' => (string)($a['since'] ?? 0), '{unidad}' => (string)$a['unit_now'], '{unidades}' => (string)$a['units'],
        '{millas}' => (string)$a['xp'], '{racha}' => (string)$a['streak'], '{vence}' => (string)($a['left'] ?? ''), '{link}' => base_url() . '/app/']);
}
