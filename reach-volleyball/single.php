<?php
/**
 * Single news post.
 *
 * @package reach
 */

get_header();
while ( have_posts() ) :
	the_post();
	$reach_cat = get_the_category();
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => $reach_cat ? $reach_cat[0]->name : __( 'News', 'reach' ),
			'title'   => get_the_title(),
			'sub'     => get_the_date(),
		)
	);
	?>
	<article class="section section--tight">
		<div class="container container--narrow entry-content">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="entry-image"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<?php the_content(); ?>
			<nav class="post-nav">
				<span><?php previous_post_link( '%link', '← %title' ); ?></span>
				<span><?php next_post_link( '%link', '%title →' ); ?></span>
			</nav>
		</div>
	</article>
	<?php
endwhile;
get_footer();
