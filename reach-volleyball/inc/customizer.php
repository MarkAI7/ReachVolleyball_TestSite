<?php
/**
 * Appearance > Customize > "REACH Homepage & Settings".
 * Every text box here has a sensible default, so nothing breaks if left blank.
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register panels, sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function reach_customize_register( $wp_customize ) {
	$d = reach_defaults();

	$wp_customize->add_panel(
		'reach_panel',
		array(
			'title'       => __( 'REACH Homepage & Settings', 'reach' ),
			'description' => __( 'Change the words on your homepage. Click Publish at the top when you are done.', 'reach' ),
			'priority'    => 20,
		)
	);

	$sections = array(
		'reach_hero'     => array( __( '1. Big banner at the top', 'reach' ), array(
			'hero_eyebrow'   => array( 'text', __( 'Small line above the headline', 'reach' ) ),
			'hero_line1'     => array( 'text', __( 'Headline (white)', 'reach' ) ),
			'hero_line2'     => array( 'text', __( 'Headline second line (orange)', 'reach' ) ),
			'hero_lede'      => array( 'textarea', __( 'Paragraph under the headline', 'reach' ) ),
			'hero_btn1_text' => array( 'text', __( 'Yellow button: words', 'reach' ) ),
			'hero_btn1_url'  => array( 'text', __( 'Yellow button: link (e.g. #contact or a full web address)', 'reach' ) ),
			'hero_btn2_text' => array( 'text', __( 'Outline button: words', 'reach' ) ),
			'hero_btn2_url'  => array( 'text', __( 'Outline button: link', 'reach' ) ),
		) ),
		'reach_sections' => array( __( '2. Show or hide homepage sections', 'reach' ), array(
			'show_about'    => array( 'checkbox', __( 'Show "Who we are"', 'reach' ) ),
			'show_programs' => array( 'checkbox', __( 'Show "The pathway / Programs"', 'reach' ) ),
			'show_tryouts'  => array( 'checkbox', __( 'Show "Tryouts"', 'reach' ) ),
			'show_teams'    => array( 'checkbox', __( 'Show "Rep Teams"', 'reach' ) ),
			'show_coaching' => array( 'checkbox', __( 'Show "Coaching Staff"', 'reach' ) ),
		) ),
		'reach_about'    => array( __( '3. Who we are (About)', 'reach' ), array(
			'about_eyebrow' => array( 'text', __( 'Small line above the title', 'reach' ) ),
			'about_title'   => array( 'text', __( 'Title', 'reach' ) ),
			'about_text'    => array( 'textarea', __( 'Paragraph', 'reach' ) ),
			'mission_title' => array( 'text', __( 'Left box: title', 'reach' ) ),
			'mission_text'  => array( 'textarea', __( 'Left box: text', 'reach' ) ),
			'vision_title'  => array( 'text', __( 'Right box: title', 'reach' ) ),
			'vision_text'   => array( 'textarea', __( 'Right box: text', 'reach' ) ),
		) ),
		'reach_programs' => array( __( '4. Programs heading (the cards themselves: REACH Club > Programs)', 'reach' ), array(
			'programs_eyebrow' => array( 'text', __( 'Small line above the title', 'reach' ) ),
			'programs_title'   => array( 'text', __( 'Title', 'reach' ) ),
			'programs_intro'   => array( 'textarea', __( 'Intro sentence', 'reach' ) ),
		) ),
		'reach_tryouts_h' => array( __( '5. Tryouts heading (the tryouts themselves: REACH Club > Tryouts)', 'reach' ), array(
			'tryouts_eyebrow' => array( 'text', __( 'Small line above the title', 'reach' ) ),
			'tryouts_title'   => array( 'text', __( 'Title', 'reach' ) ),
			'tryouts_intro'   => array( 'textarea', __( 'Intro sentence', 'reach' ) ),
		) ),
		'reach_teams_h'  => array( __( '6. Teams heading (the teams themselves: REACH Club > Teams)', 'reach' ), array(
			'teams_eyebrow' => array( 'text', __( 'Season line (e.g. 2026–2027 season)', 'reach' ) ),
			'teams_title'   => array( 'text', __( 'Title', 'reach' ) ),
			'teams_intro'   => array( 'textarea', __( 'Intro sentence', 'reach' ) ),
		) ),
		'reach_coach_h'  => array( __( '7. Coaching heading (the coaches themselves: REACH Club > Coaches)', 'reach' ), array(
			'coaching_eyebrow' => array( 'text', __( 'Small line above the title', 'reach' ) ),
			'coaching_title'   => array( 'text', __( 'Title', 'reach' ) ),
			'coaching_intro'   => array( 'textarea', __( 'Intro sentence', 'reach' ) ),
			'leadership_title' => array( 'text', __( 'Heading above the club leaders', 'reach' ) ),
		) ),
		'reach_rolodex'  => array( __( '8. News Rolodex', 'reach' ), array(
			'rolodex_eyebrow' => array( 'text', __( 'Small line above the title', 'reach' ) ),
			'rolodex_title'   => array( 'text', __( 'Title', 'reach' ) ),
			'rolodex_intro'   => array( 'textarea', __( 'Intro sentence', 'reach' ) ),
			'rolodex_count'   => array( 'number', __( 'How many cards to show (1–50)', 'reach' ) ),
			'rolodex_speed'   => array( 'seconds', __( 'Seconds each card stays before sliding to the next (e.g. 3.5)', 'reach' ) ),
		) ),
		'reach_contact'  => array( __( '9. Contact details, form email & footer', 'reach' ), array(
			'contact_email'    => array( 'email', __( 'Email shown on the website', 'reach' ) ),
			'contact_form_to'  => array( 'email', __( 'Send "Register or ask a question" form messages to', 'reach' ) ),
			'contact_location' => array( 'text', __( 'Location', 'reach' ) ),
			'contact_programs' => array( 'text', __( 'Programs line', 'reach' ) ),
			'footer_brand'     => array( 'text', __( 'Footer: big name on the left', 'reach' ) ),
			'footer_copyright' => array( 'text', __( 'Footer: copyright line', 'reach' ) ),
			'footer_tagline'   => array( 'text', __( 'Footer: tagline on the right', 'reach' ) ),
		) ),
		'reach_social'   => array( __( '10. Social media links (footer icons)', 'reach' ), array(
			'social_instagram' => array( 'url', __( 'Instagram page address (leave blank to hide the icon)', 'reach' ) ),
			'social_tiktok'    => array( 'url', __( 'TikTok page address', 'reach' ) ),
			'social_facebook'  => array( 'url', __( 'Facebook page address', 'reach' ) ),
			'social_youtube'   => array( 'url', __( 'YouTube channel address', 'reach' ) ),
		) ),
		'reach_gallery'  => array( __( '11. Photo Gallery', 'reach' ), array(
			'gallery_approval' => array( 'checkbox', __( 'I want to approve contributor photos before they appear (recommended)', 'reach' ) ),
		) ),
		'reach_chat'     => array( __( '12. Chat assistant', 'reach' ), array(
			'chat_enabled'  => array( 'checkbox', __( 'Show the chat bubble on the website', 'reach' ) ),
			'chat_title'    => array( 'text', __( 'Chat window title', 'reach' ) ),
			'chat_greeting' => array( 'textarea', __( 'First message visitors see', 'reach' ) ),
			'chat_email'    => array( 'email', __( 'Email for questions the chat can\'t answer', 'reach' ) ),
			'chat_fallback' => array( 'textarea', __( 'Reply when the chat has no answer ({email} is replaced by the email above)', 'reach' ) ),
		) ),
	);

	$priority = 10;
	foreach ( $sections as $section_id => $section ) {
		$wp_customize->add_section( $section_id, array( 'title' => $section[0], 'panel' => 'reach_panel', 'priority' => $priority++ ) );
		foreach ( $section[1] as $key => $control ) {
			list( $type, $label ) = $control;
			switch ( $type ) {
				case 'checkbox':
					$sanitize = 'reach_sanitize_checkbox';
					break;
				case 'number':
					$sanitize = 'reach_sanitize_count';
					break;
				case 'seconds':
					$sanitize = 'reach_sanitize_seconds';
					break;
				case 'email':
					$sanitize = 'sanitize_email';
					break;
				case 'url':
					$sanitize = 'esc_url_raw';
					break;
				case 'textarea':
					$sanitize = 'sanitize_textarea_field';
					break;
				default:
					$sanitize = 'sanitize_text_field';
			}
			$wp_customize->add_setting(
				'reach_' . $key,
				array(
					'default'           => $d[ $key ],
					'sanitize_callback' => $sanitize,
				)
			);
			$args = array( 'label' => $label, 'section' => $section_id, 'type' => 'seconds' === $type ? 'number' : $type );
			if ( 'seconds' === $type ) {
				$args['input_attrs'] = array( 'min' => 1.5, 'max' => 20, 'step' => 0.5 );
			}
			if ( 'number' === $type ) {
				$args['input_attrs'] = array( 'min' => 1, 'max' => 50 );
			}
			$wp_customize->add_control( 'reach_' . $key, $args );
		}
	}
}
add_action( 'customize_register', 'reach_customize_register' );

/**
 * @param mixed $v Value.
 * @return int
 */
