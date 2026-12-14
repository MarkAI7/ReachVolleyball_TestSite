<?php
/**
 * News Rolodex: choose which posts appear in the homepage rolodex.
 *
 * Two ways to add/remove a post:
 *  1. Tick / untick "Show in Rolodex" in the box beside the post editor.
 *  2. Click the star in the "Rolodex" column on the Posts list.
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const REACH_ROLODEX_META = '_reach_in_rolodex';

/**
 * Side box on the post editor.
 */
function reach_rolodex_meta_box() {
	add_meta_box( 'reach_rolodex', __( 'Homepage Rolodex', 'reach' ), 'reach_rolodex_meta_box_html', 'post', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'reach_rolodex_meta_box' );

/**
 * @param WP_Post $post Post.
 */
function reach_rolodex_meta_box_html( $post ) {
	$value = get_post_meta( $post->ID, REACH_ROLODEX_META, true );
	// New posts are added to the rolodex by default.
	$checked = ( '' === $value && 'auto-draft' === $post->post_status ) ? true : ( '1' === $value );
	wp_nonce_field( 'reach_rolodex_save', 'reach_rolodex_nonce' );
	?>
	<p>
		<label style="font-size:14px;">
			<input type="checkbox" name="reach_in_rolodex" value="1" <?php checked( $checked ); ?> />
			<strong><?php esc_html_e( 'Show in Rolodex', 'reach' ); ?></strong>
		</label>
	</p>
	<p class="description"><?php esc_html_e( 'Ticked = this post appears in the News Rolodex on the homepage. Untick to remove it (the post itself is not deleted). Tip: add a Featured Image so the card has a photo.', 'reach' ); ?></p>
	<?php
}

/**
 * Save the checkbox.
 *
 * @param int $post_id Post ID.
 */
function reach_rolodex_save( $post_id ) {
	if ( ! isset( $_POST['reach_rolodex_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['reach_rolodex_nonce'] ), 'reach_rolodex_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, REACH_ROLODEX_META, isset( $_POST['reach_in_rolodex'] ) ? '1' : '0' );
}
add_action( 'save_post_post', 'reach_rolodex_save' );

/**
 * "Rolodex" column with a one-click star on Posts > All Posts.
 *
 * @param array $cols Columns.
 * @return array
 */
function reach_rolodex_column( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'title' === $k ) {
			$new['reach_rolodex'] = __( 'In Rolodex', 'reach' );
		}
	}
	return $new;
}
add_filter( 'manage_post_posts_columns', 'reach_rolodex_column' );

/**
 * @param string $col     Column.
 * @param int    $post_id Post.
 */
function reach_rolodex_column_html( $col, $post_id ) {
	if ( 'reach_rolodex' !== $col ) {
		return;
	}
	$on = '1' === get_post_meta( $post_id, REACH_ROLODEX_META, true );
	printf(
		'<button type="button" class="button-link reach-rolodex-toggle" data-post="%d" data-nonce="%s" aria-pressed="%s" title="%s" style="font-size:22px;line-height:1;color:%s;text-decoration:none;">%s</button> <span class="reach-rolodex-label">%s</span>',
		(int) $post_id,
		esc_attr( wp_create_nonce( 'reach_rolodex_toggle_' . $post_id ) ),
		$on ? 'true' : 'false',
		esc_attr__( 'Click to add or remove from the homepage Rolodex', 'reach' ),
		$on ? '#c98a4b' : '#aaa',
		$on ? '&#9733;' : '&#9734;',
		$on ? esc_html__( 'Yes', 'reach' ) : esc_html__( 'No', 'reach' )
	);
}
add_action( 'manage_post_posts_custom_column', 'reach_rolodex_column_html', 10, 2 );

/**
 * Inline JS for the star toggle (only on the Posts list).
 */
function reach_rolodex_admin_js() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-post' !== $screen->id ) {
		return;
	}
	?>
	<script>
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.reach-rolodex-toggle');
		if (!btn) return;
		var body = new FormData();
		body.append('action', 'reach_rolodex_toggle');
		body.append('post', btn.dataset.post);
		body.append('_ajax_nonce', btn.dataset.nonce);
		btn.style.opacity = .4;
		fetch(ajaxurl, { method: 'POST', body: body, credentials: 'same-origin' })
			.then(function (r) { return r.json(); })
			.then(function (res) {
				btn.style.opacity = 1;
				if (!res.success) { alert('Sorry, that did not save. Please refresh and try again.'); return; }
				var on = res.data.on;
				btn.innerHTML = on ? '&#9733;' : '&#9734;';
				btn.style.color = on ? '#c98a4b' : '#aaa';
				btn.setAttribute('aria-pressed', on ? 'true' : 'false');
				btn.nextElementSibling.textContent = on ? 'Yes' : 'No';
			});
	});
	</script>
	<?php
}
add_action( 'admin_footer', 'reach_rolodex_admin_js' );

/**
 * AJAX: flip a post in/out of the rolodex.
 */
function reach_rolodex_toggle_ajax() {
	$post_id = isset( $_POST['post'] ) ? absint( $_POST['post'] ) : 0;
	check_ajax_referer( 'reach_rolodex_toggle_' . $post_id );
	if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) {
		wp_send_json_error();
	}
	$on = '1' !== get_post_meta( $post_id, REACH_ROLODEX_META, true );
	update_post_meta( $post_id, REACH_ROLODEX_META, $on ? '1' : '0' );
	wp_send_json_success( array( 'on' => $on ) );
}
add_action( 'wp_ajax_reach_rolodex_toggle', 'reach_rolodex_toggle_ajax' );

/**
 * Posts for the rolodex. If nothing is ticked yet, show the latest posts so
 * the homepage is never empty.
 *
 * @return WP_Query
 */
function reach_rolodex_query() {
	$count = (int) reach_opt( 'rolodex_count' );
	$q     = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
			'meta_key'            => REACH_ROLODEX_META,
			'meta_value'          => '1',
		)
	);
	if ( ! $q->have_posts() ) {
		$q = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $count,
				'ignore_sticky_posts' => true,
			)
		);
	}
	return $q;
}
