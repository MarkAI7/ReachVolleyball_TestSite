<?php
/**
 * "REACH Guide" — a plain-English help page with big buttons for every
 * common job, plus the same shortcuts on the Dashboard.
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Task list used by the guide page and dashboard widget.
 *
 * @return array
 */
function reach_guide_tasks() {
	$gallery = reach_get_gallery_page_url();
	return array(
		array(
			'cap'   => 'edit_posts',
			'title' => __( 'Write a news post', 'reach' ),
			'how'   => __( 'Give it a title, write your text, add a Featured Image (right-hand side), then click Publish. "Show in Rolodex" is ticked for you, so it appears on the homepage automatically.', 'reach' ),
			'btn'   => __( 'Write a post', 'reach' ),
			'url'   => admin_url( 'post-new.php' ),
		),
		array(
			'cap'   => 'edit_posts',
			'title' => __( 'Add or remove posts from the Rolodex', 'reach' ),
			'how'   => __( 'On the Posts list, click the star in the "In Rolodex" column. Gold star = on the homepage. Grey star = hidden from the Rolodex (the post is NOT deleted).', 'reach' ),
			'btn'   => __( 'Open Posts list', 'reach' ),
			'url'   => admin_url( 'edit.php' ),
		),
		array(
			'cap'   => 'edit_others_posts',
			'title' => __( 'Approve gallery photos', 'reach' ),
			'how'   => __( 'Photos sent in by contributors wait here. Click the blue Approve button to put a photo on the website, or Trash to reject it.', 'reach' ),
			'btn'   => __( 'Review photos', 'reach' ),
			'url'   => admin_url( 'edit.php?post_type=reach_photo&post_status=pending' ),
		),
		array(
			'cap'   => 'edit_posts',
			'title' => __( 'Add photos to the gallery yourself', 'reach' ),
			'how'   => __( 'Go to the Gallery page on the website while logged in. Use the "Add your photos" box at the bottom.', 'reach' ),
			'btn'   => __( 'Open Gallery page', 'reach' ),
			'url'   => $gallery ? $gallery : home_url( '/' ),
		),
		array(
			'cap'   => 'edit_pages',
			'title' => __( 'Add, edit or remove a program card', 'reach' ),
			'how'   => __( 'These are the numbered cards in "The pathway" (Development Program, Rep Tryouts…). Each card can link to a page, a news post, a homepage section or any web address. "Position" sets the order and the number.', 'reach' ),
			'btn'   => __( 'Edit programs', 'reach' ),
			'url'   => admin_url( 'edit.php?post_type=reach_program' ),
		),
		array(
			'cap'   => 'edit_pages',
			'title' => __( 'Post a tryout and its sign-up link', 'reach' ),
			'how'   => __( 'Pick the age group, Girls or Boys, Team 1 (required) and up to 2 more teams, then the date, location and the page where your sign-up form is. Set Sign-ups to Closed when it is full. Tip: open the "14U Girls Tryouts (example)" draft to see how it works.', 'reach' ),
			'btn'   => __( 'Edit tryouts', 'reach' ),
			'url'   => admin_url( 'edit.php?post_type=reach_tryout' ),
		),
		array(
			'cap'   => 'edit_pages',
			'title' => __( 'Fine-tune the chat assistant', 'reach' ),
			'how'   => __( 'At the top of Chat Answers: "Test the chat" shows exactly what it would reply. "Questions the chat couldn\'t answer" lists real visitor questions with a one-click "Answer this" button. Unanswered questions get your email (Edit homepage > 12).', 'reach' ),
			'btn'   => __( 'Edit chat answers', 'reach' ),
			'url'   => admin_url( 'edit.php?post_type=reach_faq' ),
		),
		array(
			'cap'   => 'edit_pages',
			'title' => __( 'Read "Register / ask a question" messages', 'reach' ),
			'how'   => __( 'Every message from the homepage form is emailed to the address under Edit homepage > 9, AND saved here, so nothing is lost if email has a hiccup. "Emailed? No" means email isn\'t set up yet.', 'reach' ),
			'btn'   => __( 'Open form messages', 'reach' ),
			'url'   => admin_url( 'edit.php?post_type=reach_message' ),
		),
		array(
			'cap'   => 'edit_pages',
			'title' => __( 'Add, edit or remove a coach', 'reach' ),
			'how'   => __( 'Click a coach\'s name to change their role, bio or photo. Use "Add Coach" for someone new. To remove someone, hover over their name and click Trash. Fill in "Club leadership title" only for leaders like the President.', 'reach' ),
			'btn'   => __( 'Edit coaches', 'reach' ),
			'url'   => admin_url( 'edit.php?post_type=reach_coach' ),
		),
		array(
			'cap'   => 'edit_pages',
			'title' => __( 'Add, edit or remove a team', 'reach' ),
			'how'   => __( 'Each team has a name, an age group (e.g. 16U) and Girls or Boys. Use "Add Team" for a new one, or hover and click Trash to remove one. New season? Change the season line under "Edit homepage" > 6.', 'reach' ),
			'btn'   => __( 'Edit teams', 'reach' ),
			'url'   => admin_url( 'edit.php?post_type=reach_team' ),
		),
		array(
			'cap'   => 'edit_theme_options',
			'title' => __( 'Change About, Mission, Vision or section headings', 'reach' ),
			'how'   => __( 'Opens the homepage editor with a live preview that jumps to the part you are editing. Type your changes, then click Publish.', 'reach' ),
			'btn'   => __( 'Edit About & headings', 'reach' ),
			'url'   => admin_url( 'customize.php?autofocus[section]=reach_about' ),
		),
		array(
			'cap'   => 'edit_theme_options',
			'title' => __( 'Change the menu', 'reach' ),
			'how'   => __( 'Tick a page on the left and click "Add to Menu". Drag items up or down to reorder. Click the little arrow on an item and "Remove" to take it out. Click Save Menu.', 'reach' ),
			'btn'   => __( 'Edit menu', 'reach' ),
			'url'   => admin_url( 'nav-menus.php' ),
		),
		array(
			'cap'   => 'edit_theme_options',
			'title' => __( 'Change homepage words, contact email, or the chat assistant', 'reach' ),
			'how'   => __( 'Open "REACH Homepage & Settings". You see a live preview while you type. Click Publish when happy.', 'reach' ),
			'btn'   => __( 'Edit homepage', 'reach' ),
			'url'   => admin_url( 'customize.php?autofocus[panel]=reach_panel' ),
		),
		array(
			'cap'   => 'create_users',
			'title' => __( 'Let someone upload gallery photos', 'reach' ),
			'how'   => __( 'Add them as a user with the role "Contributor". They can log in and upload photos from the Gallery page; you approve them before they show.', 'reach' ),
			'btn'   => __( 'Add a person', 'reach' ),
			'url'   => admin_url( 'user-new.php' ),
		),
	);
}

