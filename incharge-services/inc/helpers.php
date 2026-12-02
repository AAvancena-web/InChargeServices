<?php
/**
 * Helper functions.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for theme options.
 *
 * @return array
 */
function ics_defaults() {
	return array(
		'phone'           => '08 7133 5516',
		'email'           => 'care@inchargeservices.com.au',
		'address'         => 'Level 1, 89 Pirie Street, Adelaide, SA 5000',
		'hours'           => 'Monday to Friday, 9:00am to 5:00pm',
		'hours_short'     => 'Mon to Fri, 9:00am to 5:00pm',
		'facebook'        => 'https://www.facebook.com/inchargecleaningservices/',
		'instagram'       => 'https://www.instagram.com/incharge_services/',
		'map_query'       => 'Level 1, 89 Pirie Street, Adelaide SA 5000',
		'enquiry_to'      => 'care@inchargeservices.com.au',
		'hero_form'       => '',
		'contact_form'    => '',
		'show_contact'    => true,
		'credit_text'     => '',
	);
}

/**
 * Get a theme option.
 *
 * @param string $key Key.
 * @return mixed
 */
function ics_opt( $key ) {
	$defaults = ics_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'ics_' . $key, $default );
}

/**
 * Phone number as tel: link.
 *
 * @return string
 */
function ics_tel() {
	$digits = preg_replace( '/[^0-9]/', '', ics_opt( 'phone' ) );
	if ( 0 === strpos( $digits, '0' ) ) {
		$digits = '+61' . substr( $digits, 1 );
	}
	return 'tel:' . $digits;
}

/**
 * Resolve an upload image. Uses the local media library file if present,
 * otherwise falls back to the live site so the design never shows a broken image.
 *
 * @param string $path Path relative to uploads, e.g. 2024/01/cleaning-1024x922.png.
 * @return string
 */
function ics_img( $path ) {
	$uploads = wp_get_upload_dir();
	if ( file_exists( trailingslashit( $uploads['basedir'] ) . $path ) ) {
		return trailingslashit( $uploads['baseurl'] ) . $path;
	}
	return 'https://inchargeservices.com.au/wp-content/uploads/' . $path;
}

/**
 * Is the current page built with Elementor?
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function ics_is_elementor_page( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_queried_object_id();
	if ( ! $post_id || ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	$document = \Elementor\Plugin::$instance->documents->get( $post_id );
	return $document && $document->is_built_with_elementor();
}

/**
 * Service data used across the homepage, footer and menus.
 *
 * @return array
 */
function ics_services() {
	return array(
		'core'     => array(
			'label' => __( 'Core Support', 'incharge' ),
			'url'   => home_url( '/core-support/' ),
			'items' => array(
				array(
					'title' => 'Personal Care',
					'text'  => 'Respectful help with showering, dressing, grooming, medication prompts and daily routines, at your pace and on your terms.',
					'url'   => home_url( '/ndis-personal-care-providers/' ),
					'img'   => '2024/01/Untitled-design-71-1024x922.png',
					'alt'   => 'Support worker assisting a participant with personal care',
					'icon'  => 'heart',
				),
				array(
					'title' => 'Social Support',
					'text'  => 'Companionship, appointments, shopping and the confidence to stay connected with the people and places you enjoy.',
					'url'   => home_url( '/social-support-services-adelaide/' ),
					'img'   => '2024/01/social-support-1-1024x922.png',
					'alt'   => 'Participant enjoying social support with a support worker',
					'icon'  => 'users',
				),
				array(
					'title' => 'Community Access',
					'text'  => 'Get out and about with transport and hands-on support for activities, groups, education and work in your community.',
					'url'   => home_url( '/ndis-community-access-adelaide/' ),
					'img'   => '2024/01/community-access-1024x922.png',
					'alt'   => 'Community access support in Adelaide',
					'icon'  => 'map',
				),
			),
		),
		'domestic' => array(
			'label' => __( 'Domestic Support', 'incharge' ),
			'url'   => home_url( '/domestic-support/' ),
			'items' => array(
				array(
					'title' => 'Cleaning',
					'text'  => 'Regular or one-off house cleaning that keeps your home safe, healthy and easy to move around in.',
					'url'   => home_url( '/house-cleaning-cleaning-services-adelaide/' ),
					'img'   => '2024/01/cleaning-1024x922.png',
					'alt'   => 'House cleaning services in Adelaide',
					'icon'  => 'sparkle',
				),
				array(
					'title' => 'Gardening',
					'text'  => 'Mowing, weeding, pruning and green-waste removal so your yard stays tidy and accessible all year.',
					'url'   => home_url( '/home-gardening-services-adelaide/' ),
					'img'   => '2024/01/gardening-1024x922.png',
					'alt'   => 'Home gardening services in Adelaide',
					'icon'  => 'leaf',
				),
				array(
					'title' => 'Maintenance',
					'text'  => 'Small repairs, safety fixes and odd jobs handled properly. The little things that make a big difference.',
					'url'   => home_url( '/home-maintenance-services-adelaide/' ),
					'img'   => '2024/01/maintenance-1024x922.png',
					'alt'   => 'Home maintenance services in Adelaide',
					'icon'  => 'tool',
				),
				array(
					'title' => 'Decluttering',
					'text'  => 'Patient, judgement-free help to sort, organise and reclaim your space, one room at a time.',
					'url'   => home_url( '/decluttering-services-adelaide/' ),
					'img'   => '2024/01/maintenance-1-1024x922.png',
					'alt'   => 'Decluttering services in Adelaide',
					'icon'  => 'box',
				),
			),
		),
	);
}

