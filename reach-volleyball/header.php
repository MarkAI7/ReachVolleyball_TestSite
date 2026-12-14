<?php
/**
 * Site header.
 *
 * @package reach
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#top"><?php esc_html_e( 'Skip to content', 'reach' ); ?></a>

<header class="site-header">
	<div class="container nav">
		<?php if ( has_custom_logo() ) : ?>
			<div class="brand brand--logo"><?php the_custom_logo(); ?></div>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand" rel="home">REACH<small><?php esc_html_e( 'Volleyball Club', 'reach' ); ?></small></a>
		<?php endif; ?>
		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Main menu', 'reach' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_id'        => 'nav-links',
					'menu_class'     => 'nav-links',
					'depth'          => 2,
					'fallback_cb'    => 'reach_menu_fallback',
				)
			);
			?>
		</nav>
		<button class="nav-toggle" aria-label="<?php esc_attr_e( 'Toggle navigation', 'reach' ); ?>" aria-expanded="false" aria-controls="nav-links">☰</button>
	</div>
</header>

<main id="top">
