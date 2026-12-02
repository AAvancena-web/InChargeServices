<?php
/**
 * Inner page intro: photo pair, text, features and buttons.
 *
 * @package incharge
 */

$d = ics_page( 'intro' );
if ( ! $d ) {
	return;
}
?>
<section class="section intro" aria-labelledby="intro-title">
	<div class="container intro__inner">
		<div class="intro__media" data-reveal>
			<?php if ( $d['image'] ) : ?>
				<figure class="intro__main"><img src="<?php echo esc_url( ics_image_url( $d['image'] ) ); ?>" alt="<?php echo esc_attr( $d['image_alt'] ); ?>" width="1024" height="922" loading="lazy"></figure>
			<?php endif; ?>
			<?php if ( $d['image_small'] ) : ?>
				<figure class="intro__small float-y"><img src="<?php echo esc_url( ics_image_url( $d['image_small'] ) ); ?>" alt="" width="1024" height="922" loading="lazy"></figure>
			<?php endif; ?>
			<div class="intro__badge">
				<img src="<?php echo esc_url( ics_img( '2024/01/Untitled-design-26-300x201.png' ) ); ?>" alt="<?php esc_attr_e( 'Registered NDIS provider', 'incharge' ); ?>" width="96" height="64" loading="lazy">
				<span><strong><?php esc_html_e( 'Registered', 'incharge' ); ?></strong><?php esc_html_e( 'NDIS provider', 'incharge' ); ?></span>
			</div>
		</div>
		<div class="intro__content">
			<?php if ( $d['eyebrow'] ) : ?>
				<span class="eyebrow" data-reveal><span class="eyebrow__mark" aria-hidden="true"></span><?php echo esc_html( $d['eyebrow'] ); ?></span>
			<?php endif; ?>
			<h2 id="intro-title" class="section-title" data-reveal><?php echo esc_html( $d['title'] ); ?> <span class="hl"><?php echo esc_html( $d['title_hl'] ); ?></span></h2>
			<div data-reveal><?php echo wp_kses_post( wpautop( ics_links( $d['text'] ) ) ); ?></div>
			<?php if ( ! empty( $d['features'] ) ) : ?>
				<ul class="intro__features" data-reveal>
					<?php foreach ( $d['features'] as $f ) : ?>
						<li><span><?php ics_the_icon( ! empty( $f['icon'] ) ? $f['icon'] : 'heart' ); ?></span><div><strong><?php echo esc_html( $f['title'] ); ?></strong><?php echo esc_html( $f['text'] ); ?></div></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( ! empty( $d['buttons'] ) ) : ?>
				<div class="btn-row" data-reveal>
					<?php foreach ( $d['buttons'] as $b ) : ?>
						<?php $url = ics_url( $b['url'] ); ?>
						<a class="btn btn--<?php echo esc_attr( $b['style'] ); ?> btn--lg" href="<?php echo esc_attr( 0 === strpos( $url, 'tel:' ) || 0 === strpos( $url, '#' ) ? $url : esc_url( $url ) ); ?>"><?php if ( 0 === strpos( $url, 'tel:' ) ) { ics_the_icon( 'phone' ); } ?><span><?php echo esc_html( $b['label'] ); ?></span><?php if ( 0 !== strpos( $url, 'tel:' ) ) { ics_the_icon( 'arrow' ); } ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
