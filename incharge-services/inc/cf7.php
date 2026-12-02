<?php
/**
 * Contact Form 7 integration.
 *
 * When Contact Form 7 is active the theme creates three forms the first time
 * an administrator visits the dashboard (Enquiry, Referral, Careers
 * application) with markup that matches the design. Their IDs are stored in
 * options, so editing the forms in Contact > Contact Forms is safe. If
 * Contact Form 7 is not active, the enquiry form falls back to the theme's
 * built-in handler.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is Contact Form 7 available?
 *
 * @return bool
 */
function ics_cf7_active() {
	return class_exists( 'WPCF7_ContactForm' );
}

/**
 * Form definitions.
 *
 * @return array
 */
function ics_cf7_definitions() {
	$tel   = ics_tel();
	$phone = ics_opt( 'phone' );
	$note  = '<p class="form-note"><span class="live-dot" aria-hidden="true"></span>Prefer to talk? Call&nbsp;<a href="' . $tel . '">' . $phone . '</a></p>';
	$yn    = '"Yes" "No" "Maybe"';

	return array(
		'enquiry'  => array(
			'title'   => 'In Charge: Enquiry',
			'subject' => 'New enquiry: [support] for [full-name]',
			'form'    => implode(
				"\n",
				array(
					'<fieldset class="chips"><legend>What support do you need?</legend>[radio support use_label_element default:shortcode_attr "Personal Care" "Social Support" "Community Access" "Cleaning" "Gardening" "Maintenance" "Decluttering" "Continence Assessment" "Not sure yet"]</fieldset>',
					'<div class="form-grid">',
					'<div class="field ics-ico ics-ico--user"><label><span class="screen-reader-text">Full name (required)</span>[text* full-name autocomplete:name placeholder "Full name *"]</label></div>',
					'<div class="field ics-ico ics-ico--phone"><label><span class="screen-reader-text">Phone (required)</span>[tel* phone autocomplete:tel placeholder "Phone *"]</label></div>',
					'<div class="field ics-ico ics-ico--mail"><label><span class="screen-reader-text">Email (required)</span>[email* email autocomplete:email placeholder "Email *"]</label></div>',
					'<div class="field ics-ico ics-ico--pin"><label><span class="screen-reader-text">Suburb</span>[text suburb autocomplete:address-level2 placeholder "Suburb"]</label></div>',
					'<div class="field field--full"><label><span class="screen-reader-text">How can we help?</span>[textarea message x3 placeholder "Tell us a little about your situation and preferred times..."]</label></div>',
					'</div>',
					'[hidden source default:shortcode_attr]',
					'[submit class:btn class:btn--primary class:btn--block class:btn--lg "Request My Call Back"]',
					$note,
				)
			),
			'body'    => "Support: [support]\nName: [full-name]\nPhone: [phone]\nEmail: [email]\nSuburb: [suburb]\nForm: [source]\n\nMessage:\n[message]\n\n--\nSent from [_site_title] ([_url])",
		),
		'referral' => array(
			'title'   => 'In Charge: Referral',
			'subject' => 'New referral: [client-name]',
			'form'    => implode(
				"\n",
				array(
					'<p class="form-group-title"><span>1</span>Client details</p>',
					'<div class="form-grid">',
					'<div class="field"><label><span class="field-label">Client name *</span>[text* client-name autocomplete:name]</label></div>',
					'<div class="field"><label><span class="field-label">Client email</span>[email client-email]</label></div>',
					'<div class="field field--full"><label><span class="field-label">Client address *</span>[text* client-address autocomplete:street-address]</label></div>',
					'<div class="field"><label><span class="field-label">Client diagnosis</span>[text client-diagnosis]</label></div>',
					'<div class="field"><label><span class="field-label">Client mobility</span>[text client-mobility]</label></div>',
					'</div>',
					'<fieldset class="chips"><legend>Client gender</legend>[checkbox client-gender exclusive use_label_element "Male" "Female" "Other"]</fieldset>',
					'<div class="field field--full"><label><span class="field-label">Client goals</span>[textarea client-goals x3]</label></div>',
					'<p class="form-group-title"><span>2</span>Support required</p>',
					'<fieldset class="chips"><legend>Core services</legend>[checkbox core-services use_label_element "Personal Care" "In Home Support" "Community Access and Special Support"]</fieldset>',
					'<fieldset class="chips"><legend>Domestic services</legend>[checkbox domestic-services use_label_element "Cleaning" "Gardening" "Maintenance" "Decluttering"]</fieldset>',
					'<fieldset class="chips"><legend>Other assessment</legend>[checkbox other-services use_label_element "Continence Assessment"]</fieldset>',
					'<div class="field field--full"><label><span class="field-label">Days, times and number of hours support is required</span>[text support-hours]</label></div>',
					'<div class="chips-grid">',
					'<fieldset class="chips"><legend>Mobility support required?</legend>[checkbox mobility-support exclusive use_label_element ' . $yn . ']</fieldset>',
					'<fieldset class="chips"><legend>Personal care required?</legend>[checkbox personal-care exclusive use_label_element ' . $yn . ']</fieldset>',
					'<fieldset class="chips"><legend>Medication support needs?</legend>[checkbox medication-support exclusive use_label_element ' . $yn . ']</fieldset>',
					'<fieldset class="chips"><legend>Vehicle required by the care worker?</legend>[checkbox vehicle exclusive use_label_element ' . $yn . ']</fieldset>',
					'</div>',
					'<p class="form-group-title"><span>3</span>Referrer details</p>',
					'<div class="form-grid">',
					'<div class="field"><label><span class="field-label">Referrer name</span>[text referrer-name autocomplete:name]</label></div>',
					'<div class="field"><label><span class="field-label">Phone number</span>[tel referrer-phone autocomplete:tel]</label></div>',
					'<div class="field"><label><span class="field-label">Email *</span>[email* referrer-email autocomplete:email]</label></div>',
					'<div class="field"><label><span class="field-label">Address</span>[text referrer-address]</label></div>',
					'<div class="field field--full"><label><span class="field-label">Special request or other information</span>[textarea special-request x3]</label></div>',
					'<div class="field field--full"><label><span class="field-label">Anything else to add?</span>[textarea anything-else x2]</label></div>',
					'</div>',
					'<div class="consent">[acceptance consent]<strong>Participant consent *</strong> I agree this participant has provided their verbal or written consent for this referral.[/acceptance]</div>',
					'[hidden source default:shortcode_attr]',
					'[submit class:btn class:btn--primary class:btn--block class:btn--lg "Send Referral"]',
					$note,
				)
			),
			'body'    => "CLIENT\nName: [client-name]\nEmail: [client-email]\nAddress: [client-address]\nDiagnosis: [client-diagnosis]\nMobility: [client-mobility]\nGender: [client-gender]\nGoals: [client-goals]\n\nSUPPORT REQUIRED\nCore services: [core-services]\nDomestic services: [domestic-services]\nOther: [other-services]\nDays, times and hours: [support-hours]\nMobility support: [mobility-support]\nPersonal care: [personal-care]\nMedication support: [medication-support]\nVehicle required: [vehicle]\n\nREFERRER\nName: [referrer-name]\nPhone: [referrer-phone]\nEmail: [referrer-email]\nAddress: [referrer-address]\nSpecial request: [special-request]\nAnything else: [anything-else]\n\nParticipant consent confirmed.\n\n--\nSent from [_site_title] ([_url])",
			'reply'   => '[referrer-email]',
		),
		'careers'  => array(
			'title'   => 'In Charge: Careers application',
			'subject' => 'New application: [position] from [full-name]',
			'form'    => implode(
				"\n",
				array(
					'<fieldset class="chips"><legend>Position *</legend>[radio position use_label_element default:1 "Support Worker" "Domestic Worker" "Either"]</fieldset>',
					'<div class="form-grid">',
					'<div class="field"><label><span class="field-label">Full name *</span>[text* full-name autocomplete:name]</label></div>',
					'<div class="field"><label><span class="field-label">Phone *</span>[tel* phone autocomplete:tel]</label></div>',
					'<div class="field"><label><span class="field-label">Email *</span>[email* email autocomplete:email]</label></div>',
					'<div class="field"><label><span class="field-label">Suburb</span>[text suburb autocomplete:address-level2]</label></div>',
					'<div class="field field--full"><label><span class="field-label">Tell us about yourself, your experience and your availability</span>[textarea message x4]</label></div>',
					'</div>',
					'<p class="form-hint">Please email your résumé to <a href="mailto:' . ics_opt( 'email' ) . '">' . ics_opt( 'email' ) . '</a> after sending this form.</p>',
					'[hidden source default:shortcode_attr]',
					'[submit class:btn class:btn--primary class:btn--block class:btn--lg "Send My Application"]',
					$note,
				)
			),
			'body'    => "Position: [position]\nName: [full-name]\nPhone: [phone]\nEmail: [email]\nSuburb: [suburb]\n\nAbout them:\n[message]\n\n--\nSent from [_site_title] ([_url])",
		),
	);
}

