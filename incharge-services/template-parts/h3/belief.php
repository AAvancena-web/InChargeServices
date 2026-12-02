<?php
/**
 * What we believe (words light up while scrolling).
 *
 * @package incharge
 */

$d = ics_home( 'belief' );
?>
<section class="section h3-believe" id="believe" aria-label="<?php echo esc_attr( $d['label'] ); ?>">
	<div class="container">
		<p class="h3-script h3-center"><?php echo esc_html( $d['label'] ); ?></p>
		<p class="h3-words" data-words data-keys="<?php echo esc_attr( $d['highlight'] ); ?>"><?php echo esc_html( $d['text'] ); ?></p>
	</div>
</section>
