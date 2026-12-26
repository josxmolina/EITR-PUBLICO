# Tanda 8A · Preparación de la migración de EITR

## Estado del entorno

| Entorno | PHP | WordPress | Base de datos | Estado |
| --- | --- | --- | --- | --- |
| Local de EITR y ensayo aislado | 8.4.29 | 7.2 | SQLite 3.54.1 | Origen comprobado e importación ensayada en otra instalación |
| Alojamiento y staging privado | Por confirmar | Por confirmar | Por confirmar, incluido MySQL o MariaDB | Pendiente de acceso autorizado |
| EITR.es | Sin cambios | Sin cambios | Sin cambios | No se abrió ni se modificó producción en esta tanda |

Para verificar el alojamiento falta la URL privada o el identificador de la cuenta de hosting y acceso de lectura al panel o a Salud del sitio. Para la 8B hace falta una instancia privada vacía con acceso administrativo de WordPress, acceso de despliegue por SSH o el mecanismo equivalente del alojamiento y una base independiente aprovisionada. Las credenciales se entregarán por un canal seguro y quedarán fuera del paquete. Falta también confirmar que la autenticación protege el PDF y el REST, además de las páginas, y que las respuestas incluyen las señales de no indexación indicadas en la guía.

## Método para la 8B

Importación por las API de WordPress a una instancia limpia. La base del destino sigue usando su propio motor, sea MySQL o MariaDB. El importador lee el WXR, registra los archivos en Medios, remapea los IDs de los bloques y del archivo audiovisual, crea páginas y menús y selecciona el PDF final v3. La primera ejecución comprueba el paquete. La ejecución con `--apply` escribe los datos. Toma una copia de seguridad antes de ejecutarla. Los mínimos declarados por la versión incluida de Contact Form 7 son WordPress 7.1 y PHP 8.3. Usar PHP 8.4 y WordPress 7.2 reduce diferencias con el ensayo.

Se creó un WordPress desechable con otra base SQLite para ensayar el proceso desde cero. El ensayo creó 22 páginas y la ruta anterior del visor, 50 medios de origen y tres menús. Las 23 rutas respondieron HTTP 200 en loopback, siguiendo la redirección del visor. También se comprobó el remapeo de los medios y que el PDF servido coincide byte a byte con el final v3. La ejecución sobre MySQL o MariaDB se verificará en 8B, una vez conocido y aprovisionado el motor del destino.

## Entrega

[Paquete EITR Tanda 8A](wordpress/entrega/EITR-tanda-8A.zip). Incluye tema, plugin de protección, Contact Form 7 6.2.6, WXR, medios, menús, ajustes, mapa de URL, dependencias antiguas, catálogo final v3 e importador CLI de staging. Quedan fuera las credenciales, `wp-config.php`, bases SQLite, Mailpit, logs y temporales. Contacto conserva los canales directos. El formulario real y su correo se habilitarán cuando se autorice y se pruebe el transporte.

SHA-256 del ZIP verificado `73c5a0c4cc9388717983022a2fc329ba1df56b3f8c3643d0339f3263db1ace5a`.

[Guía de importación, protección y recuperación](wordpress/IMPORTACION-8B.md) · [Mapa de URL públicas](wordpress/mapa-urls-publicas.csv) · [47 dependencias de la web antigua](wordpress/entrega/dependencias-web-antigua.csv)

## Recuperación y pendientes

Si falla la 8B después de empezar a escribir, restaura la instantánea del WordPress y la base de staging anteriores a la importación antes de repetir. No se recibió una copia autorizada de la base ni de los archivos de producción. Su restauración queda pendiente de disponer de ambos respaldos y de un destino aislado distinto de staging y de producción. La guía recoge cómo aislar la restauración, bloquear el correo, reescribir URL y comprobar archivos y enlaces.
