<?php
/**
 * Homepage: Coaching Staff + Club Leadership, built from Dashboard > Coaches.
 *
 * @package reach
 */

$reach_people  = reach_get_people( 'reach_coach' );
$reach_leaders = array_filter( $reach_people, function ( $p ) { return '' !== trim( (string) get_post_meta( $p->ID, '_reach_leader', true ) ); } );
$reach_staff   = array_filter( $reach_people, function ( $p ) { return '' !== trim( (string) get_post_meta( $p->ID, '_reach_role', true ) ); } );
if ( ! $reach_leaders && ! $reach_staff ) {
	return;
}

/**
 * Round photo, or initials when there is no photo.
 *
 * @param WP_Post $p Coach.
 */
$reach_avatar = function ( $p ) {
	if ( has_post_thumbnail( $p ) ) {
		echo '<div class="avatar avatar--photo">' . get_the_post_thumbnail( $p, 'thumbnail', array( 'alt' => esc_attr( get_the_title( $p ) ) ) ) . '</div>';
	} else {
		echo '<div class="avatar">' . esc_html( reach_initials( get_the_title( $p ) ) ) . '</div>';
	}
};
?>
<section class="section section--dark" id="coaching">
	<div class="container">
		<div class="section-head reveal">
			<div class="eyebrow"><?php echo esc_html( reach_opt( 'coaching_eyebrow' ) ); ?></div>
			<h2><?php echo esc_html( reach_opt( 'coaching_title' ) ); ?></h2>
			<p><?php echo esc_html( reach_opt( 'coaching_intro' ) ); ?></p>
		</div>

		<?php if ( $reach_leaders ) : ?>
			<h3 class="lead-heading reveal"><?php echo esc_html( reach_opt( 'leadership_title' ) ); ?></h3>
			<div class="lead-grid reveal">
				<?php foreach ( $reach_leaders as $reach_p ) : ?>
					<div class="lead-card">
						<?php $reach_avatar( $reach_p ); ?>
						<h4><?php echo esc_html( get_the_title( $reach_p ) ); ?></h4>
						<div class="staff-role"><?php echo esc_html( get_post_meta( $reach_p->ID, '_reach_leader', true ) ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $reach_staff ) : ?>
			<div class="staff-grid reveal">
				<?php foreach ( $reach_staff as $reach_p ) : ?>
					<div class="staff-card">
						<div class="staff-top">
							<?php $reach_avatar( $reach_p ); ?>
							<div>
								<h4><?php echo esc_html( get_the_title( $reach_p ) ); ?></h4>
								<div class="staff-role"><?php echo esc_html( get_post_meta( $reach_p->ID, '_reach_role', true ) ); ?></div>
							</div>
						</div>
						<?php if ( trim( $reach_p->post_content ) ) : ?>
							<div class="staff-bio"><?php echo wp_kses_post( wpautop( $reach_p->post_content ) ); ?></div>
							<button class="staff-more"><?php esc_html_e( 'Read full bio', 'reach' ); ?></button>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
