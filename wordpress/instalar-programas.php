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
$front  = get_page_by_path( 'inicio' );
if ( ! $adults || ! $front || 'eitr-b' !== get_stylesheet() || ! get_option( 'permalink_structure' ) ) {
	throw new RuntimeException( 'Se necesitan Inicio, Adultos y los enlaces permanentes del WordPress local.' );
}

function eitr_seed_contact( string $origin = '' ): string {
	$url = eitr_b_prototype_url( 'contacto' );
	return '' === $origin ? $url : add_query_arg( 'desde', $origin, $url );
}

function eitr_seed_help( string $origin = '' ): string {
	return eitr_seed_group( 'eitr-section eitr-program-actions', eitr_seed_heading( '¿Te ayudamos a elegir?', 2 ) . eitr_seed_button( eitr_seed_contact( $origin ), 'Pedir información' ) );
}

$slugs = array(
	'programas' => 'Programas', 'jovenes' => 'Jóvenes', 'formacion' => 'Formación', 'cursos-sanitarios' => 'Cursos sanitarios',
	'familias' => 'Familias', 'colegios-y-academias' => 'Colegios y academias', 'estancias-en-malaga' => 'Estancias en Málaga, España',
);
$url = array();
foreach ( $slugs as $slug => $title ) {
	$page         = get_page_by_path( $slug );
	$url[ $slug ] = $page ? get_permalink( $page ) : home_url( user_trailingslashit( '/' . $slug, 'page' ) );
}
$url['adultos'] = get_permalink( $adults );

