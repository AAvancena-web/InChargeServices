<?php
/**
 * Homepage.
 *
 * @package incharge
 */

get_header();
$services = ics_services();
$all      = array_merge(
	array_map( function ( $s ) { $s['group'] = 'Core Support'; return $s; }, $services['core']['items'] ),
	array_map( function ( $s ) { $s['group'] = 'Domestic Support'; return $s; }, $services['domestic']['items'] )
);
$team     = array( '2024/02/Darwin-Owner.png', '2024/02/Myra-Business-and-Admin-Manager.png', '2024/02/Kim-_-Disability-Support-Worker.png', '2024/02/MIchael-Support-Worker.png', '2024/02/Gualy-Disability-and-Commuity-Support-Worker.png' );
$faqs     = array(
	array( 'Do I need an NDIS plan to use In Charge Services?', 'No. We support NDIS participants (agency, plan-managed and self-managed) as well as private clients who simply want reliable help at home. Tell us your situation and we\'ll explain your options.' ),
	array( 'How quickly can supports start?', 'Most enquiries get a call back within one business day. After a free meet and greet, supports commonly start within the same week depending on the services and hours you need.' ),
	array( 'Which areas of Adelaide do you cover?', 'We\'re based at Level 1, 89 Pirie Street in the Adelaide CBD and support participants right across the Adelaide metropolitan area. Not sure if we reach your suburb? Give us a call.' ),
	array( 'Can I choose or change my support worker?', 'Absolutely. You meet your support worker before supports begin, and if the match isn\'t right we\'ll find someone who is, at no cost to you.' ),
	array( 'How much does it cost?', 'Our NDIS services are charged in line with the current NDIS Pricing Arrangements and Price Limits. For private and domestic work we\'ll give you a clear quote before anything starts.' ),
	array( 'Do you accept referrals from support coordinators?', 'Yes, referrals are always welcome from support coordinators, plan managers, allied health professionals and families. Send the details through our referral page or call us directly.' ),
);
?>

<!-- ============ HERO ============ -->
<section class="hero" aria-labelledby="hero-title">
	<div class="hero__media" aria-hidden="true">
		<img src="<?php echo esc_url( ics_img( '2024/01/Untitled-design-82.png' ) ); ?>" alt="" width="1600" height="900" fetchpriority="high">
	</div>
	<div class="hero__overlay" aria-hidden="true"></div>
	<div class="container hero__inner">
		<div class="hero__content">
			<span class="eyebrow eyebrow--light"><span class="eyebrow__mark" aria-hidden="true"></span>NDIS registered provider &middot; Adelaide &amp; surrounds</span>
			<h1 id="hero-title" class="hero__title">NDIS Disability Support &amp; Services That Put <span class="hl">You In Charge.</span></h1>
			<p class="hero__lead">Whether you're NDIS funded, self-managed, plan-managed or a private client, we build a support plan around your goals: personal care, social support, community access and everything that keeps your home running. Local Adelaide team, matched support workers, no waitlist.</p>
			<div class="hero__ctas">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><span>Call <?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
				<a class="btn btn--white btn--lg" href="#services"><span>Our Services</span><?php ics_the_icon( 'arrow' ); ?></a>
				<span class="ndis-chip">
					<img src="<?php echo esc_url( ics_img( '2024/01/Untitled-design-26-300x201.png' ) ); ?>" alt="Registered NDIS provider" width="72" height="48">
					<span><strong>Registered</strong>NDIS provider</span>
				</span>
			</div>
			<ul class="hero__ticks">
				<li><?php ics_the_icon( 'check' ); ?>Referrals welcome</li>
				<li><?php ics_the_icon( 'check' ); ?>Screened &amp; qualified workers</li>
				<li><?php ics_the_icon( 'check' ); ?>Free meet &amp; greet</li>
			</ul>
		</div>

		<div class="form-card" id="hero-form">
			<div class="form-card__head">
				<span class="form-card__icon"><?php ics_the_icon( 'heart' ); ?></span>
				<div>
					<h2 class="form-card__title">Get Support Started</h2>
					<p>No waitlist. We'll call you back within one business day.</p>
				</div>
			</div>
			<?php ics_enquiry_form( 'hero' ); ?>
		</div>
	</div>
