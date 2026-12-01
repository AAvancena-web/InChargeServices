<?php
/**
 * Homepage.
 *
 * @package incharge
 */

get_header();
$services = ics_services();
$faqs     = array(
	array( 'Do I need an NDIS plan to use In Charge Services?', 'No. We support NDIS participants (agency, plan-managed and self-managed) as well as private clients who simply want reliable help at home. Tell us your situation and we\'ll explain your options.' ),
	array( 'How quickly can supports start?', 'Most enquiries get a call back within one business day. After a free meet and greet, supports commonly start within the same week depending on the services and hours you need.' ),
	array( 'Which areas of Adelaide do you cover?', 'We\'re based at Level 1, 89 Pirie Street in the Adelaide CBD and support participants right across the Adelaide metropolitan area. Not sure if we reach your suburb? Give us a call.' ),
	array( 'Can I choose or change my support worker?', 'Absolutely. You meet your support worker before supports begin, and if the match isn\'t right we\'ll find someone who is, at no cost to you.' ),
	array( 'How much does it cost?', 'Our NDIS services are charged in line with the current NDIS Pricing Arrangements and Price Limits. For private and domestic work we\'ll give you a clear quote before anything starts.' ),
	array( 'Do you accept referrals from support coordinators?', 'Yes, referrals are always welcome from support coordinators, plan managers, allied health professionals and families. Send the details through our referral page or call us directly.' ),
);
?>

<!-- HERO -->
<section class="hero" aria-labelledby="hero-title">
	<div class="hero__bg" aria-hidden="true">
		<span class="orb orb--1"></span><span class="orb orb--2"></span>
		<span class="hero__grid"></span>
		<span class="diamonds diamonds--b"></span>
	</div>
	<div class="container hero__inner">
		<div class="hero__content">
			<span class="hero__badge"><?php ics_the_icon( 'check-circle' ); ?>NDIS registered provider &middot; Adelaide &amp; surrounds</span>
			<h1 id="hero-title" class="hero__title">NDIS Disability Support &amp; Services That Put <em>You In Charge</em></h1>
			<p class="hero__lead">Whether you're NDIS funded, self-managed, plan-managed or a private client, we build a support plan around your goals: personal care, social support, community access and everything that keeps your home running. Local Adelaide team, matched support workers, no waitlist.</p>
			<div class="hero__ctas">
				<a class="btn btn--primary btn--lg" href="#hero-form" data-focus-form><span>Get support started</span><?php ics_the_icon( 'arrow' ); ?></a>
				<a class="btn btn--light btn--lg" href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><span><?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
			</div>
			<ul class="hero__ticks">
				<li><?php ics_the_icon( 'check' ); ?>Referrals welcome</li>
				<li><?php ics_the_icon( 'check' ); ?>Screened &amp; qualified workers</li>
				<li><?php ics_the_icon( 'check' ); ?>Free meet &amp; greet</li>
			</ul>
			<div class="hero__proof">
				<img src="<?php echo esc_url( ics_img( '2024/01/Untitled-design-26-300x201.png' ) ); ?>" alt="Registered NDIS provider" width="120" height="80">
				<div class="hero__proof-text">
					<strong>1 business day</strong>
					<span>Typical response time to a new enquiry</span>
				</div>
			</div>
		</div>

		<div class="hero__form">
			<div class="form-card" id="hero-form">
				<div class="form-card__head">
					<span class="form-card__kicker"><span class="live-dot" aria-hidden="true"></span>Now taking new clients</span>
					<h2 class="form-card__title">Get support started</h2>
					<p>Tell us what you need and we'll call you back within one business day.</p>
				</div>
				<?php ics_enquiry_form( 'hero' ); ?>
			</div>
		</div>
	</div>
</section>

