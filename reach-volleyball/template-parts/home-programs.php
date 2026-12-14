<?php
/**
 * Homepage: Programs pathway, built from REACH Club > Programs.
 *
 * @package reach
 */

$reach_programs = reach_get_people( 'reach_program' );
if ( ! $reach_programs ) {
	return;
}
?>
<section class="section section--dim" id="programs">
	<div class="container">
		<div class="section-head reveal">
			<div class="eyebrow"><?php echo esc_html( reach_opt( 'programs_eyebrow' ) ); ?></div>
			<h2><?php echo esc_html( reach_opt( 'programs_title' ) ); ?></h2>
			<p><?php echo esc_html( reach_opt( 'programs_intro' ) ); ?></p>
		</div>
		<div class="pathway reveal">
			<?php
			foreach ( $reach_programs as $reach_n => $reach_p ) :
				$reach_url  = reach_link_get( $reach_p->ID, '_reach_link' );
				$reach_meta = get_post_meta( $reach_p->ID, '_reach_meta', true );
				$reach_lt   = get_post_meta( $reach_p->ID, '_reach_link_text', true );
				?>
				<div class="path-step<?php echo $reach_url ? ' path-step--link' : ''; ?>">
					<div class="path-num"><?php echo (int) $reach_n + 1; ?></div>
					<h3><?php echo esc_html( get_the_title( $reach_p ) ); ?></h3>
					<p><?php echo esc_html( get_post_meta( $reach_p->ID, '_reach_desc', true ) ); ?></p>
					<?php if ( $reach_meta ) : ?>
						<div class="path-meta"><?php echo esc_html( $reach_meta ); ?></div>
					<?php endif; ?>
					<?php if ( $reach_url ) : ?>
						<a class="path-link" href="<?php echo esc_url( $reach_url ); ?>"><?php echo esc_html( $reach_lt ? $reach_lt : __( 'Learn more', 'reach' ) ); ?> <span aria-hidden="true">→</span></a>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
