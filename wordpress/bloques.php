<?php
function eitr_seed_block( string $name, array $attributes, string $html ): string {
	return get_comment_delimited_block_content( 'core/' . $name, $attributes, $html ) . "\n\n";
}

function eitr_seed_group( string $class, string $html, string $anchor = '' ): string {
	$attrs = array( 'className' => $class );
	if ( '' !== $anchor ) {
		$attrs['anchor'] = $anchor;
	}
	$id = '' === $anchor ? '' : ' id="' . esc_attr( $anchor ) . '"';
	return eitr_seed_block( 'group', $attrs, '<div' . $id . ' class="wp-block-group ' . esc_attr( $class ) . '">' . $html . '</div>' );
}

function eitr_seed_paragraph( string $html, string $class = '' ): string {
	$attributes = '' === $class ? array() : array( 'className' => $class );
	return eitr_seed_block( 'paragraph', $attributes, '<p' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . $html . '</p>' );
}

function eitr_seed_link( string $url, string $html, bool $external = false ): string {
	$attributes = $external ? ' target="_blank" rel="noreferrer noopener"' : '';
	return '<a href="' . esc_url( $url ) . '"' . $attributes . '>' . $html . '</a>';
}

function eitr_seed_heading( string $html, int $level = 2 ): string {
	return eitr_seed_block( 'heading', 2 === $level ? array() : array( 'level' => $level ), "<h$level class=\"wp-block-heading\">$html</h$level>" );
}

function eitr_seed_button( string $url, string $label ): string {
	$link = '<a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
	return eitr_seed_block( 'buttons', array(), '<div class="wp-block-buttons">' . eitr_seed_block( 'button', array(), '<div class="wp-block-button">' . $link . '</div>' ) . '</div>' );
}

function eitr_seed_media( string $slug, string $alt ): int {
	return eitr_seed_attach( $slug, __DIR__ . '/contenido/' . $slug . '.webp', $alt );
}

function eitr_seed_attach( string $slug, string $source, string $alt ): int {
	$existing = get_page_by_path( $slug, OBJECT, 'attachment' );
	if ( $existing ) {
		return $existing->ID;
	}
	$name = $slug . '.' . pathinfo( $source, PATHINFO_EXTENSION );
	$temp = wp_tempnam( $name );
	if ( ! $temp ) {
		throw new RuntimeException( 'No se pudo reservar un archivo para ' . $slug );
	}
	if ( ! copy( $source, $temp ) ) {
		wp_delete_file( $temp );
		throw new RuntimeException( 'No se pudo preparar la imagen ' . $slug );
	}
	$id = media_handle_sideload( array( 'name' => $name, 'tmp_name' => $temp ), 0, $slug );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $temp );
		throw new RuntimeException( $id->get_error_message() );
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $id;
}

function eitr_seed_details( string $label, string $html, bool $open = false ): string {
	return eitr_seed_block( 'details', $open ? array( 'showContent' => true ) : array(), '<details class="wp-block-details"' . ( $open ? ' open' : '' ) . '><summary>' . esc_html( $label ) . '</summary>' . $html . '</details>' );
}

