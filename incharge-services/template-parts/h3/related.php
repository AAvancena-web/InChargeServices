<?php
/**
 * Related services (three cards).
 *
 * @package incharge
 */

$current = ics_layout_key( ics_layout() );
$items   = array_values(
	array_filter(
		ics_panel_services(),
		function ( $s ) use ( $current ) {
			return $s['key'] !== $current && ( 'continence-assessment' !== $s['key'] || 'continence-assessment' === $current );
		}
	)
);
$group   = '';
foreach ( ics_panel_services() as $s ) {
	if ( $s['key'] === $current ) {
		$group = $s['group'];
	}
}
usort(
	$items,
	function ( $a, $b ) use ( $group ) {
		return ( $b['group'] === $group ) - ( $a['group'] === $group );
	}
);
$items = array_slice( $items, 0, 3 );
$hub   = ics_page_id_for_layout( 'services' );
?>
<section class="section section--mist related" aria-labelledby="related-title">
	<div class="container">
		<header class="section-head section-head--split" data-reveal>
			<div>
				<span class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span><?php esc_html_e( 'More ways we help', 'incharge' ); ?></span>
				<h2 id="related-title" class="section-title"><?php esc_html_e( 'Combine Supports Into', 'incharge' ); ?> <span class="hl"><?php esc_html_e( 'One Simple Plan.', 'incharge' ); ?></span></h2>
			</div>
			<a class="btn btn--outline btn--lg" href="<?php echo esc_url( $hub ? get_permalink( $hub ) : home_url( '/disability-support-services/' ) ); ?>"><span><?php esc_html_e( 'View All Services', 'incharge' ); ?></span><?php ics_the_icon( 'arrow' ); ?></a>
		</header>
		<div class="post-grid">
			<?php foreach ( $items as $i => $s ) : ?>
				<a class="post-card" href="<?php echo esc_url( $s['url'] ); ?>" data-reveal style="--d:<?php echo esc_attr( number_format( $i * 0.08, 2 ) ); ?>s">
					<span class="post-card__media"><img src="<?php echo esc_url( ics_img( $s['img'] ) ); ?>" alt="" loading="lazy" width="1024" height="922"></span>
					<span class="post-card__body">
						<span class="post-card__date"><?php ics_the_icon( $s['icon'] ); ?><?php echo esc_html( $s['group'] ); ?></span>
						<span class="post-card__title"><?php echo esc_html( $s['title'] ); ?></span>
						<span class="post-card__excerpt"><?php echo esc_html( $s['text'] ); ?></span>
						<span class="service-card__more"><?php esc_html_e( 'Learn more', 'incharge' ); ?><?php ics_the_icon( 'arrow' ); ?></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
