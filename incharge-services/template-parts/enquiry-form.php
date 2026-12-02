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
$btn     = __( 'Request My Call Back', 'incharge' );
$support = isset( $args['support'] ) && $args['support'] ? $args['support'] : 'Personal Care';
$chips   = array( 'Personal Care', 'Social Support', 'Community Access', 'Cleaning', 'Gardening', 'Maintenance', 'Decluttering', 'Continence Assessment', 'Not sure yet' );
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
	<input type="hidden" name="ics_nonce" value="<?php echo esc_attr( wp_create_nonce( 'ics_enquiry' ) ); ?>">
	<div class="hp-field" aria-hidden="true">
		<label for="<?php echo esc_attr( $uid ); ?>-website">Website</label>
		<input type="text" id="<?php echo esc_attr( $uid ); ?>-website" name="ics_website" tabindex="-1" autocomplete="off">
	</div>

	<fieldset class="chips">
		<legend><?php esc_html_e( 'What support do you need?', 'incharge' ); ?></legend>
		<?php foreach ( $chips as $i => $chip ) : ?>
			<label class="chip">
				<input type="radio" name="support" value="<?php echo esc_attr( $chip ); ?>" <?php checked( $support, $chip ); ?>>
				<span><?php echo esc_html( $chip ); ?></span>
			</label>
		<?php endforeach; ?>
	</fieldset>

	<div class="form-grid">
		<div class="field">
			<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'Full name (required)', 'incharge' ); ?></label>
			<span class="input-ico"><?php ics_the_icon( 'user' ); ?><input id="<?php echo esc_attr( $uid ); ?>-name" name="full_name" type="text" autocomplete="name" placeholder="<?php esc_attr_e( 'Full name *', 'incharge' ); ?>" required></span>
		</div>
		<div class="field">
			<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>-phone"><?php esc_html_e( 'Phone (required)', 'incharge' ); ?></label>
			<span class="input-ico"><?php ics_the_icon( 'phone' ); ?><input id="<?php echo esc_attr( $uid ); ?>-phone" name="phone" type="tel" autocomplete="tel" placeholder="<?php esc_attr_e( 'Phone *', 'incharge' ); ?>" required></span>
		</div>
		<div class="field">
			<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>-email"><?php esc_html_e( 'Email (required)', 'incharge' ); ?></label>
			<span class="input-ico"><?php ics_the_icon( 'mail' ); ?><input id="<?php echo esc_attr( $uid ); ?>-email" name="email" type="email" autocomplete="email" placeholder="<?php esc_attr_e( 'Email *', 'incharge' ); ?>" required></span>
		</div>
		<div class="field">
			<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>-suburb"><?php esc_html_e( 'Suburb', 'incharge' ); ?></label>
			<span class="input-ico"><?php ics_the_icon( 'pin' ); ?><input id="<?php echo esc_attr( $uid ); ?>-suburb" name="suburb" type="text" autocomplete="address-level2" placeholder="<?php esc_attr_e( 'Suburb', 'incharge' ); ?>"></span>
		</div>
		<div class="field field--full">
			<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>-msg"><?php esc_html_e( 'How can we help?', 'incharge' ); ?></label>
			<textarea id="<?php echo esc_attr( $uid ); ?>-msg" name="message" rows="3" placeholder="<?php esc_attr_e( 'Tell us a little about your situation and preferred times...', 'incharge' ); ?>"></textarea>
		</div>
	</div>
	<button type="submit" class="btn btn--primary btn--block btn--lg">
		<span><?php echo esc_html( $btn ); ?></span><?php ics_the_icon( 'arrow' ); ?>
	</button>
	<p class="form-note"><span class="live-dot" aria-hidden="true"></span><?php esc_html_e( 'Prefer to talk? Call', 'incharge' ); ?>&nbsp;<a href="<?php echo esc_attr( ics_tel() ); ?>"><?php echo esc_html( ics_opt( 'phone' ) ); ?></a></p>
</form>
