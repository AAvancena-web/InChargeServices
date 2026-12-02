<?php
/**
 * Our promises to you.
 *
 * @package incharge
 */

$d = ics_home( 'promises' );
if ( empty( $d['cards'] ) ) {
	return;
}
?>
<section class="section h3-promises" aria-labelledby="promise-title">
	<svg class="h3-wave h3-wave--top" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40 C 240 -10, 480 80, 720 50 S 1200 0, 1440 50 V0 H0Z"/></svg>
	<div class="container">
		<div class="h3-head h3-head--center">
			<p class="h3-script"><?php echo esc_html( $d['label'] ); ?></p>
			<h2 id="promise-title" class="section-title"><?php echo esc_html( $d['title'] ); ?> <span class="hl"><?php echo esc_html( $d['title_hl'] ); ?></span></h2>
		</div>
		<ul class="h3-cards">
			<?php foreach ( $d['cards'] as $c ) : ?>
				<li class="h3-card" data-reveal><svg class="h3-card__heart" viewBox="0 0 24 22" aria-hidden="true"><use href="#h3-heart"/></svg><h3><?php echo esc_html( $c['title'] ); ?></h3><p><?php echo esc_html( $c['text'] ); ?></p></li>
			<?php endforeach; ?>
		</ul>
		<div class="h3-ctas" data-reveal>
			<a class="btn btn--dark btn--lg" href="#hero-form" data-focus-form><span><?php echo esc_html( $d['button_label'] ); ?></span><svg class="icon" viewBox="0 0 24 22" aria-hidden="true"><use href="#h3-heart"/></svg></a>
			<a class="btn btn--white btn--lg h3-btn-soft" href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><span><?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
		</div>
	</div>
</section>
