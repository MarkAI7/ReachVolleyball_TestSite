<?php
/**
 * Regular pages.
 *
 * @package reach
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'title' => get_the_title() ) );
	?>
	<section class="section section--tight">
		<div class="container container--narrow entry-content">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="entry-image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
