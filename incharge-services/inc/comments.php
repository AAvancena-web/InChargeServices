<?php
/**
 * Comments are switched off across the site: no comment forms, existing
 * comments hidden, and the Comments screens removed from the dashboard.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
add_filter( 'comments_array', '__return_empty_array', 20 );
add_filter( 'get_comments_number', '__return_zero', 20 );
add_filter( 'feed_links_show_comments_feed', '__return_false' );

/**
 * Remove comment and trackback support from every post type.
 */
function ics_comments_remove_support() {
	foreach ( get_post_types() as $type ) {
		if ( post_type_supports( $type, 'comments' ) ) {
			remove_post_type_support( $type, 'comments' );
			remove_post_type_support( $type, 'trackbacks' );
		}
	}
}
add_action( 'init', 'ics_comments_remove_support', 100 );

/**
 * Dashboard: hide the Comments menu and widget, and send the Comments
 * screen back to the dashboard.
 */
function ics_comments_admin() {
	global $pagenow;
	if ( 'edit-comments.php' === $pagenow || 'comment.php' === $pagenow ) {
		wp_safe_redirect( admin_url() );
		exit;
	}
}
add_action( 'admin_init', 'ics_comments_admin' );

add_action(
	'wp_dashboard_setup',
	function () {
		remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
	}
);

add_action(
	'admin_menu',
	function () {
		remove_menu_page( 'edit-comments.php' );
	},
	999
);

add_action(
	'admin_bar_menu',
	function ( $bar ) {
		$bar->remove_node( 'comments' );
	},
	999
);
