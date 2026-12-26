<?php
defined( 'ABSPATH' ) || exit;

function eitr_b_video_link( array $video, bool $poster = false ): string {
	$provider = $video['provider'];
	$target   = 'local' === $provider ? wp_get_attachment_url( $video['attachment'] ) : $video['url'];
	if ( ! $target ) {
		return '';
	}
	$preview = $poster && ! empty( $video['poster'] )
		? wp_get_attachment_image( $video['poster'], 'medium_large', false, array( 'loading' => 'lazy', 'alt' => '', 'sizes' => '(max-width: 700px) 90vw, 30vw' ) ) : '';
	$summary = $poster ? $video['note'] : ( $video['voice'] ?: $video['category'] );
	return '<a class="eitr-video-link" data-video="' . esc_attr( $provider ) . '" data-title="' . esc_attr( $video['title'] ) . '" href="' . esc_url( $target ) . '"'
		. ( 'youtube' === $provider ? ' data-embed="' . esc_attr( $video['video_id'] ) . '"' : '' ) . '>'
		. $preview . '<span><strong>' . esc_html( $video['title'] ) . '</strong><span>' . esc_html( $summary ) . '</span></span></a>';
}

function eitr_b_archive_shortcode( array|string $attributes = array() ): string {
	$archive = get_option( 'eitr_media_archive', array() );
	$mode    = shortcode_atts( array( 'vista' => 'archivo' ), $attributes )['vista'];
	if ( 'destacados' === $mode ) {
		$links = '';
		foreach ( $archive as $video ) {
			if ( 'local' === $video['provider'] ) {
				$links .= eitr_b_video_link( $video, true );
			}
		}
		return '<div class="eitr-media-highlights">' . $links . '</div>';
	}

	$testimonials = 'testimonios' === $mode;
	$filter       = $testimonials ? 'voice' : 'category';
	$groups       = array();
	$links        = '';
	foreach ( $archive as $video ) {
		$group = $video[ $filter ];
		if ( '' === $group ) {
			continue;
		}
		$groups[ $group ] = true;
		$links .= '<li data-media-group="' . esc_attr( $group ) . '">' . eitr_b_video_link( $video ) . '</li>';
	}
	$options = '<option value="">Todos</option>';
	foreach ( array_keys( $groups ) as $group ) {
		$options .= '<option value="' . esc_attr( $group ) . '">' . esc_html( $group ) . '</option>';
	}
	$label   = $testimonials ? 'Filtrar testimonios por colectivo' : 'Filtrar vídeos por categoría';
	$summary = $testimonials ? 'Ver testimonios' : 'Ver todas las experiencias';
	return '<details class="eitr-media-archive"><summary>' . esc_html( $summary ) . '</summary><div class="eitr-media-filter" hidden>'
		. '<label>' . esc_html( $label ) . ' <select>' . $options . '</select></label></div>'
		. '<ul class="eitr-media-list">' . $links . '</ul></details>';
}
add_shortcode( 'eitr_archivo', 'eitr_b_archive_shortcode' );

add_filter( 'render_block_core/image', static function ( string $content, array $block ): string {
	$class = $block['attrs']['className'] ?? '';
	if ( ! str_contains( $class, 'eitr-album-photo' ) && ! str_contains( $class, 'eitr-media-secondary' ) ) {
		return $content;
	}
	$image = new WP_HTML_Tag_Processor( $content );
	if ( $image->next_tag( 'IMG' ) ) {
		$image->set_attribute( 'loading', 'lazy' );
		$image->remove_attribute( 'fetchpriority' );
		if ( str_contains( $class, 'eitr-album-photo' ) ) {
			$image->set_attribute( 'sizes', '(max-width: 700px) 45vw, 29vw' );
		}
	}
	return $image->get_updated_html();
}, 10, 2 );
