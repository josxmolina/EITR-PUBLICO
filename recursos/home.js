const mode=document.body.className, B=mode==='B', C=mode==='C'
const path='../../recursos/'
const images=['university.jpg','home-aprende-idiomas-en-el-extranjero-2.jpg','20220625_092129.jpg','sobrenosotros-gallery5.jpg','sobrenosotros-gallery23.jpg','sobrenosotros-gallery1.jpg','home-form-universitaria.jpg']
const alt=['Estudiantes en un claustro universitario','Grupo de estudiantes en el campus','Grupo de EITR en un parque','En la estación de Hammersmith','Taller en grupo','Encuentro en China','Estudiantes en clase']
const photo=(i,cls='')=>`<img class="${cls}" src="${path+images[i]}" alt="${alt[i]}">`
const svg=d=>`<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${d}</svg>`
const arrow=svg('<path d="M3 12h17m-7-7 7 7-7 7"/>'),up=svg('<path d="M5 19 19 5M6 5h13v13"/>')
const icons=[
 svg('<circle cx="9" cy="7" r="4"/><path d="M2 21v-2a7 6 0 0114 0v2M16 4a4 4 0 010 7m2 3q4 1 4 7"/>'),
 svg('<path d="m1 9 11-6 11 6-11 6zM5 12v5q7 6 14 0v-5M22 10v7"/>'),
 svg('<path d="M2 9h20L12 3zM2 21h20M4 18h16M6 12v6m6-6v6m6-6v6"/>')]
