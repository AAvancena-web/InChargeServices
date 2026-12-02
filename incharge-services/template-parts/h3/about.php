<?php
/**
 * About Us sections: welcome, mission and vision, values, team.
 *
 * @package incharge
 */

$intro   = ics_about( 'intro' );
$mission = ics_about( 'mission' );
$values  = ics_about( 'values' );
$team    = ics_about( 'team' );
$tilts   = array( -3, 2, -2, 3, -2, 2, -3, 2, -2, 3, -2, 2 );
?>
<section class="section h3-about-intro" aria-labelledby="about-intro-title">
	<div class="container h3-about-intro__inner">
		<figure class="h3-about-intro__photo" data-reveal><img src="<?php echo esc_url( ics_image_url( $intro['image'] ) ); ?>" alt="<?php echo esc_attr( $intro['image_alt'] ); ?>" width="1024" height="922" loading="lazy"></figure>
		<div class="h3-about-intro__copy" data-reveal style="--d:.1s">
			<p class="h3-script"><?php echo esc_html( $intro['label'] ); ?></p>
			<h2 id="about-intro-title" class="section-title"><?php echo esc_html( $intro['title'] ); ?> <span class="hl"><?php echo esc_html( $intro['title_hl'] ); ?></span></h2>
			<p class="h3-lead"><?php echo esc_html( $intro['text'] ); ?></p>
		</div>
	</div>
</section>

<section class="section h3-mv" aria-labelledby="mv-title">
	<div class="container">
		<div class="h3-head h3-head--center">
			<p class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span><?php echo esc_html( $mission['eyebrow'] ); ?></p>
			<h2 id="mv-title" class="section-title"><?php echo esc_html( $mission['title'] ); ?> <span class="hl"><?php echo esc_html( $mission['title_hl'] ); ?></span></h2>
		</div>
		<div class="h3-mv__grid">
			<article class="h3-mv__card" data-reveal>
				<span class="h3-mv__ico"><svg class="icon" viewBox="0 0 24 22" aria-hidden="true"><use href="#h3-heart"/></svg></span>
				<p class="h3-script"><?php esc_html_e( 'Our mission', 'incharge' ); ?></p>
				<p><?php echo esc_html( $mission['mission'] ); ?></p>
			</article>
			<figure class="h3-mv__photo" data-reveal style="--d:.1s"><img src="<?php echo esc_url( ics_image_url( $mission['image'] ) ); ?>" alt="" width="910" height="1024" loading="lazy"></figure>
			<article class="h3-mv__card" data-reveal style="--d:.2s">
				<span class="h3-mv__ico"><?php ics_the_icon( 'sparkle' ); ?></span>
				<p class="h3-script"><?php esc_html_e( 'Our vision', 'incharge' ); ?></p>
				<p><?php echo esc_html( $mission['vision'] ); ?></p>
			</article>
		</div>
	</div>
</section>

<?php if ( ! empty( $values['items'] ) ) : ?>
<section class="section h3-promises h3-values" aria-labelledby="values-title">
	<div class="container">
		<div class="h3-head h3-head--center">
			<p class="h3-script"><?php echo esc_html( $values['label'] ); ?></p>
			<h2 id="values-title" class="section-title"><?php echo esc_html( $values['title'] ); ?> <span class="hl"><?php echo esc_html( $values['title_hl'] ); ?></span></h2>
		</div>
		<ul class="h3-cards h3-cards--values" style="--n:<?php echo (int) count( $values['items'] ); ?>">
			<?php foreach ( $values['items'] as $v ) : ?>
				<li class="h3-card" data-reveal><svg class="h3-card__heart" viewBox="0 0 24 22" aria-hidden="true"><use href="#h3-heart"/></svg><h3><?php echo esc_html( $v['title'] ); ?></h3><p><?php echo esc_html( $v['text'] ); ?></p></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>

<?php if ( ! empty( $team['members'] ) ) : ?>
<section class="section h3-team" aria-labelledby="team-title">
	<div class="container">
		<div class="h3-head h3-head--center">
			<p class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span><?php echo esc_html( $team['eyebrow'] ); ?></p>
			<h2 id="team-title" class="section-title"><?php echo esc_html( $team['title'] ); ?> <span class="hl"><?php echo esc_html( $team['title_hl'] ); ?></span></h2>
			<?php if ( $team['lead'] ) : ?><p class="h3-sub"><?php echo esc_html( $team['lead'] ); ?></p><?php endif; ?>
		</div>
		<ul class="h3-polaroids h3-polaroids--team" style="--n:<?php echo (int) count( $team['members'] ); ?>">
			<?php foreach ( $team['members'] as $i => $m ) : ?>
				<li class="h3-polaroid" data-reveal style="--r:<?php echo (int) $tilts[ $i % 12 ]; ?>deg"><figure><img src="<?php echo esc_url( ics_image_url( $m['photo'] ) ); ?>" alt="<?php echo esc_attr( $m['name'] . ', ' . $m['role'] ); ?>" width="400" height="500" loading="lazy"></figure><strong><?php echo esc_html( $m['name'] ); ?></strong><span><?php echo esc_html( $m['role'] ); ?></span></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>
