<?php
if ( PHP_SAPI !== 'cli' ) {
	exit( 1 );
}

$runtime = realpath( $argv[1] ?? '' );
if ( ! $runtime || ! is_file( $runtime . '/wordpress/wp-load.php' ) ) {
	throw new RuntimeException( 'Indica la carpeta del WordPress local de EITR.' );
}
require $runtime . '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once __DIR__ . '/bloques.php';

$catalog = get_page_by_path( 'catalogo' );
$front   = get_post( (int) get_option( 'page_on_front' ) );
if ( 'local' !== wp_get_environment_type() || ! $catalog || ! $front ) {
	throw new RuntimeException( 'Se necesita el WordPress local con Inicio y Catálogo.' );
}

$source = __DIR__ . '/contenido/Catalogo_EITR_revisado_final_v3.pdf';
if ( ! is_readable( $source ) || '%PDF-' !== file_get_contents( $source, false, null, 0, 5 ) ) {
	throw new RuntimeException( 'Falta el PDF final válido.' );
}
$id   = eitr_seed_attach( pathinfo( $source, PATHINFO_FILENAME ), $source, '' );
$file = get_attached_file( $id );
if ( 'application/pdf' !== get_post_mime_type( $id ) || ! $file || hash_file( 'sha256', $file ) !== hash_file( 'sha256', $source ) ) {
	throw new RuntimeException( 'El PDF de Medios no coincide con el adjunto final.' );
}

foreach ( array( $front, $catalog ) as $page ) {
	$content = str_replace(
		array( 'Borrador del catálogo de programas internacionales de EITR.', 'EITR · Borrador' ),
		array( 'Consulta el catálogo de programas internacionales de EITR.', 'EITR' ),
		$page->post_content
	);
	if ( $content !== $page->post_content ) {
		$updated = wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $content ) ), true );
		if ( is_wp_error( $updated ) ) {
			throw new RuntimeException( $updated->get_error_message() );
		}
	}
}
update_option( 'eitr_catalog_pdf', $id );
echo wp_get_attachment_url( $id ) . "\n";
