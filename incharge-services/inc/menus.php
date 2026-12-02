<?php
/**
 * Menu output with sensible fallbacks that mirror the current site structure.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fallback primary menu.
 */
function ics_primary_fallback() {
	$services = ics_services();
	$current  = trailingslashit( home_url( add_query_arg( array(), $GLOBALS['wp']->request ) ) );
	$items    = array(
		array( 'Home', home_url( '/' ) ),
		array( 'About Us', home_url( '/about-us/' ) ),
		array( 'Services', home_url( '/disability-support-services/' ), 'services' ),
		array( 'Referrals', home_url( '/referrals/' ) ),
		array( 'Latest News', home_url( '/latest-news/' ) ),
		array( 'Careers', home_url( '/careers/' ) ),
		array( 'Contact Us', home_url( '/contact-us/' ) ),
	);
	echo '<ul id="primary-menu" class="menu">';
	foreach ( $items as $item ) {
		$is_current = trailingslashit( $item[1] ) === $current;
		$has_sub    = isset( $item[2] );
		printf(
			'<li class="menu-item%s%s"><a href="%s"%s>%s</a>',
			$has_sub ? ' menu-item-has-children' : '',
			$is_current ? ' current-menu-item' : '',
			esc_url( $item[1] ),
			$is_current ? ' aria-current="page"' : '',
			esc_html( $item[0] )
		);
		if ( $has_sub ) {
			echo '<ul class="sub-menu">';
			printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( home_url( '/disability-support-services/' ) ), esc_html__( 'All Services', 'incharge' ) );
			foreach ( $services as $group ) {
				foreach ( $group['items'] as $svc ) {
					printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( $svc['url'] ), esc_html( $svc['title'] ) );
				}
			}
			printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( home_url( '/continence-assessment/' ) ), esc_html__( 'Continence Assessment', 'incharge' ) );
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Primary menu.
 */
function ics_primary_menu() {
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_id'        => 'primary-menu',
			'menu_class'     => 'menu',
			'fallback_cb'    => 'ics_primary_fallback',
			'depth'          => 2,
		)
	);
}

/**
 * Footer menu by location with fallback list.
 *
 * @param string $location Location.
 */
function ics_footer_menu( $location ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'footer-links',
				'depth'          => 1,
			)
		);
		return;
	}
	$services = ics_services();
	$links    = array();
	if ( 'footer_core' === $location ) {
		foreach ( $services['core']['items'] as $s ) {
			$links[] = array( $s['title'], $s['url'] );
		}
	} elseif ( 'footer_domestic' === $location ) {
		foreach ( $services['domestic']['items'] as $s ) {
			$links[] = array( $s['title'], $s['url'] );
		}
		$links[] = array( 'Continence Assessment', home_url( '/continence-assessment/' ) );
	} else {
		$links = array(
			array( 'About Us', home_url( '/about-us/' ) ),
			array( 'Referrals', home_url( '/referrals/' ) ),
			array( 'Latest News', home_url( '/latest-news/' ) ),
			array( 'Careers', home_url( '/careers/' ) ),
			array( 'Contact Us', home_url( '/contact-us/' ) ),
			array( 'User Sitemap', home_url( '/user-sitemap/' ) ),
		);
	}
	echo '<ul class="footer-links">';
	foreach ( $links as $l ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $l[1] ), esc_html( $l[0] ) );
	}
	echo '</ul>';
}

/**
 * Menu group headings saved as "#" links (Core Support, Domestic Support)
 * point to the matching group on the Services page instead of nowhere.
 *
 * @param array   $atts Link attributes.
 * @param WP_Post $item Menu item.
 * @return array
 */
function ics_menu_group_links( $atts, $item ) {
	if ( ! isset( $atts['href'] ) || '#' !== trim( $atts['href'] ) ) {
		return $atts;
	}
	$hub  = function_exists( 'ics_page_id_for_layout' ) ? ics_page_id_for_layout( 'services' ) : 0;
	$base = $hub ? get_permalink( $hub ) : home_url( '/disability-support-services/' );
	$slug = sanitize_title( $item->title );
	$map  = array(
		'core-support'     => 'core-support',
		'domestic-support' => 'domestic-support',
	);
	$atts['href'] = $base . ( isset( $map[ $slug ] ) ? '#' . $map[ $slug ] : '' );
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'ics_menu_group_links', 10, 2 );
