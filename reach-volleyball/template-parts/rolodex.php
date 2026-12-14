<?php
/**
 * News Rolodex: posts stack like cards in a rolodex as you scroll.
 * Add/remove posts with the "Show in Rolodex" box on each post.
 *
 * @package reach
 */

$reach_q     = reach_rolodex_query();
$reach_total = $reach_q->post_count;
$reach_news  = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : '';
?>
<section class="section section--dim rolodex-section" id="news">
	<div class="container">
		<div class="section-head reveal">
			<div class="eyebrow"><?php echo esc_html( reach_opt( 'rolodex_eyebrow' ) ); ?></div>
			<h2><?php echo esc_html( reach_opt( 'rolodex_title' ) ); ?></h2>
			<p><?php echo esc_html( reach_opt( 'rolodex_intro' ) ); ?></p>
		</div>

		<?php if ( $reach_q->have_posts() ) : ?>
			<div class="rolodex" data-rolodex data-speed="<?php echo esc_attr( (float) reach_opt( 'rolodex_speed' ) ); ?>" aria-roledescription="carousel" aria-label="<?php echo esc_attr( reach_opt( 'rolodex_title' ) ); ?>">
				<div class="rolodex-viewport">
				<div class="rolodex-track">
				<?php
				$reach_i = 0;
				while ( $reach_q->have_posts() ) :
					$reach_q->the_post();
					$reach_cat = get_the_category();
					$reach_tag = $reach_cat ? $reach_cat[0]->name : __( 'News', 'reach' );
					?>
					<article class="rolodex-card" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( '%d / %d', $reach_i + 1, $reach_total ) ); ?>">
						<a class="rolodex-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'reach-card', array( 'alt' => '' ) ); ?>
							<?php else : ?>
								<span class="rolodex-placeholder"><?php echo esc_html( mb_substr( $reach_tag, 0, 1 ) ); ?></span>
							<?php endif; ?>
						</a>
						<div class="rolodex-body">
							<div class="rolodex-meta">
								<span class="news-tag"><?php echo esc_html( $reach_tag ); ?></span>
								<span class="rolodex-count"><?php printf( '%02d / %02d', (int) $reach_i + 1, (int) $reach_total ); ?></span>
							</div>
							<div class="news-date"><?php echo esc_html( get_the_date() ); ?></div>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
							<a class="btn btn-dark" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'reach' ); ?> →</a>
						</div>
					</article>
					<?php
					$reach_i++;
				endwhile;
				wp_reset_postdata();
				?>
				</div>
				</div>
				<?php if ( $reach_total > 1 ) : ?>
					<div class="rolodex-controls">
						<button type="button" class="rolodex-btn rolodex-prev" aria-label="<?php esc_attr_e( 'Previous', 'reach' ); ?>">←</button>
						<div class="rolodex-dots<?php echo $reach_total > 8 ? ' rolodex-dots--many' : ''; ?>">
							<?php if ( $reach_total <= 12 ) : ?>
								<?php for ( $reach_d = 0; $reach_d < $reach_total; $reach_d++ ) : ?>
									<button type="button" class="rolodex-dot" aria-label="<?php echo esc_attr( sprintf( /* translators: %d slide number */ __( 'Go to card %d', 'reach' ), $reach_d + 1 ) ); ?>"></button>
								<?php endfor; ?>
							<?php endif; ?>
							<span class="rolodex-of" aria-live="off"><span class="rolodex-cur">1</span> / <?php echo (int) $reach_total; ?></span>
						</div>
						<button type="button" class="rolodex-btn rolodex-pause" aria-label="<?php esc_attr_e( 'Pause', 'reach' ); ?>">❚❚</button>
						<button type="button" class="rolodex-btn rolodex-next" aria-label="<?php esc_attr_e( 'Next', 'reach' ); ?>">→</button>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $reach_news ) : ?>
				<div class="rolodex-foot"><a class="btn btn-outline-dark" href="<?php echo esc_url( $reach_news ); ?>"><?php esc_html_e( 'See all news', 'reach' ); ?></a></div>
			<?php endif; ?>
		<?php else : ?>
			<p class="rolodex-empty">
				<?php esc_html_e( 'No news yet.', 'reach' ); ?>
				<?php if ( current_user_can( 'edit_posts' ) ) : ?>
					<a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php esc_html_e( 'Write your first post', 'reach' ); ?></a>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
</section>
