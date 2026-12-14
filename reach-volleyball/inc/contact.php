<?php
/**
 * Homepage contact form -> email.
 *
 * Note: some hosts need an SMTP plugin (e.g. "WP Mail SMTP") before
 * WordPress emails are delivered reliably.
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Send the contact form.
 */
function reach_handle_contact() {
	$back = home_url( '/' );
	if ( ! isset( $_POST['reach_contact_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['reach_contact_nonce'] ), 'reach_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $back ) . '#contact' );
		exit;
	}
	// Honeypot: real people never fill this hidden field.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'sent', $back ) . '#contact' );
		exit;
	}

	$f = array();
	foreach ( array( 'fname', 'lname', 'email', 'program', 'message' ) as $k ) {
		$f[ $k ] = isset( $_POST[ $k ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $k ] ) ) : '';
	}
	if ( ! $f['fname'] || ! is_email( $f['email'] ) || ! $f['message'] ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $back ) . '#contact' );
		exit;
	}

	$to = reach_opt( 'contact_form_to' );
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}

	// Keep a copy in the dashboard, so no message is lost even if email fails.
	$copy = wp_insert_post(
		array(
			'post_type'    => 'reach_message',
			'post_status'  => 'private',
			'post_title'   => sprintf( '%s %s — %s', $f['fname'], $f['lname'], $f['program'] ),
			'post_content' => $f['message'],
		)
	);
	if ( $copy && ! is_wp_error( $copy ) ) {
		foreach ( array( 'fname', 'lname', 'email', 'program' ) as $k ) {
			update_post_meta( $copy, '_reach_' . $k, $f[ $k ] );
		}
	}
	$sent = wp_mail(
		$to,
		sprintf( 'Website enquiry: %s (%s %s)', $f['program'], $f['fname'], $f['lname'] ),
		sprintf( "Name: %s %s\nEmail: %s\nInterested in: %s\n\n%s", $f['fname'], $f['lname'], $f['email'], $f['program'], $f['message'] ),
		array( 'Reply-To: ' . $f['fname'] . ' ' . $f['lname'] . ' <' . $f['email'] . '>' )
	);

	if ( $copy && ! is_wp_error( $copy ) ) {
		update_post_meta( $copy, '_reach_emailed', $sent ? '1' : '0' );
	}
	// The visitor's message is saved either way, so thank them.
	wp_safe_redirect( add_query_arg( 'contact', 'sent', $back ) . '#contact' );
	exit;
}
add_action( 'admin_post_reach_contact', 'reach_handle_contact' );
add_action( 'admin_post_nopriv_reach_contact', 'reach_handle_contact' );

/**
 * REACH Club > Form Messages: a copy of every contact form message.
 */
function reach_register_message_type() {
	register_post_type(
		'reach_message',
		array(
			'labels'          => array(
				'name'          => __( 'Form Messages', 'reach' ),
				'singular_name' => __( 'Form Message', 'reach' ),
				'all_items'     => __( 'Form Messages', 'reach' ),
				'edit_item'     => __( 'Form Message', 'reach' ),
				'not_found'     => __( 'No messages yet.', 'reach' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'reach-guide',
			'show_in_rest'    => false,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'page',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'reach_register_message_type' );

add_filter(
	'manage_reach_message_posts_columns',
	function ( $cols ) {
		return array( 'cb' => $cols['cb'], 'title' => __( 'From / Interested in', 'reach' ), 'reach_email' => __( 'Their email', 'reach' ), 'reach_msg' => __( 'Message', 'reach' ), 'reach_emailed' => __( 'Emailed?', 'reach' ), 'date' => $cols['date'] );
	}
);
add_action(
	'manage_reach_message_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'reach_email' === $col ) {
			$e = get_post_meta( $post_id, '_reach_email', true );
			printf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( $e ) );
		} elseif ( 'reach_msg' === $col ) {
			echo esc_html( wp_trim_words( get_post_field( 'post_content', $post_id ), 25 ) );
		} elseif ( 'reach_emailed' === $col ) {
			echo '1' === get_post_meta( $post_id, '_reach_emailed', true ) ? '<span style="color:#1a7f37;">' . esc_html__( 'Yes', 'reach' ) . '</span>' : '<span style="color:#a00;font-weight:600;">' . esc_html__( 'No — check email setup', 'reach' ) . '</span>';
		}
	},
	10,
	2
);
