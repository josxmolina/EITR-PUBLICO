// Ningún recurso de terceros se solicita al abrir la página.
const seleccion=[3,6,7]
const notas=['Una estancia de verano en Irlanda.','Recuerdos del programa familiar de 2022.','En las gradas durante una estancia en Inglaterra.']
const playIcon='<svg viewBox="0 0 24 24" width="21" height="21" aria-hidden="true"><path fill="currentColor" d="M6 3l15 9-15 9z"/></svg>'
function clip(i){
 const v=videosEITR[i],n=seleccion.indexOf(i)
 return `<button class="clip" data-clip="${i}"><span class="poster">${n>=0?`<img loading="lazy" src="${path}medios/${i}.jpg" alt="">`:''}<i>${playIcon}</i></span><span><b>${v.title}</b><span>${v.category} · ${notas[n]||v.voice||'Archivo EITR'}</span></span></button>`
}
function audiovisuales(){
 const voices=['Jóvenes','Adultos','Docentes','Familias','Prácticas','Basic Hospitality','Summer Work Experience']
 return `<section class="wrap reel" id="experiencias"><small>Historias en vídeo</small><h2>Experiencias reales</h2>
 <div class="grid highlights">${seleccion.map(clip).join('')}</div>
 <button class="text library">Ver todas las experiencias ${arrow}</button></section>
 <section class="quotes" id="testimonios"><div class="wrap"><div><small>Testimonios</small><h2>En primera persona</h2></div><div class="voiceList">${voices.map(v=>`<button class="library" data-voice="${v}">${playIcon}${v}</button>`).join('')}</div></div></section>`
}
const albumEITR=[
 ['medios/summer-camp-canterbury.jpg','Canterbury','El grupo en Canterbury'],
 ['cork-summer.jpg','Cork','Verano en Cork'],
 ['sobrenosotros-gallery5.jpg','Londres','Encuentro en Hammersmith'],
 ['de-excursion-campa.jpg','','Excursión con el grupo'],
 ['medios/visitando-academia-en-bristol.jpg','Bristol','Visita a una academia en Bristol'],
 ['medios/apostando-carrera-de-perros-en-cork.jpg','Cork','Una salida en Cork'],
 ['medios/hoteles-por-londres....jpg','Londres','Visita a un hotel en Londres'],
 ['medios/sobrenosotros-gallery3.jpg','','Sesión de clase'],
 ['medios/sobrenosotros-gallery4.jpg','','Viaje de grupo'],
 ...['4.jpeg','5.jpeg','campa-kent.jpeg','20220625_092129.jpg','sobrenosotros-gallery1.jpg','sobrenosotros-gallery23.jpg'].map(f=>[f,f==='campa-kent.jpeg'?'Kent':'',fotosViaje[f]])
]
function imagenesHome(){
 const places=[...new Set(albumEITR.map(a=>a[1]).filter(Boolean))]
 return `<section class="wrap photoBlock" id="galeria"><div class="lineTitle"><h2>Álbum de viajes</h2><select aria-label="Filtrar fotos por destino" id="place"><option value="">Todos los destinos</option>${places.map(p=>'<option>'+p+'</option>').join('')}</select></div><div class="album"></div><button id="morePics" class="text">Ver más fotografías ${arrow}</button>${instagramLink(true)}</section>`
}
function renderPhotos(more=false){
 const place=$('#place').value
 const matches=albumEITR.filter(a=>!place||place===a[1])
 $('#galeria .album').innerHTML=matches.slice(0,more?matches.length:4).map(([f,,t])=>`<button data-photo="${f}" aria-label="Ampliar · ${t}"><img loading="lazy" src="${path+f}" alt="${t}"><span aria-hidden="true">＋</span></button>`).join('')
 $('#morePics').hidden=matches.length<=4||more
}
function catalogo(){
 const disponible=empresa.catalogo.url
 if(!disponible&&!empresa.demo)return ''
 return `<section id="catalogo"><div class="wrap booklet"><div class="book" aria-hidden="true"><div>${logo(true)}<b>Programas<br>internacionales</b></div></div>
 <div><small>Catálogo digital</small><h2>Todos nuestros programas<br> en un solo lugar</h2>
 <p>${disponible?'Consulta las opciones de formación, idiomas y prácticas.':'Folleto en preparación. Mientras tanto, explora los programas en el buscador.'}</p>
 <button class="btn" id="readBook">Consultar catálogo ${up}</button></div></div></section>`
}
function iniciarMedios(){
 const dialogs=`<dialog class="mediaBox" id="library" aria-labelledby="archiveTitle"><div class="boxTop"><h3 id="archiveTitle">Experiencias reales</h3><button data-dismiss aria-label="Cerrar archivo">×</button></div>
 <div class="filters"></div><div class="libraryGrid"></div></dialog>
 <dialog id="player" class="mediaBox" aria-labelledby="playerTitle"><div class="boxTop"><h3 id="playerTitle"></h3><button data-dismiss aria-label="Cerrar reproductor">×</button></div><div class="stage"></div></dialog>
 <dialog class="mediaBox" id="reader" aria-label="Catálogo digital"><div class="boxTop"><h3>Catálogo digital</h3><button data-full aria-label="Pantalla completa">⛶</button><button data-dismiss aria-label="Cerrar catálogo">×</button></div><div class="pages"></div></dialog>`
 document.body.insertAdjacentHTML('beforeend',dialogs)
 const archive=$('#library'),stage=$('.stage'),player=$('#player'),reader=$('#reader')
 for(const d of [archive,player,reader]){
  d.querySelector('[data-dismiss]').onclick=()=>d.close()
  d.addEventListener('click',e=>{if(e.target===d)d.close()})
 }
 if($('#place')){
  renderPhotos()
  $('#place').onchange=()=>renderPhotos()
  $('#morePics').onclick=()=>{renderPhotos(true);all('#galeria [data-photo]')[4]?.focus()}
 }
 function library(voice=''){
  $('#archiveTitle').textContent=voice?'Testimonios · '+voice:'Experiencias reales'
  const cats=voice?['Todos',...new Set(videosEITR.map(v=>v.voice).filter(Boolean))]:['Todos','Jóvenes','Adultos','Familias','Prácticas internacionales','EITR']
  $('.filters').innerHTML=cats.map(c=>`<button>${c}</button>`).join('')
  const apply=c=>{
   all('.filters button').forEach(b=>b.setAttribute('aria-pressed',b.textContent===c))
   if(voice)$('#archiveTitle').textContent=c==='Todos'?'Testimonios':'Testimonios · '+c
   $('.libraryGrid').innerHTML=videosEITR.map((v,i)=>{
    const value=voice?v.voice:v.category
    return value&&(c==='Todos'||value===c)?clip(i):''
   }).join('')
   $('.libraryGrid').scrollTop=0
  }
  all('.filters button').forEach(b=>b.onclick=()=>apply(b.textContent))
  apply(voice||'Todos')
  archive.showModal()
  archive.querySelector('[aria-pressed=true]').scrollIntoView({block:'nearest'})
 }
 all('.library').forEach(btn=>btn.onclick=()=>library(btn.dataset.voice))
 function reproducir(i){
  const v=videosEITR[i]
  $('#playerTitle').textContent=v.title
  const local=seleccion.includes(i),mp4=v.src.endsWith('.mp4')
  const src=local?path+v.src:v.src
  const direct=mp4?src:'https://www.youtube.com/watch?v='+src
  const video=()=>`<video controls playsinline preload="metadata" aria-label="${v.title}" src="${src}"></video>`
  const link=`<a class="direct" href="${direct}" ${external}>Abrir en ${mp4?'otra pestaña':'YouTube'} ↗</a>`
  if(local){
   stage.innerHTML=video()+link
   player.showModal()
   stage.querySelector('video').play().catch(()=>{})
  }else{
   const host=mp4?'eitr.es':'YouTube'
   stage.innerHTML=`<div class="permission"><p>Para ver este vídeo se conectará con ${host}. Ese servicio recibirá datos de conexión como tu dirección IP.</p><button class="btn">Cargar desde ${host}</button></div>${link}`
   player.showModal()
   stage.querySelector('button').onclick=()=>{
    stage.innerHTML=(mp4?video():`<iframe title="${v.title}" src="https://www.youtube-nocookie.com/embed/${src}" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>`)+link
    stage.querySelector('video,iframe').focus()
   }
  }
 }
 document.addEventListener('click',e=>{
  const btn=e.target.closest('[data-clip]')
  if(btn)reproducir(Number(btn.dataset.clip))
 })
 player.onclose=()=>stage.replaceChildren()
 const read=$('#readBook')
 if(read)read.onclick=()=>{
  const {url,tipo}=empresa.catalogo
  const pages=$('.pages')
  if(!url){
   pages.innerHTML='<div class="permission"><p>El folleto definitivo está pendiente de entrega. Puedes consultar el listado actual de programas.</p><button class="btn">Abrir buscador</button></div>'
   pages.querySelector('button').onclick=()=>{reader.close();search();panel.showModal()}
  }else{
   const frame=document.createElement('iframe'),a=document.createElement('a')
   frame.title=tipo==='pdf'?'Folleto PDF':'Catálogo interactivo'
   frame.src=a.href=new URL(url,location.href).href
   a.textContent='Abrir catálogo en otra pestaña ↗';a.target='_blank';a.rel='noopener noreferrer'
   pages.replaceChildren(frame,a)
  }
  reader.showModal()
 }
 $('[data-full]').onclick=()=>reader.classList.toggle('expanded')
 reader.onclose=()=>{reader.classList.remove('expanded');$('.pages').replaceChildren()}
}
