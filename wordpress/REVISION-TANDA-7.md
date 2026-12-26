# Revisión integral de EITR en WordPress local

## Correcciones

- La página predeterminada **Sample Page** se envió a la papelera tras verificar su contenido, sus enlaces entrantes y que carecía de páginas hijas.
- «Saltar al contenido» mueve el foco a `main`. El estado al pasar sobre el submenú móvil de la portada pasó de un contraste de 2,37:1 a 5,83:1 frente al azul marino. El reproductor ignora un cierre anterior si el diálogo ya se ha vuelto a abrir.
- La opción de catálogo rechaza IDs inválidos y archivos que no sean PDF accesibles. Eliminé el aviso duplicado al rechazar un valor. Se añadieron guardas para impedir la ejecución directa de los archivos PHP del tema y del plugin. La protección de Contacto queda separada del SMTP local de Mailpit.
- El enlace «Idiomas para adultos» desde Colegios y academias abre la página de Adultos de WordPress.

## Alcance de las pruebas locales

- Chrome a 1440 y 390 px. Veintidós páginas de contenido, con apertura directa y recarga. Comprobaciones de portada, menú móvil, foco, teclado y desbordamiento. Respondieron los 50 destinos locales enlazados y se verificaron 30 anclas. WhatsApp es el único botón flotante. Su URL se comprobó interceptando la apertura en local.
- Programas → Adultos → Erasmus+ y Málaga, Formación → Cursos sanitarios, Destinos → Dublín → Verano en Dublín → Contacto y Experiencias → Galería. Basic Hospitality (Hoteles) precede a Beca Erasmus+. Se conservan el enlace a Formación, el bloque para médicos y enfermeros y el texto de Academia online sobre inglés y Cambridge.
- Catálogo, descarga y acceso previo al visor sirven el PDF final v3. La descarga coincide byte a byte con el PDF del proyecto.
- Tres MP4 reproducidos en el navegador: Verano en Dublín, Viaje en familia y Una tarde de fútbol en Inglaterra. Galería de 15 fotos, filtros y recorrido con flechas y Escape. El archivo conserva 19 testimonios y 54 referencias externas, cinco MP4 de la web antigua y 49 vídeos de YouTube. Se verificaron sus destinos en el marcado y la pantalla previa a la carga. La reproducción y la disponibilidad externas quedan pendientes.
- Contacto rechazó correo inválido, consultas por debajo y por encima de los límites y el campo señuelo relleno. La consulta ficticia válida produjo una confirmación y un único mensaje en Mailpit. La entrega real queda pendiente.
- El ajuste del catálogo exige permisos de administración. La prueba de opción inválida preserva el PDF vigente. Se comprobó `WP_DEBUG_DISPLAY=false` y `display_errors=Off`. PHP y JavaScript pasaron la comprobación de sintaxis de los archivos modificados.

## Rendimiento local

Medianas de tres cargas nuevas en Chrome con Navigation Timing y PerformanceObserver. Se usó el servidor PHP en loopback, sin limitar red ni CPU. El peso incluye transferencias HTTP medidas por el navegador. Los tiempos se expresan en milisegundos.

| Ancho | Página | TTFB | Carga | LCP | CLS | KiB transferidos | Recursos |
| ---: | --- | ---: | ---: | ---: | ---: | ---: | ---: |
| 1440 | Inicio | 1151 | 1307 | 1400 | 0,013 | 365 | 14 |
| 1440 | Dublín | 1206 | 1299 | 1416 | 0,004 | 255 | 9 |
| 1440 | Experiencias | 1283 | 1415 | 1380 | 0,012 | 413 | 14 |
| 390 | Inicio | 1278 | 1408 | 1404 | 0 | 311 | 13 |
| 390 | Dublín | 1301 | 1392 | 1392 | 0 | 238 | 9 |
| 390 | Experiencias | 1402 | 1522 | 1540 | 0 | 341 | 13 |

La respuesta inicial del servidor local concentra la mayor parte del tiempo. Experiencias inicia sin reproductores externos. En staging conviene repetir las mediciones con el servidor y la caché previstos.

## Paquete y pendientes

El [ZIP verificado](entrega/EITR-staging.zip) contiene el tema, la protección de Contacto, un WXR con las 22 páginas más el acceso al visor, tres menús en el manifiesto y 50 medios de origen con sus variantes seleccionadas. La exportación excluye el formulario ficticio, las credenciales, la configuración privada, SQLite, Mailpit, logs, respaldos, binarios del entorno e instaladores locales. Conforme al alcance local, la importación y el remapeo de los IDs de Medios quedan por verificar en staging.

- Validar las correspondencias del [mapa de URL públicas](mapa-urls-publicas.csv). Mantener las 47 [dependencias exactas de la web antigua](entrega/dependencias-web-antigua.csv), incluidos los cinco MP4, hasta reemplazarlas o validar su conservación. El mapa no instala redirecciones.
- Preparar y probar el formulario con el correo autorizado de producción. Revisar la entrega, antispam, acceso y configuración en staging antes de activar la recepción real.
- Confirmar con Ana el hito de 2008 y la vigencia de los convenios. Incorporar las acuarelas originales de Málaga cuando se reciban. Validar las autorizaciones de publicación de fotografías y vídeos, especialmente de menores, y revisar el material pendiente y los reproductores externos.
- El PDF final ya es consultable. La actualización del visor HTML queda pendiente de una edición que incluya las páginas del PDF final.
