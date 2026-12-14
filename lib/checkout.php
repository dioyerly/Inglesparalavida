<?php
/* Inicia el pago de un usuario con el proveedor elegido y redirige a su pantalla de pago. */
function start_checkout(array $u, string $provider): never {
    if (!in_array($provider, ['paypal', 'mp'], true) || !provider_ready($provider)) { flash('Ese medio de pago no está disponible por ahora.', 'err'); redirect($_SERVER['HTTP_REFERER'] ?? base_url() . '/renew.php'); }
    $o = create_order((int)$u['id'], $provider);
    $url = $provider === 'paypal' ? paypal_start($o) : mp_start($o, $u);
    if (!$url) {
        q("UPDATE orders SET status='failed' WHERE id=?", [$o['id']]);
        flash('No se pudo iniciar el pago. Inténtalo de nuevo en unos minutos.', 'err');
        redirect(base_url() . ((current_user() && access_state($u) !== 'none') ? '/renew.php' : '/buy.php'));
    }
    redirect($url);
}
const OFFER_END = '2026-12-31 23:59:59';      // fin de la oferta de Navidad (hora de Argentina)
const OFFER_OLD_ARS = 32700;                 // precio de lista que se muestra tachado
function offer_end_ts(): int { return (new DateTimeImmutable(OFFER_END, new DateTimeZone('America/Argentina/Buenos_Aires')))->getTimestamp(); }
function offer_active(): bool { return time() < offer_end_ts(); }

function pay_buttons(): string {
    $h = '';
    if (provider_ready('mp')) { $p = price_for('mp'); $h .= '<button class="mp" name="provider" value="mp">Pagar con Mercado Pago · ' . e($p['currency']) . ' ' . e(number_format($p['amount'], 0, ',', '.')) . '<small>tarjeta, débito o dinero en cuenta</small></button>'; }
    if (provider_ready('paypal')) { $p = price_for('paypal'); $h .= '<button class="pp" name="provider" value="paypal">Pagar con PayPal · ' . e($p['currency']) . ' ' . e(rtrim(rtrim(number_format($p['amount'], 2, '.', ''), '0'), '.')) . '<small>desde cualquier país</small></button>'; }
    return $h ? '<div class="pay">' . $h . '</div>' : '<p class="note">Los pagos todavía no están habilitados.</p>';
}

/* Página de pago con el diseño de la landing: Lazzy, oferta con cuenta regresiva y consultas por email. */
function checkout_page(string $title, string $kick, string $h1, string $lead, string $formHtml, string $topLinks = ''): void {
    $b = e(base_url()); $v = @filemtime(dirname(__DIR__) . '/assets/checkout.css') ?: 1;
    $months = (int)setting('access_months', '4');
    $mp = provider_ready('mp') ? price_for('mp') : null;
    $mail = 'estrategia.datos@estrategia.site';
    $mailto = 'mailto:' . $mail . '?subject=' . rawurlencode('Consulta sobre Inglés para la vida') . '&body=' . rawurlencode("Hola, tengo una consulta sobre el curso:\n\n");
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title>' . e($title) . ' · Inglés para la vida</title>'
       . '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wght@700;800;900&family=DM+Sans:wght@400;500;700&display=swap">'
       . '<link rel="stylesheet" href="' . $b . '/assets/checkout.css?v=' . $v . '"><meta name="theme-color" content="#061030"></head><body class="ck">';
    echo '<header class="ck-top"><a class="brand" href="' . $b . '/"><em>Inglés</em> para la vida</a><nav class="links">' . $topLinks . '</nav></header>';
    $f = flash(); if ($f) echo '<div class="flash ' . e($f[1]) . '">' . e($f[0]) . '</div>';
    echo '<div class="ck-wrap"><section class="main"><span class="kick">' . $kick . '</span><h1>' . $h1 . '</h1><p class="lead">' . $lead . '</p>';
    if (offer_active() && $mp && $mp['currency'] === 'ARS' && OFFER_OLD_ARS > $mp['amount']) {
        $save = OFFER_OLD_ARS - (int)$mp['amount']; $pct = (int)round($save / OFFER_OLD_ARS * 100);
        echo '<div class="offer"><div class="tag">🎄 Oferta de Navidad · −' . $pct . '%</div><div class="row"><div class="price"><s>$' . number_format(OFFER_OLD_ARS, 0, ',', '.') . '</s><b>$' . e(number_format($mp['amount'], 0, ',', '.')) . '</b><small>ARS</small><br><span class="save">Ahorras $' . number_format($save, 0, ',', '.') . '</span></div>'
           . '<div class="cd" id="cd" data-end="' . (offer_end_ts() * 1000) . '"><div><b id="cd-d">–</b><span>días</span></div><div><b id="cd-h">–</b><span>horas</span></div><div><b id="cd-m">–</b><span>min</span></div></div></div>'
           . '<div class="until">⏳ El precio de oferta es solo hasta el <b>31 de diciembre de 2026</b>. Después vuelve a $' . number_format(OFFER_OLD_ARS, 0, ',', '.') . '.</div></div>';
    }
    echo $formHtml;
    echo '</section><aside class="side"><div class="lz"><img src="' . $b . '/assets/lazzy/persigue.webp" alt="Lazzy, el monstruo de la pereza" loading="lazy"><div class="bub">¿Lo vas a dejar para mañana? 😈</div></div>'
       . '<ul class="inc"><li><i>🎓</i><span><b>Inglés A1 completo:</b> 15 unidades y más de 160 lecciones, de cero.</span></li>'
       . '<li><i>🎮</i><span><b>11 juegos</b> dentro de las lecciones, con lo que estás aprendiendo.</span></li>'
       . '<li><i>✈️</i><span><b>Tu viaje del A1 al A2:</b> tarjeta de embarque, millas y un sello por unidad.</span></li>'
       . '<li><i>📮</i><span><b>100 palabras para la vida</b> en postales ilustradas.</span></li>'
       . '<li><i>🏅</i><span><b>Examen final y certificado</b> con tu nombre.</span></li>'
       . '<li><i>📱</i><span><b>' . $months . ' meses de acceso</b> desde el celular o la compu. Pago único, sin suscripción.</span></li></ul>'
       . '<div class="help"><p><b>¿Tienes dudas antes de pagar?</b><br>Escríbenos y te respondemos.<small>' . $mail . '</small></p><a class="mail" href="' . e($mailto) . '">✉️ Escribir una consulta</a></div>'
       . '</aside></div><footer class="ck-foot"><a href="' . $b . '/terminos.html">Términos</a> · <a href="' . $b . '/privacidad.html">Privacidad</a> · EstrategIA</footer>';
    echo '<script>(function(){var c=document.getElementById("cd");if(!c)return;var end=+c.dataset.end;function t(){var s=Math.max(0,Math.floor((end-Date.now())/1e3));document.getElementById("cd-d").textContent=Math.floor(s/86400);document.getElementById("cd-h").textContent=Math.floor(s%86400/3600);document.getElementById("cd-m").textContent=Math.floor(s%3600/60)}t();setInterval(t,30000)})();</script>';
    echo '</body></html>';
}
function checkout_legal(): string {
    return '<div class="trust"><span>🔒 Pago seguro</span><span>⚡ Acceso inmediato</span><span>↩️ 10 días para arrepentirte</span></div>'
         . '<p class="legal">Pago único, sin renovación automática. Al pagar aceptas los <a href="terminos.html" target="_blank">términos y condiciones</a> y la <a href="privacidad.html" target="_blank">política de privacidad</a>.</p>';
}
