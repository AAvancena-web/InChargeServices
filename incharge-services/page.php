<?php
/**
 * Pages. Pages on the main site addresses (About Us, Services, each service,
 * Referrals, Careers, Contact Us) use the In Charge layouts automatically;
 * other pages show a banner and their content (or their Elementor design).
 *
 * @package incharge
 */

get_header();

while ( have_posts() ) :
	the_post();
	ics_render_page();
endwhile;

get_footer();
