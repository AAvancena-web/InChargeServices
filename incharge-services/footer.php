<?php
/**
 * Global footer.
 *
 * @package incharge
 */

?>
</main>

<?php
if ( apply_filters( 'ics_show_contact_band', (bool) ics_opt( 'show_contact' ) ) ) {
	get_template_part( 'template-parts/contact-band' );
}
?>

<footer class="site-footer">
	<div class="footer-glow" aria-hidden="true"></div>
	<div class="container">
		<div class="footer-cta" data-reveal>
			<div>
				<h2 class="footer-cta__title">Ready to Take Charge of Your Support?</h2>
				<p>Speak with our local Adelaide team today. No waitlist, no pressure.</p>
			</div>
			<div class="footer-cta__actions">
				<a class="btn btn--dark btn--lg" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><span>Contact Us</span><?php ics_the_icon( 'arrow' ); ?></a>
				<a class="btn btn--white btn--lg" href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><span><?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
			</div>
		</div>

		<div class="footer-grid">
			<div class="footer-brand">
				<?php ics_logo( 'footer' ); ?>
				<p>NDIS registered provider supporting participants and private clients across the Adelaide metropolitan area with personal care, community and domestic support.</p>
				<img class="footer-badge" src="<?php echo esc_url( ics_img( '2024/01/Untitled-design-26-300x201.png' ) ); ?>" alt="Registered NDIS provider" width="150" height="100" loading="lazy">
				<div class="social">
					<?php if ( ics_opt( 'facebook' ) ) : ?>
						<a href="<?php echo esc_url( ics_opt( 'facebook' ) ); ?>" target="_blank" rel="noopener" aria-label="Facebook"><?php ics_the_icon( 'facebook' ); ?></a>
					<?php endif; ?>
					<?php if ( ics_opt( 'instagram' ) ) : ?>
						<a href="<?php echo esc_url( ics_opt( 'instagram' ) ); ?>" target="_blank" rel="noopener" aria-label="Instagram"><?php ics_the_icon( 'instagram' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
			<div class="footer-col">
				<h3 class="footer-title">Core Services</h3>
				<?php ics_footer_menu( 'footer_core' ); ?>
			</div>
			<div class="footer-col">
				<h3 class="footer-title">Domestic Services</h3>
				<?php ics_footer_menu( 'footer_domestic' ); ?>
			</div>
			<div class="footer-col">
				<h3 class="footer-title">Quick Links</h3>
				<?php ics_footer_menu( 'footer_quick' ); ?>
			</div>
			<div class="footer-col footer-col--contact">
				<h3 class="footer-title">Get In Touch</h3>
				<ul class="footer-contact">
					<li><?php ics_the_icon( 'pin' ); ?><span><?php echo esc_html( ics_opt( 'address' ) ); ?></span></li>
					<li><?php ics_the_icon( 'mail' ); ?><a href="mailto:<?php echo antispambot( esc_attr( ics_opt( 'email' ) ) ); ?>"><?php echo antispambot( esc_html( ics_opt( 'email' ) ) ); ?></a></li>
					<li><?php ics_the_icon( 'phone' ); ?><a href="<?php echo esc_attr( ics_tel() ); ?>"><?php echo esc_html( ics_opt( 'phone' ) ); ?></a></li>
					<li><?php ics_the_icon( 'clock' ); ?><span><?php echo esc_html( ics_opt( 'hours_short' ) ); ?></span></li>
				</ul>
			</div>
		</div>

		<div class="acknowledgement">
			<span class="acknowledgement__label"><?php ics_the_icon( 'leaf' ); ?>Acknowledgement of Country</span>
			<p>We acknowledge the traditional owners of the land of the City of Adelaide, the Country of the Kaurna people of the Adelaide Plains, and pay our respect to Elders past, present and future. We recognise and respect their cultural heritage, beliefs and relationship with the land we inhabit, and acknowledge their continuing importance to the Kaurna people living today.</p>
		</div>

		<div class="footer-word" aria-hidden="true">In Charge Services</div>

		<div class="footer-bottom">
			<p>Copyright &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> In Charge Services Pty Ltd. All Rights Reserved.</p>
			<p><?php echo esc_html( ics_opt( 'credit_text' ) ); ?></p>
		</div>
	</div>
</footer>

<a class="float-call" href="<?php echo esc_attr( ics_tel() ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Call now on %s', 'incharge' ), ics_opt( 'phone' ) ) ); ?>">
	<span class="float-call__icon"><?php ics_the_icon( 'phone' ); ?></span>
	<span class="float-call__text"><?php esc_html_e( 'Call Now', 'incharge' ); ?></span>
</a>

<button class="to-top" type="button" aria-label="<?php esc_attr_e( 'Scroll to top', 'incharge' ); ?>" data-to-top>
	<svg class="to-top__ring" viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="22"/></svg>
	<?php ics_the_icon( 'arrow-up' ); ?>
</button>

<?php wp_footer(); ?>
</body>
</html>
