<?php
if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

$runtime = realpath( $argv[1] ?? '' );
if ( ! $runtime || ! is_file( $runtime . '/wordpress/wp-load.php' ) ) {
	throw new RuntimeException( 'Indica la carpeta del WordPress local.' );
}
require $runtime . '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/export.php';
require_once __DIR__ . '/bloques.php';
if ( 'local' !== wp_get_environment_type() ) {
	throw new RuntimeException( 'La exportación está prevista para el WordPress local.' );
}

$home    = untrailingslashit( home_url() );
$uploads = wp_get_upload_dir();
$pages   = get_pages( array( 'post_status' => 'publish' ) );
$clips   = get_option( 'eitr_media_archive', array() );
$pdf     = eitr_b_catalog_pdf_id();
$ids     = array( $pdf );
$legacy  = array();
$pages_data = array();

function eitr_staging_links( string $html, string $page, array &$legacy ): void {
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'A' ) ) {
		$url = $tags->get_attribute( 'href' );
		if ( is_string( $url ) && 'eitr.es' === wp_parse_url( $url, PHP_URL_HOST ) ) {
			$legacy[ $url ][ $page ] = true;
		}
	}
}

function eitr_staging_ids( array $blocks, array &$ids ): void {
	foreach ( $blocks as $block ) {
		if ( in_array( $block['blockName'], array( 'core/image', 'core/cover', 'core/video' ), true ) && isset( $block['attrs']['id'] ) ) {
			$ids[] = (int) $block['attrs']['id'];
		}
		eitr_staging_ids( $block['innerBlocks'], $ids );
	}
}

foreach ( $pages as $document ) {
	if ( '' !== $document->post_password ) {
		throw new RuntimeException( 'Hay una página protegida pendiente de revisión antes de exportar.' );
	}
	$path = wp_parse_url( get_permalink( $document ), PHP_URL_PATH );
	$html = $document->post_content;
	if ( 'contacto' === $document->post_name ) {
		$html = preg_replace( '~<!-- wp:shortcode -->\s*\[contact-form-7\b[^\]]*\]\s*<!-- /wp:shortcode -->~', '', $html );
		$html = str_replace( 'Formulario de pruebas. Usa datos ficticios. Los envíos llegan a un buzón local, sin entrega a EITR.', 'Para consultas, utiliza los canales de atención directa.', $html );
	}
	if ( str_contains( $html, '[contact-form-7' ) ) {
		throw new RuntimeException( 'La exportación contiene un formulario sin revisar.' );
	}
	eitr_staging_links( $html, $path, $legacy );
	eitr_staging_ids( parse_blocks( $html ), $ids );
	$pages_data[ $document->ID ] = array( 'ruta' => $path, 'contenido' => str_replace( $home . '/', '/', $html ) );
}

foreach ( $clips as $clip ) {
	if ( 'local' === $clip['provider'] ) {
		$ids[] = (int) $clip['attachment'];
		$ids[] = (int) $clip['poster'];
	} elseif ( 'eitr' === $clip['provider'] ) {
		$legacy[ $clip['url'] ]['/experiencias/'] = true;
	}
}

// Los pósteres de vídeo pueden estar guardados como URL en lugar de ID.
$content = implode( "\n", array_column( $pages_data, 'contenido' ) );
foreach ( get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => -1 ) ) as $attachment ) {
	$relative = get_post_meta( $attachment->ID, '_wp_attached_file', true );
	if ( $relative && str_contains( $content, '/wp-content/uploads/' . $relative ) ) {
		$ids[] = $attachment->ID;
	}
}

$menus = array();
foreach ( get_nav_menu_locations() as $location => $id ) {
	$menus[ $location ] = array();
	foreach ( wp_get_nav_menu_items( $id ) ?: array() as $item ) {
		eitr_staging_links( '<a href="' . esc_url( $item->url ) . '"></a>', 'menú ' . $location, $legacy );
		$menus[ $location ][] = array( 'id' => $item->ID, 'padre' => (int) $item->menu_item_parent,
			'orden' => $item->menu_order, 'texto' => $item->title, 'url' => str_replace( $home . '/', '/', $item->url ) );
	}
}