/**
 * Support options for the enquiry form.
 *
 * @return array
 */
function ics_support_options() {
	return array( 'Personal Care', 'Social Support', 'Community Access', 'Cleaning', 'Gardening', 'Maintenance', 'Decluttering', 'Continence Assessment', 'Not sure yet, please advise' );
}

/**
 * Output the site logo (custom logo or the current brand logo).
 *
 * @param string $variant header|footer.
 */
function ics_logo( $variant = 'header' ) {
	$name = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'In Charge Services';
	if ( 'header' === $variant && has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		$src     = wp_get_attachment_image_url( $logo_id, 'full' );
	} elseif ( 'footer' === $variant ) {
		$src = ics_img( '2024/03/cropped-Untitled-design-23-300x300.png' );
	} else {
		$src = ics_img( '2024/01/cropped-9dd0a556-091b-4f7e-8340-5796bead865b.png' );
	}
	printf(
		'<a class="brand brand--%1$s" href="%2$s" rel="home" aria-label="%3$s"><img src="%4$s" alt="%3$s" width="120" height="120" %5$s></a>',
		esc_attr( $variant ),
		esc_url( home_url( '/' ) ),
		esc_attr( $name ),
		esc_url( $src ),
		'header' === $variant ? 'fetchpriority="high"' : 'loading="lazy"'
	);
}

/**
 * Eyebrow label markup.
 *
 * @param string $text Text.
 * @param string $class Extra class.
 */
function ics_eyebrow( $text, $class = '' ) {
	printf( '<span class="eyebrow %2$s"><span class="eyebrow__mark" aria-hidden="true"></span>%1$s</span>', esc_html( $text ), esc_attr( $class ) );
}

/**
 * Services in panel order (core, continence assessment, domestic), with the
 * content key used by the service page layouts.
 *
 * @return array
 */
function ics_panel_services() {
	$s     = ics_services();
	$keys  = array(
		'Personal Care'         => 'personal-care',
		'Social Support'        => 'social-support',
		'Community Access'      => 'community-access',
		'Cleaning'              => 'cleaning',
		'Gardening'             => 'gardening',
		'Maintenance'           => 'maintenance',
		'Decluttering'          => 'decluttering',
		'Continence Assessment' => 'continence-assessment',
	);
	$out   = array();
	$add   = function ( $item, $group ) use ( &$out, $keys ) {
		$item['group'] = $group;
		$item['key']   = isset( $keys[ $item['title'] ] ) ? $keys[ $item['title'] ] : sanitize_title( $item['title'] );
		$out[]         = $item;
	};
	foreach ( $s['core']['items'] as $item ) {
		$add( $item, __( 'Core Support', 'incharge' ) );
	}
	$add(
		array(
			'title' => 'Continence Assessment',
			'text'  => 'A private, practical assessment with a plan and products that suit your routine.',
			'url'   => home_url( '/continence-assessment/' ),
			'img'   => '2024/01/Untitled-design-73.png',
			'alt'   => 'Continence assessment',
			'icon'  => 'check-circle',
		),
		__( 'Assessments', 'incharge' )
	);
	foreach ( $s['domestic']['items'] as $item ) {
		$add( $item, __( 'Domestic Support', 'incharge' ) );
	}
	return apply_filters( 'ics_panel_services', $out );
}
