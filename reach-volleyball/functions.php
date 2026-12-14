<?php
/**
 * REACH Volleyball theme bootstrap.
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'REACH_VERSION', '1.4.0' );
define( 'REACH_DIR', get_template_directory() );
define( 'REACH_URI', get_template_directory_uri() );

require REACH_DIR . '/inc/helpers.php';
require REACH_DIR . '/inc/customizer.php';
require REACH_DIR . '/inc/rolodex.php';
require REACH_DIR . '/inc/gallery.php';
require REACH_DIR . '/inc/people.php';
require REACH_DIR . '/inc/link-field.php';
require REACH_DIR . '/inc/programs.php';
require REACH_DIR . '/inc/faq.php';
require REACH_DIR . '/inc/chatbot.php';
require REACH_DIR . '/inc/contact.php';
require REACH_DIR . '/inc/setup.php';
require REACH_DIR . '/inc/admin-guide.php';

/**
 * Theme supports and menu locations.
 */
function reach_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );

	add_image_size( 'reach-card', 900, 640, true );
	add_image_size( 'reach-gallery', 800, 0, false );

	register_nav_menus(
		array(
			'primary' => __( 'Main Menu (top of every page)', 'reach' ),
			'footer'  => __( 'Footer Menu (bottom of every page)', 'reach' ),
		)
	);
}
add_action( 'after_setup_theme', 'reach_theme_setup' );

/**
 * Front-end styles and scripts.
 */
function reach_enqueue_assets() {
	wp_enqueue_style( 'reach-fonts', 'https://fonts.googleapis.com/css2?family=Big+Shoulders:wght@500;700;800&family=Inter:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'reach-base', REACH_URI . '/assets/css/base.css', array( 'reach-fonts' ), REACH_VERSION );
	wp_enqueue_style( 'reach-theme', REACH_URI . '/assets/css/theme.css', array( 'reach-base' ), REACH_VERSION );

	wp_enqueue_script( 'reach-theme', REACH_URI . '/assets/js/theme.js', array(), REACH_VERSION, true );
	wp_localize_script(
		'reach-theme',
		'REACH',
		array(
			'chatEndpoint' => esc_url_raw( rest_url( 'reach/v1/chat' ) ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'reach_enqueue_assets' );

/**
 * Fallback for the main menu if none is assigned yet.
 */
function reach_menu_fallback() {
	$home = home_url( '/' );
	echo '<ul id="nav-links" class="nav-links">';
	foreach ( array( 'about' => 'About', 'programs' => 'Programs', 'teams' => 'Teams', 'coaching' => 'Coaching', 'news' => 'News' ) as $id => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $home . '#' . $id ), esc_html( $label ) );
	}
	$gallery = reach_get_gallery_page_url();
	if ( $gallery ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $gallery ), esc_html__( 'Gallery', 'reach' ) );
	}
	printf( '<li class="nav-cta"><a href="%s">%s</a></li>', esc_url( $home . '#contact' ), esc_html__( 'Register Now', 'reach' ) );
	echo '</ul>';
}

/**
 * Shorter, cleaner excerpts.
 */
add_filter(
	'excerpt_length',
	function () {
		return 32;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '&hellip;';
	}
);
