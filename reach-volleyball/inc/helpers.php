<?php
/**
 * Small helpers shared across the theme.
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default text for every editable setting. Keys match the Customizer.
 *
 * @return array
 */
function reach_defaults() {
	return array(
		'hero_eyebrow'      => 'Markham, Ontario · Est. Club',
		'hero_line1'        => 'REACH for the top.',
		'hero_line2'        => 'Reach your full potential.',
		'hero_lede'         => 'A high-performance volleyball club for athletes aged 8–18 — built on technique, discipline, and a family-first culture. Development program, competitive rep teams, and year-round clinics.',
		'hero_btn1_text'    => 'Register for a Clinic',
		'hero_btn1_url'     => '#contact',
		'hero_btn2_text'    => 'Explore Programs',
		'hero_btn2_url'     => '#programs',
		'show_about'        => 1,
		'show_programs'     => 1,
		'show_teams'        => 1,
		'show_coaching'     => 1,
		'about_eyebrow'     => 'Who we are',
		'about_title'       => 'Built for athletes who want more',
		'about_text'        => 'REACH Volleyball Club is a non-profit organization that helps kids aged 12–18 develop their volleyball skills through intense practice, clinics, and games. Our experienced coaches focus on strengthening and perfecting technique, while fostering a safe environment where athletes build long-lasting relationships and friendships. Through clinics, rep teams, and our development program, athletes get the reps they need to become strong leaders on and off the court.',
		'mission_title'     => 'Our Mission',
		'mission_text'      => 'REACH strives to improve athlete development through the sport of volleyball, embracing an environment where we push our athletes to perform to the best of their abilities — while keeping a family-oriented mindset.',
		'vision_title'      => 'Our Vision',
		'vision_text'       => 'To provide young volleyball players with the physical and mental tools to achieve their goals, by creating a high-performance environment inside a family-oriented atmosphere.',
		'programs_eyebrow'  => 'The pathway',
		'programs_title'    => 'From first touch to rep team',
		'programs_intro'    => 'Every athlete moves through the same progression — fundamentals, evaluation, and competition — regardless of where they start.',
		'step1_title'       => 'Development Program',
		'step1_text'        => 'Geared toward boys and girls aged 8–15. Coaches teach the technical elements of each skill, run drills to reinforce them, and correct athletes as needed, with organized game play to apply what\'s learned and start competing.',
		'step1_meta'        => 'Ages 8–15',
		'step2_title'       => 'Rep Tryouts',
		'step2_text'        => 'Athletes are evaluated across technique, athleticism, and game IQ to place them on the rep team best suited to their current level and long-term development.',
		'step2_meta'        => 'Seasonal · Aug–Sept',
		'step3_title'       => 'Rep Teams',
		'step3_text'        => 'Competitive teams for boys and girls that train and compete throughout the OVA season, coached by our high-performance staff.',
		'step3_meta'        => 'Ages 14–18',
		'teams_eyebrow'     => '2023–2024 season',
		'teams_title'       => 'Rep Teams',
		'teams_intro'       => 'The current season is underway across our girls\' and boys\' programs.',
		'coaching_eyebrow'  => 'High performance staff',
		'coaching_title'    => 'Coaching Staff',
		'coaching_intro'    => 'Coaches at REACH are fully dedicated, putting in the time, effort, and love to build a high-performance culture around every athlete.',
		'leadership_title'  => 'Club Leadership',
		'rolodex_eyebrow'   => 'Latest',
		'rolodex_title'     => 'News & Clinics',
		'rolodex_intro'     => 'Skills clinics, tryout schedules, and season updates from the club.',
		'rolodex_count'     => 6,
		'rolodex_speed'     => 3.5,
		'contact_email'     => 'reach.volleyball.club.canada@reachvolleyball.com',
		'contact_form_to'   => 'reachvolleyballclubcanada@gmail.com',
		'footer_brand'      => 'REACH Volleyball Club',
		'footer_copyright'  => '© 2027 REACH Martech Team',
		'contact_location'  => 'Markham, Ontario — Markham Pan Am Centre',
		'contact_programs'  => 'Development (ages 8–15) · Rep Teams (ages 14–18)',
		'gallery_approval'  => 1,
		'chat_enabled'      => 1,
		'chat_title'        => 'Ask REACH',
		'chat_greeting'     => 'Hi! I\'m the REACH assistant. Ask me about clinics, tryouts, or our programs.',
		'chat_fallback'     => 'Great question! I don\'t have an answer for that yet. Please email us at {email} and someone from REACH will get back to you.',
		'chat_email'        => 'reachvolleyballclubcanada@gmail.com',
		'tryouts_eyebrow'   => 'Join a rep team',
		'tryouts_title'     => 'Tryouts',
		'tryouts_intro'     => 'Find your age group, check which teams are trying out, and sign up.',
		'show_tryouts'      => 1,
		'social_instagram'  => '',
		'social_tiktok'     => '',
		'social_facebook'   => '',
		'social_youtube'    => '',
		'footer_tagline'    => 'Non-profit youth volleyball development & competitive rep program.',
	);
}

/**
 * Get a theme setting (falls back to the default above).
 *
 * @param string $key Setting key.
 * @return mixed
 */
function reach_opt( $key ) {
	$defaults = reach_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'reach_' . $key, $default );
}

/**
 * Turn "#contact" style links into links that also work from inner pages.
 *
 * @param string $url Raw url from settings.
 * @return string
 */
function reach_link( $url ) {
	if ( 0 === strpos( $url, '#' ) && ! is_front_page() ) {
		return home_url( '/' . $url );
	}
	return $url;
}

/**
 * URL of the page using the Photo Gallery template (if any).
 *
 * @return string
 */
function reach_get_gallery_page_url() {
	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => 'template-gallery.php',
			'number'     => 1,
		)
	);
	return $pages ? get_permalink( $pages[0] ) : '';
}
