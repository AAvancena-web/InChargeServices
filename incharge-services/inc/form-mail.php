<?php
/**
 * Branded notification emails and the thank-you page for the theme's three
 * WPForms forms (Enquiry, Referral, Careers application).
 *
 * Recipients, subject, sender and reply-to still come from each form's
 * Notifications settings in WPForms; only the email design changes. If this
 * email can't be sent, WPForms sends its standard one instead. Forms that
 * aren't the theme's are not touched.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Which of the theme's forms this is (enquiry|referral|careers), or ''.
 *
 * @param array $form_data Form data.
 * @return string
 */
function ics_mail_kind( $form_data ) {
	$id = isset( $form_data['id'] ) ? (int) $form_data['id'] : 0;
	if ( ! $id || ! function_exists( 'ics_wpf_form_id' ) ) {
		return '';
	}
	foreach ( array( 'enquiry', 'referral', 'careers' ) as $kind ) {
		if ( ics_wpf_form_id( $kind ) === $id ) {
			return $kind;
		}
	}
	return '';
}

/**
 * Smart tags in notification settings.
 *
 * @param string $text      Text with tags.
 * @param array  $form_data Form data.
 * @param array  $fields    Submitted fields.
 * @return string
 */
function ics_mail_tags( $text, $form_data, $fields ) {
	$text = (string) $text;
	if ( function_exists( 'wpforms_process_smart_tags' ) ) {
		try {
			return (string) wpforms_process_smart_tags( $text, $form_data, $fields, '' );
		} catch ( \Throwable $e ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement
		}
	}
	$text = str_replace( array( '{admin_email}', '{site_name}' ), array( get_option( 'admin_email' ), get_bloginfo( 'name' ) ), $text );
	return preg_replace_callback(
		'/\{field_id="(\d+)"\}/',
		function ( $m ) use ( $fields ) {
			return isset( $fields[ $m[1] ]['value'] ) ? $fields[ $m[1] ]['value'] : '';
		},
		$text
	);
}

/**
 * Value of a field by ID.
 *
 * @param array $fields Fields.
 * @param int   $id     Field ID.
 * @return string
 */
function ics_mail_value( $fields, $id ) {
	return isset( $fields[ $id ]['value'] ) ? trim( (string) $fields[ $id ]['value'] ) : '';
}

/**
 * Email HTML.
 *
 * @param string $kind      enquiry|referral|careers.
 * @param array  $fields    Submitted fields.
 * @param array  $form_data Form data.
 * @return string
 */
