<?php
// Ejecutar por CLI con el entorno local y el tema ya preparados.
if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

$runtime = realpath( $argv[1] ?? '' );
if ( ! $runtime || ! is_file( $runtime . '/wordpress/wp-load.php' ) || ! is_dir( $runtime . '/wordpress/wp-content/themes/eitr-b' ) ) {
	fwrite( STDERR, "Indica la carpeta del entorno local con WordPress y el tema EITR.\n" );
	exit( 1 );
}

$home        = 'http://127.0.0.1:8087';
$config_file = $runtime . '/wp-config.php';
$private     = $runtime . '/privado';
if ( ! is_dir( $private ) && ! mkdir( $private, 0700 ) ) {
	throw new RuntimeException( 'No se pudo crear el directorio privado.' );
}

if ( ! is_file( $config_file ) ) {
	$settings = array(
		'DB_NAME'                 => 'eitr_local',
		'DB_USER'                 => '',
		'DB_PASSWORD'             => '',
		'DB_HOST'                 => 'localhost',
		'DB_CHARSET'              => 'utf8mb4',
		'DB_COLLATE'              => '',
		'DB_PATH'                 => $private . '/eitr.sqlite',
		'WP_HOME'                 => $home,
		'WP_SITEURL'              => $home,
		'WP_ENVIRONMENT_TYPE'     => 'local',
		'WP_DEBUG'                => true,
		'WP_DEBUG_DISPLAY'        => false,
		'WP_DEBUG_LOG'            => $runtime . '/wordpress-errors.log',
		'WP_HTTP_BLOCK_EXTERNAL'  => true,
		'AUTOMATIC_UPDATER_DISABLED' => true,
		'DISALLOW_FILE_EDIT'      => true,
	);
	foreach ( array( 'AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY', 'AUTH_SALT', 'SECURE_AUTH_SALT', 'LOGGED_IN_SALT', 'NONCE_SALT' ) as $key ) {
		$settings[ $key ] = bin2hex( random_bytes( 32 ) );
	}
	$config = "<?php\n";
	foreach ( $settings as $key => $value ) {
		$config .= "define( '$key', " . var_export( $value, true ) . " );\n";
	}
	$config .= "\n\$table_prefix = 'wp_';\nrequire_once ABSPATH . 'wp-settings.php';\n";
	if ( false === file_put_contents( $config_file, $config, LOCK_EX ) ) {
		throw new RuntimeException( 'No se pudo guardar la configuración local.' );
	}
}

define( 'WP_INSTALLING', true );
require $runtime . '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

if ( ! is_blog_installed() ) {
	$credentials = $private . '/acceso-admin.txt';
	$admin       = 'eitr-admin';
	$password    = wp_generate_password( 25, true, false );
	if ( false === file_put_contents( $credentials, "Usuario: $admin\nContraseña: $password\nPanel: $home/wp-admin/\n", LOCK_EX ) ) {
		throw new RuntimeException( 'No se pudo guardar el acceso local.' );
	}
	wp_install( 'EITR · El mundo es tu aula', $admin, 'eitr-admin@example.invalid', false, '', $password, 'es_ES' );
}

switch_theme( 'eitr-b' );
require_once get_theme_file_path( 'functions.php' );

require_once __DIR__ . '/bloques.php';

