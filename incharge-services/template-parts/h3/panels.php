<?php
/**
 * Service panels (expanding photo columns).
 *
 * @package incharge
 */

$d     = isset( $args['data'] ) ? $args['data'] : ics_home( 'services' );
$items = ics_panel_services();
?>
<section class="section h3-services" id="services" aria-labelledby="services-title">
	<svg class="h3-wave h3-wave--top" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40 C 240 -10, 480 80, 720 50 S 1200 0, 1440 50 V0 H0Z"/></svg>
	<div class="container h3-head h3-head--center">
		<p class="eyebrow eyebrow--light"><span class="eyebrow__mark" aria-hidden="true"></span><?php echo esc_html( $d['eyebrow'] ); ?></p>
		<h2 id="services-title" class="section-title section-title--light"><?php echo esc_html( $d['title'] ); ?> <span class="hl"><?php echo esc_html( $d['title_hl'] ); ?></span></h2>
		<?php if ( ! empty( $d['lead'] ) ) : ?><p class="h3-sub"><?php echo esc_html( $d['lead'] ); ?></p><?php endif; ?>
	</div>
	<div class="h3-panels">
		<?php foreach ( $items as $i => $s ) : ?>
			<a class="h3-panel" href="<?php echo esc_url( $s['url'] ); ?>"><img src="<?php echo esc_url( ics_img( $s['img'] ) ); ?>" alt="" width="1024" height="922" loading="lazy"><span class="h3-panel__inner"><span class="h3-panel__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><h3><?php echo esc_html( $s['title'] ); ?></h3><span class="h3-panel__desc"><?php echo esc_html( $s['text'] ); ?></span><span class="h3-panel__go"><?php esc_html_e( 'Explore', 'incharge' ); ?> <?php ics_the_icon( 'arrow' ); ?></span></span></a>
		<?php endforeach; ?>
	</div>
</section>
