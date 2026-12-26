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
require_once ABSPATH . 'wp-admin/includes/plugin.php';
require_once __DIR__ . '/bloques.php';
require_once __DIR__ . '/contenido/sobre-eitr.php';

if ( 'local' !== wp_get_environment_type() || 'eitr-b' !== get_stylesheet() || ! get_page_by_path( 'programas' ) ) {
	throw new RuntimeException( 'Se necesita el WordPress local con el tema EITR y Programas publicados.' );
}

function eitr_seed_test_form(): int {
	$plugin = 'contact-form-7/wp-contact-form-7.php';
	if ( ! is_plugin_active( $plugin ) ) {
		$result = activate_plugin( $plugin );
		if ( is_wp_error( $result ) ) {
			throw new RuntimeException( $result->get_error_message() );
		}
	}
	$form_id = (int) get_option( 'eitr_contact_form_id' );
	if ( $form_id && WPCF7_ContactForm::get_instance( $form_id ) ) {
		return $form_id;
	}
	$form = WPCF7_ContactForm::get_template( array( 'title' => 'EITR · Consulta local', 'locale' => 'es_ES' ) );
	$properties = $form->get_properties();
	$properties['form'] = <<<'FORM'
<label for="eitr-correo">Correo electrónico</label>
[email* correo id:eitr-correo autocomplete:email maxlength:254]

<label for="eitr-consulta">Consulta</label>
[textarea* consulta id:eitr-consulta minlength:10 maxlength:1000]

<div hidden aria-hidden="true"><label>Deja este campo en blanco
[text eitr-website tabindex:-1 autocomplete:off]</label></div>

[submit "Enviar prueba"]
FORM;
	$properties['mail'] = array_replace( $properties['mail'], array(
		'recipient' => 'eitr-revision@example.invalid',
		'sender' => 'EITR local <eitr-formulario@example.invalid>',
		'subject' => 'EITR · Consulta de prueba local',
		'body' => "Correo de prueba: [correo]\n\nConsulta:\n[consulta]",
		'additional_headers' => '', 'attachments' => '', 'use_html' => false,
	) );
	$properties['mail_2']['active'] = false;
	$properties['messages'] = array_replace( $properties['messages'], array(
		'mail_sent_ok' => 'La consulta ha llegado al buzón local de pruebas.',
		'mail_sent_ng' => 'No se pudo entregar la consulta de prueba. Puedes contactar con EITR por correo, teléfono o WhatsApp.',
		'validation_error' => 'Revisa los campos indicados e inténtalo de nuevo.',
		'invalid_required' => 'Completa este campo.',
		'invalid_email' => 'Introduce un correo electrónico válido.',
		'invalid_too_short' => 'Escribe al menos 10 caracteres.',
		'invalid_too_long' => 'El texto supera la longitud permitida.',
		'spam' => 'No se pudo enviar la consulta.',
	) );
	$form->set_properties( $properties );
	$form_id = (int) $form->save();
	if ( ! $form_id ) {
		throw new RuntimeException( 'No se pudo guardar el formulario local.' );
	}
	update_option( 'eitr_contact_form_id', $form_id );
	return $form_id;
}

