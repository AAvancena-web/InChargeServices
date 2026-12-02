<?php
/**
 * careers-application-form (default content, exported from the approved design).
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="section section--mist" aria-label="Application form">
	<div class="container narrow">
<div class="form-card form-card--contact form-card--long" id="apply-form" data-reveal>
	<div class="form-card__head">
		<span class="form-card__icon"><svg class="icon icon--send " viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4z"/></svg></span>
		<div>
			<h2 class="form-card__title">Apply to Join Our Team</h2>
			<p>Fields marked with * are required.</p>
		</div>
	</div>
	<?php ics_form( 'careers' ); ?>
</div>
	</div>
</section>
