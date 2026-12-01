<?php
/**
 * Global contact section shown just above the footer: contact info, Google map and form.
 *
 * @package incharge
 */

$map_src = 'https://www.google.com/maps?q=' . rawurlencode( ics_opt( 'map_query' ) ) . '&output=embed&z=16';
?>
<section class="section contact-band" id="contact" aria-labelledby="contact-title">
	<div class="container">
		<header class="section-head section-head--center" data-reveal>
			<span class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span>Get in touch</span>
			<h2 id="contact-title" class="section-title">Talk to a Real Person About <span class="hl">Your Support.</span></h2>
			<p class="section-lead">Call, email or send the form, whichever suits you. We'll get back to you within one business day.</p>
		</header>

		<div class="contact-grid">
			<div class="contact-panel" data-reveal>
				<ul class="contact-tiles">
					<li>
						<a href="<?php echo esc_attr( ics_tel() ); ?>">
							<span class="contact-tiles__icon"><?php ics_the_icon( 'phone' ); ?></span>
							<span><small>Call us</small><strong><?php echo esc_html( ics_opt( 'phone' ) ); ?></strong></span>
						</a>
					</li>
					<li>
						<a href="mailto:<?php echo antispambot( esc_attr( ics_opt( 'email' ) ) ); ?>">
							<span class="contact-tiles__icon"><?php ics_the_icon( 'mail' ); ?></span>
							<span><small>Email us</small><strong><?php echo antispambot( esc_html( ics_opt( 'email' ) ) ); ?></strong></span>
						</a>
					</li>
					<li>
						<a href="https://www.google.com/maps/dir/?api=1&amp;destination=<?php echo rawurlencode( ics_opt( 'map_query' ) ); ?>" target="_blank" rel="noopener">
							<span class="contact-tiles__icon"><?php ics_the_icon( 'pin' ); ?></span>
							<span><small>Visit our office</small><strong><?php echo esc_html( ics_opt( 'address' ) ); ?></strong></span>
						</a>
					</li>
					<li>
						<span class="contact-tiles__static">
							<span class="contact-tiles__icon"><?php ics_the_icon( 'clock' ); ?></span>
							<span><small>Office hours</small><strong><?php echo esc_html( ics_opt( 'hours' ) ); ?></strong></span>
						</span>
					</li>
				</ul>
				<div class="map-card">
					<iframe title="<?php esc_attr_e( 'In Charge Services office location on Google Maps', 'incharge' ); ?>" src="<?php echo esc_url( $map_src ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
				</div>
			</div>

			<div class="form-card form-card--contact" id="contact-form" data-reveal style="--d:.12s">
				<div class="form-card__head">
					<span class="form-card__icon"><?php ics_the_icon( 'send' ); ?></span>
					<div>
						<h3 class="form-card__title">Send Us a Message</h3>
						<p>Fields marked with * are required.</p>
					</div>
				</div>
				<?php ics_enquiry_form( 'contact' ); ?>
			</div>
		</div>
	</div>
</section>