/**
 * Render the task cards.
 */
function reach_render_guide_cards() {
	echo '<div class="reach-guide-grid">';
	foreach ( reach_guide_tasks() as $t ) {
		if ( ! current_user_can( $t['cap'] ) ) {
			continue;
		}
		printf(
			'<div class="reach-guide-card"><h3>%s</h3><p>%s</p><a class="button button-primary button-hero" href="%s">%s</a></div>',
			esc_html( $t['title'] ),
			esc_html( $t['how'] ),
			esc_url( $t['url'] ),
			esc_html( $t['btn'] )
		);
	}
	echo '</div>';
}

/**
 * Admin menu item.
 */
function reach_guide_menu() {
	add_menu_page( __( 'REACH Guide', 'reach' ), __( 'REACH Club', 'reach' ), 'edit_posts', 'reach-guide', 'reach_guide_page', 'dashicons-awards', 2 );
	add_submenu_page( 'reach-guide', __( 'REACH Guide', 'reach' ), __( 'Start here (Guide)', 'reach' ), 'edit_posts', 'reach-guide', 'reach_guide_page' );
}
add_action( 'admin_menu', 'reach_guide_menu' );

/**
 * Guide page.
 */
function reach_guide_page() {
	?>
	<div class="wrap reach-guide">
		<h1><?php esc_html_e( 'REACH Website Guide', 'reach' ); ?></h1>
		<p class="reach-guide-lede"><?php esc_html_e( 'Everything you need to run the website. Pick a job below and click its button.', 'reach' ); ?></p>
		<?php reach_render_guide_cards(); ?>
		<h2><?php esc_html_e( 'Good to know', 'reach' ); ?></h2>
		<ul class="reach-guide-tips">
			<li><?php esc_html_e( 'You cannot break the design by writing posts. Worst case, edit the post again or move it to Trash (Trash can be undone for 30 days).', 'reach' ); ?></li>
			<li><?php esc_html_e( 'Featured Images look best as landscape photos (wider than tall), at least 1200 pixels wide.', 'reach' ); ?></li>
			<li><?php esc_html_e( 'The chat bubble answers from your "Chat Answers" list. It is also ready to be connected to an AI assistant later.', 'reach' ); ?></li>
			<li><?php esc_html_e( 'Want a "Tryouts" link in the menu? Appearance > Menus > Custom Links: URL = your site address followed by /#tryouts, Link Text = Tryouts > Add to Menu > Save Menu.', 'reach' ); ?></li>
			<li><?php esc_html_e( 'Want the tryout cards on another page too (e.g. your sign-up page)? Type [reach_tryouts] into that page.', 'reach' ); ?></li>
		</ul>
	</div>
	<?php
}