$form_id = eitr_seed_test_form();
$contact = eitr_seed_page( 'contacto', 'Contacto', static function () use ( $form_id ) {
	$whatsapp = add_query_arg( 'text', rawurlencode( 'Hola, me gustaría recibir más información sobre los programas de EITR.' ), 'https://wa.me/34678085195' );
	$direct   = eitr_seed_heading( 'Atención directa' ) . eitr_seed_rows( array(
		array( '+34 678 085 195', '', 'tel:+34678085195' ),
		array( 'info@eitr.es', '', 'mailto:info@eitr.es' ),
		array( 'WhatsApp', '', $whatsapp ),
	) ) . eitr_seed_heading( 'Dirección postal', 3 )
		. eitr_seed_paragraph( 'Alameda de Colón 16, portal 1, planta 2.ª, oficina 3.º A<br>29001 Málaga' )
		. eitr_seed_paragraph( 'EITR indica que actualmente no atiende presencialmente en la oficina. Contacta con el equipo antes de desplazarte.' )
		. eitr_seed_image( eitr_seed_media( 'contacto-londres', 'Encuentro de EITR en Londres' ), 'eitr-program-photo' );
	$form = eitr_seed_heading( 'Tu consulta' ) . eitr_seed_paragraph( 'Formulario de pruebas. Usa datos ficticios. Los envíos llegan a un buzón local, sin entrega a EITR.' )
		. eitr_seed_block( 'shortcode', array(), "\n[contact-form-7 id=\"$form_id\"]\n" );
	return eitr_seed_intro( 'Habla con el equipo', 'Contacto', 'Cuéntanos qué te gustaría aprender y dónde. Para una consulta real, utiliza el teléfono, el correo o WhatsApp.' )
		. eitr_seed_group( 'eitr-section eitr-program-grid eitr-program-grid-two eitr-contact-grid', eitr_seed_group( 'eitr-contact-direct', $direct ) . eitr_seed_group( 'eitr-program-step eitr-contact-form', $form ) );
} );
$contact_url = get_permalink( $contact );
$about       = eitr_seed_page( 'sobre-eitr', 'Sobre EITR', 'eitr_seed_about' );

$places = array(
	'dublin' => array( 'Dublín', 'Irlanda', 'Inglés', 'Dos campus conectados en el centro de Dublín. Combina las clases de inglés con las actividades de la tarde y conoce la ciudad con otros estudiantes.', array( 23, 110, 135 ) ),
	'brighton' => array( 'Brighton', 'Inglaterra', 'Inglés', 'En la costa inglesa puedes elegir entre un curso de verano para jóvenes, un programa en familia o clases para adultos.', array( 24, 39, 126 ) ),
	'vancouver' => array( 'Vancouver', 'Canadá', 'Inglés', 'Descubre las opciones de inglés en Canadá. El programa de verano de Vancouver sitúa las actividades en Kamloops, en la Columbia Británica.', array( 73, 74, 75 ) ),
	'paris' => array( 'París', 'Francia', 'Francés', 'Aprende francés en París con programas para jóvenes, adultos y familias.', array( 116, 140, 157 ) ),
	'nueva-york' => array( 'Nueva York', 'Estados Unidos', 'Inglés', 'Practica inglés americano durante una estancia en Nueva York. Hay opciones para jóvenes y para quienes viajan en familia.', array( 36, 95 ) ),
	'malta' => array( 'Malta', 'Mediterráneo', 'Inglés', 'Estudia inglés en Malta. Descubre los programas para menores, las opciones para adultos y los cursos para familias.', array( 111, 139, 156 ) ),
);
$index_url = home_url( '/destinos/' );
$summer_url = home_url( '/destinos/dublin/verano-en-dublin/' );
$index = eitr_seed_page( 'destinos', 'Destinos', static function () use ( $places, $index_url ) {
	$cards = '';
	foreach ( $places as $slug => [ $name, $country, $language ] ) {
		$copy   = eitr_seed_heading( eitr_seed_link( $index_url . $slug . '/', esc_html( $name ) ) ) . eitr_seed_paragraph( esc_html( $country . ' · ' . $language ) );
		$cards .= eitr_seed_cover( eitr_seed_media( 'destinos-' . $slug, $name ), 'eitr-program-card eitr-destination-card', eitr_seed_group( 'eitr-program-card-copy', $copy ) );
	}
	$other = eitr_seed_rows( array(
		array( 'Inglés', 'Irlanda, Inglaterra, Estados Unidos y Canadá', home_url( '/jovenes/#oferta' ) ),
		eitr_seed_ficha( 66, 'Francés', 'París, Cannes, Niza y Montreal' ),
		eitr_seed_ficha( 68, 'Alemán', 'Berlín, Frankfurt y Múnich' ),
		eitr_seed_ficha( 67, 'Italiano', 'Roma, Milán y Sicilia' ),
	) );
	return eitr_seed_intro( 'Experiencias internacionales', '¿Dónde quieres <em>aprender?</em>', 'Seis destinos destacados para empezar a explorar.')
		. eitr_seed_group( 'eitr-section eitr-program-grid eitr-program-grid-two', $cards ) . eitr_seed_section( 'Explora por idioma', $other, 'Más destinos' );
} );

