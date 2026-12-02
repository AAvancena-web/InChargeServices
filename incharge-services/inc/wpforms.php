<?php
/**
 * WPForms (Lite) integration.
 *
 * The first time an administrator opens the dashboard the theme creates three
 * WPForms forms (Enquiry, Referral, Careers application) using only fields
 * that WPForms Lite includes. Their IDs are stored in options, so the forms can
 * be edited in WPForms > All Forms afterwards. Layout classes on each field
 * (ics-half, ics-chips, ics-ico--*) let the theme style them to match the
 * design.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is WPForms available?
 *
 * @return bool
 */
function ics_wpf_active() {
	return function_exists( 'wpforms' ) && function_exists( 'wpforms_display' );
}

/**
 * Field builders.
 */
function ics_wpf_choices( $labels, $default = '' ) {
	$out = array();
	$i   = 1;
	foreach ( $labels as $label ) {
		$out[ $i ] = array(
			'label' => $label,
			'value' => '',
			'image' => '',
			'icon'  => '',
		);
		if ( $label === $default ) {
			$out[ $i ]['default'] = '1';
		}
		++$i;
	}
	return $out;
}

/**
 * One field.
 *
 * @param string $type  text|email|textarea|radio|checkbox.
 * @param string $label Label.
 * @param array  $o     Options: required, placeholder, css, hide_label, choices, default, size.
 * @return array
 */
function ics_wpf_field( $type, $label, $o = array() ) {
	$f = array(
		'type'        => $type,
		'label'       => $label,
		'description' => isset( $o['description'] ) ? $o['description'] : '',
		'required'    => ! empty( $o['required'] ) ? '1' : '',
		'size'        => isset( $o['size'] ) ? $o['size'] : 'large',
		'placeholder' => isset( $o['placeholder'] ) ? $o['placeholder'] : '',
		'css'         => isset( $o['css'] ) ? $o['css'] : '',
	);
	if ( ! empty( $o['hide_label'] ) ) {
		$f['label_hide'] = '1';
	}
	if ( isset( $o['choices'] ) ) {
		$f['choices']      = ics_wpf_choices( $o['choices'], isset( $o['default'] ) ? $o['default'] : '' );
		$f['choices_images_style'] = 'modern';
		$f['input_columns'] = 'inline';
	}
	return $f;
}

/**
 * Form definitions.
 *
 * @return array
 */
