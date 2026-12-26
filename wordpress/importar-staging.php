<?php
// CLI. Se ejecuta fuera del directorio público del servidor.
if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}
$root = realpath( $argv[1] ?? '' );
$bundle = realpath( $argv[2] ?? '' );
if ( ! $root || ! $bundle || ! is_file( $root . '/wp-load.php' ) ) {
	throw new RuntimeException( 'Uso: php importar-staging.php RAIZ_WORDPRESS PAQUETE_EXTRAIDO [--apply]' );
}
require $root . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';

$host = rtrim( strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ), '.' );
if ( ! in_array( wp_get_environment_type(), array( 'staging', 'local' ), true ) || ! $host || in_array( $host, array( 'eitr.es', 'www.eitr.es' ), true ) ) {
	throw new RuntimeException( 'Este importador requiere un WordPress aislado con entorno staging o local.' );
}
if ( (int) get_option( 'blog_public' ) !== 0 || ! wp_get_theme( 'eitr-b' )->exists() ) {
	throw new RuntimeException( 'Desactiva la indexación e instala primero el tema EITR.' );
}
if ( get_pages( array( 'post_status' => 'publish' ) ) ) {
	throw new RuntimeException( 'El destino debe estar vacío de páginas publicadas, incluidos los ejemplos.' );
}

$manifest = json_decode( file_get_contents( $bundle . '/configuracion-editorial.json' ), true, 512, JSON_THROW_ON_ERROR );
$xml = simplexml_load_file( $bundle . '/paginas.wxr.xml', SimpleXMLElement::class, LIBXML_NONET );
if ( ! $xml || ! isset( $xml->channel->item ) ) {
	throw new RuntimeException( 'No se reconoce el WXR del paquete.' );
}
$media = $manifest['medios_por_id_de_origen'];
$pdf_id = $manifest['pdf_id_de_origen'];
$files = array();
foreach ( $media as $id => $entry ) {
	$directory = realpath( $bundle . '/medios' );
	$file = realpath( $bundle . '/medios/' . $entry['archivo'] );
	if ( ! $directory || ! $file || ! str_starts_with( $file, $directory . DIRECTORY_SEPARATOR ) || ! is_readable( $file ) || wp_check_filetype( $file )['type'] !== $entry['mime'] ) {
		throw new RuntimeException( "Medio ausente o incompatible: $id" );
	}
	$files[ $id ] = $file;
}
if ( ! isset( $files[ $pdf_id ] ) || '44fc68831272a05bd250d8cbbb086daa96f73970d62da70ce1ea90a7c8396a86' !== hash_file( 'sha256', $files[ $pdf_id ] ) ) {
	throw new RuntimeException( 'El PDF no coincide con la edición final v3.' );
}

$pages = array();
foreach ( $xml->channel->item as $item ) {
	$wp = $item->children( 'wp', true );
	$id = (int) $wp->post_id;
	$slug = (string) $wp->post_name;
	if ( 'page' !== (string) $wp->post_type || ! $id || ! $slug || isset( $pages[ $id ] ) ) {
		throw new RuntimeException( 'El WXR contiene una página inesperada.' );
	}
	$pages[ $id ] = array( 'slug' => $slug, 'parent' => (int) $wp->post_parent, 'title' => (string) $item->title,
		'content' => (string) $item->children( 'content', true )->encoded );
}
$front = array_search( 'inicio', array_column( $pages, 'slug', 'slug' ), true );
if ( false === $front || count( $pages ) !== 23 || count( $files ) !== 50 || count( $manifest['menus'] ) !== 3 ) {
	throw new RuntimeException( 'El conjunto de páginas, medios y menús no coincide con la entrega.' );
}
foreach ( $pages as $id => $page ) {
	$ancestors = array();
	$parent = $page['parent'];
	while ( $parent ) {
		if ( ! isset( $pages[ $parent ] ) || isset( $ancestors[ $parent ] ) ) {
			throw new RuntimeException( "Jerarquía no válida en la página $id" );
		}
		$ancestors[ $parent ] = $pages[ $parent ]['slug'];
		$parent = $pages[ $parent ]['parent'];
	}
	$path = implode( '/', array_reverse( $ancestors ) ) . '/' . $page['slug'];
	if ( get_page_by_path( trim( $path, '/' ) ) ) {
		throw new RuntimeException( 'Ya existe la página ' . $path . '. Usa una instancia limpia o restaura el respaldo.' );
	}
}
foreach ( array_keys( $manifest['menus'] ) as $location ) {
	if ( wp_get_nav_menu_object( 'EITR ' . $location ) ) {
		throw new RuntimeException( "Ya existe el menú $location." );
	}
}
$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
if ( ! $admins ) {
	throw new RuntimeException( 'Se necesita una cuenta editorial administradora de destino.' );
}
printf( "Preflight: %d páginas, %d medios, %d menús y PDF final v3.\n", count( $pages ), count( $files ), count( $manifest['menus'] ) );
if ( '--apply' !== ( $argv[3] ?? '' ) ) {
	exit;
}

