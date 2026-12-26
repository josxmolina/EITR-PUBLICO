<?php
if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

$runtime = realpath( $argv[1] ?? '' );
if ( ! $runtime || ! is_file( $runtime . '/wp-config.php' ) || ! is_file( $runtime . '/wordpress/wp-load.php' ) ) {
	fwrite( STDERR, "Indica la carpeta del WordPress local de EITR.\n" );
	exit( 1 );
}

require $runtime . '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once __DIR__ . '/bloques.php';

if ( 'local' !== wp_get_environment_type() || 'eitr-b' !== get_stylesheet() || ! get_page_by_path( 'destinos' ) ) {
	throw new RuntimeException( 'Se necesita WordPress local con el tema EITR y Destinos publicado.' );
}

$source = dirname( __DIR__ );
if ( false === get_option( 'eitr_media_archive', false ) ) {
	$js    = file_get_contents( $source . '/recursos/archivo.js' );
	$clips = json_decode( explode( ' = ', $js, 2 )[1], true, 512, JSON_THROW_ON_ERROR );
	$featured = array(
		3 => array( 'dublin-verano-2023', 'Una estancia de verano en Irlanda.' ),
		6 => array( 'viaje-en-familia', 'Recuerdos del programa familiar de 2022.' ),
		7 => array( 'futbol-en-inglaterra', 'En las gradas durante una estancia en Inglaterra.' ),
	);
	$archive = array();
	foreach ( $clips as $clip ) {
		$reference = $clip['src'];
		$video     = array_intersect_key( $clip, array_flip( array( 'title', 'category', 'voice' ) ) );
		if ( preg_match( '~^medios/([367])\.mp4$~D', $reference, $match ) ) {
			$id = (int) $match[1];
			[ $name, $note ] = $featured[ $id ];
			$video += array(
				'provider' => 'local', 'attachment' => eitr_seed_attach( $name, $source . '/recursos/' . $reference, '' ),
				'poster' => eitr_seed_media( 'video-poster-' . $id, '' ), 'note' => $note,
			);
		} elseif ( preg_match( '~^https://eitr\.es/wp-content/uploads/[^?#]+\.mp4$~D', $reference ) ) {
			$video += array( 'provider' => 'eitr', 'url' => $reference );
		} elseif ( preg_match( '/^[A-Za-z0-9_-]{11}$/D', $reference ) ) {
			$video += array( 'provider' => 'youtube', 'url' => 'https://www.youtube.com/watch?v=' . $reference, 'video_id' => $reference );
		} else {
			throw new RuntimeException( 'Referencia audiovisual desconocida: ' . $reference );
		}
		$archive[] = $video;
	}
	update_option( 'eitr_media_archive', $archive, false );
}

$photos = array(
	array( 'album-canterbury', 'canterbury', 'El grupo en Canterbury' ),
	array( 'album-cork', 'cork', 'Verano en Cork' ),
	array( 'album-hammersmith', 'londres', 'Encuentro en Hammersmith' ),
	array( 'album-excursion', '', 'Excursión con el grupo' ),
	array( 'album-bristol', 'bristol', 'Visita a una academia en Bristol' ),
	array( 'album-cork-salida', 'cork', 'Una salida en Cork' ),
	array( 'album-londres', 'londres', 'Visita a un hotel en Londres' ),
	array( 'album-clase', '', 'Sesión de clase' ),
	array( 'album-grupo', '', 'Viaje de grupo' ),
	array( 'album-diplomas', '', 'Entrega de diplomas en clase' ),
	array( 'album-deportes', '', 'Partido en el campo de deportes' ),
	array( 'album-kent', 'kent', 'Actividades deportivas en Kent' ),
	array( 'album-parque', '', 'El grupo de EITR en el parque' ),
	array( 'album-china', '', 'Viaje a China' ),
	array( 'album-equipo', '', 'Trabajo en grupo' ),
);