function eitr_seed_image( int $id, string $class ): string {
	$attributes = array( 'id' => $id, 'sizeSlug' => 'full', 'linkDestination' => 'none', 'className' => $class );
	$alt        = get_post_meta( $id, '_wp_attachment_image_alt', true );
	$html       = '<figure class="wp-block-image size-full ' . esc_attr( $class ) . '"><img src="' . esc_url( wp_get_attachment_url( $id ) ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/></figure>';
	return eitr_seed_block( 'image', $attributes, $html );
}

function eitr_seed_cover( int $id, string $class, string $content ): string {
	$url        = wp_get_attachment_url( $id );
	$attributes = array( 'url' => $url, 'id' => $id, 'dimRatio' => 50, 'className' => $class );
	$image      = '<img class="wp-block-cover__image-background wp-image-' . $id . '" alt="" src="' . esc_url( $url ) . '" data-object-fit="cover"/>';
	$overlay    = '<span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span>';
	return eitr_seed_block( 'cover', $attributes, '<div class="wp-block-cover ' . esc_attr( $class ) . '">' . $image . $overlay . '<div class="wp-block-cover__inner-container">' . $content . '</div></div>' );
}

function eitr_seed_fichas(): array {
	$source = file_get_contents( dirname( __DIR__ ) . '/recursos/contenido.js' );
	if ( ! $source || ! preg_match( '/\Aconst fichas = (.+?)\Rconst convenios = /s', $source, $match ) ) {
		throw new RuntimeException( 'No se pudo leer el índice de fichas de la propuesta B.' );
	}
	return json_decode( $match[1], true, 512, JSON_THROW_ON_ERROR );
}

function eitr_seed_ficha( int $id, string $label = '', string $description = '' ): array {
	static $fichas;
	$fichas ??= eitr_seed_fichas();
	[ $name, $url ] = $fichas[ $id ] ?? array( '', '' );
	if ( ! $name || ! filter_var( $url, FILTER_VALIDATE_URL ) || 'https' !== wp_parse_url( $url, PHP_URL_SCHEME ) ) {
		throw new RuntimeException( 'Ficha no válida en la propuesta B: ' . $id );
	}
	return array( $label ?: $name, $description, $url );
}

function eitr_seed_rows( array $rows ): string {
	$html = '';
	foreach ( $rows as [ $label, $description, $url ] ) {
		$text  = '<strong>' . esc_html( $label ) . '</strong>' . ( '' === $description ? '' : '<br>' . esc_html( $description ) );
		$host  = wp_parse_url( $url, PHP_URL_HOST );
		$html .= eitr_seed_paragraph( eitr_seed_link( $url, $text, $host && $host !== wp_parse_url( home_url(), PHP_URL_HOST ) ) );
	}
	return eitr_seed_group( 'eitr-practice-list', $html );
}

function eitr_seed_section( string $title, string $body, string $kicker = '', string $anchor = '' ): string {
	$label = '' === $kicker ? '' : eitr_seed_paragraph( esc_html( $kicker ), 'eitr-kicker' );
	return eitr_seed_group( 'eitr-section', $label . eitr_seed_heading( esc_html( $title ) ) . $body, $anchor );
}

function eitr_seed_steps( array $steps ): string {
	$html = '';
	foreach ( $steps as [ $title, $description ] ) {
		$html .= eitr_seed_group( 'eitr-program-step', eitr_seed_heading( esc_html( $title ), 3 ) . eitr_seed_paragraph( esc_html( $description ) ) );
	}
	return eitr_seed_group( 'eitr-program-grid eitr-program-grid-three', $html );
}

function eitr_seed_intro( string $kicker, string $title, string $description = '', string $cta = '', int $photo = 0 ): string {
	$text  = eitr_seed_paragraph( esc_html( $kicker ), 'eitr-kicker' ) . eitr_seed_heading( wp_kses( $title, array( 'em' => array() ) ), 1 );
	$text .= ( '' === $description ? '' : eitr_seed_paragraph( esc_html( $description ) ) ) . $cta;
	$copy  = eitr_seed_group( 'eitr-wrap eitr-program-intro-copy', $text );
	return $photo ? eitr_seed_cover( $photo, 'eitr-program-intro eitr-program-cover', $copy ) : eitr_seed_group( 'eitr-program-intro', $copy );
}

function eitr_seed_page( string $slug, string $title, callable $content, ?WP_Post $parent = null ): WP_Post {
	$path = $parent ? get_page_uri( $parent ) . '/' . $slug : $slug;
	$page = get_page_by_path( $path );
	if ( ! $page ) {
		$id = wp_insert_post( wp_slash( array(
			'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title,
			'post_parent' => $parent ? $parent->ID : 0,
			'post_content' => eitr_seed_group( 'eitr-program-page', $content() ),
		) ), true );
		if ( is_wp_error( $id ) ) {
			throw new RuntimeException( $id->get_error_message() );
		}
		$page = get_post( $id );
	}
	if ( 'publish' !== $page->post_status ) {
		throw new RuntimeException( "La página $path existe pero no está publicada." );
	}
	echo $title . ': ' . get_permalink( $page ) . ' (ID ' . $page->ID . ")\n";
	return $page;
}
