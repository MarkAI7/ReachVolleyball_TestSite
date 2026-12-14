<?php
/**
 * Chat Answers: the questions parents, athletes and coaches usually ask,
 * with the answer the chat assistant should give.
 *
 * REACH Club > Chat Answers
 *   Question (title) · Answer · Other ways people ask it · Who asks ·
 *   "Show as a suggested question" tick box
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the type.
 */
function reach_register_faq_type() {
	register_post_type(
		'reach_faq',
		array(
			'labels'          => array(
				'name'          => __( 'Chat Answers', 'reach' ),
				'singular_name' => __( 'Chat Answer', 'reach' ),
				'add_new'       => __( 'Add Question', 'reach' ),
				'add_new_item'  => __( 'Add a Question & Answer', 'reach' ),
				'edit_item'     => __( 'Edit Question & Answer', 'reach' ),
				'all_items'     => __( 'Chat Answers', 'reach' ),
				'not_found'     => __( 'No questions yet. Click "Add Question".', 'reach' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'reach-guide',
			'show_in_rest'    => false,
			'supports'        => array( 'title' ),
			'capability_type' => 'page',
		)
	);
}
add_action( 'init', 'reach_register_faq_type' );

add_filter(
	'enter_title_here',
	function ( $text, $post ) {
		return 'reach_faq' === $post->post_type ? __( 'The question, the way a parent would type it (e.g. When are tryouts?)', 'reach' ) : $text;
	},
	10,
	2
);

/**
 * Audience options.
 *
 * @return array
 */
function reach_faq_audiences() {
	return array( 'parent' => __( 'Parents', 'reach' ), 'athlete' => __( 'Athletes', 'reach' ), 'coach' => __( 'Coaches', 'reach' ) );
}

/**
 * Field box.
 */
add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'reach_faq_details', __( 'Answer', 'reach' ), 'reach_faq_box', 'reach_faq', 'normal', 'high' );
	}
);

/**
 * @param WP_Post $post FAQ.
 */
function reach_faq_box( $post ) {
	wp_nonce_field( 'reach_faq_save', 'reach_faq_nonce' );
	$answer   = get_post_meta( $post->ID, '_reach_answer', true );
	$keywords = get_post_meta( $post->ID, '_reach_keywords', true );
	$who      = (array) get_post_meta( $post->ID, '_reach_audience', true );
	$suggest  = get_post_meta( $post->ID, '_reach_suggest', true );

	reach_field_row( __( 'The answer the chat should give', 'reach' ), '<textarea class="widefat" rows="5" name="reach_answer">' . esc_textarea( $answer ) . '</textarea>', __( 'Keep it short and friendly. Web addresses and email addresses become clickable automatically.', 'reach' ) );
	reach_field_row(
		__( 'Other ways people might ask this (one per line)', 'reach' ),
		'<textarea class="widefat" rows="4" name="reach_keywords" placeholder="' . esc_attr__( "tryout dates\nwhen do tryouts start\nevaluation", 'reach' ) . '">' . esc_textarea( $keywords ) . '</textarea>',
		__( 'Words or short phrases. If a visitor\'s message contains any of these, this answer is used. The more you add, the smarter the chat gets.', 'reach' )
	);
	$boxes = '';
	foreach ( reach_faq_audiences() as $k => $l ) {
		$boxes .= sprintf( '<label style="margin-right:18px;"><input type="checkbox" name="reach_audience[]" value="%s" %s> %s</label>', esc_attr( $k ), checked( in_array( $k, $who, true ), true, false ), esc_html( $l ) );
	}
	reach_field_row( __( 'Who usually asks this? (for your own sorting)', 'reach' ), $boxes );
	reach_field_row(
		__( 'Suggested question', 'reach' ),
		'<label><input type="checkbox" name="reach_suggest" value="1" ' . checked( '1', $suggest, false ) . '> ' . esc_html__( 'Show this as a one-click question when the chat opens (up to 4 are shown)', 'reach' ) . '</label>'
	);
}

/**
 * Save.
 *
 * @param int $post_id Post.
 */
