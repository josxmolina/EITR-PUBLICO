# EITR · Preparación de la importación privada

## Preparar el destino

1. Confirma la URL privada, las versiones de PHP, WordPress y el motor de base de datos desde el panel de alojamiento. Mantén una raíz de archivos, una base y credenciales independientes de producción. Utiliza PHP 8.4 y WordPress 7.2 como referencia del ensayo. La versión 6.2.6 de Contact Form 7 del paquete declara PHP 8.3 y WordPress 7.1 como mínimos.
2. Protege el host de staging antes de cargar contenido. Activa autenticación en el proxy o servidor web para páginas, recursos estáticos, `/wp-json/`, `/wp-admin/` y archivos de `uploads`. Requiere HTTPS y comprueba desde una sesión sin credenciales que el HTML, el PDF y el REST devuelven 401 o 403. Impide que el origen sea accesible por otra URL sin autenticación.
3. En WordPress de staging fija `WP_ENVIRONMENT_TYPE` a `staging`, pon `blog_public` a `0` y añade `X-Robots-Tag: noindex, nofollow` en el alojamiento, también para los PDF. Comprueba esas señales en las respuestas autenticadas. Mantén desactivada la entrega de correo real durante la prueba. Guarda configuración y claves en el entorno de destino.

## Importar en 8B

1. Toma una instantánea del WordPress vacío y su base de datos. Retira los contenidos de ejemplo de esa instalación. Extrae el ZIP fuera del directorio público. Instala `wp-content/themes/eitr-b/` en el destino. El plugin propio está en `wp-content/plugins/eitr-contacto/`. Contact Form 7 viene como dependencia separada bajo `dependencias/` y solo hace falta activarlo al preparar el formulario autorizado.
2. Ejecuta el importador CLI sobre esa instalación, con la misma cuenta del sistema que puede escribir en `uploads`:

   ```text
   php importar-staging.php RAIZ_WORDPRESS PAQUETE_EXTRAIDO
   php importar-staging.php RAIZ_WORDPRESS PAQUETE_EXTRAIDO --apply
   ```

   La primera ejecución comprueba el paquete, los medios, el PDF final v3 y la ausencia de páginas y menús EITR que se sobrescribirían. La segunda crea los registros con las API de WordPress. El destino conserva su propio motor, ya sea MySQL o MariaDB. El importador reenvía `uploads` a la biblioteca, reescribe los IDs de los bloques y del archivo audiovisual, restaura Inicio y los menús y selecciona el PDF final. El WXR es el origen de las páginas para el importador, que se ejecuta una sola vez sobre el destino limpio.
3. Comprueba los 22 apartados, el acceso anterior al visor, las fichas y los medios desde la URL privada. En Catálogo verifica el PDF final tanto al abrirlo como al descargarlo. Comprueba después el correo con un buzón de pruebas autorizado antes de habilitar la entrega real.

## Recuperación y enlaces antiguos

- Si una importación falla tras empezar a escribir, restaura la instantánea de **staging** antes de repetir. La importación empieza por los medios y puede dejar registros parciales si se interrumpe.
- Si se autoriza el ensayo de la copia de producción, usa otra base y otra raíz de archivos, con acceso autenticado y salida de correo bloqueada. Identifica versiones, tablas, juego de caracteres y procedencia del respaldo. Restaura los archivos y SQL por separado, cambia las URL de forma compatible con los valores serializados de WordPress y comprueba panel, contenido, medios y enlaces de muestra. Guarda los resultados y tiempos de recuperación. No conectes esa copia a servicios de producción.
- Mantén los enlaces del `mapa-urls-publicas.csv` y los 47 destinos de `dependencias-web-antigua.csv`. Valida las redirecciones como rutas exactas para conservar las fichas hijas y los archivos antiguos todavía enlazados. Esta tanda no cambia DNS, redirecciones ni archivos de EITR.es.