$place_urls = array();
foreach ( $places as $slug => [ $name, $country, $language, $description, $ids ] ) {
	$dest = eitr_seed_page( $slug, $name, static function () use ( $slug, $name, $country, $language, $description, $ids, $index, $summer_url, $contact_url ) {
		$programs = array_map( 'eitr_seed_ficha', $ids );
		if ( 'dublin' === $slug ) {
			$programs[0][2] = $summer_url;
			$more = eitr_seed_section( 'De 12 a 17 años', eitr_seed_paragraph( 'En residencia universitaria o con una familia irlandesa.' )
				. eitr_seed_button( $summer_url, 'Ver programa' ) . eitr_seed_paragraph( eitr_seed_link( $summer_url . '#videos', 'Ver Dublín en 2023' ) ), 'Verano de 2027' );
		} else {
			$more = eitr_seed_section( 'Conoce los viajes de EITR', eitr_seed_button( eitr_b_prototype_url( 'experiencias' ), 'Ver experiencias' ), 'Experiencias reales' );
		}
		return eitr_seed_intro( $country . ' · ' . $language, $name, '', '', eitr_seed_media( 'destinos-' . $slug, $name ) )
			. eitr_seed_section( $language . ' en ' . $name, eitr_seed_paragraph( esc_html( $description ) ) . eitr_seed_rows( $programs ), 'El destino' )
			. eitr_seed_group( 'eitr-program-tint', $more )
			. eitr_seed_group( 'eitr-section eitr-program-actions', eitr_seed_paragraph( eitr_seed_link( get_permalink( $index ), 'Otros destinos' ) ) . eitr_seed_button( add_query_arg( 'desde', $slug, $contact_url ), 'Contacto' ) );
	}, $index );
	$place_urls[ $slug ] = get_permalink( $dest );
	if ( 'dublin' === $slug ) {
		$dublin = $dest;
	}
}