<!-- TRUST STRIP -->
<section class="trust" aria-label="Why families trust us">
	<div class="container">
		<ul class="trust__grid" data-reveal>
			<li><span class="trust__icon"><?php ics_the_icon( 'shield' ); ?></span><div><strong>Registered NDIS provider</strong><span>Audited &amp; compliant</span></div></li>
			<li><span class="trust__icon"><?php ics_the_icon( 'users' ); ?></span><div><strong>Matched support workers</strong><span>Screened, trained, consistent</span></div></li>
			<li><span class="trust__icon"><?php ics_the_icon( 'calendar' ); ?></span><div><strong>Flexible scheduling</strong><span>Support that fits your week</span></div></li>
			<li><span class="trust__icon"><?php ics_the_icon( 'layers' ); ?></span><div><strong>All plan types welcome</strong><span>NDIS, self &amp; plan managed, private</span></div></li>
		</ul>
	</div>
</section>

<!-- SERVICES -->
<section class="section services" id="services" aria-labelledby="services-title">
	<div class="container">
		<header class="section-head section-head--center" data-reveal>
			<?php ics_eyebrow( 'Our services' ); ?>
			<h2 id="services-title" class="section-title">Support for daily life and <em>the home around it</em></h2>
			<p class="section-lead">Choose the supports you want, when you want them. Everything below can be delivered on its own or combined into one simple schedule.</p>
		</header>

		<?php foreach ( $services as $key => $group ) : ?>
			<div class="service-group service-group--<?php echo esc_attr( $key ); ?>">
				<div class="service-group__head" data-reveal>
					<h3 class="service-group__title"><span class="service-group__num"><?php echo 'core' === $key ? '01' : '02'; ?></span><?php echo esc_html( $group['label'] ); ?></h3>
					<a class="btn btn--outline-solid" href="<?php echo esc_url( $group['url'] ); ?>"><span>Explore <?php echo esc_html( strtolower( $group['label'] ) ); ?></span><?php ics_the_icon( 'arrow' ); ?></a>
				</div>
				<div class="card-grid card-grid--<?php echo count( $group['items'] ); ?>">
					<?php foreach ( $group['items'] as $i => $svc ) : ?>
						<a class="service-card" href="<?php echo esc_url( $svc['url'] ); ?>" data-reveal style="--d:<?php echo esc_attr( $i * 0.08 ); ?>s">
							<span class="service-card__media">
								<img src="<?php echo esc_url( ics_img( $svc['img'] ) ); ?>" alt="<?php echo esc_attr( $svc['alt'] ); ?>" width="1024" height="922" loading="lazy">
								<span class="service-card__icon"><?php ics_the_icon( $svc['icon'] ); ?></span>
							</span>
							<span class="service-card__body">
								<span class="service-card__title"><?php echo esc_html( $svc['title'] ); ?></span>
								<span class="service-card__text"><?php echo esc_html( $svc['text'] ); ?></span>
								<span class="service-card__more">Learn more<?php ics_the_icon( 'arrow' ); ?></span>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endforeach; ?>

		<a class="also-card" href="<?php echo esc_url( home_url( '/continence-assessment/' ) ); ?>" data-reveal>
			<span class="also-card__icon"><?php ics_the_icon( 'heart' ); ?></span>
			<span class="also-card__text"><strong>Also available: Continence Assessment</strong><span>Discreet, professional assessment and support to help you feel comfortable and confident every day.</span></span>
			<span class="also-card__arrow"><?php ics_the_icon( 'arrow' ); ?></span>
		</a>
	</div>
</section>

<!-- MARQUEE -->
<div class="marquee" aria-hidden="true">
	<div class="marquee__track">
		<?php for ( $r = 0; $r < 2; $r++ ) : ?>
			<div class="marquee__row">
				<?php foreach ( array( 'Personal Care', 'Social Support', 'Community Access', 'Cleaning', 'Gardening', 'Maintenance', 'Decluttering', 'Continence Assessment' ) as $m ) : ?>
					<span><?php echo esc_html( $m ); ?></span><i></i>
				<?php endforeach; ?>
			</div>
		<?php endfor; ?>
	</div>
