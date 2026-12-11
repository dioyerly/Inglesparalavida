/* Inglés para la vida · v2 "Tu inglés es un viaje"
   Capa nueva encima del curso: no cambia lecciones, exámenes ni repasos.
   Agrega: mapa de metro, Lazzy, millas, sellos, pasaporte, diario, 100 palabras, juegos y misión semanal.
   Todo lo nuevo se guarda dentro del mismo progreso del alumno (S.lz, S.v2, S.w100, S.diary). */
(function () {
  'use strict';
  if (typeof S === 'undefined' || typeof UNITS === 'undefined') return;
  const BASE = (window.IPV2_ASSETS || 'assets').replace(/\/$/, '');
  const LZ = n => BASE + '/lazzy/' + n + '.webp';
  const today = () => dkey();
  const $$ = s => [...document.querySelectorAll(s)];

  /* ---------- estado nuevo ---------- */
  S.lz = Object.assign({ pace: 4, intro: false, eaten: [], ateOn: null, behind: false, beatOn: null }, S.lz || {});
  S.v2 = Object.assign({ mis: {}, games: {}, unitDates: {}, cards: {} }, S.v2 || {});
  S.w100 = S.w100 || {};
  S.diary = S.diary || {};

  /* ---------- colores de unidad: los de la marca ---------- */
  const UC = ['#0A1A3F', '#D2102E', '#1F9E7A', '#23408F', '#B8862B'];
  UNITS.forEach((u, i) => { u.c = UC[i % UC.length]; });
  const STATIONS = ['Baker Street', 'Oxford Circus', 'Covent Garden', 'Piccadilly Circus', 'Camden Town', "King's Cross", 'Notting Hill',
    'Westminster', 'Paddington', 'Greenwich', 'Victoria', 'Waterloo', 'Tower Hill', 'London Bridge', 'Heathrow'];

  /* ---------- 100 palabras para la vida (A1) ---------- */
  const W100 = [
    { t: 'En casa', e: '🏠', w: [['Bed', 'Cama', '🛏️', 'I make my bed every morning.'], ['Chair', 'Silla', '🪑', 'Sit on the chair, please.'], ['Table', 'Mesa', '🍽️', 'The keys are on the table.'], ['Lamp', 'Lámpara', '💡', 'Turn on the lamp.'], ['Keys', 'Llaves', '🔑', 'I lost my keys.'], ['Phone', 'Teléfono', '📱', 'I need to charge my phone.'], ['Bag', 'Bolso', '👜', 'My bag is red.'], ['Wallet', 'Billetera', '👛', 'Where is my wallet?'], ['Glasses', 'Anteojos', '👓', 'I need my glasses to read.'], ['Watch', 'Reloj', '⌚', 'My watch is new.']] },
    { t: 'El desayuno', e: '🥐', w: [['Bread', 'Pan', '🍞', 'I eat bread in the morning.'], ['Eggs', 'Huevos', '🥚', 'I like eggs for breakfast.'], ['Cheese', 'Queso', '🧀', 'Cheese and bread, please.'], ['Butter', 'Manteca', '🧈', 'Can you pass the butter?'], ['Milk', 'Leche', '🥛', 'Coffee with milk, please.'], ['Coffee', 'Café', '☕', 'I drink coffee every day.'], ['Tea', 'Té', '🍵', 'Do you want tea?'], ['Juice', 'Jugo', '🧃', 'My favorite drink is orange juice.'], ['Water', 'Agua', '💧', 'Can I have a glass of water?'], ['Fruit', 'Fruta', '🍎', 'I love fresh fruit.']] },
    { t: 'Almuerzo y cena', e: '🍝', w: [['Rice', 'Arroz', '🍚', 'Rice with chicken.'], ['Pasta', 'Pasta', '🍝', 'We eat pasta on Sunday.'], ['Meat', 'Carne', '🥩', "I don't eat meat."], ['Chicken', 'Pollo', '🍗', 'The chicken is delicious.'], ['Fish', 'Pescado', '🐟', 'Fish is healthy.'], ['Vegetables', 'Verduras', '🥦', 'Eat your vegetables!'], ['Soup', 'Sopa', '🍲', 'This soup is hot.'], ['Salad', 'Ensalada', '🥗', 'A salad, please.'], ['Dessert', 'Postre', '🍰', "What's for dessert?"], ['Dinner', 'Cena', '🌙', 'Dinner is at nine.']] },
    { t: 'La familia', e: '👨‍👩‍👧', w: [['Mother', 'Madre', '👩', 'My mother is a nurse.'], ['Father', 'Padre', '👨', 'My father is a doctor.'], ['Brother', 'Hermano', '👦', 'I have one brother.'], ['Sister', 'Hermana', '👧', 'My sister lives in Rosario.'], ['Son', 'Hijo', '🧒', 'Her son is five.'], ['Daughter', 'Hija', '👧', 'His daughter is a student.'], ['Grandmother', 'Abuela', '👵', 'My grandmother cooks very well.'], ['Grandfather', 'Abuelo', '👴', 'My grandfather is 80.'], ['Husband', 'Esposo', '🤵', 'Her husband is from London.'], ['Wife', 'Esposa', '👰', 'His wife is a teacher.']] },
    { t: 'La ciudad', e: '🏙️', w: [['Home', 'Casa (hogar)', '🏡', "I'm at home."], ['School', 'Escuela', '🏫', 'The school is near.'], ['Office', 'Oficina', '🏢', 'She works in an office.'], ['Supermarket', 'Supermercado', '🛒', 'I go to the supermarket on Saturday.'], ['Park', 'Parque', '🌳', "Let's meet at the park."], ['Bank', 'Banco', '🏦', 'The bank is closed.'], ['Hospital', 'Hospital', '🏥', 'The hospital is on the left.'], ['Restaurant', 'Restaurante', '🍴', 'A table for two, please.'], ['Gym', 'Gimnasio', '🏋️', 'I go to the gym.'], ['Library', 'Biblioteca', '📚', 'The library is quiet.']] },
    { t: 'De viaje', e: '✈️', w: [['Airport', 'Aeropuerto', '🛫', "I'm at the airport."], ['Train station', 'Estación de tren', '🚉', 'The train station is near.'], ['Bus stop', 'Parada de colectivo', '🚏', 'Where is the bus stop?'], ['Hotel', 'Hotel', '🏨', 'The hotel is nice.'], ['Beach', 'Playa', '🏖️', "We're going to the beach."], ['Museum', 'Museo', '🏛️', 'The museum is open.'], ['Ticket', 'Boleto', '🎫', 'One ticket, please.'], ['Passport', 'Pasaporte', '🛂', 'Here is my passport.'], ['Suitcase', 'Valija', '🧳', 'My suitcase is blue.'], ['Map', 'Mapa', '🗺️', 'Do you have a map?']] },
    { t: 'Días y momentos', e: '📅', w: [['Today', 'Hoy', '📍', 'Today is Monday.'], ['Tomorrow', 'Mañana', '⏭️', 'See you tomorrow!'], ['Yesterday', 'Ayer', '⏮️', 'Yesterday was Sunday.'], ['Morning', 'Mañana (de día)', '🌅', 'Good morning!'], ['Afternoon', 'Tarde', '🌤️', 'Good afternoon!'], ['Night', 'Noche', '🌙', 'Good night!'], ['Week', 'Semana', '🗓️', 'Seven days in a week.'], ['Weekend', 'Fin de semana', '🎉', 'What are you doing this weekend?'], ['Monday', 'Lunes', '1️⃣', 'I have English class on Monday.'], ['Sunday', 'Domingo', '☀️', 'My birthday is on Sunday.']] },
    { t: 'Colores y sabores', e: '🎨', w: [['Red', 'Rojo', '🔴', 'London buses are red.'], ['Blue', 'Azul', '🔵', 'The sky is blue.'], ['Green', 'Verde', '🟢', 'The park is green.'], ['Black', 'Negro', '⚫', 'A black coffee, please.'], ['White', 'Blanco', '⚪', 'White rice.'], ['Sweet', 'Dulce', '🍬', 'This cake is sweet.'], ['Salty', 'Salado', '🧂', 'This soup is too salty.'], ['Spicy', 'Picante', '🌶️', "I don't like spicy food."], ['Hot', 'Caliente', '🔥', 'The tea is hot.'], ['Cold', 'Frío', '🧊', 'A cold drink, please.']] },
    { t: 'Saludos y cortesía', e: '👋', w: [['Hello', 'Hola', '👋', 'Hello! How are you?'], ['Goodbye', 'Adiós', '🙋', 'Goodbye, see you!'], ['Please', 'Por favor', '🙏', 'Water, please.'], ['Thank you', 'Gracias', '💛', 'Thank you very much!'], ['Sorry', 'Perdón', '😔', "Sorry, I'm late."], ['Excuse me', 'Disculpe', '🙋‍♀️', 'Excuse me, where is the bank?'], ['See you later', 'Nos vemos luego', '👀', 'See you later!'], ['Take care', 'Cuidate', '🤗', 'Bye, take care!'], ['Nice to meet you', 'Encantado/a', '🤝', 'Nice to meet you, Ana.'], ['How are you?', '¿Cómo estás?', '😊', 'Hi! How are you?']] },
    { t: 'Verbos de todos los días', e: '🏃', w: [['Eat', 'Comer', '🍽️', 'I eat at one.'], ['Drink', 'Beber', '🥤', 'I drink water.'], ['Sleep', 'Dormir', '😴', 'I sleep eight hours.'], ['Work', 'Trabajar', '💼', 'I work in an office.'], ['Go', 'Ir', '🚶', 'I go to school.'], ['Buy', 'Comprar', '🛍️', 'I buy bread.'], ['Read', 'Leer', '📖', 'I read every night.'], ['Write', 'Escribir', '✍️', 'Write your name.'], ['Open', 'Abrir', '📂', 'Open the door, please.'], ['Close', 'Cerrar', '🚪', 'Close the window.']] }
  ];
  const PIMG = ['0-casa', '1-desayuno', '2-almuerzo', '3-familia', '4-ciudad', '5-viaje', '6-dias', '7-colores', null, '9-verbos'];
  const POST = gi => PIMG[gi] ? BASE + '/postales/' + PIMG[gi] + '.webp' : null;
  const W100flat = () => W100.flatMap((g, gi) => g.w.map((w, wi) => ({ en: w[0], es: w[1], e: w[2], ex: w[3], g: gi, i: wi })));

  /* palabras que el alumno ya vio en el curso (para los juegos y para Lazzy) */
  function learnedWords() {
    const out = [], seen = new Set();
    Object.values(COURSE).flat().forEach(l => {
      if (!S.lessons[l.id]) return;
      l.cards.forEach(c => (c.t === 'teach' && c.ex || []).forEach(x => {
        const en = String(x[0] || '').replace(/…/g, '').trim(), es = String(x[1] || '').trim();
        if (!en || !es || en.length > 22 || /[?!.,]$/.test(en) && en.split(' ').length > 3) return;
        const k = en.toLowerCase(); if (seen.has(k)) return; seen.add(k);
        out.push({ en, es, e: x[2] || '💬' });
      }));
    });
    W100flat().forEach(w => { if ((S.w100[w.g] || []).includes(w.i) && !seen.has(w.en.toLowerCase())) { seen.add(w.en.toLowerCase()); out.push(w); } });
    return out;
  }
  const gamePool = n => { const L = learnedWords(); return L.length >= n ? L : L.concat(W100flat().filter(w => !L.some(x => x.en === w.en))); };
  const lessonWords = l => { const out = []; (l && l.cards || []).forEach(c => (c.t === 'teach' && c.ex || []).forEach(x => { const en = String(x[0] || '').replace(/…/g, '').trim(); if (en && en.length <= 22) out.push({ en, es: x[1], e: x[2] || '💬' }); })); return out; };

  /* ---------- Lazzy ---------- */
  const PACES = [[3, 'Tranqui', '3 días por semana'], [4, 'Regular', '4 días'], [5, 'Firme', '5 días'], [7, 'Todos los días', '7 días']];
  function daysBetween(a, b) { return Math.round((new Date(b + 'T12:00') - new Date(a + 'T12:00')) / 864e5); }
  function lzState() {
    const keys = Object.keys(S.days).filter(k => S.days[k] > 0).sort();
    const t = today();
    if (!keys.length) return { stage: 0, gap: 0, studied: false, fresh: true };
    const last = keys[keys.length - 1], studied = last === t, gap = studied ? 0 : daysBetween(last, t);
    const tol = { 3: 2, 4: 1, 5: 1, 7: 0 }[S.lz.pace] ?? 1;
    const late = Math.max(0, gap - tol);
    const stage = studied ? 0 : late <= 0 ? 0 : late === 1 ? 1 : late <= 3 ? 2 : 3;
    return { stage, gap, late, studied };
  }
  const LZTXT = [
    { img: 'dormido', tr: true, h: 'Lazzy duerme', p: 'Vas al día con tu ritmo. Mientras estudies, sigue roncando.', say: '“Zzz… mañana sí… zzz…”' },
    { img: 'ojo', h: 'Lazzy abrió un ojo', p: 'Hoy no estudiaste todavía. Una lección y vuelve a dormir.', say: '“Mmm… ¿hoy no estudiás?”' },
    { img: 'persigue', h: '¡Lazzy te persigue!', p: 'Está a pocas estaciones de tu tren. Una lección lo hace retroceder.', say: '“¡Te estoy alcanzando! 🚇💨”' },
    { img: 'come', h: 'Lazzy te alcanzó', p: 'Se comió palabras que ya sabías. Rescatalas desde su panza.', say: '“Mmm… apple… mother… ricas palabras.”' }
  ];
  function lzUpdate() {
    const st = lzState(), t = today();
    if (st.stage >= 2) S.lz.behind = true;
    if (st.studied && S.lz.behind) { S.lz.behind = false; S.lz.beatOn = t; }
    if (st.stage === 3 && S.lz.ateOn !== t) {
      const pool = shuffle(learnedWords().filter(w => !S.lz.eaten.some(x => x.en === w.en))).slice(0, 5);
      if (pool.length) { S.lz.eaten = S.lz.eaten.concat(pool).slice(-30); S.lz.ateOn = t; S.lz.justAte = pool.length; }
    }
    save();
    return st;
  }
  function lzBox(st) {
    if (S.lz.beatOn === today()) {
      return `<div class="lzbox"><div class="im" style="background-image:url(${LZ('mareado')})"></div><div><h3>¡Lo alejaste!</h3><p>Estudiaste hoy y Lazzy quedó mareado.</p><div class="say">“Noooo… estudiaste. Vuelvo a dormir.”</div></div></div>`;
    }
    const x = LZTXT[st.stage], dist = [4, 3, 1, 0][st.stage];
    const eaten = S.lz.eaten.length;
    return `<div class="lzbox ${st.stage === 3 ? 's3' : ''}"><div class="im ${x.tr ? 'tr' : ''}" style="background-image:url(${LZ(x.img)})"></div><div><h3>${x.h}</h3><p>${x.p}</p><div class="say">${x.say}</div>
      ${st.stage ? `<div class="dist">${[0, 1, 2, 3].map(i => `<i class="${i >= dist ? 'on' : ''}"></i>`).join('')}</div>` : ''}
      ${eaten ? `<div class="v2row" style="margin-top:8px"><button class="v2btn gold sm" onclick="IPV2.game('rescue')">🍽️ Rescatar ${eaten} palabra${eaten === 1 ? '' : 's'}</button></div>` : ''}</div></div>`;
  }
  function lzIntro(force) {
    if (S.lz.intro && !force) return;
    sheet(`<div class="hd"><h2>Conocé a Lazzy 😈</h2><button class="v2x" onclick="IPV2.close()">✕</button></div>
      <img class="v2hero" src="${LZ('conoce')}" alt="Lazzy, el monstruo de la pereza, junto a una valija y un pasaporte">
      <p><b>Lazzy es el monstruo de la pereza.</b> Su nombre viene de <i>lazy</i>: perezoso en inglés. Duerme mientras estudiás y se despierta cuando te atrasás.</p>
      <p class="muted" style="font-size:14px">Si te alcanza, se come palabras que ya sabías. Pero nunca te borra el progreso: las rescatás jugando.</p>
      <b style="color:var(--navy)">¿A qué ritmo vas a viajar?</b>
      <div class="pace">${PACES.map(p => `<button class="${S.lz.pace === p[0] ? 'on' : ''}" onclick="IPV2.pace(${p[0]},true)"><b>${p[0]}</b>${p[1]}</button>`).join('')}</div>
      <button class="b3" onclick="IPV2.introDone()">¡Que no me alcance!</button>`);
  }

  /* ---------- hoja (modal) ---------- */
  function sheet(html) {
    close();
    const o = document.createElement('div'); o.className = 'v2ov'; o.id = 'v2ov';
    o.innerHTML = `<div class="v2sh">${html}</div>`;
    o.addEventListener('click', e => { if (e.target === o) close(); });
    document.body.appendChild(o);
  }
  function close() { const o = document.getElementById('v2ov'); if (o) o.remove(); }

  /* ---------- misión de la semana ---------- */
  const MISSIONS = [
    ['👋', 'Decí "hello" y "thank you" a 3 personas', 'Saludos'], ['🛒', 'Escribí tu lista del súper en inglés', 'Comida'],
    ['📱', 'Poné tu celular en inglés por un día', 'Desafío'], ['🎵', 'Escuchá una canción en inglés y anotá 3 palabras', 'Escucha'],
    ['🗣️', 'Presentate en voz alta: name, age, city', 'Hablar'], ['🏷️', 'Pegá 5 papelitos en tu casa con su nombre en inglés', 'Casa'],
    ['📺', 'Mirá 10 minutos de una serie con subtítulos en inglés', 'Escucha'], ['✍️', 'Escribí 3 cosas que hiciste hoy, en inglés', 'Escribir'],
    ['🔢', 'Decí tu número de teléfono en inglés', 'Números'], ['☕', 'Pedí un café en inglés, aunque sea en tu casa', 'Comida'],
    ['🗺️', 'Explicá en inglés cómo llegar a tu casa', 'Ciudad'], ['👨‍👩‍👧', 'Contale a alguien sobre tu familia, en inglés', 'Familia']
  ];
  function weekKey() { const d = new Date(); d.setHours(12, 0, 0, 0); d.setDate(d.getDate() + 3 - (d.getDay() + 6) % 7); const y = d.getFullYear(); const w1 = new Date(y, 0, 4, 12); return y + '-W' + (1 + Math.round(((d - w1) / 864e5 - 3 + (w1.getDay() + 6) % 7) / 7)); }
  function missionHTML() {
    const wk = weekKey(), n = parseInt(wk.split('W')[1], 10) || 0, m = MISSIONS[n % MISSIONS.length], done = !!S.v2.mis[wk];
    return `<div class="v2card mis ${done ? 'done' : ''}"><div class="ic">${done ? '✅' : m[0]}</div><div style="flex:1"><small class="muted" style="font:800 10.5px var(--fh);letter-spacing:.14em">MISIÓN DE LA SEMANA · ${m[2].toUpperCase()}</small><br><b>${m[1]}</b><div class="muted" style="font-size:13px">${done ? '¡Cumplida! Ganaste el sello de la misión.' : 'Fuera de la app, en tu vida real. +20 millas.'}</div></div>${done ? '' : `<button class="v2btn sm" onclick="IPV2.missionDone()">Hecha</button>`}</div>`;
  }

  /* ---------- barra superior y pestañas ---------- */
  window.topbar = function () {
    const d = dueList().length, st = lzState();
    return `<div class="top"><a class="brand2" href="#learn"><i>🇬🇧</i><span><em>Inglés</em> para la vida</span></a><div class="sp"></div>
      ${st.stage >= 1 ? `<a class="stat lz" href="#learn" title="Lazzy"><img src="${LZ('cara')}" alt="">${['', '👀', '💨', '🍽️'][st.stage]}</a>` : ''}
      <button class="stat silentpill" onclick="toggleSilent()" title="Modo sin sonido">${S.silent ? '🔇' : '🔊'}</button>
      <span class="stat fire" title="Días seguidos">🔥 ${streak()}</span><span class="stat xp" title="Millas">✈️ <b>${S.xp}</b></span>${d ? `<a class="stat rev" href="#practice" style="text-decoration:none" title="Repasos">🔁 ${d}</a>` : ''}</div>`;
  };
  window.tabs = function (r) {
    if (location.hash === '#words') r = 'words';
    const T = [['learn', '🚇', 'Mapa'], ['practice', '🏋️', 'Practicar'], ['words', '📮', 'Palabras'], ['progress', '🛂', 'Pasaporte'], ['profile', '👤', 'Perfil']];
    return `<nav class="tabs">${T.map(([k, i, l]) => `<a href="#${k}" class="${r === k ? 'on' : ''}"><span class="i">${i}</span>${l}</a>`).join('')}</nav>`;
  };

  /* ---------- MAPA (reemplaza el camino) ---------- */
  const origLearn = window.learn;
  let openUnit = null;
  window.learn = function () {
    if (location.hash === '#words') return words();
    const st = lzUpdate();
    const total = UNITS.length, done = unitsComplete(), g = Math.min(100, Math.round(todayXP() / S.goal * 100));
    let curU = (UNITS.find(u => COURSE[u.n] && unitOpen(u.n) && !unitDone(u.n)) || UNITS[UNITS.length - 1]).n;
    if (openUnit == null) openUnit = curU;
    const due = dueList().length;
    let h = `${firstName() ? `<div class="greet" style="margin-top:14px">¡Hola, ${esc(firstName())}! 👋</div>` : ''}
    <div class="bp"><div class="l"><div class="lab">Tu viaje · A1 · ${done}/${total} estaciones</div>
      <div class="route">EZE <i></i> ✈️ <i></i> LHR</div><div class="bar"><i style="width:${Math.round(done / total * 100)}%"></i></div>
      <div class="muted" style="font-size:12.5px;margin-top:6px">Hoy: ${todayXP()} / ${S.goal} millas ${g >= 100 ? '✅' : ''} · 70% OFF en el A2 si llegás antes del 1/04 (${daysLeft()} días)</div></div>
      <div class="r"><div><small>MILLAS</small><b>${S.xp}</b></div></div></div>
    ${SRV && SRV.daysLeft <= 14 ? `<a class="v2card" href="${SRV.renew}" style="display:block;text-decoration:none;color:inherit;background:#FFF4D6"><b>⏳ Tu acceso vence en ${SRV.daysLeft} día${SRV.daysLeft === 1 ? '' : 's'}.</b><div class="muted" style="font-size:14px">Tocá para extenderlo y no perder el ritmo.</div></a>` : ''}
    ${lzBox(st)}
    ${due ? `<button class="b3 sun" style="margin:4px 0 8px" onclick="location.hash='#practice'">Repasar ${due} antes de seguir</button>` : ''}
    ${missionHTML()}
    ${S.test && S.test.mastered.length ? `<div class="v2card" style="display:flex;gap:10px;align-items:center"><span style="font-size:24px">🧭</span><div style="flex:1;font-weight:700;font-size:14px">Por el test de nivel tenés ${S.test.mastered.length} estación${S.test.mastered.length === 1 ? '' : 'es'} superada${S.test.mastered.length === 1 ? '' : 's'}.</div><button class="v2btn ghost sm" onclick="resetTest()">Empezar de cero</button></div>` : ''}
    <h2 class="v2h" style="margin-top:20px">Línea A1</h2><p class="v2sub">Cada estación es una unidad. Tocala para ver sus paradas.</p>
    <div class="tube" id="tube">`;
    UNITS.forEach((u, idx) => {
      const L = COURSE[u.n], ready = !!L, open = ready && unitOpen(u.n), isDone = unitDone(u.n), isCur = u.n === curU;
      const cls = isDone ? 'done' : isCur ? 'cur' : open ? 'open' : 'lock';
      const tag = unitMastered(u.n) ? 'Test ✔' : (S.exams[u.n] || 0) >= PASS ? `✔ ${S.exams[u.n]}%` : isCur ? 'Estás acá' : !open ? '🔒' : '';
      h += `<div class="st ${cls}" data-u="${u.n}"><span class="dot"></span>
        <button class="box" onclick="IPV2.toggle(${u.n})"><span class="ph" style="${u.img && IMG[u.img] ? `background-image:url(${IMG[u.img]})` : ''}"></span>
          <span><span class="nm">${STATIONS[idx] || 'Estación ' + u.n}</span><h3>${esc(u.t)}</h3><span class="g">${esc(u.g)}</span></span>${tag ? `<span class="tag">${tag}</span>` : ''}</button>`;
      if (ready && openUnit === u.n) {
        h += `<div class="stops">${L.map((l, i) => {
          const s = lessonState(u.n, i), lock = s === 'lock';
          const msg = !open ? `Aprobá el examen de la estación ${u.n - 1} primero` : l.exam ? 'Completá todas las paradas para rendir el control de pasaporte' : 'Completá la parada anterior para desbloquear';
          return `<button class="stop ${s}" onclick="${lock ? `toast('${msg}')` : `play(${u.n},${i})`}"><span class="e">${lock ? '🔒' : s === 'done' ? (l.exam ? '🛂' : '⭐') : l.exam ? '🛂' : l.icon}</span>
            <span><b>${l.exam ? 'Control de pasaporte · examen' : esc(l.t)}</b><small>${S.lessons[l.id] && !l.exam ? `Hecha · ${S.lessons[l.id]}%` : l.exam && S.exams[u.n] ? `Mejor nota ${S.exams[u.n]}%` : lock ? 'Bloqueada' : l.exam ? `Se aprueba con ${PASS}%` : 'Parada'}</small></span>
            ${s === 'cur' ? `<span class="go">Check-in ›</span>` : ''}</button>`;
        }).join('')}</div>`;
      } else if (!ready && openUnit === u.n) h += `<div class="stops"><div class="stop lock"><span class="e">🔒</span><span><b>En preparación</b></span></div></div>`;
      h += `</div>`;
    });
    h += `</div><div class="final2">${typeof finalCard === 'function' ? finalCard() : ''}</div>`;
    shell('learn', h);
    // tren, Lazzy y color de la línea
    requestAnimationFrame(() => {
      const tube = document.getElementById('tube'); if (!tube) return;
      const cur = tube.querySelector('.st.cur .dot') || tube.querySelector('.st.done:last-of-type .dot');
      const tr = tube.getBoundingClientRect();
      if (cur) {
        const y = cur.getBoundingClientRect().top - tr.top;
        tube.style.setProperty('--done', Math.round(y / tr.height * 100) + '%');
        const t = document.createElement('div'); t.className = 'train'; t.textContent = '🚇'; t.style.top = (y - 26) + 'px'; tube.appendChild(t);
        if (st.stage >= 1 && S.lz.beatOn !== today()) {
          const dots = [...tube.querySelectorAll('.st .dot')], ci = dots.indexOf(cur), back = [0, 3, 1, 0][st.stage];
          const d = dots[Math.max(0, ci - back)];
          const ly = d.getBoundingClientRect().top - tr.top + (d === cur ? 34 : -10);
          const im = document.createElement('img'); im.className = 'lzmini'; im.src = LZ('cara'); im.alt = 'Lazzy'; im.style.top = ly + 'px'; tube.appendChild(im);
        }
      }
      const open = tube.querySelector(`.st[data-u="${openUnit}"] .stop.cur`) || tube.querySelector(`.st[data-u="${openUnit}"]`);
      if (open && !learn._scrolled) { learn._scrolled = true; setTimeout(() => open.scrollIntoView({ block: 'center', behavior: 'smooth' }), 150); }
    });
    if (!S.lz.intro) setTimeout(() => lzIntro(), 400);
    else if (S.lz.justAte) { const n = S.lz.justAte; S.lz.justAte = 0; save(); setTimeout(() => ateSheet(n), 400); }
  };
  function ateSheet(n) {
    sheet(`<div class="hd"><h2>¡Lazzy te alcanzó!</h2><button class="v2x" onclick="IPV2.close()">✕</button></div>
      <img class="v2hero" src="${LZ('come')}" alt="Lazzy comiendo palabras">
      <p>Se comió <b>${n} palabra${n === 1 ? '' : 's'}</b> que ya sabías. Tu progreso está intacto: solo hay que rescatarlas de su panza.</p>
      <button class="b3" onclick="IPV2.game('rescue')">Rescatar mis palabras</button>`);
  }

  /* ---------- PRACTICAR: juegos y panza ---------- */
  const origPractice = window.practice;
  window.practice = function () {
    origPractice();
    const scr = document.querySelector('.scr'); if (!scr) return;
    const after = scr.querySelector('p.muted') || scr.firstElementChild;
    const eaten = S.lz.eaten.length;
    const html = `${eaten ? `<div class="lzbox s3" style="margin-top:6px"><div class="im tr" style="background-image:url(${LZ('panza')})"></div><div><h3>La panza de Lazzy</h3><p>Tiene ${eaten} palabra${eaten === 1 ? '' : 's'} tuya${eaten === 1 ? '' : 's'} adentro.</p><div class="v2row" style="margin-top:8px"><button class="v2btn gold sm" onclick="IPV2.game('rescue')">Rescatarlas</button></div></div></div>` : ''}
      <div class="sec-t" style="margin-top:14px">🎮 Recreo: juegos de 1 minuto</div>
      <div class="games">
        <button class="gm" onclick="IPV2.game('memory')"><span class="e">🧳</span><b>Valijas perdidas</b><small>Memoria: encontrá cada palabra con su dibujo.</small></button>
        <button class="gm red" onclick="IPV2.game('rain')"><span class="e">🧱</span><b>Lluvia de palabras</b><small>Mandá cada palabra a su grupo antes de que se apilen.</small></button>
        <button class="gm gold" onclick="IPV2.game('case')"><span class="e">🧳</span><b>Armá la valija</b><small>Guardá lo que sirve para el viaje, contra reloj.</small></button>
        <button class="gm park" onclick="IPV2.game('escape')"><span class="e">🏃</span><b>Escapá de Lazzy</b><small>10 preguntas rápidas. Que no te alcance.</small></button>
      </div>`;
    after.insertAdjacentHTML('afterend', html);
  };

  /* ---------- PASAPORTE (progreso) ---------- */
  const origProgress = window.progress;
  window.progress = function () {
    origProgress();
    const scr = document.querySelector('.scr'); if (!scr) return;
    const hero = scr.querySelector('.hero-img'); if (hero) hero.remove();
    const h1 = scr.querySelector('h1'); if (h1) h1.textContent = 'Tu pasaporte';
    scr.querySelectorAll('.kp div').forEach(d => { const s = d.querySelector('small'); if (s && /XP/.test(s.textContent)) { s.textContent = 'millas'; const e = d.querySelector('.e'); if (e) e.textContent = '✈️'; } });
    const p = h1 ? h1.nextElementSibling : scr.firstElementChild;
    p.insertAdjacentHTML('afterend', passportHTML() + diaryHTML());
  };
  function stampHTML(txt, sub, color, rot, sq, off) {
    return `<div class="stm ${sq ? 'sq' : ''} ${off ? 'off' : ''}" style="border-color:${color};color:${color};transform:rotate(${rot}deg)">${txt}<small>${sub}</small></div>`;
  }
  function passportHTML() {
    const C = ['#D2102E', '#0A1A3F', '#1F9E7A', '#B8862B'], out = [];
    UNITS.forEach((u, i) => {
      const ok = unitDone(u.n), d = S.v2.unitDates[u.n];
      out.push(stampHTML(esc(STATIONS[i] || 'U' + u.n), ok ? (d ? new Date(d + 'T12:00').toLocaleDateString('es', { day: '2-digit', month: 'short' }) : 'OK') : 'Próximo', C[i % 4], ok ? ((i * 37) % 17 - 8) : 0, i % 2, !ok));
    });
    const best = typeof bestStreak === 'function' ? bestStreak() : streak();
    [[3, '3 días'], [7, '7 días'], [14, '14 días'], [30, '30 días']].forEach(([n, l], i) => out.push(stampHTML('Non-stop', l, '#B8862B', best >= n ? (i % 2 ? 7 : -6) : 0, true, best < n)));
    const cards = W100.filter((g, gi) => (S.w100[gi] || []).length >= 10).length;
    if (cards) out.push(stampHTML('Postales', cards + '/10', '#1F9E7A', -5, false, false));
    const mis = Object.keys(S.v2.mis).length; if (mis) out.push(stampHTML('Misiones', '×' + mis, '#D2102E', 6, true, false));
    const esc2 = S.v2.games.escape || 0; if (esc2) out.push(`<div class="stm imgst" style="background-image:url(${BASE}/v2/sello-escape.webp);transform:rotate(-9deg)"><small>ESCAPE ×${esc2}</small></div>`);
    const visa = typeof allDone === 'function' ? allDone() : unitsComplete() >= UNITS.length;
    out.push(stampHTML('Visa A1', visa ? 'Aprobada' : 'Examen final', '#D2102E', visa ? 4 : 0, true, !visa));
    const nm = esc((S.profile && S.profile.name) || (SRV && SRV.name) || 'Viajero/a');
    const visaHTML = `<div class="pass"><h3>🪪 Tu visa A1</h3><div class="visa ${visa ? '' : 'off'}" style="background-image:url(${BASE}/v2/visa.webp)"><div class="vt"><small>VISA · ENGLISH A1</small><b>${nm}</b><span>${visa ? 'Aprobada · ' + new Date().toLocaleDateString('es', { day: '2-digit', month: 'short', year: 'numeric' }) : unitsComplete() + ' de ' + UNITS.length + ' estaciones · falta el examen final'}</span></div>${visa ? '<div class="ok">APPROVED</div>' : ''}</div></div>`;
    return `<div class="phead" style="background-image:url(${LZ('conoce')});aspect-ratio:3/2;background-position:center"></div><div class="pass"><h3>🛂 Sellos de tu viaje</h3><div class="stamps">${out.join('')}</div></div>` + visaHTML;
  }
  function diaryHTML() {
    const done = UNITS.filter(u => unitDone(u.n));
    if (!done.length) return `<div class="pass"><h3>📔 Diario de viaje</h3><p class="muted" style="margin:0;font-size:14px">Al aprobar cada estación vas a escribir una frase en inglés sobre tu vida. Al final tenés tu diario completo.</p></div>`;
    return `<div class="pass"><h3>📔 Diario de viaje</h3><div class="diary">${done.map((u, i) => {
      const e = S.diary[u.n];
      return `<div class="d"><small>Estación ${u.n} · ${esc(STATIONS[u.n - 1] || '')}</small>${e ? `<b>“${esc(e.t)}”</b>` : `<textarea id="dy${u.n}" placeholder="Escribí una frase en inglés sobre vos (ej: My name is…)"></textarea><button class="v2btn sm" style="margin-top:6px" onclick="IPV2.diary(${u.n})">Guardar en mi diario</button>`}</div>`;
    }).join('')}</div></div>`;
  }

  /* ---------- PERFIL: ritmo de Lazzy ---------- */
  const origProfile = window.profile;
  window.profile = function () {
    origProfile();
    const scr = document.querySelector('.scr'); if (!scr) return;
    const secs = [...scr.querySelectorAll('.sec-t')]; const anchor = secs[1] || secs[0]; if (!anchor) return;
    anchor.insertAdjacentHTML('beforebegin', `<div class="sec-t">😈 Lazzy y tu ritmo</div><div class="card"><p class="muted" style="margin:0 0 6px;font-size:14px">Lazzy se despierta si estudiás menos de lo que elegiste.</p>
      <div class="pace">${PACES.map(p => `<button class="${S.lz.pace === p[0] ? 'on' : ''}" onclick="IPV2.pace(${p[0]})"><b>${p[0]}</b>${p[1]}</button>`).join('')}</div>
      <button class="v2btn ghost sm" onclick="IPV2.intro()">Ver la presentación de Lazzy</button></div>`);
  };

  /* ---------- REPRODUCTOR: sellos y recreo ---------- */
  const origSheet = window.showSheet;
  window.showSheet = function (ok, title, ex, ans, raw) {
    origSheet(ok, title, ex, ans, raw);
    const s = document.getElementById('sheet'); if (!s) return;
    s.insertAdjacentHTML('afterbegin', ok ? '<div class="stp">APPROVED<small>LONDON · A1</small></div>' : '<div class="stp">TRY AGAIN<small>NO PASA NADA</small></div>');
    try { navigator.vibrate && navigator.vibrate(ok ? 25 : [30, 40, 30]); } catch (e) {}
  };
  const origFinish = window.finish;
  window.finish = function () {
    const p = P, mode = p && p.mode, u = p && p.u, words = p && p.l ? lessonWords(p.l) : [];
    const before = u ? unitDone(u) : false;
    origFinish();
    if (!p) return;
    const body = document.getElementById('pbody'); if (!body) return;
    body.querySelectorAll('.chips3 small').forEach(s => { if (s.textContent.trim() === 'XP') s.textContent = 'MILLAS'; });
    body.innerHTML = body.innerHTML.replace(/\+1 unidad para el 70% OFF/g, '+1 sello en tu pasaporte y +1 estación para el 70% OFF');
    if (mode === 'exam' && u && unitDone(u) && !before) {
      S.v2.unitDates[u] = today(); save();
      body.insertAdjacentHTML('beforeend', `<div class="v2card"><b style="color:var(--navy)">📔 Tu frase del diario de viaje</b><p class="muted" style="font-size:13.5px;margin:4px 0 8px">Una sola frase en inglés sobre tu vida, con lo que aprendiste en esta estación.</p>
        <textarea class="v2in" id="dyf" placeholder="Ej: My sister is a teacher."></textarea><button class="v2btn sm" style="margin-top:8px" onclick="IPV2.diary(${u},'dyf')">Guardar en mi diario</button></div>`);
    }
    if (mode === 'lesson' && words.length >= 4 && p.li % 2 === 1) {
      IPV2._lastWords = words;
      body.insertAdjacentHTML('beforeend', `<button class="recreo" onclick="closePlayer();IPV2.game('memory',{words:IPV2._lastWords})"><span class="e">🎮</span><span><b>Recreo de 1 minuto</b><br><span class="muted" style="font-size:13.5px">Valijas perdidas con las palabras de esta lección. +15 millas.</span></span></button>`);
    }
    if (S.lz.behind && (mode === 'lesson' || mode === 'review')) {
      body.insertAdjacentHTML('beforeend', `<div class="lzbox" style="margin-top:12px"><div class="im" style="background-image:url(${LZ('mareado')})"></div><div><h3>¡Lazzy retrocede!</h3><p>Con esta lección lo alejaste de tu tren.</p></div></div>`);
    }
  };

  /* ---------- 100 PALABRAS ---------- */
  let wv = null; // {g, i}
  function words() {
    if (wv) return wordCard();
    const known = W100.reduce((a, g, gi) => a + (S.w100[gi] || []).length, 0);
    let h = `<h1 class="v2h">100 palabras para la vida 📮</h1><p class="v2sub">Opcional y aparte del curso: no hace falta para avanzar. Son palabras A1 de todos los días, en 10 postales.</p>
      <div class="bp" style="margin-top:6px"><div class="l"><div class="lab">Tu colección</div><div class="route" style="font-size:18px">${known} / 100 palabras</div><div class="bar"><i style="width:${known}%"></i></div></div><div class="r"><div><small>POSTALES</small><b>${W100.filter((g, gi) => (S.w100[gi] || []).length >= 10).length}/10</b></div></div></div>
      <div class="pcs">${W100.map((g, gi) => { const n = (S.w100[gi] || []).length; return `<button class="pc ${n >= 10 ? 'full' : ''} ${POST(gi) ? 'img' : ''}" onclick="IPV2.card(${gi})"><span class="ps">${n >= 10 ? '✅' : '✉️'}</span>${POST(gi) ? `<span class="pim" style="background-image:url(${POST(gi)})"></span>` : ''}<span class="pbody"><div class="em">${g.e}</div><b>${g.t}</b><small>${n} / 10 palabras</small><div class="meter"><i style="width:${n * 10}%"></i></div></span></button>`; }).join('')}</div>`;
    shell('words', h);
  }
  function wordCard() {
    const g = W100[wv.g], w = g.w[wv.i], known = S.w100[wv.g] || [];
    const h = `<button class="b3 ghost" style="width:auto;min-height:40px;padding:0 14px;margin-top:16px;font-size:12.5px" onclick="IPV2.back()">← Postales</button>
      <h1 class="v2h">${g.e} ${g.t}</h1><p class="v2sub">Palabra ${wv.i + 1} de 10 · ${known.length} aprendidas</p>${POST(wv.g) ? `<div class="phead" style="background-image:url(${POST(wv.g)})"></div>` : ''}
      <div class="flash2" id="fl2" onclick="this.classList.toggle('flip')"><div class="in"><div class="f"><div><div class="em2">${w[2]}</div><div class="big">${esc(w[0])}</div><div class="hint">TOCÁ PARA VER</div></div></div>
        <div class="b"><div><div class="big">${esc(w[1])}</div><div style="font-weight:600;margin-top:6px">${esc(w[3])}</div></div></div></div></div>
      <div class="v2row" style="justify-content:center"><button class="v2btn ghost" onclick="IPV2.wnav(-1)">‹</button><button class="v2btn" onclick="say(${esc(JSON.stringify(w[0]))})">🔊 Escuchar</button><button class="v2btn ghost" onclick="say(${esc(JSON.stringify(w[3]))})">🔊 Frase</button><button class="v2btn ghost" onclick="IPV2.wnav(1)">›</button></div>
      <button class="b3" style="margin-top:14px" onclick="IPV2.know()">${known.includes(wv.i) ? 'Ya la sé ✓ · Siguiente' : 'La sé ✓'}</button>
      <button class="v2btn gold" style="width:100%;margin-top:10px" onclick="IPV2.game('memory',{words:IPV2.groupWords(${wv.g})})">🎮 Jugar con esta postal</button>
      <div class="sec-t" style="margin-top:16px">Las 10 palabras</div>
      <div class="wl">${g.w.map((x, i) => `<div class="w2"><button class="s" onclick="say(${esc(JSON.stringify(x[0]))})" aria-label="Escuchar">🔊</button><div><b>${x[2]} ${esc(x[0])}</b><span>${esc(x[1])}</span></div>${known.includes(i) ? '<span class="ok">✓</span>' : ''}</div>`).join('')}</div>`;
    shell('words', h);
    setTimeout(() => say(w[0]), 250);
  }

  /* ---------- JUEGOS ---------- */
  let G = null;
  function gShell(title, body, foot) {
    let el = document.getElementById('gwrap');
    if (!el) { el = document.createElement('div'); el.id = 'gwrap'; el.className = 'gwrap'; document.body.appendChild(el); }
    el.innerHTML = `<div class="gpl"><div class="ghd"><button class="x2" onclick="IPV2.gclose()" aria-label="Salir">✕</button><b>${title}</b><span class="pts" id="gpts"></span></div><div class="gbody" id="gbody">${body}</div><div class="gfoot" id="gfoot">${foot || ''}</div></div>`;
    document.body.style.overflow = 'hidden';
  }
  function gclose() { if (G && G.raf) cancelAnimationFrame(G.raf); if (G && G.tm) clearInterval(G.tm); G = null; const el = document.getElementById('gwrap'); if (el) el.remove(); document.body.style.overflow = ''; route(); }
  function gEnd(win, title, msg, miles, img) {
    if (G && G.raf) cancelAnimationFrame(G.raf); if (G && G.tm) clearInterval(G.tm);
    if (miles > 0) { addXP(miles); }
    if (win && typeof confetti === 'function') confetti();
    try { beep(!!win); } catch (e) {}
    document.getElementById('gbody').innerHTML = `<div class="gend"><img src="${LZ(img || (win ? 'mareado' : 'come'))}" alt=""><h2>${title}</h2><p class="muted">${msg}</p>${miles > 0 ? `<p style="font:900 22px var(--fh);color:var(--navy)">+${miles} millas ✈️</p>` : ''}</div>`;
    document.getElementById('gfoot').innerHTML = `<button class="b3" onclick="IPV2.gclose()">Continuar</button>${G && G.kind ? `<button class="v2btn ghost" style="width:100%;margin-top:10px" onclick="IPV2.game('${G.kind}',IPV2._gopts)">Jugar otra vez</button>` : ''}`;
  }
  function count(k) { S.v2.games[k] = (S.v2.games[k] || 0) + 1; save(); }

  // 1 · Valijas perdidas (memoria)
  function gMemory(o) {
    const pool = shuffle((o && o.words && o.words.length >= 4 ? o.words : gamePool(6)).slice()).slice(0, 6);
    G = { kind: 'memory', open: [], done: 0, n: pool.length, lock: false, err: 0 };
    const deck = shuffle(pool.flatMap((w, i) => [{ k: i, h: `<span class="e">${w.e}</span>${esc(w.es)}` }, { k: i, h: esc(w.en), say: w.en }]));
    G.deck = deck;
    gShell('🧳 Valijas perdidas', `<p class="muted" style="margin-top:0">Da vuelta dos etiquetas: la palabra en inglés con su significado.</p><div class="mem">${deck.map((c, i) => `<button class="mc" data-i="${i}" onclick="IPV2.mflip(this)" aria-label="Carta"><span class="in"><span class="f tag" style="background-image:url(${BASE}/v2/reverso.webp)">✈</span><span class="b">${c.h}</span></span></button>`).join('')}</div>`, '');
    document.getElementById('gpts').textContent = `0 / ${G.n}`;
  }
  function mflip(b) {
    if (!G || G.lock || b.classList.contains('up') || b.classList.contains('done')) return;
    b.classList.add('up'); G.open.push(b);
    const c = G.deck[b.dataset.i]; if (c.say) say(c.say);
    if (G.open.length < 2) return;
    const [a, d] = G.open, ka = G.deck[a.dataset.i].k, kd = G.deck[d.dataset.i].k;
    if (ka === kd) { a.classList.add('done'); d.classList.add('done'); G.open = []; G.done++; try { beep(true); } catch (e) {}
      document.getElementById('gpts').textContent = `${G.done} / ${G.n}`;
      if (G.done === G.n) { count('memory'); setTimeout(() => gEnd(true, '¡Encontraste todas las valijas!', G.err ? `Con ${G.err} vuelta${G.err === 1 ? '' : 's'} de más.` : 'Sin errores. Impecable.', 15, 'mareado'), 500); }
    } else { G.err++; G.lock = true; setTimeout(() => { a.classList.remove('up'); d.classList.remove('up'); G.open = []; G.lock = false; }, 850); }
  }

  // 2 · Lluvia de palabras (tipo tetris)
  function gRain() {
    const gs = shuffle([...W100.keys()]).slice(0, 3);
    const words = shuffle(gs.flatMap(gi => W100[gi].w.map(w => ({ en: w[0], e: w[2], g: gi })))).slice(0, 15);
    G = { kind: 'rain', gs, words, k: 0, y: -40, col: 1, pile: [0, 0, 0], score: 0, speed: .9, raf: 0, last: 0, busy: false };
    gShell('🧱 Lluvia de palabras', `<p class="muted" style="margin-top:0">Tocá el grupo donde va cada palabra antes de que llegue abajo. Si se apilan 5, gana Lazzy.</p>
      <div class="rain" id="rain"><div class="cols"><div></div><div></div><div></div></div><div class="pile" id="pile"><div></div><div></div><div></div></div><div class="blk" id="blk"></div>
      <div class="bins">${gs.map((gi, i) => `<button class="bin" data-c="${i}" onclick="IPV2.rbin(${i})">${W100[gi].e}<br>${W100[gi].t}</button>`).join('')}</div></div>`, '');
    rNext(); G.last = performance.now(); G.raf = requestAnimationFrame(rTick);
  }
  function rNext() {
    if (G.k >= G.words.length) { count('rain'); return gEnd(true, '¡Ganaste la lluvia!', `Acomodaste ${G.score} de ${G.words.length} palabras.`, Math.max(5, G.score), 'mareado'); }
    const w = G.words[G.k]; G.y = -40; G.busy = false;
    const b = document.getElementById('blk'); b.innerHTML = `${w.e} ${esc(w.en)}`; b.style.top = '-40px'; b.style.left = '50%';
    document.getElementById('gpts').textContent = `${G.score} ✓`;
    if (!S.silent) say(w.en);
  }
  function rTick(t) {
    if (!G || G.kind !== 'rain') return;
    const dt = Math.min(50, t - G.last); G.last = t;
    const rain = document.getElementById('rain'), b = document.getElementById('blk'); if (!rain || !b) return;
    const maxY = rain.clientHeight - 110 - Math.max(...G.pile) * 21;
    if (!G.busy) { G.y += dt * .06 * G.speed; b.style.top = G.y + 'px'; if (G.y >= maxY) rDrop(1, true); }
    G.raf = requestAnimationFrame(rTick);
  }
  function rbin(i) { if (G && G.kind === 'rain' && !G.busy) rDrop(i, false); }
  function rDrop(i, late) {
    G.busy = true;
    const w = G.words[G.k], ok = !late && G.gs[i] === w.g, b = document.getElementById('blk');
    b.style.left = ['17%', '50%', '83%'][i];
    const bin = document.querySelector(`.bin[data-c="${i}"]`); bin.classList.add(ok ? 'hit' : 'miss'); setTimeout(() => bin.classList.remove('hit', 'miss'), 350);
    try { beep(ok); } catch (e) {}
    if (ok) { G.score++; G.speed += .07; }
    else { G.pile[i]++; document.querySelectorAll('#pile > div')[i].insertAdjacentHTML('beforeend', '<i></i>'); }
    G.k++;
    if (Math.max(...G.pile) >= 5) { setTimeout(() => gEnd(false, 'Se apilaron las palabras', 'Lazzy aprovechó el desorden. ¡Probá de nuevo!', G.score, 'come'), 300); return; }
    setTimeout(() => { if (G && G.kind === 'rain') rNext(); }, 260);
  }

  // 3 · Armá la valija
  const TRIPS = [
    { t: 'Vas a la playa 🏖️', ok: [['Sunglasses', '🕶️'], ['Swimsuit', '🩱'], ['Hat', '👒'], ['Sandals', '🩴']], no: [['Coat', '🧥'], ['Gloves', '🧤'], ['Scarf', '🧣'], ['Umbrella', '☂️']] },
    { t: 'Vas a la nieve ❄️', ok: [['Coat', '🧥'], ['Gloves', '🧤'], ['Scarf', '🧣'], ['Boots', '🥾']], no: [['Swimsuit', '🩱'], ['Sandals', '🩴'], ['Shorts', '🩳'], ['Sunglasses', '🕶️']] },
    { t: 'Vas al aeropuerto ✈️', ok: [['Passport', '🛂'], ['Ticket', '🎫'], ['Phone', '📱'], ['Wallet', '👛']], no: [['Bed', '🛏️'], ['Chair', '🪑'], ['Lamp', '💡'], ['Table', '🍽️']] },
    { t: 'Vas a la oficina 💼', ok: [['Laptop', '💻'], ['Pen', '🖊️'], ['Notebook', '📓'], ['Keys', '🔑']], no: [['Swimsuit', '🩱'], ['Ball', '⚽'], ['Pillow', '🛌'], ['Pizza', '🍕']] },
    { t: 'Vas a Londres en invierno 🇬🇧', ok: [['Umbrella', '☂️'], ['Coat', '🧥'], ['Passport', '🛂'], ['Map', '🗺️']], no: [['Sandals', '🩴'], ['Swimsuit', '🩱'], ['Shorts', '🩳'], ['Bed', '🛏️']] }
  ];
  function gCase() {
    const tr = TRIPS[Math.floor(Math.random() * TRIPS.length)];
    const items = shuffle(tr.ok.map(x => ({ en: x[0], e: x[1], ok: true })).concat(tr.no.map(x => ({ en: x[0], e: x[1], ok: false }))));
    G = { kind: 'case', tr, items, got: 0, left: 25, tm: 0 };
    gShell('🧳 Armá la valija', `<div class="v2row" style="justify-content:space-between"><b style="font:800 18px var(--fh);color:var(--navy)">${tr.t}</b><span class="timer2" id="tmr">⏱ 0:25</span></div>
      <p class="muted" style="margin:4px 0 0">Tocá las 4 cosas que sí van en la valija. Cada error te quita 3 segundos.</p>
      <div class="case" id="case"></div><div class="items2">${items.map((x, i) => `<button data-i="${i}" onclick="IPV2.cpick(this)">${x.e} ${esc(x.en)}</button>`).join('')}</div>`, '');
    document.getElementById('gpts').textContent = '0 / 4';
    G.tm = setInterval(() => { if (!G) return; G.left--; cTime(); }, 1000);
  }
  function cTime() { const el = document.getElementById('tmr'); if (el) el.textContent = `⏱ 0:${String(Math.max(0, G.left)).padStart(2, '0')}`; if (G.left <= 0) { gEnd(false, 'Se fue el avión ✈️', `Guardaste ${G.got} de 4. ¡La próxima llegás!`, G.got * 2, 'come'); } }
  function cpick(b) {
    if (!G || G.kind !== 'case' || b.classList.contains('in')) return;
    const x = G.items[b.dataset.i]; say(x.en);
    if (x.ok) { b.classList.add('in', 'good'); G.got++; document.getElementById('case').insertAdjacentHTML('beforeend', `<span>${x.e} ${esc(x.en)}</span>`); document.getElementById('gpts').textContent = `${G.got} / 4`; try { beep(true); } catch (e) {}
      if (G.got === 4) { count('case'); gEnd(true, '¡Valija lista!', `Te sobraron ${G.left} segundos.`, 10 + Math.floor(G.left / 3), 'mareado'); } }
    else { b.classList.add('bad'); setTimeout(() => b.classList.remove('bad'), 450); G.left -= 3; try { beep(false); } catch (e) {} cTime(); }
  }

  // 4 · Escapá de Lazzy  y  5 · Rescate (preguntas rápidas)
  function gQuiz(kind) {
    const rescue = kind === 'rescue';
    const src = rescue ? S.lz.eaten.slice() : shuffle(gamePool(10).slice()).slice(0, 10);
    if (!src.length) { toast(rescue ? 'La panza de Lazzy está vacía 🎉' : 'Completá una lección para jugar'); return; }
    const pool = gamePool(12);
    G = { kind, q: shuffle(src), k: 0, me: 30, lz: 0, ok: 0, pool };
    gShell(rescue ? '🍽️ Rescate de palabras' : '🏃 Escapá de Lazzy', `<div id="qbox"></div>`, '');
    qRender();
  }
  function qRender() {
    const rescue = G.kind === 'rescue', w = G.q[G.k];
    if (!w) {
      if (rescue) { count('rescue'); return gEnd(true, '¡Rescataste tus palabras!', `Volvieron ${G.ok} palabra${G.ok === 1 ? '' : 's'} a tu cabeza.`, G.ok * 2, 'mareado'); }
      count('escape'); gEnd(true, '¡Escapaste de Lazzy!', 'Llegaste a la estación antes que él. Sumaste un sello "Escape" a tu pasaporte.', 20, 'mareado'); const im = document.querySelector('.gend img'); if (im) { im.src = BASE + '/v2/sello-escape.webp'; im.style.width = '150px'; } return;
    }
    const opts = shuffle([w].concat(shuffle(G.pool.filter(x => x.en !== w.en && x.es !== w.es)).slice(0, 3)));
    const ask = rescue ? `¿Cómo se dice <b>«${esc(w.es)}»</b> en inglés?` : `¿Qué significa <b>«${esc(w.en)}»</b>?`;
    document.getElementById('gpts').textContent = `${G.k + 1} / ${G.q.length}`;
    document.getElementById('qbox').innerHTML = `${rescue ? `<div class="lzbox s3"><div class="im tr" style="background-image:url(${LZ('panza')})"></div><div><h3>Panza de Lazzy</h3><p>Quedan ${G.q.length - G.k} palabra${G.q.length - G.k === 1 ? '' : 's'} adentro.</p></div></div>`
      : `<div class="race"><span>🏁</span><div class="trk"><img class="lz" src="${LZ('cara')}" style="left:${G.lz}%" alt="Lazzy"><span class="me" style="left:${G.me}%">🚇</span></div><span>🛂</span></div>`}
      <div class="qq" style="margin:10px 0 12px">${ask}</div>${rescue ? '' : `<button class="v2btn ghost sm" style="margin-bottom:10px" onclick="say(${esc(JSON.stringify(w.en))})">🔊 Escuchar</button>`}
      <div class="qopts">${opts.map(o => `<button class="opt" data-ok="${o === w ? 1 : 0}" onclick="IPV2.qans(this)">${rescue ? `${o.e || ''} ${esc(o.en)}` : esc(o.es)}</button>`).join('')}</div>`;
    if (!rescue && !S.silent) say(w.en);
  }
  function qans(b) {
    if (!G || G.busy) return; G.busy = true;
    const ok = b.dataset.ok === '1', w = G.q[G.k], rescue = G.kind === 'rescue';
    b.classList.add(ok ? 'ok' : 'no'); if (!ok) document.querySelector('.qopts [data-ok="1"]').classList.add('ok');
    try { beep(ok); } catch (e) {}
    if (ok) { G.ok++; if (rescue) { S.lz.eaten = S.lz.eaten.filter(x => x.en !== w.en); save(); } else G.me = Math.min(100, G.me + 7); say(w.en); }
    else if (!rescue) { G.lz = Math.min(100, G.lz + 16); }
    else { G.q.push(w); }
    setTimeout(() => {
      if (!G || (G.kind !== 'escape' && G.kind !== 'rescue')) return;
      G.busy = false;
      if (!rescue) { const lzEl = document.querySelector('.trk .lz'), me = document.querySelector('.trk .me'); if (lzEl) lzEl.style.left = G.lz + '%'; if (me) me.style.left = G.me + '%';
        if (G.lz >= G.me) return gEnd(false, 'Lazzy te alcanzó 😈', `Casi se queda con tu pasaporte. Acertaste ${G.ok}. ¡Revancha!`, G.ok, 'conoce'); }
      G.k++; qRender();
    }, ok ? 650 : 1100);
  }

  /* ---------- API pública para los botones ---------- */
  const OPENERS = { memory: gMemory, rain: gRain, case: gCase, escape: () => gQuiz('escape'), rescue: () => gQuiz('rescue') };
  window.IPV2 = {
    close, gclose, mflip, rbin, cpick, qans,
    game(k, o) { close(); IPV2._gopts = o || null; (OPENERS[k] || gMemory)(o); },
    toggle(n) { openUnit = openUnit === n ? -1 : n; learn._scrolled = true; learn(); },
    pace(n, fromIntro) { S.lz.pace = n; save(); if (fromIntro) lzIntro(true); else profile(); },
    intro() { lzIntro(true); },
    introDone() { S.lz.intro = true; save(); close(); route(); },
    missionDone() { const wk = weekKey(); if (S.v2.mis[wk]) return; S.v2.mis[wk] = dkey(); addXP(20); save(); try { confetti(); } catch (e) {} toast('¡Misión cumplida! +20 millas y un sello'); route(); },
    diary(u, id) { const t = document.getElementById(id || ('dy' + u)); const v = (t && t.value || '').trim(); if (!v) { toast('Escribí tu frase primero'); return; } S.diary[u] = { t: v.slice(0, 220), d: dkey() }; addXP(5); save(); toast('Guardada en tu diario 📔 +5 millas'); if (!id) progress(); else t.closest('.v2card').innerHTML = `<b style="color:var(--navy)">📔 Guardado:</b> “${esc(v)}”`; },
    card(g) { wv = { g, i: Math.max(0, (W100[g].w.findIndex((x, i) => !(S.w100[g] || []).includes(i)))) }; if (wv.i < 0) wv.i = 0; location.hash = '#words'; wordCard(); window.scrollTo(0, 0); },
    back() { wv = null; words(); },
    wnav(d) { wv.i = (wv.i + d + 10) % 10; wordCard(); },
    know() { const k = S.w100[wv.g] = S.w100[wv.g] || []; const was = k.length; if (!k.includes(wv.i)) { k.push(wv.i); addXP(1); }
      if (was < 10 && k.length >= 10) { addXP(10); try { confetti(); } catch (e) {} toast('¡Postal completa! +10 millas y un sello 📮'); }
      save(); const nx = W100[wv.g].w.findIndex((x, i) => !k.includes(i)); wv.i = nx >= 0 ? nx : (wv.i + 1) % 10; wordCard(); },
    groupWords(g) { return W100[g].w.map(w => ({ en: w[0], es: w[1], e: w[2] })); },
    state: lzState
  };
  addEventListener('hashchange', () => { if (location.hash !== '#words') wv = null; });

  /* arrancar con lo nuevo */
  if (S.onb) route();
})();