function eitr_transfer_id( $value ): int {
	if ( is_wp_error( $value ) || ! $value ) {
		throw new RuntimeException( is_wp_error( $value ) ? $value->get_error_message() : 'No se pudo guardar el registro.' );
	}
	return (int) $value;
}

$media_map = array();
$urls = array();
foreach ( $media as $old => $entry ) {
	$target = wp_upload_bits( basename( $entry['archivo'] ), null, file_get_contents( $files[ $old ] ) );
	if ( $target['error'] ) {
		throw new RuntimeException( $target['error'] );
	}
	$id = eitr_transfer_id( wp_insert_attachment( array( 'post_title' => $entry['titulo'], 'post_mime_type' => $entry['mime'], 'post_status' => 'inherit' ), $target['file'], 0, true ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $entry['alt'] );
	$metadata = wp_generate_attachment_metadata( $id, $target['file'] );
	wp_update_attachment_metadata( $id, $metadata );
	$media_map[ $old ] = $id;
	$original_url = '/wp-content/uploads/' . $entry['archivo'];
	$urls[ $original_url ] = wp_get_attachment_url( $id );
	$old_path = $bundle . '/medios/' . dirname( $entry['archivo'] );
	$stem = pathinfo( $entry['archivo'], PATHINFO_FILENAME );
	foreach ( glob( $old_path . '/' . $stem . '-*' ) ?: array() as $old_derivative ) {
		$old_name = basename( $old_derivative );
		if ( preg_match( '/-(\d+)x(\d+)\.[a-z]+$/i', $old_name, $dimensions ) ) {
			$new_url = wp_get_attachment_url( $id );
			foreach ( $metadata['sizes'] ?? array() as $size ) {
				if ( (int) $size['width'] === (int) $dimensions[1] && (int) $size['height'] === (int) $dimensions[2] ) {
					$new_url = dirname( $new_url ) . '/' . $size['file'];
					break;
				}
			}
			$urls[ dirname( $original_url ) . '/' . $old_name ] = $new_url;
		}
	}
}

function eitr_transfer_blocks( array $blocks, array $media ): array {
	foreach ( $blocks as &$block ) {
		if ( in_array( $block['blockName'], array( 'core/image', 'core/cover', 'core/video' ), true ) && isset( $block['attrs']['id'] ) ) {
			$block['attrs']['id'] = $media[ $block['attrs']['id'] ] ?? throw new RuntimeException( 'Un bloque referencia un medio que falta.' );
		}
		$block['innerBlocks'] = eitr_transfer_blocks( $block['innerBlocks'], $media );
	}
	return $blocks;
}

$mapped_pages = array();
while ( $pages ) {
	foreach ( $pages as $old => $page ) {
		if ( $page['parent'] && ! isset( $mapped_pages[ $page['parent'] ] ) ) {
			continue;
		}
		$html = preg_replace_callback( '/\bwp-image-(\d+)\b/', static fn( $m ) => 'wp-image-' . ( $media_map[ $m[1] ] ?? throw new RuntimeException( 'Falta la imagen de un bloque.' ) ), strtr( $page['content'], $urls ) );
		$id = eitr_transfer_id( wp_insert_post( wp_slash( array(
			'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $page['title'], 'post_name' => $page['slug'],
			'post_author' => $admins[0], 'post_parent' => $mapped_pages[ $page['parent'] ] ?? 0,
			'post_content' => serialize_blocks( eitr_transfer_blocks( parse_blocks( $html ), $media_map ) ),
		) ), true ) );
		$mapped_pages[ $old ] = $id;
		if ( 'inicio' === $page['slug'] && ! $page['parent'] ) {
			update_option( 'page_on_front', $id );
		}
		unset( $pages[ $old ] );
	}
}
update_option( 'show_on_front', 'page' );
update_option( 'permalink_structure', '/%postname%/' );
switch_theme( 'eitr-b' );
foreach ( $manifest['menus'] as $location => $entries ) {
	$id = eitr_transfer_id( wp_create_nav_menu( 'EITR ' . $location ) );
	$locations[ $location ] = $id;
	$items = array();
	foreach ( $entries as $item ) {
		$url = $item['url'];
		$items[ $item['id'] ] = eitr_transfer_id( wp_update_nav_menu_item( $id, 0, array(
			'menu-item-title' => $item['texto'], 'menu-item-status' => 'publish',
			'menu-item-position' => $item['orden'], 'menu-item-parent-id' => $items[ $item['padre'] ] ?? 0,
			'menu-item-type' => 'custom', 'menu-item-url' => str_starts_with( $url, '/' ) ? home_url( $url ) : $url,
		) ) );
	}
}
set_theme_mod( 'nav_menu_locations', $locations );
update_option( 'eitr_catalog_pdf', $media_map[ $pdf_id ] );
$clips = $manifest['archivo_audiovisual'];
foreach ( $clips as &$clip ) {
	if ( 'local' === $clip['provider'] ) {
		$clip['attachment'] = $media_map[ $clip['attachment'] ];
		$clip['poster'] = $media_map[ $clip['poster'] ];
	}
}
unset( $clip );
update_option( 'eitr_media_archive', $clips, false );
flush_rewrite_rules( false );
echo "Importación completada. Comprueba las páginas, los menús, los medios y Catálogo.\n";