</section>

<!-- ============ INTRO / ABOUT ============ -->
<section class="section intro" aria-labelledby="intro-title">
	<div class="container intro__inner">
		<div class="intro__media" data-reveal>
			<figure class="intro__main"><img src="<?php echo esc_url( ics_img( '2024/01/Untitled-design-76-1024x922.png' ) ); ?>" alt="In Charge Services community and support team" width="1024" height="922" loading="lazy" data-parallax></figure>
			<figure class="intro__small float-y"><img src="<?php echo esc_url( ics_img( '2024/01/Untitled-design-72-1024x922.png' ) ); ?>" alt="Support worker holding a participant's hands" width="1024" height="922" loading="lazy"></figure>
			<div class="intro__badge">
				<img src="<?php echo esc_url( ics_img( '2024/01/Untitled-design-26-300x201.png' ) ); ?>" alt="Registered NDIS provider" width="96" height="64" loading="lazy">
				<span><strong>Registered</strong>NDIS provider</span>
			</div>
		</div>
		<div class="intro__content">
			<span class="eyebrow" data-reveal><span class="eyebrow__mark" aria-hidden="true"></span>About In Charge Services</span>
			<h2 id="intro-title" class="section-title" data-reveal>Local Adelaide Support That <span class="hl">Puts You First.</span></h2>
			<p class="section-lead" data-reveal>Welcome to In Charge Services, your dedicated partner in disability support in Adelaide, SA, Australia. At In Charge, we believe in fostering a community where each individual is valued, and our shared connections create a special bond that defines us.</p>
			<ul class="intro__features" data-reveal>
				<li><span><?php ics_the_icon( 'shield' ); ?></span><div><strong>Registered NDIS provider</strong>Audited &amp; compliant</div></li>
				<li><span><?php ics_the_icon( 'users' ); ?></span><div><strong>Matched support workers</strong>Screened, trained, consistent</div></li>
				<li><span><?php ics_the_icon( 'calendar' ); ?></span><div><strong>Flexible scheduling</strong>Support that fits your week</div></li>
				<li><span><?php ics_the_icon( 'layers' ); ?></span><div><strong>All plan types welcome</strong>NDIS, self &amp; plan managed, private</div></li>
			</ul>
			<ul class="intro__stats" data-reveal>
				<li><strong><span data-count="1">1</span> day</strong><span>Response time</span></li>
				<li><strong><span data-count="8">8</span></strong><span>Support services</span></li>
				<li><strong>No</strong><span>Waitlist</span></li>
				<li><strong>Free</strong><span>Meet &amp; greet</span></li>
			</ul>
			<div class="btn-row" data-reveal>
				<a class="btn btn--dark btn--lg" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><span>About Us</span><?php ics_the_icon( 'arrow' ); ?></a>
				<a class="btn btn--primary btn--lg" href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><span><?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
			</div>
		</div>
	</div>
</section>