$gallery = eitr_seed_page( 'galeria', 'Álbum de viajes', static function () use ( $photos ) {
	$images = '';
	foreach ( $photos as [ $slug, $destination, $caption ] ) {
		$id    = eitr_seed_media( $slug, $caption );
		$class = 'eitr-album-photo' . ( $destination ? ' eitr-photo-' . $destination : '' );
		$attributes = array( 'id' => $id, 'sizeSlug' => 'large', 'linkDestination' => 'media', 'className' => $class );
		$image = '<img src="' . esc_url( wp_get_attachment_image_url( $id, 'large' ) ) . '" alt="' . esc_attr( $caption ) . '" class="wp-image-' . $id . '"/>';
		$figure = '<figure class="wp-block-image size-large ' . esc_attr( $class ) . '">' . eitr_seed_link( wp_get_attachment_url( $id ), $image )
			. '<figcaption class="wp-element-caption">' . esc_html( $caption ) . '</figcaption></figure>';
		$images .= eitr_seed_block( 'image', $attributes, $figure );
	}
	return eitr_seed_intro( 'Experiencias reales', 'Álbum de <em>viajes.</em>' )
		. eitr_seed_section( 'Viajes de EITR', eitr_seed_group( 'eitr-album', $images ), '', 'galeria' );
} );

$experiences = eitr_seed_page( 'experiencias', 'Experiencias', static function () use ( $gallery ) {
	$photo = eitr_seed_image( eitr_seed_media( 'album-canterbury', 'El grupo en Canterbury' ), 'eitr-program-photo eitr-media-secondary' );
	$invite = eitr_seed_paragraph( 'Fotografías', 'eitr-kicker' ) . eitr_seed_heading( 'Recuerdos del viaje' ) . eitr_seed_button( get_permalink( $gallery ), 'Explorar la galería' );
	return eitr_seed_intro( 'Vídeos y testimonios', 'Experiencias <em>reales.</em>' )
		. eitr_seed_section( 'Vídeos de viajes', eitr_seed_block( 'shortcode', array(), "\n[eitr_archivo vista=\"destacados\"]\n" ) . eitr_seed_block( 'shortcode', array(), "\n[eitr_archivo]\n" ), '', 'experiencias' )
		. eitr_seed_section( 'En primera persona', eitr_seed_block( 'shortcode', array(), "\n[eitr_archivo vista=\"testimonios\"]\n" ), 'Testimonios', 'testimonios' )
		. eitr_seed_group( 'eitr-section eitr-program-grid eitr-program-grid-two eitr-program-feature', $photo . eitr_seed_group( 'eitr-program-feature-copy', $invite ) );
} );

$book_source = $source . '/propuestas/B-experiencial/catalogo';
$book_pdf    = $book_source . '/folleto.pdf';
$book_html   = $book_source . '/visor.html';
// Los ocho fotogramas de este visor se han comparado con las páginas renderizadas del PDF.
$verified_pdf = 'fdcc685be824cc80de1895742f6dd750c39c0f611ebea77f25b5449fecf0da7e';
$verified_html = 'b31b31ad64c4ae327aa509415e0b849c351e4d3e13b7b0a0ae2ffe972c7ed0ec';
if ( false === get_option( 'eitr_catalog_pdf', false ) ) {
	$final = __DIR__ . '/contenido/Catalogo_EITR_revisado_final_v3.pdf';
	update_option( 'eitr_catalog_pdf', eitr_seed_attach( pathinfo( $final, PATHINFO_FILENAME ), $final, '' ) );
}

