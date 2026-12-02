<?php
/**
 * referrals-referral-form (default content, exported from the approved design).
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="section section--mist" aria-label="Referral form">
	<div class="container split">
		<aside class="split__side split__side--sticky" data-reveal>
			<span class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span>For coordinators, families &amp; clinicians</span>
			<h2 class="section-title">Refer With <span class="hl">Confidence.</span></h2>
			<p class="section-lead">Referrals are always welcome from support coordinators, plan managers, allied health professionals, families and carers.</p>
			<ul class="ticklist ticklist--lg">
				<li><svg class="icon icon--check " viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"/></svg>We respond within one business day</li>
				<li><svg class="icon icon--check " viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"/></svg>No waitlist and a free meet &amp; greet</li>
				<li><svg class="icon icon--check " viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"/></svg>Agency, plan and self-managed participants, plus private clients</li>
				<li><svg class="icon icon--check " viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"/></svg>We keep everyone in the loop, with the participant's permission</li>
			</ul>
			<div class="info-card info-card--dark">
				<span class="info-card__icon"><svg class="icon icon--phone " viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></span>
				<h3>Rather talk it through?</h3>
				<p>Call our Adelaide team on <a href="tel:+61871335516">08 7133 5516</a>, Monday to Friday, 9:00am to 5:00pm.</p>
			</div>
		</aside>
		<div class="split__main">
<div class="form-card form-card--contact form-card--long" id="referral-form" data-reveal>
	<div class="form-card__head">
		<span class="form-card__icon"><svg class="icon icon--send " viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4z"/></svg></span>
		<div>
			<h2 class="form-card__title">Referral Form</h2>
			<p>Fields marked with * are required.</p>
		</div>
	</div>
	<?php ics_form( 'referral' ); ?>
</div>
		</div>
	</div>
</section>
