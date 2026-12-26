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

$adults = get_page_by_path( 'adultos' );
if ( ! $adults || 'publish' !== $adults->post_status || 'eitr-b' !== get_stylesheet() ) {
	throw new RuntimeException( 'Se necesita Adultos publicado y el tema EITR activo.' );
}

if ( ! get_option( 'permalink_structure' ) ) {
	update_option( 'permalink_structure', '/%postname%/' );
	flush_rewrite_rules( false );
}

$front = get_page_by_path( 'inicio' );
if ( ! $front ) {
	// La URL final de Adultos usa el enlace permanente al dejar de ser la portada.
	$adults_url = home_url( user_trailingslashit( '/' . get_page_uri( $adults ), 'page' ) );
	$slides     = array(
		array( 'portada-campus', 'Grupo de estudiantes en el campus', 'El mundo es<br>tu <em>aula.</em>' ),
		array( 'portada-grupo', 'Grupo de EITR en un parque', 'Viaja con<br>tu <em>grupo.</em>' ),
		array( 'portada-estudios', 'Estudiantes en un claustro universitario', 'Estudia sin<br><em>fronteras.</em>' ),
	);
	$hero_html = '';
	foreach ( $slides as $index => [ $slug, $alt, $title ] ) {
		$copy = eitr_seed_paragraph( 'Experiencias internacionales', 'eitr-kicker' ) . eitr_seed_heading( $title, 0 === $index ? 1 : 2 );
		$copy .= eitr_seed_paragraph( 'Aprende idiomas, conoce gente y descubre otra forma de vivir el mundo.', 'eitr-home-hero-intro' );
		$copy .= eitr_seed_button( '#programas', 'Explorar programas →' );
		$class     = 'eitr-home-slide' . ( 0 === $index ? ' eitr-home-primary' : '' );
		$hero_html .= eitr_seed_cover( eitr_seed_media( $slug, $alt ), $class, eitr_seed_group( 'eitr-home-hero-copy', $copy ) );
	}
	$hero = eitr_seed_group( 'eitr-home-slider', $hero_html );

	$programs = array(
		array( 'Jóvenes', 'Idiomas y estancias', eitr_b_prototype_url( 'jovenes' ) ),
		array( 'Adultos', 'Cursos en el extranjero', $adults_url ),
		array( 'Formación', 'Academia, universidad y empresas', eitr_b_prototype_url( 'formacion' ) ),
	);
	$program_html = '';
	foreach ( $programs as [ $label, $description, $url ] ) {
		$program_html .= eitr_seed_group( 'eitr-home-program', eitr_seed_heading( eitr_seed_link( $url, esc_html( $label ) ), 3 ) . eitr_seed_paragraph( esc_html( $description ) ) );
	}
	$program_section = eitr_seed_group( 'eitr-home-programs', eitr_seed_group( 'eitr-home-three', $program_html ), 'programas' );

	$cities = array(
		'dublin'    => array( 'Dublín', 'Irlanda' ),
		'brighton'  => array( 'Brighton', 'Inglaterra' ),
		'vancouver' => array( 'Vancouver', 'Canadá' ),
	);
	$city_html = '';
	foreach ( $cities as $slug => [ $label, $country ] ) {
		$url        = add_query_arg( 'ciudad', $slug, eitr_b_prototype_url( 'destino' ) );
		$image      = eitr_seed_image( eitr_seed_media( 'destino-' . $slug, '' ), 'eitr-home-city-photo' );
		$info       = eitr_seed_heading( eitr_seed_link( $url, esc_html( $label ) ), 3 ) . eitr_seed_paragraph( esc_html( $country ) );
		$city_html .= eitr_seed_group( 'eitr-home-city', $image . eitr_seed_group( 'eitr-home-city-info', $info ) );
	}
	$destinations = eitr_seed_group( 'eitr-home-section eitr-home-destinations', eitr_seed_paragraph( 'Inglés para jóvenes', 'eitr-kicker' ) . eitr_seed_heading( 'Destinos de verano' ) . eitr_seed_group( 'eitr-home-three', $city_html ), 'destinos' );

	$book   = eitr_seed_cover( eitr_seed_media( 'catalogo-portada', '' ), 'eitr-home-book', eitr_seed_paragraph( 'Programas<br>internacionales' ) );
	$offer  = eitr_seed_paragraph( 'Catálogo digital', 'eitr-kicker' ) . eitr_seed_heading( 'Todos nuestros programas<br>en un solo lugar' );
	$offer .= eitr_seed_paragraph( 'Consulta el catálogo de programas internacionales de EITR.' ) . eitr_seed_button( eitr_b_prototype_url( 'catalogo' ), 'Consultar catálogo ↗' );
	$catalog = eitr_seed_group( 'eitr-home-catalog', eitr_seed_group( 'eitr-home-section eitr-home-catalog-inner', $book . eitr_seed_group( 'eitr-home-catalog-copy', $offer ) ), 'catalogo' );

	$about  = eitr_seed_paragraph( 'Sobre EITR', 'eitr-kicker' ) . eitr_seed_heading( 'Desde 2008' ) . eitr_seed_paragraph( 'Acompañamos a estudiantes y familias antes, durante y después del viaje.' );
	$about .= eitr_seed_paragraph( eitr_seed_link( eitr_b_prototype_url( 'sobre' ), 'Conoce al equipo →' ) );
	$groups = eitr_seed_paragraph( 'Colegios y academias', 'eitr-kicker' ) . eitr_seed_heading( 'Viajes en grupo' ) . eitr_seed_paragraph( 'Combina clases de idiomas, actividades y convivencia con tu alumnado.' );
	$groups .= eitr_seed_paragraph( eitr_seed_link( eitr_b_prototype_url( 'centros' ), 'Prepara tu estancia →' ) );
	$brief   = eitr_seed_group( 'eitr-home-section eitr-home-brief', eitr_seed_group( 'eitr-home-about', $about ) . eitr_seed_group( 'eitr-home-groups', $groups ), 'nosotros' );
	$partners = eitr_seed_group( 'eitr-home-partners', eitr_seed_paragraph( eitr_seed_link( eitr_b_prototype_url( 'sobre', 'convenios' ), 'Convenios y colaboradores →' ) ) );

	$story_copy = eitr_seed_heading( 'Así vivieron su viaje.' ) . eitr_seed_paragraph( eitr_seed_link( eitr_b_prototype_url( 'experiencias' ), 'Ver experiencias →' ) );
	$story      = eitr_seed_group( 'eitr-home-section eitr-home-story', eitr_seed_image( eitr_seed_media( 'experiencias-cork', 'Verano en Cork con EITR' ), 'eitr-home-story-photo' ) . eitr_seed_group( 'eitr-home-story-copy', $story_copy ) );
	$contact    = eitr_seed_group( 'eitr-home-contact', eitr_seed_group( 'eitr-home-section eitr-home-contact-inner', eitr_seed_heading( '¿Hablamos?' ) . eitr_seed_button( eitr_b_prototype_url( 'contacto' ), 'Solicitar información →' ) ) );
	$content    = eitr_seed_group( 'eitr-home-content', $hero . $program_section . $destinations . $catalog . $brief . $partners . $story . $contact );

	$front_id = wp_insert_post( wp_slash( array( 'post_title' => 'Inicio', 'post_name' => 'inicio', 'post_status' => 'publish', 'post_type' => 'page', 'post_content' => $content ) ), true );
	if ( is_wp_error( $front_id ) ) {
		throw new RuntimeException( $front_id->get_error_message() );
	}
} else {
	$front_id = $front->ID;
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $front_id );

