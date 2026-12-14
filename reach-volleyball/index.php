<?php
/**
 * News list, categories, search results and anything else.
 *
 * @package reach
 */

get_header();

if ( is_home() ) {
	$reach_title = get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'News', 'reach' );
} elseif ( is_search() ) {
	/* translators: %s search term */
	$reach_title = sprintf( __( 'Search: %s', 'reach' ), get_search_query() );
} elseif ( is_archive() ) {
	$reach_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$reach_title = __( 'News', 'reach' );
}
get_template_part( 'template-parts/page-hero', null, array( 'eyebrow' => __( 'Latest', 'reach' ), 'title' => $reach_title ) );
?>
<section class="section section--tight">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="news-grid news-grid--list">
				<?php
				while ( have_posts() ) :
					the_post();
					$reach_cat = get_the_category();
					?>
					<article class="news-card">
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="news-thumb" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'reach-card', array( 'alt' => '' ) ); ?></a>
						<?php endif; ?>
						<span class="news-tag"><?php echo esc_html( $reach_cat ? $reach_cat[0]->name : __( 'News', 'reach' ) ); ?></span>
						<div class="news-card-body">
							<div class="news-date"><?php echo esc_html( get_the_date() ); ?></div>
							<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
							<p><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="pagination"><?php echo wp_kses_post( paginate_links() ); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing here yet.', 'reach' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
