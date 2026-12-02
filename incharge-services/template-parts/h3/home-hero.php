<?php
/**
 * Homepage banner.
 *
 * @package incharge
 */

$d = ics_home( 'hero' );
?>
<section class="h3-hero" aria-labelledby="hero-title">
	<div class="h3-hearts" aria-hidden="true">
		<?php
		$hearts = array( array( 6, 14, 15, 2, '' ), array( 18, 10, 19, 9, 'is-sky' ), array( 31, 8, 17, 5, '' ), array( 44, 12, 21, 13, 'is-sky' ), array( 57, 9, 16, 1, '' ), array( 70, 16, 23, 11, 'is-sky' ), array( 83, 10, 18, 7, '' ), array( 94, 13, 20, 15, 'is-sky' ) );
		foreach ( $hearts as $h ) {
			printf( '<svg viewBox="0 0 24 22" style="--x:%d%%;--s:%dpx;--t:%ds;--dl:-%ds"%s><use href="#h3-heart"/></svg>', $h[0], $h[1], $h[2], $h[3], $h[4] ? ' class="' . esc_attr( $h[4] ) . '"' : '' );
		}
		?>
	</div>
	<div class="container h3-hero__inner">
		<div class="h3-hero__copy">
			<?php if ( $d['badge'] ) : ?>
				<p class="h3-badge"><?php ics_the_icon( 'check' ); ?><?php echo esc_html( $d['badge'] ); ?></p>
			<?php endif; ?>
			<h1 id="hero-title" class="h3-hero__title"><?php echo esc_html( $d['title'] ); ?> <?php if ( $d['title_hl'] ) : ?><span class="h3-underline"><?php echo esc_html( $d['title_hl'] ); ?><svg viewBox="0 0 300 24" preserveAspectRatio="none" aria-hidden="true"><path d="M4 16 C 60 6, 120 4, 170 10 S 260 20, 296 8" pathLength="1"/></svg></span><?php endif; ?></h1>
			<p class="h3-hero__lead"><?php echo esc_html( $d['lead'] ); ?></p>
			<div class="h3-hero__ctas">
				<a class="btn btn--dark btn--lg" href="#hero-form" data-focus-form><span><?php echo esc_html( $d['button_label'] ); ?></span><svg class="icon" viewBox="0 0 24 22" aria-hidden="true"><use href="#h3-heart"/></svg></a>
				<a class="btn btn--white btn--lg h3-btn-soft" href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><span><?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
			</div>
		</div>
		<div class="h3-hero__art">
			<figure class="h3-hero__photo"><img src="<?php echo esc_url( ics_image_url( $d['image'] ) ); ?>" alt="<?php echo esc_attr( $d['image_alt'] ); ?>" width="1024" height="922" fetchpriority="high"></figure>
			<svg class="h3-hero__doodle" viewBox="0 0 200 180" aria-hidden="true"><path d="M100 168 C 46 128, 6 96, 12 54 C 18 14, 72 2, 100 46 C 128 2, 182 14, 188 54 C 194 96, 154 128, 100 168" pathLength="1"/></svg>
			<div class="h3-note h3-note--family">
				<p><?php echo esc_html( $d['note_1_small'] ); ?></p>
				<strong><?php echo esc_html( $d['note_1_big'] ); ?></strong>
				<svg class="h3-note__heart" viewBox="0 0 24 22" aria-hidden="true"><use href="#h3-heart"/></svg>
			</div>
			<div class="h3-note">
				<p><?php echo esc_html( $d['note_2_small'] ); ?></p>
				<strong><?php echo esc_html( $d['note_2_big'] ); ?></strong>
				<svg class="h3-note__heart" viewBox="0 0 24 22" aria-hidden="true"><use href="#h3-heart"/></svg>
			</div>
		</div>
	</div>
	<a class="h3-scroll" href="#believe"><span><?php esc_html_e( 'Scroll gently', 'incharge' ); ?></span><i></i></a>
	<svg class="h3-wave" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40 C 240 90, 480 0, 720 30 S 1200 80, 1440 30 V80 H0Z"/></svg>
</section>
