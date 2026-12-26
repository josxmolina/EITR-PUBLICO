# EITR en WordPress local

- [Inicio](http://127.0.0.1:8087/) y [Adultos](http://127.0.0.1:8087/adultos/) son páginas de esta instalación de WordPress. En **Páginas → Inicio** se editan las tres diapositivas, las imágenes, los textos y los botones de la portada.
- [Editor de Adultos](http://127.0.0.1:8087/wp-admin/post.php?post=5&action=edit). Los textos, enlaces y la portada se editan en bloques desde **Páginas → Adultos**. La imagen también está en **Medios**.
- La instalación está en `C:/Users/josem/Desktop/EITR-WordPress-local`. El acceso de `eitr-admin` y la base SQLite están en `privado/`, fuera del directorio servido y del código del proyecto.

## Código y contenido

`eitr-b/` contiene el tema, la cabecera, el pie y el menú compartidos. El carrusel y los estilos de portada se cargan en Inicio. En **Apariencia → Menús** se editan el menú principal, el pie y el acceso al catálogo de la cabecera. `contenido/` guarda los WebP de partida. Los instaladores `instalar-adultos.php` e `instalar-portada.php` usan `bloques.php` para crear el contenido inicial. Las ediciones posteriores residen en WordPress.

## Programas y estancias

- [Programas](http://127.0.0.1:8087/programas/) enlaza a [Jóvenes](http://127.0.0.1:8087/jovenes/), [Adultos](http://127.0.0.1:8087/adultos/), [Formación](http://127.0.0.1:8087/formacion/), [Familias](http://127.0.0.1:8087/familias/) y [Colegios y academias](http://127.0.0.1:8087/colegios-y-academias/). El menú y los enlaces de Inicio apuntan a las páginas migradas.
- [Cursos sanitarios](http://127.0.0.1:8087/cursos-sanitarios/) se abre desde Formación. [Erasmus+](http://127.0.0.1:8087/colegios-y-academias/#erasmus) se abre desde Adultos y enlaza a [Estancias en Málaga](http://127.0.0.1:8087/estancias-en-malaga/).
- `instalar-programas.php` crea las siete páginas con bloques nativos y migra los enlaces de Inicio, Adultos y los menús. Al volver a ejecutarlo respeta el contenido que ya se ha editado en las páginas migradas.

Las fichas externas de idiomas y prácticas conservan sus URL originales de EITR. El vídeo del campamento conserva el enlace de YouTube.

Quedan por incorporar `Retrato grupal ante la catedral acuarelada-2.png` y `Postales acuarela de un viaje grupal-1.png`. La página de Málaga se sirve sin marcadores de imágenes.

## Destinos, Sobre EITR y Contacto

[Destinos](http://127.0.0.1:8087/destinos/) enlaza a seis fichas editables con un diseño común. [Verano en Dublín](http://127.0.0.1:8087/destinos/dublin/verano-en-dublin/) conserva las condiciones de la propuesta B y su vídeo local. [Sobre EITR](http://127.0.0.1:8087/sobre-eitr/) conserva las biografías y los 17 colaboradores del inventario. La vigencia de los convenios sigue pendiente de revisión.

La referencia «Desde 2008» sigue en Inicio, en el bloque «Sobre EITR». El inventario original y la página de referencia hablan de fundación o apertura. Sigue pendiente confirmar con Ana el hito exacto. En Sobre EITR se mantiene el origen en Cannes en 2004.

### Correspondencias de URL

Las rutas de consulta de la primera columna pertenecen a `/prototipo/propuestas/B-experiencial/index.html`. Las correspondencias se han aplicado en los enlaces de WordPress. Las redirecciones públicas quedan pendientes.

| Ruta anterior | Destino de WordPress |
| --- | --- |
| `?pagina=programas` | `/programas/` |
| `?pagina=jovenes` y `https://eitr.es/aprende-idiomas-en-el-extranjero/jovenes-idiomas` | `/jovenes/` |
| `?pagina=adultos` y `https://eitr.es/aprende-idiomas-en-el-extranjero/adultos-idiomas` | `/adultos/` |
| `?pagina=formacion` | `/formacion/` |
| `?pagina=cursos-sanitarios` | `/cursos-sanitarios/` |
| `?pagina=familias` y `https://eitr.es/aprende-idiomas-en-el-extranjero/familias-idiomas` | `/familias/` |
| `?pagina=centros` y `?pagina=centros#erasmus` | `/colegios-y-academias/` con el mismo ancla cuando proceda |
| `?pagina=malaga` | `/estancias-en-malaga/` |
| `?pagina=destinos` | `/destinos/` |
| `?pagina=destino&ciudad=dublin` | `/destinos/dublin/` |
| `?pagina=destino&ciudad=brighton` | `/destinos/brighton/` |
| `?pagina=destino&ciudad=vancouver` | `/destinos/vancouver/` |
| `?pagina=destino&ciudad=paris` | `/destinos/paris/` |
| `?pagina=destino&ciudad=nueva-york` | `/destinos/nueva-york/` |
| `?pagina=destino&ciudad=malta` | `/destinos/malta/` |
| `?pagina=dublin` y ficha de origen `https://eitr.es/aprende-idiomas-en-el-extranjero/jovenes-idiomas/jovenes-ingles/dublin-verano` | `/destinos/dublin/verano-en-dublin/` |
| `?pagina=sobre` y `https://eitr.es/quienes-somos` | `/sobre-eitr/` |
| `?pagina=sobre#convenios`, `#equipo`, `#valores` o `#album` | `/sobre-eitr/` con el mismo ancla |
| `?pagina=contacto` y `https://eitr.es/contacto` | `/contacto/` |
| `?pagina=contacto&desde=dublin` y variantes de origen | `/contacto/?desde=dublin` o el mismo origen |
| `?pagina=experiencias` | `/experiencias/` |
| `?pagina=experiencias#testimonios` | `/experiencias/#testimonios` |
| `?pagina=galeria` | `/galeria/` |
| `?pagina=catalogo` | `/catalogo/` |
| `catalogo/visor.html` junto al índice de la propuesta B y `/catalogo/visor/` | PDF final seleccionado en WordPress hasta que exista un visor de esa edición |

La portada `/` y el recorrido público `/contacto` conservan su correspondencia directa. WordPress normaliza la barra final de Contacto. Las fichas externas de programas e idiomas sin página equivalente conservan su URL original.

### Formulario local

[Contacto](http://127.0.0.1:8087/contacto/) conserva el teléfono, el correo y WhatsApp del prototipo y del inventario. El formulario se edita en **Contacto → Formularios de contacto → EITR · Consulta local**. Contact Form 7 valida en el servidor el correo y la longitud de la consulta. La protección del campo señuelo está en `eitr-contacto/eitr-contacto.php`, separada del SMTP local. El formulario pide solo correo y consulta, sin adjuntos ni confirmaciones al remitente.

Los mensajes de prueba llegan a [Mailpit](http://127.0.0.1:8025/) con el destinatario ficticio `eitr-revision@example.invalid`. El buzón y su SMTP escuchan solo en `127.0.0.1`, y `eitr-contacto-local.php` configura el transporte de pruebas únicamente en el entorno local. La entrega a EITR queda pendiente de configurar y verificar en su entorno de publicación. Para una consulta real se usan los enlaces directos de Contacto.

## Experiencias, álbum y catálogo

- [Experiencias](http://127.0.0.1:8087/experiencias/) reúne los 57 vídeos del [archivo de B](../recursos/archivo.js), incluidos 19 testimonios que también se pueden filtrar por colectivo. Los tres archivos MP4 locales están integrados con miniaturas WebP. Los otros 54 conservan su proveedor de origen y requieren una acción expresa para cargar el reproductor. El [Álbum de viajes](http://127.0.0.1:8087/galeria/) contiene las 15 fotos de B como bloques de imagen editables.
- [Catálogo](http://127.0.0.1:8087/catalogo/) usa la edición final `Catalogo_EITR_revisado_final_v3.pdf`, de ocho páginas. **Consultar catálogo** abre esta edición y **Descargar PDF** entrega el mismo archivo. El [acceso anterior al visor](http://127.0.0.1:8087/catalogo/visor/) también lleva al PDF final mientras el HTML conserve las páginas de la edición anterior.
- Para sustituir el folleto, sube el PDF a **Medios** y selecciónalo en **Ajustes → Catálogo EITR**. `activar-catalogo-final.php` instala desde el proyecto la edición final v3 y verifica que el PDF de la biblioteca sea idéntico al adjunto. `instalar-multimedia.php` usa la misma edición en instalaciones nuevas.

### Estado de los materiales audiovisuales

| Estado | Material | Referencia y pendiente |
| --- | --- | --- |
| Integrado y reproducido en local | Verano en Dublín, Viaje en familia y Una tarde de fútbol en Inglaterra | `recursos/medios/3.mp4`, `6.mp4` y `7.mp4`. El primero se comparte con Verano en Dublín. |
| Integrado | 15 fotos y tres miniaturas | Selección local de `recursos/multimedia.js`. Pendiente revisar autorizaciones de imagen y publicación, especialmente de menores. |
| Enlace y reproductor bajo demanda | El equipo de EITR, Una estancia en el extranjero, Imágenes de Dublín, Inmersión con grupos de estudiantes y En familia en un colegio inglés | Cinco MP4 de `eitr.es` con sus URL originales en `recursos/archivo.js`. Pendiente comprobar disponibilidad y reproducción externas. |
| Enlace y reproductor bajo demanda | 49 vídeos de YouTube, incluidos los testimonios de la selección | Sus identificadores siguen en `recursos/archivo.js`. Pendiente verificar disponibilidad, permiso de inserción y autorizaciones. |
| Pendiente de incorporar | Resto de galerías, audio de Jóvenes y material con referencias indirectas | El [inventario original](../inventario-contenidos.csv) conserva las referencias a viajes de EITR, inmersiones juveniles, salidas de verano y testimonios en la web antigua. La tanda conserva la selección disponible de B. |

## Volver a iniciar el servidor

Si el servidor local se ha detenido, ejecuta esto en PowerShell. El servidor escucha solo en `127.0.0.1`.

```powershell
$eitrLocal = 'C:/Users/josem/Desktop/EITR-WordPress-local'
$eitrWeb = Join-Path $eitrLocal 'wordpress'
Start-Process -FilePath (Join-Path $eitrLocal 'php/php.exe') `
  -ArgumentList @('-S', '127.0.0.1:8087', '-t', $eitrWeb) `
  -WorkingDirectory $eitrWeb -WindowStyle Hidden
```

El registro `wordpress-errors.log` queda fuera del directorio servido. WordPress bloquea sus peticiones HTTP salientes en este entorno local. El PHP integrado y SQLite se usan para la revisión local.

## Revisión integral y staging

Consulta la [revisión de la tanda 7](REVISION-TANDA-7.md), la [guía del paquete](STAGING.md), el [mapa de URL públicas](mapa-urls-publicas.csv) y las [dependencias de la web antigua](entrega/dependencias-web-antigua.csv). El [ZIP de staging](entrega/EITR-staging.zip) contiene el tema, la protección del formulario, el WXR y los medios seleccionados. Las herramientas de desarrollo y la copia del entorno local quedan fuera del ZIP.