</div>

<!-- WHY US -->
<section class="section why" aria-labelledby="why-title">
	<div class="container why__inner">
		<div class="why__media" data-reveal>
			<div class="why__frame">
				<img src="<?php echo esc_url( ics_img( '2024/01/Untitled-design-72-1024x922.png' ) ); ?>" alt="In Charge Services support worker with a participant" width="1024" height="922" loading="lazy" data-parallax>
			</div>
			<div class="why__stat float-y">
				<strong><span data-count="1">1</span> day</strong>
				<span>Typical response time to a new enquiry</span>
			</div>
			<div class="why__chip float-y float-y--slow">
				<?php ics_the_icon( 'handshake' ); ?>
				<span><strong>Free</strong> meet &amp; greet</span>
			</div>
			<span class="diamonds diamonds--why" aria-hidden="true"></span>
		</div>
		<div class="why__content">
			<header class="section-head" data-reveal>
				<?php ics_eyebrow( 'Why choose us' ); ?>
				<h2 id="why-title" class="section-title">Support built around your choices, <em>not our roster</em></h2>
				<p class="section-lead">Our goal is to empower you with services that respect your choices and autonomy. We tailor everything to your needs and goals so you can live independently, at home and in your community.</p>
			</header>
			<ul class="feature-list">
				<li data-reveal style="--d:.05s"><span class="feature-list__icon"><?php ics_the_icon( 'users' ); ?></span><div><h3>You choose your team</h3><p>Meet your support worker before you commit, and stay with the same familiar faces.</p></div></li>
				<li data-reveal style="--d:.1s"><span class="feature-list__icon"><?php ics_the_icon( 'layers' ); ?></span><div><h3>One provider, every support</h3><p>Personal care and household help under one plan, so you are not juggling multiple providers.</p></div></li>
				<li data-reveal style="--d:.15s"><span class="feature-list__icon"><?php ics_the_icon( 'dollar' ); ?></span><div><h3>Clear NDIS pricing</h3><p>We charge in line with the NDIS Pricing Arrangements, so there are no surprises on your statement.</p></div></li>
				<li data-reveal style="--d:.2s"><span class="feature-list__icon"><?php ics_the_icon( 'pin' ); ?></span><div><h3>Local Adelaide team</h3><p>Based on Pirie Street, supporting participants right across the Adelaide metro area.</p></div></li>
			</ul>
			<div class="btn-row" data-reveal>
				<a class="btn btn--dark btn--lg" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><span>Contact Us</span><?php ics_the_icon( 'arrow' ); ?></a>
				<a class="text-link" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">More about us<?php ics_the_icon( 'arrow' ); ?></a>
			</div>
		</div>
	</div>
</section>

<!-- STEPS -->
<section class="section steps" aria-labelledby="steps-title">
	<div class="container">
		<header class="section-head section-head--center" data-reveal>
			<?php ics_eyebrow( 'Getting started' ); ?>
			<h2 id="steps-title" class="section-title">Three simple steps <em>to support</em></h2>
			<p class="section-lead">No paperwork marathon and no pressure, just a conversation about what would actually help.</p>
		</header>
		<ol class="steps__list" data-steps>
			<span class="steps__line" aria-hidden="true"><span></span></span>
			<li class="step" data-reveal>
				<span class="step__num">01</span>
				<span class="step__icon"><?php ics_the_icon( 'chat' ); ?></span>
				<h3>Tell us what you need</h3>
				<p>Call us or send the form. We'll ask a few questions about your goals, your plan type and the supports you're looking for.</p>
			</li>
			<li class="step" data-reveal style="--d:.12s">
				<span class="step__num">02</span>
				<span class="step__icon"><?php ics_the_icon( 'handshake' ); ?></span>
				<h3>Free meet &amp; greet</h3>
				<p>Meet the team and your prospective support worker. If it isn't the right fit, we'll keep looking until it is.</p>
			</li>
			<li class="step" data-reveal style="--d:.24s">
				<span class="step__num">03</span>
				<span class="step__icon"><?php ics_the_icon( 'calendar' ); ?></span>
				<h3>Start your supports</h3>
				<p>We agree on a schedule that suits your week, put it in writing and get started, with reviews whenever your needs change.</p>
			</li>
		</ol>
		<div class="steps__cta" data-reveal>
			<a class="btn btn--primary btn--lg" href="#hero-form" data-focus-form><span>Start with step one</span><?php ics_the_icon( 'arrow' ); ?></a>
			<span class="steps__or">or call <a href="<?php echo esc_attr( ics_tel() ); ?>"><?php echo esc_html( ics_opt( 'phone' ) ); ?></a></span>
		</div>
	</div>
