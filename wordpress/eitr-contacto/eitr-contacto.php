<?php
/**
 * Plugin Name: EITR · Protección de contacto
 * Description: Revisa en el servidor el campo señuelo del formulario de EITR.
 * Version: 1.0.0
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'wpcf7_spam', function ( bool $spam, $submission ): bool {
	$form_id = (int) get_option( 'eitr_contact_form_id' );
	if ( $spam || ! $form_id || $form_id !== (int) $submission->get_contact_form()->id() ) {
		return $spam;
	}
	return '' !== $submission->get_posted_data( 'eitr-website' );
}, 10, 2 );
