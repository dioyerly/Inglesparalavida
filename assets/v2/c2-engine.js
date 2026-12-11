/* Inglés para la vida · curso v2 (motor)
   Toma el curso original, le agrega tarjetas de enseñanza y lecciones nuevas, y lo aplica solo si la persona aceptó la nueva versión.
   El curso original no se toca: se conserva en C2.orig y todo lo nuevo lleva ids nuevos, para no perder el avance. */
(function () {
  'use strict';
  if (typeof COURSE === 'undefined' || typeof BANK === 'undefined') return;
  /* copia profunda que conserva expresiones regulares y funciones (los correctores de las tarjetas las usan) */
  const clone = v => Array.isArray(v) ? v.map(clone) : (v && typeof v === 'object' && Object.getPrototypeOf(v) === Object.prototype) ? Object.fromEntries(Object.entries(v).map(([k, x]) => [k, clone(x)])) : v;
  /* corrección: el corrector de respuestas libres antepone un espacio, así que una regla que empieza con ^ nunca coincidía */
  Object.values(COURSE).forEach(L => L.forEach(l => l.cards.forEach(c => {
    if (c.free instanceof RegExp && c.free.source[0] === '^') { const re = c.free; c.free = low => re.test(String(low).trim()); }
  })));
  const C2 = window.C2 = { orig: clone(COURSE), add: {}, lessons: [], applied: false, ver: 2, clone };
  const NOQ = ['teach', 'fact', 'dialog', 'chat', 'mission', 'cando'];

  /* "en ; es ; emoji ; pronunciación" por línea */
  C2.E = txt => txt.trim().split('\n').map(l => l.split(';').map(s => s.trim())).filter(a => a[0]);
  const pickSpread = (arr, n) => { const r = [], step = arr.length / n; for (let i = 0; i < n; i++) r.push(arr[Math.floor(i * step) % arr.length]); return r.filter((v, i, a) => a.indexOf(v) === i); };
  const others = (pool, it, n) => pool.filter(p => p !== it).slice().sort((a, b) => ((a[0].length * 7 + it[0].length) % 5) - ((b[0].length * 7 + it[0].length) % 5)).slice(0, n);
  const strip = en => en.replace(/^(a|an|the)\s+/i, '');

  /* Genera ejercicios a partir de una lista de palabras: todo lo que se pregunta se enseñó en la misma lección. */
  C2.quiz = function (pool, o) {
    o = o || {}; const out = [];
    const A = pickSpread(pool, Math.min(4, pool.length)), B = pickSpread(pool.slice().reverse(), Math.min(3, pool.length));
    A.slice(0, 2).forEach(w => { const d = others(pool, w, 2); out.push({ t: 'mc', sk: 'vocab', q: `«${w[0]}» significa…`, o: [w[1], ...d.map(x => x[1])], a: 0, e: `${w[0]} = ${w[1]}.` }); });
    B.slice(0, 2).forEach(w => { const d = others(pool, w, 2); out.push({ t: 'mc', sk: 'vocab', q: `¿Cómo se dice «${w[1]}» en inglés?`, o: [w[0], ...d.map(x => x[0])], a: 0, e: `${w[1]} = ${w[0]}.` }); });
    B.slice(0, 2).forEach(w => { const d = others(pool, w, 2); out.push({ t: 'listen', sk: 'comp', say: w[0], q: '¿Qué escuchaste?', o: [w[0], ...d.map(x => x[0])], a: 0, e: `${w[0]} = ${w[1]}.` }); });
    out.push({ t: 'match', sk: 'vocab', pairs: pickSpread(pool, Math.min(4, pool.length)).map(w => [w[0], w[1]]) });
    A.slice(2, 4).concat(B.slice(2)).forEach(w => { const acc = [w[0]]; if (strip(w[0]) !== w[0]) acc.push(strip(w[0])); out.push({ t: 'type', sk: 'vocab', q: `Escribe en inglés: ${w[1]}`, acc, e: `${w[1]} se dice «${w[0]}».` }); });
    (o.sentences || []).forEach(s => { out.push({ t: 'build', sk: 'gram', es: s[0], ans: s[1], w: s[1].split(' ').concat((s[2] || '').split(' ').filter(Boolean)), e: s[3] || '' }); });
    (o.tf || []).forEach(s => out.push({ t: 'tf', sk: 'gram', q: s[0], a: !!s[1], e: s[2] || '' }));
    (o.mc || []).forEach(s => out.push({ t: 'mc', sk: s[4] || 'gram', q: s[0], o: s[1], a: s[2], e: s[3] || '' }));
    (o.type || []).forEach(s => out.push({ t: 'type', sk: 'gram', q: s[0], acc: s[1], e: s[2] || '' }));
    return out;
  };
  /* lección nueva: tarjetas de enseñanza + ejercicios. Orden: enseña, practica, enseña más, practica. */
  C2.lesson = function (spec) {
    const cards = [];
    const teach = (spec.teach || []).map(t => ({ t: 'teach', title: t.title, lead: t.lead, ex: C2.E(t.ex || ''), why: t.why, tip: t.tip, extra: t.extra }));
    const pool = spec.pool || teach.flatMap(t => t.ex).filter(x => x[2] !== '💬');
    const q = C2.quiz(pool, spec);
    const half = Math.ceil(teach.length / 2);
    teach.slice(0, half).forEach(t => cards.push(t));
    q.slice(0, Math.ceil(q.length / 2)).forEach(c => cards.push(c));
    teach.slice(half).forEach(t => cards.push(t));
    q.slice(Math.ceil(q.length / 2)).forEach(c => cards.push(c));
    if (spec.fact) cards.splice(Math.min(3, cards.length), 0, { t: 'fact', fl: spec.fact[0], title: '¿Sabías que…?', body: spec.fact[1] });
    return { id: spec.id, icon: spec.icon, t: spec.t, cards, nuevo: true };
  };

  /* ---------- armar el curso nuevo a partir del original ---------- */
  C2.build = function () {
    const base = clone(C2.orig), res = {};
    Object.keys(base).forEach(u => {
      const L = base[u].map(l => {
        const extra = C2.add[l.id];
        if (extra) {
          extra.forEach((x, n) => {
            const card = { t: 'teach', title: x.title, lead: x.lead, ex: C2.E(x.ex), why: x.why, tip: x.tip, extra: x.extra, id: l.id + '_n' + n, lid: l.id, u: +u, nuevo: true };
            let at = l.cards.findIndex(c => NOQ.indexOf(c.t) < 0);   // por defecto: justo antes del primer ejercicio
            if (at < 0) at = l.cards.length;
            if (typeof x.after === 'number') { const ref = l.cards.findIndex(c => c.id === l.id + '_' + x.after); if (ref >= 0) at = ref + 1; }
            while (l.cards[at] && l.cards[at].nuevo) at++;            // mantiene el orden en que se escribieron
            l.cards.splice(at, 0, card);
          });
        }
        return l;
      });
      res[u] = L;
    });
    C2.lessons.forEach(nl => {
      const u = String(nl.u), L = res[u]; if (!L) return;
      let i = nl.before ? L.findIndex(l => l.id === nl.before) : (nl.after ? L.findIndex(l => l.id === nl.after) + 1 : L.length - 1);
      if (i < 0) i = L.length - 1;
      const l = C2.lesson(nl); l.cards.forEach((c, k) => { if (!c.id) c.id = l.id + '_' + k; c.lid = l.id; c.u = +u; });
      L.splice(i, 0, l);
    });
    return res;
  };
  C2.apply = function (on) {
    const src = on ? C2.build() : clone(C2.orig);
    Object.keys(BANK).forEach(k => delete BANK[k]);
    Object.keys(src).forEach(u => {
      COURSE[u].length = 0;
      src[u].forEach(l => {
        l.cards.forEach((c, i) => { if (!c.id) c.id = l.id + '_' + i; c.lid = l.id; c.u = +u; if (NOQ.indexOf(c.t) < 0) BANK[c.id] = c; });
        COURSE[u].push(l);
      });
    });
    C2.applied = !!on;
  };
  C2.hasProgress = () => { try { return Object.keys(S.lessons || {}).length > 0 || Object.keys(S.exams || {}).length > 0 || (S.xp || 0) > 0; } catch (e) { return false; } };
})();
