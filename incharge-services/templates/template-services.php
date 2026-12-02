<?php
/**
 * Template Name: In Charge: Services
 * Template Post Type: page
 *
 * Forces the "Services" layout on any page (pages on the standard
 * addresses use it automatically).
 *
 * @package incharge
 */

get_header();

while ( have_posts() ) :
	the_post();
	ics_render_page();
endwhile;

get_footer();
