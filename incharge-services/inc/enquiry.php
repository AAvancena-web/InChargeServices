<?php
/**
 * Built-in enquiry form handler (used when no form shortcode is set).
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle enquiry submission.
 */
function ics_handle_enquiry() {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$redirect = remove_query_arg( array( 'enquiry', 'ics_form' ), $redirect );
	$anchor   = isset( $_POST['ics_anchor'] ) ? sanitize_key( wp_unslash( $_POST['ics_anchor'] ) ) : 'contact-form';

	$fail = function ( $code ) use ( $redirect, $anchor ) {
		wp_safe_redirect( add_query_arg( array( 'enquiry' => $code, 'ics_form' => $anchor ), $redirect ) . '#' . $anchor );
		exit;
	};

	if ( ! isset( $_POST['ics_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ics_nonce'] ) ), 'ics_enquiry' ) ) {
		$fail( 'error' );
	}

	// Honeypot and minimum fill time checks.
	if ( ! empty( $_POST['ics_website'] ) ) {
		$fail( 'sent' );
	}
	$ts = isset( $_POST['ics_ts'] ) ? absint( $_POST['ics_ts'] ) : 0;
	if ( $ts && ( time() - $ts ) < 3 ) {
		$fail( 'sent' );
	}

	$first   = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
	$last    = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$support = isset( $_POST['support'] ) ? sanitize_text_field( wp_unslash( $_POST['support'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$source  = isset( $_POST['ics_source'] ) ? sanitize_text_field( wp_unslash( $_POST['ics_source'] ) ) : '';

	if ( ! $first || ! $last || ! $phone || ! is_email( $email ) ) {
		$fail( 'invalid' );
	}

	$to      = ics_opt( 'enquiry_to' ) ? ics_opt( 'enquiry_to' ) : get_option( 'admin_email' );
	$subject = sprintf( 'New website enquiry from %s %s', $first, $last );
	$body    = "Name: {$first} {$last}\nPhone: {$phone}\nEmail: {$email}\nSupport: {$support}\nForm: {$source}\nPage: {$redirect}\n\nMessage:\n{$message}\n";
	$headers = array( 'Reply-To: ' . $first . ' ' . $last . ' <' . $email . '>' );

	$sent = wp_mail( $to, $subject, $body, $headers );

	/**
	 * Fires after an enquiry is processed.
	 *
	 * @param array $data Submitted data.
	 * @param bool  $sent Whether the email was sent.
	 */
	do_action( 'ics_enquiry_submitted', compact( 'first', 'last', 'phone', 'email', 'support', 'message', 'source' ), $sent );

	$fail( $sent ? 'sent' : 'error' );
}
add_action( 'admin_post_nopriv_ics_enquiry', 'ics_handle_enquiry' );
add_action( 'admin_post_ics_enquiry', 'ics_handle_enquiry' );

/**
 * Render an enquiry form: shortcode if configured, otherwise the built-in form.
 *
 * @param string $context hero|contact.
 */
function ics_enquiry_form( $context = 'hero' ) {
	$shortcode = 'hero' === $context ? ics_opt( 'hero_form' ) : ics_opt( 'contact_form' );
	if ( $shortcode ) {
		echo '<div class="ics-form ics-form--plugin">' . do_shortcode( $shortcode ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}
	get_template_part( 'template-parts/enquiry-form', null, array( 'context' => $context ) );
}