<!-- ============ SERVICES STRIP ============ -->
<section class="section services" id="services" aria-labelledby="services-title">
	<div class="grid-bg" aria-hidden="true"></div>
	<div class="container">
		<header class="section-head section-head--center" data-reveal>
			<span class="eyebrow eyebrow--light"><span class="eyebrow__mark" aria-hidden="true"></span>What we can do for you</span>
			<h2 id="services-title" class="section-title section-title--light">Support for Daily Life and <span class="hl">the Home Around It.</span></h2>
			<p class="section-lead section-lead--light">Choose the supports you want, when you want them. Everything can be delivered on its own or combined into one simple schedule.</p>
		</header>
		<div class="strip" data-reveal>
			<?php foreach ( $all as $i => $svc ) : ?>
				<a class="strip__item<?php echo 0 === $i ? ' is-active' : ''; ?>" href="<?php echo esc_url( $svc['url'] ); ?>">
					<img src="<?php echo esc_url( ics_img( $svc['img'] ) ); ?>" alt="<?php echo esc_attr( $svc['alt'] ); ?>" width="1024" height="922" loading="lazy">
					<span class="strip__shade" aria-hidden="true"></span>
					<span class="strip__tag"><?php echo esc_html( $svc['group'] ); ?></span>
					<span class="strip__body">
						<span class="strip__icon"><?php ics_the_icon( $svc['icon'] ); ?></span>
						<span class="strip__title"><?php echo esc_html( $svc['title'] ); ?></span>
						<span class="strip__text"><?php echo esc_html( $svc['text'] ); ?></span>
						<span class="strip__more">Learn More<?php ics_the_icon( 'arrow' ); ?></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
		<div class="btn-row btn-row--center services__foot" data-reveal>
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/disability-support-services/' ) ); ?>"><span>View All Services</span><?php ics_the_icon( 'arrow' ); ?></a>
			<a class="btn btn--white btn--lg" href="<?php echo esc_url( home_url( '/continence-assessment/' ) ); ?>"><span>Continence Assessment</span><?php ics_the_icon( 'arrow' ); ?></a>
		</div>
	</div>
</section>