$content = array(
	'programas' => static function () use ( $url ) {
		$adult_photo = get_page_by_path( 'portada-de-adultos', OBJECT, 'attachment' );
		$cards = array(
			array( 'jovenes', 'Jóvenes', 'Verano y curso académico', eitr_seed_media( 'jovenes-excursion', 'Excursión con un grupo de estudiantes' ) ),
			array( 'adultos', 'Adultos', 'Idiomas y prácticas', $adult_photo ? $adult_photo->ID : eitr_seed_media( 'adultos-portada', 'Junto al agua frente a la ciudad' ) ),
			array( 'formacion', 'Formación', 'Academia, universidad y empresas', eitr_seed_media( 'formacion-aula', 'Estudiantes en el aula' ) ),
		);
		$html = '';
		foreach ( $cards as [ $slug, $title, $description, $photo ] ) {
			$copy  = eitr_seed_heading( eitr_seed_link( $url[ $slug ], esc_html( $title ) ), 2 ) . eitr_seed_paragraph( esc_html( $description ) );
			$html .= eitr_seed_cover( $photo, 'eitr-program-card', eitr_seed_group( 'eitr-program-card-copy', $copy ) );
		}
		return eitr_seed_intro( 'Idiomas, estudios y prácticas', 'Elige tu <em>programa.</em>' )
			. eitr_seed_group( 'eitr-section eitr-program-grid eitr-program-grid-three', $html )
			. eitr_seed_section( 'Viajar juntos', eitr_seed_rows( array(
				array( 'Familias', 'Aprender un idioma con tus hijos', $url['familias'] ),
				array( 'Colegios y academias', 'Estancias para grupos escolares', $url['colegios-y-academias'] ),
			) ), 'En compañía' )
			. eitr_seed_section( 'Más formas de aprender', eitr_seed_rows( array(
				eitr_seed_ficha( 11, 'Au Pair', 'Idioma y convivencia en el extranjero' ),
				array( 'Prácticas internacionales', 'Hostelería y otros sectores', $url['adultos'] . '#practicas' ),
				eitr_seed_ficha( 14, 'Alojamiento', 'Estancias sin curso de idiomas' ),
			) ), 'Otras opciones' ) . eitr_seed_help();
	},
	'jovenes' => static function () {
		$summer = eitr_seed_heading( 'Verano', 3 ) . eitr_seed_heading( 'En grupo desde Málaga con monitores', 4 ) . eitr_seed_rows( array(
			eitr_seed_ficha( 22, 'Inmersión en un colegio inglés', 'Inglaterra' ),
			array( 'Campamento internacional', 'Inglaterra · Ver vídeo en YouTube', 'https://www.youtube.com/watch?v=P0RCURWGzDk' ),
		) ) . eitr_seed_heading( 'Salidas individuales con tutor en destino', 4 ) . eitr_seed_rows( array(
			eitr_seed_ficha( 37, 'Inmersión en familia', 'Irlanda. Puedes combinar la estancia en familia con un campamento opcional con jóvenes locales. Según el programa, las actividades pueden incluir surf, tenis, baloncesto, multiactividad, equitación o robótica.' ),
			array( 'Dublín multicultural', 'Irlanda', eitr_b_prototype_url( 'dublin' ) ),
		) );
		$academic = eitr_seed_heading( 'Durante el curso', 3 ) . eitr_seed_heading( 'Trimestre o año académico', 4 ) . eitr_seed_rows( array(
			eitr_seed_ficha( 41, 'Irlanda', 'Consultar el programa académico' ),
			eitr_seed_ficha( 113, 'Inglaterra', 'Consultar el programa académico' ),
		) ) . eitr_seed_heading( 'Mini-stays desde una semana', 4 ) . eitr_seed_rows( array(
			eitr_seed_ficha( 43, 'Para colegios', 'Inglaterra' ),
			eitr_seed_ficha( 42, 'Individuales', 'Inglaterra' ),
		) );
		$others = array_map( 'eitr_seed_ficha', array( 24, 73, 116, 121, 36, 125 ) );
		$others[0][2] = add_query_arg( 'ciudad', 'brighton', eitr_b_prototype_url( 'destino' ) );
		$others[1][2] = add_query_arg( 'ciudad', 'vancouver', eitr_b_prototype_url( 'destino' ) );
		$others[2][2] = add_query_arg( 'ciudad', 'paris', eitr_b_prototype_url( 'destino' ) );
		$others[4][2] = add_query_arg( 'ciudad', 'nueva-york', eitr_b_prototype_url( 'destino' ) );
		$seasons = eitr_seed_group( 'eitr-program-grid eitr-program-grid-two', eitr_seed_group( 'eitr-program-step', $summer ) . eitr_seed_group( 'eitr-program-step', $academic ) );
		return eitr_seed_intro( 'Idiomas en el extranjero · 11–17 años', 'Jóvenes', 'Aprende idiomas en clase, en las actividades y de excursión. La convivencia con otros jóvenes te ayuda a practicar cada día.', eitr_seed_button( '#oferta', 'Ver programas' ), eitr_seed_media( 'jovenes-excursion', 'Excursión con un grupo de estudiantes' ) )
			. eitr_seed_section( '¿Dónde, cuándo y cómo quieres aprender?', $seasons . eitr_seed_heading( 'Otros programas', 3 ) . eitr_seed_rows( $others ), 'Explora tus opciones', 'oferta' )
			. eitr_seed_section( 'Clases, deporte y excursiones', eitr_seed_rows( array(
				array( 'Ver el álbum completo', '', eitr_b_prototype_url( 'galeria' ) ),
				array( 'Ver testimonios', '', eitr_b_prototype_url( 'experiencias', 'testimonios' ) ),
			) ), '', 'album' ) . eitr_seed_help( 'jovenes' );
	},
	'formacion' => static function () use ( $url ) {
		$healthcare = eitr_seed_paragraph( 'Médicos y enfermeros', 'eitr-kicker' ) . eitr_seed_heading( 'Inglés, francés y alemán' )
			. eitr_seed_paragraph( 'Cursos para médicos y enfermeros. Según el colectivo, hay cursos gratuitos o precios especiales.' )
			. eitr_seed_button( $url['cursos-sanitarios'], 'Consultar cursos sanitarios' );
		return eitr_seed_intro( 'De la academia a la empresa', 'Formación <em>continua.</em>' )
			. eitr_seed_group( 'eitr-section eitr-program-grid eitr-program-grid-two eitr-program-feature', eitr_seed_image( eitr_seed_media( 'formacion-aula', 'Estudiantes en el aula' ), 'eitr-program-photo' ) . eitr_seed_group( 'eitr-program-feature-copy', $healthcare ) )
			. eitr_seed_section( 'Inglés profesional y cursos para empresas', eitr_seed_rows( array(
				eitr_seed_ficha( 12, 'Academia online', 'Clases de inglés y preparación de exámenes de Cambridge.' ),
				eitr_seed_ficha( 15, 'Formación bonificada', 'Consulta los requisitos para saber si tu empresa puede acceder a la bonificación.' ),
			) ), 'Idiomas para el trabajo' ) . eitr_seed_help();
	},
	'cursos-sanitarios' => static function () use ( $url ) {
		return eitr_seed_intro( 'Médicos y enfermeros', 'Cursos <em>sanitarios</em>', 'Los médicos pueden acceder a cursos gratuitos o a precios especiales gracias al Colegio Andaluz de Colegios de Médicos. Los enfermeros disfrutan de precios especiales.' )
			. eitr_seed_group( 'eitr-section eitr-program-actions', eitr_seed_paragraph( eitr_seed_link( $url['formacion'], 'Volver a Formación' ) ) . eitr_seed_button( eitr_seed_contact(), 'Contacto' ) );
	},
	'familias' => static function () {
		$contact  = eitr_seed_contact( 'familias' );
		$residence = eitr_seed_image( eitr_seed_media( 'familias-residencia', 'Fachadas de casas familiares' ), 'eitr-program-photo' );
		$trip = eitr_seed_steps( array(
			array( 'Cursos por edad y nivel', 'Niños y adultos aprenden en grupos adaptados a su edad y a su nivel del idioma.' ),
			array( 'Alojamiento', 'Podéis alojaros juntos o elegir alojamiento independiente según vuestras preferencias y la disponibilidad en destino.' ),
			array( 'Tiempo en familia', 'Después de clase, compartid actividades y excursiones para descubrir la zona y practicar el idioma juntos.' ),
		) );
		$faqs = array(
			array( '¿Cómo mantendremos el contacto?', 'EITR mantiene el contacto con los padres antes, durante y después de la estancia. En los viajes de grupo de menores ofrece contacto directo las 24 horas. Acordad con el equipo el canal de comunicación antes de la salida.' ),
			array( '¿Puede viajar toda la familia?', 'Hay opciones familiares de inglés, francés e inglés americano. Consultad las edades y condiciones de cada destino.' ),
			array( '¿Se puede elegir el alojamiento?', 'Depende del programa. La propuesta de Dublín describe tanto residencia en el campus como estancia en familia. Consultad la disponibilidad antes de decidir.' ),
		);
		$questions = '';
		foreach ( $faqs as [ $question, $answer ] ) {
			$questions .= eitr_seed_block( 'details', array(), '<details class="wp-block-details"><summary>' . esc_html( $question ) . '</summary>' . eitr_seed_paragraph( esc_html( $answer ) ) . '</details>' );
		}
		return eitr_seed_intro( 'Viajar y aprender', 'Familias', 'Tus hijos asisten a clase. Tú eliges si también quieres hacer un curso o prefieres explorar el destino a tu aire.', eitr_seed_button( $contact, 'Pedir asesoramiento' ), eitr_seed_media( 'portada-grupo', 'Grupo de EITR en un parque' ) )
			. eitr_seed_section( 'Un viaje en familia', $trip . $residence )
			. eitr_seed_section( 'Destinos para familias', eitr_seed_rows( array(
				eitr_seed_ficha( 38, 'Londres' ), eitr_seed_ficha( 39, 'Brighton' ), eitr_seed_ficha( 156, 'Malta' ),
				array( 'Cambridge · Consultar', '', $contact ), array( 'Irlanda · Consultar', '', $contact ),
				array( 'Consultar otros destinos', '', $contact ),
			) ), 'Explora tus opciones' )
			. eitr_seed_section( 'Preguntas frecuentes', $questions, 'Antes de decidir' ) . eitr_seed_help( 'familias' );
	},
	'colegios-y-academias' => static function () use ( $url ) {
		$contact = eitr_seed_contact( 'centros' );
		$erasmus = eitr_seed_paragraph( 'Diseñamos movilidades a medida con vuestro centro. Organizamos las prácticas y el alojamiento, coordinamos la estancia y ofrecemos apoyo al grupo antes y durante el viaje.' )
			. eitr_seed_rows( array( array( 'Estancias en Málaga, España', 'Para grupos internacionales desde 10 participantes', $url['estancias-en-malaga'] ) ) );
		$week = eitr_seed_steps( array(
			array( 'Para el grupo', 'La estancia corta en academia está dirigida a estudiantes de 13 a 17 años que viajan con sus profesores. Se organiza de domingo a domingo, desde una semana.' ),
			array( 'Clases y actividades', 'El programa describe clases de inglés de 9:00 a 12:30, material de aula, actividades por la tarde y una excursión semanal. Las actividades de noche son opcionales.' ),
			array( 'Viaje y alojamiento', 'La propuesta incluye asesoramiento, organización, traslados al aeropuerto y acompañamiento. El alumnado se aloja en familias seleccionadas con pensión completa.' ),
		) );
		$photos = eitr_seed_image( eitr_seed_media( 'centros-deporte', 'Actividad deportiva de un grupo de estudiantes' ), 'eitr-program-photo' )
			. eitr_seed_image( eitr_seed_media( 'centros-clase', 'Clase de idiomas' ), 'eitr-program-photo' );
		return eitr_seed_intro( 'Inmersión en grupo', 'Colegios y academias', 'Organiza una estancia lingüística con tu alumnado. La oferta para grupos escolares combina clases de idiomas, actividades sociales y convivencia en destino.', eitr_seed_button( $contact, 'Solicitar una propuesta' ), eitr_seed_media( 'centros-diplomas', 'Estudiantes con sus diplomas' ) )
			. eitr_seed_section( 'Erasmus+', $erasmus, 'Movilidad internacional', 'erasmus' )
			. eitr_seed_section( 'Una semana en Inglaterra', $week . eitr_seed_group( 'eitr-program-grid eitr-program-grid-two eitr-program-photos', $photos ) )
			. eitr_seed_section( 'Opciones para el centro', eitr_seed_rows( array(
				eitr_seed_ficha( 43 ), eitr_seed_ficha( 44 ), eitr_seed_ficha( 22 ),
				array( 'Idiomas para adultos', '', $url['adultos'] ),
			) ), 'Explora tus opciones' )
			. eitr_seed_section( 'Prepara la consulta con tu equipo', eitr_seed_paragraph( 'Indicad el número aproximado de participantes, el intervalo de edades, el nivel de idioma y las fechas que barajáis. No hace falta identificar al alumnado.' ) . eitr_seed_button( $contact, 'Solicitar una propuesta' ) );
	},
	'estancias-en-malaga' => static function () use ( $url ) {
		$includes = eitr_seed_steps( array(
			array( 'Viaje y alojamiento', 'Organizamos los traslados desde y hasta el aeropuerto y el alojamiento en familias anfitrionas o residencias, con pensión completa.' ),
			array( 'Cultura y aprendizaje', 'El programa incluye actividades sociales, deportivas y culturales, además de excursiones y visitas profesionales. Las clases de español son opcionales.' ),
			array( 'Acompañamiento', 'Incluimos seguro, asistencia durante la estancia y coordinación local.' ),
		) );
		return eitr_seed_intro( 'Grupos internacionales · Desde 10 participantes', 'Estancias en <em>Málaga, España</em>', 'Estancias dirigidas a grupos internacionales de estudiantes, profesorado e instituciones educativas, desde 10 participantes.' )
			. eitr_seed_section( 'Qué incluye la estancia', $includes )
			. eitr_seed_group( 'eitr-program-tint', eitr_seed_section( 'Programas adaptados a cada grupo', eitr_seed_paragraph( 'Diseñamos cada programa según las edades, los intereses y los objetivos educativos del grupo, así como la duración de la estancia.' ) ) )
			. eitr_seed_section( 'Una experiencia que ya cuenta con trayectoria', eitr_seed_paragraph( 'EITR ya ha organizado estancias en Málaga y recibe grupos internacionales cada año.' ) )
			. eitr_seed_group( 'eitr-section eitr-program-actions', eitr_seed_paragraph( eitr_seed_link( $url['colegios-y-academias'], 'Colegios y academias' ) ) . eitr_seed_button( eitr_seed_contact( 'centros' ), 'Solicitar una propuesta para mi grupo' ) );
	},
);

