// Capa visual exclusiva de B. Los enlaces comparten la misma entrada local.
;(()=>{
const places={
 dublin:['Dublín','Irlanda','Inglés','Dos campus conectados en el centro de Dublín. Combina las clases de inglés con las actividades de la tarde y conoce la ciudad con otros estudiantes.',[23,110,135]],
 brighton:['Brighton','Inglaterra','Inglés','En la costa inglesa puedes elegir entre un curso de verano para jóvenes, un programa en familia o clases para adultos.',[24,39,126]],
 vancouver:['Vancouver','Canadá','Inglés','Descubre las opciones de inglés en Canadá. El programa de verano de Vancouver sitúa las actividades en Kamloops, en la Columbia Británica.',[73,74,75]],
 paris:['París','Francia','Francés','Aprende francés en París con programas para jóvenes, adultos y familias.',[116,140,157]],
 'nueva-york':['Nueva York','Estados Unidos','Inglés','Practica inglés americano durante una estancia en Nueva York. Hay opciones para jóvenes y para quienes viajan en familia.',[36,95]],
 malta:['Malta','Mediterráneo','Inglés','Estudia inglés en Malta. Descubre los programas para menores, las opciones para adultos y los cursos para familias.',[111,139,156]]
}
const pages={programas:programsPage,adultos:adultsPage,formacion:trainingPage,'cursos-sanitarios':healthcareCoursesPage,destinos:placesPage,destino:()=>placePage(city,places[city]),experiencias:storiesPage,galeria:galleryPage,catalogo:bookPage}
pages.malaga=malagaPage
const key=parametros.get('pagina')
const view=pagina||(Object.hasOwn(pages,key)?key:'')
const city=Object.hasOwn(places,parametros.get('ciudad'))?parametros.get('ciudad'):'dublin'
const placeURL=c=>'destino&ciudad='+c
const pano=c=>'fotos/cabecera-'+(c==='brighton'?'brighton-1.webp':c+'.jpg')
const go=(page,label)=>ir(page,label+' '+arrow,'text')
const section=(label,heading,body)=>`<section class="wrap interior-block"><small>${label}</small><h2>${heading}</h2>${body}</section>`
const cover=(src,alt)=>`<img alt="${alt}" src="${src}">`
const nav=(label,parent='')=>`<nav class="crumb wrap" aria-label="Migas de pan"><a href="index.html">Inicio</a> / ${parent?ir(parent,parent[0].toUpperCase()+parent.slice(1))+' / ':''}<span aria-current="page">${label}</span></nav>`
function heading(label,kicker,title,description='',parent=''){
 return `<div class="pageHead">${nav(label,parent)}<div class="wrap"><small>${kicker}</small><h1>${title}</h1>${description?'<p>'+description+'</p>':''}</div></div>`
}
function rows(items){
 return `<div class="lines">${items.map(([name,info,id])=>{
 const text=`<span><b>${name}</b><span>${info}</span></span>`
 if(typeof id==='number')return ref(id,text+(Object.hasOwn(rutas,id)?arrow:up))
 if(id.startsWith('https://'))return `<a href="${id}" ${external}>${text}${up}</a>`
 return ir(id,text+arrow)
 }).join('')}</div>`
}
const strip=(src,alt,title,desc,link,label)=>`<section class="editorial wrap interior-block">${cover(src,alt)}<div><small>${title}</small><h2>${desc}</h2>${ir(link,label+' '+arrow,'btn')}</div></section>`
function programsPage(){
 const groups=[['jovenes','Jóvenes','Verano y curso académico',path+'de-excursion-campa.jpg'],['adultos','Adultos','Idiomas y prácticas', 'fotos/adultos-portada.webp'],['formacion','Formación','Academia, universidad y empresas','fotos/formacion-aula.webp']]
 return heading('Programas','Idiomas, estudios y prácticas','Elige tu <em>programa.</em>')+
 `<div class="routes wrap">${groups.map(([id,n,t,img])=>ir(id,cover(img,'')+`<span><b>${n}</b>${t}</span>`+up)).join('')}</div>`+
 section('En compañía','Viajar juntos',rows([['Familias','Aprender un idioma con tus hijos','familias'],['Colegios y academias','Estancias para grupos escolares','centros']]))+
 `<div class="tint">${section('Otras opciones','Más formas de aprender',rows([['Au Pair','Idioma y convivencia en el extranjero',11],['Prácticas internacionales','Hostelería y otros sectores','adultos#practicas'],['Alojamiento','Estancias sin curso de idiomas',14]]))}</div>`
}
function adultsPage(){
 const practices=[
  ['Basic Hospitality (Hoteles)','',4],
  ['Beca Erasmus+','Gestionamos movilidades a medida para centros, con prácticas en empresas, alojamiento, coordinación y apoyo durante la estancia.','centros#erasmus'],
  ...[5,35,6,7,8].map(id=>[fichas[id][0],'',id])
 ]
 const languages=[[65,'Inglés'],[66,'Francés'],[67,'Italiano'],[68,'Alemán'],[70,'Otros idiomas']]
 const description='Programas de inmersión lingüística en el extranjero para adultos que desean mejorar sus competencias en idiomas, descubrir nuevas culturas y vivir experiencias internacionales. Combinamos formación de calidad, práctica real del idioma y experiencias culturales adaptadas a diferentes edades, objetivos y necesidades profesionales o personales.'
 return `<div class="widePicture">${cover('fotos/adultos-portada.webp','Junto al agua frente a la ciudad')}${heading('Adultos','Idiomas para adultos · 18+','Aprende a<br>tu <em>ritmo.</em>',description,'programas')}</div>`+
 `<section class="wrap interior-block" id="cursos-adultos">
  <h2>Cursos en el extranjero para adultos</h2>
  <p>Cuéntanos qué idioma quieres, durante cuánto tiempo y te diseñaremos tu plan.</p>
  ${ir('contacto','Solicitar un plan a medida '+arrow,'btn')}
  <div class="languageBand">${languages.map(([id,label])=>ref(id,label+up)).join('')}</div>
 </section>`+
 `<section class="wrap interior-block sideList" id="practicas"><div><small>Experiencia profesional</small><h2>Prácticas en el extranjero</h2><p>Explora las opciones para trabajar en otro idioma.</p>${ref(3,'Ver el programa de prácticas ↗')}</div>${rows(practices)}</section>`+
 `<div class="tint"><div class="wrap innerEnd">${go('formacion','Ver cursos para profesionales y empresas')}</div></div>`
}
function malagaPage(){
 return heading('Estancias en Málaga, España','Grupos internacionales · Desde 10 participantes','Estancias en <em>Málaga, España</em>','Estancias dirigidas a grupos internacionales de estudiantes, profesorado e instituciones educativas, desde 10 participantes.')+
 pasos('Qué incluye la estancia',[
  ['Viaje y alojamiento','Organizamos los traslados desde y hasta el aeropuerto y el alojamiento en familias anfitrionas o residencias, con pensión completa.'],
  ['Cultura y aprendizaje','El programa incluye actividades sociales, deportivas y culturales, además de excursiones y visitas profesionales. Las clases de español son opcionales.'],
  ['Acompañamiento','Incluimos seguro, asistencia durante la estancia y coordinación local.']
 ])+
 `<div class="tint"><section class="wrap interior-block">
  <h2>Programas adaptados a cada grupo</h2>
  <p>Diseñamos cada programa según las edades, los intereses y los objetivos educativos del grupo, así como la duración de la estancia.</p>
 </section></div>`+
 `<section class="wrap interior-block">
  <h2>Una experiencia que ya cuenta con trayectoria</h2>
  <p>EITR ya ha organizado estancias en Málaga y recibe grupos internacionales cada año.</p>
 </section>`+
 `<section class="wrap innerEnd">${go('centros','Colegios y academias')}${ir('contacto&desde=centros','Solicitar una propuesta para mi grupo '+arrow,'btn')}</section>`
}
function youthOffer(){
 $('.insideHero small').textContent='Idiomas en el extranjero · 11–17 años'
 $('.insideHero p').textContent='Aprende idiomas en clase, en las actividades y de excursión. La convivencia con otros jóvenes te ayuda a practicar cada día.'
 const choices=$('#oferta .choices')
 $('#oferta h2').textContent='¿Dónde, cuándo y cómo quieres aprender?'
 const sun=svg('<circle cx="12" cy="12" r="5"/><path d="M12 1v3m0 16v3M1 12h3m16 0h3M4 4l2 2m12 12 2 2M4 20l2-2M18 6l2-2"/>')
 choices.insertAdjacentHTML('beforebegin',`<div class="seasons">
  <section><h3>${sun} Verano</h3>
   <h4>En grupo desde Málaga con monitores</h4>
   ${rows([['Inmersión en un colegio inglés','Inglaterra',22],['Campamento internacional','Inglaterra · Ver vídeo en YouTube','https://www.youtube.com/watch?v=P0RCURWGzDk']])}
   <h4>Salidas individuales con tutor en destino</h4>
   ${rows([
    ['Inmersión en familia','Irlanda. Puedes combinar la estancia en familia con un campamento opcional con jóvenes locales. Según el programa, las actividades pueden incluir surf, tenis, baloncesto, multiactividad, equitación o robótica.',37],
    ['Dublín multicultural','Irlanda',23]
   ])}
  </section>
  <section><h3>Durante el curso</h3>
   <h4>Trimestre o año académico</h4>
   ${rows([['Irlanda','Consultar el programa académico',41],['Inglaterra','Consultar el programa académico',113]])}
   <h4>Mini-stays desde una semana</h4>
   ${rows([['Para colegios','Inglaterra',43],['Individuales','Inglaterra',42]])}
  </section>
 </div><h3>Otros programas</h3>`)
 choices.innerHTML=[24,73,116,121,36,125].map(id=>ref(id,fichas[id][0]+up)).join('')
}
function familyOffer(){
 $('.insideHero p').textContent='Tus hijos asisten a clase. Tú eliges si también quieres hacer un curso o prefieres explorar el destino a tu aire.'
 $('.steps').parentElement.outerHTML=pasos('Un viaje en familia',[
  ['Cursos por edad y nivel','Niños y adultos aprenden en grupos adaptados a su edad y a su nivel del idioma.'],
  ['Alojamiento','Podéis alojaros juntos o elegir alojamiento independiente según vuestras preferencias y la disponibilidad en destino.'],
  ['Tiempo en familia','Después de clase, compartid actividades y excursiones para descubrir la zona y practicar el idioma juntos.']
 ])
 const choices=$('.choices')
 $('.tint h2').textContent='Destinos para familias'
 choices.innerHTML=ref(38,'Londres'+up)+ref(39,'Brighton'+up)+ref(156,'Malta'+up)+
  ['Cambridge','Irlanda'].map(name=>ir('contacto&desde=familias',name+' · Consultar '+arrow)).join('')
 choices.insertAdjacentHTML('beforeend',ir('contacto&desde=familias','Consultar otros destinos '+arrow))
}
function aboutTeam(){
 // La portada B muestra «Desde 2008» en el bloque «Sobre EITR». La web original lo describe como fundación o apertura. Pendiente de confirmar con Ana el hito exacto.
 $('.insideHero p').textContent='EITR nació en Cannes en 2004 por iniciativa de Ana F-Crehuet. Desde Málaga acompañamos a quienes quieren aprender idiomas dentro y fuera del aula.'
 const [origin,founder]=all('.steps article')
 origin.querySelector('p').textContent='EITR surgió en Cannes, Francia, en 2004 por iniciativa de Ana F-Crehuet, a partir de sus estudios, su investigación y su experiencia en formación y educación internacional. El propósito era conectar la formación con oportunidades internacionales, como las estancias de idiomas y las prácticas en empresas.'
 founder.querySelector('h3').textContent='Su fundadora'
 founder.querySelector('p').textContent='Ana Fernández-Crehuet Serrano impulsó EITR a partir de su experiencia internacional en turismo y dirección hotelera.'
 // Biografías resumidas a partir de la página original que referencia el inventario: https://eitr.es/quienes-somos
 const biographies={
  'Ana Fernández-Crehuet Serrano':'Se diplomó en Empresas y Actividades Turísticas y cursó un máster en dirección hotelera en Les Roches. Trabajó como informadora turística en el Ayuntamiento de Málaga y en hoteles de España, Reino Unido, Francia y Bélgica. También se formó en comercialización turística, pedagogía, prevención de riesgos laborales, calidad y medio ambiente. Habla inglés y francés.',
  'Dalia Cortés':'Se diplomó en Empresas y Actividades Turísticas. Entre 2003 y 2016 trabajó en recepción y otros departamentos de hoteles de cinco estrellas en Francia, Bélgica e Italia. En 2016 se incorporó a EITR para gestionar operaciones internacionales. Habla español, inglés, francés, italiano y árabe.',
  'Javier G. Villalobos':'Es licenciado en Física por la Universidad de Granada y técnico superior en prevención de riesgos laborales por la Universidad de Málaga. Trabajó en AT4 Wireless entre 2003 y 2013. Ese año se incorporó al área técnica y tecnológica de EITR, donde también acompaña a grupos en viajes al extranjero.'
 }
 for(const article of all('.staff article')){
  const bio=biographies[article.querySelector('h3').textContent]
  if(bio)article.insertAdjacentHTML('beforeend',`<details><summary>Saber más</summary><p>${bio}</p></details>`)
 }
 const collaborators=$('#convenios details:last-of-type')
 collaborators.open=true
}
function trainingPage(){
 return heading('Formación','De la academia a la empresa','Formación <em>continua.</em>','','programas')+
 `<section class="wrap training"><div>${cover('fotos/formacion-aula.webp','Estudiantes en el aula')}</div><div><small>Médicos y enfermeros</small><h2>Inglés, francés y alemán</h2><p>Cursos para médicos y enfermeros. Según el colectivo, hay cursos gratuitos o precios especiales.</p>${ir('cursos-sanitarios','Consultar cursos sanitarios '+arrow)}</div></section>`+
 section('Idiomas para el trabajo','Inglés profesional y cursos para empresas',rows([
  ['Academia online','Clases de inglés y preparación de exámenes de Cambridge.',12],
  ['Formación bonificada','Consulta los requisitos para saber si tu empresa puede acceder a la bonificación.',15]
 ]))
}
function healthcareCoursesPage(){
 return heading('Cursos sanitarios','Médicos y enfermeros','Cursos <em>sanitarios</em>','Los médicos pueden acceder a cursos gratuitos o a precios especiales gracias al Colegio Andaluz de Colegios de Médicos. Los enfermeros disfrutan de precios especiales.','formacion')+
 `<div class="wrap innerEnd">${go('formacion','Volver a Formación')}${ir('contacto','Contacto '+arrow,'btn')}</div>`
}
function placesPage(){
 return heading('Destinos','Experiencias internacionales','¿Dónde quieres <em>aprender?</em>','Seis destinos destacados para empezar a explorar.')+
 `<div class="wrap atlas">${Object.entries(places).map(([k,[name,country,lang]])=>ir(placeURL(k),cover(pano(k),'')+`<span><b>${name}</b>${country} · ${lang}</span>`+up)).join('')}</div>`+
 section('Más destinos','Explora por idioma',rows([['Inglés','Irlanda, Inglaterra, Estados Unidos y Canadá','jovenes#oferta'],['Francés','París, Cannes, Niza y Montreal',66],['Alemán','Berlín, Frankfurt y Múnich',68],['Italiano','Roma, Milán y Sicilia',67]]))
}
function placePage(slug,[name,country,lang,desc,ids]){
 return `<div class="panorama">${cover(pano(slug),name)}${heading(name,country+' · '+lang,name,'','destinos')}</div>
 <section class="wrap interior-block sideList"><div><small>El destino</small><h2>${lang} en ${name}</h2><p>${desc}</p>${go('destinos','Otros destinos')}</div>
 ${rows(ids.map(id=>[fichas[id][0],fichas[id][2],id]))}</section>`+
 (slug==='dublin'?`<section class="cityStory"><div class="wrap"><div><small>Verano de 2027</small><h2>De 12 a 17 años</h2><p>En residencia universitaria o con una familia irlandesa.</p>${ir('dublin','Ver programa '+arrow,'btn')}</div>${clip(3)}</div></section>`:
 strip(path+'20220625_092129.jpg','Grupo de EITR de viaje','Experiencias reales','Conoce los viajes de EITR','experiencias','Ver experiencias'))
}
// Reutilizamos los visores ya inicializados, con sus controles y sus filtros.
function move(selector){const node=$(selector);node.remove();return node}
function storiesPage(){
 const reel=move('.reel'),test=move('.quotes')
 reel.querySelector('h2').textContent='Vídeos de viajes'
 reel.querySelector('small').remove()
 return [heading('Experiencias','Vídeos y testimonios','Experiencias <em>reales.</em>'),reel,test,strip(path+'medios/summer-camp-canterbury.jpg','El grupo en Canterbury','Fotografías','Recuerdos del viaje','galeria','Explorar la galería')]
}
function galleryPage(){
 const album=move('.photoBlock')
 album.querySelector('h2').textContent='Viajes de EITR'
 return [heading('Galería','Experiencias reales','Álbum de <em>viajes.</em>','','experiencias'),album]
}
function bookPage(){
 const book=move('#catalogo')
 book.querySelector('h2').textContent='Programas internacionales'
 book.querySelector('small').textContent='EITR'
 book.querySelector('p').textContent='Consulta el folleto o descárgalo para leerlo sin conexión.'
 book.querySelector('#readBook').outerHTML=`<div class="bookLinks">
  <a class="btn" href="${catalogoB.pdf}">Consultar catálogo ${arrow}</a>
  <a href="${catalogoB.pdf}" download>Descargar PDF</a>
  <a href="${catalogoB.pdf}" ${external}>Abrir PDF ↗</a>
 </div>`
 return [heading('Catálogo','European Institute for Teaching and Research','Catálogo <em>digital.</em>'),book]
}
function demoContact(){
 const page=$('.contactPage')
 $('.contactLinks').insertAdjacentHTML('afterend',cover('fotos/contacto-londres.webp','Encuentro de EITR en Londres'))
 page.querySelector('.storylinks').remove()
 const form=page.querySelector('form')
 form.innerHTML=`<small>Formulario de demostración</small><h2>Tu consulta</h2>
  <p>Usa datos ficticios. El formulario no guarda ni envía información.</p>
  <label>Correo electrónico<input type="email" maxlength="254" required></label>
  <label>Consulta<textarea rows="5" minlength="10" maxlength="1000" required></textarea></label>
  <button class="btn" type="submit">Probar formulario ${arrow}</button><div role="status"></div>`
}
const main=$('main')
if(view){
 document.body.classList.add('inner','fase', 'vista-'+view)
 if(!pagina){
  const result=pages[view]()
  main.className='inside'
  main.replaceChildren()
  for(const item of [result].flat())typeof item==='string'?main.insertAdjacentHTML('beforeend',item):main.append(item)
  if(view==='galeria'){
   renderPhotos(true)
   $('#place').onchange=()=>renderPhotos(true)
  }
  if(!['adultos','malaga','cursos-sanitarios','catalogo','experiencias','galeria'].includes(view))main.insertAdjacentHTML('beforeend',`<section class="wrap innerEnd"><h3>¿Te ayudamos a elegir?</h3>${ir('contacto','Pedir información '+arrow,'btn')}</section>`)
  const title=$('.crumb span').textContent
  document.title=title+' · EITR'
  $('.wa').href='https://wa.me/'+empresa.telefono+'?text='+encodeURIComponent('Hola, me gustaría recibir más información sobre '+(view==='destino'?'los programas en '+title:title.toLowerCase())+'.')
 }
 if(view==='dublin'){
  $('.crumb a:nth-of-type(2)').outerHTML=ir(placeURL('dublin'),'Dublín')
  $('.insideHero img').src=pano('dublin')
  $('.insideHero img').alt='Panorámica de Dublín'
 }
 if(view==='familias')$('.insideHero').insertAdjacentHTML('beforeend',cover('fotos/residencia-en-el-extranjero-familias.jpg','Fachadas de casas familiares'))
 if(view==='jovenes')$('#album').insertAdjacentHTML('beforeend',go('galeria','Ver el álbum completo'))
 if(view==='familias')familyOffer()
 if(view==='sobre')aboutTeam()
 if(view==='centros'){
  $('.innerEnd').remove()
  $('.introBand').insertAdjacentHTML('afterend',`<section class="wrap interior-block sideList" id="erasmus">
   <div><small>Movilidad internacional</small><h2>Erasmus+</h2><p>Diseñamos movilidades a medida con vuestro centro. Organizamos las prácticas y el alojamiento, coordinamos la estancia y ofrecemos apoyo al grupo antes y durante el viaje.</p></div>
   ${rows([['Estancias en Málaga, España','Para grupos internacionales desde 10 participantes','malaga']])}
  </section>`)
 }
 if(view==='contacto')demoContact()
 if(view==='centros')$('.steps').parentElement.insertAdjacentHTML('afterend',`<div class="groupPhoto wrap">${cover(path+'5.jpeg','Actividad deportiva de un grupo de estudiantes')}${cover(path+'medios/sobrenosotros-gallery3.jpg','Clase de idiomas')}</div>`)
}
// Solo cambia el destino de los controles existentes de la portada.
function connect(node,id){
 if(!node)return
 if(node.tagName==='A'){node.href=ruta(id);return}
 node.onclick=e=>{e.preventDefault();location.href=ruta(id)}
}
for(const a of all('header a,footer a,.actions a')){
 const hash=a.hash.slice(1)
 if(['destinos','experiencias','catalogo','galeria','programas'].includes(hash))connect(a,hash)
}
$('#menu a[href="index.html?pagina=sobre"]').textContent='Sobre EITR'
const programsToggle=$('[aria-controls="sub-programas"]')
programsToggle.insertAdjacentHTML('beforebegin',ir('programas','Programas','programsLink'))
programsToggle.setAttribute('aria-label','Mostrar secciones de Programas')
programsToggle.firstChild.remove()
for(const button of all('.audience button,#sub-programas button[data-group]')){
 const adult=button.dataset.group==='Adultos'
 button.outerHTML=ir(adult?'adultos':'formacion',button.closest('.audience')?button.innerHTML:adult?'Adultos':'Formación')
}
$('#sub-programas .finder').remove()
const footerLinks=[['','Inicio'],['adultos','Adultos'],['formacion','Formación'],['centros','Colegios y academias'],['experiencias','Experiencias'],['galeria','Galería'],['contacto','Contacto']]
const footerWrap=$('footer .wrap')
footerWrap.replaceChildren(footerWrap.firstElementChild)
footerWrap.insertAdjacentHTML('beforeend',`<nav aria-label="Enlaces del pie">${footerLinks.map(([id,label])=>id?ir(id,label):'<a href="index.html">Inicio</a>').join('')}</nav>
 <div><a href="mailto:${empresa.correo}">${empresa.correo}</a><a href="tel:+${empresa.telefono}">${telVisible}</a></div>`)
if(view==='destino'&&city==='dublin')$('.cityStory button').setAttribute('aria-label','Reproducir el vídeo de Dublín')
if(!view){
 $('.contactStrip').insertAdjacentHTML('beforebegin',`<section class="wrap storyInvite">
  <img loading="lazy" src="${path}cork-summer.jpg" alt="Verano en Cork con EITR">
  <div><h2>Así vivieron su viaje.</h2>${go('experiencias','Ver experiencias')}</div>
 </section>`)
 all('.city').forEach((a,i)=>connect(a,placeURL(['dublin','brighton','vancouver'][i])))
 $('#catalogo p').textContent='Consulta el catálogo de programas internacionales de EITR.'
 $('#readBook').outerHTML=ir('catalogo','Consultar catálogo '+up,'btn')
 $('.compactPartners').innerHTML=go('sobre#convenios','Convenios y colaboradores')
}
if(view==='jovenes'){
 youthOffer()
 for(const [id,k] of [[24,'brighton'],[73,'vancouver'],[116,'paris'],[36,'nueva-york']]){
  connect(all('.choices a').find(a=>a.href===fichas[id][1]),placeURL(k))
 }
}
if(location.hash)requestAnimationFrame(()=>document.getElementById(location.hash.slice(1))?.scrollIntoView())
})()

