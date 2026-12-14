<?php
/**
 * Site footer.
 *
 * @package reach
 */
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-id">
				<div class="footer-brand"><?php echo esc_html( reach_opt( 'footer_brand' ) ); ?></div>
				<?php get_template_part( 'template-parts/social' ); ?>
			</div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-links',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
		<div class="footer-bottom">
			<span><?php echo esc_html( reach_opt( 'footer_copyright' ) ); ?></span>
			<span><?php echo esc_html( reach_opt( 'footer_tagline' ) ); ?></span>
		</div>
	</div>
</footer>

<button class="to-top" aria-label="<?php esc_attr_e( 'Back to top', 'reach' ); ?>">↑</button>

<?php
if ( reach_opt( 'chat_enabled' ) ) {
	get_template_part( 'template-parts/chatbot' );
}
wp_footer();
?>
</body>
</html>
