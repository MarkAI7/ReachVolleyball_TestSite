<?php
/**
 * Coaches and Teams: each one is a simple entry in the dashboard.
 *
 * Dashboard > Coaches : name, coaching role, leadership title, photo, bio, order
 * Dashboard > Teams   : team name, age group, girls/boys, order
 *
 * The homepage Coaching and Teams sections are built from these lists.
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register both content types. Classic editor (show_in_rest false) keeps
 * the screen simple: a name box, a bio box and a few labelled fields.
 */
function reach_register_people_types() {
	register_post_type(
		'reach_coach',
		array(
			'labels'          => array(
				'name'                  => __( 'Coaches', 'reach' ),
				'singular_name'         => __( 'Coach', 'reach' ),
				'add_new'               => __( 'Add Coach', 'reach' ),
				'add_new_item'          => __( 'Add a Coach', 'reach' ),
				'edit_item'             => __( 'Edit Coach', 'reach' ),
				'all_items'             => __( 'Coaches', 'reach' ),
				'featured_image'        => __( 'Coach photo', 'reach' ),
				'set_featured_image'    => __( 'Choose coach photo', 'reach' ),
				'remove_featured_image' => __( 'Remove photo', 'reach' ),
				'not_found'             => __( 'No coaches yet. Click "Add Coach".', 'reach' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false,
			'show_in_menu'    => 'reach-guide',
			'supports'        => array( 'title', 'editor', 'thumbnail' ),
			'capability_type' => 'page',
		)
	);
	register_post_type(
		'reach_team',
		array(
			'labels'          => array(
				'name'          => __( 'Teams', 'reach' ),
				'singular_name' => __( 'Team', 'reach' ),
				'add_new'       => __( 'Add Team', 'reach' ),
				'add_new_item'  => __( 'Add a Team', 'reach' ),
				'edit_item'     => __( 'Edit Team', 'reach' ),
				'all_items'     => __( 'Teams', 'reach' ),
				'not_found'     => __( 'No teams yet. Click "Add Team".', 'reach' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false,
			'show_in_menu'    => 'reach-guide',
			'supports'        => array( 'title' ),
			'capability_type' => 'page',
		)
	);
}
add_action( 'init', 'reach_register_people_types' );

/**
 * Friendlier "title" placeholder.
 *
 * @param string  $text Placeholder.
 * @param WP_Post $post Post.
 * @return string
 */
function reach_people_title_placeholder( $text, $post ) {
	if ( 'reach_coach' === $post->post_type ) {
		return __( 'Coach\'s full name', 'reach' );
	}
	if ( 'reach_team' === $post->post_type ) {
		return __( 'Team name (e.g. Harmony)', 'reach' );
	}
	return $text;
}
add_filter( 'enter_title_here', 'reach_people_title_placeholder', 10, 2 );

/**
 * Hint above the coach bio box.
 *
 * @param WP_Post $post Post.
 */
function reach_coach_bio_hint( $post ) {
	if ( 'reach_coach' === $post->post_type ) {
		echo '<h2 style="padding:16px 0 4px;font-size:15px;">' . esc_html__( 'Bio (the first 3 lines show on the homepage, with a "Read full bio" link for the rest)', 'reach' ) . '</h2>';
	}
}
add_action( 'edit_form_after_title', 'reach_coach_bio_hint' );

/**
 * Keep the bio editor plain and small.
 *
 * @param array  $settings  Editor settings.
 * @param string $editor_id ID.
 * @return array
 */
function reach_coach_editor_settings( $settings, $editor_id ) {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( 'content' === $editor_id && $screen && 'reach_coach' === $screen->post_type ) {
		$settings['media_buttons'] = false;
		$settings['textarea_rows'] = 8;
		$settings['tinymce']       = array( 'toolbar1' => 'bold,italic,link,unlink,undo,redo', 'toolbar2' => '' );
		$settings['quicktags']     = false;
	}
	return $settings;
}
add_filter( 'wp_editor_settings', 'reach_coach_editor_settings', 10, 2 );

/**
 * Field boxes.
 */
function reach_people_meta_boxes() {
	add_meta_box( 'reach_coach_details', __( 'Coach details', 'reach' ), 'reach_coach_box', 'reach_coach', 'normal', 'high' );
	add_meta_box( 'reach_team_details', __( 'Team details', 'reach' ), 'reach_team_box', 'reach_team', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'reach_people_meta_boxes' );

/**
 * Small helper: one labelled field row.
 *
 * @param string $label Label.
 * @param string $field Input HTML.
 * @param string $help  Help text.
 */
function reach_field_row( $label, $field, $help = '' ) {
	echo '<p style="margin:14px 0 4px;"><label style="font-weight:600;font-size:14px;">' . esc_html( $label ) . '</label></p>';
	echo $field; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts below.
	if ( $help ) {
		echo '<p class="description" style="margin-top:4px;">' . esc_html( $help ) . '</p>';
	}
}

/**
 * @param WP_Post $post Post.
 */
function reach_coach_box( $post ) {
	wp_nonce_field( 'reach_people_save', 'reach_people_nonce' );
	$role   = get_post_meta( $post->ID, '_reach_role', true );
	$leader = get_post_meta( $post->ID, '_reach_leader', true );
	$order  = get_post_meta( $post->ID, '_reach_order', true );
	reach_field_row(
		__( 'Coaching role', 'reach' ),
		'<input type="text" class="widefat" name="reach_role" value="' . esc_attr( $role ) . '" placeholder="' . esc_attr__( 'e.g. Head Coach — Team Flow', 'reach' ) . '">',
		__( 'Shows under their name in "Coaching Staff". Leave empty if they are a club leader only and don\'t coach.', 'reach' )
	);
	reach_field_row(
		__( 'Club leadership title (optional)', 'reach' ),
		'<input type="text" class="widefat" name="reach_leader" value="' . esc_attr( $leader ) . '" placeholder="' . esc_attr__( 'e.g. President', 'reach' ) . '">',
		__( 'Fill this in ONLY for club leaders (President, Executive Director…). They will also appear in the "Club Leadership" row.', 'reach' )
	);
	reach_field_row(
		__( 'Position in the list', 'reach' ),
		'<input type="number" min="1" max="99" style="width:90px;" name="reach_order" value="' . esc_attr( $order ? $order : 50 ) . '">',
		__( '1 shows first, 2 second, and so on.', 'reach' )
	);
	echo '<p class="description" style="margin-top:16px;">' . esc_html__( 'Photo: use "Coach photo" on the right. A square head-and-shoulders photo works best. No photo? Their initials are shown instead.', 'reach' ) . '</p>';
}

/**
 * @param WP_Post $post Post.
 */
function reach_team_box( $post ) {
	wp_nonce_field( 'reach_people_save', 'reach_people_nonce' );
	$age   = get_post_meta( $post->ID, '_reach_age', true );
	$div   = get_post_meta( $post->ID, '_reach_division', true );
	$order = get_post_meta( $post->ID, '_reach_order', true );
	$opts  = '';
	for ( $a = 10; $a <= 18; $a++ ) {
		$opts .= sprintf( '<option value="%1$sU" %2$s>%1$sU</option>', $a, selected( $age, $a . 'U', false ) );
	}
	reach_field_row( __( 'Age group', 'reach' ), '<select name="reach_age" style="min-width:120px;">' . $opts . '</select>' );
	reach_field_row(
		__( 'Girls or Boys', 'reach' ),
		sprintf(
			'<label style="margin-right:18px;"><input type="radio" name="reach_division" value="girls" %s> %s</label><label><input type="radio" name="reach_division" value="boys" %s> %s</label>',
			checked( 'boys' !== $div, true, false ),
			esc_html__( 'Girls', 'reach' ),
			checked( 'boys', $div, false ),
			esc_html__( 'Boys', 'reach' )
		)
	);
	reach_field_row(
		__( 'Position in the list', 'reach' ),
		'<input type="number" min="1" max="99" style="width:90px;" name="reach_order" value="' . esc_attr( $order ? $order : 50 ) . '">',
		__( '1 shows first. Tip: to hide a team for now, set it to Draft instead of deleting it.', 'reach' )
	);
}

/**
 * Save fields for both types.
 *
 * @param int $post_id Post.
 */
function reach_people_save( $post_id ) {
	if ( ! isset( $_POST['reach_people_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['reach_people_nonce'] ), 'reach_people_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$fields = array( 'reach_role' => '_reach_role', 'reach_leader' => '_reach_leader', 'reach_age' => '_reach_age', 'reach_division' => '_reach_division' );
	foreach ( $fields as $in => $key ) {
		if ( isset( $_POST[ $in ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $in ] ) ) );
		}
	}
	if ( isset( $_POST['reach_order'] ) ) {
		update_post_meta( $post_id, '_reach_order', max( 1, min( 99, absint( $_POST['reach_order'] ) ) ) );
	}
}
add_action( 'save_post_reach_coach', 'reach_people_save' );
add_action( 'save_post_reach_team', 'reach_people_save' );

/**
 * List columns.
 *
 * @param array $cols Columns.
 * @return array
 */
function reach_coach_columns( $cols ) {
	return array(
		'cb'           => $cols['cb'],
		'reach_photo'  => __( 'Photo', 'reach' ),
		'title'        => __( 'Name', 'reach' ),
		'reach_role'   => __( 'Coaching role', 'reach' ),
		'reach_leader' => __( 'Leadership', 'reach' ),
		'reach_order'  => __( 'Position', 'reach' ),
	);
}
add_filter( 'manage_reach_coach_posts_columns', 'reach_coach_columns' );

/**
 * @param array $cols Columns.
 * @return array
 */
function reach_team_columns( $cols ) {
	return array(
		'cb'             => $cols['cb'],
		'title'          => __( 'Team name', 'reach' ),
		'reach_age'      => __( 'Age group', 'reach' ),
		'reach_division' => __( 'Girls / Boys', 'reach' ),
		'reach_order'    => __( 'Position', 'reach' ),
	);
}
add_filter( 'manage_reach_team_posts_columns', 'reach_team_columns' );

/**
 * @param string $col     Column.
 * @param int    $post_id Post.
 */
function reach_people_column_html( $col, $post_id ) {
	switch ( $col ) {
		case 'reach_photo':
			if ( has_post_thumbnail( $post_id ) ) {
				echo get_the_post_thumbnail( $post_id, array( 48, 48 ), array( 'style' => 'width:48px;height:48px;border-radius:50%;object-fit:cover;' ) );
			} else {
				echo '<span style="display:inline-flex;width:48px;height:48px;border-radius:50%;background:#c98a4b;color:#131c26;align-items:center;justify-content:center;font-weight:700;">' . esc_html( reach_initials( get_the_title( $post_id ) ) ) . '</span>';
			}
			break;
		case 'reach_role':
		case 'reach_leader':
		case 'reach_age':
		case 'reach_order':
			$v = get_post_meta( $post_id, '_' . $col, true );
			echo $v ? esc_html( $v ) : '—';
			break;
		case 'reach_division':
			echo 'boys' === get_post_meta( $post_id, '_reach_division', true ) ? esc_html__( 'Boys', 'reach' ) : esc_html__( 'Girls', 'reach' );
			break;
	}
}
add_action( 'manage_reach_coach_posts_custom_column', 'reach_people_column_html', 10, 2 );
add_action( 'manage_reach_team_posts_custom_column', 'reach_people_column_html', 10, 2 );

/**
 * Admin lists sorted by "Position" like the homepage.
 *
 * @param WP_Query $q Query.
 */
function reach_people_admin_order( $q ) {
	if ( is_admin() && $q->is_main_query() && in_array( $q->get( 'post_type' ), array( 'reach_coach', 'reach_team' ), true ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'meta_key', '_reach_order' );
		$q->set( 'orderby', array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ) );
	}
}
add_action( 'pre_get_posts', 'reach_people_admin_order' );

/**
 * "AW" from "Andrew Wong" (ignores nicknames in brackets).
 *
 * @param string $name Name.
 * @return string
 */
function reach_initials( $name ) {
	$name  = trim( preg_replace( '/\(.*?\)/', '', $name ) );
	$parts = preg_split( '/\s+/', $name );
	if ( ! $parts || '' === $parts[0] ) {
		return '';
	}
	$first = mb_substr( $parts[0], 0, 1 );
	$last  = count( $parts ) > 1 ? mb_substr( end( $parts ), 0, 1 ) : '';
	return mb_strtoupper( $first . $last );
}

/**
 * Published entries in display order.
 *
 * @param string $type Post type.
 * @return WP_Post[]
 */
function reach_get_people( $type ) {
	return get_posts(
		array(
			'post_type'      => $type,
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'meta_key'       => '_reach_order',
			'orderby'        => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ),
		)
	);
}

/**
 * One-time fill of Coaches and Teams from the original site, so the
 * homepage looks the same on day one. Runs on theme activation, and also
 * once for sites that installed an earlier version of the theme.
 */
function reach_seed_people() {
	if ( get_option( 'reach_people_seeded' ) ) {
		return;
	}
	update_option( 'reach_people_seeded', 1 );
	$data = require REACH_DIR . '/inc/seed-data.php';

	if ( ! get_posts( array( 'post_type' => 'reach_coach', 'post_status' => 'any', 'numberposts' => 1 ) ) ) {
		foreach ( $data['coaches'] as $c ) {
			$id = wp_insert_post( array( 'post_type' => 'reach_coach', 'post_status' => 'publish', 'post_title' => $c['name'], 'post_content' => $c['bio'] ) );
			if ( $id ) {
				update_post_meta( $id, '_reach_role', $c['role'] );
				update_post_meta( $id, '_reach_leader', $c['leader'] );
				update_post_meta( $id, '_reach_order', $c['order'] );
			}
		}
	}
	if ( ! get_posts( array( 'post_type' => 'reach_team', 'post_status' => 'any', 'numberposts' => 1 ) ) ) {
		foreach ( $data['teams'] as $t ) {
			$id = wp_insert_post( array( 'post_type' => 'reach_team', 'post_status' => 'publish', 'post_title' => $t['name'] ) );
			if ( $id ) {
				update_post_meta( $id, '_reach_age', $t['age'] );
				update_post_meta( $id, '_reach_division', $t['division'] );
				update_post_meta( $id, '_reach_order', $t['order'] );
			}
		}
	}
}

/**
 * One-time roster update (requested list of current rep teams).
 * Adds any missing teams, and hides (sets to Draft, not deleted) the old
 * teams copied from the original site that are not in the new list.
 */
function reach_update_roster_2027() {
	if ( get_option( 'reach_roster_2027' ) ) {
		return;
	}
	update_option( 'reach_roster_2027', 1 );

	$roster = array(
		'girls' => array(
			'13U' => array( 'Horizon', 'Infinity', 'Altitude' ),
			'14U' => array( 'Magnolia', 'Destiny', 'Royals', 'Serenity' ),
			'15U' => array( 'Gales', 'Radiant', 'Rage', 'Rise' ),
			'16U' => array( 'Excel', 'Reign' ),
			'17U' => array( 'Magic' ),
			'18U' => array( 'Ultra' ),
		),
		'boys'  => array(
			'13U' => array( 'Raze' ),
			'14U' => array( 'Nova' ),
			'15U' => array( 'Elite', 'Genesis' ),
			'16U' => array( 'Apex' ),
			'18U' => array( 'Elevate', 'Flow' ),
		),
	);

	$existing = get_posts( array( 'post_type' => 'reach_team', 'post_status' => array( 'publish', 'draft' ), 'numberposts' => 300 ) );
	$key      = function ( $name, $age, $div ) {
		return strtolower( trim( $name ) ) . '|' . $age . '|' . $div;
	};
	$have = array();
	foreach ( $existing as $t ) {
		$div = 'boys' === get_post_meta( $t->ID, '_reach_division', true ) ? 'boys' : 'girls';
		$have[ $key( $t->post_title, get_post_meta( $t->ID, '_reach_age', true ), $div ) ] = $t;
	}

	$keep  = array();
	$order = 1;
	foreach ( $roster as $div => $ages ) {
		foreach ( $ages as $age => $names ) {
			foreach ( $names as $name ) {
				$k = $key( $name, $age, $div );
				if ( isset( $have[ $k ] ) ) {
					$id = $have[ $k ]->ID;
					if ( 'publish' !== $have[ $k ]->post_status ) {
						wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) );
					}
				} else {
					$id = wp_insert_post( array( 'post_type' => 'reach_team', 'post_status' => 'publish', 'post_title' => $name ) );
					update_post_meta( $id, '_reach_age', $age );
					update_post_meta( $id, '_reach_division', $div );
				}
				update_post_meta( $id, '_reach_order', $order++ );
				$keep[ $id ] = true;
			}
		}
	}

	// Hide only the teams that came from the original site's list.
	$data      = require REACH_DIR . '/inc/seed-data.php';
	$old_names = array();
	foreach ( $data['teams'] as $t ) {
		$old_names[ $key( $t['name'], $t['age'], $t['division'] ) ] = true;
	}
	foreach ( $have as $k => $t ) {
		if ( ! isset( $keep[ $t->ID ] ) && isset( $old_names[ $k ] ) && 'publish' === $t->post_status ) {
			wp_update_post( array( 'ID' => $t->ID, 'post_status' => 'draft' ) );
		}
	}

	// The old season line no longer fits the new roster.
	if ( '2023–2024 season' === reach_opt( 'teams_eyebrow' ) ) {
		set_theme_mod( 'reach_teams_eyebrow', 'Current season' );
	}
}

/**
 * Replace WordPress's placeholder site name ("My Blog") once.
 */
function reach_fix_site_name() {
	if ( in_array( get_option( 'blogname' ), array( 'My Blog', 'My WordPress Website', '' ), true ) ) {
		update_option( 'blogname', 'REACH Volleyball Club' );
	}
}

/**
 * Footer copyright wording update (only if it still has the earlier text).
 */
function reach_update_footer_text() {
	if ( '© 2027 REACH IT Operations Teams' === get_theme_mod( 'reach_footer_copyright' ) ) {
		set_theme_mod( 'reach_footer_copyright', '© 2027 REACH Martech Team' );
	}
}
