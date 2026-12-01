<?php
/**
 * Customizer settings: Appearance > Customize > In Charge Services.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function ics_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'ics_options',
		array(
			'title'    => __( 'In Charge Services', 'incharge' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'phone'        => array( __( 'Phone', 'incharge' ), 'text' ),
		'email'        => array( __( 'Email', 'incharge' ), 'email' ),
		'address'      => array( __( 'Office address', 'incharge' ), 'text' ),
		'hours'        => array( __( 'Office hours (long)', 'incharge' ), 'text' ),
		'hours_short'  => array( __( 'Office hours (short, top bar)', 'incharge' ), 'text' ),
		'facebook'     => array( __( 'Facebook URL', 'incharge' ), 'url' ),
		'instagram'    => array( __( 'Instagram URL', 'incharge' ), 'url' ),
		'map_query'    => array( __( 'Google Map location', 'incharge' ), 'text' ),
		'enquiry_to'   => array( __( 'Built-in form: send enquiries to', 'incharge' ), 'email' ),
		'hero_form'    => array( __( 'Banner form shortcode (optional, e.g. [wpforms id="123"]). Leave empty to use the built-in form.', 'incharge' ), 'text' ),
		'contact_form' => array( __( 'Contact section form shortcode (optional). Leave empty to use the built-in form.', 'incharge' ), 'text' ),
		'credit_text'  => array( __( 'Footer credit text', 'incharge' ), 'text' ),
	);

	$defaults = ics_defaults();
	foreach ( $fields as $key => $field ) {
		$sanitize = 'sanitize_text_field';
		if ( 'email' === $field[1] ) {
			$sanitize = 'sanitize_email';
		} elseif ( 'url' === $field[1] ) {
			$sanitize = 'esc_url_raw';
		}
		$wp_customize->add_setting(
			'ics_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			'ics_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'ics_options',
				'type'    => 'email' === $field[1] ? 'email' : ( 'url' === $field[1] ? 'url' : 'text' ),
			)
		);
	}

	$wp_customize->add_setting(
		'ics_show_contact',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'ics_show_contact',
		array(
			'label'   => __( 'Show the contact, map and form section above the footer', 'incharge' ),
			'section' => 'ics_options',
			'type'    => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'ics_customize_register' );
