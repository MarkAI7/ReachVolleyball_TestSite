<?php
/**
 * Chat assistant (AI-ready placeholder).
 *
 * The website talks to:  POST /wp-json/reach/v1/chat  { message, history[] }
 * and gets back:          { reply }
 *
 * Today the reply comes from a few simple keyword answers below.
 * To plug in a real AI later, hook the "reach_chatbot_reply" filter
 * (e.g. from a small plugin) and return the AI's answer. Nothing in the
 * website front end needs to change.
 *
 * @package reach
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the REST route.
 */
function reach_chat_routes() {
	register_rest_route(
		'reach/v1',
		'/chat',
		array(
			'methods'             => 'POST',
			'callback'            => 'reach_chat_respond',
			'permission_callback' => '__return_true',
			'args'                => array(
				'message' => array(
					'type'              => 'string',
					'required'          => true,
					'sanitize_callback' => 'sanitize_textarea_field',
				),
				'history' => array(
					'type'    => 'array',
					'default' => array(),
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'reach_chat_routes' );

/**
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function reach_chat_respond( WP_REST_Request $request ) {
	if ( ! reach_opt( 'chat_enabled' ) ) {
		return new WP_Error( 'reach_chat_off', 'Chat is switched off.', array( 'status' => 403 ) );
	}

	// Simple flood protection: 20 messages per minute per visitor.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x';
	$key = 'reach_chat_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 20 ) {
		return new WP_Error( 'reach_chat_slow', 'Please slow down a little.', array( 'status' => 429 ) );
	}
	set_transient( $key, $n + 1, MINUTE_IN_SECONDS );

	$message = mb_substr( trim( $request['message'] ), 0, 1000 );
	$history = array_slice( (array) $request['history'], -10 );

	$reply = reach_chat_builtin_answer( $message );

	/**
	 * Replace or improve the chat reply (this is where the AI connects later).
	 *
	 * @param string $reply   Reply from the built-in answers.
	 * @param string $message Visitor's message.
	 * @param array  $history Recent messages: [ [ 'role' => 'user'|'bot', 'text' => '...' ], ... ].
	 */
	$reply = apply_filters( 'reach_chatbot_reply', $reply, $message, $history );

	return rest_ensure_response( array( 'reply' => wp_strip_all_tags( (string) $reply ) ) );
}

/**
 * Answer from REACH Club > Chat Answers, or point people to the email.
 *
 * @param string $message Visitor message.
 * @return string
 */
function reach_chat_builtin_answer( $message ) {
	$answer = reach_faq_match( $message );
	if ( $answer ) {
		return $answer;
	}
	if ( preg_match( '/^\s*(hi|hello|hey|good (morning|afternoon|evening))\b/i', $message ) && str_word_count( $message ) <= 4 ) {
		return reach_opt( 'chat_greeting' );
	}
	reach_log_unanswered( $message );
	return reach_chat_fallback();
}

/**
 * "I don't know" reply with the email address filled in.
 *
 * @return string
 */
function reach_chat_fallback() {
	$email = reach_opt( 'chat_email' ) ? reach_opt( 'chat_email' ) : get_option( 'admin_email' );
	$text  = reach_opt( 'chat_fallback' );
	if ( false === strpos( $text, '{email}' ) ) {
		$text .= ' {email}';
	}
	return str_replace( '{email}', $email, $text );
}
