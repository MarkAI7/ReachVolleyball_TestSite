<?php
/**
 * Programs (the numbered "pathway" cards) and Tryouts.
 *
 * Programs : title, short description, small orange line, link, position.
 * Tryouts  : age group, girls/boys, 1 required team + up to 2 more,
 *            date, location, sign-up page (where the form is embedded).
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register both types (grouped under the REACH Club menu).
 */
function reach_register_program_types() {
	register_post_type(
		'reach_program',
		array(
			'labels'          => array(
				'name'          => __( 'Programs', 'reach' ),
				'singular_name' => __( 'Program', 'reach' ),
				'add_new'       => __( 'Add Program', 'reach' ),
				'add_new_item'  => __( 'Add a Program', 'reach' ),
				'edit_item'     => __( 'Edit Program', 'reach' ),
				'all_items'     => __( 'Programs', 'reach' ),
				'not_found'     => __( 'No programs yet. Click "Add Program".', 'reach' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'reach-guide',
			'show_in_rest'    => false,
			'supports'        => array( 'title' ),
			'capability_type' => 'page',
		)
	);
	register_post_type(
		'reach_tryout',
		array(
			'labels'          => array(
				'name'          => __( 'Tryouts', 'reach' ),
				'singular_name' => __( 'Tryout', 'reach' ),
				'add_new'       => __( 'Add Tryout', 'reach' ),
				'add_new_item'  => __( 'Add a Tryout', 'reach' ),
				'edit_item'     => __( 'Edit Tryout', 'reach' ),
				'all_items'     => __( 'Tryouts', 'reach' ),
				'not_found'     => __( 'No tryouts yet. Click "Add Tryout".', 'reach' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'reach-guide',
			'show_in_rest'    => false,
			'supports'        => array( 'title' ),
			'capability_type' => 'page',
		)
	);
}
add_action( 'init', 'reach_register_program_types' );

add_filter(
	'enter_title_here',
	function ( $text, $post ) {
		if ( 'reach_program' === $post->post_type ) {
			return __( 'Program name (e.g. Development Program)', 'reach' );
		}
		if ( 'reach_tryout' === $post->post_type ) {
			return __( 'Tryout name (e.g. 16U Girls Tryouts)', 'reach' );
		}
		return $text;
	},
	10,
	2
);

/**
 * Field boxes.
 */
function reach_program_meta_boxes() {
	add_meta_box( 'reach_program_details', __( 'Program card', 'reach' ), 'reach_program_box', 'reach_program', 'normal', 'high' );
	add_meta_box( 'reach_tryout_details', __( 'Tryout details', 'reach' ), 'reach_tryout_box', 'reach_tryout', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'reach_program_meta_boxes' );

/**
 * @param WP_Post $post Program.
 */
function reach_program_box( $post ) {
	wp_nonce_field( 'reach_program_save', 'reach_program_nonce' );
	$m = function ( $k ) use ( $post ) {
		return get_post_meta( $post->ID, $k, true );
	};
	reach_field_row( __( 'Short description', 'reach' ), '<textarea class="widefat" rows="4" name="reach_desc">' . esc_textarea( $m( '_reach_desc' ) ) . '</textarea>', __( '2–4 sentences. This is the text on the card.', 'reach' ) );
	reach_field_row( __( 'Small orange line (optional)', 'reach' ), '<input type="text" class="widefat" name="reach_meta" value="' . esc_attr( $m( '_reach_meta' ) ) . '" placeholder="' . esc_attr__( 'e.g. Ages 8–15', 'reach' ) . '">' );
	echo '<p style="margin:14px 0 4px;"><label style="font-weight:600;font-size:14px;">' . esc_html__( 'When someone clicks the card, go to…', 'reach' ) . '</label></p>';
	reach_link_chooser( 'reach_link', $m( '_reach_link_id' ), $m( '_reach_link_url' ), __( '— No link —', 'reach' ) );
	reach_field_row( __( 'Link words', 'reach' ), '<input type="text" class="regular-text" name="reach_link_text" value="' . esc_attr( $m( '_reach_link_text' ) ? $m( '_reach_link_text' ) : __( 'Learn more', 'reach' ) ) . '">' );
	reach_field_row( __( 'Position', 'reach' ), '<input type="number" min="1" max="99" style="width:90px;" name="reach_order" value="' . esc_attr( $m( '_reach_order' ) ? $m( '_reach_order' ) : 50 ) . '">', __( '1 shows first. The card number (1, 2, 3…) follows this order.', 'reach' ) );
}

/**
 * @param WP_Post $post Tryout.
 */
function reach_tryout_box( $post ) {
	wp_nonce_field( 'reach_program_save', 'reach_program_nonce' );
	$m = function ( $k ) use ( $post ) {
		return get_post_meta( $post->ID, $k, true );
	};

	$age  = $m( '_reach_age' );
	$opts = '';
	for ( $a = 10; $a <= 18; $a++ ) {
		$opts .= sprintf( '<option value="%1$sU" %2$s>%1$sU</option>', $a, selected( $age, $a . 'U', false ) );
	}
	reach_field_row( __( 'Age group', 'reach' ), '<select name="reach_age" style="min-width:120px;">' . $opts . '</select>' );

	$div = $m( '_reach_division' );
	$radios = '';
	foreach ( array( 'girls' => __( 'Girls', 'reach' ), 'boys' => __( 'Boys', 'reach' ), 'mixed' => __( 'Girls & Boys', 'reach' ) ) as $v => $l ) {
		$radios .= sprintf( '<label style="margin-right:18px;"><input type="radio" name="reach_division" value="%s" %s> %s</label>', esc_attr( $v ), checked( $div ? $div : 'girls', $v, false ), esc_html( $l ) );
	}
	reach_field_row( __( 'Girls or Boys', 'reach' ), $radios );

	// Team pickers: 1 required, 2 optional.
	$teams = reach_get_people( 'reach_team' );
	$picker = function ( $n, $required ) use ( $teams, $m ) {
		$current = $m( '_reach_team' . $n );
		$html    = '<select name="reach_team' . $n . '" style="min-width:260px;"' . ( $required ? ' required' : '' ) . '>';
		$html   .= '<option value="">' . ( $required ? esc_html__( '— Choose a team —', 'reach' ) : esc_html__( '— None —', 'reach' ) ) . '</option>';
		foreach ( $teams as $t ) {
			$label = trim( get_post_meta( $t->ID, '_reach_age', true ) . ' ' . ( 'boys' === get_post_meta( $t->ID, '_reach_division', true ) ? 'Boys' : 'Girls' ) ) . ' — ' . get_the_title( $t );
			$html .= sprintf( '<option value="%d" %s>%s</option>', (int) $t->ID, selected( (int) $current, (int) $t->ID, false ), esc_html( $label ) );
		}
		return $html . '</select>';
	};
	echo '<div style="background:#f6f7f7;border-left:4px solid #c98a4b;padding:4px 14px 12px;margin-top:16px;">';
	reach_field_row( __( 'Team 1 (required)', 'reach' ), $picker( 1, true ) );
	reach_field_row( __( 'Team 2 (optional)', 'reach' ), $picker( 2, false ) );
	reach_field_row( __( 'Team 3 (optional)', 'reach' ), $picker( 3, false ), __( 'Teams come from REACH Club > Teams. Missing one? Add it there first, then come back.', 'reach' ) );
	echo '</div>';

	reach_field_row( __( 'Date(s) and time', 'reach' ), '<input type="text" class="widefat" name="reach_when" value="' . esc_attr( $m( '_reach_when' ) ) . '" placeholder="' . esc_attr__( 'e.g. Sat Aug 22 & Sun Aug 23, 6–8 PM', 'reach' ) . '">' );
	reach_field_row( __( 'Location', 'reach' ), '<input type="text" class="widefat" name="reach_where" value="' . esc_attr( $m( '_reach_where' ) ) . '" placeholder="' . esc_attr__( 'e.g. Markham Pan Am Centre', 'reach' ) . '">' );
	reach_field_row( __( 'Extra note (optional)', 'reach' ), '<textarea class="widefat" rows="2" name="reach_note">' . esc_textarea( $m( '_reach_note' ) ) . '</textarea>', __( 'e.g. Bring indoor shoes and a water bottle. $20 tryout fee.', 'reach' ) );

	echo '<p style="margin:18px 0 4px;"><label style="font-weight:600;font-size:14px;">' . esc_html__( 'Sign-up form page', 'reach' ) . '</label></p>';
	reach_link_chooser( 'reach_signup', $m( '_reach_signup_id' ), $m( '_reach_signup_url' ), __( '— Choose the page with your sign-up form —', 'reach' ) );
	echo '<p class="description">' . esc_html__( 'Pick the page where you embedded your sign-up form. The "Sign up" button sends people there.', 'reach' ) . '</p>';

	$open = '' === $m( '_reach_open' ) ? '1' : $m( '_reach_open' );
	reach_field_row(
		__( 'Sign-ups', 'reach' ),
		sprintf(
			'<label style="margin-right:18px;"><input type="radio" name="reach_open" value="1" %s> %s</label><label><input type="radio" name="reach_open" value="0" %s> %s</label>',
			checked( '1', $open, false ),
			esc_html__( 'Open (show the Sign up button)', 'reach' ),
			checked( '0', $open, false ),
			esc_html__( 'Closed / full', 'reach' )
		)
	);
	reach_field_row( __( 'Position', 'reach' ), '<input type="number" min="1" max="99" style="width:90px;" name="reach_order" value="' . esc_attr( $m( '_reach_order' ) ? $m( '_reach_order' ) : 50 ) . '">', __( '1 shows first. To hide a tryout after it is over, set it to Draft or move it to Trash.', 'reach' ) );
}

/**
 * Save programs and tryouts.
 *
 * @param int $post_id Post.
 */
function reach_program_save( $post_id ) {
	if ( ! isset( $_POST['reach_program_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['reach_program_nonce'] ), 'reach_program_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$text = array( 'reach_meta', 'reach_link_text', 'reach_age', 'reach_division', 'reach_when', 'reach_where', 'reach_open' );
	foreach ( $text as $k ) {
		if ( isset( $_POST[ $k ] ) ) {
			update_post_meta( $post_id, '_' . $k, sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) );
		}
	}
	foreach ( array( 'reach_desc', 'reach_note' ) as $k ) {
		if ( isset( $_POST[ $k ] ) ) {
			update_post_meta( $post_id, '_' . $k, sanitize_textarea_field( wp_unslash( $_POST[ $k ] ) ) );
		}
	}
	foreach ( array( 1, 2, 3 ) as $n ) {
		if ( isset( $_POST[ 'reach_team' . $n ] ) ) {
			update_post_meta( $post_id, '_reach_team' . $n, absint( $_POST[ 'reach_team' . $n ] ) );
		}
	}
	if ( isset( $_POST['reach_order'] ) ) {
		update_post_meta( $post_id, '_reach_order', max( 1, min( 99, absint( $_POST['reach_order'] ) ) ) );
	}
	if ( isset( $_POST['reach_link_id'] ) ) {
		reach_link_save( $post_id, 'reach_link', '_reach_link' );
	}
	if ( isset( $_POST['reach_signup_id'] ) ) {
		reach_link_save( $post_id, 'reach_signup', '_reach_signup' );
	}

	// A tryout must have Team 1. If not, keep it as a draft and say why.
	if ( 'reach_tryout' === get_post_type( $post_id ) && ! get_post_meta( $post_id, '_reach_team1', true ) && 'publish' === get_post_status( $post_id ) ) {
		remove_action( 'save_post_reach_tryout', 'reach_program_save' );
		wp_update_post( array( 'ID' => $post_id, 'post_status' => 'draft' ) );
		add_action( 'save_post_reach_tryout', 'reach_program_save' );
		set_transient( 'reach_tryout_needs_team_' . get_current_user_id(), 1, 60 );
	}
}
add_action( 'save_post_reach_program', 'reach_program_save' );
add_action( 'save_post_reach_tryout', 'reach_program_save' );

/**
 * Warning after saving a tryout without a team.
 */
function reach_tryout_notice() {
	$key = 'reach_tryout_needs_team_' . get_current_user_id();
	if ( get_transient( $key ) ) {
		delete_transient( $key );
		echo '<div class="notice notice-error"><p style="font-size:14px;"><strong>' . esc_html__( 'Not published yet:', 'reach' ) . '</strong> ' . esc_html__( 'every tryout needs at least one team. Choose "Team 1", then click Publish again. It has been saved as a draft.', 'reach' ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'reach_tryout_notice' );

/**
 * List columns.
 */
add_filter(
	'manage_reach_program_posts_columns',
	function ( $cols ) {
		return array( 'cb' => $cols['cb'], 'title' => __( 'Program', 'reach' ), 'reach_meta' => __( 'Orange line', 'reach' ), 'reach_goes' => __( 'Card links to', 'reach' ), 'reach_order' => __( 'Position', 'reach' ) );
	}
);
add_filter(
	'manage_reach_tryout_posts_columns',
	function ( $cols ) {
		return array( 'cb' => $cols['cb'], 'title' => __( 'Tryout', 'reach' ), 'reach_age' => __( 'Age group', 'reach' ), 'reach_teams' => __( 'Teams', 'reach' ), 'reach_when' => __( 'When', 'reach' ), 'reach_open' => __( 'Sign-ups', 'reach' ), 'reach_order' => __( 'Position', 'reach' ) );
	}
);

/**
 * @param string $col     Column.
 * @param int    $post_id Post.
 */
function reach_program_column_html( $col, $post_id ) {
	switch ( $col ) {
		case 'reach_meta':
		case 'reach_age':
		case 'reach_when':
		case 'reach_order':
			$v = get_post_meta( $post_id, '_' . $col, true );
			echo $v ? esc_html( $v ) : '—';
			break;
		case 'reach_goes':
			$url = reach_link_get( $post_id, '_reach_link' );
			echo $url ? '<code>' . esc_html( preg_replace( '#^https?://[^/]+#', '', $url ) ) . '</code>' : '—';
			break;
		case 'reach_teams':
			echo esc_html( implode( ', ', wp_list_pluck( reach_tryout_teams( $post_id ), 'post_title' ) ) );
			break;
		case 'reach_open':
			echo '0' === get_post_meta( $post_id, '_reach_open', true ) ? '<span style="color:#a00;">' . esc_html__( 'Closed', 'reach' ) . '</span>' : '<span style="color:#1a7f37;font-weight:600;">' . esc_html__( 'Open', 'reach' ) . '</span>';
			break;
	}
}
add_action( 'manage_reach_program_posts_custom_column', 'reach_program_column_html', 10, 2 );
add_action( 'manage_reach_tryout_posts_custom_column', 'reach_program_column_html', 10, 2 );

/**
 * Lists sorted by Position in the dashboard too.
 */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && in_array( $q->get( 'post_type' ), array( 'reach_program', 'reach_tryout' ), true ) && ! $q->get( 'orderby' ) ) {
			$q->set( 'meta_key', '_reach_order' );
			$q->set( 'orderby', array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ) );
		}
	}
);

/**
 * Teams chosen for a tryout (published only).
 *
 * @param int $tryout_id Tryout.
 * @return WP_Post[]
 */
function reach_tryout_teams( $tryout_id ) {
	$out = array();
	foreach ( array( 1, 2, 3 ) as $n ) {
		$id = (int) get_post_meta( $tryout_id, '_reach_team' . $n, true );
		if ( $id && 'publish' === get_post_status( $id ) && ! isset( $out[ $id ] ) ) {
			$out[ $id ] = get_post( $id );
		}
	}
	return array_values( $out );
}

/**
 * Render the tryout cards (homepage section and [reach_tryouts] shortcode).
 *
 * @return string
 */
function reach_render_tryouts() {
	$tryouts = reach_get_people( 'reach_tryout' );
	$tryouts = array_filter(
		$tryouts,
		function ( $t ) {
			return (bool) reach_tryout_teams( $t->ID );
		}
	);
	if ( ! $tryouts ) {
		return '<p class="tryouts-empty">' . esc_html__( 'Tryout dates will be posted here soon.', 'reach' ) . '</p>';
	}
	$labels = array( 'girls' => __( 'Girls', 'reach' ), 'boys' => __( 'Boys', 'reach' ), 'mixed' => __( 'Girls & Boys', 'reach' ) );
	ob_start();
	echo '<div class="tryout-grid">';
	foreach ( $tryouts as $t ) {
		$div    = get_post_meta( $t->ID, '_reach_division', true );
		$div    = isset( $labels[ $div ] ) ? $div : 'girls';
		$age    = get_post_meta( $t->ID, '_reach_age', true );
		$when   = get_post_meta( $t->ID, '_reach_when', true );
		$where  = get_post_meta( $t->ID, '_reach_where', true );
		$note   = get_post_meta( $t->ID, '_reach_note', true );
		$open   = '0' !== get_post_meta( $t->ID, '_reach_open', true );
		$signup = reach_link_get( $t->ID, '_reach_signup' );
		if ( $signup && 0 !== strpos( $signup, '#' ) ) {
			// Lets forms that support it pre-fill which tryout this is.
			$signup = add_query_arg( 'tryout', rawurlencode( get_the_title( $t ) ), $signup );
		}
		?>
		<article class="tryout-card">
			<div class="tryout-top">
				<span class="tryout-age"><?php echo esc_html( $age ); ?></span>
				<span class="tryout-div"><?php echo esc_html( $labels[ $div ] ); ?></span>
			</div>
			<h3><?php echo esc_html( get_the_title( $t ) ); ?></h3>
			<dl class="tryout-facts">
				<?php if ( $when ) : ?>
					<dt><?php esc_html_e( 'When', 'reach' ); ?></dt><dd><?php echo esc_html( $when ); ?></dd>
				<?php endif; ?>
				<?php if ( $where ) : ?>
					<dt><?php esc_html_e( 'Where', 'reach' ); ?></dt><dd><?php echo esc_html( $where ); ?></dd>
				<?php endif; ?>
				<dt><?php esc_html_e( 'Trying out for', 'reach' ); ?></dt>
				<dd class="tryout-teams">
					<?php foreach ( reach_tryout_teams( $t->ID ) as $team ) : ?>
						<span class="team-chip"><?php echo esc_html( get_the_title( $team ) ); ?></span>
					<?php endforeach; ?>
				</dd>
			</dl>
			<?php if ( $note ) : ?>
				<p class="tryout-note"><?php echo esc_html( $note ); ?></p>
			<?php endif; ?>
			<?php if ( $open && $signup ) : ?>
				<a class="btn btn-primary" href="<?php echo esc_url( $signup ); ?>"><?php esc_html_e( 'Sign up', 'reach' ); ?> →</a>
			<?php elseif ( $open ) : ?>
				<span class="tryout-soon"><?php esc_html_e( 'Sign-up form coming soon', 'reach' ); ?></span>
			<?php else : ?>
				<span class="tryout-closed"><?php esc_html_e( 'Sign-ups closed', 'reach' ); ?></span>
			<?php endif; ?>
		</article>
		<?php
	}
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'reach_tryouts', 'reach_render_tryouts' );

/**
 * One-time starter content: turn the 3 original pathway steps into
 * Programs, and add one example tryout as a Draft (not visible) so the
 * fields are easy to understand.
 */
function reach_seed_programs() {
	if ( get_option( 'reach_programs_seeded' ) ) {
		return;
	}
	update_option( 'reach_programs_seeded', 1 );

	if ( ! get_posts( array( 'post_type' => 'reach_program', 'post_status' => 'any', 'numberposts' => 1 ) ) ) {
		$links = array( 1 => '', 2 => '#tryouts', 3 => '#teams' );
		foreach ( array( 1, 2, 3 ) as $n ) {
			$id = wp_insert_post( array( 'post_type' => 'reach_program', 'post_status' => 'publish', 'post_title' => reach_opt( "step{$n}_title" ) ) );
			if ( $id ) {
				update_post_meta( $id, '_reach_desc', reach_opt( "step{$n}_text" ) );
				update_post_meta( $id, '_reach_meta', reach_opt( "step{$n}_meta" ) );
				update_post_meta( $id, '_reach_link_url', $links[ $n ] );
				update_post_meta( $id, '_reach_link_text', 2 === $n ? __( 'See tryout dates', 'reach' ) : ( 3 === $n ? __( 'Meet the teams', 'reach' ) : __( 'Learn more', 'reach' ) ) );
				update_post_meta( $id, '_reach_order', $n );
			}
		}
	}

	if ( ! get_posts( array( 'post_type' => 'reach_tryout', 'post_status' => 'any', 'numberposts' => 1 ) ) ) {
		$team = get_posts( array( 'post_type' => 'reach_team', 'numberposts' => 1, 's' => 'Harmony' ) );
		$id   = wp_insert_post( array( 'post_type' => 'reach_tryout', 'post_status' => 'draft', 'post_title' => '14U Girls Tryouts (example)' ) );
		if ( $id ) {
			update_post_meta( $id, '_reach_age', '14U' );
			update_post_meta( $id, '_reach_division', 'girls' );
			update_post_meta( $id, '_reach_team1', $team ? $team[0]->ID : 0 );
			update_post_meta( $id, '_reach_when', 'Sat Aug 22, 6–8 PM' );
			update_post_meta( $id, '_reach_where', 'Markham Pan Am Centre' );
			update_post_meta( $id, '_reach_open', '1' );
			update_post_meta( $id, '_reach_order', 1 );
		}
	}
}
add_action( 'admin_init', function () {
	if ( current_user_can( 'edit_theme_options' ) ) {
		reach_seed_people();
		reach_seed_programs();
		reach_seed_faqs();
		reach_update_roster_2027();
		reach_fix_site_name();
		reach_update_footer_text();
	}
} );
add_action( 'after_switch_theme', function () {
	reach_seed_people();
	reach_seed_programs();
	reach_seed_faqs();
	reach_update_roster_2027();
	reach_fix_site_name();
}, 6 );