foreach ( $slugs as $slug => $title ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		$id = wp_insert_post( wp_slash( array(
			'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title,
			'post_content' => eitr_seed_group( 'eitr-program-page', $content[ $slug ]() ),
		) ), true );
		if ( is_wp_error( $id ) ) {
			throw new RuntimeException( $id->get_error_message() );
		}
		$page = get_post( $id );
	}
	if ( 'publish' !== $page->post_status ) {
		throw new RuntimeException( "La página $slug existe pero no está publicada." );
	}
	if ( get_permalink( $page ) !== $url[ $slug ] ) {
		throw new RuntimeException( "El enlace permanente de $slug no coincide con la ruta prevista." );
	}
	echo $title . ': ' . $url[ $slug ] . ' (ID ' . $page->ID . ")\n";
}

$replacements = array(
	eitr_b_prototype_url( 'jovenes' ) => $url['jovenes'],
	eitr_b_prototype_url( 'formacion' ) => $url['formacion'],
	eitr_b_prototype_url( 'centros' ) => $url['colegios-y-academias'],
	eitr_b_prototype_url( 'centros', 'erasmus' ) => $url['colegios-y-academias'] . '#erasmus',
);
foreach ( array( $front, $adults ) as $page ) {
	$links = new WP_HTML_Tag_Processor( $page->post_content );
	while ( $links->next_tag( 'A' ) ) {
		$href = $links->get_attribute( 'href' );
		if ( is_string( $href ) && isset( $replacements[ $href ] ) ) {
			$links->set_attribute( 'href', esc_url_raw( $replacements[ $href ] ) );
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

// Los enlaces personalizados conservan su rótulo, posición y jerarquía editorial.
$replacements[ home_url( '/#programas' ) ] = $url['programas'];
$locations = get_nav_menu_locations();
foreach ( array( 'principal', 'pie' ) as $location ) {
	foreach ( wp_get_nav_menu_items( $locations[ $location ] ?? 0 ) ?: array() as $item ) {
		if ( 'custom' === $item->type && isset( $replacements[ $item->url ] ) ) {
			update_post_meta( $item->ID, '_menu_item_url', esc_url_raw( $replacements[ $item->url ] ) );
		}
	}
}
