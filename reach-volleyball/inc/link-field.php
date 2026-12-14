<?php
/**
 * "Where should this link go?" field: pick a page, a news post or a
 * homepage section from a dropdown, or paste any web address.
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print the link chooser.
 *
 * @param string $name      Field name prefix (e.g. "reach_link").
 * @param int    $chosen_id Saved page/post ID.
 * @param string $url       Saved custom address.
 * @param string $none      Label for the "no link" option.
 */
function reach_link_chooser( $name, $chosen_id, $url, $none ) {
	$pages = get_pages( array( 'sort_column' => 'post_title', 'post_status' => 'publish' ) );
	$posts = get_posts( array( 'numberposts' => 100, 'post_status' => 'publish' ) );
	$home  = home_url( '/' );
	$anchors = array(
		'#about'    => __( 'Homepage: Who we are', 'reach' ),
		'#programs' => __( 'Homepage: Programs', 'reach' ),
		'#tryouts'  => __( 'Homepage: Tryouts', 'reach' ),
		'#teams'    => __( 'Homepage: Rep Teams', 'reach' ),
		'#coaching' => __( 'Homepage: Coaching Staff', 'reach' ),
		'#news'     => __( 'Homepage: News', 'reach' ),
		'#contact'  => __( 'Homepage: Contact form', 'reach' ),
	);
	$selected_anchor = '';
	foreach ( array_keys( $anchors ) as $a ) {
		if ( $url === $home . $a || $url === $a ) {
			$selected_anchor = $a;
		}
	}
	echo '<select name="' . esc_attr( $name ) . '_id" class="reach-link-select" style="min-width:320px;max-width:100%;">';
	echo '<option value="0">' . esc_html( $none ) . '</option>';
	echo '<optgroup label="' . esc_attr__( 'Homepage sections', 'reach' ) . '">';
	foreach ( $anchors as $a => $label ) {
		printf( '<option value="%s" %s>%s</option>', esc_attr( $a ), selected( $selected_anchor, $a, false ), esc_html( $label ) );
	}
	echo '</optgroup><optgroup label="' . esc_attr__( 'Pages', 'reach' ) . '">';
	foreach ( $pages as $p ) {
		printf( '<option value="%d" %s>%s</option>', (int) $p->ID, selected( (int) $chosen_id, (int) $p->ID, false ), esc_html( $p->post_title ) );
	}
	echo '</optgroup><optgroup label="' . esc_attr__( 'News posts', 'reach' ) . '">';
	foreach ( $posts as $p ) {
		printf( '<option value="%d" %s>%s</option>', (int) $p->ID, selected( (int) $chosen_id, (int) $p->ID, false ), esc_html( $p->post_title ) );
	}
	echo '</optgroup></select>';
	echo '<p style="margin:10px 0 4px;">' . esc_html__( '…or paste a web address instead (this wins if filled in):', 'reach' ) . '</p>';
	printf(
		'<input type="url" class="widefat" name="%s_url" value="%s" placeholder="https://">',
		esc_attr( $name ),
		esc_attr( $selected_anchor ? '' : $url )
	);
}

/**
 * Save the chooser into two meta keys.
 *
 * @param int    $post_id Post.
 * @param string $name    Field name prefix.
 * @param string $key     Meta key prefix (e.g. "_reach_link").
 */
function reach_link_save( $post_id, $name, $key ) {
	// phpcs:disable WordPress.Security.NonceVerification -- callers verify.
	$raw_id = isset( $_POST[ $name . '_id' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $name . '_id' ] ) ) : '0';
	$url    = isset( $_POST[ $name . '_url' ] ) ? esc_url_raw( wp_unslash( $_POST[ $name . '_url' ] ) ) : '';
	// phpcs:enable
	$id = 0;
	if ( ! $url && 0 === strpos( $raw_id, '#' ) ) {
		$url = $raw_id; // Stored as "#section" so it survives a move to production.
	} elseif ( ! $url ) {
		$id = absint( $raw_id );
	}
	update_post_meta( $post_id, $key . '_id', $id );
	update_post_meta( $post_id, $key . '_url', $url );
}

/**
 * Resolve the saved link to a URL ('' if none).
 *
 * @param int    $post_id Post.
 * @param string $key     Meta key prefix.
 * @return string
 */
function reach_link_get( $post_id, $key ) {
	$url = get_post_meta( $post_id, $key . '_url', true );
	if ( $url ) {
		return reach_link( $url );
	}
	$id = (int) get_post_meta( $post_id, $key . '_id', true );
	return ( $id && 'publish' === get_post_status( $id ) ) ? get_permalink( $id ) : '';
}
