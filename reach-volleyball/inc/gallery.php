<?php
/**
 * Contributor Photo Gallery.
 *
 * - Logged-in members (Contributor role or higher) upload photos from the
 *   Gallery page on the website. No dashboard knowledge needed.
 * - Photos land in Dashboard > Photo Gallery. If approval is switched on
 *   (default) they wait as "Pending" until an Editor/Admin clicks Approve.
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const REACH_PHOTO_MAX_MB    = 8;
const REACH_PHOTO_MAX_FILES = 10;

/**
 * Register the "Gallery Photo" content type.
 */
function reach_register_photo_type() {
	register_post_type(
		'reach_photo',
		array(
			'labels'          => array(
				'name'               => __( 'Photo Gallery', 'reach' ),
				'singular_name'      => __( 'Gallery Photo', 'reach' ),
				'add_new'            => __( 'Add Photo', 'reach' ),
				'add_new_item'       => __( 'Add Gallery Photo', 'reach' ),
				'edit_item'          => __( 'Edit Gallery Photo', 'reach' ),
				'all_items'          => __( 'All Photos', 'reach' ),
				'not_found'          => __( 'No photos yet.', 'reach' ),
				'featured_image'     => __( 'Photo', 'reach' ),
				'set_featured_image' => __( 'Choose photo', 'reach' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 6,
			'menu_icon'       => 'dashicons-format-gallery',
			'supports'        => array( 'title', 'thumbnail', 'author' ),
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'reach_register_photo_type' );

/**
 * Handle the front-end upload form.
 */
function reach_handle_photo_upload() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'uploaded', 'upload_error' ), $back );

	if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
		wp_safe_redirect( add_query_arg( 'upload_error', 'login', $back ) . '#upload' );
		exit;
	}
	if ( ! isset( $_POST['reach_photo_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['reach_photo_nonce'] ), 'reach_photo_upload' ) ) {
		wp_safe_redirect( add_query_arg( 'upload_error', 'expired', $back ) . '#upload' );
		exit;
	}
	if ( empty( $_FILES['reach_photos']['name'][0] ) ) {
		wp_safe_redirect( add_query_arg( 'upload_error', 'nofile', $back ) . '#upload' );
		exit;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$caption     = isset( $_POST['reach_caption'] ) ? sanitize_text_field( wp_unslash( $_POST['reach_caption'] ) ) : '';
	$needs_ok    = reach_opt( 'gallery_approval' ) && ! current_user_can( 'publish_posts' );
	$status      = $needs_ok ? 'pending' : 'publish';
	$allowed     = array( 'image/jpeg', 'image/png', 'image/gif', 'image/webp' );
	$files       = $_FILES['reach_photos']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$total       = min( count( $files['name'] ), REACH_PHOTO_MAX_FILES );
	$saved       = 0;

	for ( $i = 0; $i < $total; $i++ ) {
		if ( UPLOAD_ERR_OK !== $files['error'][ $i ] ) {
			continue;
		}
		if ( $files['size'][ $i ] > REACH_PHOTO_MAX_MB * MB_IN_BYTES ) {
			continue;
		}
		$check = wp_check_filetype_and_ext( $files['tmp_name'][ $i ], $files['name'][ $i ] );
		if ( empty( $check['type'] ) || ! in_array( $check['type'], $allowed, true ) ) {
			continue;
		}

		$photo_id = wp_insert_post(
			array(
				'post_type'   => 'reach_photo',
				'post_status' => $status,
				'post_title'  => $caption ? $caption : sanitize_file_name( pathinfo( $files['name'][ $i ], PATHINFO_FILENAME ) ),
				'post_author' => get_current_user_id(),
			)
		);
		if ( ! $photo_id || is_wp_error( $photo_id ) ) {
			continue;
		}

		// media_handle_upload() reads a single entry from $_FILES.
		$_FILES['reach_single'] = array(
			'name'     => $files['name'][ $i ],
			'type'     => $files['type'][ $i ],
			'tmp_name' => $files['tmp_name'][ $i ],
			'error'    => $files['error'][ $i ],
			'size'     => $files['size'][ $i ],
		);
		$att_id = media_handle_upload( 'reach_single', $photo_id, array( 'post_title' => $caption ) );
		if ( is_wp_error( $att_id ) ) {
			wp_delete_post( $photo_id, true );
			continue;
		}
		set_post_thumbnail( $photo_id, $att_id );
		$saved++;
	}

	if ( ! $saved ) {
		wp_safe_redirect( add_query_arg( 'upload_error', 'type', $back ) . '#upload' );
		exit;
	}

	if ( $needs_ok ) {
		reach_notify_pending_photos( $saved );
	}

	wp_safe_redirect( add_query_arg( 'uploaded', $needs_ok ? 'pending' : 'live', $back ) . '#upload' );
	exit;
}
add_action( 'admin_post_reach_photo_upload', 'reach_handle_photo_upload' );
add_action( 'admin_post_nopriv_reach_photo_upload', 'reach_handle_photo_upload' );

/**
 * Email the site admin when photos are waiting for approval.
 *
 * @param int $count Number of photos.
 */
function reach_notify_pending_photos( $count ) {
	$user = wp_get_current_user();
	wp_mail(
		get_option( 'admin_email' ),
		sprintf( '[%s] %d new gallery photo(s) to approve', wp_specialchars_decode( get_bloginfo( 'name' ) ), $count ),
		sprintf(
			"%s uploaded %d photo(s) to the gallery.\n\nApprove them here:\n%s",
			$user->display_name,
			$count,
			admin_url( 'edit.php?post_status=pending&post_type=reach_photo' )
		)
	);
}

/**
 * Admin list: thumbnail column + "Approve" link.
 *
 * @param array $cols Columns.
 * @return array
 */
function reach_photo_columns( $cols ) {
	return array(
		'cb'          => $cols['cb'],
		'reach_thumb' => __( 'Photo', 'reach' ),
		'title'       => __( 'Caption', 'reach' ),
		'author'      => __( 'Uploaded by', 'reach' ),
		'reach_state' => __( 'Status', 'reach' ),
		'date'        => $cols['date'],
	);
}
add_filter( 'manage_reach_photo_posts_columns', 'reach_photo_columns' );

/**
 * @param string $col     Column.
 * @param int    $post_id Post.
 */
function reach_photo_column_html( $col, $post_id ) {
	if ( 'reach_thumb' === $col ) {
		echo get_the_post_thumbnail( $post_id, array( 90, 90 ), array( 'style' => 'width:90px;height:90px;object-fit:cover;border-radius:4px;' ) );
	}
	if ( 'reach_state' === $col ) {
		if ( 'pending' === get_post_status( $post_id ) ) {
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=reach_photo_approve&photo=' . $post_id ), 'reach_photo_approve_' . $post_id );
			printf( '<span style="color:#b26200;font-weight:600;">%s</span><br><a class="button button-primary" href="%s">%s</a>', esc_html__( 'Waiting for approval', 'reach' ), esc_url( $url ), esc_html__( 'Approve', 'reach' ) );
		} else {
			echo '<span style="color:#1a7f37;font-weight:600;">' . esc_html__( 'Live on website', 'reach' ) . '</span>';
		}
	}
}
add_action( 'manage_reach_photo_posts_custom_column', 'reach_photo_column_html', 10, 2 );

/**
 * One-click approve.
 */
function reach_photo_approve() {
	$id = isset( $_GET['photo'] ) ? absint( $_GET['photo'] ) : 0;
	check_admin_referer( 'reach_photo_approve_' . $id );
	if ( $id && current_user_can( 'publish_post', $id ) ) {
		wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) );
	}
	wp_safe_redirect( admin_url( 'edit.php?post_type=reach_photo&approved=1' ) );
	exit;
}
add_action( 'admin_post_reach_photo_approve', 'reach_photo_approve' );

/**
 * Show the number of photos waiting next to the menu item.
 */
function reach_photo_menu_bubble() {
	global $menu;
	$pending = (int) wp_count_posts( 'reach_photo' )->pending;
	if ( ! $pending || ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}
	foreach ( $menu as $i => $item ) {
		if ( isset( $item[2] ) && 'edit.php?post_type=reach_photo' === $item[2] ) {
			$menu[ $i ][0] .= ' <span class="awaiting-mod"><span class="pending-count">' . $pending . '</span></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		}
	}
}
add_action( 'admin_menu', 'reach_photo_menu_bubble', 99 );

/**
 * Contributors normally can't upload files. Let them upload through the
 * gallery form only (not the full Media Library).
 *
 * @param array $allcaps All caps.
 * @param array $caps    Requested caps.
 * @return array
 */
function reach_allow_gallery_upload_cap( $allcaps, $caps ) {
	if ( in_array( 'upload_files', $caps, true ) && doing_action( 'admin_post_reach_photo_upload' ) && ! empty( $allcaps['edit_posts'] ) ) {
		$allcaps['upload_files'] = true;
	}
	return $allcaps;
}
add_filter( 'user_has_cap', 'reach_allow_gallery_upload_cap', 10, 2 );

/**
 * Remove the attached image when a gallery photo is permanently deleted.
 *
 * @param int $post_id Post.
 */
function reach_photo_cleanup( $post_id ) {
	if ( 'reach_photo' !== get_post_type( $post_id ) ) {
		return;
	}
	$thumb = get_post_thumbnail_id( $post_id );
	if ( $thumb ) {
		wp_delete_attachment( $thumb, true );
	}
}
add_action( 'before_delete_post', 'reach_photo_cleanup' );
