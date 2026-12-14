<?php
/**
 * One-time setup when the theme is activated:
 *  - creates Home, News and Gallery pages (only if missing)
 *  - sets Home as the homepage and News as the posts page (only if the site
 *    still shows "latest posts" on the front, i.e. it was never configured)
 *  - builds a "Main Menu" and puts it in the top bar (only if empty)
 *
 * Nothing existing is overwritten or deleted.
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create a page if no page with that slug exists.
 *
 * @param string $title    Title.
 * @param string $slug     Slug.
 * @param string $template Page template file.
 * @param string $content  Content.
 * @return int Page ID.
 */
function reach_ensure_page( $title, $slug, $template = '', $content = '' ) {
	$existing = get_page_by_path( $slug );
	if ( $existing ) {
		if ( $template && ! get_page_template_slug( $existing->ID ) ) {
			update_post_meta( $existing->ID, '_wp_page_template', $template );
		}
		return $existing->ID;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
		)
	);
	if ( $id && $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return (int) $id;
}

/**
 * Runs on theme switch.
 */
function reach_on_activate() {
	$home    = reach_ensure_page( 'Home', 'home' );
	$news    = reach_ensure_page( 'News', 'news' );
	$gallery = reach_ensure_page(
		'Gallery',
		'gallery',
		'template-gallery.php',
		'<!-- wp:paragraph --><p>Photos from games, tournaments and practices, shared by our REACH families and coaches.</p><!-- /wp:paragraph -->'
	);

	if ( 'posts' === get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
		update_option( 'page_for_posts', $news );
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		$menu_id = wp_create_nav_menu( 'Main Menu' );
		if ( is_wp_error( $menu_id ) ) {
			$existing = wp_get_nav_menu_object( 'Main Menu' );
			$menu_id  = $existing ? $existing->term_id : 0;
		} else {
			$base  = home_url( '/' );
			$items = array(
				array( 'About', $base . '#about' ),
				array( 'Programs', $base . '#programs' ),
				array( 'Teams', $base . '#teams' ),
				array( 'Coaching', $base . '#coaching' ),
				array( 'News', 'page:' . $news ),
				array( 'Gallery', 'page:' . $gallery ),
				array( 'Contact', $base . '#contact' ),
				array( 'Register Now', $base . '#contact', 'nav-cta' ),
			);
			foreach ( $items as $pos => $item ) {
				$args = array(
					'menu-item-title'    => $item[0],
					'menu-item-status'   => 'publish',
					'menu-item-position' => $pos + 1,
					'menu-item-classes'  => isset( $item[2] ) ? $item[2] : '',
				);
				if ( 0 === strpos( $item[1], 'page:' ) ) {
					$args['menu-item-type']      = 'post_type';
					$args['menu-item-object']    = 'page';
					$args['menu-item-object-id'] = (int) substr( $item[1], 5 );
				} else {
					$args['menu-item-type'] = 'custom';
					$args['menu-item-url']  = $item[1];
				}
				wp_update_nav_menu_item( $menu_id, 0, $args );
			}
		}
		if ( $menu_id ) {
			$locations['primary'] = $menu_id;
			if ( empty( $locations['footer'] ) ) {
				$locations['footer'] = $menu_id;
			}
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	update_option( 'reach_show_welcome', 1 );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'reach_on_activate' );
