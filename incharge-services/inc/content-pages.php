<?php
/**
 * Default page content, exported from the approved design.
 * Every value here can be overridden with ACF fields on the page.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default content for each page layout.
 *
 * @return array
 */
function ics_page_content() {
	return array(
		'personal-care' => array(
			'path' => '/ndis-personal-care-providers/',
			'banner' => array(
				'eyebrow' => 'Core Support',
				'title' => 'Personal Care',
				'lead' => 'We understand the importance of personalised and compassionate care in enhancing the quality of life for individuals with diverse abilities. Our Personal Care Services are designed to meet the unique needs of each individual, fostering independence, dignity, and well-being.',
				'meta' => array(),
				'image' => '2024/01/10-1024x922.png',
				'show_form' => true,
			),
			'intro' => array(
				'eyebrow' => 'Core Support · Personal Care',
				'title' => 'Care That Protects Your',
				'title_hl' => 'Dignity and Independence.',
				'text' => 'Regardless of whether you’re an NDIS participant, a self-managed or plan-managed client, or a private individual in need of our services, our methodology is unwavering. We work in tandem with you to devise a customised care plan that is in harmony with your unique needs and goals.

At In Charge Services, Personal Care transcends ordinary chores; it’s about fostering dignity, independence, and a feeling of wellness. Get in touch with us today to explore how our Personal Care Services can bring about a meaningful change in your life or the life of a loved one.',
				'image' => '2024/01/3.png',
				'image_alt' => 'Personal Care support with In Charge Services',
				'image_small' => '',
				'features' => array(
					array(
						'icon' => 'heart',
						'title' => 'Showering & dressing',
						'text' => 'Respectful help at your pace',
					),
					array(
						'icon' => 'sparkle',
						'title' => 'Grooming',
						'text' => 'Hair, skin and personal presentation',
					),
					array(
						'icon' => 'clock',
						'title' => 'Medication prompts',
						'text' => 'Reminders built into your routine',
					),
					array(
						'icon' => 'calendar',
						'title' => 'Daily routines',
						'text' => 'Morning, evening or in between',
					),
				),
				'buttons' => array(
					array(
						'style' => 'dark',
						'url' => 'referrals.html',
						'label' => 'Make a Referral',
					),
					array(
						'style' => 'primary',
						'url' => 'tel:+61871335516',
						'label' => '08 7133 5516',
					),
				),
			),
			'steps' => array(
				'eyebrow' => 'Getting started',
				'title' => 'Three Simple Steps',
				'title_hl' => 'to Support.',
				'lead' => 'No paperwork marathon and no pressure, just a conversation about what would actually help.',
				'steps' => array(
					array(
						'title' => 'Tell Us What You Need',
						'text' => 'Call us or send the form. We\'ll ask a few questions about your goals, your plan type and the supports you\'re looking for.',
					),
					array(
						'title' => 'Free Meet & Greet',
						'text' => 'Meet the team and your prospective support worker. If it isn\'t the right fit, we\'ll keep looking until it is.',
					),
					array(
						'title' => 'Start Your Supports',
						'text' => 'We agree on a schedule that suits your week, put it in writing and get started, with reviews whenever your needs change.',
					),
				),
				'button_label' => 'Start With Step One',
				'button_url' => '#contact-form',
			),
		),
		'social-support' => array(
			'path' => '/social-support-services-adelaide/',
			'banner' => array(
				'eyebrow' => 'Core Support',
				'title' => 'Social Support',
				'lead' => 'We recognise the profound impact that meaningful social connections can have on an individual’s overall well-being. Our Social Support Services are thoughtfully designed to foster companionship, community engagement, and the development of valuable relationships.',
				'meta' => array(),
				'image' => '2024/01/9-1024x922.png',
				'show_form' => true,
			),
			'intro' => array(
				'eyebrow' => 'Core Support · Social Support',
				'title' => 'Stay Connected to the People and',
				'title_hl' => 'Places You Enjoy.',
				'text' => 'Our Social Support Services are designed to foster these essential connections. Whether it’s assistance in attending social events, facilitating community participation, or simply providing companionship, our services aim to enhance your social well-being.

We understand that everyone’s social needs and preferences are unique. Therefore, we tailor our services to match your individual interests and lifestyle. This could range from arranging visits to local community centres, organising participation in hobby clubs, or even coordinating virtual meet-ups in the comfort of your home.',
				'image' => '2024/01/4.png',
				'image_alt' => 'Social Support support with In Charge Services',
				'image_small' => '',
				'features' => array(
					array(
						'icon' => 'users',
						'title' => 'Companionship',
						'text' => 'Someone to share the day with',
					),
					array(
						'icon' => 'calendar',
						'title' => 'Social events',
						'text' => 'Support to attend and enjoy',
					),
					array(
						'icon' => 'star',
						'title' => 'Hobby clubs',
						'text' => 'Pursue the things you love',
					),
					array(
						'icon' => 'chat',
						'title' => 'Virtual meet-ups',
						'text' => 'Connection from home',
					),
				),
				'buttons' => array(
					array(
						'style' => 'dark',
						'url' => 'referrals.html',
						'label' => 'Make a Referral',
					),
					array(
						'style' => 'primary',
						'url' => 'tel:+61871335516',
						'label' => '08 7133 5516',
					),
				),
			),
			'steps' => array(
				'eyebrow' => 'Getting started',
				'title' => 'Three Simple Steps',
				'title_hl' => 'to Support.',
				'lead' => 'No paperwork marathon and no pressure, just a conversation about what would actually help.',
				'steps' => array(
					array(
						'title' => 'Tell Us What You Need',
						'text' => 'Call us or send the form. We\'ll ask a few questions about your goals, your plan type and the supports you\'re looking for.',
					),
					array(
						'title' => 'Free Meet & Greet',
						'text' => 'Meet the team and your prospective support worker. If it isn\'t the right fit, we\'ll keep looking until it is.',
					),
					array(
						'title' => 'Start Your Supports',
						'text' => 'We agree on a schedule that suits your week, put it in writing and get started, with reviews whenever your needs change.',
					),
				),
				'button_label' => 'Start With Step One',
				'button_url' => '#contact-form',
			),
		),
		'community-access' => array(
			'path' => '/ndis-community-access-adelaide/',
			'banner' => array(
				'eyebrow' => 'Core Support',
				'title' => 'Community Access',
				'lead' => 'In Charge Services is dedicated to empowering individuals with diverse abilities to actively engage with and contribute to their local communities. Our Community Access Services are designed to facilitate meaningful interactions, promote inclusion, and open doors to a world of opportunities.',
				'meta' => array(),
				'image' => '2024/01/8-1024x922.png',
				'show_form' => true,
			),
			'intro' => array(
				'eyebrow' => 'Core Support · Community Access',
				'title' => 'Get Out, Get Involved and',
				'title_hl' => 'Belong.',
				'text' => 'We believe that such active participation can lead to new experiences that enrich life and broaden horizons. It can also help form new connections, fostering a sense of belonging and mutual support within the community.

But we also understand that everyone’s needs and abilities are different. That’s why our services are flexible and can be tailored to accommodate individual circumstances and preferences. Whether it’s providing transportation, offering support for mobility challenges, or arranging for participation in specific activities, we strive to ensure that everyone can enjoy the benefits of community involvement.',
				'image' => '2024/01/5-1.png',
				'image_alt' => 'Community Access support with In Charge Services',
				'image_small' => '',
				'features' => array(
					array(
						'icon' => 'map',
						'title' => 'Transport',
						'text' => 'Getting there and back safely',
					),
					array(
						'icon' => 'shield',
						'title' => 'Mobility support',
						'text' => 'Hands-on help when you need it',
					),
					array(
						'icon' => 'award',
						'title' => 'Activities & groups',
						'text' => 'Education, work and recreation',
					),
					array(
						'icon' => 'handshake',
						'title' => 'Inclusion',
						'text' => 'New connections in your community',
					),
				),
				'buttons' => array(
					array(
						'style' => 'dark',
						'url' => 'referrals.html',
						'label' => 'Make a Referral',
					),
					array(
						'style' => 'primary',
						'url' => 'tel:+61871335516',
						'label' => '08 7133 5516',
					),
				),
			),
			'steps' => array(
				'eyebrow' => 'Getting started',
				'title' => 'Three Simple Steps',
				'title_hl' => 'to Support.',
				'lead' => 'No paperwork marathon and no pressure, just a conversation about what would actually help.',
				'steps' => array(
					array(
						'title' => 'Tell Us What You Need',
						'text' => 'Call us or send the form. We\'ll ask a few questions about your goals, your plan type and the supports you\'re looking for.',
					),
					array(
						'title' => 'Free Meet & Greet',
						'text' => 'Meet the team and your prospective support worker. If it isn\'t the right fit, we\'ll keep looking until it is.',
					),
					array(
						'title' => 'Start Your Supports',
						'text' => 'We agree on a schedule that suits your week, put it in writing and get started, with reviews whenever your needs change.',
					),
				),
				'button_label' => 'Start With Step One',
				'button_url' => '#contact-form',
			),
		),
		'cleaning' => array(
			'path' => '/house-cleaning-cleaning-services-adelaide/',
			'banner' => array(
				'eyebrow' => 'Domestic Support',
				'title' => 'NDIS Cleaning Service Adelaide',
				'lead' => 'Finding NDIS house cleaning, cleaning services Adelaide participants can rely on should not feel like another chore. In Charge Services is a registered NDIS provider based right here in the Adelaide CBD, and we help people across the metropolitan area keep their homes clean, safe and welcoming, on their own terms.',
				'meta' => array(),
				'image' => '2024/01/7-1024x922.png',
				'show_form' => true,
			),
			'intro' => array(
				'eyebrow' => 'Support built around your choices',
				'title' => 'Support Built Around Your Choices,',
				'title_hl' => 'Not Our Roster.',
				'text' => 'Our approach is simple. You tell us what you need, we listen, and then we build your support around your choices, not our roster. No pressure and no hard sell, just practical help from people who care about getting it right.

Our office is on Pirie Street in the city, and our support workers travel across Adelaide every day. Being local means we can offer flexible scheduling, dependable visits and workers who know the area, so you are not waiting on someone driving in from the other side of the state.',
				'image' => '2024/01/6-1.png',
				'image_alt' => 'Support worker cleaning a home in Adelaide',
				'image_small' => '2024/01/Untitled-design-80.png',
				'features' => array(
					array(
						'icon' => 'shield',
						'title' => 'Registered & audited',
						'text' => 'Compliant NDIS provider',
					),
					array(
						'icon' => 'dollar',
						'title' => 'NDIS pricing',
						'text' => 'In line with Pricing Arrangements',
					),
					array(
						'icon' => 'leaf',
						'title' => 'Eco-friendly products',
						'text' => 'Safe for you and your family',
					),
					array(
						'icon' => 'clock',
						'title' => 'Fast replies',
						'text' => 'Within one business day',
					),
				),
				'buttons' => array(
					array(
						'style' => 'dark',
						'url' => 'referrals.html',
						'label' => 'Make a Referral',
					),
					array(
						'style' => 'primary',
						'url' => 'tel:+61871335516',
						'label' => '08 7133 5516',
					),
				),
			),
			'steps' => array(
				'eyebrow' => 'Getting started',
				'title' => 'Getting Started in',
				'title_hl' => 'Four Easy Steps.',
				'lead' => 'A cleaner, calmer home is closer than you think.',
				'steps' => array(
					array(
						'title' => 'Reach Out',
						'text' => 'Contact us by phone, email or our online form.',
					),
					array(
						'title' => 'Have a Chat',
						'text' => 'Talk with our team about your home, your goals and your preferred days.',
					),
					array(
						'title' => 'Meet Your Match',
						'text' => 'Get to know your support worker at a free meet and greet.',
					),
					array(
						'title' => 'Settle In',
						'text' => 'Enjoy regular cleaning visits that work around your life, with easy changes whenever you need them.',
					),
				),
				'button_label' => 'Book a Free Meet & Greet',
				'button_url' => '#contact-form',
			),
			'faq' => array(
				'label' => 'Questions',
				'title' => 'Common Questions From',
				'title_hl' => 'Adelaide Clients.',
				'lead' => 'Everything you need to know about NDIS cleaning with In Charge Services.',
				'items' => array(
					array(
						'q' => 'Is In Charge Services a registered NDIS provider?',
						'a' => '<p>Yes. We are a registered NDIS provider, audited and compliant, with our office in the Adelaide CBD.</p>',
					),
					array(
						'q' => 'Which parts of Adelaide do you service?',
						'a' => '<p>We support participants right across the Adelaide metropolitan area, from the northern suburbs to the south, and from the foothills out west to the coast. Get in touch and we will confirm we can reach your home.</p>',
					),
					array(
						'q' => 'What are your office hours?',
						'a' => '<p>Our office is open Monday to Friday, 9:00am to 5:00pm, and we respond to every enquiry within one business day.</p>',
					),
					array(
						'q' => 'Can I get cleaning and personal care from the same provider?',
						'a' => '<p>Yes. We offer core supports such as personal care and community access alongside domestic support, so you can keep your care with one local team.</p>',
					),
					array(
						'q' => 'How quickly can my cleaning start?',
						'a' => '<p>It depends on your location, preferred times and worker availability. Once we have chatted and you have met your worker, we will lock in a start date that suits you.</p>',
					),
					array(
						'q' => 'Do you only offer cleaning on weekdays?',
						'a' => '<p>Our office hours are weekdays, but we offer flexible scheduling for support visits. Let us know the days and times you prefer and we will do our best to match them.</p>',
					),
				),
			),
			'extras' => array(
				'cleaning-clean-help',
				'cleaning-clean-why',
				'cleaning-clean-ndis',
			),
		),
		'gardening' => array(
			'path' => '/home-gardening-services-adelaide/',
			'banner' => array(
				'eyebrow' => 'Domestic Support',
				'title' => 'Gardening',
				'lead' => 'We believe that gardens are more than just outdoor spaces; they are sanctuaries of peace, sources of fresh air, and spaces for recreation and relaxation. A well-tended garden can offer therapeutic benefits, provide a sense of accomplishment, and serve as a source of joy and rejuvenation.',
				'meta' => array(),
				'image' => '2024/01/6-1024x922.png',
				'show_form' => true,
			),
			'intro' => array(
				'eyebrow' => 'Domestic Support · Gardening',
				'title' => 'A Garden That Is',
				'title_hl' => 'Easy to Enjoy.',
				'text' => 'Our Gardening Services encompass a wide range of tasks, from basic lawn care and plant maintenance to more complex landscaping projects. We can assist with planting, pruning, weeding, and watering, as well as designing and creating accessible garden spaces that cater to your specific needs and preferences.

Moreover, we understand that every individual has unique requirements and aspirations for their garden. Therefore, we work closely with you to understand your vision and create a personalised gardening plan that aligns with your specific needs and aspirations. Our goal is to transform your outdoor space into a vibrant, accessible, and aesthetically pleasing garden that enhances your overall well-being.',
				'image' => '2024/01/7-1.png',
				'image_alt' => 'Gardening support with In Charge Services',
				'image_small' => '',
				'features' => array(
					array(
						'icon' => 'leaf',
						'title' => 'Lawn care',
						'text' => 'Mowing and edging',
					),
					array(
						'icon' => 'sparkle',
						'title' => 'Planting & pruning',
						'text' => 'Healthy, tidy garden beds',
					),
					array(
						'icon' => 'check',
						'title' => 'Weeding & watering',
						'text' => 'Regular upkeep all year',
					),
					array(
						'icon' => 'home',
						'title' => 'Accessible spaces',
						'text' => 'Gardens designed around you',
					),
				),
				'buttons' => array(
					array(
						'style' => 'dark',
						'url' => 'referrals.html',
						'label' => 'Make a Referral',
					),
					array(
						'style' => 'primary',
						'url' => 'tel:+61871335516',
						'label' => '08 7133 5516',
					),
				),
			),
			'steps' => array(
				'eyebrow' => 'Getting started',
				'title' => 'Three Simple Steps',
				'title_hl' => 'to Support.',
				'lead' => 'No paperwork marathon and no pressure, just a conversation about what would actually help.',
				'steps' => array(
					array(
						'title' => 'Tell Us What You Need',
						'text' => 'Call us or send the form. We\'ll ask a few questions about your goals, your plan type and the supports you\'re looking for.',
					),
					array(
						'title' => 'Free Meet & Greet',
						'text' => 'Meet the team and your prospective support worker. If it isn\'t the right fit, we\'ll keep looking until it is.',
					),
					array(
						'title' => 'Start Your Supports',
						'text' => 'We agree on a schedule that suits your week, put it in writing and get started, with reviews whenever your needs change.',
					),
				),
				'button_label' => 'Start With Step One',
				'button_url' => '#contact-form',
			),
		),
		'maintenance' => array(
			'path' => '/home-maintenance-services-adelaide/',
			'banner' => array(
				'eyebrow' => 'Domestic Support',
				'title' => 'Maintenance',
				'lead' => 'We recognise the significance of a safe and well-maintained home environment. Our House Maintenance Services are specifically designed to offer support to individuals of all abilities, helping them ensure their homes stay comfortable, secure, and in the best possible condition.',
				'meta' => array(),
				'image' => '2024/01/5-1024x922.png',
				'show_form' => true,
			),
			'intro' => array(
				'eyebrow' => 'Domestic Support · Maintenance',
				'title' => 'A Safe, Comfortable Home,',
				'title_hl' => 'Kept That Way.',
				'text' => 'We believe that a well-maintained home is more than just a physical structure; it’s a space where individuals feel safe, comfortable, and at ease. It’s a place where memories are made, and where individuals can truly be themselves. Therefore, maintaining this space in optimal condition is of utmost importance.

Our Maintenance Services encompass a wide range of tasks, from minor repairs to routine maintenance. We can assist with tasks such as fixing leaky faucets, repairing broken appliances, painting and basic carpentry.',
				'image' => '2024/01/8-1.png',
				'image_alt' => 'Maintenance support with In Charge Services',
				'image_small' => '',
				'features' => array(
					array(
						'icon' => 'tool',
						'title' => 'Minor repairs',
						'text' => 'Leaky taps and small fixes',
					),
					array(
						'icon' => 'shield',
						'title' => 'Safety fixes',
						'text' => 'A home that\'s secure',
					),
					array(
						'icon' => 'sparkle',
						'title' => 'Painting',
						'text' => 'Fresh, cared-for spaces',
					),
					array(
						'icon' => 'home',
						'title' => 'Basic carpentry',
						'text' => 'Routine upkeep handled',
					),
				),
				'buttons' => array(
					array(
						'style' => 'dark',
						'url' => 'referrals.html',
						'label' => 'Make a Referral',
					),
					array(
						'style' => 'primary',
						'url' => 'tel:+61871335516',
						'label' => '08 7133 5516',
					),
				),
			),
			'steps' => array(
				'eyebrow' => 'Getting started',
				'title' => 'Three Simple Steps',
				'title_hl' => 'to Support.',
				'lead' => 'No paperwork marathon and no pressure, just a conversation about what would actually help.',
				'steps' => array(
					array(
						'title' => 'Tell Us What You Need',
						'text' => 'Call us or send the form. We\'ll ask a few questions about your goals, your plan type and the supports you\'re looking for.',
					),
					array(
						'title' => 'Free Meet & Greet',
						'text' => 'Meet the team and your prospective support worker. If it isn\'t the right fit, we\'ll keep looking until it is.',
					),
					array(
						'title' => 'Start Your Supports',
						'text' => 'We agree on a schedule that suits your week, put it in writing and get started, with reviews whenever your needs change.',
					),
				),
				'button_label' => 'Start With Step One',
				'button_url' => '#contact-form',
			),
		),
		'decluttering' => array(
			'path' => '/decluttering-services-adelaide/',
			'banner' => array(
				'eyebrow' => 'Domestic Support',
				'title' => 'Decluttering',
				'lead' => 'We believe that decluttering is more than just tidying up; it’s about creating a sense of order and peace in one’s living space. A clutter-free environment can reduce stress, improve focus, and contribute to a more peaceful and productive lifestyle.',
				'meta' => array(),
				'image' => '2024/01/Untitled-design-84-1024x922.png',
				'show_form' => true,
			),
			'intro' => array(
				'eyebrow' => 'Domestic Support · Decluttering',
				'title' => 'Reclaim Your Space,',
				'title_hl' => 'One Room at a Time.',
				'text' => 'It can also make daily tasks easier and more efficient by ensuring that everything has its place. From sorting and organising items to responsibly disposing of unwanted items, we can assist with decluttering various areas of your home, including bedrooms, living rooms, kitchens, and even garages. Our team is trained to handle each task with care and respect for your belongings.

Moreover, we understand that everyone’s needs and preferences are different. Therefore, we work closely with you to understand your specific requirements and create a personalised decluttering plan that aligns with your needs and lifestyle. Our goal is to transform your living space into a clutter-free, organised, and tranquil environment that enhances your overall well-being.',
				'image' => '2024/01/Untitled-design-85.png',
				'image_alt' => 'Decluttering support with In Charge Services',
				'image_small' => '',
				'features' => array(
					array(
						'icon' => 'box',
						'title' => 'Sorting & organising',
						'text' => 'Everything in its place',
					),
					array(
						'icon' => 'leaf',
						'title' => 'Responsible disposal',
						'text' => 'Unwanted items handled',
					),
					array(
						'icon' => 'home',
						'title' => 'Every room',
						'text' => 'Bedrooms to garages',
					),
					array(
						'icon' => 'heart',
						'title' => 'Judgement-free',
						'text' => 'Care and respect for your things',
					),
				),
				'buttons' => array(
					array(
						'style' => 'dark',
						'url' => 'referrals.html',
						'label' => 'Make a Referral',
					),
					array(
						'style' => 'primary',
						'url' => 'tel:+61871335516',
						'label' => '08 7133 5516',
					),
				),
			),
			'steps' => array(
				'eyebrow' => 'Getting started',
				'title' => 'Three Simple Steps',
				'title_hl' => 'to Support.',
				'lead' => 'No paperwork marathon and no pressure, just a conversation about what would actually help.',
				'steps' => array(
					array(
						'title' => 'Tell Us What You Need',
						'text' => 'Call us or send the form. We\'ll ask a few questions about your goals, your plan type and the supports you\'re looking for.',
					),
					array(
						'title' => 'Free Meet & Greet',
						'text' => 'Meet the team and your prospective support worker. If it isn\'t the right fit, we\'ll keep looking until it is.',
					),
					array(
						'title' => 'Start Your Supports',
						'text' => 'We agree on a schedule that suits your week, put it in writing and get started, with reviews whenever your needs change.',
					),
				),
				'button_label' => 'Start With Step One',
				'button_url' => '#contact-form',
			),
		),
		'continence-assessment' => array(
			'path' => '/continence-assessment/',
			'banner' => array(
				'eyebrow' => 'Assessment',
				'title' => 'Continence Assessment',
				'lead' => 'We understand the importance of feeling comfortable, supported, and confident in everyday life. We have designed our Continence Assessment services to provide personalised, respectful support that promotes dignity, independence, and improved quality of life.',
				'meta' => array(),
				'image' => '2026/01/Continence-Assessment-Banner.jpg',
				'show_form' => true,
			),
			'intro' => array(
				'eyebrow' => 'Personalised and respectful',
				'title' => 'Understand and Manage',
				'title_hl' => 'Bladder and Bowel Needs.',
				'text' => 'Continence challenges can affect many aspects of everyday life for people living with disability. That’s why In Charge Services offers its Continence Assessment service: a personalised, respectful approach that helps you understand and manage bladder and bowel needs.

The service is designed to support comfort, dignity, and independence, while fostering confidence, participation, and everyday wellbeing whether you’re an NDIS participant, self-managed or plan-managed, or a private client. We work closely with you to create a tailored assessment plan that reflects your unique needs and goals.',
				'image' => '2026/01/Medical-Assessment-1.jpg',
				'image_alt' => 'Continence assessment consultation',
				'image_small' => '2026/01/Medical-Assessment-2.jpg',
				'features' => array(
					array(
						'icon' => 'user',
						'title' => 'Your needs first',
						'text' => 'Individual needs and priorities',
					),
					array(
						'icon' => 'box',
						'title' => 'Products & aids',
						'text' => 'Suitable equipment recommended',
					),
					array(
						'icon' => 'calendar',
						'title' => 'Practical routines',
						'text' => 'Strategies that fit your day',
					),
					array(
						'icon' => 'shield',
						'title' => 'Safe & dignified',
						'text' => 'Respectful toileting practices',
					),
				),
				'buttons' => array(
					array(
						'style' => 'dark',
						'url' => 'referrals.html',
						'label' => 'Make a Referral',
					),
					array(
						'style' => 'primary',
						'url' => 'tel:+61871335516',
						'label' => '08 7133 5516',
					),
				),
			),
			'steps' => array(
				'eyebrow' => 'Getting started',
				'title' => 'Three Simple Steps',
				'title_hl' => 'to Support.',
				'lead' => 'No paperwork marathon and no pressure, just a conversation about what would actually help.',
				'steps' => array(
					array(
						'title' => 'Tell Us What You Need',
						'text' => 'Call us or send the form. We\'ll ask a few questions about your goals, your plan type and the supports you\'re looking for.',
					),
					array(
						'title' => 'Free Meet & Greet',
						'text' => 'Meet the team and your prospective support worker. If it isn\'t the right fit, we\'ll keep looking until it is.',
					),
					array(
						'title' => 'Start Your Supports',
						'text' => 'We agree on a schedule that suits your week, put it in writing and get started, with reviews whenever your needs change.',
					),
				),
				'button_label' => 'Book an Assessment',
				'button_url' => '#contact-form',
			),
			'extras' => array(
				'continence-assessment-cont-goals',
			),
		),
		'services' => array(
			'path' => '/disability-support-services/',
			'banner' => array(
				'eyebrow' => 'What we do',
				'title' => 'Our Services',
				'lead' => 'Discover a range of specialised and inclusive disability support services designed to enhance your quality of life. At In Charge Services, we believe in tailoring our offerings to meet your unique needs, ensuring a personalised and empowering experience.',
				'meta' => array(),
				'image' => '2024/01/Untitled-design-82.png',
				'show_form' => true,
			),
			'steps' => array(
				'eyebrow' => 'Getting started',
				'title' => 'Three Simple Steps',
				'title_hl' => 'to Support.',
				'lead' => 'No paperwork marathon and no pressure, just a conversation about what would actually help.',
				'steps' => array(
					array(
						'title' => 'Tell Us What You Need',
						'text' => 'Call us or send the form. We\'ll ask a few questions about your goals, your plan type and the supports you\'re looking for.',
					),
					array(
						'title' => 'Free Meet & Greet',
						'text' => 'Meet the team and your prospective support worker. If it isn\'t the right fit, we\'ll keep looking until it is.',
					),
					array(
						'title' => 'Start Your Supports',
						'text' => 'We agree on a schedule that suits your week, put it in writing and get started, with reviews whenever your needs change.',
					),
				),
				'button_label' => 'Start With Step One',
				'button_url' => '#contact-form',
			),
			'faq' => array(
				'label' => 'Questions',
				'title' => 'Common Questions,',
				'title_hl' => 'Answered.',
				'lead' => 'Everything you need to know about getting started with In Charge Services.',
				'items' => array(
					array(
						'q' => 'Do I need an NDIS plan to use In Charge Services?',
						'a' => '<p>No. We support NDIS participants (agency, plan-managed and self-managed) as well as private clients who simply want reliable help at home. Tell us your situation and we\'ll explain your options.</p>',
					),
					array(
						'q' => 'How quickly can supports start?',
						'a' => '<p>Most enquiries get a call back within one business day. After a free meet and greet, supports commonly start within the same week depending on the services and hours you need.</p>',
					),
					array(
						'q' => 'Which areas of Adelaide do you cover?',
						'a' => '<p>We\'re based at Level 1, 89 Pirie Street in the Adelaide CBD and support participants right across the Adelaide metropolitan area. Not sure if we reach your suburb? Give us a call.</p>',
					),
					array(
						'q' => 'Can I choose or change my support worker?',
						'a' => '<p>Absolutely. You meet your support worker before supports begin, and if the match isn\'t right we\'ll find someone who is, at no cost to you.</p>',
					),
					array(
						'q' => 'How much does it cost?',
						'a' => '<p>Our NDIS services are charged in line with the current NDIS Pricing Arrangements and Price Limits. For private and domestic work we\'ll give you a clear quote before anything starts.</p>',
					),
					array(
						'q' => 'Do you accept referrals from support coordinators?',
						'a' => '<p>Yes, referrals are always welcome from support coordinators, plan managers, allied health professionals and families. Send the details through our referral page or call us directly.</p>',
					),
				),
			),
			'extras' => array(
				'services-groups',
			),
		),
		'referrals' => array(
			'path' => '/referrals/',
			'banner' => array(
				'eyebrow' => 'Make a referral',
				'title' => 'Referrals',
				'lead' => 'If you know someone who could benefit from our specialised and inclusive disability support services, we invite you to refer them to In Charge and be a part of the journey towards empowerment, inclusivity, and a better quality of life.',
				'meta' => array(
					array(
						'icon' => 'shield',
						'text' => 'Registered NDIS provider',
					),
					array(
						'icon' => 'users',
						'text' => 'All plan types welcome',
					),
					array(
						'icon' => 'clock',
						'text' => 'Reply within 1 business day',
					),
				),
				'image' => '2024/01/Untitled-design-81-1024x922.png',
				'show_form' => false,
			),
			'steps' => array(
				'eyebrow' => 'Getting started',
				'title' => 'What Happens',
				'title_hl' => 'After You Refer.',
				'lead' => 'A simple, transparent process for participants, families and professionals.',
				'steps' => array(
					array(
						'title' => 'Send the Referral',
						'text' => 'Complete the form or call us. Share as much as you can about the participant\'s goals and support needs.',
					),
					array(
						'title' => 'We Get in Touch',
						'text' => 'Our team contacts you and the participant within one business day to talk through supports and availability.',
					),
					array(
						'title' => 'Meet & Start',
						'text' => 'We arrange a free meet and greet with a matched support worker, agree a schedule and get started.',
					),
				),
				'button_label' => 'Start the Referral',
				'button_url' => '#referral-form',
			),
			'extras' => array(
				'referrals-referral-form',
			),
		),
		'careers' => array(
			'path' => '/careers/',
			'banner' => array(
				'eyebrow' => 'Join our team',
				'title' => 'Careers',
				'lead' => 'We believe in the power of a dedicated and compassionate team to make a positive impact in the lives of individuals with diverse abilities. If you are passionate about creating meaningful change, fostering inclusivity, and contributing to a supportive community, we invite you to explore career opportunities with us.',
				'meta' => array(
					array(
						'icon' => 'pin',
						'text' => 'Adelaide metropolitan area',
					),
					array(
						'icon' => 'users',
						'text' => 'Local, supportive team',
					),
					array(
						'icon' => 'calendar',
						'text' => 'Flexible hours',
					),
				),
				'image' => '2024/01/Untitled-design-77-1024x922.png',
				'show_form' => false,
			),
			'intro' => array(
				'eyebrow' => 'Why work with us',
				'title' => 'A Team Built on',
				'title_hl' => 'Respect and Care.',
				'text' => 'At In Charge Services, we believe in fostering a community where each individual is valued, and our shared connections create a special bond that defines us. That applies to our team as much as the people we support.

We match workers with participants thoughtfully, so you can build consistent, meaningful relationships with the people you support.',
				'image' => '2024/01/Untitled-design-79.png',
				'image_alt' => 'In Charge Services support team',
				'image_small' => '2024/01/Untitled-design-80.png',
				'features' => array(
					array(
						'icon' => 'users',
						'title' => 'Consistent matches',
						'text' => 'Build real relationships',
					),
					array(
						'icon' => 'calendar',
						'title' => 'Flexible scheduling',
						'text' => 'Shifts that suit your week',
					),
					array(
						'icon' => 'pin',
						'title' => 'Local work',
						'text' => 'Across metropolitan Adelaide',
					),
					array(
						'icon' => 'award',
						'title' => 'Meaningful impact',
						'text' => 'Support people to thrive',
					),
				),
				'buttons' => array(
					array(
						'style' => 'dark',
						'url' => '#apply-form',
						'label' => 'Apply Now',
					),
					array(
						'style' => 'primary',
						'url' => 'tel:+61871335516',
						'label' => '08 7133 5516',
					),
				),
			),
			'extras' => array(
				'careers-roles',
				'careers-application-form',
			),
		),
		'contact' => array(
			'path' => '/contact-us/',
			'banner' => array(
				'eyebrow' => 'Get in touch',
				'title' => 'Contact Us',
				'lead' => 'Ready to embark on a journey of empowerment and support? Contact In Charge Services today. We are here to discuss your needs, answer your questions, and guide you towards the services that will help you reach your true potential.',
				'meta' => array(
					array(
						'icon' => 'phone',
						'text' => '<a href="tel:+61871335516">08 7133 5516</a>',
					),
					array(
						'icon' => 'clock',
						'text' => 'Mon to Fri, 9:00am to 5:00pm',
					),
					array(
						'icon' => 'pin',
						'text' => 'Level 1, 89 Pirie Street, Adelaide',
					),
				),
				'image' => '2024/01/Untitled-design-76-1024x922.png',
				'show_form' => false,
			),
		),
		'about' => array(
			'path' => '/about-us/',
			'banner' => array(
				'eyebrow' => '',
				'title' => 'About Us',
				'lead' => 'Your dedicated partner in disability support in Adelaide. We listen first, then tailor services to your preferences, so you can live life on your own terms.',
				'meta' => array(),
				'image' => '2024/01/Untitled-design-82.png',
				'show_form' => true,
			),
		),
		'news' => array(
			'path' => '/latest-news/',
			'banner' => array(
				'eyebrow' => '',
				'title' => 'Latest News',
				'lead' => 'News, stories and helpful updates from the In Charge Services team.',
				'meta' => array(),
				'image' => '2024/01/Untitled-design-82.png',
				'show_form' => false,
			),
		),
	);
}
