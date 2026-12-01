<?php
/**
 * 404 page.
 *
 * @package incharge
 */

get_header();
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title' => 'Page not found',
		'lead'  => 'The page you are looking for may have moved. Let us help you find the right support.',
	)
);
?>
<div class="section section--content">
	<div class="container">
		<div class="empty-state">
			<span class="empty-state__code" aria-hidden="true">404</span>
			<h2>Let's get you back on track</h2>
			<p>Head back to the homepage, explore our services, or give our friendly team a call.</p>
			<div class="btn-row btn-row--center">
				<a class="btn btn--dark btn--lg" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span>Back to home</span><?php ics_the_icon( 'arrow' ); ?></a>
				<a class="btn btn--primary btn--lg" href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><span><?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
			</div>
			<?php get_search_form(); ?>
		</div>
	</div>
</div>
<?php
get_footer();
