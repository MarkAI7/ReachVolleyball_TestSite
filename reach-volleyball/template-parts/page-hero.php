<?php
/**
 * Dark banner at the top of inner pages.
 *
 * @package reach
 */

$reach_args = wp_parse_args( $args ?? array(), array( 'eyebrow' => '', 'title' => '', 'sub' => '' ) );
?>
<section class="page-hero">
	<div class="container">
		<?php if ( $reach_args['eyebrow'] ) : ?>
			<div class="eyebrow"><?php echo esc_html( $reach_args['eyebrow'] ); ?></div>
		<?php endif; ?>
		<h1><?php echo esc_html( $reach_args['title'] ); ?></h1>
		<?php if ( $reach_args['sub'] ) : ?>
			<p class="page-hero-sub"><?php echo esc_html( $reach_args['sub'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