/**
 * Stored form ID for a kind, if the form still exists.
 *
 * @param string $kind enquiry|referral|careers.
 * @return int
 */
function ics_cf7_form_id( $kind ) {
	$id = (int) get_option( 'ics_cf7_' . $kind );
	return ( $id && 'wpcf7_contact_form' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) ? $id : 0;
}

/**
 * Create any missing forms.
 */
function ics_cf7_install() {
	if ( ! ics_cf7_active() || ! current_user_can( 'wpcf7_edit_contact_forms' ) ) {
		return;
	}
	foreach ( ics_cf7_definitions() as $kind => $def ) {
		if ( ics_cf7_form_id( $kind ) ) {
			continue;
		}
		$form  = WPCF7_ContactForm::get_template( array( 'title' => $def['title'] ) );
		$props = $form->get_properties();

		$props['form']                      = $def['form'];
		$props['mail']['subject']           = '[_site_title] ' . $def['subject'];
		$props['mail']['body']              = $def['body'];
		$props['mail']['recipient']         = ics_opt( 'enquiry_to' ) ? ics_opt( 'enquiry_to' ) : get_option( 'admin_email' );
		$props['mail']['additional_headers'] = 'Reply-To: ' . ( isset( $def['reply'] ) ? $def['reply'] : '[email]' );
		$props['mail_2']['active']          = false;

		$form->set_properties( $props );
		$id = $form->save();
		if ( $id ) {
			update_option( 'ics_cf7_' . $kind, (int) $id, false );
		}
	}
}
add_action( 'admin_init', 'ics_cf7_install' );

