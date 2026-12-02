<?php
/**
 * Care lives in the small moments.
 *
 * @package incharge
 */

$d = ics_home( 'story' );
if ( empty( $d['moments'] ) ) {
	return;
}
?>
<section class="section h3-story" aria-labelledby="story-title">
	<div class="container">
		<div class="h3-head">
			<p class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span><?php echo esc_html( $d['eyebrow'] ); ?></p>
			<h2 id="story-title" class="section-title"><?php echo esc_html( $d['title'] ); ?> <span class="hl"><?php echo esc_html( $d['title_hl'] ); ?></span></h2>
		</div>
		<div class="h3-story__grid" data-story>
			<div class="h3-story__media" aria-hidden="true">
				<div class="h3-story__frame">
					<?php foreach ( $d['moments'] as $i => $m ) : ?>
						<img<?php echo 0 === $i ? ' class="is-on"' : ''; ?> src="<?php echo esc_url( ics_image_url( $m['image'] ) ); ?>" alt="" width="1024" height="922"<?php echo $i ? ' loading="lazy"' : ''; ?>>
					<?php endforeach; ?>
				</div>
				<div class="h3-story__dots"><?php foreach ( $d['moments'] as $i => $m ) : ?><i<?php echo 0 === $i ? ' class="is-on"' : ''; ?>></i><?php endforeach; ?></div>
			</div>
			<ol class="h3-story__steps">
				<?php foreach ( $d['moments'] as $i => $m ) : ?>
					<li class="h3-moment<?php echo 0 === $i ? ' is-on' : ''; ?>">
						<img class="h3-moment__img" src="<?php echo esc_url( ics_image_url( $m['image'] ) ); ?>" alt="" width="1024" height="922" loading="lazy">
						<span class="h3-moment__n"><?php echo esc_html( $m['label'] ); ?></span>
						<h3><?php echo esc_html( $m['title'] ); ?></h3>
						<p><?php echo esc_html( $m['text'] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
