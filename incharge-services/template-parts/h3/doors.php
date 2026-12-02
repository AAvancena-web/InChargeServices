<?php
/**
 * You are welcome here.
 *
 * @package incharge
 */

$d     = ics_home( 'doors' );
$icons = array( 'user', 'users', 'handshake' );
if ( empty( $d['items'] ) ) {
	return;
}
?>
<section class="section h3-doors" aria-labelledby="doors-title">
	<div class="container">
		<div class="h3-head h3-head--center">
			<p class="h3-script"><?php echo esc_html( $d['label'] ); ?></p>
			<h2 id="doors-title" class="section-title"><?php echo esc_html( $d['title'] ); ?> <span class="hl"><?php echo esc_html( $d['title_hl'] ); ?></span></h2>
			<p class="h3-sub"><?php echo esc_html( $d['lead'] ); ?></p>
		</div>
		<div class="h3-door-grid">
			<?php foreach ( $d['items'] as $i => $it ) : ?>
				<?php
				$url   = ics_url( $it['url'] );
				$focus = 0 === strpos( $url, '#' ) ? ' data-focus-form' : '';
				$icon  = ! empty( $it['icon'] ) ? $it['icon'] : $icons[ $i % 3 ];
				?>
				<a class="h3-door" href="<?php echo esc_attr( 0 === strpos( $url, '#' ) ? $url : esc_url( $url ) ); ?>"<?php echo $focus; // phpcs:ignore ?> data-reveal><span class="h3-door__ico"><?php ics_the_icon( $icon ); ?></span><h3><?php echo esc_html( $it['title'] ); ?></h3><p><?php echo esc_html( $it['text'] ); ?></p><span class="h3-door__go"><?php echo esc_html( $it['button'] ); ?> <?php ics_the_icon( 'arrow' ); ?></span></a>
			<?php endforeach; ?>
		</div>
		<div class="h3-ctas" data-reveal>
			<a class="btn btn--primary btn--lg" href="#hero-form" data-focus-form><span><?php esc_html_e( 'Get Support Started', 'incharge' ); ?></span><?php ics_the_icon( 'arrow' ); ?></a>
			<a class="btn btn--dark btn--lg" href="<?php echo esc_url( home_url( '/disability-support-services/' ) ); ?>"><span><?php esc_html_e( 'View All Services', 'incharge' ); ?></span><?php ics_the_icon( 'arrow' ); ?></a>
		</div>
	</div>
</section>
