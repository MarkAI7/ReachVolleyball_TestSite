<?php
/**
 * Template Name: Photo Gallery
 *
 * Shows approved contributor photos and, for logged-in members,
 * an "Add your photos" upload box.
 *
 * @package reach
 */

get_header();

$reach_paged  = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );
$reach_photos = new WP_Query(
	array(
		'post_type'      => 'reach_photo',
		'post_status'    => 'publish',
		'posts_per_page' => 24,
		'paged'          => $reach_paged,
	)
);
$reach_up  = isset( $_GET['uploaded'] ) ? sanitize_key( $_GET['uploaded'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$reach_err = isset( $_GET['upload_error'] ) ? sanitize_key( $_GET['upload_error'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'eyebrow' => __( 'From our community', 'reach' ), 'title' => get_the_title() ) );
	?>
	<section class="section section--tight">
		<div class="container">
			<?php if ( trim( get_the_content() ) ) : ?>
				<div class="entry-content gallery-intro"><?php the_content(); ?></div>
			<?php endif; ?>

			<?php if ( $reach_photos->have_posts() ) : ?>
				<div class="photo-grid" data-lightbox>
					<?php
					while ( $reach_photos->have_posts() ) :
						$reach_photos->the_post();
						$reach_full = get_the_post_thumbnail_url( null, 'large' );
						if ( ! $reach_full ) {
							continue;
						}
						?>
						<figure class="photo-item">
							<a href="<?php echo esc_url( $reach_full ); ?>" data-caption="<?php echo esc_attr( get_the_title() ); ?>">
								<?php the_post_thumbnail( 'reach-gallery', array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ) ); ?>
							</a>
							<figcaption><?php the_title(); ?><?php if ( get_the_author() ) : ?> <span><?php echo esc_html( sprintf( /* translators: %s name */ __( 'by %s', 'reach' ), get_the_author() ) ); ?></span><?php endif; ?></figcaption>
						</figure>
					<?php endwhile; ?>
				</div>
				<div class="pagination">
					<?php
					echo wp_kses_post(
						paginate_links(
							array(
								'total'   => $reach_photos->max_num_pages,
								'current' => $reach_paged,
							)
						)
					);
					?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p class="gallery-empty"><?php esc_html_e( 'No photos yet. Be the first to share one!', 'reach' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section section--dim" id="upload">
		<div class="container upload-wrap">
			<div class="section-head">
				<div class="eyebrow"><?php esc_html_e( 'Contributors', 'reach' ); ?></div>
				<h2><?php esc_html_e( 'Add your photos', 'reach' ); ?></h2>
			</div>

			<?php if ( 'pending' === $reach_up ) : ?>
				<div class="notice-box notice-box--ok"><?php esc_html_e( 'Thanks! Your photos were received and will appear once a club admin approves them.', 'reach' ); ?></div>
			<?php elseif ( 'live' === $reach_up ) : ?>
				<div class="notice-box notice-box--ok"><?php esc_html_e( 'Thanks! Your photos are now live in the gallery.', 'reach' ); ?></div>
			<?php elseif ( $reach_err ) : ?>
				<div class="notice-box notice-box--err">
					<?php
					$reach_msgs = array(
						'login'   => __( 'Please log in first.', 'reach' ),
						'expired' => __( 'The page expired. Please try again.', 'reach' ),
						'nofile'  => __( 'Please choose at least one photo.', 'reach' ),
						'type'    => sprintf( __( 'We could not use those files. Please upload JPG, PNG, GIF or WEBP photos under %d MB each.', 'reach' ), REACH_PHOTO_MAX_MB ),
					);
					echo esc_html( isset( $reach_msgs[ $reach_err ] ) ? $reach_msgs[ $reach_err ] : $reach_msgs['expired'] );
					?>
				</div>
			<?php endif; ?>

			<?php if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) : ?>
				<form class="upload-form" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="reach_photo_upload">
					<?php wp_nonce_field( 'reach_photo_upload', 'reach_photo_nonce' ); ?>
					<label class="dropzone">
						<input type="file" name="reach_photos[]" accept="image/jpeg,image/png,image/gif,image/webp" multiple required>
						<span class="dropzone-big"><?php esc_html_e( 'Click to choose photos', 'reach' ); ?></span>
						<span class="dropzone-small"><?php printf( esc_html__( 'Up to %1$d photos, %2$d MB each (JPG, PNG, GIF, WEBP)', 'reach' ), (int) REACH_PHOTO_MAX_FILES, (int) REACH_PHOTO_MAX_MB ); ?></span>
						<span class="dropzone-files" aria-live="polite"></span>
					</label>
					<div class="form-row">
						<label for="reach_caption"><?php esc_html_e( 'Caption (optional)', 'reach' ); ?></label>
						<input type="text" id="reach_caption" name="reach_caption" maxlength="120" placeholder="<?php esc_attr_e( 'e.g. 16U Harmony at Provincials', 'reach' ); ?>">
					</div>
					<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Upload photos', 'reach' ); ?></button>
					<p class="form-note"><?php esc_html_e( 'Only share photos you took or have permission to share. Please don\'t post photos of other people\'s children without their parent\'s OK.', 'reach' ); ?></p>
				</form>
			<?php else : ?>
				<p class="upload-login">
					<?php esc_html_e( 'Club members can share their photos here.', 'reach' ); ?>
					<a class="btn btn-dark" href="<?php echo esc_url( wp_login_url( get_permalink() . '#upload' ) ); ?>"><?php esc_html_e( 'Log in to upload', 'reach' ); ?></a>
				</p>
				<p class="form-note"><?php esc_html_e( 'No account yet? Ask a club admin to add you as a Contributor.', 'reach' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
