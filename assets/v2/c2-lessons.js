/* Curso v2 · lecciones nuevas, en el orden de los libros de referencia (temas: países, mascotas, casa, profesiones,
   artículos, conectores, adjetivos, cantidades, ropa). Todo lo que se pregunta está enseñado en la misma lección. */
(function () {
  if (!window.C2) return;
  const L = window.C2.lessons;

  /* ---------- Unidad 2 · Países del mundo ---------- */
  L.push({ u: 2, id: 'u2geo', after: 'u2l3', icon: '🗺️', t: 'Países del mundo',
    teach: [
      { title: 'Países de América', lead: 'Los países van con mayúscula. Escúchalos y repite:', ex: `Argentina ; Argentina ; 🌎 ; arhentína
Mexico ; México ; 🌮 ; méxico
Colombia ; Colombia ; ☕ ; colómbia
Chile ; Chile ; 🌎 ; chíli
Peru ; Perú ; 🦙 ; perú
Ecuador ; Ecuador ; 🌎 ; ékuador
Uruguay ; Uruguay ; 🌎 ; iúruguai
Brazil ; Brasil ; 🌴 ; brasíl
Canada ; Canadá ; 🍁 ; cánada
the United States ; Estados Unidos ; 🗽 ; de iunáited steits`, tip: 'Con <b>the United States</b> se usa <b>the</b>. Con casi todos los demás países, no.' },
      { title: 'Países de Europa, Asia y Oceanía', lead: 'Más países para decir de dónde son tus amigos:', ex: `Spain ; España ; 🇪🇸 ; spein
France ; Francia ; 🥖 ; frans
Italy ; Italia ; 🍝 ; ítali
Germany ; Alemania ; 🌍 ; yérmani
Portugal ; Portugal ; 🌍 ; pórtyugal
England ; Inglaterra ; 🫖 ; ínglan
Russia ; Rusia ; 🌍 ; rásha
China ; China ; 🌏 ; chaina
Japan ; Japón ; 🌏 ; yapán
India ; India ; 🌏 ; índia
Australia ; Australia ; 🦘 ; ostréilia` }
    ],
    sentences: [['Soy de España.', 'I am from Spain.', 'Spanish'], ['Ella es de Japón.', 'She is from Japan.', 'Japanese'], ['Somos de México.', 'We are from Mexico.', 'Mexican'], ['¿De dónde eres?', 'Where are you from?', 'who']],
    tf: [['«Japan» es un país de Asia.', true, 'Japan = Japón, en Asia.'], ['«Brazil» es un país de Europa.', false, 'Brazil = Brasil, en América.']],
    fact: ['🌍', 'En inglés los países y las nacionalidades <b>siempre</b> van con mayúscula: <b>Italy</b>, <b>Italian</b>. En español no.'] });

  /* ---------- Unidad 4 · Mascotas (después de have) ---------- */
  L.push({ u: 4, id: 'u4pets', after: 'u4l6', icon: '🐶', t: 'Mascotas y animales',
    teach: [
      { title: 'Mascotas', lead: 'Para decir qué animal tienes:', ex: `dog ; perro ; 🐶 ; dog
cat ; gato ; 🐱 ; cat
bird ; pájaro ; 🐦 ; berd
fish ; pez ; 🐟 ; fish
rabbit ; conejo ; 🐰 ; rábit
hamster ; hámster ; 🐹 ; jámster
horse ; caballo ; 🐴 ; jors
turtle ; tortuga ; 🐢 ; tértol
parrot ; loro ; 🦜 ; párot
pet ; mascota ; 🐾 ; pet`, why: 'Para presentar a tu mascota: <b>I have a dog. His name is Max.</b> Si no sabes si es macho o hembra, usa <b>Its name is…</b>.' },
      { title: 'Animales del mundo', lead: 'Animales que también vas a ver en películas y viajes:', ex: `cow ; vaca ; 🐮 ; kau
pig ; cerdo ; 🐷 ; pig
sheep ; oveja ; 🐑 ; ship
chicken ; pollo / gallina ; 🐔 ; chíken
lion ; león ; 🦁 ; láion
tiger ; tigre ; 🐯 ; táiguer
elephant ; elefante ; 🐘 ; élefant
monkey ; mono ; 🐒 ; mánki` }
    ],
    sentences: [['Tengo un perro.', 'I have a dog.', 'has cat'], ['Ella tiene un gato.', 'She has a cat.', 'have dog'], ['No tengo un pez.', "I don't have a fish.", 'doesn\'t']],
    tf: [['«Cat» significa perro.', false, 'Cat = gato. Perro = dog.'], ['«Fish» es un animal que vive en el agua.', true, 'Fish = pez.']],
    mc: [['She ___ a rabbit.', ['has', 'have', 'haves'], 0, 'Con she se usa has.', 'gram']] });

  /* ---------- Unidad 5 · La casa ---------- */
  L.push({ u: 5, id: 'u5house1', after: 'u5l7', icon: '🏠', t: 'La casa: cuartos y muebles',
    teach: [
      { title: 'Los cuartos', lead: 'Para decir en qué parte de la casa estás:', ex: `house ; casa ; 🏠 ; jaus
room ; cuarto / habitación ; 🚪 ; rum
kitchen ; cocina ; 🍳 ; kíchen
bathroom ; baño ; 🛁 ; báthrum
bedroom ; dormitorio ; 🛏️ ; bédrum
living room ; sala de estar ; 🛋️ ; líving rum
garden ; jardín ; 🌳 ; gárden
garage ; garaje ; 🚗 ; garásh`, why: 'Para decir dónde estás: <b>I am in the kitchen.</b> Con la casa en general: <b>I am at home.</b>' },
      { title: 'Los muebles y objetos', lead: 'Lo que hay dentro de cada cuarto:', ex: `bed ; cama ; 🛏️ ; bed
table ; mesa ; 🍽️ ; téibol
chair ; silla ; 🪑 ; cher
sofa ; sofá ; 🛋️ ; sófa
lamp ; lámpara ; 💡 ; lamp
window ; ventana ; 🪟 ; uíndou
door ; puerta ; 🚪 ; dor
fridge ; heladera / refrigerador ; 🧊 ; frich
shower ; ducha ; 🚿 ; sháuer
TV ; tele ; 📺 ; ti-vi` }
    ],
    sentences: [['Estoy en la cocina.', 'I am in the kitchen.', 'bedroom at'], ['Esta es mi habitación.', 'This is my bedroom.', 'that kitchen'], ['Tengo una lámpara.', 'I have a lamp.', 'has table']],
    tf: [['La «kitchen» es el cuarto donde se cocina.', true, 'Kitchen = cocina.'], ['La «bedroom» es el cuarto donde te bañas.', false, 'Bedroom = dormitorio. Bathroom = baño.']] });
  L.push({ u: 5, id: 'u5house2', after: 'u5house1', icon: '🛋️', t: '¿Qué tienes en tu casa?',
    teach: [
      { title: 'Más cosas de la casa', lead: 'Para hablar de tus cosas:', ex: `bookshelf ; estantería ; 📚 ; búkshelf
carpet ; alfombra ; 🟫 ; cárpet
mirror ; espejo ; 🪞 ; mírror
sink ; lavabo / pileta ; 🚰 ; sink
oven ; horno ; 🔥 ; ávn
washing machine ; lavarropas / lavadora ; 🧺 ; uóshing machín
plant ; planta ; 🪴 ; plant
picture ; cuadro / foto ; 🖼️ ; píkchur
wardrobe ; armario ; 🚪 ; uórdroub` },
      { title: 'Preguntar y responder', lead: 'Para preguntar qué tiene alguien en su casa:', ex: `Do you have a sofa? ; ¿Tienes un sofá? ; 🛋️ ; du iu jav a sófa
Yes, I do. ; Sí, tengo. ; ✅ ; yes ai du
No, I don't. ; No, no tengo. ; ❌ ; nou ai dount
What do you have in your room? ; ¿Qué tienes en tu cuarto? ; ❓ ; juat du iu jav in ior rum`, why: 'La respuesta corta repite <b>do</b>: Yes, I <b>do</b>. / No, I <b>don\'t</b>. No dices «Yes, I have» en la respuesta corta.' }
    ],
    sentences: [['¿Tienes un espejo?', 'Do you have a mirror?', 'does'], ['Sí, tengo.', 'Yes, I do.', 'have'], ['No, no tengo.', "No, I don't.", 'doesn\'t']],
    mc: [['«Do you have a plant?» — «No, ___»', ["I don't.", 'I haven\'t.', "I doesn't."], 0, 'La respuesta corta usa do: No, I don\'t.', 'gram']] });

  /* ---------- Unidad 6 · Profesiones ---------- */
  L.push({ u: 6, id: 'u6jobs1', before: 'u6l1', icon: '💼', t: 'Profesiones',
    teach: [
      { title: 'Profesiones comunes (1)', lead: 'Para decir a qué te dedicas: <b>I am a…</b>. Antes de vocal, <b>an</b>:', ex: `a teacher ; profesor / profesora ; 🧑‍🏫 ; ticher
a doctor ; médico / médica ; 🩺 ; dóctor
a nurse ; enfermero / enfermera ; 👩‍⚕️ ; ners
a driver ; conductor / conductora ; 🚕 ; dráiver
an engineer ; ingeniero / ingeniera ; 👷 ; enyiníer
a lawyer ; abogado / abogada ; ⚖️ ; lóier
a cook ; cocinero / cocinera ; 👨‍🍳 ; kuk
a waiter ; mesero / camarero ; 🍽️ ; uéiter
a student ; estudiante ; 🎓 ; stiúdent`, why: 'En inglés la profesión lleva <b>a</b> o <b>an</b>: <b>I am a teacher</b>, <b>I am an engineer</b>. No se dice «I am teacher».' },
      { title: 'Profesiones comunes (2)', lead: 'Más profesiones para presentarte o hablar de tu familia:', ex: `a police officer ; policía ; 👮 ; polís ófiser
a firefighter ; bombero / bombera ; 🧑‍🚒 ; fáirfaiter
a farmer ; agricultor / agricultora ; 🧑‍🌾 ; fármer
a mechanic ; mecánico / mecánica ; 🔧 ; mekánik
an artist ; artista ; 🎨 ; ártist
a photographer ; fotógrafo / fotógrafa ; 📷 ; fotógrafer
an accountant ; contador / contadora ; 🧮 ; akáuntant
a programmer ; programador / programadora ; 💻 ; prógramer
a shop assistant ; vendedor / vendedora ; 🛍️ ; shop asístant
a dentist ; dentista ; 🦷 ; déntist` }
    ],
    sentences: [['Soy profesora.', 'I am a teacher.', 'an'], ['Él es ingeniero.', 'He is an engineer.', 'a'], ['Mi mamá es enfermera.', 'My mom is a nurse.', 'an'], ['Ella es médica.', 'She is a doctor.', 'an']],
    tf: [['Se dice «I am an teacher».', false, 'Delante de consonante se usa a: I am a teacher.'], ['«Doctor» y «nurse» son profesiones.', true, 'Doctor = médico, nurse = enfermero.']],
    mc: [['¿Cuál es correcta?', ['I am an engineer.', 'I am a engineer.', 'I am engineer.'], 0, 'Engineer empieza con sonido de vocal (e): an engineer.', 'gram']],
    type: [['Escribe en inglés: «Soy estudiante.»', ['I am a student.', "I'm a student.", 'I am a student', "I'm a student"], 'I am a student. También vale I\'m a student.']] });
  L.push({ u: 6, id: 'u6jobs2', after: 'u6l4', icon: '🏢', t: 'Dónde trabajas',
    teach: [
      { title: 'Lugares de trabajo', lead: 'Para decir dónde trabaja alguien:', ex: `hospital ; hospital ; 🏥 ; jóspital
school ; escuela ; 🏫 ; scul
office ; oficina ; 🏢 ; ófis
restaurant ; restaurante ; 🍽️ ; réstorant
shop ; tienda ; 🛍️ ; shop
factory ; fábrica ; 🏭 ; fáctori
farm ; granja / campo ; 🚜 ; farm
hotel ; hotel ; 🏨 ; jotél
bank ; banco ; 🏦 ; bank`, why: 'Se dice <b>I work in</b> un lugar cerrado: <b>I work in an office</b>. Con la empresa: <b>I work for</b> + nombre.' },
      { title: 'Preguntar por el trabajo', lead: 'Dos preguntas útiles para conocer a alguien:', ex: `What do you do? ; ¿A qué te dedicas? ; ❓ ; juat du iu du
I am a nurse. ; Soy enfermera. ; 👩‍⚕️ ; ai am a ners
Where do you work? ; ¿Dónde trabajas? ; ❓ ; juér du iu uerk
I work in a hospital. ; Trabajo en un hospital. ; 🏥 ; ai uerk in a jóspital
She works in a school. ; Ella trabaja en una escuela. ; 🏫 ; shi uerks in a scul` }
    ],
    sentences: [['Trabajo en un banco.', 'I work in a bank.', 'at'], ['Ella trabaja en una escuela.', 'She works in a school.', 'work'], ['¿Dónde trabajas?', 'Where do you work?', 'does'], ['¿A qué te dedicas?', 'What do you do?', 'does']],
    tf: [['«What do you do?» pregunta por tu trabajo.', true, 'Sí: «¿A qué te dedicas?».']] });

  /* ---------- Unidad 7 · Envases y cantidades ---------- */
  L.push({ u: 7, id: 'u7cont', after: 'u7l1', icon: '🥤', t: 'Envases y cantidades',
    teach: [
      { title: 'Un vaso, una taza, una botella…', lead: 'Para contar lo que no se puede contar solo (agua, leche, arroz) usamos un envase + <b>of</b>:', ex: `a bottle of water ; una botella de agua ; 💧 ; a bótol of uóter
a glass of milk ; un vaso de leche ; 🥛 ; a glas of milk
a cup of tea ; una taza de té ; 🍵 ; a cap of ti
a bowl of soup ; un plato hondo de sopa ; 🍲 ; a boul of sup
a slice of bread ; una rebanada de pan ; 🍞 ; a slais of bred
a piece of cake ; un pedazo de torta ; 🍰 ; a pis of keik
a kilo of rice ; un kilo de arroz ; 🍚 ; a kílo of rais
a packet of pasta ; un paquete de pasta ; 🍝 ; a pákit of pásta
a can of cola ; una lata de gaseosa ; 🥫 ; a kan of kóula`, why: 'Siempre lleva <b>of</b>: <b>a bottle of water</b>. En plural, se cambia el envase: <b>two bottles of water</b>.' },
      { title: 'Cuántos y cuánto', lead: 'Para preguntar por cantidades:', ex: `How much water? ; ¿Cuánta agua? ; ❓ ; jau mach uóter
How many eggs? ; ¿Cuántos huevos? ; ❓ ; jau méni egs
two bottles of water ; dos botellas de agua ; 💧💧 ; tu bótols of uóter
some ; algo de / unos ; ➕ ; sam` }
    ],
    sentences: [['Una botella de agua.', 'A bottle of water.', 'glass'], ['Una taza de té.', 'A cup of tea.', 'glass'], ['Dos botellas de agua.', 'Two bottles of water.', 'bottle'], ['Un kilo de arroz.', 'A kilo of rice.', 'pack']],
    tf: [['Se dice «a bottle water».', false, 'Falta of: a bottle of water.']] });

  /* ---------- Unidad 8 · El pueblo y la ciudad ---------- */
  L.push({ u: 8, id: 'u8art', after: 'u8l3', icon: '🔤', t: 'A y the',
    teach: [
      { title: 'A / an: una cosa cualquiera', lead: 'Usa <b>a</b> o <b>an</b> cuando hablas de algo por primera vez o de una cosa cualquiera:', ex: `I see a park. ; Veo un parque. ; 🌳 ; ai si a park
There is a bank. ; Hay un banco. ; 🏦 ; der is a bank
She has an apple. ; Ella tiene una manzana. ; 🍎 ; shi jas an ápl`, why: '<b>A</b> = un / una (cualquiera). <b>An</b> = lo mismo, pero antes de sonido de vocal: <b>an</b> apple, <b>an</b> hour.' },
      { title: 'The: la cosa conocida', lead: 'Usa <b>the</b> cuando los dos saben de qué cosa hablas, o cuando solo hay una:', ex: `The bank is near the station. ; El banco está cerca de la estación. ; 🏦 ; de bank is nir de stéishon
Open the door. ; Abre la puerta. ; 🚪 ; óupen de dor
the sun ; el sol (solo hay uno) ; ☀️ ; de san
I see a dog. The dog is big. ; Veo un perro. El perro es grande. ; 🐶 ; ai si a dog de dog is big`, tip: '<b>The</b> sirve para singular y plural, con cualquier palabra: the dog, the dogs, the apple.' }
    ],
    pool: C2.E(`a park ; un parque ; 🌳
the park ; el parque ; 🌳
a bank ; un banco ; 🏦
the bank ; el banco ; 🏦`),
    sentences: [['Veo un parque.', 'I see a park.', 'the'], ['El banco está cerca.', 'The bank is near.', 'a'], ['Ella tiene una manzana.', 'She has an apple.', 'a']],
    tf: [['Se dice «an park».', false, 'Park empieza con consonante: a park.'], ['«The» se usa cuando los dos saben de qué cosa se habla.', true, 'Por eso: «Open the door».']],
    mc: [['___ sun is hot.', ['The', 'A', 'An'], 0, 'Solo hay un sol, por eso the.', 'gram'], ['I have ___ umbrella.', ['an', 'a', 'the'], 0, 'Umbrella empieza con sonido de vocal: an umbrella.', 'gram']] });
  L.push({ u: 8, id: 'u8conj', after: 'u8art', icon: '🔗', t: 'And y but',
    teach: [
      { title: 'And: sumar, but: contrastar', lead: 'Para unir dos ideas en una sola frase:', ex: `and ; y ; ➕ ; and
but ; pero ; ↔️ ; bat
I like tea and coffee. ; Me gusta el té y el café. ; ☕ ; ai laik ti and cófi
The hotel is big, but the rooms are small. ; El hotel es grande, pero las habitaciones son pequeñas. ; 🏨 ; de jotél is big bat de rums ar smol
It is small but nice. ; Es pequeño pero lindo. ; 🙂 ; it is smol bat nais`, why: '<b>And</b> suma cosas parecidas. <b>But</b> muestra un contraste. Antes de <b>but</b> suele ir una coma.' }
    ],
    pool: C2.E(`and ; y ; ➕
but ; pero ; ↔️`),
    sentences: [['Me gusta el té y el café.', 'I like tea and coffee.', 'but'], ['Es pequeño pero lindo.', 'It is small but nice.', 'and'], ['El hotel es grande, pero caro.', 'The hotel is big, but expensive.', 'and']],
    mc: [['Me gusta correr, ___ no me gusta nadar.', ['but', 'and', 'because'], 0, 'Hay un contraste: but.', 'gram'], ['I have a dog ___ a cat.', ['and', 'but', 'the'], 0, 'Se suman dos mascotas: and.', 'gram']],
    tf: [['«But» significa «y».', false, 'But = pero. And = y.']] });
  L.push({ u: 8, id: 'u8adj', after: 'u8conj', icon: '🏙️', t: 'Describir lugares',
    teach: [
      { title: 'Adjetivos para lugares', lead: 'Los adjetivos van <b>antes del sustantivo</b> y no cambian: <b>a big city</b>, <b>big cities</b>.', ex: `big ; grande ; 🐘 ; big
small ; pequeño ; 🐭 ; smol
old ; viejo / antiguo ; 🏛️ ; ould
new ; nuevo ; ✨ ; niu
beautiful ; hermoso ; 🌅 ; biútiful
quiet ; tranquilo / silencioso ; 🤫 ; cuáiet
noisy ; ruidoso ; 📢 ; nóisi
busy ; concurrido / ocupado ; 🚦 ; bísi
clean ; limpio ; ✨ ; clin
dirty ; sucio ; 🗑️ ; dérti
cheap ; barato ; 💲 ; chip
expensive ; caro ; 💎 ; ikspénsiv`, why: 'En español: «una ciudad grande». En inglés: <b>a big city</b>. El adjetivo va <b>antes</b>, y no lleva <b>-s</b> en plural: <b>big cities</b>.' }
    ],
    sentences: [['Es una ciudad grande.', 'It is a big city.', 'bigs'], ['Es un hotel barato.', 'It is a cheap hotel.', 'hotels'], ['Mi ciudad es tranquila.', 'My city is quiet.', 'noisy'], ['Es un parque hermoso.', 'It is a beautiful park.', 'parks']],
    tf: [['En inglés se dice «a city big».', false, 'El adjetivo va antes: a big city.']] });
  L.push({ u: 8, id: 'u8bec', after: 'u8adj', icon: '💡', t: 'Because: dar razones',
    teach: [
      { title: 'Because', lead: '<b>Because</b> significa «porque». Sirve para dar una razón:', ex: `Why? ; ¿Por qué? ; ❓ ; juai
because ; porque ; 💡 ; bicós
I like London because it is big. ; Me gusta Londres porque es grande. ; 🏙️ ; ai laik lándon bicós it is big
I like this park because it is quiet. ; Me gusta este parque porque es tranquilo. ; 🌳 ; ai laik dis park bicós it is cuáiet
Why do you like it? ; ¿Por qué te gusta? ; ❓ ; juai du iu laik it`, why: 'La pregunta es <b>Why</b> (por qué) y la respuesta empieza con <b>Because</b> (porque). En español son diferentes palabras, y en inglés también.' }
    ],
    pool: C2.E(`Why? ; ¿Por qué? ; ❓
because ; porque ; 💡`),
    sentences: [['Me gusta este parque porque es tranquilo.', 'I like this park because it is quiet.', 'but'], ['¿Por qué te gusta?', 'Why do you like it?', 'because'], ['Me gusta porque es barato.', 'I like it because it is cheap.', 'but']],
    mc: [['— Why do you like it? — ___ it is nice.', ['Because', 'But', 'And'], 0, 'Para dar una razón se usa because.', 'gram']],
    tf: [['«Why» significa «porque».', false, 'Why = ¿por qué? Because = porque.']] });

  /* ---------- Unidad 10 · Más ropa ---------- */
  L.push({ u: 10, id: 'u10clo', after: 'u10l1', icon: '🧥', t: 'Más ropa y accesorios',
    teach: [
      { title: 'Ropa de todos los días', lead: 'Para hablar de lo que te pones:', ex: `shirt ; camisa ; 👔 ; shert
T-shirt ; remera / camiseta ; 👕 ; ti-shert
sweater ; suéter / buzo ; 🧶 ; suéter
jacket ; chaqueta / campera ; 🧥 ; yáket
coat ; abrigo ; 🧥 ; cout
jeans ; jeans / vaqueros ; 👖 ; yins
skirt ; falda ; 👗 ; skert
dress ; vestido ; 👗 ; dres
shorts ; pantalones cortos ; 🩳 ; shorts
pyjamas ; pijama ; 😴 ; payámas` },
      { title: 'Zapatos y accesorios', lead: 'Algunas palabras siempre van en plural (shoes, jeans, shorts, glasses):', ex: `shoes ; zapatos ; 👞 ; shus
boots ; botas ; 🥾 ; buts
trainers ; zapatillas deportivas ; 👟 ; tréiners
socks ; medias / calcetines ; 🧦 ; soks
hat ; sombrero / gorro ; 🎩 ; jat
scarf ; bufanda ; 🧣 ; skarf
gloves ; guantes ; 🧤 ; glavs
belt ; cinturón ; 🪢 ; belt
bag ; bolso / mochila ; 👜 ; bag`, tip: 'Lo que viene en pares va en plural: <b>my jeans are blue</b>, <b>these shoes are new</b>.' }
    ],
    sentences: [['Tengo una chaqueta azul.', 'I have a blue jacket.', 'jackets'], ['Mis zapatos son nuevos.', 'My shoes are new.', 'is'], ['Mis jeans son azules.', 'My jeans are blue.', 'is']],
    tf: [['«Jeans» se usa en plural.', true, 'My jeans are blue (no «my jeans is»).']] });
})();