<!-- ============ STACKED CARDS ============ -->
<section class="section stack" aria-labelledby="stack-title">
	<div class="container">
		<header class="section-head section-head--center" data-reveal>
			<span class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span>How we support you</span>
			<h2 id="stack-title" class="section-title">One Provider for <span class="hl">Every Part of Your Week.</span></h2>
			<p class="section-lead">Personal care and household help under one plan, so you are not juggling multiple providers.</p>
		</header>

		<div class="stack__list">
			<article class="stack__card" style="--i:0">
				<div class="stack__text">
					<div class="stack__meta"><span class="stack__num">01</span><span class="tag">Core Support</span></div>
					<h3>Personal, Social &amp; Community Support</h3>
					<p>Respectful, person-centred support delivered at your pace and on your terms, from daily routines to getting out and about in your community.</p>
					<ul class="ticks">
						<?php foreach ( $services['core']['items'] as $s ) : ?>
							<li><?php ics_the_icon( 'check' ); ?><a href="<?php echo esc_url( $s['url'] ); ?>"><?php echo esc_html( $s['title'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<a class="btn btn--primary" href="<?php echo esc_url( $services['core']['url'] ); ?>"><span>Explore Core Support</span><?php ics_the_icon( 'arrow' ); ?></a>
				</div>
				<figure class="stack__img"><img src="<?php echo esc_url( ics_img( '2024/01/Untitled-design-71-1024x922.png' ) ); ?>" alt="Support worker assisting a participant at home" width="1024" height="922" loading="lazy"></figure>
			</article>

			<article class="stack__card" style="--i:1">
				<div class="stack__text">
					<div class="stack__meta"><span class="stack__num">02</span><span class="tag">Domestic Support</span></div>
					<h3>A Safe, Tidy &amp; Accessible Home</h3>
					<p>Practical household help that keeps your home safe, healthy and easy to move around in, all year round.</p>
					<ul class="ticks">
						<?php foreach ( $services['domestic']['items'] as $s ) : ?>
							<li><?php ics_the_icon( 'check' ); ?><a href="<?php echo esc_url( $s['url'] ); ?>"><?php echo esc_html( $s['title'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<a class="btn btn--primary" href="<?php echo esc_url( $services['domestic']['url'] ); ?>"><span>Explore Domestic Support</span><?php ics_the_icon( 'arrow' ); ?></a>
				</div>
				<figure class="stack__img"><img src="<?php echo esc_url( ics_img( '2024/01/cleaning-1024x922.png' ) ); ?>" alt="House cleaning services in Adelaide" width="1024" height="922" loading="lazy"></figure>
			</article>

			<article class="stack__card" style="--i:2">
				<div class="stack__text">
					<div class="stack__meta"><span class="stack__num">03</span><span class="tag">Using Your NDIS Plan</span></div>
					<h3>Get the Help You Need From the Funding You Already Have</h3>
					<p>Our support workers and coordinators listen first, then tailor services to your preferences. Not sure what your plan covers? Ask us, it's free.</p>
					<ul class="ticks">
						<li><?php ics_the_icon( 'check' ); ?>NDIA (agency) managed</li>
						<li><?php ics_the_icon( 'check' ); ?>Plan managed</li>
						<li><?php ics_the_icon( 'check' ); ?>Self managed</li>
						<li><?php ics_the_icon( 'check' ); ?>Private clients</li>
					</ul>
					<div class="btn-row">
						<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><span>Contact Us</span><?php ics_the_icon( 'arrow' ); ?></a>
						<a class="btn btn--dark" href="https://www.ndis.gov.au/providers/pricing-arrangements" target="_blank" rel="noopener"><span>NDIS Pricing</span><?php ics_the_icon( 'external' ); ?></a>
					</div>
				</div>
				<figure class="stack__img"><img src="<?php echo esc_url( ics_img( '2024/01/Untitled-design-73.png' ) ); ?>" alt="Reviewing NDIS plan options" width="960" height="1080" loading="lazy"></figure>
			</article>
		</div>
	</div>
</section>

<!-- ============ WHY ============ -->
<section class="section why" aria-labelledby="why-title">
	<div class="grid-bg" aria-hidden="true"></div>
	<div class="container why__inner">
		<div class="why__media" data-reveal>
			<img src="<?php echo esc_url( ics_img( '2024/02/Darwin-Owner-scaled.jpg' ) ); ?>" alt="Darwin, owner of In Charge Services" width="1067" height="1600" loading="lazy" data-parallax>
			<div class="why__badge">
				<strong><span data-count="1">1</span> day</strong>
				<span>Typical response time to a new enquiry</span>
			</div>
			<div class="why__team">
				<div class="avatars" aria-hidden="true">
					<?php foreach ( $team as $t ) : ?>
						<img src="<?php echo esc_url( ics_img( $t ) ); ?>" alt="" width="44" height="44" loading="lazy">
					<?php endforeach; ?>
				</div>
				<span><strong>Local Adelaide team</strong>Based on Pirie Street</span>
			</div>
		</div>
		<div class="why__content">
			<span class="eyebrow eyebrow--light" data-reveal><span class="eyebrow__mark" aria-hidden="true"></span>The In Charge difference</span>
			<h2 id="why-title" class="section-title section-title--light" data-reveal>Support Built Around Your Choices, <span class="hl">Not Our Roster.</span></h2>
			<p class="section-lead section-lead--light" data-reveal>Our goal is to empower you with services that respect your choices and autonomy. We tailor everything to your needs and goals so you can live independently.</p>
			<ol class="vtl" data-vtl>
				<span class="vtl__line" aria-hidden="true"><span></span></span>
				<li data-reveal><span class="vtl__node"><?php ics_the_icon( 'users' ); ?></span><div><h3>You Choose Your Team</h3><p>Meet your support worker before you commit, and stay with the same familiar faces.</p></div></li>
				<li data-reveal><span class="vtl__node"><?php ics_the_icon( 'layers' ); ?></span><div><h3>One Provider, Every Support</h3><p>Personal care and household help under one plan, so you are not juggling multiple providers.</p></div></li>
				<li data-reveal><span class="vtl__node"><?php ics_the_icon( 'dollar' ); ?></span><div><h3>Clear NDIS Pricing</h3><p>We charge in line with the NDIS Pricing Arrangements, so there are no surprises on your statement.</p></div></li>
				<li data-reveal><span class="vtl__node"><?php ics_the_icon( 'pin' ); ?></span><div><h3>Local Adelaide Team</h3><p>Based on Pirie Street, supporting participants right across the Adelaide metro area.</p></div></li>
			</ol>
			<div class="btn-row" data-reveal>
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><span>Contact Us</span><?php ics_the_icon( 'arrow' ); ?></a>
				<a class="btn btn--white btn--lg" href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><span><?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
			</div>
		</div>
	</div>
</section>

<!-- ============ STEPS ============ -->
<section class="section steps" aria-labelledby="steps-title">
	<div class="container">
		<header class="section-head section-head--center" data-reveal>
			<span class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span>Getting started</span>
			<h2 id="steps-title" class="section-title">Three Simple Steps <span class="hl">to Support.</span></h2>
			<p class="section-lead">No paperwork marathon and no pressure, just a conversation about what would actually help.</p>
		</header>
		<ol class="steps__grid" data-steps>
			<span class="steps__line" aria-hidden="true"><span></span></span>
			<li class="step" data-reveal>
				<span class="step__num">01</span>
				<span class="step__icon"><?php ics_the_icon( 'chat' ); ?></span>
				<h3>Tell Us What You Need</h3>
				<p>Call us or send the form. We'll ask a few questions about your goals, your plan type and the supports you're looking for.</p>
			</li>
			<li class="step" data-reveal style="--d:.12s">
				<span class="step__num">02</span>
				<span class="step__icon"><?php ics_the_icon( 'handshake' ); ?></span>
				<h3>Free Meet &amp; Greet</h3>
				<p>Meet the team and your prospective support worker. If it isn't the right fit, we'll keep looking until it is.</p>
			</li>
			<li class="step" data-reveal style="--d:.24s">
				<span class="step__num">03</span>
				<span class="step__icon"><?php ics_the_icon( 'calendar' ); ?></span>
				<h3>Start Your Supports</h3>
				<p>We agree on a schedule that suits your week, put it in writing and get started, with reviews whenever your needs change.</p>
			</li>
		</ol>
		<div class="btn-row btn-row--center" data-reveal>
			<a class="btn btn--dark btn--lg" href="#hero-form" data-focus-form><span>Start With Step One</span><?php ics_the_icon( 'arrow' ); ?></a>
		</div>
	</div>
</section>

<!-- ============ FAQ ============ -->
<section class="section faq" aria-labelledby="faq-title">
	<div class="container faq__inner">
		<div class="faq__intro" data-reveal>
			<span class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span>Questions</span>
			<h2 id="faq-title" class="section-title">Common Questions, <span class="hl">Answered.</span></h2>
			<p class="section-lead">Everything you need to know about getting started with In Charge Services.</p>
			<div class="faq__card">
				<span class="faq__card-icon"><?php ics_the_icon( 'phone' ); ?></span>
				<div>
					<strong>Still have a question?</strong>
					<span>Our friendly team is here to help.</span>
				</div>
				<a class="btn btn--primary" href="<?php echo esc_attr( ics_tel() ); ?>"><span><?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
			</div>
		</div>
		<div class="accordion">
			<?php foreach ( $faqs as $i => $faq ) : ?>
				<details class="accordion__item" data-reveal style="--d:<?php echo esc_attr( $i * 0.05 ); ?>s" <?php echo 0 === $i ? 'open' : ''; ?>>
					<summary><span class="accordion__n"><?php echo esc_html( str_pad( $i + 1, 2, '0', STR_PAD_LEFT ) ); ?></span><span class="accordion__q"><?php echo esc_html( $faq[0] ); ?></span><span class="accordion__icon"><?php ics_the_icon( 'plus' ); ?></span></summary>
					<div class="accordion__body"><p><?php echo esc_html( $faq[1] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<script type="application/ld+json">
<?php
echo wp_json_encode(
	array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array_map(
			function ( $f ) {
				return array(
					'@type'          => 'Question',
					'name'           => $f[0],
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $f[1],
					),
				);
			},
			$faqs
		),
	)
);
?>
</script>

<?php
get_footer();
