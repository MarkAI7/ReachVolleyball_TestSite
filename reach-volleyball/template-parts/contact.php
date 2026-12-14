<?php
/**
 * Homepage contact form (emails the address set in the Customizer).
 *
 * @package reach
 */

$reach_state = isset( $_GET['contact'] ) ? sanitize_key( $_GET['contact'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
?>
<section class="section section--dark" id="contact">
	<div class="container contact-grid">
		<div class="reveal">
			<div class="eyebrow"><?php esc_html_e( 'Get in touch', 'reach' ); ?></div>
			<h2><?php esc_html_e( 'Register or ask a question', 'reach' ); ?></h2>
			<p style="margin-top:16px; color:var(--chalk-dim);"><?php esc_html_e( 'Whether you\'re new to REACH or a returning athlete, reach out and our staff will follow up with clinic dates, tryout info, and program placement.', 'reach' ); ?></p>
			<dl class="contact-info">
				<dt><?php esc_html_e( 'Email', 'reach' ); ?></dt>
				<dd><a href="mailto:<?php echo esc_attr( reach_opt( 'contact_email' ) ); ?>"><?php echo esc_html( reach_opt( 'contact_email' ) ); ?></a></dd>
				<dt><?php esc_html_e( 'Location', 'reach' ); ?></dt>
				<dd><?php echo esc_html( reach_opt( 'contact_location' ) ); ?></dd>
				<dt><?php esc_html_e( 'Programs', 'reach' ); ?></dt>
				<dd><?php echo esc_html( reach_opt( 'contact_programs' ) ); ?></dd>
			</dl>
		</div>

		<form id="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="reach_contact">
			<?php wp_nonce_field( 'reach_contact', 'reach_contact_nonce' ); ?>
			<div class="hp-field" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
			<div class="form-two">
				<div class="form-row"><label for="fname"><?php esc_html_e( 'First name', 'reach' ); ?></label><input type="text" id="fname" name="fname" required></div>
				<div class="form-row"><label for="lname"><?php esc_html_e( 'Last name', 'reach' ); ?></label><input type="text" id="lname" name="lname" required></div>
			</div>
			<div class="form-two">
				<div class="form-row"><label for="email"><?php esc_html_e( 'Email', 'reach' ); ?></label><input type="email" id="email" name="email" required></div>
				<div class="form-row">
					<label for="program"><?php esc_html_e( 'Interested in', 'reach' ); ?></label>
					<select id="program" name="program">
						<option>Development Program</option>
						<option>Rep Team Tryouts</option>
						<option>Skills Clinic</option>
						<option>Coaching Opportunities</option>
					</select>
				</div>
			</div>
			<div class="form-row">
				<label for="message"><?php esc_html_e( 'Message', 'reach' ); ?></label>
				<textarea id="message" name="message" required placeholder="<?php esc_attr_e( 'Tell us about your athlete\'s age and experience level', 'reach' ); ?>"></textarea>
			</div>
			<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Send Message', 'reach' ); ?></button>
			<?php if ( 'sent' === $reach_state ) : ?>
				<div class="form-success show"><?php esc_html_e( 'Thanks! Your message was sent. We\'ll be in touch soon.', 'reach' ); ?></div>
			<?php elseif ( 'error' === $reach_state ) : ?>
				<div class="form-success form-error show"><?php esc_html_e( 'Sorry, something went wrong. Please check your details or email us directly.', 'reach' ); ?></div>
			<?php endif; ?>
		</form>
	</div>
</section>
