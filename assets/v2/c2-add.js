/* Curso v2 · tarjetas que se agregan a lecciones existentes (todo lo que después se pregunta tiene que haberse enseñado antes) */
(function () {
  if (!window.C2) return;
  const A = window.C2.add;
  A.u1l4 = [{ title: 'Una palabra más: Spanish', lead: 'Más adelante vas a ver muchas nacionalidades. Por ahora, una que te piden aquí:', ex: `Spanish ; español / española (idioma o nacionalidad) ; 🗣️ ; spánish
Are you Spanish? ; ¿Eres español? ; ❓ ; ar iu spánish` }];

  A.u2l2 = [{ title: 'Para decir de dónde eres', lead: 'Tres palabras que vas a usar en esta unidad:', ex: `from ; de (tu país o tu ciudad) ; 📍 ; from
I am from Brazil. ; Soy de Brasil. ; 🌎 ; ai am from brasíl
small ; pequeño / pequeña ; 🤏 ; smol`, why: 'En inglés no hay «soy de» como dos palabras: se dice <b>I am from</b> (literalmente «yo soy desde»).' }];

  A.u2l3 = [{ title: 'English', lead: 'Una palabra que vas a escribir:', ex: `English ; inglés / inglesa ; 🗣️ ; ínglish
Are you English? ; ¿Eres inglés? ; ❓ ; ar iu ínglish` }];

  A.u2l4 = [{ title: 'Nacionalidades más usadas', lead: 'La nacionalidad casi siempre termina en <b>-an</b>, <b>-ian</b>, <b>-ish</b>, <b>-ese</b> o <b>-ch</b>. Se escribe con mayúscula.', ex: `Argentinian ; argentino / argentina ; 🌎 ; arhentínian
Mexican ; mexicano / mexicana ; 🌮 ; méxican
Colombian ; colombiano / colombiana ; ☕ ; colómbian
Chilean ; chileno / chilena ; 🌎 ; chílian
Peruvian ; peruano / peruana ; 🌎 ; perúvian
Spanish ; español / española ; 🌍 ; spánish
American ; estadounidense ; 🌎 ; américan
Brazilian ; brasileño / brasileña ; 🌎 ; brasílian
French ; francés / francesa ; 🥖 ; french
Italian ; italiano / italiana ; 🍝 ; itálian
German ; alemán / alemana ; 🌍 ; yérman
Chinese ; chino / china ; 🌏 ; chainís
Japanese ; japonés / japonesa ; 🌏 ; yapanís
English ; inglés / inglesa ; 🌍 ; ínglish`, why: 'Los países también llevan mayúscula: <b>Italy → Italian</b>, <b>Japan → Japanese</b>, <b>China → Chinese</b>, <b>Germany → German</b>.', after: 0 }];

  A.u2l5 = [{ title: 'Más idiomas', lead: 'El idioma se escribe igual que la nacionalidad:', ex: `Portuguese ; portugués ; 🗣️ ; portuguís
Chinese ; chino ; 🗣️ ; chainís
Italian ; italiano ; 🗣️ ; itálian
language ; idioma ; 💬 ; léngüich
friendly ; amable / simpático ; 😊 ; fréndli` }];

  A.u2l6 = [{ title: 'Las palabras de la frase', lead: 'En la frase <b>Can you spell that, please?</b> hay cuatro palabras nuevas. Aquí está cada una:', ex: `Can you…? ; ¿Puedes…? (para pedir algo) ; 🙏 ; kan iu
spell ; deletrear ; 🔤 ; spel
that ; eso ; 👆 ; dat
please ; por favor ; 🙏 ; plis
Can you spell that, please? ; ¿Puedes deletrearlo, por favor? ; 💬 ; kan iu spel dat plis`, why: '<b>Can you…?</b> sirve para pedir algo con educación. <b>That</b> es «eso». Todo junto: «¿puedes deletrear eso, por favor?». Más adelante verás <b>can</b> con más detalle.', after: 5 }];

  A.u3l3 = [{ title: 'Dad y mom', lead: 'En la vida diaria casi nadie dice «father» y «mother». Dicen:', ex: `dad ; papá ; 👨 ; dad
mom ; mamá ; 👩 ; mom
My dad is 50. ; Mi papá tiene 50. ; 🎂 ; mai dad is fífti` }];
  A.u3l4 = [{ title: 'Email y web', lead: 'Para dictar una dirección:', ex: `gmail ; gmail ; ✉️ ; yímeil
web ; web ; 🌐 ; ueb
@ ; arroba (en inglés: «at») ; 📧 ; at
. ; punto (en inglés: «dot») ; ⚫ ; dot` }];
  A.u3dates = [{ title: 'Los 12 meses', lead: 'Los meses se escriben con mayúscula:', ex: `January ; enero ; ❄️ ; yánuari
February ; febrero ; 💘 ; fébruari
March ; marzo ; 🌱 ; march
April ; abril ; 🌧️ ; éipril
May ; mayo ; 🌸 ; mei
June ; junio ; ☀️ ; yun
July ; julio ; 🎆 ; yulái
August ; agosto ; 🏖️ ; ógast
September ; septiembre ; 🍂 ; septémber
October ; octubre ; 🎃 ; octóuber
November ; noviembre ; 🍁 ; novémber
December ; diciembre ; 🎄 ; disémber` }];

  A.u4l1 = [{ title: 'La familia en plural', lead: 'Para hablar de más de uno, agrega <b>-s</b>:', ex: `brothers ; hermanos ; 👦👦 ; bráders
sisters ; hermanas ; 👧👧 ; sísters
sons ; hijos ; 👦 ; sans
daughters ; hijas ; 👧 ; dóters
parents ; padres (papá y mamá) ; 👨‍👩‍👧 ; pérents
children ; niños / hijos (plural irregular) ; 🧒 ; children` }];

  A.u4l5 = [{ title: 'Cat y otros animales', lead: 'Para hablar de lo que tiene alguien:', ex: `cat ; gato ; 🐱 ; cat
I have a cat. ; Tengo un gato. ; 🐱 ; ai jav a cat
She has a cat. ; Ella tiene un gato. ; 🐱 ; shi jas a cat` }];
  A.u5l1 = [{ title: 'A o an con objetos', lead: 'Antes de una vocal (a, e, i, o, u) se usa <b>an</b>:', ex: `a key ; una llave ; 🔑 ; a ki
an apple ; una manzana ; 🍎 ; an ápl
an umbrella ; un paraguas ; ☂️ ; an ambréla
a box ; una caja ; 📦 ; a box` }];
  A.u5l2 = [{ title: 'Plurales con reglas', lead: 'No siempre se agrega solo -s:', ex: `box → boxes ; caja → cajas (termina en x, s, ch, sh: +es) ; 📦 ; bóxes
baby → babies ; bebé → bebés (consonante + y: cambia a -ies) ; 👶 ; béibis
city → cities ; ciudad → ciudades ; 🏙️ ; sítis
knife → knives ; cuchillo → cuchillos (f/fe: cambia a -ves) ; 🔪 ; naivs
tomato → tomatoes ; tomate → tomates ; 🍅 ; tomeitos` }];
  A.u5l5 = [{ title: 'Plural de tomato', lead: 'Algunas palabras terminadas en -o agregan -es:', ex: `tomatoes ; tomates ; 🍅 ; tomeitos
potatoes ; papas / patatas ; 🥔 ; potéitos` }];

  A.u6l2 = [{ title: 'Verbos nuevos: la forma con -s', lead: 'Con he / she / it el verbo cambia. Estos son los cambios:', ex: `I work → she works ; trabajo → ella trabaja ; 💼 ; ai uerk → shi uerks
I study → he studies ; estudio → él estudia (consonante + y: -ies) ; 📚 ; ai stádi → hi stádis
by bus ; en autobús ; 🚌 ; bai bas`, why: 'En inglés, <b>he / she / it</b> agrega <b>-s</b> al verbo. Si el verbo termina en consonante + <b>y</b>, cambia a <b>-ies</b>: study → studies.' }];
  A.u6l3 = [{ title: 'Likes y Mondays', lead: 'Dos palabras que verás en las frases:', ex: `likes ; le gusta (he / she / it) ; 👍 ; laiks
on Mondays ; los lunes (cada lunes) ; 📅 ; on mándeis
drinks ; bebe (he / she / it) ; 🥤 ; drinks` }];
  A.u6l5 = [{ title: 'Adverbios de frecuencia', lead: 'Dicen cuántas veces haces algo. Van <b>antes del verbo</b>:', ex: `always ; siempre (100%) ; ✅ ; ólueis
usually ; normalmente ; 👍 ; iúshuali
often ; a menudo ; 🔁 ; ófen
sometimes ; a veces ; 🌗 ; samtáims
never ; nunca (0%) ; ⛔ ; néver`, why: 'En inglés van antes del verbo: <b>I always drink coffee</b>. Con <b>to be</b>, van después: <b>I am always tired</b>.' }];
  A.u6l9 = [{ title: 'Palabras para tu workbook', lead: 'Para escribir sobre tu rutina vas a necesitar:', ex: `play football ; jugar al fútbol ; ⚽ ; plei fútbol
gym ; gimnasio ; 🏋️ ; yim
go to the gym ; ir al gimnasio ; 🏋️ ; gou tu de yim
studies ; estudia (he / she) ; 📚 ; stádis` }];

  A.u7l1 = [{ title: 'Eat y want', lead: 'Dos verbos que vas a usar siempre con la comida:', ex: `eat ; comer ; 🍽️ ; it
want ; querer ; 🙋 ; uont
I eat rice. ; Como arroz. ; 🍚 ; ai it rais
I want water. ; Quiero agua. ; 💧 ; ai uont uóter` }];
  A.u7l5 = [{ title: 'Love, loves y but', lead: 'Para decir cuánto te gusta algo, y para contrastar:', ex: `love / loves ; amar, encantar ; ❤️ ; lav / lavs
playing ; jugando / jugar (después de like, love, hate) ; 🎮 ; pléiing
but ; pero ; ↔️ ; bat
I like fish, but I don't like rice. ; Me gusta el pescado, pero no el arroz. ; 🐟 ; ai laik fish bat ai dount laik rais` }];

  A.u8l1 = [{ title: 'Next to y plurales', lead: 'Para decir dónde está algo:', ex: `next to ; al lado de ; ↔️ ; nekst tu
parks ; parques ; 🌳 ; parks
museums ; museos ; 🏛️ ; miuzíams` }];
  A.u8l4 = [{ title: 'Door y las órdenes', lead: 'Las órdenes usan el verbo solo, sin <b>you</b>:', ex: `door ; puerta ; 🚪 ; dor
Open the door. ; Abre la puerta. ; 🚪 ; óupen de dor
Close the door. ; Cierra la puerta. ; 🚪 ; clous de dor` }];

  A.u9l1 = [{ title: 'Más pasatiempos', lead: 'Con deportes y juegos se usa <b>play</b>; con otras actividades, <b>do</b> o <b>go</b>:', ex: `play chess ; jugar al ajedrez ; ♟️ ; plei ches
play the guitar ; tocar la guitarra ; 🎸 ; plei de guitár
play tennis ; jugar al tenis ; 🎾 ; plei ténis
do yoga ; hacer yoga ; 🧘 ; du yóga` }];
  A.u9l2 = [{ title: 'Can y well', lead: '<b>Can</b> significa «poder» o «saber hacer». Siempre se queda igual, para todas las personas:', ex: `I can swim. ; Sé nadar. ; 🏊 ; ai kan suim
She can play the guitar. ; Ella sabe tocar la guitarra. ; 🎸 ; shi kan plei de guitár
well ; bien ; 👍 ; uel
He can cook well. ; Él cocina bien. ; 👨‍🍳 ; hi kan kuk uel`, why: 'Nunca dices <b>cans</b> ni <b>does can</b>. Siempre <b>can</b>: I can, you can, she can.' }];
  A.u9l3 = [{ title: 'Drive y otras habilidades', lead: 'Más verbos para usar con can:', ex: `drive ; manejar / conducir ; 🚗 ; draiv
Can you drive? ; ¿Sabes manejar? ; 🚗 ; kan iu draiv
Yes, I can. / No, I can't. ; Sí. / No. ; 💬 ; yes ai kan / nou ai kant` }];
  A.u9l9 = [{ title: 'Palabras de tu workbook', lead: 'Para escribir sobre tus pasatiempos:', ex: `tennis ; tenis ; 🎾 ; ténis
yoga ; yoga ; 🧘 ; yóga
drive ; manejar ; 🚗 ; draiv` }];

  A.u10l1 = [{ title: 'Wear: llevar puesto', lead: 'Para decir qué ropa tiene alguien:', ex: `wear / wears ; llevar puesto / lleva puesto ; 👕 ; uer / uers
She wears a red dress. ; Ella lleva un vestido rojo. ; 👗 ; shi uers a red dres` }];
  A.u10l4 = [{ title: 'Bigger y smaller', lead: 'Para pedir otro talle:', ex: `bigger ; más grande ; ➕ ; bíguer
smaller ; más pequeño ; ➖ ; smóler
Do you have a smaller size? ; ¿Tiene un talle más pequeño? ; 👕 ; du iu jav a smóler sais` }];
  A.u10l5 = [{ title: 'Prefer', lead: 'Cuando eliges entre dos cosas:', ex: `prefer ; preferir ; ⭐ ; prifér
I prefer the blue one. ; Prefiero el azul. ; 🔵 ; ai prifér de blu uan` }];

  A.u11l1 = [{ title: 'Verbos con -ing', lead: 'Para lo que pasa ahora: <b>am / is / are + verbo con -ing</b>.', ex: `playing ; jugando ; 🎮 ; pléiing
reading ; leyendo ; 📖 ; ríding
sitting ; sentado ; 🪑 ; síting
studying ; estudiando ; 📚 ; stádiing
cooking ; cocinando ; 🍳 ; kúking
dancing ; bailando ; 💃 ; dánsing
writing ; escribiendo ; ✍️ ; ráiting
swimming ; nadando ; 🏊 ; suíming`, why: 'Si el verbo termina en <b>e</b>, se quita: dance → dancing. Si termina en consonante-vocal-consonante, se duplica: sit → sitting, swim → swimming.' }];
  A.u11l2 = [{ title: 'Raining y studying', lead: 'El clima también usa -ing:', ex: `It is raining. ; Está lloviendo. ; 🌧️ ; it is réining
I am studying. ; Estoy estudiando. ; 📚 ; ai am stádiing
playing ; jugando ; 🎮 ; pléiing` }];
  A.u11l3 = [{ title: 'Verbos que no suelen llevar -ing', lead: 'Con <b>like, want, have</b> (gustos, deseos, posesión) se usa el presente simple, no el -ing:', ex: `I like music. ; Me gusta la música. ; 🎵 ; ai laik miúsik
I want tea. ; Quiero té. ; 🍵 ; ai uont ti
sings ; canta (he / she) ; 🎤 ; sings
song ; canción ; 🎶 ; song
drinking ; bebiendo ; 🥤 ; drínking
having ; teniendo / comiendo ; 🍽️ ; jáving
singing ; cantando ; 🎤 ; síng-ing`, why: 'No dices «I am <b>liking</b>». Dices <b>I like</b>. Pero con <b>have</b> como «comer o tomar», sí: <b>I am having lunch</b>.' }];
  A.u11l4 = [{ title: 'Listening y watching', lead: 'Para describir una foto:', ex: `listening to music ; escuchando música ; 🎧 ; lísening tu miúsik
watching TV ; viendo la tele ; 📺 ; uóching ti-vi
TV ; tele ; 📺 ; ti-vi` }];
  A.u11l9 = [{ title: 'Palabras de tu workbook', lead: 'Para escribir sobre lo que pasa ahora:', ex: `drinking ; bebiendo ; 🥤 ; drínking
watching TV ; viendo la tele ; 📺 ; uóching ti-vi
writing ; escribiendo ; ✍️ ; ráiting
wanting ; queriendo (casi no se usa) ; ❌ ; uónting
sleeping ; durmiendo ; 😴 ; slíping` }];

  A.u12l1 = [{ title: 'Suitcases', lead: 'Para el aeropuerto:', ex: `suitcase ; valija / maleta ; 🧳 ; sútkeis
suitcases ; valijas / maletas ; 🧳🧳 ; sútkeisis` }];
  A.u12l5 = [{ title: 'Adjetivos -ed y -ing', lead: '<b>-ed</b> describe cómo te sientes. <b>-ing</b> describe lo que causa ese sentimiento:', ex: `bored ; aburrido (tú) ; 😐 ; bord
boring ; aburrido (la cosa) ; 🥱 ; bóring
interesting ; interesante ; 🤔 ; íntresting
exciting ; emocionante ; 🤩 ; iksáiting
tiring ; cansador ; 😫 ; táiring
film ; película ; 🎬 ; film`, why: '«Estoy aburrido» = <b>I am bored</b>. «La película es aburrida» = <b>The film is boring</b>.' }];
  A.u13l3 = [{ title: 'Born', lead: 'Para decir dónde naciste:', ex: `I was born in… ; Nací en… ; 👶 ; ai uos born in
born ; nacido ; 👶 ; born` }];
  A.u14l1 = [{ title: 'Verbos con -ed', lead: 'En pasado, los verbos regulares terminan en <b>-ed</b>:', ex: `liked ; me gustó ; 👍 ; laikt
tried ; intenté (try → tried) ; 💪 ; traid
studied ; estudié (study → studied) ; 📚 ; stádid
plan ; plan ; 🗓️ ; plan
visit ; visitar ; 🏛️ ; vísit` }];
  A.u14l2 = [{ title: 'Visit', lead: 'Para hablar del último viaje:', ex: `visit ; visitar ; 🏛️ ; vísit
visited ; visité ; 🏛️ ; vísited` }];
  A.u14l3 = [{ title: 'Made', lead: 'Algunos verbos son irregulares:', ex: `make → made ; hacer → hice ; 🛠️ ; meik → meid` }];
  A.u14l4 = [{ title: 'Find', lead: 'Otro irregular:', ex: `find → found ; encontrar → encontré ; 🔎 ; faind → faund` }];
  A.u14l5 = [{ title: 'Visit en negativo', lead: 'Con <b>didn\'t</b> el verbo vuelve a su forma base:', ex: `I didn't visit it. ; No lo visité. ; 🏛️ ; ai dídnt vísit it` }];
  A.u14l6 = [{ title: 'Castle', lead: 'Para preguntar por tu viaje:', ex: `castle ; castillo ; 🏰 ; kásel
Did you visit the castle? ; ¿Visitaste el castillo? ; 🏰 ; did iu vísit de kásel` }];
  A.u14l10 = [{ title: 'Palabras de tu workbook', lead: 'Para escribir sobre tu verano:', ex: `castle ; castillo ; 🏰 ; kásel
drank ; bebí (drink → drank) ; 🥤 ; drank
ill ; enfermo / enferma ; 🤒 ; il` }];
})();