$adults = get_page_by_path( 'adultos' );
if ( ! $adults ) {
	$media_source = __DIR__ . '/contenido/adultos-portada.webp';
	$temp_image   = wp_tempnam( 'adultos-portada.webp' );
	if ( ! $temp_image || ! copy( $media_source, $temp_image ) ) {
		throw new RuntimeException( 'No se pudo preparar la imagen de Adultos.' );
	}
	$image_id = media_handle_sideload( array( 'name' => 'adultos-portada.webp', 'tmp_name' => $temp_image ), 0, 'Portada de Adultos' );
	if ( is_wp_error( $image_id ) ) {
		wp_delete_file( $temp_image );
		throw new RuntimeException( $image_id->get_error_message() );
	}
	update_post_meta( $image_id, '_wp_attachment_image_alt', 'Junto al agua frente a la ciudad' );
	$image_url   = wp_get_attachment_url( $image_id );
	$image_class = 'wp-block-cover__image-background wp-image-' . (int) $image_id;
	$intro       = 'Programas de inmersión lingüística en el extranjero para adultos que desean mejorar sus competencias en idiomas, descubrir nuevas culturas y vivir experiencias internacionales. Combinamos formación de calidad, práctica real del idioma y experiencias culturales adaptadas a diferentes edades, objetivos y necesidades profesionales o personales.';
	$hero_copy   = eitr_seed_group( 'eitr-hero-copy', eitr_seed_paragraph( 'Idiomas para adultos · 18+', 'eitr-kicker' ) . eitr_seed_heading( 'Aprende a<br>tu <em>ritmo.</em>', 1 ) . eitr_seed_paragraph( esc_html( $intro ), 'eitr-intro-copy' ) );
	$hero        = eitr_seed_block( 'cover', array( 'url' => $image_url, 'id' => $image_id, 'dimRatio' => 50, 'className' => 'eitr-adult-hero' ),
		'<div class="wp-block-cover eitr-adult-hero"><img class="' . esc_attr( $image_class ) . '" alt="" src="' . esc_url( $image_url ) . '" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span><div class="wp-block-cover__inner-container">' . $hero_copy . '</div></div>' );

	$languages = array( 'Inglés' => 'adultos-ingles', 'Francés' => 'adultos-frances', 'Italiano' => 'adultos-italiano', 'Alemán' => 'aleman', 'Otros idiomas' => 'adultos-otros-idiomas' );
	$lang_html = '';
	foreach ( $languages as $label => $slug ) {
		$lang_html .= eitr_seed_paragraph( eitr_seed_link( 'https://eitr.es/aprende-idiomas-en-el-extranjero/adultos-idiomas/' . $slug, esc_html( $label ), true ) );
	}
	$cta        = '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( eitr_b_prototype_url( 'contacto' ) ) . '">Solicitar un plan a medida →</a></div>';
	$button     = eitr_seed_block( 'buttons', array(), '<div class="wp-block-buttons">' . eitr_seed_block( 'button', array(), $cta ) . '</div>' );
	$courses    = eitr_seed_group( 'eitr-section', eitr_seed_heading( 'Cursos en el extranjero para adultos' ) . eitr_seed_paragraph( 'Cuéntanos qué idioma quieres, durante cuánto tiempo y te diseñaremos tu plan.' ) . $button . eitr_seed_group( 'eitr-language-list', $lang_html ), 'cursos-adultos' );

	$practices_base = 'https://eitr.es/programa-practicas-en-el-extranjero-2';
	$practices      = array(
		array( 'Basic Hospitality (Hoteles)', $practices_base . '/basic-hospitality-course', '' ),
		array( 'Beca Erasmus+', eitr_b_prototype_url( 'centros', 'erasmus' ), 'Gestionamos movilidades a medida para centros, con prácticas en empresas, alojamiento, coordinación y apoyo durante la estancia.' ),
		array( 'Prácticas remuneradas en Australia', $practices_base . '/practicas-remuneradas-en-australia', '' ),
		array( 'Prácticas remuneradas en EE. UU.', $practices_base . '/practicas-remuneradas-en-eeuu', '' ),
		array( 'Summer Work Experience', $practices_base . '/summer-work-experience', '' ),
		array( 'Otros sectores profesionales', $practices_base . '/otros-sectores-profesionales', '' ),
		array( 'Profesor en China', $practices_base . '/profesor-en-china', '' ),
	);
	$practice_html = '';
	foreach ( $practices as [ $label, $url, $description ] ) {
		$row = '<strong>' . esc_html( $label ) . '</strong>' . ( '' === $description ? '' : '<br>' . esc_html( $description ) );
		$practice_html .= eitr_seed_paragraph( eitr_seed_link( $url, $row, str_starts_with( $url, $practices_base ) ) );
	}
	$practice_intro = eitr_seed_group( 'eitr-practice-intro', eitr_seed_paragraph( 'Experiencia profesional', 'eitr-kicker' ) . eitr_seed_heading( 'Prácticas en el extranjero' ) . eitr_seed_paragraph( 'Explora las opciones para trabajar en otro idioma.' ) . eitr_seed_paragraph( eitr_seed_link( $practices_base, 'Ver el programa de prácticas ↗', true ) ) );
	$practice_list  = eitr_seed_group( 'eitr-section eitr-practice-section', $practice_intro . eitr_seed_group( 'eitr-practice-list', $practice_html ), 'practicas' );
	$training       = eitr_seed_group( 'eitr-training-link', eitr_seed_paragraph( eitr_seed_link( eitr_b_prototype_url( 'formacion' ), 'Ver cursos para profesionales y empresas →' ) ) );
	$content        = eitr_seed_group( 'eitr-adult-content', $hero . $courses . $practice_list . $training );

	$page_id = wp_insert_post( wp_slash( array( 'post_title' => 'Adultos', 'post_name' => 'adultos', 'post_status' => 'publish', 'post_type' => 'page', 'post_content' => $content ) ), true );
	if ( is_wp_error( $page_id ) ) {
		throw new RuntimeException( $page_id->get_error_message() );
	}
	wp_update_post( array( 'ID' => $image_id, 'post_parent' => $page_id ) );
} else {
	$page_id = $adults->ID;
}

if ( ! get_option( 'page_on_front' ) ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_id );
}

$nav_locations = get_theme_mod( 'nav_menu_locations', array() );
$menu_items    = array(
	'principal' => array( 'Inicio' => '', 'Adultos' => null, 'Formación' => 'formacion', 'Experiencias' => 'experiencias', 'Sobre EITR' => 'sobre', 'Contacto' => 'contacto' ),
	'pie'       => array( 'Adultos' => null, 'Formación' => 'formacion', 'Colegios y academias' => 'centros', 'Galería' => 'galeria', 'Contacto' => 'contacto' ),
);
foreach ( $menu_items as $location => $links ) {
	if ( ! empty( $nav_locations[ $location ] ) ) {
		continue;
	}
	$name = 'EITR ' . $location;
	$menu = wp_get_nav_menu_object( $name );
	$id   = $menu ? $menu->term_id : wp_create_nav_menu( $name );
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( $id->get_error_message() );
	}
	$existing_items = array_column( wp_get_nav_menu_items( $id ) ?: array(), 'title' );
	foreach ( $links as $label => $slug ) {
		if ( in_array( $label, $existing_items, true ) ) {
			continue;
		}
		$item = array( 'menu-item-title' => $label, 'menu-item-status' => 'publish' );
		$item += null === $slug
			? array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $page_id )
			: array( 'menu-item-type' => 'custom', 'menu-item-url' => eitr_b_prototype_url( $slug ) );
		$result = wp_update_nav_menu_item( $id, 0, $item );
		if ( is_wp_error( $result ) ) {
			throw new RuntimeException( $result->get_error_message() );
		}
	}
	$nav_locations[ $location ] = $id;
}
set_theme_mod( 'nav_menu_locations', $nav_locations );
echo 'Página: ' . get_permalink( $page_id ) . "\nEditor: " . admin_url( 'post.php?post=' . $page_id . '&action=edit' ) . "\n";
