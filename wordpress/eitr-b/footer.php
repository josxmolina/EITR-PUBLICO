<?php defined( 'ABSPATH' ) || exit; ?>
<footer class="eitr-footer">
	<div class="eitr-wrap eitr-footer-inner">
		<a class="eitr-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/logo-claro.png' ) ); ?>" alt="EITR" width="183" height="96">
		</a>
		<nav aria-label="Enlaces del pie">
			<?php wp_nav_menu( array( 'theme_location' => 'pie', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
		</nav>
		<div class="eitr-footer-contact">
			<a href="mailto:info@eitr.es">info@eitr.es</a>
			<a href="tel:+34678085195">+34 678 085 195</a>
		</div>
	</div>
</footer>
<?php $whatsapp = add_query_arg( 'text', rawurlencode( 'Hola, me gustaría recibir más información sobre los programas de EITR.' ), 'https://wa.me/34678085195' ); ?>
<a class="eitr-whatsapp" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Consultar por WhatsApp en otra pestaña">
	<svg viewBox="0 0 32 32" width="28" height="28" aria-hidden="true" fill="currentColor"><path fill-rule="evenodd" d="M16 2a14 14 0 0 0-12.1 21L2 30.5l7.7-2A14 14 0 1 0 16 2Zm0 2.5a11.5 11.5 0 1 1-6 21.3l-4.5 1.1 1.2-4.3A11.5 11.5 0 0 1 16 4.5Z"/><path d="M11 9c-.8 0-2.6 1.8-2.6 4 0 3.5 5.2 9.8 11.1 10.1 1.6.1 3.9-1.1 4-3.1.1-.7 0-.9-.5-1.1l-3.3-1.6c-.5-.2-.7-.1-1 .3l-1.4 1.7c-.3.3-.6.3-1 .1a11 11 0 0 1-4.3-4c-.2-.4-.1-.6.2-1l1-1.3c.2-.3.2-.6.1-1L12.1 9.5c-.2-.5-.5-.5-1.1-.5Z"/></svg>
</a>
<?php wp_footer(); ?>
</body>
</html>
