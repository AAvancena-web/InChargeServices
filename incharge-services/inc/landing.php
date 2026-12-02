<?php
/**
 * Elementor-built pages (suburb and service landing pages, the user sitemap,
 * old hub pages) shown in the current design.
 *
 * The page's own headings, text and images are read from its Elementor data
 * and laid out with the theme's sections, so every page keeps its wording
 * while matching the rest of the site. Old team carousels, buttons and forms
 * are left out: the banner form and the Get in touch section replace them.
 * Nothing in Elementor is changed, so switching back restores the old look.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Title case for headings typed in capitals, keeping acronyms.
 *
 * @param string $text Heading.
 * @return string
 */
function ics_landing_title( $text ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $text ) ) );
	if ( '' === $text || preg_match( '/[a-z]/', $text ) ) {
		return $text;
	}
	$keep  = array( 'NDIS', 'SA', 'SIL', 'AU', 'NSW', 'CBD' );
	$small = array( 'a', 'an', 'and', 'as', 'at', 'for', 'in', 'of', 'on', 'or', 'the', 'to', 'with' );
	$words = explode( ' ', strtolower( $text ) );
	foreach ( $words as $i => $w ) {
		if ( in_array( strtoupper( $w ), $keep, true ) ) {
			$words[ $i ] = strtoupper( $w );
		} elseif ( $i > 0 && in_array( $w, $small, true ) ) {
			$words[ $i ] = $w;
		} else {
			$words[ $i ] = ucfirst( $w );
		}
	}
	return implode( ' ', $words );
}

/**
 * Comparable form of a heading.
 *
 * @param string $text Text.
 * @return string
 */
function ics_landing_key( $text ) {
	return trim( preg_replace( '/[^a-z0-9]+/', ' ', strtolower( wp_strip_all_tags( $text ) ) ) );
}

/**
 * Elementor widgets of a page, in reading order.
 *
 * @param int $post_id Page ID.
 * @return array
 */
function ics_landing_widgets( $post_id ) {
	$raw = get_post_meta( $post_id, '_elementor_data', true );
	if ( is_array( $raw ) ) {
		$data = $raw;
	} else {
		$data = json_decode( (string) $raw, true );
		if ( ! is_array( $data ) ) {
			$data = json_decode( wp_unslash( (string) $raw ), true );
		}
	}
	$out  = array();
	$walk = function ( $elements ) use ( &$walk, &$out ) {
		foreach ( (array) $elements as $el ) {
			if ( ! is_array( $el ) ) {
				continue;
			}
			if ( isset( $el['elType'] ) && 'widget' === $el['elType'] ) {
				$out[] = array(
					'type'     => isset( $el['widgetType'] ) ? $el['widgetType'] : '',
					'settings' => isset( $el['settings'] ) && is_array( $el['settings'] ) ? $el['settings'] : array(),
				);
			}
			if ( ! empty( $el['elements'] ) ) {
				$walk( $el['elements'] );
			}
		}
	};
	$walk( is_array( $data ) ? $data : array() );
	return $out;
}

/**
 * Banner and content blocks for a page.
 *
 * @param int $post_id Page ID.
 * @return array banner (lead, image) and blocks (title, html, image, form).
 */