function reach_sanitize_checkbox( $v ) {
	return $v ? 1 : 0;
}

/**
 * @param mixed $v Value.
 * @return float
 */
function reach_sanitize_seconds( $v ) {
	return max( 1.5, min( 20, round( (float) $v * 2 ) / 2 ) );
}

/**
 * @param mixed $v Value.
 * @return int
 */
function reach_sanitize_count( $v ) {
	return max( 1, min( 50, absint( $v ) ) );
}

/**
 * When a homepage section is opened in the Customizer, scroll the live
 * preview to that part of the page so people see what they are editing.
 */
function reach_customizer_scroll_controls() {
	$map = array(
		'reach_hero'     => 'top',
		'reach_sections' => 'top',
		'reach_about'    => 'about',
		'reach_programs' => 'programs',
		'reach_tryouts_h' => 'tryouts',
		'reach_teams_h'  => 'teams',
		'reach_coach_h'  => 'coaching',
		'reach_rolodex'  => 'news',
		'reach_contact'  => 'contact',
	);
	?>
	<script>
	( function ( api ) {
		var map = <?php echo wp_json_encode( $map ); ?>;
		api.bind( 'ready', function () {
			Object.keys( map ).forEach( function ( id ) {
				if ( ! api.section( id ) ) { return; }
				api.section( id ).expanded.bind( function ( open ) {
					if ( open ) { api.previewer.send( 'reach-scroll', map[ id ] ); }
				} );
			} );
		} );
	} )( wp.customize );
	</script>
	<?php
}
add_action( 'customize_controls_print_footer_scripts', 'reach_customizer_scroll_controls' );

/**
 * Preview side of the scroll helper.
 */
function reach_customizer_scroll_preview() {
	if ( ! is_customize_preview() ) {
		return;
	}
	?>
	<script>
	( function () {
		if ( ! window.wp || ! wp.customize ) { return; }
		wp.customize.bind( 'preview-ready', function () {
			wp.customize.preview.bind( 'reach-scroll', function ( id ) {
				var el = id === 'top' ? document.body : document.getElementById( id );
				if ( el ) { el.scrollIntoView( { behavior: 'smooth', block: 'start' } ); }
			} );
		} );
	} )();
	</script>
	<?php
}
add_action( 'wp_footer', 'reach_customizer_scroll_preview', 99 );