</section>

<!-- NDIS PLAN -->
<section class="section ndis" aria-labelledby="ndis-title">
	<div class="container">
		<div class="ndis__panel" data-reveal>
			<span class="diamonds diamonds--ndis" aria-hidden="true"></span>
			<div class="ndis__content">
				<?php ics_eyebrow( 'Using your NDIS plan', 'eyebrow--light' ); ?>
				<h2 id="ndis-title" class="section-title section-title--light">Get the help you need from the <em>funding you already have</em></h2>
				<p>Our support workers and coordinators listen first, then tailor services to your preferences, so you can live life on your own terms. Not sure what your plan covers? Ask us, it's free.</p>
				<div class="btn-row">
					<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><span>Contact Us</span><?php ics_the_icon( 'arrow' ); ?></a>
					<a class="btn btn--light btn--lg" href="https://www.ndis.gov.au/providers/pricing-arrangements" target="_blank" rel="noopener"><span>NDIS Pricing</span><?php ics_the_icon( 'external' ); ?></a>
				</div>
			</div>
			<ul class="ndis__plans">
				<li><span><?php ics_the_icon( 'check' ); ?></span>NDIA (agency) managed</li>
				<li><span><?php ics_the_icon( 'check' ); ?></span>Plan managed</li>
				<li><span><?php ics_the_icon( 'check' ); ?></span>Self managed</li>
				<li><span><?php ics_the_icon( 'check' ); ?></span>Private clients</li>
			</ul>
		</div>
	</div>
</section>

<!-- FAQ -->
<section class="section faq" aria-labelledby="faq-title">
	<div class="container faq__inner">
		<div class="faq__intro">
			<header class="section-head" data-reveal>
				<?php ics_eyebrow( 'Questions' ); ?>
				<h2 id="faq-title" class="section-title">Common questions, <em>answered</em></h2>
				<p class="section-lead">Everything you need to know about getting started with In Charge Services.</p>
			</header>
			<div class="faq__help" data-reveal>
				<span class="faq__help-icon"><?php ics_the_icon( 'phone' ); ?></span>
				<div>
					<strong>Still have a question?</strong>
					<span>Talk to our friendly team on <a href="<?php echo esc_attr( ics_tel() ); ?>"><?php echo esc_html( ics_opt( 'phone' ) ); ?></a></span>
				</div>
			</div>
		</div>
		<div class="accordion">
			<?php foreach ( $faqs as $i => $faq ) : ?>
				<details class="accordion__item" data-reveal style="--d:<?php echo esc_attr( $i * 0.05 ); ?>s" <?php echo 0 === $i ? 'open' : ''; ?>>
					<summary><span><?php echo esc_html( $faq[0] ); ?></span><span class="accordion__icon"><?php ics_the_icon( 'plus' ); ?></span></summary>
					<div class="accordion__body"><p><?php echo esc_html( $faq[1] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<script type="application/ld+json">
<?php
$schema = array(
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
);
echo wp_json_encode( $schema );
?>
</script>

<?php
get_footer();
