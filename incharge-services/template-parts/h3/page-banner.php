<?php
/**
 * Inner page banner, optionally with the homepage enquiry form.
 *
 * @package incharge
 */

$a       = isset( $args ) && is_array( $args ) ? $args : array();
$page_id = isset( $a['post_id'] ) ? (int) $a['post_id'] : get_queried_object_id();
$d       = ics_page( 'banner', $page_id );
foreach ( array( 'eyebrow', 'title', 'lead', 'image', 'preselect', 'show_form' ) as $k ) {
	if ( isset( $a[ $k ] ) ) {
		$d[ $k ] = $a[ $k ];
	}
}
$form    = ! empty( $d['show_form'] );
$title   = $d['title'] ? $d['title'] : get_the_title( $page_id );
$current = isset( $a['current'] ) ? $a['current'] : wp_strip_all_tags( $title );
$crumbs  = isset( $a['crumbs'] ) ? (array) $a['crumbs'] : array();
$source  = isset( $a['source'] ) ? $a['source'] : $current;
$trust = array(
	array( 'shield', __( 'Registered NDIS provider', 'incharge' ), __( 'Audited & compliant', 'incharge' ) ),
	array( 'users', __( 'Matched support workers', 'incharge' ), __( 'Screened, trained, consistent', 'incharge' ) ),
	array( 'clock', __( 'Flexible scheduling', 'incharge' ), __( 'Support that fits your week', 'incharge' ) ),
	array( 'layers', __( 'All plan types welcome', 'incharge' ), __( 'NDIS, self & plan managed, private', 'incharge' ) ),
);
$is_services = 'services' === ics_layout();
?>
<section class="page-hero<?php echo $form ? ' page-hero--form' : ''; ?>">
	<div class="page-hero__media" aria-hidden="true"><img src="<?php echo esc_url( ics_image_url( $d['image'] ) ); ?>" alt="" width="1600" height="900" fetchpriority="high"></div>
	<div class="hero__overlay" aria-hidden="true"></div>
	<div class="container page-hero__inner">
		<?php if ( $form ) : ?><div class="page-hero__content"><?php endif; ?>
		<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'incharge' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php ics_the_icon( 'home' ); ?><span><?php esc_html_e( 'Home', 'incharge' ); ?></span></a>
			<?php
			if ( 0 === strpos( ics_layout(), 'service:' ) ) {
				$hub = ics_page_id_for_layout( 'services' );
				printf( '<span class="sep" aria-hidden="true"></span><a href="%s">%s</a>', esc_url( $hub ? get_permalink( $hub ) : home_url( '/disability-support-services/' ) ), esc_html__( 'Services', 'incharge' ) );
			} elseif ( $crumbs ) {
				foreach ( $crumbs as $crumb ) {
					printf( '<span class="sep" aria-hidden="true"></span><a href="%s">%s</a>', esc_url( $crumb[0] ), esc_html( $crumb[1] ) );
				}
			} elseif ( is_page() ) {
				foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
					printf( '<span class="sep" aria-hidden="true"></span><a href="%s">%s</a>', esc_url( get_permalink( $ancestor ) ), esc_html( get_the_title( $ancestor ) ) );
				}
			}
			?>
			<span class="sep" aria-hidden="true"></span><span aria-current="page"><?php echo esc_html( $current ); ?></span>
		</nav>
		<?php if ( $d['eyebrow'] ) : ?>
			<span class="eyebrow eyebrow--light"><span class="eyebrow__mark" aria-hidden="true"></span><?php echo esc_html( $d['eyebrow'] ); ?></span>
		<?php endif; ?>
		<h1 class="page-hero__title"><?php echo esc_html( $title ); ?></h1>
		<?php if ( $d['lead'] ) : ?>
			<div class="page-hero__lead"><?php echo wp_kses_post( wpautop( $d['lead'] ) ); ?></div>
		<?php endif; ?>
		<?php if ( ! empty( $a['meta_html'] ) ) : ?>
			<div class="page-hero__meta"><?php echo $a['meta_html']; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?></div>
		<?php elseif ( ! $form && ! empty( $d['meta'] ) && is_array( $d['meta'] ) ) : ?>
			<div class="page-hero__meta">
				<?php foreach ( $d['meta'] as $m ) : ?>
					<span><?php if ( ! empty( $m['icon'] ) ) { ics_the_icon( $m['icon'] ); } ?><?php echo wp_kses_post( ics_links( $m['text'] ) ); ?></span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ( $form ) : ?>
			<ul class="h3-trust">
				<?php foreach ( $trust as $t ) : ?>
					<li><span class="h3-trust__ico"><?php ics_the_icon( $t[0] ); ?></span><span><strong><?php echo esc_html( $t[1] ); ?></strong><small><?php echo esc_html( $t[2] ); ?></small></span></li>
				<?php endforeach; ?>
			</ul>
			<div class="h3-hero-ctas">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_attr( ics_tel() ); ?>"><?php ics_the_icon( 'phone' ); ?><span><?php echo esc_html( ics_opt( 'phone' ) ); ?></span></a>
				<?php if ( $is_services ) : ?>
					<a class="btn btn--white btn--lg" href="#services"><span><?php esc_html_e( 'Explore Our Services', 'incharge' ); ?></span><?php ics_the_icon( 'arrow' ); ?></a>
				<?php else : ?>
					<?php $hub = ics_page_id_for_layout( 'services' ); ?>
					<a class="btn btn--white btn--lg" href="<?php echo esc_url( $hub ? get_permalink( $hub ) : home_url( '/disability-support-services/' ) ); ?>"><span><?php esc_html_e( 'View All Services', 'incharge' ); ?></span><?php ics_the_icon( 'arrow' ); ?></a>
				<?php endif; ?>
			</div>
			</div>
			<div class="form-card form-card--h3hero" id="hero-form">
				<div class="form-card__head">
					<span class="form-card__icon"><?php ics_the_icon( 'heart' ); ?></span>
					<div>
						<h2 class="form-card__title"><?php esc_html_e( 'Get Support Started', 'incharge' ); ?></h2>
						<p><?php esc_html_e( "No waitlist. We'll call you back within one business day.", 'incharge' ); ?></p>
					</div>
				</div>
				<?php
				ics_form(
					'enquiry',
					array(
						'context' => 'hero',
						'support' => $d['preselect'] ? $d['preselect'] : 'Personal Care',
						'source'  => $source . ' (' . __( 'banner', 'incharge' ) . ')',
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
