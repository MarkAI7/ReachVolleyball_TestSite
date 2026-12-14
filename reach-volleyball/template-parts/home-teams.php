<?php
/**
 * Homepage: Rep Teams, built from Dashboard > Teams.
 *
 * @package reach
 */

$reach_groups = array( 'girls' => array(), 'boys' => array() );
foreach ( reach_get_people( 'reach_team' ) as $reach_t ) {
	$reach_div                    = 'boys' === get_post_meta( $reach_t->ID, '_reach_division', true ) ? 'boys' : 'girls';
	$reach_groups[ $reach_div ][] = $reach_t;
}
$reach_groups = array_filter( $reach_groups );
if ( ! $reach_groups ) {
	return;
}
$reach_labels = array( 'girls' => __( 'Girls', 'reach' ), 'boys' => __( 'Boys', 'reach' ) );
?>
<section class="section" id="teams">
	<div class="container">
		<div class="section-head reveal">
			<div class="eyebrow"><?php echo esc_html( reach_opt( 'teams_eyebrow' ) ); ?></div>
			<h2><?php echo esc_html( reach_opt( 'teams_title' ) ); ?></h2>
			<p><?php echo esc_html( reach_opt( 'teams_intro' ) ); ?></p>
		</div>

		<?php if ( count( $reach_groups ) > 1 ) : ?>
			<div class="teams-tabs reveal" role="tablist" aria-label="<?php esc_attr_e( 'Team rosters', 'reach' ); ?>">
				<?php $reach_first = true; foreach ( $reach_groups as $reach_key => $reach_list ) : ?>
					<button class="tab-btn" data-target="<?php echo esc_attr( $reach_key ); ?>-teams" aria-selected="<?php echo $reach_first ? 'true' : 'false'; ?>" role="tab"><?php echo esc_html( sprintf( /* translators: Girls/Boys */ __( '%s Teams', 'reach' ), $reach_labels[ $reach_key ] ) ); ?></button>
				<?php $reach_first = false; endforeach; ?>
			</div>
		<?php endif; ?>

		<?php $reach_first = true; foreach ( $reach_groups as $reach_key => $reach_list ) : ?>
			<div class="teams-grid reveal" id="<?php echo esc_attr( $reach_key ); ?>-teams" role="tabpanel" <?php echo $reach_first ? '' : 'hidden'; ?>>
				<?php foreach ( $reach_list as $reach_t ) : ?>
					<div class="team-card">
						<div class="age"><?php echo esc_html( trim( get_post_meta( $reach_t->ID, '_reach_age', true ) . ' ' . $reach_labels[ $reach_key ] ) ); ?></div>
						<h4><?php echo esc_html( get_the_title( $reach_t ) ); ?></h4>
					</div>
				<?php endforeach; ?>
			</div>
		<?php $reach_first = false; endforeach; ?>
	</div>
</section>