if ( ! get_option( 'eitr_b_portada_menus' ) ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$menus     = array(
		'principal' => array(
			array( 'Inicio', $front_id, '' ),
			array( 'Programas', home_url( '/#programas' ), '' ),
			array( 'Jóvenes', eitr_b_prototype_url( 'jovenes' ), 'Programas' ),
			array( 'Adultos', $adults->ID, 'Programas' ),
			array( 'Formación', eitr_b_prototype_url( 'formacion' ), 'Programas' ),
			array( 'Colegios y academias', eitr_b_prototype_url( 'centros' ), 'Programas' ),
			array( 'Destinos', eitr_b_prototype_url( 'destinos' ), '' ),
			array( 'Experiencias', eitr_b_prototype_url( 'experiencias' ), '' ),
			array( 'Sobre EITR', eitr_b_prototype_url( 'sobre' ), '' ),
			array( 'Contacto', eitr_b_prototype_url( 'contacto' ), '' ),
		),
		'pie'       => array(
			array( 'Inicio', $front_id, '' ),
			array( 'Adultos', $adults->ID, '' ),
			array( 'Formación', eitr_b_prototype_url( 'formacion' ), '' ),
			array( 'Colegios y academias', eitr_b_prototype_url( 'centros' ), '' ),
			array( 'Experiencias', eitr_b_prototype_url( 'experiencias' ), '' ),
			array( 'Galería', eitr_b_prototype_url( 'galeria' ), '' ),
			array( 'Contacto', eitr_b_prototype_url( 'contacto' ), '' ),
		),
		'catalogo'  => array( array( 'Catálogo digital ↗', eitr_b_prototype_url( 'catalogo' ), '' ) ),
	);
	foreach ( $menus as $location => $links ) {
		$name = 'EITR ' . $location;
		$menu = wp_get_nav_menu_object( $locations[ $location ] ?? $name );
		$id   = $menu ? $menu->term_id : wp_create_nav_menu( $name );
		if ( is_wp_error( $id ) ) {
			throw new RuntimeException( $id->get_error_message() );
		}
		$items = array();
		foreach ( wp_get_nav_menu_items( $id ) ?: array() as $item ) {
			$items[ $item->title ] = $item->ID;
		}
		foreach ( $links as $position => [ $label, $destination, $parent ] ) {
			$data = array( 'menu-item-title' => $label, 'menu-item-status' => 'publish', 'menu-item-position' => $position + 1, 'menu-item-parent-id' => $items[ $parent ] ?? 0 );
			$data += is_int( $destination )
				? array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $destination )
				: array( 'menu-item-type' => 'custom', 'menu-item-url' => $destination );
			$item_id = wp_update_nav_menu_item( $id, $items[ $label ] ?? 0, $data );
			if ( is_wp_error( $item_id ) ) {
				throw new RuntimeException( $item_id->get_error_message() );
			}
			$items[ $label ] = $item_id;
		}
		$locations[ $location ] = $id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
	update_option( 'eitr_b_portada_menus', true );
}

echo 'Inicio: ' . get_permalink( $front_id ) . "\nAdultos: " . get_permalink( $adults ) . "\nEditor: " . admin_url( 'post.php?post=' . $front_id . '&action=edit' ) . "\n";
