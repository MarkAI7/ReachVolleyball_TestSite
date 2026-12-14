<?php
/**
 * Homepage.
 *
 * Words in the banner, rolodex and contact areas are edited under
 * Appearance > Customize > REACH Homepage & Settings.
 *
 * @package reach
 */

get_header();
?>

<section class="hero">
	<div class="container hero-grid">
		<div>
			<div class="eyebrow"><?php echo esc_html( reach_opt( 'hero_eyebrow' ) ); ?></div>
			<h1><?php echo esc_html( reach_opt( 'hero_line1' ) ); ?><br><em><?php echo esc_html( reach_opt( 'hero_line2' ) ); ?></em></h1>
			<p class="hero-lede"><?php echo esc_html( reach_opt( 'hero_lede' ) ); ?></p>
			<div class="hero-actions">
				<?php if ( reach_opt( 'hero_btn1_text' ) ) : ?>
					<a href="<?php echo esc_url( reach_link( reach_opt( 'hero_btn1_url' ) ) ); ?>" class="btn btn-primary"><?php echo esc_html( reach_opt( 'hero_btn1_text' ) ); ?></a>
				<?php endif; ?>
				<?php if ( reach_opt( 'hero_btn2_text' ) ) : ?>
					<a href="<?php echo esc_url( reach_link( reach_opt( 'hero_btn2_url' ) ) ); ?>" class="btn btn-outline"><?php echo esc_html( reach_opt( 'hero_btn2_text' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<div class="reach-strip" aria-label="R E A C H values">
			<div><span class="letter">R</span><span class="word">Raise the Bar</span></div>
			<div><span class="letter">E</span><span class="word">Emphasize <br>Technique</span></div>
			<div><span class="letter">A</span><span class="word">Athlete <br>Development</span></div>
			<div><span class="letter">C</span><span class="word">Commitment <br>to Team</span></div>
			<div><span class="letter">H</span><span class="word">Have Fun</span></div>
		</div>
	</div>
</section>

<?php
// Anything written on the "Home" page in the editor shows here, under the banner.
if ( is_page() ) :
	while ( have_posts() ) :
		the_post();
		if ( trim( get_the_content() ) ) :
			?>
			<section class="section section--tight">
				<div class="container entry-content"><?php the_content(); ?></div>
			</section>
			<?php
		endif;
	endwhile;
endif;

if ( reach_opt( 'show_about' ) ) {
	get_template_part( 'template-parts/home', 'about' );
}
get_template_part( 'template-parts/rolodex' );
if ( reach_opt( 'show_programs' ) ) {
	get_template_part( 'template-parts/home', 'programs' );
}
if ( reach_opt( 'show_tryouts' ) ) {
	get_template_part( 'template-parts/home', 'tryouts' );
}
if ( reach_opt( 'show_teams' ) ) {
	get_template_part( 'template-parts/home', 'teams' );
}
if ( reach_opt( 'show_coaching' ) ) {
	get_template_part( 'template-parts/home', 'coaching' );
}
get_template_part( 'template-parts/contact' );

get_footer();