/**
 * Dashboard widget with the same shortcuts.
 */
function reach_dashboard_widget() {
	wp_add_dashboard_widget( 'reach_quick', __( 'REACH Quick Actions', 'reach' ), 'reach_render_guide_cards' );
	// Move it to the top.
	global $wp_meta_boxes;
	$normal = $wp_meta_boxes['dashboard']['normal']['core'];
	$ours   = array( 'reach_quick' => $normal['reach_quick'] );
	unset( $normal['reach_quick'] );
	$wp_meta_boxes['dashboard']['normal']['core'] = array_merge( $ours, $normal ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
}
add_action( 'wp_dashboard_setup', 'reach_dashboard_widget' );

/**
 * Admin styles for the guide.
 */
function reach_guide_styles() {
	?>
	<style>
		.reach-guide-lede{font-size:16px;max-width:60ch}
		.reach-guide-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px;margin:16px 0 28px}
		.reach-guide-card{background:#fff;border:1px solid #dcdcde;border-top:4px solid #c98a4b;padding:16px 18px 20px;display:flex;flex-direction:column}
		.reach-guide-card h3{margin:0 0 8px;font-size:15px}
		.reach-guide-card p{flex:1;margin:0 0 14px;color:#50575e}
		.reach-guide-card .button-hero{align-self:flex-start;background:#131c26;border-color:#131c26}
		.reach-guide-card .button-hero:hover{background:#c98a4b;border-color:#c98a4b;color:#131c26}
		#reach_quick .reach-guide-grid{grid-template-columns:1fr 1fr;margin:0}
		#reach_quick .button-hero{font-size:13px;min-height:32px;line-height:30px;padding:0 12px}
		.reach-guide-tips li{font-size:14px;margin-bottom:8px;list-style:disc;margin-left:20px}
	</style>
	<?php
}
add_action( 'admin_head', 'reach_guide_styles' );

/**
 * Welcome notice right after activation.
 */
function reach_welcome_notice() {
	if ( ! get_option( 'reach_show_welcome' ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	if ( isset( $_GET['reach_dismiss'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		delete_option( 'reach_show_welcome' );
		return;
	}
	printf(
		'<div class="notice notice-success"><p style="font-size:15px;"><strong>%s</strong> %s</p><p><a class="button button-primary" href="%s">%s</a> <a class="button" href="%s">%s</a></p></div>',
		esc_html__( 'REACH theme is ready!', 'reach' ),
		esc_html__( 'Your Home, News and Gallery pages and your Main Menu have been set up.', 'reach' ),
		esc_url( admin_url( 'admin.php?page=reach-guide&reach_dismiss=1' ) ),
		esc_html__( 'Show me how to use it', 'reach' ),
		esc_url( add_query_arg( 'reach_dismiss', 1 ) ),
		esc_html__( 'Dismiss', 'reach' )
	);
}
add_action( 'admin_notices', 'reach_welcome_notice' );

/**
 * Put "Start here (Guide)" at the top of the REACH Club menu.
 */
function reach_guide_menu_order() {
	global $submenu;
	if ( empty( $submenu['reach-guide'] ) ) {
		return;
	}
	$items = $submenu['reach-guide'];
	usort(
		$items,
		function ( $a, $b ) {
			return ( 'reach-guide' === $b[2] ) - ( 'reach-guide' === $a[2] );
		}
	);
	$submenu['reach-guide'] = $items; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
}
add_action( 'admin_menu', 'reach_guide_menu_order', 999 );
