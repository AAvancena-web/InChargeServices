<?php
/**
 * Getting started: steps joined by a thread with a travelling heart.
 *
 * @package incharge
 */

$d = isset( $args['data'] ) ? $args['data'] : ics_home( 'steps' );
if ( empty( $d['steps'] ) ) {
	return;
}
$n = count( $d['steps'] );
?>
<section class="section h3-steps" aria-labelledby="steps-title">
	<div class="container">
		<div class="h3-head h3-head--center">
			<p class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span><?php echo esc_html( $d['eyebrow'] ); ?></p>
			<h2 id="steps-title" class="section-title"><?php echo esc_html( $d['title'] ); ?> <span class="hl"><?php echo esc_html( $d['title_hl'] ); ?></span></h2>
			<?php if ( ! empty( $d['lead'] ) ) : ?><p class="h3-sub"><?php echo esc_html( $d['lead'] ); ?></p><?php endif; ?>
		</div>
		<div class="h3-steps__wrap" data-steps-heart>
			<svg class="h3-steps__thread" aria-hidden="true"><line class="h3-steps__base"/><line class="h3-steps__love" pathLength="1"/></svg>
			<span class="h3-steps__traveller" aria-hidden="true"><svg viewBox="0 0 24 22"><use href="#h3-heart"/></svg></span>
			<ol class="h3-steps__list<?php echo 3 !== $n ? ' h3-steps__list--' . (int) $n : ''; ?>">
				<?php foreach ( $d['steps'] as $i => $s ) : ?>
					<li class="h3-step"><span class="h3-step__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><h3><?php echo esc_html( $s['title'] ); ?></h3><p><?php echo esc_html( $s['text'] ); ?></p><?php if ( $i === $n - 1 && ! empty( $d['note'] ) ) : ?><span class="h3-step__note"><?php echo esc_html( $d['note'] ); ?></span><?php endif; ?></li>
				<?php endforeach; ?>
			</ol>
		</div>
		<?php if ( ! empty( $d['button_label'] ) ) : ?>
			<?php $url = ics_url( ! empty( $d['button_url'] ) ? $d['button_url'] : '#contact-form' ); ?>
			<div class="h3-ctas" data-reveal><a class="btn btn--dark btn--lg" href="<?php echo esc_attr( 0 === strpos( $url, '#' ) ? $url : esc_url( $url ) ); ?>"<?php echo 0 === strpos( $url, '#' ) ? ' data-focus-form' : ''; ?>><span><?php echo esc_html( $d['button_label'] ); ?></span><?php ics_the_icon( 'arrow' ); ?></a></div>
		<?php endif; ?>
	</div>
</section>