function ics_mail_html( $kind, $fields, $form_data ) {
	$ink   = '#1f2833';
	$slate = '#4a5666';
	$muted = '#6a7585';
	$sky   = '#6fb2cb';
	$deep  = '#2a7493';
	$heart = '#e07a68';
	$mist  = '#f4f8fa';
	$line  = '#e3e9ee';
	$font  = "'Plus Jakarta Sans', 'Segoe UI', Helvetica, Arial, sans-serif";
	$serif = "Georgia, 'Times New Roman', serif";

	$map = array(
		'enquiry'  => array( 'label' => 'New enquiry', 'name' => 2, 'phone' => 3, 'email' => 4, 'chip' => 1 ),
		'referral' => array( 'label' => 'New referral', 'name' => 1, 'phone' => 19, 'email' => 20, 'chip' => 0 ),
		'careers'  => array( 'label' => 'New job application', 'name' => 2, 'phone' => 3, 'email' => 4, 'chip' => 1 ),
	);
	$m     = $map[ $kind ];
	$name  = ics_mail_value( $fields, $m['name'] );
	$phone = ics_mail_value( $fields, $m['phone'] );
	$email = ics_mail_value( $fields, $m['email'] );
	$chip  = $m['chip'] ? ics_mail_value( $fields, $m['chip'] ) : '';
	$first = $name ? strtok( $name, ' ' ) : '';

	if ( 'enquiry' === $kind ) {
		$title = $first ? sprintf( '%s would like a call back', $first ) : 'Someone would like a call back';
		$intro = 'A new enquiry came in through the website. Please call back within one business day.';
	} elseif ( 'referral' === $kind ) {
		$referrer = ics_mail_value( $fields, 18 );
		$title    = $name ? sprintf( 'Referral for %s', $name ) : 'A new referral';
		$intro    = $referrer ? sprintf( '%s has referred a participant through the website.', $referrer ) : 'A participant has been referred through the website.';
		$first    = $referrer ? strtok( $referrer, ' ' ) : '';
	} else {
		$title = $name ? sprintf( '%s applied to join the team', $first ) : 'A new job application';
		$intro = 'A new application came in through the Careers page. Résumés are emailed separately.';
	}

	$page_title = isset( $_POST['page_title'] ) ? sanitize_text_field( wp_unslash( $_POST['page_title'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$page_url   = isset( $_POST['page_url'] ) ? esc_url_raw( wp_unslash( $_POST['page_url'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$logo_id    = get_theme_mod( 'custom_logo' );
	$logo       = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : '';
	if ( ! $logo && function_exists( 'ics_img' ) ) {
		$logo = ics_img( '2024/01/cropped-9dd0a556-091b-4f7e-8340-5796bead865b.png' );
	}
	$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );

	// Field rows, with the referral form's section headings.
	$groups = array(
		'ics-group--client'   => 'Client details',
		'ics-group--support'  => 'Support required',
		'ics-group--referrer' => 'Referrer details',
	);
	$rows   = '';
	foreach ( (array) $form_data['fields'] as $fid => $def ) {
		$css = isset( $def['css'] ) ? $def['css'] : '';
		foreach ( $groups as $class => $heading ) {
			if ( false !== strpos( $css, $class ) ) {
				$rows .= '<tr><td style="padding:26px 0 6px;font-family:' . $font . ';font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:' . $deep . ';">' . esc_html( $heading ) . '</td></tr>';
			}
		}
		$value = ics_mail_value( $fields, $fid );
		if ( '' === $value ) {
			continue;
		}
		$label = isset( $fields[ $fid ]['name'] ) && '' !== $fields[ $fid ]['name'] ? $fields[ $fid ]['name'] : ( isset( $def['label'] ) ? $def['label'] : '' );
		if ( 'email' === ( isset( $def['type'] ) ? $def['type'] : '' ) ) {
			$shown = '<a href="mailto:' . esc_attr( $value ) . '" style="color:' . $deep . ';text-decoration:none;font-weight:700;">' . esc_html( $value ) . '</a>';
		} else {
			$shown = nl2br( esc_html( $value ) );
		}
		$rows .= '<tr><td style="padding:14px 0;border-bottom:1px solid ' . $line . ';">'
			. '<div style="font-family:' . $font . ';font-size:12px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:' . $muted . ';margin:0 0 4px;">' . esc_html( $label ) . '</div>'
			. '<div style="font-family:' . $font . ';font-size:16px;line-height:1.55;color:' . $ink . ';">' . $shown . '</div>'
			. '</td></tr>';
	}

	$buttons = '';
	if ( $phone ) {
		$tel      = preg_replace( '/[^0-9+]/', '', $phone );
		$buttons .= '<a href="tel:' . esc_attr( $tel ) . '" style="display:inline-block;margin:0 6px 8px 0;padding:13px 22px;border-radius:10px;background:' . $sky . ';color:' . $ink . ';font-family:' . $font . ';font-size:15px;font-weight:700;text-decoration:none;">&#9742;&nbsp; Call ' . esc_html( $first ? $first : $phone ) . '</a>';
	}
	if ( $email ) {
		$buttons .= '<a href="mailto:' . esc_attr( $email ) . '" style="display:inline-block;margin:0 6px 8px 0;padding:12px 21px;border-radius:10px;border:1px solid rgba(255,255,255,.45);color:#ffffff;font-family:' . $font . ';font-size:15px;font-weight:700;text-decoration:none;">&#9993;&nbsp; Email ' . esc_html( $first ? $first : 'them' ) . '</a>';
	}

	$sent = esc_html( wp_date( 'l j F Y, g:i a' ) );
	$from = $page_title ? ( $page_url ? '<a href="' . esc_url( $page_url ) . '" style="color:' . $deep . ';text-decoration:none;font-weight:700;">' . esc_html( $page_title ) . '</a>' : esc_html( $page_title ) ) : 'the website';

	ob_start();
	?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?php echo esc_html( $m['label'] ); ?></title></head>
<body style="margin:0;padding:0;background:<?php echo esc_attr( $mist ); ?>;">
<div style="display:none;max-height:0;overflow:hidden;"><?php echo esc_html( $title . '. ' . $intro ); ?></div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:<?php echo esc_attr( $mist ); ?>;">
	<tr><td align="center" style="padding:32px 14px;">
		<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:18px;overflow:hidden;border:1px solid <?php echo esc_attr( $line ); ?>;">
			<tr><td style="height:5px;background:<?php echo esc_attr( $heart ); ?>;font-size:0;line-height:0;">&nbsp;</td></tr>
			<tr><td align="center" style="padding:26px 32px 22px;">
				<?php if ( $logo ) : ?><img src="<?php echo esc_url( $logo ); ?>" width="72" alt="<?php echo esc_attr( $site ); ?>" style="display:block;width:72px;height:auto;border:0;"><?php else : ?><span style="font-family:<?php echo esc_attr( $serif ); ?>;font-size:20px;color:<?php echo esc_attr( $ink ); ?>;"><?php echo esc_html( $site ); ?></span><?php endif; ?>
			</td></tr>
			<tr><td style="padding:34px 36px 30px;background:<?php echo esc_attr( $ink ); ?>;">
				<div style="font-family:<?php echo esc_attr( $font ); ?>;font-size:12px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:<?php echo esc_attr( $sky ); ?>;margin:0 0 10px;">&#9829;&nbsp; <?php echo esc_html( $m['label'] ); ?></div>
				<div style="font-family:<?php echo esc_attr( $serif ); ?>;font-size:28px;line-height:1.2;color:#ffffff;margin:0 0 12px;"><?php echo esc_html( $title ); ?></div>
				<div style="font-family:<?php echo esc_attr( $font ); ?>;font-size:15px;line-height:1.6;color:rgba(255,255,255,.8);margin:0 0 <?php echo $chip || $buttons ? '20' : '0'; ?>px;"><?php echo esc_html( $intro ); ?></div>
				<?php if ( $chip ) : ?>
					<div style="margin:0 0 18px;"><span style="display:inline-block;padding:6px 14px;border-radius:999px;background:rgba(111,178,203,.18);border:1px solid rgba(111,178,203,.5);font-family:<?php echo esc_attr( $font ); ?>;font-size:13px;font-weight:700;color:#ffffff;"><?php echo esc_html( $chip ); ?></span></div>
				<?php endif; ?>
				<?php echo $buttons; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
			</td></tr>
			<tr><td style="padding:12px 36px 8px;">
				<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><?php echo $rows; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?></table>
			</td></tr>
			<tr><td style="padding:20px 36px 32px;">
				<div style="padding:16px 18px;border-radius:12px;background:<?php echo esc_attr( $mist ); ?>;font-family:<?php echo esc_attr( $font ); ?>;font-size:13.5px;line-height:1.6;color:<?php echo esc_attr( $slate ); ?>;">
					Sent from <?php echo $from; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?> on <?php echo $sent; // phpcs:ignore WordPress.Security.EscapeOutput ?>.<?php if ( $email ) : ?><br>Reply to this email to answer <?php echo esc_html( $first ? $first : 'them' ); ?> directly.<?php endif; ?>
				</div>
			</td></tr>
		</table>
		<div style="padding:18px 10px 0;font-family:<?php echo esc_attr( $font ); ?>;font-size:12px;line-height:1.6;color:<?php echo esc_attr( $muted ); ?>;"><?php echo esc_html( $site ); ?> &middot; <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:<?php echo esc_attr( $muted ); ?>;"><?php echo esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ); ?></a></div>
	</td></tr>
</table>
</body>
</html>
	<?php
	return (string) ob_get_clean();
}

/**
 * Send the branded email instead of WPForms' standard one for the theme's
 * forms. Returning true lets WPForms send its own email (used as a fallback).
 *
 * @param bool  $send      Whether WPForms should send its email.
 * @param array $fields    Submitted fields.
 * @param array $entry     Raw entry.
 * @param array $form_data Form data.
 * @return bool
 */
function ics_mail_send( $send = true, $fields = array(), $entry = array(), $form_data = array() ) {
	$kind = is_array( $form_data ) ? ics_mail_kind( $form_data ) : '';
	if ( ! $send || ! $kind || ! is_array( $fields ) ) {
		return $send;
	}
	$settings = isset( $form_data['settings'] ) ? $form_data['settings'] : array();
	if ( isset( $settings['notification_enable'] ) && '1' !== (string) $settings['notification_enable'] ) {
		return $send;
	}
	try {
		$html = ics_mail_html( $kind, $fields, $form_data );
		$sent = false;
		foreach ( (array) ( isset( $settings['notifications'] ) ? $settings['notifications'] : array() ) as $n ) {
			$to = array_filter( array_map( 'trim', explode( ',', ics_mail_tags( isset( $n['email'] ) ? $n['email'] : '{admin_email}', $form_data, $fields ) ) ), 'is_email' );
			if ( ! $to ) {
				continue;
			}
			$subject = trim( ics_mail_tags( isset( $n['subject'] ) ? $n['subject'] : '', $form_data, $fields ) );
			$subject = '' !== $subject ? $subject : get_bloginfo( 'name' ) . ': ' . $form_data['settings']['form_title'];
			$name    = trim( ics_mail_tags( isset( $n['sender_name'] ) ? $n['sender_name'] : '', $form_data, $fields ) );
			$address = trim( ics_mail_tags( isset( $n['sender_address'] ) ? $n['sender_address'] : '{admin_email}', $form_data, $fields ) );
			$reply   = trim( ics_mail_tags( isset( $n['replyto'] ) ? $n['replyto'] : '', $form_data, $fields ) );
			$headers = array( 'Content-Type: text/html; charset=UTF-8' );
			if ( is_email( $address ) ) {
				$headers[] = 'From: ' . ( $name ? '"' . str_replace( '"', '', $name ) . '" ' : '' ) . '<' . $address . '>';
			}
			if ( is_email( $reply ) ) {
				$headers[] = 'Reply-To: ' . $reply;
			}
			$sent = wp_mail( $to, wp_specialchars_decode( $subject, ENT_QUOTES ), $html, $headers ) || $sent;
		}
		return $sent ? false : $send;
	} catch ( \Throwable $e ) {
		return $send;
	}
}
add_filter( 'wpforms_entry_email', 'ics_mail_send', 20, 4 );

/**
 * Send the theme's forms to the thank-you page (created if missing).
 */
function ics_thanks_setup() {
	$rev = 1;
	if ( ! function_exists( 'ics_wpf_active' ) || ! ics_wpf_active() || ! current_user_can( 'manage_options' ) || (int) get_option( 'ics_thanks_rev' ) >= $rev ) {
		return;
	}
	try {
		$page = get_page_by_path( 'thank-you' );
		if ( ! $page ) {
			$id = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => 'Thank You',
					'post_name'   => 'thank-you',
				)
			);
			if ( ! $id || is_wp_error( $id ) ) {
				return;
			}
			update_post_meta( $id, '_yoast_wpseo_meta-robots-noindex', '1' );
			$page = get_post( $id );
		}
		foreach ( array( 'enquiry', 'referral', 'careers' ) as $kind ) {
			$id = ics_wpf_form_id( $kind );
			if ( ! $id ) {
				continue;
			}
			$data = json_decode( get_post_field( 'post_content', $id ), true );
			if ( ! is_array( $data ) ) {
				continue;
			}
			$old = isset( $data['settings']['confirmations'][1] ) ? $data['settings']['confirmations'][1] : array();
			$data['settings']['confirmations'][1] = array_merge(
				$old,
				array(
					'name'     => 'Thank-you page',
					'type'     => 'redirect',
					'redirect' => add_query_arg( 'sent', $kind, get_permalink( $page ) ),
				)
			);
			wp_update_post(
				array(
					'ID'           => $id,
					'post_content' => wp_slash( wp_json_encode( $data ) ),
				)
			);
		}
		update_option( 'ics_thanks_rev', $rev, false );
	} catch ( \Throwable $e ) {
		return;
	}
}
add_action( 'admin_init', 'ics_thanks_setup', 30 );

/**
 * Thank-you page content.
 */
function ics_render_thanks() {
	$sent  = isset( $_GET['sent'] ) ? sanitize_key( wp_unslash( $_GET['sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$email = ics_opt( 'email' );
	$copy  = array(
		'enquiry'  => array(
			'title' => "Thank You. We've Got Your Details.",
			'lead'  => 'One of our friendly team will call you within one business day to talk about the support you need. No waitlist, no pressure.',
			'next'  => array(
				array( 'phone', 'We call you back', 'Within one business day, at a time that suits you.' ),
				array( 'heart', 'Free meet & greet', 'We get to know you, your goals and how you like things done.' ),
				array( 'users', 'Support starts', 'A matched, consistent support worker, with no waitlist.' ),
			),
		),
		'referral' => array(
			'title' => 'Thank You for Your Referral.',
			'lead'  => "We'll be in touch within one business day and keep everyone in the loop, with the participant's permission, every step of the way.",
			'next'  => array(
				array( 'phone', 'We make contact', 'Within one business day, with you or the participant.' ),
				array( 'heart', 'Meet & greet', 'We listen first, then tailor a plan around their goals.' ),
				array( 'check-circle', 'Support begins', 'With regular updates for you and the support team.' ),
			),
		),
		'careers'  => array(
			'title' => 'Thank You for Applying.',
			'lead'  => sprintf( "We read every application. If your experience is a good match we'll be in touch to arrange a chat. Please email your résumé to %s if you haven't already.", $email ),
			'next'  => array(
				array( 'mail', 'Send your résumé', sprintf( 'Email it to %s.', $email ) ),
				array( 'phone', 'A friendly chat', 'If it is a good fit, we call to get to know you.' ),
				array( 'users', 'Join the team', 'Screening, training and matching with participants.' ),
			),
		),
	);
	$c = isset( $copy[ $sent ] ) ? $copy[ $sent ] : array(
		'title' => 'Thank You.',
		'lead'  => "We've received your message and will be in touch within one business day.",
		'next'  => $copy['enquiry']['next'],
	);

	get_template_part(
		'template-parts/h3/page-banner',
		null,
		array(
			'title'     => $c['title'],
			'lead'      => $c['lead'],
			'show_form' => false,
			'current'   => __( 'Thank You', 'incharge' ),
		)
	);
	$hub = function_exists( 'ics_page_id_for_layout' ) ? ics_page_id_for_layout( 'services' ) : 0;
	?>
	<section class="section ics-thanks" aria-labelledby="thanks-next">
		<div class="container">
			<header class="section-head section-head--center" data-reveal>
				<span class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span><?php esc_html_e( 'What happens next', 'incharge' ); ?></span>
				<h2 id="thanks-next" class="section-title"><?php esc_html_e( "You're in", 'incharge' ); ?> <span class="hl"><?php esc_html_e( 'Good Hands.', 'incharge' ); ?></span></h2>
			</header>
			<ol class="ics-thanks__steps">
				<?php foreach ( $c['next'] as $i => $step ) : ?>
					<li class="ics-thanks__step" data-reveal style="--d:<?php echo esc_attr( $i * 0.08 ); ?>s">
						<span class="ics-thanks__ico"><?php ics_the_icon( $step[0] ); ?></span>
						<span class="ics-thanks__n"><?php echo esc_html( $i + 1 ); ?></span>
						<strong><?php echo esc_html( $step[1] ); ?></strong>
						<span><?php echo esc_html( $step[2] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ol>
			<div class="ics-thanks__ctas">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span><?php esc_html_e( 'Back to Home', 'incharge' ); ?></span><?php ics_the_icon( 'arrow' ); ?></a>
				<a class="btn btn--outline btn--lg" href="<?php echo esc_url( $hub ? get_permalink( $hub ) : home_url( '/disability-support-services/' ) ); ?>"><span><?php esc_html_e( 'Explore Our Services', 'incharge' ); ?></span></a>
				<a class="btn btn--outline btn--lg" href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><span><?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
			</div>
		</div>
	</section>
	<?php
}
