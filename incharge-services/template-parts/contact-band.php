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
			<?php ics_eyebrow( 'Get in touch' ); ?>
			<h2 id="contact-title" class="section-title">Talk to a real person about <em>your support</em></h2>
			<p class="section-lead">Call, email or send the form, whichever suits you. We'll get back to you within one business day.</p>
		</header>

		<div class="contact-grid">
			<div class="contact-side">
				<div class="contact-card" data-reveal>
					<ul class="contact-list">
						<li>
							<span class="contact-list__icon"><?php ics_the_icon( 'phone' ); ?></span>
							<div><span class="contact-list__label">Phone</span><a href="<?php echo esc_attr( ics_tel() ); ?>"><?php echo esc_html( ics_opt( 'phone' ) ); ?></a></div>
						</li>
						<li>
							<span class="contact-list__icon"><?php ics_the_icon( 'clock' ); ?></span>
							<div><span class="contact-list__label">Office hours</span><span><?php echo esc_html( ics_opt( 'hours' ) ); ?></span></div>
						</li>
						<li class="contact-list__wide">
							<span class="contact-list__icon"><?php ics_the_icon( 'mail' ); ?></span>
							<div><span class="contact-list__label">Email</span><a href="mailto:<?php echo antispambot( esc_attr( ics_opt( 'email' ) ) ); ?>"><?php echo antispambot( esc_html( ics_opt( 'email' ) ) ); ?></a></div>
						</li>
						<li class="contact-list__wide">
							<span class="contact-list__icon"><?php ics_the_icon( 'pin' ); ?></span>
							<div><span class="contact-list__label">Office</span><span><?php echo esc_html( ics_opt( 'address' ) ); ?></span></div>
						</li>
					</ul>
				</div>
				<div class="map-card" data-reveal style="--d:.1s">
					<iframe title="<?php esc_attr_e( 'In Charge Services office location on Google Maps', 'incharge' ); ?>" src="<?php echo esc_url( $map_src ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
					<a class="map-card__link" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?php echo rawurlencode( ics_opt( 'map_query' ) ); ?>" target="_blank" rel="noopener"><?php ics_the_icon( 'pin' ); ?><span>Get directions</span></a>
				</div>
			</div>

			<div class="form-card form-card--contact" id="contact-form" data-reveal style="--d:.15s">
				<div class="form-card__head">
					<h3 class="form-card__title">Send us a message</h3>
					<p>Fields marked with <span class="req">*</span> are required.</p>
				</div>
				<?php ics_enquiry_form( 'contact' ); ?>
			</div>
		</div>
	</div>
</section>
