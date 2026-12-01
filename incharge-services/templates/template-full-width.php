<?php
/**
 * Template Name: Full Width (no banner)
 * Template Post Type: page, post
 *
 * Blank canvas between the global header and footer. Ideal for page builders.
 *
 * @package incharge
 */

get_header();
while ( have_posts() ) :
	the_post();
	echo '<div class="builder-content">';
	the_content();
	echo '</div>';
endwhile;
get_footer();
