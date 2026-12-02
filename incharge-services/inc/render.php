<?php
/**
 * Page rendering for the In Charge layouts.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output a built-in static section if it exists.
 *
 * @param string $name File name in template-parts/static.
 */
function ics_static( $name ) {
	$file = ICS_DIR . '/template-parts/static/' . $name . '.php';
	if ( file_exists( $file ) ) {
		include $file;
	}
}

/**
 * Built-in extra sections for the current page.
 *
 * @return array
 */
function ics_page_extras() {
	$opts = ics_page( 'options' );
	if ( empty( $opts['show_extras'] ) ) {
		return array();
	}
	$pages = ics_page_content();
	$key   = ics_layout_key( ics_layout() );
	return isset( $pages[ $key ]['extras'] ) ? $pages[ $key ]['extras'] : array();
}

/**
 * Render the body of a page in its layout.
 */
function ics_render_page() {
	$layout = ics_layout();

	if ( 'thanks' === $layout ) {
		ics_render_thanks();
		return;
	}

	if ( 'default' === $layout ) {
		if ( ics_is_elementor_page() ) {
			ics_render_landing();
			return;
		}
		get_template_part( 'template-parts/h3/page-banner' );
		?>
		<div class="section section--content">
			<div class="container">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
					<div class="prose"><?php the_content(); ?></div>
				</article>
			</div>
		</div>
		<?php
		return;
	}

	$opts   = ics_page( 'options' );
	$extras = ics_page_extras();
	get_template_part( 'template-parts/h3/page-banner' );

	if ( 'about' === $layout ) {
		get_template_part( 'template-parts/h3/about' );
		ics_page_content_block();
		return;
	}

	if ( 'careers' === $layout ) {
		foreach ( $extras as $x ) {
			if ( false !== strpos( $x, 'roles' ) ) {
				ics_static( $x );
			}
		}
		get_template_part( 'template-parts/h3/intro' );
		foreach ( $extras as $x ) {
			if ( false === strpos( $x, 'roles' ) ) {
				ics_static( $x );
			}
		}
		ics_page_content_block();
		return;
	}

	if ( 'services' === $layout ) {
		foreach ( $extras as $x ) {
			ics_static( $x );
		}
		get_template_part( 'template-parts/h3/panels', null, array( 'data' => ics_home( 'services' ) ) );
	} else {
		get_template_part( 'template-parts/h3/intro' );
		foreach ( $extras as $x ) {
			ics_static( $x );
		}
	}

	ics_page_content_block();

	$steps = ics_page( 'steps' );
	if ( $steps ) {
		get_template_part( 'template-parts/h3/steps', null, array( 'data' => $steps ) );
	}
	if ( ! empty( $opts['show_plan_band'] ) ) {
		get_template_part( 'template-parts/h3/plan-band' );
	}
	$faq = ics_page( 'faq' );
	if ( $faq ) {
		get_template_part( 'template-parts/h3/faq', null, array( 'data' => $faq ) );
	}
	if ( ! empty( $opts['show_related'] ) ) {
		get_template_part( 'template-parts/h3/related' );
	}
}

/**
 * Anything typed into the classic editor on a layout page is shown as a
 * simple content section (Elementor content is not, it belongs to the old design).
 */
function ics_page_content_block() {
	if ( ics_is_elementor_page() ) {
		return;
	}
	$content = trim( get_the_content() );
	if ( '' === $content ) {
		return;
	}
	?>
	<div class="section section--content">
		<div class="container">
			<div class="prose"><?php the_content(); ?></div>
		</div>
	</div>
	<?php
}

/**
 * Should the Get in touch section show on this view?
 *
 * @return bool
 */
function ics_show_get_in_touch() {
	$show = true;
	if ( is_page() && ! is_front_page() ) {
		if ( 'default' === ics_layout() && ics_is_elementor_page() ) {
			$show = true;
		} else {
			$opts = ics_page( 'options' );
			$show = ! empty( $opts['show_get_in_touch'] );
		}
	}
	return (bool) apply_filters( 'ics_show_get_in_touch', $show );
}