const profiles=['Jóvenes','Adultos','Formación']
const logo=light=>`<img class="logo" src="${path}logo-eitr-${light?'light':'dark'}.png" alt="EITR">`
const links={programas:'Programas'}
const navHome=k=>(pagina?'index.html':'')+'#'+k
const campus=`<a class="campus" href="https://campus.eitr.es/" target="_blank" rel="noopener">Campus virtual ${up}</a>`
const external='target="_blank" rel="noopener noreferrer"'
const href=id=>Object.hasOwn(rutas,id)?`href="${ruta(rutas[id])}"`:`href="${fichas[id][1]}" ${external}`
const ref=(id,label=fichas[id][0])=>`<a ${href(id)}>${label}</a>`
const list=ids=>ids.map(id=>ref(id)).join('')
const finder=(title='Todos los programas')=>`<button class="text finder">${title} ${arrow}</button>`
const pick=(label,group)=>`<button class="finder" data-group="${group}">${label}</button>`
const dropdown=`<div class="drop"><button aria-expanded="false" aria-controls="sub-programas">Programas ${svg('<path d="m6 9 6 6 6-6"/>')}</button><div id="sub-programas" hidden>${ir('jovenes','Jóvenes')}${pick('Adultos','Adultos')}${pick('Formación','Formación y servicios')}${ir('centros','Colegios y academias')}${finder()}</div></div>`
const mediaNav='<a href="#galeria">Galería</a><a href="#experiencias">Experiencias</a>'
const dialog=`<dialog aria-labelledby="finder-title"><div class="searchbar"><button class="close" aria-label="Cerrar buscador">×</button><h3 id="finder-title">Programas y destinos</h3><p>Las fichas de la web original se abren en otra pestaña. Confirma la disponibilidad con el equipo.</p><input type="search" aria-label="Buscar programas o destinos" placeholder="Busca por programa, idioma o destino" autofocus><select aria-label="Filtrar por categoría"><option value="">Todas las categorías</option>${[...new Set(Object.values(fichas).map(f=>f[2]).filter(Boolean))].map(x=>'<option>'+x+'</option>').join('')}</select><output aria-live="polite"></output></div><div class="results"></div></dialog>`
const header=`<header><div class="wrap"><a href="index.html">${logo(B)}</a>
<nav id="menu"><a href="index.html">Inicio</a>${dropdown}<a href="${navHome('destinos')}">Destinos</a><a href="${navHome('experiencias')}">Experiencias</a>${ir('sobre','Sobre nosotros')}${ir('contacto','Contacto')}</nav>
${empresa.demo||empresa.catalogo.url?`<a class="btn" href="${navHome('catalogo')}">Catálogo digital ${up}</a>`:''}
<button class="menu" aria-label="Menú" aria-controls="menu" aria-expanded="false">${svg('<path d="M2 6h20M2 12h20M2 18h20"/>')}</button></div></header>`
const route=`<svg class="flight" viewBox="0 0 390 165" fill="none" aria-hidden="true"><path d="M2 152C81 155 193 64 140 61C87 58 150 201 339 33" stroke="currentColor" stroke-width="2.6" stroke-dasharray="7 8" stroke-linecap="round"/><path fill="currentColor" d="M355 30l-29-8 6-5 34 3 12-11q14-9 10 2l-15 16-2 34-6 5-4-29-13 9-2 10-4 3-2-14-12-5 4-3 10 1z"/></svg>`
const buttons=`<div class="actions"><a class="btn" href="#programas">Explorar programas ${arrow}</a>${B?'':'<a class="more" href="index.html?pagina=contacto">Pedir información</a>'}</div>`
const controls=`<button aria-label="Anterior" data-dir="-1">${arrow}</button><button aria-label="Siguiente" data-dir="1">${arrow}</button>`
const titles=['El mundo es<br>tu <em>aula.</em>','Viaja con<br>tu <em>grupo.</em>','Estudia sin<br><em>fronteras.</em>']
const hero=B?`<section class="hero">${photo(1,'cover')}<div class="wrap"><small>Experiencias internacionales</small><h1>${titles[0]}</h1><p>Aprende idiomas, conoce gente y descubre otra forma de vivir el mundo.</p>${buttons}<div class="slides"><strong>01</strong><i></i>03 ${controls}</div></div></section>`:
C?`<section class="hero wrap"><div><small>Idiomas y formación desde 2008</small><h1>Aprende aquí.<br>Crece <em>fuera.</em></h1><p>De tu primera clase de inglés a tu primer verano en el extranjero. En EITR te acompañamos en cada etapa.</p><a class="btn" href="#destinos">Descubre los destinos ${arrow}</a></div><div class="collage">${photo(2)}${photo(3)}${route}</div></section>`:
`<section class="hero"><div class="visual">${photo(0)}</div><div class="wrap"><small>Educación internacional desde 2008</small><h1>Formación sin<br><em>fronteras.</em></h1><p>Programas de idiomas, estudios y prácticas en el extranjero para jóvenes, familias y centros educativos.</p>${buttons}</div>${route}</section>`
const audience=`<section class="audience" id="programas"><div class="wrap">${profiles.map((x,i)=>{
 const text=icons[[1,0,2][i]]+'<div><h3>'+x+'</h3><span>'+['Idiomas y estancias','Cursos en el extranjero','Academia, universidad y empresas'][i]+'</span></div>'+up
 return i?pick(text,i===1?'Adultos':'Formación y servicios'):ir('jovenes',text)
}).join('')}</div></section>`
const destinations=`<section id="destinos" class="tint"><div class="block wrap"><small>Inglés para jóvenes</small><h2>Destinos de verano</h2><div class="grid">${['Dublín','Brighton','Vancouver'].map((x,i)=>`<a class="city" ${href([23,24,73][i])}>${i===0?photo(2):`<img src="${path+x.toLowerCase()}-eitr.png" alt="">`}<div><span>${['Irlanda','Inglaterra','Canadá'][i]}</span><h3>${x}</h3></div>${up}</a>`).join('')}</div></div></section>`
const intro=`<section class="wrap brief" id="nosotros"><div><small>Sobre EITR</small><h2>Desde 2008</h2><p>Acompañamos a estudiantes y familias antes, durante y después del viaje.</p>${ir('sobre','Conoce al equipo '+arrow,'text')}</div><div id="centros"><small>Colegios y academias</small><h2>Viajes en grupo</h2><p>Combina clases de idiomas, actividades y convivencia con tu alumnado.</p>${ir('centros','Prepara tu estancia '+arrow,'text')}</div></section>`
const partners=`<section class="wrap partners" id="convenios"><small>La red de EITR</small><h2>Convenios y colaboradores</h2>${convenios.map((group,i)=>`<details><summary>${['Entidades con convenio','Colaboración social','Colaboradores internacionales'][i]}</summary><ul>${group.map(x=>'<li>'+x+'</li>').join('')}</ul>${[ref('acuerdo'),ref(2),ref('team')][i]}</details>`).join('')}</section>`
const footer=`<footer><div class="wrap"><a href="index.html">${logo(true)}</a>
<div><strong>Programas</strong>${finder()}${perfilesNav()}</div>
<div><strong>Conoce EITR</strong>${ref(2)}${mediaNav}${ref(16)}${ref(27)}</div>
<div><strong>Recursos</strong>${campus}${list([28,29])}<details><summary>Descargas</summary>${list(["dinamarca","cursos"])}</details></div>
<div><strong>Contacto</strong>${ref(17,'Página de contacto')}<a href="mailto:${empresa.correo}">${empresa.correo}</a><a href="tel:+${empresa.telefono}">${telVisible}</a><a href="https://es-es.facebook.com/eitrweb/" ${external}>Facebook</a><a href="https://twitter.com/eitr_malaga?lang=es" ${external}>X / Twitter</a>${instagramLink()}<a href="#arriba">Volver arriba ↑</a></div></div></footer>`
const end=`${intro}<div class="wrap compactPartners"><details><summary>Convenios y colaboradores</summary>${partners}</details></div>
<section class="contactStrip"><div class="wrap"><h2>¿Hablamos?</h2>${ir('contacto','Solicitar información '+arrow,'btn')}<a href="${whatsapp}" ${external}>Consultar por WhatsApp ↗</a></div></section></main>`
if(pagina)document.body.classList.add('inner')
function homeMedia(){
 if(!B)return audiovisuales()+imagenesHome()
 // B reutiliza cada bloque en su propia vista.
 switch(parametros.get('pagina')){
  case 'experiencias':return audiovisuales()
  case 'galeria':return imagenesHome()
  default:return ''
 }
}
const content=pagina?interior():'<main class="landing">'+hero+audience+destinations+catalogo()+homeMedia()+end
document.body.insertAdjacentHTML('beforeend','<div class="siteScroll"><div id="arriba"></div>'+header+content+footer+'</div>'+dialog+flotante())
if(pagina){
 for(const a of document.querySelectorAll('a[href^="#"]')){
  if(!document.getElementById(a.hash.slice(1)))a.href='index.html'+a.hash
 }
}
if(location.hash)requestAnimationFrame(()=>document.getElementById(location.hash.slice(1))?.scrollIntoView())
if(parent!==window)parent.postMessage({eitr:pagina},'*')
const $=s=>document.querySelector(s)
const all=selector=>[...document.querySelectorAll(selector)]
const triggers=all('.drop>button')
function collapse(except){
 for(const t of triggers)if(t!==except){
  t.setAttribute('aria-expanded','false')
  t.nextElementSibling.hidden=true
 }
}
for(const t of triggers)t.onclick=()=>{
 const expand=t.nextElementSibling.hidden
 collapse()
 if(expand){
  t.setAttribute('aria-expanded','true')
  t.nextElementSibling.hidden=false
 }
}
function toggle(open){
 collapse()
 $('header').classList.toggle('opened',open)
 $('.menu').setAttribute('aria-expanded',open)
}
$('.menu').onclick=()=>toggle(!$('.opened'))
for(const type of ['click','focusin']) document.addEventListener(type,e=>{
 if(!e.target.closest('header'))toggle(false)
 else if(!e.target.closest('.drop'))collapse()
})
document.addEventListener('keydown',e=>{
 if(e.key!=='Escape')return
 if(panel.open){e.preventDefault();panel.close();return}
 const active=triggers.find(t=>!t.nextElementSibling.hidden)
 if(active){collapse();active.focus()}
 else if($('.opened')){toggle(false);$('.menu').focus()}
})
all('a').forEach(a=>a.addEventListener('click',()=>{
 toggle(false)
 const status=$('[role=status]')
 if(status)status.textContent=''
}))
const panel=$('dialog'), query=$('dialog input'), filter=$('dialog select')
const plain=s=>s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[-.\/]/g,' ')
function search(){
 const words=plain(query.value).trim().split(/\s+/)
 const matches=Object.entries(fichas).filter(([, [name,url,cat]])=>cat&&(!filter.value||filter.value===cat)&&words.every(w=>plain(name+' '+cat+' '+url.split('/').slice(3).join(' ')).includes(w)))
 $('dialog output').textContent=matches.length?matches.length+' fichas':'Sin coincidencias. Prueba otro término.'
 $('.results').innerHTML=matches.map(([id,[name,,cat]])=>ref(id,`<span>${name}<b>${cat}</b></span>${up}`)).join('')
 $('.results').scrollTop=0
}
all('.finder').forEach(button=>button.onclick=()=>{
 const trigger=button.closest('.drop')?.querySelector('button')
 if(trigger)($('.opened')?$('.menu'):trigger).focus()
 toggle(false)
 query.value=''
 filter.value=button.dataset.group||''
 search()
 panel.showModal()
})
query.oninput=filter.onchange=search
$('.close').onclick=()=>panel.close()
panel.onclick=e=>{if(e.target===panel)panel.close()}
if($('form'))$('form').onsubmit=e=>{e.preventDefault(); $('[role=status]').textContent='Simulación completada. No se han enviado datos.'}
function slider(selector,list){
 let n=0
 const box=$(selector)
 box.querySelectorAll('[data-dir]').forEach(btn=>btn.onclick=()=>{
 n=(n+Number(btn.dataset.dir)+list.length)%list.length
 const img=box.querySelector('img')
 img.src=path+images[list[n]]
 img.alt=alt[list[n]]
 if(selector==='.hero'){
 $('h1').innerHTML=titles[n]
 $('.slides strong').textContent='0'+(n+1)
 }
 })
}
if(!pagina&&B)slider('.hero',[1,2,0])
iniciarMedios()
activarFotos()

