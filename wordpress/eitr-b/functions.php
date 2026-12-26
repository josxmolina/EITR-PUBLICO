<?php
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/catalogo.php';
require_once __DIR__ . '/multimedia.php';

function eitr_b_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'style', 'script' ) );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
	register_nav_menus( array(
		'principal' => 'Menú principal',
		'pie'       => 'Menú del pie',
		'catalogo'  => 'Acceso al catálogo en cabecera',
	) );
}
add_action( 'after_setup_theme', 'eitr_b_setup' );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_footer', 'wp_print_speculation_rules' );

function eitr_b_assets(): void {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'eitr-b', get_stylesheet_uri(), array(), $version );
	wp_enqueue_script( 'eitr-b-menu', get_theme_file_uri( 'assets/menu.js' ), array(), $version, true );
	if ( is_front_page() ) {
		wp_enqueue_style( 'eitr-b-portada', get_theme_file_uri( 'assets/portada.css' ), array( 'eitr-b' ), $version );
		wp_enqueue_script( 'eitr-b-portada', get_theme_file_uri( 'assets/portada.js' ), array(), $version, true );
	}
	if ( is_page( array( 'programas', 'jovenes', 'formacion', 'cursos-sanitarios', 'familias', 'colegios-y-academias', 'estancias-en-malaga', 'destinos', 'sobre-eitr', 'contacto', 'experiencias', 'galeria', 'catalogo' ) )
		|| ( is_page() && str_starts_with( get_page_uri( get_queried_object_id() ), 'destinos/' ) ) ) {
		wp_enqueue_style( 'eitr-b-programas', get_theme_file_uri( 'assets/programas.css' ), array( 'eitr-b' ), $version );
	}
	if ( is_page( array( 'experiencias', 'galeria', 'catalogo' ) ) ) {
		wp_enqueue_style( 'eitr-b-multimedia', get_theme_file_uri( 'assets/multimedia.css' ), array( 'eitr-b-programas' ), $version );
	}
	if ( is_page( array( 'experiencias', 'galeria' ) ) ) {
		wp_enqueue_script( 'eitr-b-multimedia', get_theme_file_uri( 'assets/multimedia.js' ), array(), $version, true );
	}
}
add_action( 'wp_enqueue_scripts', 'eitr_b_assets' );
add_filter( 'wpcf7_load_js', static fn( $load ) => $load && is_page( 'contacto' ) );
add_filter( 'wpcf7_load_css', static fn( $load ) => $load && is_page( 'contacto' ) );

function eitr_b_home_images( string $content, array $block ): string {
	$class = $block['attrs']['className'] ?? '';
	if ( ! str_contains( $class, 'eitr-home-' ) ) {
		return $content;
	}
	$image = new WP_HTML_Tag_Processor( $content );
	if ( ! $image->next_tag( 'IMG' ) ) {
		return $content;
	}
	if ( str_contains( $class, 'eitr-home-primary' ) ) {
		$image->set_attribute( 'loading', 'eager' );
		$image->set_attribute( 'fetchpriority', 'high' );
	} else {
		$image->set_attribute( 'loading', 'lazy' );
		$image->remove_attribute( 'fetchpriority' );
	}
	$id   = (int) ( $block['attrs']['id'] ?? 0 );
	$size = wp_get_attachment_image_srcset( $id, 'full' );
	if ( $size ) {
		$image->set_attribute( 'srcset', $size );
		$image->set_attribute( 'sizes', match ( $class ) {
			'eitr-home-city-photo' => '85px',
			'eitr-home-story-photo' => '(max-width: 600px) 28vw, 220px',
			'eitr-home-book' => '(max-width: 600px) 110px, 220px',
			default => '100vw',
		} );
	}
	return $image->get_updated_html();
}
add_filter( 'render_block_core/cover', 'eitr_b_home_images', 10, 2 );
add_filter( 'render_block_core/image', 'eitr_b_home_images', 10, 2 );

function eitr_b_prototype_url( string $page = '', string $fragment = '' ): string {
	$url = home_url( '/prototipo/propuestas/B-experiencial/index.html' );
	if ( '' !== $page ) {
		$url = add_query_arg( 'pagina', $page, $url );
	}
	return $url . ( '' === $fragment ? '' : '#' . rawurlencode( $fragment ) );
}