function ics_landing_data( $post_id ) {
	$title  = get_the_title( $post_id );
	$blocks = array();
	$cur    = array( 'title' => '', 'html' => '', 'image' => null, 'form' => false, 'intro' => true );
	$hero   = null;
	$forms  = false;

	foreach ( ics_landing_widgets( $post_id ) as $w ) {
		$s = $w['settings'];
		switch ( $w['type'] ) {
			case 'heading':
				$text = isset( $s['title'] ) ? $s['title'] : '';
				if ( '' === trim( wp_strip_all_tags( $text ) ) ) {
					break;
				}
				$blocks[] = $cur;
				$cur      = array( 'title' => $text, 'html' => '', 'image' => null, 'form' => false, 'intro' => false );
				break;
			case 'text-editor':
				$cur['html'] .= isset( $s['editor'] ) ? $s['editor'] : '';
				break;
			case 'image':
				$img = isset( $s['image'] ) && is_array( $s['image'] ) ? $s['image'] : array();
				if ( ! empty( $img['url'] ) || ! empty( $img['id'] ) ) {
					$pic = array(
						'id'  => isset( $img['id'] ) ? (int) $img['id'] : 0,
						'url' => isset( $img['url'] ) ? $img['url'] : '',
						'alt' => isset( $img['alt'] ) ? $img['alt'] : '',
					);
					if ( $cur['intro'] && ! $hero ) {
						$hero = $pic;
					} elseif ( ! $cur['image'] ) {
						$cur['image'] = $pic;
					}
				}
				break;
			case 'form':
				$forms = true;
				break;
		}
	}
	$blocks[] = $cur;

	// Intro text before the first heading becomes the banner lead.
	$lead  = '';
	$intro = array_shift( $blocks );
	if ( $intro && '' !== trim( wp_strip_all_tags( $intro['html'] ) ) ) {
		$plain = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $intro['html'] ) ) );
		$rich  = preg_match( '/\[[a-z_-]+|<(ul|ol|table|h[2-6])\b/i', $intro['html'] );
		if ( $rich ) {
			$html = $intro['html'];
			if ( preg_match( '#^\s*<p[^>]*>(.*?)</p>#s', $html, $m ) && strlen( wp_strip_all_tags( $m[1] ) ) <= 360 && ! preg_match( '/\[[a-z_-]+/i', $m[1] ) ) {
				$lead = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $m[1] ) ) );
				$html = substr( $html, strlen( $m[0] ) );
			}
			array_unshift( $blocks, array( 'title' => $title, 'html' => $html, 'image' => null, 'form' => false, 'intro' => false ) );
		} elseif ( strlen( $plain ) <= 360 ) {
			$lead = $plain;
		} else {
			$cut  = substr( $plain, 0, 300 );
			$stop = strrpos( $cut, '. ' );
			$lead = $stop ? substr( $cut, 0, $stop + 1 ) : $cut . '...';
			array_unshift( $blocks, array( 'title' => $title, 'html' => $intro['html'], 'image' => null, 'form' => false, 'intro' => false ) );
		}
	}

	// Keep sections with something to read; drop the old team and contact blocks.
	$skip = '/^(meet (the|our) team|reach us|contact us|get in touch)$/';
	$kept = array();
	foreach ( $blocks as $b ) {
		$key = ics_landing_key( $b['title'] );
		if ( preg_match( $skip, $key ) ) {
			continue;
		}
		if ( '' === trim( wp_strip_all_tags( $b['html'] ) ) && ! $b['form'] ) {
			continue;
		}
		$last = count( $kept ) - 1;
		if ( $last >= 0 && ics_landing_key( $kept[ $last ]['title'] ) === $key ) {
			$kept[ $last ]['html'] .= $b['html'];
			continue;
		}
		$kept[] = $b;
	}

	// A page whose Elementor form was a job application gets the Careers form.
	if ( $forms ) {
		if ( ! $kept ) {
			$kept[] = array( 'title' => $title, 'html' => '', 'image' => null, 'form' => true, 'intro' => false );
		}
		$kept[ count( $kept ) - 1 ]['form'] = true;
	}

	return array(
		'lead'   => $lead,
		'image'  => $hero,
		'blocks' => $kept,
	);
}

/**
 * Best service to pre-select in the banner form, from the page address.
 *
 * @param int $post_id Page ID.
 * @return string
 */
function ics_landing_service( $post_id ) {
	$slug = get_post_field( 'post_name', $post_id );
	$map  = array(
		'continence'  => 'Continence Assessment',
		'personal'    => 'Personal Care',
		'social'      => 'Social Support',
		'community'   => 'Community Access',
		'garden'      => 'Gardening',
		'declutter'   => 'Decluttering',
		'organis'     => 'Decluttering',
		'maintenance' => 'Maintenance',
		'clean'       => 'Cleaning',
		'domestic'    => 'Cleaning',
	);
	foreach ( $map as $needle => $service ) {
		if ( false !== strpos( $slug, $needle ) ) {
			return $service;
		}
	}
	return 'Not sure yet';
}

