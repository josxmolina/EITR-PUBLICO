<?php
function eitr_seed_about(): string {
	$history = eitr_seed_steps( array(
		array( 'Los orígenes en 2004', 'EITR surgió en Cannes, Francia, en 2004 por iniciativa de Ana F-Crehuet, a partir de sus estudios, su investigación y su experiencia en formación y educación internacional. El propósito era conectar la formación con oportunidades internacionales, como las estancias de idiomas y las prácticas en empresas.' ),
		array( 'Su fundadora', 'Ana Fernández-Crehuet Serrano impulsó EITR a partir de su experiencia internacional en turismo y dirección hotelera.' ),
		array( 'El proyecto hoy', 'Desde Málaga, el equipo combina formación presencial y online con programas internacionales. El Proyecto Málaga recoge su colaboración con entidades sociales.' ),
	) );
	$people = array(
		array( 'Ana Fernández-Crehuet Serrano', 'Directora general y socia fundadora', 'Turismo y dirección hotelera. Su trayectoria profesional incluye Málaga, Bristol, Cannes y Bruselas.', 'equipo-ana', 'Se diplomó en Empresas y Actividades Turísticas y cursó un máster en dirección hotelera en Les Roches. Trabajó como informadora turística en el Ayuntamiento de Málaga y en hoteles de España, Reino Unido, Francia y Bélgica. También se formó en comercialización turística, pedagogía, prevención de riesgos laborales, calidad y medio ambiente. Habla inglés y francés.' ),
		array( 'Dalia Cortés', 'Operaciones internacionales', 'Se incorporó en 2016 tras trabajar en hoteles de Francia, Bélgica e Italia. Habla cinco idiomas.', 'equipo-dalia', 'Se diplomó en Empresas y Actividades Turísticas. Entre 2003 y 2016 trabajó en recepción y otros departamentos de hoteles de cinco estrellas en Francia, Bélgica e Italia. En 2016 se incorporó a EITR para gestionar operaciones internacionales. Habla español, inglés, francés, italiano y árabe.' ),
		array( 'Javier G. Villalobos', 'Auditoría internacional y calidad', 'Desde 2013 trabaja en el área técnica y tecnológica y acompaña a grupos en el extranjero.', 'equipo-javier', 'Es licenciado en Física por la Universidad de Granada y técnico superior en prevención de riesgos laborales por la Universidad de Málaga. Trabajó en AT4 Wireless entre 2003 y 2013. Ese año se incorporó al área técnica y tecnológica de EITR, donde también acompaña a grupos en viajes al extranjero.' ),
	);
	$staff = '';
	foreach ( $people as [ $name, $role, $summary, $photo, $bio ] ) {
		$copy = eitr_seed_heading( esc_html( $name ), 3 ) . eitr_seed_paragraph( esc_html( $role ), 'eitr-team-role' ) . eitr_seed_paragraph( esc_html( $summary ) );
		$staff .= eitr_seed_group( 'eitr-program-step eitr-team-member', eitr_seed_image( eitr_seed_media( $photo, $name ), 'eitr-program-photo' ) . $copy . eitr_seed_details( 'Saber más', eitr_seed_paragraph( esc_html( $bio ) ) ) );
	}
	$team = eitr_seed_group( 'eitr-program-grid eitr-program-grid-three', $staff ) . eitr_seed_details( 'Docencia, asesoramiento y presidencia honorífica',
		eitr_seed_paragraph( 'Amanda Pérez-Estrada y Denny Berndt se encargan de la enseñanza de inglés y alemán, respectivamente. Pedro Nicolás Hernández participa en formación de empresas y coaching ejecutivo.' )
		. eitr_seed_paragraph( 'Joaquín F-Crehuet Serrano figura como abogado del equipo. El catedrático Joaquín F-Crehuet Navajas ocupa la presidencia honorífica.' ) );

	$source = file_get_contents( dirname( __DIR__, 2 ) . '/recursos/contenido.js' );
	if ( ! $source || ! preg_match( '/^const convenios = ([^\r\n]+)\r?$/m', $source, $match ) ) {
		throw new RuntimeException( 'No se pudieron leer los colaboradores de la propuesta B.' );
	}
	$partners = '';
	$labels   = array( 'Entidades con convenio', 'Colaboración social', 'Colaboradores internacionales' );
	foreach ( json_decode( $match[1], true, 512, JSON_THROW_ON_ERROR ) as $index => $group ) {
		$items = '';
		foreach ( array_unique( $group ) as $label ) {
			$items .= eitr_seed_block( 'list-item', array(), '<li>' . esc_html( $label ) . '</li>' );
		}
		$partners .= eitr_seed_details( $labels[ $index ], eitr_seed_block( 'list', array(), '<ul class="wp-block-list">' . $items . '</ul>' ), 2 === $index );
	}

	$values = eitr_seed_paragraph( 'La formación se adapta a la edad y la situación de cada persona. Como agencia y centro de formación, EITR conoce los destinos de primera mano y ofrece preparación previa a las prácticas.' )
		. eitr_seed_paragraph( 'La confianza empieza con una conversación sobre tus objetivos. El asesoramiento continúa durante la estancia y al volver. Puntualidad, seguridad, capacidad de respuesta, responsabilidad y lealtad forman parte del compromiso que el equipo asocia a la excelencia educativa.' );
	return eitr_seed_intro( 'European Institute for Teaching and Research', 'Sobre EITR', 'EITR nació en Cannes en 2004 por iniciativa de Ana F-Crehuet. Desde Málaga acompañamos a quienes quieren aprender idiomas dentro y fuera del aula.', eitr_seed_button( '#equipo', 'Conocer al equipo' ), eitr_seed_media( 'equipo-portada', 'Sesión de trabajo en EITR' ) )
		. eitr_seed_section( 'De Cannes a Málaga', $history )
		. eitr_seed_section( 'El equipo', $team, 'Las personas detrás de EITR', 'equipo' )
		. eitr_seed_section( 'Aprender durante toda la vida', $values, 'Cómo trabajamos', 'valores' )
		. eitr_seed_section( 'Viajes del equipo', eitr_seed_rows( array( array( 'Ver el álbum completo', '', eitr_b_prototype_url( 'galeria' ) ) ) ), 'Álbum de EITR', 'album' )
		. eitr_seed_section( 'Convenios y colaboradores', $partners, 'La red de EITR', 'convenios' );
}
