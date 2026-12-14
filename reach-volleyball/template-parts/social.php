<?php
/**
 * Footer social icons. Addresses are set in
 * Customize > REACH Homepage & Settings > 10. Social media links.
 * Any left blank is hidden.
 *
 * @package reach
 */

$reach_social = array(
	'instagram' => array(
		'label' => 'Instagram',
		'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4.3" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.6" cy="6.4" r="1.3" fill="currentColor"/></svg>',
	),
	'tiktok'    => array(
		'label' => 'TikTok',
		'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M16.6 2h-3.4v13.4a2.9 2.9 0 1 1-2.9-2.9c.3 0 .6 0 .9.1V9.1a6.4 6.4 0 1 0 5.4 6.3V8.6a8.2 8.2 0 0 0 4.8 1.5V6.7a4.9 4.9 0 0 1-4.8-4.7z"/></svg>',
	),
	'facebook'  => array(
		'label' => 'Facebook',
		'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.3v7A10 10 0 0 0 22 12z"/></svg>',
	),
	'youtube'   => array(
		'label' => 'YouTube',
		'svg'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8zM9.6 15.6V8.4l6.2 3.6-6.2 3.6z"/></svg>',
	),
);

$reach_links = array();
foreach ( $reach_social as $reach_key => $reach_s ) {
	$reach_url = reach_opt( 'social_' . $reach_key );
	if ( $reach_url ) {
		$reach_links[ $reach_key ] = $reach_s + array( 'url' => $reach_url );
	}
}
if ( ! $reach_links ) {
	return;
}
?>
<ul class="social-links" aria-label="<?php esc_attr_e( 'Follow REACH', 'reach' ); ?>">
	<?php foreach ( $reach_links as $reach_key => $reach_s ) : ?>
		<li>
			<a class="social-<?php echo esc_attr( $reach_key ); ?>" href="<?php echo esc_url( $reach_s['url'] ); ?>" target="_blank" rel="noopener me" aria-label="<?php echo esc_attr( sprintf( /* translators: network name */ __( 'REACH on %s', 'reach' ), $reach_s['label'] ) ); ?>">
				<?php echo $reach_s['svg']; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG above. ?>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