/**
 * Image markup.
 *
 * @param array $pic id, url, alt.
 * @return string
 */
function ics_landing_img( $pic ) {
	if ( ! empty( $pic['id'] ) ) {
		$html = wp_get_attachment_image( $pic['id'], 'large', false, array( 'loading' => 'lazy', 'alt' => $pic['alt'] ) );
		if ( $html ) {
			return $html;
		}
	}
	return sprintf( '<img src="%s" alt="%s" loading="lazy">', esc_url( $pic['url'] ), esc_attr( $pic['alt'] ) );
}

/**
 * Render an Elementor-built page in the current design.
 */
function ics_render_landing() {
	$id   = get_the_ID();
	$data = ics_landing_data( $id );

	$banner = array(
		'preselect' => ics_landing_service( $id ),
	);
	if ( $data['lead'] ) {
		$banner['lead'] = $data['lead'];
	}
	if ( $data['image'] ) {
		$url = ! empty( $data['image']['id'] ) ? wp_get_attachment_image_url( $data['image']['id'], 'full' ) : '';
		$banner['image'] = $url ? $url : $data['image']['url'];
	}
	get_template_part( 'template-parts/h3/page-banner', null, $banner );

	$title = get_the_title( $id );
	$n     = 0;
	foreach ( $data['blocks'] as $b ) {
		$is_title = ics_landing_key( $b['title'] ) === ics_landing_key( $title );
		$heading  = ics_landing_title( $b['title'] ? $b['title'] : $title );
		$html     = false === stripos( $b['html'], '<p' ) ? wpautop( $b['html'] ) : $b['html'];
		$html     = do_shortcode( $html );
		if ( $b['image'] && strlen( wp_strip_all_tags( $html ) ) > 1500 ) {
			$b['image'] = null;
		}
		$mist     = 1 === $n % 2;
		$flip     = 1 === $n % 2;
		++$n;
		?>
		<section class="section ics-landing<?php echo $mist ? ' section--mist' : ''; ?>">
			<div class="container">
				<?php if ( $b['image'] ) : ?>
					<div class="ics-landing__split<?php echo $flip ? ' ics-landing__split--flip' : ''; ?>">
						<figure class="ics-landing__media" data-reveal><?php echo ics_landing_img( $b['image'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure>
						<div class="ics-landing__copy">
							<?php if ( $is_title ) : ?>
								<span class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span><?php esc_html_e( 'In Charge Services', 'incharge' ); ?></span>
							<?php endif; ?>
							<h2 class="section-title"><?php echo esc_html( $heading ); ?></h2>
							<div class="prose"><?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- page content. ?></div>
						</div>
					</div>
					<?php if ( $b['form'] ) : ?>
						<div class="form-card ics-landing__form" data-reveal><?php ics_form( 'careers' ); ?></div>
					<?php endif; ?>
				<?php else : ?>
					<header class="section-head section-head--center" data-reveal>
						<?php if ( $is_title ) : ?>
							<span class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span><?php esc_html_e( 'In Charge Services', 'incharge' ); ?></span>
						<?php endif; ?>
						<h2 class="section-title"><?php echo esc_html( $heading ); ?></h2>
					</header>
					<?php if ( '' !== trim( wp_strip_all_tags( $html ) ) ) : ?>
						<div class="prose ics-landing__prose"><?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- page content. ?></div>
					<?php endif; ?>
					<?php if ( $b['form'] ) : ?>
						<div class="form-card ics-landing__form" data-reveal><?php ics_form( 'careers' ); ?></div>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}

	get_template_part( 'template-parts/h3/panels' );
	get_template_part( 'template-parts/h3/plan-band' );
	get_template_part( 'template-parts/h3/steps' );
	get_template_part( 'template-parts/h3/faq' );
}
