<?php
/**
 * Chat assistant bubble + window. Replies come from /wp-json/reach/v1/chat
 * (see inc/chatbot.php — that is where the AI will be connected later).
 *
 * @package reach
 */
?>
<div class="chatbot" data-chatbot data-greeting="<?php echo esc_attr( reach_opt( 'chat_greeting' ) ); ?>" data-suggestions="<?php echo esc_attr( wp_json_encode( reach_faq_suggestions() ) ); ?>">
	<button class="chat-fab" aria-expanded="false" aria-controls="chat-panel">
		<span class="chat-fab-icon" aria-hidden="true">💬</span>
		<span class="chat-fab-label"><?php echo esc_html( reach_opt( 'chat_title' ) ); ?></span>
	</button>
	<div class="chat-panel" id="chat-panel" role="dialog" aria-label="<?php echo esc_attr( reach_opt( 'chat_title' ) ); ?>" hidden>
		<div class="chat-head">
			<div>
				<strong><?php echo esc_html( reach_opt( 'chat_title' ) ); ?></strong>
				<span class="chat-status"><?php esc_html_e( 'Assistant · Beta', 'reach' ); ?></span>
			</div>
			<button class="chat-close" aria-label="<?php esc_attr_e( 'Close chat', 'reach' ); ?>">✕</button>
		</div>
		<div class="chat-log" aria-live="polite"></div>
		<form class="chat-form">
			<label class="screen-reader-text" for="chat-input"><?php esc_html_e( 'Your message', 'reach' ); ?></label>
			<input id="chat-input" type="text" autocomplete="off" maxlength="1000" placeholder="<?php esc_attr_e( 'Type your question…', 'reach' ); ?>">
			<button type="submit" aria-label="<?php esc_attr_e( 'Send', 'reach' ); ?>">➤</button>
		</form>
	</div>
</div>
