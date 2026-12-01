<?php
/**
 * Template Name: Branded Banner + Content
 * Template Post Type: page
 *
 * Forces the branded inner page banner, even for builder pages.
 *
 * @package incharge
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'lead' => has_excerpt() ? get_the_excerpt() : '' ) );
	?>
	<div class="section section--content">
		<div class="container">
			<div class="prose prose--wide"><?php the_content(); ?></div>
		</div>
	</div>
	<?php
endwhile;
get_footer();
