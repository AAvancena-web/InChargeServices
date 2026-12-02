<?php
/**
 * In Charge Services theme functions.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ICS_VERSION', '2.2.1' );
define( 'ICS_DIR', get_template_directory() );
define( 'ICS_URI', get_template_directory_uri() );

require ICS_DIR . '/inc/helpers.php';
require ICS_DIR . '/inc/icons.php';
require ICS_DIR . '/inc/customizer.php';
require ICS_DIR . '/inc/enquiry.php';
require ICS_DIR . '/inc/menus.php';
require ICS_DIR . '/inc/content-home.php';
require ICS_DIR . '/inc/content-pages.php';
require ICS_DIR . '/inc/content-about.php';
require ICS_DIR . '/inc/acf.php';
require ICS_DIR . '/inc/cf7.php';
require ICS_DIR . '/inc/wpforms.php';
require ICS_DIR . '/inc/form-mail.php';
require ICS_DIR . '/inc/comments.php';
require ICS_DIR . '/inc/landing.php';
require ICS_DIR . '/inc/render.php';

/**
 * Theme setup.
 */
function ics_setup() {
	load_theme_textdomain( 'incharge', ICS_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 120,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'        => __( 'Primary Menu', 'incharge' ),
			'footer_core'    => __( 'Footer: Core Services', 'incharge' ),
			'footer_domestic'=> __( 'Footer: Domestic Services', 'incharge' ),
			'footer_quick'   => __( 'Footer: Quick Links', 'incharge' ),
		)
	);

	add_image_size( 'ics-card', 760, 560, true );
}
add_action( 'after_setup_theme', 'ics_setup' );

/**
 * Content width.
 */
function ics_content_width() {
	$GLOBALS['content_width'] = 860;
}
add_action( 'after_setup_theme', 'ics_content_width', 0 );

/**
 * Enqueue assets.
 */
function ics_assets() {
	wp_enqueue_style( 'ics-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Caveat:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'ics-main', ICS_URI . '/assets/css/main.css', array(), ICS_VERSION );
	wp_enqueue_style( 'ics-compassion', ICS_URI . '/assets/css/compassion.css', array( 'ics-main' ), ICS_VERSION );
	wp_enqueue_script( 'ics-main', ICS_URI . '/assets/js/main.js', array(), ICS_VERSION, true );
	wp_enqueue_script( 'ics-compassion', ICS_URI . '/assets/js/compassion.js', array( 'ics-main' ), ICS_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ics_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function ics_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'ics_resource_hints', 10, 2 );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function ics_body_classes( $classes ) {
	$classes[] = 'ics-site';
	if ( is_page() && ics_is_elementor_page() ) {
		$classes[] = 'ics-builder-page';
	}
	return $classes;
}
add_filter( 'body_class', 'ics_body_classes' );

/**
 * Tell Elementor this theme supports its header/footer friendly templates.
 */
function ics_elementor_support() {
	add_theme_support( 'elementor' );
}
add_action( 'after_setup_theme', 'ics_elementor_support' );

/**
 * Claim Elementor Pro's archive and single locations so leftover theme builder
 * templates don't replace the theme's own news and post layouts.
 *
 * @param object $manager Elementor theme locations manager.
 */
function ics_elementor_locations( $manager ) {
	$manager->register_location( 'archive' );
	$manager->register_location( 'single' );
}
add_action( 'elementor/theme/register_locations', 'ics_elementor_locations' );

/**
 * Cleaner excerpt.
 */
add_filter(
	'excerpt_length',
	function () {
		return 22;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '...';
	}
);

/**
 * Use a pipe in document titles (keeps all dashes out of the content).
 */
add_filter(
	'document_title_separator',
	function () {
		return '|';
	}
);
