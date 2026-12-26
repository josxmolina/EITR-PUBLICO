<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="eitr-skip" href="#contenido">Saltar al contenido</a>
<header class="eitr-header">
	<div class="eitr-wrap eitr-header-inner">
		<a class="eitr-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( get_theme_file_uri( is_front_page() ? 'assets/logo-claro.png' : 'assets/logo.png' ) ); ?>" alt="EITR · Inicio" width="183" height="96">
		</a>
		<button class="eitr-menu-toggle" type="button" aria-expanded="false" aria-controls="menu-eitr" hidden>Menú</button>
		<nav id="menu-eitr" class="eitr-navigation" aria-label="Menú principal">
			<?php wp_nav_menu( array( 'theme_location' => 'principal', 'container' => false, 'fallback_cb' => false, 'depth' => 2 ) ); ?>
		</nav>
		<?php wp_nav_menu( array( 'theme_location' => 'catalogo', 'container' => false, 'menu_class' => 'eitr-catalog-menu', 'fallback_cb' => false, 'depth' => 1 ) ); ?>
	</div>
</header>
