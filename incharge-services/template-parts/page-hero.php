<?php
/**
 * Inner page banner.
 *
 * @package incharge
 */

$title   = isset( $args['title'] ) ? $args['title'] : get_the_title();
$lead    = isset( $args['lead'] ) ? $args['lead'] : '';
$eyebrow = isset( $args['eyebrow'] ) ? $args['eyebrow'] : '';
$meta    = isset( $args['meta'] ) ? $args['meta'] : '';
?>
<section class="page-hero">
	<div class="page-hero__media" aria-hidden="true"><img src="<?php echo esc_url( ics_img( '2024/01/Untitled-design-82.png' ) ); ?>" alt="" width="1600" height="900"></div>
	<div class="hero__overlay" aria-hidden="true"></div>
	<div class="container page-hero__inner">
		<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'incharge' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php ics_the_icon( 'home' ); ?><span>Home</span></a>
			<?php
			if ( is_singular( 'post' ) && get_option( 'page_for_posts' ) ) {
				printf( '<span class="sep" aria-hidden="true"></span><a href="%s">%s</a>', esc_url( get_permalink( get_option( 'page_for_posts' ) ) ), esc_html( get_the_title( get_option( 'page_for_posts' ) ) ) );
			} elseif ( is_page() ) {
				foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
					printf( '<span class="sep" aria-hidden="true"></span><a href="%s">%s</a>', esc_url( get_permalink( $ancestor ) ), esc_html( get_the_title( $ancestor ) ) );
				}
			}
			?>
			<span class="sep" aria-hidden="true"></span><span aria-current="page"><?php echo esc_html( wp_strip_all_tags( $title ) ); ?></span>
		</nav>
		<?php if ( $eyebrow ) : ?>
			<?php ics_eyebrow( $eyebrow, 'eyebrow--light' ); ?>
		<?php endif; ?>
		<h1 class="page-hero__title"><?php echo wp_kses_post( $title ); ?></h1>
		<?php if ( $lead ) : ?>
			<p class="page-hero__lead"><?php echo wp_kses_post( $lead ); ?></p>
		<?php endif; ?>
		<?php if ( $meta ) : ?>
			<div class="page-hero__meta"><?php echo wp_kses_post( $meta ); ?></div>
		<?php endif; ?>
	</div>
</section>
