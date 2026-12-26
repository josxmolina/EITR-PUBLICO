<?php
defined( 'ABSPATH' ) || exit;

function eitr_b_catalog_pdf_id(): int {
	$id   = (int) get_option( 'eitr_catalog_pdf', 0 );
	$file = get_attached_file( $id );
	return 'application/pdf' === get_post_mime_type( $id ) && $file && is_file( $file ) && is_readable( $file ) ? $id : 0;
}

function eitr_b_catalog_has_viewer( int $id ): bool {
	$directory = get_theme_file_path( 'assets/catalogo' );
	if ( ! $id || ! is_file( $directory . '/visor.html' ) || ! is_file( $directory . '/folleto.sha256' ) ) {
		return false;
	}
	$file = get_attached_file( $id );
	return $file && is_readable( $file ) && hash_file( 'sha256', $file ) === trim( file_get_contents( $directory . '/folleto.sha256' ) );
}

function eitr_b_catalog_actions(): string {
	$id = eitr_b_catalog_pdf_id();
	if ( ! $id ) {
		return '<p>La próxima edición del folleto está pendiente de incorporar.</p>';
	}
	$pdf    = wp_get_attachment_url( $id );
	$name   = wp_basename( get_attached_file( $id ) );
	$viewer = get_page_by_path( 'catalogo/visor' );
	$open   = $viewer && 'publish' === $viewer->post_status && eitr_b_catalog_has_viewer( $id ) ? get_permalink( $viewer ) : $pdf;
	return '<div class="eitr-catalog-actions"><a class="eitr-media-button" href="' . esc_url( $open ) . '">Consultar catálogo</a>'
		. '<a href="' . esc_url( $pdf ) . '" download="' . esc_attr( $name ) . '">Descargar PDF</a>'
		. '<a href="' . esc_url( $pdf ) . '">Abrir PDF</a></div>';
}
add_shortcode( 'eitr_catalogo', 'eitr_b_catalog_actions' );

function eitr_b_catalog_viewer_request(): void {
	if ( ! is_page() || 'catalogo/visor' !== get_page_uri( get_queried_object_id() ) ) {
		return;
	}
	$id = eitr_b_catalog_pdf_id();
	if ( ! eitr_b_catalog_has_viewer( $id ) ) {
		wp_safe_redirect( $id ? wp_get_attachment_url( $id ) : home_url( '/catalogo/' ) );
		exit;
	}
	// Solo se sirve el visor de confianza instalado con el tema.
	$viewer = new WP_HTML_Tag_Processor( file_get_contents( get_theme_file_path( 'assets/catalogo/visor.html' ) ) );
	while ( $viewer->next_tag( 'A' ) ) {
		if ( 'downloadBtn' === $viewer->get_attribute( 'id' ) ) {
			$viewer->set_attribute( 'href', esc_url_raw( wp_get_attachment_url( $id ) ) );
		} elseif ( 'returnBtn' === $viewer->get_attribute( 'id' ) ) {
			$viewer->set_attribute( 'href', esc_url_raw( home_url( '/catalogo/' ) ) );
		}
	}
	nocache_headers();
	header( 'Content-Type: text/html; charset=UTF-8' );
	echo $viewer->get_updated_html();
	exit;
}
add_action( 'template_redirect', 'eitr_b_catalog_viewer_request' );

add_action( 'admin_init', static function (): void {
	register_setting( 'eitr_catalogo', 'eitr_catalog_pdf', array(
		'type' => 'integer',
		'sanitize_callback' => static function ( $value ): int {
			$id = filter_var( $value, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 0 ) ) );
			$file = $id ? get_attached_file( $id ) : false;
			if ( false === $id || ( $id && ( 'application/pdf' !== get_post_mime_type( $id ) || ! $file || ! is_file( $file ) || ! is_readable( $file ) ) ) ) {
				add_settings_error( 'eitr_catalog_pdf', 'eitr_catalog_invalid', 'Selecciona un PDF de la biblioteca de medios.' );
				return eitr_b_catalog_pdf_id();
			}
			return $id;
		},
	) );
} );

function eitr_b_catalog_settings(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$documents = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'post_mime_type' => 'application/pdf', 'posts_per_page' => -1 ) );
	$current   = eitr_b_catalog_pdf_id();
	?>
	<div class="wrap">
		<h1>Catálogo EITR</h1>
		<p>Sube el folleto a Medios y selecciona aquí el PDF que debe usar el catálogo.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'eitr_catalogo' ); ?>
			<label for="eitr_catalog_pdf">Folleto vigente</label>
			<select id="eitr_catalog_pdf" name="eitr_catalog_pdf">
				<option value="0">Sin folleto</option>
				<?php foreach ( $documents as $document ) : ?>
					<option value="<?php echo esc_attr( $document->ID ); ?>" <?php selected( $current, $document->ID ); ?>><?php echo esc_html( $document->post_title ); ?></option>
				<?php endforeach; ?>
			</select>
			<p><?php echo eitr_b_catalog_has_viewer( $current ) ? 'El visor HTML corresponde al PDF seleccionado.' : 'Consultar catálogo abrirá el PDF seleccionado hasta que se incorpore un visor de su edición.'; ?></p>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
add_action( 'admin_menu', static function (): void {
	add_options_page( 'Catálogo EITR', 'Catálogo EITR', 'manage_options', 'eitr-catalogo', 'eitr_b_catalog_settings' );
} );