function ics_wpf_definitions() {
	$services = array( 'Personal Care', 'Social Support', 'Community Access', 'Cleaning', 'Gardening', 'Maintenance', 'Decluttering', 'Continence Assessment', 'Not sure yet' );
	$yn       = array( 'Yes', 'No', 'Maybe' );

	return array(
		'enquiry'  => array(
			'title'   => 'In Charge: Enquiry',
			'submit'  => 'Request My Call Back',
			'subject' => 'New enquiry: {field_id="1"} for {field_id="2"}',
			'reply'   => '{field_id="4"}',
			'thanks'  => "Thank you! We've got your details and will call you back within one business day.",
			'fields'  => array(
				1 => ics_wpf_field( 'radio', 'What support do you need?', array( 'choices' => $services, 'default' => 'Personal Care', 'css' => 'ics-chips' ) ),
				2 => ics_wpf_field( 'text', 'Full name', array( 'required' => true, 'placeholder' => 'Full name *', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--user' ) ),
				3 => ics_wpf_field( 'text', 'Phone', array( 'required' => true, 'placeholder' => 'Phone *', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--phone' ) ),
				4 => ics_wpf_field( 'email', 'Email', array( 'required' => true, 'placeholder' => 'Email *', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--mail' ) ),
				5 => ics_wpf_field( 'text', 'Suburb', array( 'placeholder' => 'Suburb', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--pin' ) ),
				6 => ics_wpf_field( 'textarea', 'Message', array( 'placeholder' => 'Tell us a little about your situation and preferred times...', 'hide_label' => true, 'size' => 'small' ) ),
			),
		),
		'referral' => array(
			'title'   => 'In Charge: Referral',
			'submit'  => 'Send Referral',
			'subject' => 'New referral: {field_id="1"}',
			'reply'   => '{field_id="20"}',
			'thanks'  => 'Thank you for the referral. Our team will be in touch within one business day.',
			'fields'  => array(
				1  => ics_wpf_field( 'text', 'Client name', array( 'required' => true, 'placeholder' => 'Client name *', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--user ics-group ics-group--client' ) ),
				2  => ics_wpf_field( 'email', 'Client email', array( 'placeholder' => 'Client email', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--mail ics-group-pad' ) ),
				3  => ics_wpf_field( 'text', 'Client address', array( 'required' => true, 'placeholder' => 'Client address *', 'hide_label' => true, 'css' => 'ics-ico ics-ico--pin' ) ),
				4  => ics_wpf_field( 'text', 'Client diagnosis', array( 'placeholder' => 'Client diagnosis', 'hide_label' => true, 'css' => 'ics-half' ) ),
				5  => ics_wpf_field( 'text', 'Client mobility', array( 'placeholder' => 'Client mobility', 'hide_label' => true, 'css' => 'ics-half' ) ),
				6  => ics_wpf_field( 'radio', 'Client gender', array( 'choices' => array( 'Male', 'Female', 'Other' ), 'css' => 'ics-chips' ) ),
				7  => ics_wpf_field( 'textarea', 'Client goals', array( 'size' => 'small', 'placeholder' => 'Client goals', 'hide_label' => true ) ),
				8  => ics_wpf_field( 'checkbox', 'Core services', array( 'choices' => array( 'Personal Care', 'In Home Support', 'Community Access and Special Support' ), 'css' => 'ics-chips ics-group ics-group--support' ) ),
				9  => ics_wpf_field( 'checkbox', 'Domestic services', array( 'choices' => array( 'Cleaning', 'Gardening', 'Maintenance', 'Decluttering' ), 'css' => 'ics-chips' ) ),
				10 => ics_wpf_field( 'checkbox', 'Other assessment', array( 'choices' => array( 'Continence Assessment' ), 'css' => 'ics-chips' ) ),
				11 => ics_wpf_field( 'text', 'Days, times and number of hours support is required', array( 'placeholder' => 'Days, times and number of hours support is required', 'hide_label' => true ) ),
				12 => ics_wpf_field( 'radio', 'Mobility support required?', array( 'choices' => $yn, 'css' => 'ics-chips ics-half' ) ),
				13 => ics_wpf_field( 'radio', 'Personal care required?', array( 'choices' => $yn, 'css' => 'ics-chips ics-half' ) ),
				14 => ics_wpf_field( 'radio', 'Medication support needs?', array( 'choices' => $yn, 'css' => 'ics-chips ics-half' ) ),
				15 => ics_wpf_field( 'radio', 'Vehicle required by the care worker?', array( 'choices' => $yn, 'css' => 'ics-chips ics-half' ) ),
				18 => ics_wpf_field( 'text', 'Referrer name', array( 'placeholder' => 'Referrer name', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--user ics-group ics-group--referrer' ) ),
				19 => ics_wpf_field( 'text', 'Phone number', array( 'placeholder' => 'Phone number', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--phone ics-group-pad' ) ),
				20 => ics_wpf_field( 'email', 'Email', array( 'required' => true, 'placeholder' => 'Email *', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--mail' ) ),
				21 => ics_wpf_field( 'text', 'Address', array( 'placeholder' => 'Address', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--pin' ) ),
				22 => ics_wpf_field( 'textarea', 'Special request or other information', array( 'size' => 'small', 'placeholder' => 'Special request or other information', 'hide_label' => true ) ),
				23 => ics_wpf_field( 'textarea', 'Anything else to add?', array( 'size' => 'small', 'placeholder' => 'Anything else to add?', 'hide_label' => true ) ),
				24 => ics_wpf_field( 'checkbox', 'Participant consent', array( 'required' => true, 'choices' => array( 'I agree this participant has provided their verbal or written consent for this referral.' ), 'css' => 'ics-consent' ) ),
			),
		),
		'careers'  => array(
			'title'   => 'In Charge: Careers application',
			'submit'  => 'Send My Application',
			'subject' => 'New application: {field_id="1"} from {field_id="2"}',
			'reply'   => '{field_id="4"}',
			'thanks'  => 'Thanks for applying! Please email your résumé to ' . ics_opt( 'email' ) . ' if you have not already, and we will be in touch soon.',
			'fields'  => array(
				1 => ics_wpf_field( 'radio', 'Position', array( 'required' => true, 'choices' => array( 'Support Worker', 'Domestic Worker', 'Either' ), 'default' => 'Support Worker', 'css' => 'ics-chips' ) ),
				2 => ics_wpf_field( 'text', 'Full name', array( 'required' => true, 'placeholder' => 'Full name *', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--user' ) ),
				3 => ics_wpf_field( 'text', 'Phone', array( 'required' => true, 'placeholder' => 'Phone *', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--phone' ) ),
				4 => ics_wpf_field( 'email', 'Email', array( 'required' => true, 'placeholder' => 'Email *', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--mail' ) ),
				5 => ics_wpf_field( 'text', 'Suburb', array( 'placeholder' => 'Suburb', 'hide_label' => true, 'css' => 'ics-half ics-ico ics-ico--pin' ) ),
				6 => ics_wpf_field( 'textarea', 'Tell us about yourself, your experience and your availability', array( 'size' => 'medium', 'placeholder' => 'Tell us about yourself, your experience and your availability', 'hide_label' => true ) ),
			),
		),
	);
}

/**
 * Stored form ID for a kind, if the form still exists.
 *
 * @param string $kind enquiry|referral|careers.
 * @return int
 */
function ics_wpf_form_id( $kind ) {
	$id = (int) get_option( 'ics_wpf_' . $kind );
	return ( $id && 'wpforms' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) ? $id : 0;
}

/**
 * Create any missing forms.
 */
function ics_wpf_install() {
	if ( ! ics_wpf_active() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	try {
		$to = ics_opt( 'enquiry_to' ) ? ics_opt( 'enquiry_to' ) : '{admin_email}';
		foreach ( ics_wpf_definitions() as $kind => $def ) {
			if ( ics_wpf_form_id( $kind ) ) {
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'   => 'wpforms',
					'post_status' => 'publish',
					'post_title'  => $def['title'],
					'post_content' => '',
				),
				true
			);
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			$fields = array();
			foreach ( $def['fields'] as $fid => $field ) {
				$field['id']    = (string) $fid;
				$fields[ $fid ] = $field;
			}
			$data = array(
				'id'       => (string) $id,
				'field_id' => (string) ( max( array_keys( $fields ) ) + 1 ),
				'fields'   => $fields,
				'settings' => array(
					'form_title'             => $def['title'],
					'form_desc'              => '',
					'submit_text'            => $def['submit'],
					'submit_text_processing' => 'Sending...',
					'form_class'             => 'ics-wpf-form ics-wpf-form--' . $kind,
					'submit_class'           => 'btn btn--primary btn--block btn--lg',
					'antispam'               => '1',
					'antispam_v3'            => '1',
					'ajax_submit'            => '1',
					'notification_enable'    => '1',
					'notifications'          => array(
						1 => array(
							'notification_name' => 'Default Notification',
							'email'             => $to,
							'subject'           => '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . $def['subject'],
							'sender_name'       => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
							'sender_address'    => '{admin_email}',
							'replyto'           => $def['reply'],
							'message'           => "{all_fields}\n\nSent from: {page_title} ({page_url})",
						),
					),
					'confirmations'          => array(
						1 => array(
							'name'           => 'Default Confirmation',
							'type'           => 'message',
							'message'        => '<p>' . esc_html( $def['thanks'] ) . '</p>',
							'message_scroll' => '1',
						),
					),
				),
				'meta'     => array( 'template' => 'blank' ),
			);
			wp_update_post(
				array(
					'ID'           => $id,
					'post_content' => wp_slash( wp_json_encode( $data ) ),
				)
			);
			update_option( 'ics_wpf_' . $kind, (int) $id, false );
		}
	} catch ( \Throwable $e ) {
		return;
	}
}
add_action( 'admin_init', 'ics_wpf_install' );

/**
 * Bring forms created by an earlier theme version up to date (placeholders,
 * hidden labels and icon classes), keeping any other edits made in WPForms.
 */
function ics_wpf_upgrade() {
	$rev = 2;
	if ( ! ics_wpf_active() || ! current_user_can( 'manage_options' ) || (int) get_option( 'ics_wpf_rev' ) >= $rev ) {
		return;
	}
	try {
		foreach ( ics_wpf_definitions() as $kind => $def ) {
			$id = ics_wpf_form_id( $kind );
			if ( ! $id ) {
				continue;
			}
			$data = json_decode( get_post_field( 'post_content', $id ), true );
			if ( ! is_array( $data ) || empty( $data['fields'] ) ) {
				continue;
			}
			foreach ( $def['fields'] as $fid => $field ) {
				if ( ! isset( $data['fields'][ $fid ] ) || $data['fields'][ $fid ]['type'] !== $field['type'] || isset( $field['choices'] ) ) {
					continue;
				}
				$data['fields'][ $fid ]['placeholder'] = $field['placeholder'];
				$data['fields'][ $fid ]['css']         = $field['css'];
				if ( ! empty( $field['label_hide'] ) ) {
					$data['fields'][ $fid ]['label_hide'] = '1';
				}
			}
			wp_update_post(
				array(
					'ID'           => $id,
					'post_content' => wp_slash( wp_json_encode( $data ) ),
				)
			);
		}
		update_option( 'ics_wpf_rev', $rev, false );
	} catch ( \Throwable $e ) {
		return;
	}
}
add_action( 'admin_init', 'ics_wpf_upgrade', 20 );

/**
 * Tidy choice defaults on the theme's forms (WPForms treats any "default"
 * key as checked) and pre-select the service chip on the enquiry form.
 *
 * @param array $form_data Form data.
 * @return array
 */
function ics_wpf_preselect( $form_data ) {
	global $ics_wpf_support;
	$id  = empty( $form_data['id'] ) ? 0 : (int) $form_data['id'];
	$ours = array_filter( array( ics_wpf_form_id( 'enquiry' ), ics_wpf_form_id( 'referral' ), ics_wpf_form_id( 'careers' ) ) );
	if ( ! $id || ! in_array( $id, $ours, true ) || empty( $form_data['fields'] ) ) {
		return $form_data;
	}
	foreach ( $form_data['fields'] as $fid => $field ) {
		if ( empty( $field['choices'] ) || ! is_array( $field['choices'] ) ) {
			continue;
		}
		foreach ( $field['choices'] as $key => $choice ) {
			if ( array_key_exists( 'default', $choice ) && empty( $choice['default'] ) ) {
				unset( $form_data['fields'][ $fid ]['choices'][ $key ]['default'] );
			}
		}
	}
	if ( $ics_wpf_support && ics_wpf_form_id( 'enquiry' ) === $id && ! empty( $form_data['fields'][1]['choices'] ) ) {
		$found = false;
		foreach ( $form_data['fields'][1]['choices'] as $key => $choice ) {
			unset( $form_data['fields'][1]['choices'][ $key ]['default'] );
			if ( ! $found && isset( $choice['label'] ) && $choice['label'] === $ics_wpf_support ) {
				$form_data['fields'][1]['choices'][ $key ]['default'] = '1';
				$found = true;
			}
		}
		if ( ! $found ) {
			$keys = array_keys( $form_data['fields'][1]['choices'] );
			$form_data['fields'][1]['choices'][ $keys[0] ]['default'] = '1';
		}
	}
	return $form_data;
}
add_filter( 'wpforms_frontend_form_data', 'ics_wpf_preselect' );

/**
 * Render a WPForms form. Returns false when it can't.
 *
 * @param string $kind enquiry|referral|careers.
 * @param array  $args support.
 * @return bool
 */
function ics_wpf_render( $kind, $args ) {
	$id = ics_wpf_active() ? ics_wpf_form_id( $kind ) : 0;
	if ( ! $id ) {
		return false;
	}
	global $ics_wpf_support;
	$ics_wpf_support = isset( $args['support'] ) ? $args['support'] : '';
	try {
		ob_start();
		wpforms_display( $id, false, false );
		$html = ob_get_clean();
	} catch ( \Throwable $e ) {
		if ( ob_get_level() ) {
			ob_end_clean();
		}
		$html = '';
	}
	$ics_wpf_support = '';
	if ( '' === trim( $html ) ) {
		return false;
	}
	echo '<div class="ics-form ics-wpf ics-wpf--' . esc_attr( $kind ) . '">' . $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	if ( 'careers' === $kind ) {
		printf( '<p class="form-hint">%1$s <a href="mailto:%2$s">%2$s</a> %3$s</p>', esc_html__( 'Please email your résumé to', 'incharge' ), esc_attr( ics_opt( 'email' ) ), esc_html__( 'after sending this form.', 'incharge' ) );
	}
	printf( '<p class="form-note"><span class="live-dot" aria-hidden="true"></span>%1$s&nbsp;<a href="%2$s">%3$s</a></p>', esc_html__( 'Prefer to talk? Call', 'incharge' ), esc_attr( ics_tel() ), esc_html( ics_opt( 'phone' ) ) );
	echo '</div>';
	return true;
}
