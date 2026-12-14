<?php
/**
 * Not found.
 *
 * @package reach
 */

get_header();
get_template_part( 'template-parts/page-hero', null, array( 'eyebrow' => '404', 'title' => __( 'Out of bounds', 'reach' ), 'sub' => __( 'That page could not be found.', 'reach' ) ) );
?>
<section class="section section--tight"><div class="container"><a class="btn btn-dark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the homepage', 'reach' ); ?></a></div></section>
<?php
get_footer();
