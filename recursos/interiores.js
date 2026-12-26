// La misma ruta relativa conserva la propuesta activa y funciona con file://.
const empresa={demo:true,instagram:'',catalogo:{tipo:'pdf',url:''},telefono:'34678085195',correo:'info@eitr.es'}
const telVisible='+'+empresa.telefono.replace(/(\d{2})(\d{3})(\d{3})(\d{3})/,'$1 $2 $3 $4')
const rutas={2:'sobre',17:'contacto',19:'jovenes',23:'dublin',45:'familias',71:'sobre#valores',media19:'jovenes#testimonios',viajes:'jovenes#album',media2:'sobre#album'}
const parametros=new URLSearchParams(location.search)
const pagina=['sobre','centros','contacto','familias','jovenes','dublin'].includes(parametros.get('pagina'))?parametros.get('pagina').split('#')[0]:''
const ruta=nombre=>'index.html?pagina='+nombre
const ir=(nombre,texto,clase='')=>`<a class="${clase}" href="${ruta(nombre)}">${texto}</a>`
const perfilesNav=()=>ir('familias','Familias')+ir('jovenes','Jóvenes')+ir('centros','Colegios y academias')
const motivos={sobre:'el equipo y los programas de EITR',familias:'los viajes de idiomas para familias y menores',jovenes:'las experiencias internacionales para jóvenes',centros:'las inmersiones para mi centro educativo',contacto:'las opciones de formación de EITR',dublin:'el programa de inglés en Dublín en verano de 2027'}
const origen=Object.hasOwn(motivos,parametros.get('desde'))?parametros.get('desde'):''
const tema=pagina==='contacto'&&origen?origen:pagina
const whatsapp='https://wa.me/'+empresa.telefono+'?text='+encodeURIComponent('Hola, me gustaría recibir más información sobre '+(motivos[tema]||'los programas de EITR')+'.')
function instagramLink(gallery=false){
 const url=empresa.instagram.trim()
 if(!url)return ''
 return gallery
  ? `<a class="instagramGallery" href="${url}" ${external}>Síguenos en Instagram</a>`
  : `<a href="${url}" ${external}>Instagram</a>`
}
function flotante(){
 return `<div class="floating"><a class="wa" href="${whatsapp}" ${external} aria-label="Consultar por WhatsApp en otra pestaña"><svg viewBox="0 0 32 32" width="32" height="32" aria-hidden="true" fill="currentColor"><path fill-rule="evenodd" d="M16 2a14 14 0 0 0-12.1 21L2 30.5l7.7-2A14 14 0 1 0 16 2Zm0 2.5a11.5 11.5 0 1 1-6 21.3l-4.5 1.1 1.2-4.3A11.5 11.5 0 0 1 16 4.5Z"/><path d="M11 9c-.8 0-2.6 1.8-2.6 4 0 3.5 5.2 9.8 11.1 10.1 1.6.1 3.9-1.1 4-3.1.1-.7 0-.9-.5-1.1l-3.3-1.6c-.5-.2-.7-.1-1 .3l-1.4 1.7c-.3.3-.6.3-1 .1a11 11 0 0 1-4.3-4c-.2-.4-.1-.6.2-1l1-1.3c.2-.3.2-.6.1-1L12.1 9.5c-.2-.5-.5-.5-1.1-.5Z"/></svg><span>¿En qué podemos ayudarte?</span></a></div>`
}
const programaDublin={
 lugar:'Dublín',carpetaVideo:'https://eitr.es/wp-content/uploads/2023/10/',titulo:'Verano en Dublín',pais:'Irlanda · 2027',imagen:'university.jpg',alt:'Estudiantes en un claustro universitario, imagen ilustrativa de EITR',
 intro:'Inglés por las mañanas y actividades por la tarde y por la noche. Una inmersión en el centro de Dublín para jóvenes de 12 a 17 años.',
 datos:[['Destino','Dublín, Irlanda'],['Edad','12 a 17 años'],['Salidas','Domingos de julio y agosto'],['Alojamiento','Residencia o familia']],
 secciones:[
 ['Dónde estudiarás','Las clases se desarrollan en un campus universitario y en un colegio privado cercano. Dos recintos conectados combinan edificios del siglo XIX con instalaciones modernas en el centro de la capital irlandesa.'],
 ['En la residencia del campus','Tendrás habitación individual con armario, escritorio y silla. Compartirás el baño con otras tres personas. Cada cuatro habitaciones disponen de cocina y salón comunes. La limpieza de las habitaciones se realiza dos veces por semana.'],
 ['Con una familia irlandesa','La familia te recogerá en el campus el día de llegada. Podrás practicar inglés en casa y conocer las costumbres locales. La habitación puede ser individual o compartida con un estudiante de otra nacionalidad.']],
 videos:[['Dublín en 2023','dublin-verano-2023.mp4',3],['Otra mirada al programa','diseo-sin-ttulo1.mp4',2]],
 preguntas:[['¿Qué domingo puedo empezar?','La ficha indica domingos de julio y agosto. Consulta con EITR la fecha concreta y la disponibilidad de alojamiento antes de reservar.']],
relacionados:[24,22,73]
}
const fotosViaje={
 '4.jpeg':'Entrega de diplomas en clase','5.jpeg':'Partido en el campo de deportes','de-excursion-campa.jpg':'Excursión en grupo','cork-summer.jpg':'Verano en Cork','campa-kent.jpeg':'Actividades deportivas en Kent','20220625_092129.jpg':'El grupo de EITR en el parque','sobrenosotros-gallery5.jpg':'Encuentro en Hammersmith','sobrenosotros-gallery1.jpg':'Viaje a China','sobrenosotros-gallery23.jpg':'Trabajo en grupo'
}
function galeria(titulo,fotos){
 return `<section id="album" class="wrap interior-block"><small>Álbum de EITR</small><h2>${titulo}</h2><div class="album">${fotos.map(f=>`<button data-photo="${f}" aria-label="Ampliar foto · ${fotosViaje[f]}"><img loading="lazy" src="${path+f}" alt="${fotosViaje[f]}"><span aria-hidden="true">＋</span></button>`).join('')}</div>${instagramLink(true)}</section>`
}
function preguntas(items){
 return `<section class="wrap interior-block"><small>Antes de decidir</small><h2>Preguntas frecuentes</h2>${items.map(([q,a])=>`<details><summary>${q}</summary><p>${a}</p></details>`).join('')}</section>`
}
function pasos(titulo,items){
 return `<section class="wrap interior-block"><h2>${titulo}</h2><div class="grid steps">${items.map(([h,p],i)=>`<article><b>0${i+1}</b><h3>${h}</h3><p>${p}</p></article>`).join('')}</div></section>`
}
function opciones(titulo,ids){
 return `<section class="tint"><div class="wrap interior-block"><small>Explora tus opciones</small><h2>${titulo}</h2><div class="choices">${ids.map(id=>ref(id,fichas[id][0]+up)).join('')}</div>${finder('Buscar otro programa')}</div></section>`
}
function programa(p){
 return portadaInterior(p)+`<dl class="facts wrap">${p.datos.filter(([,v])=>v).map(([k,v])=>`<div><dt>${k}</dt><dd>${v}</dd></div>`).join('')}</dl>`+
 pasos('La vida en destino',p.secciones)+(p.videos?.length?`<section class="cinema"><div class="wrap interior-block"><small>Archivo de EITR</small><h2>Así se vive en ${p.lugar}</h2><div>${p.videos.map(([t,f,id])=>`<button class="watch" data-clip="${id}">${playIcon} ${t}</button>`).join('')}
</div></div></section>`:'')+
 (p.preguntas?.length?preguntas(p.preguntas):'')+(p.relacionados?.length?opciones('Programas relacionados',p.relacionados):'')
}
function portadaInterior({titulo,pais,imagen,alt,intro}){
 document.title=titulo+' · EITR '+mode
 const cta={sobre:'Conocer al equipo',familias:'Pedir asesoramiento',jovenes:'Ver programas',centros:'Solicitar una propuesta',dublin:'Consultar disponibilidad'}
 const url={sobre:'#equipo',jovenes:'#oferta'}[pagina]||ruta('contacto&desde='+pagina)
 return `<div class="introBand"><div class="wrap"><nav class="crumb" aria-label="Migas de pan"><a href="index.html">Inicio</a> / ${pagina==='dublin'?ir('jovenes','Jóvenes')+' / ':''}<span aria-current="page">${titulo}</span></nav>
 <div class="insideHero"><div><small>${pais}</small><h1>${titulo}</h1><p>${intro}</p>${cta[pagina]?`<a class="btn" href="${url}">${cta[pagina]} ${arrow}</a>`:''}</div>${imagen?`<img src="${path+imagen}" alt="${alt}">`:''}</div></div></div>`
}
function sobre(){
 const equipo=[['Ana Fernández-Crehuet Serrano','Directora general y socia fundadora','Turismo y dirección hotelera. Su trayectoria profesional incluye Málaga, Bristol, Cannes y Bruselas.','foto-ana-eitr.jpg'],['Dalia Cortés','Operaciones internacionales','Se incorporó en 2016 tras trabajar en hoteles de Francia, Bélgica e Italia. Habla cinco idiomas.','dalia-international-manager.jpg'],['Javier G. Villalobos','Auditoría internacional y calidad','Desde 2013 trabaja en el área técnica y tecnológica y acompaña a grupos en el extranjero.','javier-international-manager.jpg']]
 return portadaInterior({titulo:'Sobre EITR',pais:'European Institute for Teaching and Research',imagen:'sobrenosotros-gallery23.jpg',alt:'Sesión de trabajo en EITR',intro:'Desde 2008 unimos enseñanza de idiomas, experiencias internacionales y formación profesional. Nuestro propósito es que cada persona encuentre una forma de seguir aprendiendo, dentro y fuera del aula.'})+
 pasos('De Cannes a Málaga',[['Los orígenes en 2004','EITR sitúa sus primeros pasos en Cannes. La experiencia internacional en turismo y hostelería de su fundadora precedió a la creación del instituto.'],['La fundación en 2008','Ana Fernández-Crehuet abrió EITR con un equipo vinculado a la educación. El proyecto conectó la enseñanza de idiomas con estancias en el extranjero y prácticas en empresas.'],['El proyecto hoy','Desde Málaga, el equipo combina formación presencial y online con programas internacionales. El Proyecto Málaga recoge su colaboración con entidades sociales.']])+
 `<section class="tint" id="equipo"><div class="wrap interior-block"><small>Las personas detrás de EITR</small><h2>El equipo</h2><div class="grid staff">${equipo.map(([n,r,p,f])=>`<article><img loading="lazy" src="${path+f}" alt="${n}"><h3>${n}</h3><strong>${r}</strong><p>${p}</p></article>`).join('')}</div>
 <details><summary>Docencia, asesoramiento y presidencia honorífica</summary><p>Amanda Pérez-Estrada y Denny Berndt se encargan de la enseñanza de inglés y alemán, respectivamente. Pedro Nicolás Hernández participa en formación de empresas y coaching ejecutivo.</p><p>Joaquín F-Crehuet Serrano figura como abogado del equipo. El catedrático Joaquín F-Crehuet Navajas ocupa la presidencia honorífica.</p></details></div></section>
 <section class="wrap interior-block" id="valores"><small>Cómo trabajamos</small><h2>Aprender durante toda la vida</h2><p>La formación se adapta a la edad y la situación de cada persona. Como agencia y centro de formación, EITR conoce los destinos de primera mano y ofrece preparación previa a las prácticas.</p><p>La confianza empieza con una conversación sobre tus objetivos. El asesoramiento continúa durante la estancia y al volver. Puntualidad, seguridad, capacidad de respuesta, responsabilidad y lealtad forman parte del compromiso que el equipo asocia a la excelencia educativa.</p></section>`+
 galeria('Viajes del equipo',['sobrenosotros-gallery5.jpg','sobrenosotros-gallery1.jpg','sobrenosotros-gallery23.jpg'])+partners
}
function familias(){
 return portadaInterior({titulo:'Familias',pais:'Viajar y aprender',imagen:'20220625_092129.jpg',alt:'Grupo de EITR en un parque',intro:'¿Es su primera estancia fuera de casa? Puedes explorar un programa para menores con acompañamiento o aprender un idioma en familia.'})+
 pasos('Del primer contacto a la vuelta',[['Antes del viaje','Comparad el idioma, las fechas, el tipo de alojamiento y las actividades. Consultad qué documentación requiere el destino y cómo se organizarán la llegada y la recogida.'],['Durante la estancia','EITR acompaña personalmente a los grupos de menores y mantiene contacto diario con las familias. El equipo presta apoyo al alumnado respetando su espacio y autonomía.'],['Al regresar','El asesoramiento continúa después del viaje. Podéis comentar con el equipo cómo ha ido la experiencia y valorar cómo seguir practicando el idioma.']])+
 opciones('Para menores y para viajar juntos',[23,22,41,76,77,78])+
 preguntas([['¿Cómo mantendremos el contacto?','EITR mantiene el contacto con los padres antes, durante y después de la estancia. En los viajes de grupo de menores ofrece contacto directo las 24 horas. Acordad con el equipo el canal de comunicación antes de la salida.'],['¿Puede viajar toda la familia?','Hay opciones familiares de inglés, francés e inglés americano. Consultad las edades y condiciones de cada destino.'],['¿Se puede elegir el alojamiento?','Depende del programa. La propuesta de Dublín describe tanto residencia en el campus como estancia en familia. Consultad la disponibilidad antes de decidir.']])
}
function jovenes(){
 return portadaInterior({titulo:'Jóvenes',pais:'Idiomas en el extranjero',imagen:'de-excursion-campa.jpg',alt:'Excursión con un grupo de estudiantes',intro:'De una semana con tu clase a un curso en otro país. Practica inglés, francés o alemán en clase, en las excursiones y con las personas que conozcas por el camino.'})+
 '<div id="oferta">'+opciones('¿Dónde quieres aprender?',[23,24,73,116,121,36,41,113,125])+'</div>'+
 galeria('Clases, deporte y excursiones',['4.jpeg','5.jpeg','de-excursion-campa.jpg','cork-summer.jpg','campa-kent.jpeg','20220625_092129.jpg'])+
 `<section id="testimonios" class="cinema"><div class="wrap interior-block"><small>Testimonios de EITR</small><h2>En primera persona</h2><button class="library btn" data-voice="Jóvenes">Ver testimonios ${arrow}</button>
</div></section>`
}
function centros(){
 return portadaInterior({titulo:'Colegios y academias',pais:'Inmersión en grupo',imagen:'4.jpeg',alt:'Estudiantes con sus diplomas',intro:'Organiza una estancia lingüística con tu alumnado. La oferta para grupos escolares combina clases de idiomas, actividades sociales y convivencia en destino.'})+
 pasos('Una semana en Inglaterra',[['Para el grupo','La estancia corta en academia está dirigida a estudiantes de 13 a 17 años que viajan con sus profesores. Se organiza de domingo a domingo, desde una semana.'],['Clases y actividades','El programa describe clases de inglés de 9:00 a 12:30, material de aula, actividades por la tarde y una excursión semanal. Las actividades de noche son opcionales.'],['Viaje y alojamiento','La propuesta incluye asesoramiento, organización, traslados al aeropuerto y acompañamiento. El alumnado se aloja en familias seleccionadas con pensión completa.']])+
 opciones('Opciones para el centro',[43,44,22,20])+
 `<section class="wrap interior-block"><h2>Prepara la consulta con tu equipo</h2><p>Indicad el número aproximado de participantes, el intervalo de edades, el nivel de idioma y las fechas que barajáis. No hace falta identificar al alumnado.</p>${ir('contacto&desde=centros','Solicitar una propuesta '+arrow,'btn')}</section>`
}
function contacto(){
 const tipos=['Familia','Joven','Colegio o academia','Adulto o profesional','Empresa']
 const tipo={familias:0,jovenes:1,centros:2}[origen]
 const programas=Object.entries(fichas).filter(([,f])=>f[2]&&f[2]!=='Archivo')
 return portadaInterior({titulo:'Contacto',pais:'Habla con el equipo',intro:'Cuéntanos qué te gustaría aprender y dónde. Para una consulta real, utiliza el teléfono, el correo o WhatsApp.'})+
 `<section class="wrap pair interior-block contactPage"><div><h2>Atención directa</h2><div class="contactLinks"><a href="tel:+${empresa.telefono}">${telVisible}</a><a href="mailto:${empresa.correo}">${empresa.correo}</a><a href="${whatsapp}" ${external}>WhatsApp ↗</a></div>
 <h3>Dirección postal</h3><p>Alameda de Colón 16, portal 1, planta 2.ª, oficina 3.º A<br>29001 Málaga</p><p>EITR indica que actualmente no atiende presencialmente en la oficina. Contacta con el equipo antes de desplazarte.</p>
 <div class="storylinks"><a href="https://es-es.facebook.com/eitrweb/" ${external}>Facebook ↗</a><a href="https://twitter.com/eitr_malaga?lang=es" ${external}>X / Twitter ↗</a>${instagramLink()}</div></div>
 <form autocomplete="off"><small>Formulario de demostración</small><h2>Tu consulta</h2><label>Tipo de cliente<select required><option value="">Elige un perfil</option>${tipos.map((t,i)=>`<option ${i===tipo?'selected':''}>${t}</option>`).join('')}</select></label>
 <label>Programa<select id="programa"><option>Necesito orientación</option>${programas.map(([id,[nombre,,cat]])=>`<option value="${id}" ${id==='23'&&origen==='dublin'?'selected':''}>${cat} · ${nombre}</option>`).join('')}</select></label>
 <label>Consulta<textarea rows="3" placeholder="Por ejemplo, fechas o alojamiento" required></textarea></label><p>No incluyas datos personales. Esta prueba no guarda ni envía información.</p><button class="btn">Simular solicitud ${arrow}</button><div role="status"></div></form></section>`
}
function interior(){
 const contenido={sobre,familias,jovenes,centros,contacto,dublin:()=>programa(programaDublin)}[pagina]()
 const ampliacion={sobre:[2,'Ver biografías completas'],familias:[71,'Cómo acompaña EITR a las familias'],jovenes:[19,'Archivo de fotografías y radio'],dublin:[23,'Consultar ficha de origen']}[pagina]
 return `<main class="inside">${contenido}${ampliacion?`<div class="wrap storylinks sourceLink"><a href="${fichas[ampliacion[0]][1]}" ${external}>${ampliacion[1]} ↗</a></div>`:''}${pagina==='contacto'?'':`<section class="wrap innerEnd"><h3>¿Te ayudamos a elegir?</h3>${ir('contacto&desde='+pagina,'Pedir información '+arrow,'btn')}</section>`}</main>`
}
function activarFotos(){
 if(!$('.album'))return
 document.body.insertAdjacentHTML('beforeend',`<dialog class="viewer" aria-label="Fotografía ampliada"><button aria-label="Cerrar fotografía" autofocus>×</button><img alt=""><div><button aria-label="Foto anterior">${arrow}</button><p aria-live="polite"></p><button aria-label="Foto siguiente">${arrow}</button></div></dialog>`)
 const box=$('.viewer')
 let items=[],current=0
 function show(i){
  current=(i+items.length)%items.length
  const [file,label]=items[current]
  box.querySelector('img').src=path+file
  box.querySelector('img').alt=label
  box.querySelector('p').textContent=(current+1)+' / '+items.length+' · '+label
 }
 document.addEventListener('click',e=>{
  const btn=e.target.closest('[data-photo]')
  if(!btn)return
  const place=$('#place')?.value
  items=pagina?all('[data-photo]').map(b=>[b.dataset.photo,fotosViaje[b.dataset.photo]]):albumEITR.filter(a=>!place||a[1]===place).map(([f,,t])=>[f,t])
  show(items.findIndex(a=>a[0]===btn.dataset.photo))
  box.querySelectorAll('div button').forEach(b=>b.disabled=items.length<2)
  box.showModal()
 })
 box.querySelector('button').onclick=()=>box.close()
 box.onclick=e=>{if(e.target===box)box.close()}
 box.querySelector('div button').onclick=()=>show(current-1)
 box.querySelector('div button:last-child').onclick=()=>show(current+1)
 box.onkeydown=e=>{
  if(e.key==='ArrowRight')show(current+1)
  if(e.key==='ArrowLeft')show(current-1)
 }
}
