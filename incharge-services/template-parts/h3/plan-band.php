<?php
/**
 * Using your NDIS plan (full width band).
 *
 * @package incharge
 */

$d = ics_home( 'plan_band' );
?>
<section class="h3-plan-band" aria-labelledby="plan-title">
	<svg class="h3-plan-band__heart" viewBox="0 0 200 180" aria-hidden="true"><path d="M100 168 C 46 128, 6 96, 12 54 C 18 14, 72 2, 100 46 C 128 2, 182 14, 188 54 C 194 96, 154 128, 100 168"/></svg>
	<div class="h3-plan-band__inner">
		<div class="h3-plan-band__copy" data-reveal>
			<p class="eyebrow eyebrow--light"><span class="eyebrow__mark" aria-hidden="true"></span><?php echo esc_html( $d['eyebrow'] ); ?></p>
			<h2 id="plan-title" class="section-title section-title--light"><?php echo esc_html( $d['title'] ); ?> <span class="hl"><?php echo esc_html( $d['title_hl'] ); ?></span></h2>
			<p><?php echo esc_html( $d['text'] ); ?> <?php if ( $d['script'] ) : ?><span class="h3-plan-band__script"><?php echo esc_html( $d['script'] ); ?></span><?php endif; ?></p>
		</div>
		<div class="h3-plan-band__actions" data-reveal style="--d:.12s">
			<a class="btn btn--primary btn--lg" href="#contact"><span><?php echo esc_html( $d['button_label'] ); ?></span><?php ics_the_icon( 'arrow' ); ?></a>
			<?php if ( $d['pricing_url'] ) : ?>
				<a class="btn btn--white btn--lg" href="<?php echo esc_url( $d['pricing_url'] ); ?>" target="_blank" rel="noopener"><span><?php echo esc_html( $d['pricing_label'] ); ?></span><?php ics_the_icon( 'external' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
