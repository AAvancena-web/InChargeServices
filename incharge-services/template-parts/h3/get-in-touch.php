<?php
/**
 * Get in touch: heart, contact tiles, map and enquiry form.
 *
 * @package incharge
 */

$d     = ics_home( 'get_in_touch' );
$email = ics_opt( 'email' );
$map   = rawurlencode( ics_opt( 'map_query' ) );
$front = is_front_page();
?>
<section class="section h3-final" id="contact" aria-labelledby="start-title" data-heart>
	<svg class="h3-bigheart" viewBox="0 0 200 180" aria-hidden="true"><path d="M100 168 C 46 128, 6 96, 12 54 C 18 14, 72 2, 100 46 C 128 2, 182 14, 188 54 C 194 96, 154 128, 100 168" pathLength="1"/></svg>
	<div class="container h3-final__inner">
		<div class="h3-final__copy">
			<p class="eyebrow eyebrow--light"><span class="eyebrow__mark" aria-hidden="true"></span><?php echo esc_html( $d['eyebrow'] ); ?></p>
			<p class="h3-script"><?php echo esc_html( $d['script'] ); ?></p>
			<h2 id="start-title" class="section-title section-title--light"><?php echo esc_html( $d['title'] ); ?> <span class="hl"><?php echo esc_html( $d['title_hl'] ); ?></span></h2>
			<p><?php echo esc_html( $d['text'] ); ?></p>
			<ul class="contact-tiles h3-tiles">
				<li><a href="<?php echo esc_attr( ics_tel() ); ?>"><span class="contact-tiles__icon"><?php ics_the_icon( 'phone' ); ?></span><span><small><?php esc_html_e( 'Call us', 'incharge' ); ?></small><strong><?php echo esc_html( ics_opt( 'phone' ) ); ?></strong></span></a></li>
				<li><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><span class="contact-tiles__icon"><?php ics_the_icon( 'mail' ); ?></span><span><small><?php esc_html_e( 'Email us', 'incharge' ); ?></small><strong><?php echo esc_html( antispambot( $email ) ); ?></strong></span></a></li>
				<li><a href="https://www.google.com/maps/dir/?api=1&amp;destination=<?php echo esc_attr( $map ); ?>" target="_blank" rel="noopener"><span class="contact-tiles__icon"><?php ics_the_icon( 'pin' ); ?></span><span><small><?php esc_html_e( 'Visit our office', 'incharge' ); ?></small><strong><?php echo esc_html( ics_opt( 'address' ) ); ?></strong></span></a></li>
				<li><span class="contact-tiles__static"><span class="contact-tiles__icon"><?php ics_the_icon( 'clock' ); ?></span><span><small><?php esc_html_e( 'Office hours', 'incharge' ); ?></small><strong><?php echo esc_html( ics_opt( 'hours' ) ); ?></strong></span></span></li>
			</ul>
			<div class="h3-final__map">
				<iframe title="<?php esc_attr_e( 'Our office location on Google Maps', 'incharge' ); ?>" src="https://www.google.com/maps?q=<?php echo esc_attr( $map ); ?>&amp;output=embed&amp;z=16" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
			</div>
		</div>
		<div class="form-card" id="<?php echo $front ? 'hero-form' : 'contact-form'; ?>">
			<div class="form-card__head">
				<span class="form-card__icon"><?php ics_the_icon( 'heart' ); ?></span>
				<div>
					<h2 class="form-card__title"><?php esc_html_e( 'Get Support Started', 'incharge' ); ?></h2>
					<p><?php esc_html_e( "No waitlist. We'll call you back within one business day.", 'incharge' ); ?></p>
				</div>
			</div>
			<?php
			ics_form(
				'enquiry',
				array(
					'context' => $front ? 'hero' : 'contact',
					'support' => is_page() && ! $front ? ics_page( 'banner' )['preselect'] : 'Personal Care',
					'source'  => wp_strip_all_tags( $front ? __( 'Homepage', 'incharge' ) : get_the_title() ) . ' (' . __( 'Get in touch', 'incharge' ) . ')',
				)
			);
			?>
		</div>
	</div>
</section>
