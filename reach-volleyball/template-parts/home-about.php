<?php
/**
 * Homepage: Who we are. Edit under Customize > REACH Homepage & Settings > 3.
 *
 * @package reach
 */
?>
<section class="section" id="about">
	<div class="container">
		<div class="section-head reveal">
			<div class="eyebrow"><?php echo esc_html( reach_opt( 'about_eyebrow' ) ); ?></div>
			<h2><?php echo esc_html( reach_opt( 'about_title' ) ); ?></h2>
			<?php echo wp_kses_post( wpautop( esc_html( reach_opt( 'about_text' ) ) ) ); ?>
		</div>
		<div class="two-col">
			<?php foreach ( array( 'mission', 'vision' ) as $reach_box ) : ?>
				<?php if ( reach_opt( $reach_box . '_title' ) || reach_opt( $reach_box . '_text' ) ) : ?>
					<div class="mv-card reveal">
						<h3><?php echo esc_html( reach_opt( $reach_box . '_title' ) ); ?></h3>
						<p><?php echo esc_html( reach_opt( $reach_box . '_text' ) ); ?></p>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
