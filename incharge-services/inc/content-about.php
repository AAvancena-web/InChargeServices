<?php
/**
 * Default About Us content (from inchargeservices.com.au/about-us/).
 * Override any value with the ACF fields on the About Us page.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * About Us defaults.
 *
 * @return array
 */
function ics_about_content() {
	return array(
		'intro'   => array(
			'label'     => 'Welcome to In Charge',
			'title'     => 'Your Dedicated Partner in',
			'title_hl'  => 'Disability Support.',
			'text'      => 'Welcome to In Charge Services, your dedicated partner in disability support in Adelaide, SA, Australia. At In Charge, we believe in fostering a community where each individual is valued, and our shared connections create a special bond that defines us.',
			'image'     => '2024/01/Untitled-design-76-1024x922.png',
			'image_alt' => 'An In Charge support worker sharing a warm moment with a participant',
		),
		'mission' => array(
			'eyebrow'  => 'Why we do this',
			'title'    => 'Our Mission &',
			'title_hl' => 'Our Vision.',
			'mission'  => 'Prioritising our clients’ happiness, safety, and a clean environment while supporting their goals across all life stages.',
			'vision'   => 'Building lasting client relationships through reliable, impactful care that clients look forward to with every visit.',
			'image'    => '2024/01/Untitled-design-73-910x1024.png',
		),
		'values'  => array(
			'label'    => 'What we stand for',
			'title'    => 'Our',
			'title_hl' => 'Values.',
			'items'    => array(
				array( 'title' => 'Focus', 'text' => 'We prioritise people over tasks, focusing on well-being and personalised care. Staying small allows us to provide meaningful support, seeing each client as more than just a job.' ),
				array( 'title' => 'Time', 'text' => 'We are dedicated to giving time to listen to our clients and their families, ensuring strong, open communication between ‘In Charge’ and those we serve.' ),
				array( 'title' => 'Passion', 'text' => 'We recognise that clients often seek services during times of stress. At ‘In Charge’ we approach our work with heart and passion, dedicated to serving the community with genuine care.' ),
				array( 'title' => 'Hope', 'text' => 'We give our all in everything we do, believing that positive change is always possible.' ),
				array( 'title' => 'Professional & Compassionate Team', 'text' => 'Our team is skilled and compassionate, committed to making a difference.' ),
			),
		),
		'team'    => array(
			'eyebrow'  => 'Local Adelaide team',
			'title'    => 'Meet the',
			'title_hl' => 'Team.',
			'lead'     => 'The friendly faces behind In Charge Services.',
			'members'  => array(
				array( 'name' => 'Darwin', 'role' => 'Director', 'photo' => '2024/02/Darwin-Owner.png' ),
				array( 'name' => 'Myra', 'role' => 'Operations Manager', 'photo' => '2024/02/Myra-Business-and-Admin-Manager.png' ),
				array( 'name' => 'Jane', 'role' => 'Virtual Assistant', 'photo' => '2024/02/Jane-VA.png' ),
				array( 'name' => 'Gualy', 'role' => 'Support Worker', 'photo' => '2024/02/Gualy-Disability-and-Commuity-Support-Worker.png' ),
				array( 'name' => 'Kim', 'role' => 'Support Worker', 'photo' => '2024/02/Kim-_-Disability-Support-Worker.png' ),
				array( 'name' => 'Michael', 'role' => 'Support Worker', 'photo' => '2024/02/MIchael-Support-Worker.png' ),
				array( 'name' => 'Khristine', 'role' => 'Admin Associate', 'photo' => '2024/10/Khristine.png' ),
			),
		),
	);
}