/**
 * Allow per-instance defaults: [contact-form-7 id="1" support="Cleaning" source="Cleaning page"].
 *
 * @param array $out Attributes.
 * @param array $pairs Defaults.
 * @param array $atts Passed attributes.
 * @return array
 */
function ics_cf7_shortcode_atts( $out, $pairs, $atts ) {
	foreach ( array( 'support', 'source' ) as $key ) {
		if ( isset( $atts[ $key ] ) ) {
			$out[ $key ] = $atts[ $key ];
		}
	}
	return $out;
}
add_filter( 'shortcode_atts_wpcf7', 'ics_cf7_shortcode_atts', 10, 3 );

/**
 * Render a form.
 *
 * @param string $kind enquiry|referral|careers.
 * @param array  $args support (pre-selected service), source (where the form sits).
 */
function ics_form( $kind = 'enquiry', $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'support' => 'Personal Care',
			'source'  => wp_strip_all_tags( get_the_title() ) . ( isset( $args['context'] ) ? ' (' . $args['context'] . ')' : '' ),
			'context' => 'contact',
		)
	);

	// A shortcode set in the Customizer wins (e.g. an existing WPForms form).
	$custom = 'enquiry' === $kind ? ics_opt( 'hero' === $args['context'] ? 'hero_form' : 'contact_form' ) : '';
	if ( $custom ) {
		echo '<div class="ics-form ics-form--plugin">' . do_shortcode( $custom ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}

	if ( function_exists( 'ics_wpf_render' ) && ics_wpf_render( $kind, $args ) ) {
		return;
	}

	$id = ics_cf7_active() ? ics_cf7_form_id( $kind ) : 0;
	if ( $id ) {
		$shortcode = sprintf(
			'[contact-form-7 id="%1$d" html_class="ics-form ics-cf7 ics-cf7--%2$s" support="%3$s" source="%4$s"]',
			$id,
			esc_attr( $kind ),
			esc_attr( $args['support'] ),
			esc_attr( $args['source'] )
		);
		echo do_shortcode( $shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}

	if ( 'enquiry' === $kind ) {
		get_template_part( 'template-parts/enquiry-form', null, array( 'context' => $args['context'], 'support' => $args['support'] ) );
		return;
	}

	printf(
		'<div class="ics-form-missing"><p>%1$s</p><p><a class="btn btn--primary btn--block btn--lg" href="%2$s">%3$s</a></p></div>',
		esc_html__( 'This form needs the Contact Form 7 plugin. In the meantime, please call or email us and we will help straight away.', 'incharge' ),
		esc_attr( ics_tel() ),
		esc_html( ics_opt( 'phone' ) )
	);
}