add_filter( 'wxr_export_skip_postmeta', static fn( $skip, $key ) => '_wp_page_template' !== $key, 10, 2 );
ob_start();
export_wp( array( 'content' => 'page', 'status' => 'publish' ) );
$xml = new DOMDocument();
if ( ! $xml->loadXML( ob_get_clean(), LIBXML_NONET ) ) {
	throw new RuntimeException( 'No se pudo preparar el WXR.' );
}
$xpath = new DOMXPath( $xml );
$xpath->registerNamespace( 'wp', 'http://wordpress.org/export/1.2/' );
$xpath->registerNamespace( 'c', 'http://purl.org/rss/1.0/modules/content/' );
$xpath->registerNamespace( 'dc', 'http://purl.org/dc/elements/1.1/' );
foreach ( $xpath->query( '//item' ) as $item ) {
	$id = (int) $xpath->evaluate( 'string(wp:post_id)', $item );
	if ( ! isset( $pages_data[ $id ] ) ) {
		$item->parentNode->removeChild( $item );
		continue;
	}
	$encoded = $xpath->query( 'c:encoded', $item )->item( 0 );
	$encoded->textContent = $pages_data[ $id ]['contenido'];
}
foreach ( $xpath->query( '//wp:author_email | //wp:author_login | //wp:author_display_name | //wp:author_first_name | //wp:author_last_name | //dc:creator' ) as $node ) {
	$node->textContent = 'author_email' === $node->localName ? 'edicion@example.invalid' : 'edicion-eitr';
}
foreach ( $xpath->query( '//wp:comment' ) as $comment ) {
	$comment->parentNode->removeChild( $comment );
}
$wxr = str_replace( $home, 'https://eitr-migracion.example.invalid', $xml->saveXML() );
if ( str_contains( $wxr, '/prototipo/' ) || str_contains( $wxr, 'eitr-revision@example.invalid' ) || str_contains( $wxr, '127.0.0.1' ) ) {
	throw new RuntimeException( 'El WXR contiene referencias locales.' );
}

$archive = new ZipArchive();
$target  = $argv[2] ?? ( __DIR__ . '/EITR-staging.zip' );
if ( true !== $archive->open( $target, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
	throw new RuntimeException( 'No se pudo crear el paquete.' );
}
$theme = __DIR__ . '/eitr-b/';
$theme_files = array(
	'catalogo.php', 'footer.php', 'functions.php', 'header.php', 'index.php', 'multimedia.php', 'style.css', 'theme.json',
	'assets/OFL.txt', 'assets/dm-extrabold.ttf', 'assets/dm-regular.ttf', 'assets/dm-semibold.ttf', 'assets/logo-claro.png', 'assets/logo.png',
	'assets/menu.js', 'assets/multimedia.css', 'assets/multimedia.js', 'assets/portada.css', 'assets/portada.js', 'assets/programas.css',
);
foreach ( $theme_files as $file ) {
	if ( ! is_file( $theme . $file ) || is_link( $theme . $file ) || ! $archive->addFile( $theme . $file, 'wp-content/themes/eitr-b/' . $file ) ) {
		throw new RuntimeException( 'Falta un archivo del tema: ' . $file );
	}
}
$archive->addFile( __DIR__ . '/eitr-contacto/eitr-contacto.php', 'wp-content/plugins/eitr-contacto/eitr-contacto.php' );
$archive->addFile( __DIR__ . '/STAGING.md', 'STAGING.md' );
$archive->addFile( __DIR__ . '/mapa-urls-publicas.csv', 'mapa-urls-publicas.csv' );
$archive->addFromString( 'paginas.wxr.xml', $wxr );
ksort( $legacy );
$csv = fopen( 'php://temp', 'w+' );
fputcsv( $csv, array( 'url', 'referencias' ), ';', '"', '' );
foreach ( $legacy as $link => $referrers ) {
	fputcsv( $csv, array( $link, implode( ', ', array_keys( $referrers ) ) ), ';', '"', '' );
}
rewind( $csv );
$dependencies = stream_get_contents( $csv );
fclose( $csv );
$archive->addFromString( 'dependencias-web-antigua.csv', $dependencies );
file_put_contents( dirname( $target ) . '/dependencias-web-antigua.csv', $dependencies );

$media = array();
$root  = realpath( $uploads['basedir'] );
foreach ( array_unique( array_filter( $ids ) ) as $id ) {
	$relative = get_post_meta( $id, '_wp_attached_file', true );
	$metadata = wp_get_attachment_metadata( $id ) ?: array();
	$files    = array( $relative );
	foreach ( $metadata['sizes'] ?? array() as $size ) {
		$files[] = dirname( $relative ) . '/' . $size['file'];
	}
	foreach ( array_unique( $files ) as $file ) {
		$absolute = realpath( $root . '/' . $file );
		if ( ! $absolute || ! str_starts_with( $absolute, $root . DIRECTORY_SEPARATOR ) || ! in_array( strtolower( pathinfo( $file, PATHINFO_EXTENSION ) ), array( 'pdf', 'mp4', 'webp', 'jpg', 'jpeg', 'png' ), true ) ) {
			throw new RuntimeException( 'Medio requerido ausente o fuera de uploads: ' . $id );
		}
		$archive->addFile( $absolute, 'medios/' . $file );
	}
	$media[ $id ] = array( 'archivo' => $relative, 'mime' => get_post_mime_type( $id ), 'titulo' => get_the_title( $id ), 'alt' => get_post_meta( $id, '_wp_attachment_image_alt', true ) );
}
$manifest = array( 'inicio' => '/', 'menus' => $menus, 'medios_por_id_de_origen' => $media, 'pdf_id_de_origen' => $pdf, 'archivo_audiovisual' => $clips );
$archive->addFromString( 'configuracion-editorial.json', json_encode( $manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR ) );
if ( ! $archive->close() ) {
	throw new RuntimeException( 'No se pudo cerrar el paquete.' );
}
printf( "Páginas: %d; medios: %d; dependencias antiguas: %d\n", count( $pages_data ), count( $media ), count( $legacy ) );
