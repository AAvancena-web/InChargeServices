<?php
/**
 * Default homepage and shared section content (approved design).
 * Override any value with the ACF fields on the Home page.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Homepage and shared defaults.
 *
 * @return array
 */
function ics_home_content() {
	return array(
		'hero' => array(
			'badge' => 'NDIS registered provider · Adelaide & surrounds',
			'title' => 'NDIS Disability Support & Services That Put You',
			'title_hl' => 'In Charge.',
			'lead' => 'Whether you\'re NDIS funded, self-managed, plan-managed or a private client, we build a support plan around your goals: personal care, social support, community access and everything that keeps your home running. Local Adelaide team, matched support workers, no waitlist.',
			'image' => '2024/01/Untitled-design-71-1024x922.png',
			'image_alt' => 'A smiling support worker walking beside a laughing young girl in her wheelchair',
			'note_1_small' => 'Care that feels like',
			'note_1_big' => 'family.',
			'note_2_small' => 'You\'re not a booking here.',
			'note_2_big' => 'You\'re one of us.',
			'button_label' => 'Let\'s Have a Chat',
		),
		'belief' => array(
			'label' => 'What we believe',
			'text' => 'The best support does not feel like a service. It feels like someone in your corner. Someone who knows how you take your tea, who notices when you are having a hard day, and who shows up with a smile, every single time.',
			'highlight' => 'corner., tea,, smile,',
		),
		'story' => array(
			'eyebrow' => 'The little things',
			'title' => 'Care Lives in the',
			'title_hl' => 'Small Moments.',
			'moments' => array(
				array(
					'label' => 'A warm hello',
					'title' => 'It Starts at the Front Door.',
					'text' => 'A friendly face you have already met, arriving when we said we would. No strangers, no rushing, just someone glad to see you.',
					'image' => '2024/01/Untitled-design-72-1024x922.png',
				),
				array(
					'label' => 'Your way',
					'title' => 'A Morning That Feels Like Yours.',
					'text' => 'Showering, dressing and getting ready, done gently and with dignity, at your pace and in the order you like. You are always the one in charge.',
					'image' => '2024/01/Untitled-design-76-1024x922.png',
				),
				array(
					'label' => 'Together',
					'title' => 'Laughter Back in the Kitchen.',
					'text' => 'Cooking a favourite recipe, sharing a cuppa, a good chat about the footy. Companionship is not an extra. It is the whole point.',
					'image' => '2024/01/social-support-1-1024x922.png',
				),
				array(
					'label' => 'Out and about',
					'title' => 'The World, Within Reach Again.',
					'text' => 'The café you used to love, a class you have always wanted to try, a visit to family. We help you get there and enjoy being there.',
					'image' => '2024/01/community-access-1024x922.png',
				),
				array(
					'label' => 'Home',
					'title' => 'A Home That Feels Like Home.',
					'text' => 'Fresh sheets, a tidy garden, a fixed tap, a little more space to breathe. The quiet things that make every day a bit easier.',
					'image' => '2024/01/gardening-1024x922.png',
				),
			),
		),
		'services' => array(
			'eyebrow' => 'What we can do for you',
			'title' => 'Support for Daily Life and',
			'title_hl' => 'the Home Around It.',
			'lead' => 'Choose the supports you want, when you want them. Everything can be delivered on its own or combined into one simple schedule.',
		),
		'promises' => array(
			'label' => 'From our hearts to yours',
			'title' => 'Our Promises to',
			'title_hl' => 'You.',
			'cards' => array(
				array(
					'title' => 'We will never rush you.',
					'text' => 'Your pace is the right pace. Every visit is planned with enough time to do things properly and kindly.',
				),
				array(
					'title' => 'You will always choose your team.',
					'text' => 'Meet your support worker before anything begins. If it does not feel right, we keep looking, at no cost to you.',
				),
				array(
					'title' => 'We will treat your home with respect.',
					'text' => 'It is your space, your routines and your things. We look after them the way we would want ours looked after.',
				),
				array(
					'title' => 'We will always be honest with you.',
					'text' => 'Clear NDIS pricing, plain answers and no surprises on your statement. Trust is something we earn every visit.',
				),
			),
			'button_label' => 'Meet Your Support Worker',
		),
		'doors' => array(
			'label' => 'However you are feeling today',
			'title' => 'You Are Welcome',
			'title_hl' => 'Here.',
			'lead' => 'Reaching out can be the hardest part. Wherever you are starting from, we will take it from here, together.',
			'items' => array(
				array(
					'icon' => 'user',
					'title' => 'I\'m looking for support for myself',
					'text' => 'Tell us a little about you and what would make life easier. No forms to get right, no wrong answers.',
					'button' => 'Start a gentle chat',
					'url' => '#hero-form',
				),
				array(
					'icon' => 'users',
					'title' => 'I\'m a family member or carer',
					'text' => 'Caring for someone you love is a lot. Let us share the load so you can simply be family again.',
					'button' => 'Talk to our team',
					'url' => '#hero-form',
				),
				array(
					'icon' => 'handshake',
					'title' => 'I\'m a support coordinator',
					'text' => 'Referrals are always welcome. We respond quickly and keep you in the loop from the very first call.',
					'button' => 'Make a referral',
					'url' => '/referrals/',
				),
			),
		),
		'plan_band' => array(
			'eyebrow' => 'Using your NDIS plan',
			'title' => 'Get the Help You Need From',
			'title_hl' => 'the Funding You Already Have.',
			'text' => 'Our support workers and coordinators listen first, then tailor services to your preferences, so you can live life on your own terms. Not sure what your plan covers?',
			'script' => 'Ask us, it\'s free.',
			'button_label' => 'Contact Us',
			'pricing_label' => 'NDIS Pricing',
			'pricing_url' => 'https://www.ndis.gov.au/providers/pricing-and-payments/pricing/pricing-arrangements',
		),
		'steps' => array(
			'eyebrow' => 'Getting started',
			'title' => 'Three Simple Steps to',
			'title_hl' => 'Support.',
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
			'note' => 'and we stay by your side',
			'button_label' => '',
			'button_url' => '',
		),
		'faq' => array(
			'label' => 'Questions',
			'title' => 'Common Questions,',
			'title_hl' => 'Answered.',
			'lead' => 'Everything you need to know about getting started with In Charge Services.',
			'items' => array(
				array(
					'q' => 'Do I need an NDIS plan to use In Charge Services?',
					'a' => 'No. We support NDIS participants (agency, plan-managed and self-managed) as well as private clients who simply want reliable help at home. Tell us your situation and we\'ll explain your options.',
				),
				array(
					'q' => 'How quickly can supports start?',
					'a' => 'Most enquiries get a call back within one business day. After a free meet and greet, supports commonly start within the same week depending on the services and hours you need.',
				),
				array(
					'q' => 'Which areas of Adelaide do you cover?',
					'a' => 'We\'re based at Level 1, 89 Pirie Street in the Adelaide CBD and support participants right across the Adelaide metropolitan area. Not sure if we reach your suburb? Give us a call.',
				),
				array(
					'q' => 'Can I choose or change my support worker?',
					'a' => 'Absolutely. You meet your support worker before supports begin, and if the match isn\'t right we\'ll find someone who is, at no cost to you.',
				),
				array(
					'q' => 'How much does it cost?',
					'a' => 'Our NDIS services are charged in line with the current NDIS Pricing Arrangements and Price Limits. For private and domestic work we\'ll give you a clear quote before anything starts.',
				),
				array(
					'q' => 'Do you accept referrals from support coordinators?',
					'a' => 'Yes, referrals are always welcome from support coordinators, plan managers, allied health professionals and families. Send the details through our <a href="/referrals/">referral page</a> or call us directly.',
				),
			),
		),
		'get_in_touch' => array(
			'eyebrow' => 'Get in touch',
			'script' => 'Whenever you\'re ready',
			'title' => 'Let\'s Start With a',
			'title_hl' => 'Conversation.',
			'text' => 'No pressure, no waitlist and no paperwork marathon. Just a friendly call back within one business day, then a free meet and greet so you can see if we feel right for you.',
		),
	);
}