function reach_faq_save( $post_id ) {
	if ( ! isset( $_POST['reach_faq_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['reach_faq_nonce'] ), 'reach_faq_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_reach_answer', isset( $_POST['reach_answer'] ) ? sanitize_textarea_field( wp_unslash( $_POST['reach_answer'] ) ) : '' );
	update_post_meta( $post_id, '_reach_keywords', isset( $_POST['reach_keywords'] ) ? sanitize_textarea_field( wp_unslash( $_POST['reach_keywords'] ) ) : '' );
	$who = isset( $_POST['reach_audience'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['reach_audience'] ) ) : array();
	update_post_meta( $post_id, '_reach_audience', array_values( array_intersect( $who, array_keys( reach_faq_audiences() ) ) ) );
	update_post_meta( $post_id, '_reach_suggest', isset( $_POST['reach_suggest'] ) ? '1' : '0' );
}
add_action( 'save_post_reach_faq', 'reach_faq_save' );

/**
 * Columns.
 */
add_filter(
	'manage_reach_faq_posts_columns',
	function ( $cols ) {
		return array( 'cb' => $cols['cb'], 'title' => __( 'Question', 'reach' ), 'reach_answer' => __( 'Answer', 'reach' ), 'reach_audience' => __( 'Asked by', 'reach' ), 'reach_suggest' => __( 'Suggested', 'reach' ) );
	}
);
add_action(
	'manage_reach_faq_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'reach_answer' === $col ) {
			echo esc_html( wp_trim_words( get_post_meta( $post_id, '_reach_answer', true ), 18 ) );
		} elseif ( 'reach_audience' === $col ) {
			$names = array_intersect_key( reach_faq_audiences(), array_flip( (array) get_post_meta( $post_id, '_reach_audience', true ) ) );
			echo $names ? esc_html( implode( ', ', $names ) ) : '—';
		} elseif ( 'reach_suggest' === $col ) {
			echo '1' === get_post_meta( $post_id, '_reach_suggest', true ) ? '<span style="color:#c98a4b;font-size:18px;">&#9733;</span>' : '';
		}
	},
	10,
	2
);

/* ------------------------------------------------------------------
 * Matching
 * ------------------------------------------------------------------ */

/**
 * Lowercase, strip punctuation, drop filler words, trim endings.
 *
 * @param string $text Text.
 * @return string[]
 */
function reach_faq_tokens( $text ) {
	static $stop = null;
	if ( null === $stop ) {
		$stop = array_flip( explode( ' ', 'a an the and or but is are was were be been am i im me my we our you your he she it its they them their this that these those to of in on at for with from by about as do does did can could would should will shall may might must have has had what when where who whom which why how there here any some much many more most very just so if then than too also not no yes hi hello hey please thanks thank us get go going want need know tell like reach volleyball club' ) );
	}
	$text  = strtolower( remove_accents( $text ) );
	$text  = preg_replace( '/[^a-z0-9\s]+/', ' ', $text );
	$words = preg_split( '/\s+/', trim( $text ) );
	$out   = array();
	foreach ( $words as $w ) {
		if ( '' === $w || isset( $stop[ $w ] ) ) {
			continue;
		}
		if ( strlen( $w ) > 5 ) {
			$w = preg_replace( '/(ing|ed)$/', '', $w );
		}
		if ( preg_match( '/(ch|sh|x)es$/', $w ) ) {
			$w = substr( $w, 0, -2 );
		} elseif ( strlen( $w ) > 3 && preg_match( '/[^s]s$/', $w ) ) {
			$w = substr( $w, 0, -1 );
		}
		$out[ $w ] = true;
	}
	return array_keys( $out );
}

/**
 * Find the best saved answer for a visitor's message.
 *
 * @param string $message Message.
 * @return array { answer, id } – both empty if nothing fits well enough.
 */
function reach_faq_best( $message ) {
	$none = array( 'answer' => '', 'id' => 0 );
	$faqs = get_posts( array( 'post_type' => 'reach_faq', 'post_status' => 'publish', 'numberposts' => 300 ) );
	$msg_tokens = reach_faq_tokens( $message );
	if ( ! $faqs || ! $msg_tokens ) {
		return $none;
	}
	$msg_norm = ' ' . implode( ' ', $msg_tokens ) . ' ';

	$best       = $none;
	$best_score = 0;
	foreach ( $faqs as $faq ) {
		$answer = get_post_meta( $faq->ID, '_reach_answer', true );
		if ( ! $answer ) {
			continue;
		}
		$score   = 0;
		$phrases = array_filter( array_map( 'trim', preg_split( '/[\r\n,]+/', (string) get_post_meta( $faq->ID, '_reach_keywords', true ) ) ) );

		// Keyword / phrase hits are strong signals.
		$faq_tokens = reach_faq_tokens( $faq->post_title );
		foreach ( $phrases as $phrase ) {
			$pt = reach_faq_tokens( $phrase );
			if ( $pt && false !== strpos( $msg_norm, ' ' . implode( ' ', $pt ) . ' ' ) ) {
				$score += 3 + count( $pt );
			}
			$faq_tokens = array_merge( $faq_tokens, $pt );
		}

		// Shared words with the question and keywords.
		$shared = count( array_intersect( $msg_tokens, array_unique( $faq_tokens ) ) );
		$score += $shared;
		// Short messages ("tryouts?") that fully match are good enough.
		if ( $shared && $shared === count( $msg_tokens ) && count( $msg_tokens ) <= 2 ) {
			$score += 1.5;
		}

		if ( $score > $best_score ) {
			$best_score = $score;
			$best       = array( 'answer' => $answer, 'id' => $faq->ID );
		}
	}
	return $best_score >= 2 ? $best : $none;
}

/**
 * @param string $message Message.
 * @return string Answer or ''.
 */
function reach_faq_match( $message ) {
	$best = reach_faq_best( $message );
	return $best['answer'];
}

/* ------------------------------------------------------------------
 * Fine-tuning helpers: unanswered questions + "Test the chat" box
 * ------------------------------------------------------------------ */

/**
 * Remember a question the chat could not answer (last 50, counted).
 *
 * @param string $message Message.
 */
function reach_log_unanswered( $message ) {
	$message = trim( mb_substr( wp_strip_all_tags( $message ), 0, 200 ) );
	if ( '' === $message ) {
		return;
	}
	$log = get_option( 'reach_chat_unanswered', array() );
	$key = md5( strtolower( $message ) );
	if ( isset( $log[ $key ] ) ) {
		$log[ $key ]['count']++;
		$log[ $key ]['last'] = time();
	} else {
		$log[ $key ] = array( 'q' => $message, 'count' => 1, 'last' => time() );
	}
	uasort(
		$log,
		function ( $a, $b ) {
			return $b['last'] - $a['last'];
		}
	);
	update_option( 'reach_chat_unanswered', array_slice( $log, 0, 50, true ), false );
}

/**
 * "Answer this" pre-fills the new question's title.
 */
add_filter(
	'default_title',
	function ( $title, $post ) {
		if ( 'reach_faq' === $post->post_type && isset( $_GET['reach_q'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return sanitize_text_field( wp_unslash( $_GET['reach_q'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
		return $title;
	},
	10,
	2
);

/**
 * When an unanswered question gets an answer, take it off the list.
 */
add_action(
	'save_post_reach_faq',
	function ( $post_id, $post ) {
		if ( 'publish' !== $post->post_status ) {
			return;
		}
		$log = get_option( 'reach_chat_unanswered', array() );
		$key = md5( strtolower( trim( $post->post_title ) ) );
		if ( isset( $log[ $key ] ) ) {
			unset( $log[ $key ] );
			update_option( 'reach_chat_unanswered', $log, false );
		}
	},
	20,
	2
);

/**
 * Remove one entry from the unanswered list.
 */
add_action(
	'admin_post_reach_unanswered_remove',
	function () {
		$key = isset( $_GET['k'] ) ? sanitize_key( $_GET['k'] ) : '';
		check_admin_referer( 'reach_unanswered_' . $key );
		if ( current_user_can( 'edit_pages' ) ) {
			$log = get_option( 'reach_chat_unanswered', array() );
			unset( $log[ $key ] );
			update_option( 'reach_chat_unanswered', $log, false );
		}
		wp_safe_redirect( admin_url( 'edit.php?post_type=reach_faq' ) );
		exit;
	}
);

/**
 * "Test the chat" (admin only): which answer would the chat give?
 */
add_action(
	'wp_ajax_reach_chat_test',
	function () {
		check_ajax_referer( 'reach_chat_test' );
		if ( ! current_user_can( 'edit_pages' ) ) {
			wp_send_json_error();
		}
		$q    = isset( $_POST['q'] ) ? sanitize_text_field( wp_unslash( $_POST['q'] ) ) : '';
		$best = reach_faq_best( $q );
		if ( $best['id'] ) {
			wp_send_json_success(
				array(
					'reply'   => $best['answer'],
					'matched' => get_the_title( $best['id'] ),
					'edit'    => get_edit_post_link( $best['id'], 'raw' ),
				)
			);
		}
		wp_send_json_success(
			array(
				'reply' => reach_chat_fallback(),
				'add'   => admin_url( 'post-new.php?post_type=reach_faq&reach_q=' . rawurlencode( $q ) ),
			)
		);
	}
);

/**
 * The fine-tuning panel shown above the Chat Answers list.
 */
function reach_faq_tuning_panel() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-reach_faq' !== $screen->id || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$log = get_option( 'reach_chat_unanswered', array() );
	?>
	<div class="reach-tune">
		<div class="reach-tune-box">
			<h2><?php esc_html_e( '1. Test the chat', 'reach' ); ?></h2>
			<p><?php esc_html_e( 'Type a question like a parent would. You\'ll see exactly what the chat answers, and which entry it used.', 'reach' ); ?></p>
			<form id="reach-test-form">
				<input type="text" id="reach-test-q" class="regular-text" placeholder="<?php esc_attr_e( 'e.g. is there a sibling discount?', 'reach' ); ?>" style="width:70%;">
				<button class="button button-primary"><?php esc_html_e( 'Ask', 'reach' ); ?></button>
			</form>
			<div id="reach-test-out" class="reach-test-out" hidden></div>
		</div>
		<div class="reach-tune-box">
			<h2><?php esc_html_e( '2. Questions the chat couldn\'t answer', 'reach' ); ?></h2>
			<?php if ( ! $log ) : ?>
				<p><?php esc_html_e( 'None yet. When a visitor asks something the chat can\'t answer, it shows up here so you can add an answer with one click.', 'reach' ); ?></p>
			<?php else : ?>
				<table class="widefat striped">
					<tbody>
					<?php foreach ( $log as $k => $row ) : ?>
						<tr>
							<td><strong><?php echo esc_html( $row['q'] ); ?></strong><br><span class="description"><?php echo esc_html( sprintf( /* translators: 1 count 2 time */ __( 'Asked %1$d× · last %2$s ago', 'reach' ), $row['count'], human_time_diff( $row['last'] ) ) ); ?></span></td>
							<td style="text-align:right;white-space:nowrap;">
								<a class="button button-primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=reach_faq&reach_q=' . rawurlencode( $row['q'] ) ) ); ?>"><?php esc_html_e( 'Answer this', 'reach' ); ?></a>
								<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=reach_unanswered_remove&k=' . $k ), 'reach_unanswered_' . $k ) ); ?>"><?php esc_html_e( 'Ignore', 'reach' ); ?></a>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				<p class="description"><?php esc_html_e( 'Tip: if a question is just another way of asking something you already answered, open that answer instead and add the visitor\'s words under "Other ways people might ask this".', 'reach' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<style>
		.reach-tune{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin:16px 0 8px}
		@media (max-width:1100px){.reach-tune{grid-template-columns:1fr}}
		.reach-tune-box{background:#fff;border:1px solid #dcdcde;border-top:4px solid #c98a4b;padding:4px 18px 16px}
		.reach-tune-box h2{font-size:15px}
		.reach-test-out{margin-top:12px;padding:12px 14px;background:#f6f7f7;border-left:4px solid #c98a4b}
		.reach-test-out.is-miss{border-left-color:#d63638}
	</style>
	<script>
	document.getElementById('reach-test-form').addEventListener('submit', function (e) {
		e.preventDefault();
		var q = document.getElementById('reach-test-q').value.trim(), out = document.getElementById('reach-test-out');
		if (!q) return;
		var body = new FormData();
		body.append('action', 'reach_chat_test');
		body.append('_ajax_nonce', <?php echo wp_json_encode( wp_create_nonce( 'reach_chat_test' ) ); ?>);
		body.append('q', q);
		fetch(ajaxurl, { method: 'POST', body: body, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (res) {
			var d = res.data || {}; out.hidden = false; out.textContent = '';
			var p1 = document.createElement('p'); p1.innerHTML = '<strong>Chat would say:</strong> '; p1.appendChild(document.createTextNode(d.reply || ''));
			var p2 = document.createElement('p'), a = document.createElement('a');
			if (d.matched) {
				out.classList.remove('is-miss');
				p2.appendChild(document.createTextNode('Used the answer for: "' + d.matched + '" — '));
				a.href = d.edit; a.textContent = 'edit that answer';
			} else {
				out.classList.add('is-miss');
				p2.appendChild(document.createTextNode('No answer matched, so it gave your email. — '));
				a.href = d.add; a.textContent = 'add an answer for this question'; a.className = 'button button-primary';
			}
			p2.appendChild(a); out.appendChild(p1); out.appendChild(p2);
		});
	});
	</script>
	<?php
}
add_action( 'admin_notices', 'reach_faq_tuning_panel' );

/**
 * Up to 4 suggested questions for the chat window.
 *
 * @return string[]
 */
function reach_faq_suggestions() {
	$posts = get_posts(
		array(
			'post_type'   => 'reach_faq',
			'post_status' => 'publish',
			'numberposts' => 4,
			'meta_key'    => '_reach_suggest',
			'meta_value'  => '1',
			'orderby'     => 'menu_order date',
			'order'       => 'ASC',
		)
	);
	return wp_list_pluck( $posts, 'post_title' );
}

/**
 * Starter questions (written once, then fully editable).
 */
function reach_seed_faqs() {
	if ( get_option( 'reach_faqs_seeded' ) ) {
		return;
	}
	update_option( 'reach_faqs_seeded', 1 );
	if ( get_posts( array( 'post_type' => 'reach_faq', 'post_status' => 'any', 'numberposts' => 1 ) ) ) {
		return;
	}
	$email = reach_opt( 'chat_email' );
	$faqs  = array(
		array( 'When are rep tryouts?', 'Rep tryouts usually run in August and September for ages 14–18. Dates, times and the sign-up button for each age group are in the Tryouts section on our homepage.', "tryout\ntryouts\nrep team\nevaluation\nmake the team", array( 'parent', 'athlete' ), 1 ),
		array( 'How do I register for a clinic?', 'Our skills clinics are posted in the News section on the homepage. To register, use the contact form at the bottom of the homepage and we will follow up with details and payment.', "clinic\nclinics\nskills session\ncamp\nregister clinic", array( 'parent', 'athlete' ), 1 ),
		array( 'What age can my child start?', 'Our Development Program welcomes boys and girls aged 8–15, no experience needed. Coaches teach every skill step by step, then apply it in organized game play.', "beginner\nnew to volleyball\nyoung\nage\njoin\nmy child\nmy son\nmy daughter\nkids\nstart playing\ndevelopment program", array( 'parent' ), 1 ),
		array( 'How much does it cost?', 'Fees depend on the program and season. Send us a message through the contact form and we will send you the current fees and any payment options.', "cost\nprice\nfee\nfees\nhow much\npayment", array( 'parent' ), 1 ),
		array( 'Where do you practice?', 'We train in Markham, Ontario, mainly at the Markham Pan Am Centre. Each team gets its practice schedule from its coach.', "where\nlocation\naddress\ngym\npractice location\nvenue", array( 'parent', 'athlete' ), 0 ),
		array( 'What should my athlete bring?', 'Indoor court shoes, knee pads, comfortable athletic clothes and a full water bottle. Please arrive 10 minutes early.', "bring\nwear\nshoes\nknee pads\nequipment\nwhat to bring", array( 'parent', 'athlete' ), 0 ),
		array( 'How do I become a coach at REACH?', 'We are always happy to hear from coaches. Choose "Coaching Opportunities" in the contact form on the homepage and tell us about your experience and certifications.', "coach\ncoaching job\nvolunteer\nassistant coach\nnccp", array( 'coach' ), 0 ),
		array( 'How do I share photos in the gallery?', 'Go to the Gallery page in the menu and log in. If you don\'t have an account yet, ask a club admin to add you as a Contributor.', "photo\nphotos\npicture\ngallery\nupload", array( 'parent', 'athlete', 'coach' ), 0 ),
		array( 'How do I contact the club?', 'You can email us at ' . $email . ' or use the contact form on the homepage.', "contact\nemail\nphone\ntalk to someone", array( 'parent', 'athlete', 'coach' ), 0 ),
	);
	foreach ( $faqs as $i => $f ) {
		$id = wp_insert_post( array( 'post_type' => 'reach_faq', 'post_status' => 'publish', 'post_title' => $f[0], 'menu_order' => $i ) );
		if ( $id ) {
			update_post_meta( $id, '_reach_answer', $f[1] );
			update_post_meta( $id, '_reach_keywords', $f[2] );
			update_post_meta( $id, '_reach_audience', $f[3] );
			update_post_meta( $id, '_reach_suggest', $f[4] ? '1' : '0' );
		}
	}
}
