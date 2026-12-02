<?php
/**
 * Homepage. Every section is editable in the "Homepage" ACF fields on the
 * page set as the homepage; empty fields keep the approved design copy.
 *
 * @package incharge
 */

get_header();

foreach ( array( 'home-hero', 'belief', 'story', 'panels', 'promises', 'doors', 'plan-band', 'steps', 'faq' ) as $part ) {
	get_template_part( 'template-parts/h3/' . $part );
}

get_footer();
