<?php
/**
 * Built-in enquiry form.
 *
 * @package incharge
 */

$context = isset( $args['context'] ) ? $args['context'] : 'hero';
$anchor  = 'hero' === $context ? 'hero-form' : 'contact-form';
$uid     = 'f-' . $context;
$status  = isset( $_GET['enquiry'], $_GET['ics_form'] ) && sanitize_key( wp_unslash( $_GET['ics_form'] ) ) === $anchor ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$btn     = 'hero' === $context ? __( 'Request a call back', 'incharge' ) : __( 'Send my enquiry', 'incharge' );
?>
<form class="ics-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate data-ics-form>
	<?php if ( 'sent' === $status ) : ?>
		<div class="form-alert form-alert--success" role="status">
			<?php ics_the_icon( 'check-circle' ); ?>
			<div><strong><?php esc_html_e( 'Thank you, your enquiry is in.', 'incharge' ); ?></strong> <?php esc_html_e( 'A member of our team will call you back within one business day.', 'incharge' ); ?></div>
		</div>
	<?php elseif ( 'invalid' === $status || 'error' === $status ) : ?>
		<div class="form-alert form-alert--error" role="alert">
			<div><strong><?php esc_html_e( 'Something went wrong.', 'incharge' ); ?></strong> <?php printf( esc_html__( 'Please check your details and try again, or call us on %s.', 'incharge' ), esc_html( ics_opt( 'phone' ) ) ); ?></div>
		</div>
	<?php endif; ?>

	<input type="hidden" name="action" value="ics_enquiry">
	<input type="hidden" name="ics_anchor" value="<?php echo esc_attr( $anchor ); ?>">
	<input type="hidden" name="ics_source" value="<?php echo esc_attr( $context ); ?>">
	<input type="hidden" name="ics_ts" value="<?php echo esc_attr( time() ); ?>">
	<?php wp_nonce_field( 'ics_enquiry', 'ics_nonce' ); ?>
	<div class="hp-field" aria-hidden="true">
		<label for="<?php echo esc_attr( $uid ); ?>-website">Website</label>
		<input type="text" id="<?php echo esc_attr( $uid ); ?>-website" name="ics_website" tabindex="-1" autocomplete="off">
	</div>

	<div class="form-grid">
		<div class="field">
			<label for="<?php echo esc_attr( $uid ); ?>-first"><?php esc_html_e( 'First name', 'incharge' ); ?> <span class="req">*</span></label>
			<input id="<?php echo esc_attr( $uid ); ?>-first" name="first_name" type="text" autocomplete="given-name" placeholder="Jane" required>
		</div>
		<div class="field">
			<label for="<?php echo esc_attr( $uid ); ?>-last"><?php esc_html_e( 'Last name', 'incharge' ); ?> <span class="req">*</span></label>
			<input id="<?php echo esc_attr( $uid ); ?>-last" name="last_name" type="text" autocomplete="family-name" placeholder="Smith" required>
		</div>
		<div class="field">
			<label for="<?php echo esc_attr( $uid ); ?>-phone"><?php esc_html_e( 'Phone', 'incharge' ); ?> <span class="req">*</span></label>
			<input id="<?php echo esc_attr( $uid ); ?>-phone" name="phone" type="tel" autocomplete="tel" placeholder="0400 000 000" required>
		</div>
		<div class="field">
			<label for="<?php echo esc_attr( $uid ); ?>-email"><?php esc_html_e( 'Email', 'incharge' ); ?> <span class="req">*</span></label>
			<input id="<?php echo esc_attr( $uid ); ?>-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required>
		</div>
		<div class="field field--full">
			<label for="<?php echo esc_attr( $uid ); ?>-support"><?php esc_html_e( 'Support you are after', 'incharge' ); ?></label>
			<div class="select-wrap">
				<select id="<?php echo esc_attr( $uid ); ?>-support" name="support">
					<option value=""><?php esc_html_e( 'Please choose...', 'incharge' ); ?></option>
					<?php foreach ( ics_support_options() as $opt ) : ?>
						<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php ics_the_icon( 'chevron' ); ?>
			</div>
		</div>
		<div class="field field--full">
			<label for="<?php echo esc_attr( $uid ); ?>-msg"><?php esc_html_e( 'How can we help?', 'incharge' ); ?></label>
			<textarea id="<?php echo esc_attr( $uid ); ?>-msg" name="message" rows="<?php echo 'hero' === $context ? 3 : 4; ?>" placeholder="<?php esc_attr_e( 'A short note about your situation, suburb and preferred times.', 'incharge' ); ?>"></textarea>
		</div>
	</div>
	<button type="submit" class="btn btn--primary btn--block btn--lg">
		<span><?php echo esc_html( $btn ); ?></span><?php ics_the_icon( 'arrow' ); ?>
	</button>
	<p class="form-note"><?php ics_the_icon( 'shield' ); ?><?php esc_html_e( 'No obligation. Your details stay private and are only used to contact you about support.', 'incharge' ); ?></p>
</form>