if ( is_file( $book_pdf ) && is_file( $book_html ) && $verified_pdf === hash_file( 'sha256', $book_pdf ) && $verified_html === hash_file( 'sha256', $book_html ) ) {
	$directory = get_theme_file_path( 'assets/catalogo' );
	if ( ! wp_mkdir_p( $directory ) ) {
		throw new RuntimeException( 'No se pudo preparar el visor del catálogo.' );
	}
	$html = file_get_contents( $book_html );
	$html = str_replace( array( '<script src="archivos.js"></script>', "document.getElementById('downloadBtn').href=catalogoB.pdf;" ), '', $html );
	$html = str_replace( '</header>', '<a id="returnBtn" href="../">Volver al catálogo</a></header>', $html );
	$html = str_replace( array( 'id="prev"', 'id="next"', 'id="counter"', 'id="nav"' ), array( 'id="prev" aria-label="Página anterior"', 'id="next" aria-label="Página siguiente"', 'id="counter" aria-live="polite"', 'id="nav" aria-label="Páginas del catálogo"' ), $html );
	$html = str_replace( "[...nav.children].forEach((b,i)=>b.classList.toggle('active',i===current))", "[...nav.children].forEach((b,i)=>{b.classList.toggle('active',i===current);b.setAttribute('aria-current',i===current?'page':'false')})", $html );
	if ( false === file_put_contents( $directory . '/visor.html', $html, LOCK_EX ) || false === file_put_contents( $directory . '/folleto.sha256', $verified_pdf, LOCK_EX ) ) {
		throw new RuntimeException( 'No se pudo instalar el visor verificado.' );
	}
}

$catalog = eitr_seed_page( 'catalogo', 'Catálogo', static function () {
	$photo = eitr_seed_image( eitr_seed_media( 'catalogo-portada', '' ), 'eitr-program-photo eitr-catalog-book eitr-media-secondary' );
	$copy  = eitr_seed_paragraph( 'EITR', 'eitr-kicker' ) . eitr_seed_heading( 'Programas internacionales' )
		. eitr_seed_paragraph( 'Consulta el folleto o descárgalo para leerlo sin conexión.' ) . eitr_seed_block( 'shortcode', array(), "\n[eitr_catalogo]\n" );
	return eitr_seed_intro( 'European Institute for Teaching and Research', 'Catálogo <em>digital.</em>' )
		. eitr_seed_group( 'eitr-section eitr-program-grid eitr-program-grid-two eitr-program-feature', $photo . eitr_seed_group( 'eitr-program-feature-copy', $copy ) );
} );
eitr_seed_page( 'visor', 'Visor del catálogo', static fn() => eitr_seed_block( 'shortcode', array(), "\n[eitr_catalogo]\n" ), $catalog );

$routes = array( 'experiencias' => get_permalink( $experiences ), 'galeria' => get_permalink( $gallery ), 'catalogo' => get_permalink( $catalog ) );
function eitr_seed_media_url( string $href, array $routes ): string {
	foreach ( $routes as $slug => $url ) {
		$old = eitr_b_prototype_url( $slug );
		if ( $href === $old || str_starts_with( $href, $old . '#' ) ) {
			return $url . substr( $href, strlen( $old ) );
		}
	}
	return '';
}

foreach ( get_pages( array( 'post_status' => 'publish' ) ) as $page ) {
	$links = new WP_HTML_Tag_Processor( $page->post_content );
	while ( $links->next_tag( 'A' ) ) {
		$href = $links->get_attribute( 'href' );
		$url = is_string( $href ) ? eitr_seed_media_url( $href, $routes ) : '';
		if ( '' !== $url ) {
			$links->set_attribute( 'href', esc_url_raw( $url ) );
		}
	}
	$updated = $links->get_updated_html();
	if ( $updated !== $page->post_content ) {
		$result = wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $updated ) ), true );
		if ( is_wp_error( $result ) ) {
			throw new RuntimeException( $result->get_error_message() );
		}
	}
}
foreach ( array_unique( get_nav_menu_locations() ) as $menu_id ) {
	foreach ( wp_get_nav_menu_items( $menu_id ) ?: array() as $item ) {
		$url = 'custom' === $item->type ? eitr_seed_media_url( $item->url, $routes ) : '';
		if ( '' !== $url ) {
			update_post_meta( $item->ID, '_menu_item_url', esc_url_raw( $url ) );
		}
	}
}