$summer = eitr_seed_page( 'verano-en-dublin', 'Verano en Dublín', static function () use ( $contact_url, $dublin ) {
	$details = eitr_seed_steps( array(
		array( 'Edad', '12 a 17 años' ),
		array( 'Salidas', 'Domingos de julio y agosto' ),
		array( 'Alojamiento', 'Residencia o familia' ),
	) );
	$stay = eitr_seed_steps( array(
		array( 'Dónde estudiarás', 'Las clases se desarrollan en un campus universitario y en un colegio privado cercano. Dos recintos conectados combinan edificios del siglo XIX con instalaciones modernas en el centro de la capital irlandesa.' ),
		array( 'En la residencia del campus', 'Tendrás habitación individual con armario, escritorio y silla. Compartirás el baño con otras tres personas. Cada cuatro habitaciones disponen de cocina y salón comunes. La limpieza de las habitaciones se realiza dos veces por semana.' ),
		array( 'Con una familia irlandesa', 'La familia te recogerá en el campus el día de llegada. Podrás practicar inglés en casa y conocer las costumbres locales. La habitación puede ser individual o compartida con un estudiante de otra nacionalidad.' ),
	) );
	$clip = eitr_seed_attach( 'dublin-verano-2023', dirname( __DIR__ ) . '/recursos/medios/3.mp4', '' );
	$video_url = wp_get_attachment_url( $clip );
	$poster = wp_get_attachment_url( eitr_seed_media( 'dublin-video-portada', '' ) );
	$video = eitr_seed_block( 'video', array( 'id' => $clip, 'preload' => 'none', 'poster' => $poster ),
		'<figure class="wp-block-video"><video controls poster="' . esc_url( $poster ) . '" preload="none" src="' . esc_url( $video_url ) . '"></video><figcaption class="wp-element-caption">Dublín en 2023</figcaption></figure>' );
	$videos = $video . eitr_seed_paragraph( eitr_seed_link( 'https://eitr.es/wp-content/uploads/2023/10/diseo-sin-ttulo1.mp4', 'Otra mirada al programa', true ) );
	$faq = eitr_seed_details( '¿Qué domingo puedo empezar?', eitr_seed_paragraph( 'La ficha indica domingos de julio y agosto. Consulta con EITR la fecha concreta y la disponibilidad de alojamiento antes de reservar.' ) );
	$other = array( eitr_seed_ficha( 24 ), eitr_seed_ficha( 22 ), eitr_seed_ficha( 73 ) );
	$cta = eitr_seed_button( add_query_arg( 'desde', 'dublin', $contact_url ), 'Consultar disponibilidad' );
	return eitr_seed_intro( 'Irlanda · 2027', 'Verano en Dublín', 'Inglés por las mañanas y actividades por la tarde y por la noche. Una inmersión en el centro de Dublín para jóvenes de 12 a 17 años.', $cta, eitr_seed_media( 'destinos-dublin', 'Panorámica de Dublín' ) )
		. eitr_seed_section( 'Dublín, Irlanda', $details ) . eitr_seed_section( 'La vida en destino', $stay )
		. eitr_seed_section( 'Así se vive en Dublín', $videos, 'Archivo de EITR', 'videos' )
		. eitr_seed_section( 'Preguntas frecuentes', $faq, 'Antes de decidir' )
		. eitr_seed_section( 'Programas relacionados', eitr_seed_rows( $other ), 'Explora tus opciones' )
		. eitr_seed_group( 'eitr-section eitr-program-actions', eitr_seed_paragraph( eitr_seed_link( get_permalink( $dublin ), 'Volver a Dublín' ) ) . $cta );
}, $dublin );

function eitr_seed_new_destination( string $old, array $new, array $place_urls ): string {
	$root = wp_parse_url( eitr_b_prototype_url() );
	$parsed = wp_parse_url( $old );
	if ( ! is_array( $parsed ) || ( $root['path'] ?? '' ) !== ( $parsed['path'] ?? '' )
		|| ( isset( $parsed['host'] ) && ( $root['host'] !== $parsed['host'] || ( $root['port'] ?? null ) !== ( $parsed['port'] ?? null ) ) ) ) {
		return '';
	}
	parse_str( $parsed['query'] ?? '', $query );
	$page = $query['pagina'] ?? '';
	if ( ! is_string( $page ) ) {
		return '';
	}
	$city = $query['ciudad'] ?? '';
	$url = 'destino' === $page && is_string( $city ) ? ( $place_urls[ $city ] ?? '' ) : ( $new[ $page ] ?? '' );
	if ( '' === $url ) {
		return '';
	}
	if ( 'contacto' === $page && is_string( $query['desde'] ?? null ) ) {
		$url = add_query_arg( 'desde', sanitize_key( $query['desde'] ), $url );
	}
	return $url . ( isset( $parsed['fragment'] ) ? '#' . rawurlencode( rawurldecode( $parsed['fragment'] ) ) : '' );
}

$new = array( 'destinos' => get_permalink( $index ), 'sobre' => get_permalink( $about ), 'contacto' => $contact_url, 'dublin' => get_permalink( $summer ) );
$pages = get_pages( array( 'post_status' => 'publish' ) );
foreach ( $pages as $page ) {
	$links = new WP_HTML_Tag_Processor( $page->post_content );
	while ( $links->next_tag( 'A' ) ) {
		$href = $links->get_attribute( 'href' );
		$url = is_string( $href ) ? eitr_seed_new_destination( $href, $new, $place_urls ) : '';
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
		$url = 'custom' === $item->type ? eitr_seed_new_destination( $item->url, $new, $place_urls ) : '';
		if ( '' !== $url ) {
			update_post_meta( $item->ID, '_menu_item_url', esc_url_raw( $url ) );
		}
	}
}
