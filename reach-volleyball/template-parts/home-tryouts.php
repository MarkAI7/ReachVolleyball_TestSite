<?php
/**
 * Homepage: Tryouts, built from REACH Club > Tryouts.
 * The same cards can be placed on any page with the shortcode [reach_tryouts].
 *
 * @package reach
 */
?>
<section class="section" id="tryouts">
	<div class="container">
		<div class="section-head reveal">
			<div class="eyebrow"><?php echo esc_html( reach_opt( 'tryouts_eyebrow' ) ); ?></div>
			<h2><?php echo esc_html( reach_opt( 'tryouts_title' ) ); ?></h2>
			<p><?php echo esc_html( reach_opt( 'tryouts_intro' ) ); ?></p>
		</div>
		<div class="reveal"><?php echo reach_render_tryouts(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?></div>
	</div>
</section>
