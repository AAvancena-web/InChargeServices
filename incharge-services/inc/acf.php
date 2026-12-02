<?php
/**
 * ACF integration.
 *
 * Every section reads the built-in defaults (inc/content-*.php) and lets
 * values entered in ACF override them, so the site looks finished before
 * anything is filled in. Only field types from the free version of ACF are
 * used (text, textarea, wysiwyg, image, url, number, select, true/false,
 * group), so it works with ACF and ACF Pro alike. Lists use numbered slots
 * plus a "number to show" field instead of repeaters.
 *
 * @package incharge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* --------------------------------------------------------------------------
 * Page layouts
 * ------------------------------------------------------------------------ */

/**
 * Map of page slugs (live site addresses) to layouts.
 *
 * @return array slug => layout key
 */
function ics_slug_layouts() {
	return apply_filters(
		'ics_slug_layouts',
		array(
			'about-us'                                 => 'about',
			'disability-support-services'              => 'services',
			'ndis-personal-care-providers'             => 'service:personal-care',
			'social-support-services-adelaide'         => 'service:social-support',
			'ndis-community-access-adelaide'           => 'service:community-access',
			'house-cleaning-cleaning-services-adelaide' => 'service:cleaning',
			'home-gardening-services-adelaide'         => 'service:gardening',
			'home-maintenance-services-adelaide'       => 'service:maintenance',
			'decluttering-services-adelaide'           => 'service:decluttering',
			'continence-assessment'                    => 'service:continence-assessment',
			'referrals'                                => 'referrals',
			'careers'                                  => 'careers',
			'contact-us'                               => 'contact',
			'thank-you'                                => 'thanks',
		)
	);
}

/**
 * Page templates shipped with the theme and the layout they force.
 *
 * @return array template file => layout key
 */
function ics_template_layouts() {
	return array(
		'templates/template-about.php'     => 'about',
		'templates/template-services.php'  => 'services',
		'templates/template-service.php'   => 'service',
		'templates/template-referrals.php' => 'referrals',
		'templates/template-careers.php'   => 'careers',
		'templates/template-contact.php'   => 'contact',
	);
}

/**
 * Layout key for a page: home, about, services, service:{key}, referrals,
 * careers, contact, news, or default.
 *
 * @param int $post_id Page ID (defaults to the queried object).
 * @return string
 */
function ics_layout( $post_id = 0 ) {
	if ( ! $post_id && ( is_front_page() ) ) {
		return 'home';
	}
	if ( ! $post_id && ( is_home() || is_archive() || is_search() ) ) {
		return 'news';
	}
	$post_id = $post_id ? $post_id : get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return 'default';
	}
	if ( (int) get_option( 'page_on_front' ) === (int) $post_id ) {
		return 'home';
	}
	$slug   = get_post_field( 'post_name', $post_id );
	$by_url = ics_slug_layouts();
	$tpl    = get_page_template_slug( $post_id );
	$tpls   = ics_template_layouts();
	if ( $tpl && isset( $tpls[ $tpl ] ) ) {
		$layout = $tpls[ $tpl ];
		if ( 'service' === $layout ) {
			$key    = function_exists( 'get_field' ) ? get_field( 'page_service_key', $post_id ) : '';
			$mapped = isset( $by_url[ $slug ] ) && 0 === strpos( $by_url[ $slug ], 'service:' ) ? substr( $by_url[ $slug ], 8 ) : '';
			$layout = 'service:' . ( $key ? $key : ( $mapped ? $mapped : 'generic' ) );
		}
		return $layout;
	}
	return isset( $by_url[ $slug ] ) ? $by_url[ $slug ] : 'default';
}

/**
 * Content key for the page defaults (e.g. service:cleaning => cleaning).
 *
 * @param string $layout Layout.
 * @return string
 */
function ics_layout_key( $layout ) {
	return 0 === strpos( $layout, 'service:' ) ? substr( $layout, 8 ) : $layout;
}

/* --------------------------------------------------------------------------
 * Reading values: defaults merged with ACF
 * ------------------------------------------------------------------------ */

/**
 * Read an ACF group field and merge it over defaults.
 *
 * @param string $field   ACF group field name.
 * @param array  $default Default values.
 * @param int    $post_id Post ID.
 * @param array  $lists   list key => array( slot prefix, max slots, fields ).
 * @return array
 */
function ics_group( $field, $default, $post_id = 0, $lists = array() ) {
	$raw = ( function_exists( 'get_field' ) && $post_id ) ? get_field( $field, $post_id ) : null;
	if ( ! is_array( $raw ) ) {
		return $default;
	}
	$out = $default;
	foreach ( $raw as $k => $v ) {
		if ( isset( $lists[ $k ] ) || preg_match( '/_\d+$/', $k ) ) {
			continue;
		}
		if ( null === $v || '' === $v || false === $v || ( is_array( $v ) && ! $v ) ) {
			continue;
		}
		$out[ $k ] = $v;
	}
	foreach ( $lists as $key => $spec ) {
		list( $prefix, $max ) = $spec;
		$items = isset( $default[ $key ] ) ? $default[ $key ] : array();
		$list  = array();
		for ( $i = 1; $i <= $max; $i++ ) {
			$item = isset( $items[ $i - 1 ] ) ? $items[ $i - 1 ] : array();
			$slot = isset( $raw[ $prefix . '_' . $i ] ) && is_array( $raw[ $prefix . '_' . $i ] ) ? $raw[ $prefix . '_' . $i ] : array();
			foreach ( $slot as $sk => $sv ) {
				if ( null !== $sv && '' !== $sv && false !== $sv ) {
					$item[ $sk ] = $sv;
				}
			}
			$list[] = $item;
		}
		$count = isset( $raw[ $prefix . '_count' ] ) && '' !== $raw[ $prefix . '_count' ] && null !== $raw[ $prefix . '_count' ] ? (int) $raw[ $prefix . '_count' ] : count( $items );
		$list  = array_slice( $list, 0, max( 0, min( $count, $max ) ) );
		$out[ $key ] = array_values(
			array_filter(
				$list,
				function ( $it ) {
					return ! empty(
						array_filter(
							$it,
							function ( $v ) {
								return is_string( $v ) && '' !== trim( $v );
							}
						)
					);
				}
			)
		);
	}
	return $out;
}

/**
 * Image URL from a default upload path, an ACF URL, or an ACF image array.
 *
 * @param mixed $img Value.
 * @return string
 */
function ics_image_url( $img ) {
	if ( is_array( $img ) && isset( $img['url'] ) ) {
		return $img['url'];
	}
	if ( is_numeric( $img ) ) {
		$url = wp_get_attachment_image_url( (int) $img, 'large' );
		return $url ? $url : '';
	}
	if ( ! is_string( $img ) || '' === $img ) {
		return '';
	}
	return preg_match( '#^https?://#', $img ) ? $img : ics_img( $img );
}

/**
 * Make site-relative links (href="/path/") absolute.
 *
 * @param string $html HTML.
 * @return string
 */
function ics_links( $html ) {
	return preg_replace_callback(
		'#href="(/[^"]*)"#',
		function ( $m ) {
			return 'href="' . esc_url( home_url( $m[1] ) ) . '"';
		},
		(string) $html
	);
}

/**
 * URL from a stored link: site-relative path, anchor or full URL.
 *
 * @param string $url URL.
 * @return string
 */
function ics_url( $url ) {
	if ( '' === $url || '#' === $url[0] || preg_match( '#^(https?:|tel:|mailto:)#', $url ) ) {
		return $url;
	}
	return home_url( $url );
}

/**
 * Front page ID (shared sections are edited on the Home page).
 *
 * @return int
 */
function ics_front_id() {
	return (int) get_option( 'page_on_front' );
}

/**
 * Homepage / shared section, merged with ACF on the Home page.
 *
 * @param string $section Section key.
 * @return array
 */
function ics_home( $section ) {
	static $cache = array();
	if ( isset( $cache[ $section ] ) ) {
		return $cache[ $section ];
	}
	$defaults = ics_home_content();
	$default  = isset( $defaults[ $section ] ) ? $defaults[ $section ] : array();
	$lists    = array(
		'story'    => array( 'moments' => array( 'moment', 5 ) ),
		'promises' => array( 'cards' => array( 'card', 4 ) ),
		'doors'    => array( 'items' => array( 'door', 3 ) ),
		'steps'    => array( 'steps' => array( 'step', 4 ) ),
		'faq'      => array( 'items' => array( 'q', 10 ) ),
	);
	$cache[ $section ] = ics_group( 'home_' . $section, $default, ics_front_id(), isset( $lists[ $section ] ) ? $lists[ $section ] : array() );
	return $cache[ $section ];
}

/**
 * Inner page section: page defaults, then the page's ACF values.
 *
 * @param string $section banner|intro|steps|faq|options.
 * @param int    $post_id Page ID.
 * @return array|null Null when the section is hidden or has no content.
 */
function ics_page( $section, $post_id = 0 ) {
	$post_id  = $post_id ? $post_id : get_queried_object_id();
	$layout   = ics_layout( $post_id );
	$key      = ics_layout_key( $layout );
	$pages    = ics_page_content();
	$page     = isset( $pages[ $key ] ) ? $pages[ $key ] : array();
	$default  = isset( $page[ $section ] ) ? $page[ $section ] : null;

	switch ( $section ) {
		case 'banner':
			$base = array(
				'eyebrow'   => '',
				'title'     => get_the_title( $post_id ),
				'lead'      => has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : '',
				'image'     => '2024/01/Untitled-design-82.png',
				'show_form' => true,
				'preselect' => '',
			);
			$default  = array_merge( $base, (array) $default );
			$services = array(
				'personal-care'         => 'Personal Care',
				'social-support'        => 'Social Support',
				'community-access'      => 'Community Access',
				'cleaning'              => 'Cleaning',
				'gardening'             => 'Gardening',
				'maintenance'           => 'Maintenance',
				'decluttering'          => 'Decluttering',
				'continence-assessment' => 'Continence Assessment',
			);
			if ( ! $default['preselect'] && isset( $services[ $key ] ) ) {
				$default['preselect'] = $services[ $key ];
			}
			$out = ics_group( 'page_banner', $default, $post_id );
			if ( is_string( $out['show_form'] ) ) {
				$out['show_form'] = 'default' === $out['show_form'] ? (bool) $default['show_form'] : 'show' === $out['show_form'];
			}
			return $out;

		case 'intro':
			if ( ! $default ) {
				$default = array( 'eyebrow' => '', 'title' => '', 'title_hl' => '', 'text' => '', 'image' => '', 'image_alt' => '', 'image_small' => '', 'features' => array(), 'buttons' => array() );
			}
			$out = ics_group( 'page_intro', $default, $post_id, array( 'features' => array( 'feature', 4 ) ) );
			$show = function_exists( 'get_field' ) ? get_field( 'page_intro_show', $post_id ) : null;
			if ( false === $show || '0' === $show || ( null === $show && ! $out['title'] ) || ! $out['title'] ) {
				return null;
			}
			return $out;

		case 'steps':
			$mode = function_exists( 'get_field' ) ? get_field( 'page_steps_mode', $post_id ) : '';
			if ( 'hide' === $mode ) {
				return null;
			}
			$base = $default ? $default : ( in_array( $layout, array( 'contact', 'about', 'careers', 'default' ), true ) ? null : ics_home( 'steps' ) );
			if ( 'custom' === $mode ) {
				$base = $base ? $base : ics_home( 'steps' );
				return ics_group( 'page_steps', $base, $post_id, array( 'steps' => array( 'step', 4 ) ) );
			}
			if ( 'shared' === $mode ) {
				return ics_home( 'steps' );
			}
			return $base;

		case 'faq':
			$mode = function_exists( 'get_field' ) ? get_field( 'page_faq_mode', $post_id ) : '';
			if ( 'hide' === $mode ) {
				return null;
			}
			if ( 'shared' === $mode ) {
				return ics_home( 'faq' );
			}
			if ( 'custom' === $mode ) {
				return ics_group( 'page_faq', $default ? $default : ics_home( 'faq' ), $post_id, array( 'items' => array( 'q', 10 ) ) );
			}
			return $default;

		case 'options':
			$is_service = 0 === strpos( $layout, 'service:' ) || 'services' === $layout;
			$defaults   = array(
				'show_plan_band'    => $is_service && 'cleaning' !== $key,
				'show_related'      => 0 === strpos( $layout, 'service:' ),
				'show_extras'       => true,
				'show_get_in_touch' => ! in_array( $layout, array( 'referrals', 'thanks' ), true ),
			);
			$raw = function_exists( 'get_field' ) ? get_field( 'page_options', $post_id ) : null;
			if ( is_array( $raw ) ) {
				foreach ( $defaults as $k => $v ) {
					if ( isset( $raw[ $k ] ) && 'default' !== $raw[ $k ] && '' !== $raw[ $k ] && null !== $raw[ $k ] ) {
						$defaults[ $k ] = 'show' === $raw[ $k ];
					}
				}
			}
			return $defaults;
	}
	return $default;
}

/**
 * About page section.
 *
 * @param string $section intro|mission|values|team.
 * @param int    $post_id Page ID.
 * @return array
 */
function ics_about( $section, $post_id = 0 ) {
	$post_id  = $post_id ? $post_id : get_queried_object_id();
	$defaults = ics_about_content();
	$lists    = array(
		'values' => array( 'items' => array( 'value', 6 ) ),
		'team'   => array( 'members' => array( 'member', 12 ) ),
	);
	return ics_group( 'about_' . $section, $defaults[ $section ], $post_id, isset( $lists[ $section ] ) ? $lists[ $section ] : array() );
}

/* --------------------------------------------------------------------------
 * Field definitions
 * ------------------------------------------------------------------------ */

/**
 * Short field builders. Keys are derived from the field path so they are
 * stable between releases.
 */
function ics_f( $path, $label, $type = 'text', $extra = array() ) {
	$name = substr( strrchr( '/' . $path, '/' ), 1 );
	return array_merge(
		array(
			'key'   => 'field_ics_' . str_replace( '/', '__', $path ),
			'name'  => $name,
			'label' => $label,
			'type'  => $type,
		),
		$extra
	);
}

/** Group field. */
function ics_fg( $path, $label, $subs, $extra = array() ) {
	$name = substr( strrchr( '/' . $path, '/' ), 1 );
	return array_merge(
		array(
			'key'        => 'field_ics_' . str_replace( '/', '__', $path ),
			'name'       => $name,
			'label'      => $label,
			'type'       => 'group',
			'layout'     => 'block',
			'sub_fields' => $subs,
		),
		$extra
	);
}

/** Tab. */
function ics_ft( $path, $label ) {
	return array(
		'key'       => 'field_ics_tab_' . str_replace( '/', '__', $path ),
		'label'     => $label,
		'type'      => 'tab',
		'placement' => 'top',
	);
}

/** Image field returning a URL. */
function ics_fi( $path, $label ) {
	return ics_f( $path, $label, 'image', array( 'return_format' => 'url', 'preview_size' => 'medium', 'instructions' => __( 'Leave empty to keep the current image.', 'incharge' ) ) );
}

/** Title with a highlighted end ("Care Lives in the" + "Small Moments."). */
function ics_ftitle( $base ) {
	return array(
		ics_f( $base . '/title', __( 'Title', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 50 ) ) ),
		ics_f( $base . '/title_hl', __( 'Title, highlighted ending', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 50 ) ) ),
	);
}

/** Numbered slots for a list, plus a "number to show" field. */
function ics_fslots( $base, $prefix, $max, $label, $subs_fn, $default_count ) {
	$fields = array(
		ics_f(
			$base . '/' . $prefix . '_count',
			sprintf( __( 'Number of %s to show', 'incharge' ), $label ),
			'number',
			array( 'min' => 0, 'max' => $max, 'placeholder' => $default_count, 'instructions' => __( 'Leave empty to show the default number.', 'incharge' ) )
		),
	);
	for ( $i = 1; $i <= $max; $i++ ) {
		$fields[] = ics_fg( $base . '/' . $prefix . '_' . $i, sprintf( '%s %d', ucfirst( rtrim( $label, 's' ) ), $i ), $subs_fn( $base . '/' . $prefix . '_' . $i ) );
	}
	return $fields;
}

/**
 * Register field groups.
 */
function ics_register_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$hint = array( 'instructions' => __( 'Every field is optional. Empty fields keep the approved design copy.', 'incharge' ) );
	$qa   = function ( $b ) {
		return array( ics_f( $b . '/q', __( 'Question', 'incharge' ) ), ics_f( $b . '/a', __( 'Answer', 'incharge' ), 'wysiwyg', array( 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0 ) ) );
	};
	$tt   = function ( $b ) {
		return array( ics_f( $b . '/title', __( 'Title', 'incharge' ) ), ics_f( $b . '/text', __( 'Text', 'incharge' ), 'textarea', array( 'rows' => 3 ) ) );
	};

	/* Homepage ------------------------------------------------------------ */
	acf_add_local_field_group(
		array(
			'key'                   => 'group_ics_home',
			'title'                 => __( 'Homepage', 'incharge' ),
			'position'              => 'acf_after_title',
			'hide_on_screen'        => array( 'the_content' ),
			'location'              => array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ) ),
			'fields'                => array(
				ics_ft( 'home/hero', __( 'Banner', 'incharge' ) ),
				ics_fg(
					'home_hero',
					__( 'Banner', 'incharge' ),
					array(
						ics_f( 'home_hero/badge', __( 'Badge', 'incharge' ) ),
						ics_f( 'home_hero/title', __( 'Headline (H1)', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 60 ) ) ),
						ics_f( 'home_hero/title_hl', __( 'Headline, underlined ending', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 40 ) ) ),
						ics_f( 'home_hero/lead', __( 'Paragraph', 'incharge' ), 'textarea', array( 'rows' => 3 ) ),
						ics_f( 'home_hero/button_label', __( 'Button label', 'incharge' ) ),
						ics_fi( 'home_hero/image', __( 'Photo', 'incharge' ) ),
						ics_f( 'home_hero/note_1_small', __( 'Top note, small line', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 50 ) ) ),
						ics_f( 'home_hero/note_1_big', __( 'Top note, handwritten line', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 50 ) ) ),
						ics_f( 'home_hero/note_2_small', __( 'Bottom note, small line', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 50 ) ) ),
						ics_f( 'home_hero/note_2_big', __( 'Bottom note, handwritten line', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 50 ) ) ),
					),
					$hint
				),
				ics_ft( 'home/belief', __( 'What we believe', 'incharge' ) ),
				ics_fg(
					'home_belief',
					__( 'What we believe', 'incharge' ),
					array(
						ics_f( 'home_belief/label', __( 'Handwritten label', 'incharge' ) ),
						ics_f( 'home_belief/text', __( 'Sentence (lights up word by word)', 'incharge' ), 'textarea', array( 'rows' => 3 ) ),
						ics_f( 'home_belief/highlight', __( 'Words shown in coral (comma separated, include punctuation)', 'incharge' ) ),
					)
				),
				ics_ft( 'home/story', __( 'Small moments', 'incharge' ) ),
				ics_fg(
					'home_story',
					__( 'Care lives in the small moments', 'incharge' ),
					array_merge(
						array( ics_f( 'home_story/eyebrow', __( 'Label', 'incharge' ) ) ),
						ics_ftitle( 'home_story' ),
						ics_fslots(
							'home_story',
							'moment',
							5,
							'moments',
							function ( $b ) {
								return array( ics_f( $b . '/label', __( 'Handwritten label', 'incharge' ) ), ics_f( $b . '/title', __( 'Title', 'incharge' ) ), ics_f( $b . '/text', __( 'Text', 'incharge' ), 'textarea', array( 'rows' => 3 ) ), ics_fi( $b . '/image', __( 'Photo', 'incharge' ) ) );
							},
							5
						)
					)
				),
				ics_ft( 'home/services', __( 'Services', 'incharge' ) ),
				ics_fg( 'home_services', __( 'What we can do for you', 'incharge' ), array_merge( array( ics_f( 'home_services/eyebrow', __( 'Label', 'incharge' ) ) ), ics_ftitle( 'home_services' ), array( ics_f( 'home_services/lead', __( 'Paragraph', 'incharge' ), 'textarea', array( 'rows' => 2, 'instructions' => __( 'The service panels come from the Services list in Appearance > Menus (or the built-in list).', 'incharge' ) ) ) ) ) ),
				ics_ft( 'home/promises', __( 'Promises', 'incharge' ) ),
				ics_fg( 'home_promises', __( 'Our promises to you', 'incharge' ), array_merge( array( ics_f( 'home_promises/label', __( 'Handwritten label', 'incharge' ) ) ), ics_ftitle( 'home_promises' ), array( ics_f( 'home_promises/button_label', __( 'Button label', 'incharge' ) ) ), ics_fslots( 'home_promises', 'card', 4, 'promises', $tt, 4 ) ) ),
				ics_ft( 'home/doors', __( 'Welcome', 'incharge' ) ),
				ics_fg(
					'home_doors',
					__( 'You are welcome here', 'incharge' ),
					array_merge(
						array( ics_f( 'home_doors/label', __( 'Handwritten label', 'incharge' ) ) ),
						ics_ftitle( 'home_doors' ),
						array( ics_f( 'home_doors/lead', __( 'Paragraph', 'incharge' ), 'textarea', array( 'rows' => 2 ) ) ),
						ics_fslots(
							'home_doors',
							'door',
							3,
							'cards',
							function ( $b ) {
								return array( ics_f( $b . '/title', __( 'Title', 'incharge' ) ), ics_f( $b . '/text', __( 'Text', 'incharge' ), 'textarea', array( 'rows' => 2 ) ), ics_f( $b . '/button', __( 'Button label', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 50 ) ) ), ics_f( $b . '/url', __( 'Button link (#hero-form scrolls to the form)', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 50 ) ) ) );
							},
							3
						)
					)
				),
				ics_ft( 'home/shared', __( 'Shared sections', 'incharge' ) ),
				array(
					'key'     => 'field_ics_shared_note',
					'label'   => __( 'Shared across the site', 'incharge' ),
					'name'    => '',
					'type'    => 'message',
					'message' => __( 'The NDIS plan band, Getting started steps, FAQ and Get in touch sections below appear on the homepage and are reused on inner pages unless a page sets its own.', 'incharge' ),
				),
				ics_fg(
					'home_plan_band',
					__( 'NDIS plan band', 'incharge' ),
					array_merge(
						array( ics_f( 'home_plan_band/eyebrow', __( 'Label', 'incharge' ) ) ),
						ics_ftitle( 'home_plan_band' ),
						array(
							ics_f( 'home_plan_band/text', __( 'Paragraph', 'incharge' ), 'textarea', array( 'rows' => 3 ) ),
							ics_f( 'home_plan_band/script', __( 'Handwritten ending', 'incharge' ) ),
							ics_f( 'home_plan_band/button_label', __( 'Button label', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 33 ) ) ),
							ics_f( 'home_plan_band/pricing_label', __( 'Pricing button label', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 33 ) ) ),
							ics_f( 'home_plan_band/pricing_url', __( 'Pricing link', 'incharge' ), 'url', array( 'wrapper' => array( 'width' => 34 ) ) ),
						)
					)
				),
				ics_fg(
					'home_steps',
					__( 'Getting started steps', 'incharge' ),
					array_merge(
						array( ics_f( 'home_steps/eyebrow', __( 'Label', 'incharge' ) ) ),
						ics_ftitle( 'home_steps' ),
						array(
							ics_f( 'home_steps/lead', __( 'Paragraph', 'incharge' ), 'textarea', array( 'rows' => 2 ) ),
							ics_f( 'home_steps/note', __( 'Handwritten note on the last step', 'incharge' ) ),
						),
						ics_fslots( 'home_steps', 'step', 4, 'steps', $tt, 3 )
					)
				),
				ics_fg(
					'home_faq',
					__( 'FAQ', 'incharge' ),
					array_merge(
						array( ics_f( 'home_faq/label', __( 'Handwritten label', 'incharge' ) ) ),
						ics_ftitle( 'home_faq' ),
						array( ics_f( 'home_faq/lead', __( 'Paragraph', 'incharge' ), 'textarea', array( 'rows' => 2 ) ) ),
						ics_fslots( 'home_faq', 'q', 10, 'questions', $qa, 6 )
					)
				),
				ics_fg(
					'home_get_in_touch',
					__( 'Get in touch', 'incharge' ),
					array_merge(
						array( ics_f( 'home_get_in_touch/eyebrow', __( 'Label', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 50 ) ) ), ics_f( 'home_get_in_touch/script', __( 'Handwritten line', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 50 ) ) ) ),
						ics_ftitle( 'home_get_in_touch' ),
						array( ics_f( 'home_get_in_touch/text', __( 'Paragraph', 'incharge' ), 'textarea', array( 'rows' => 3, 'instructions' => __( 'Phone, email, address, hours and map come from Appearance > Customise > In Charge Services.', 'incharge' ) ) ) )
					)
				),
			),
			'menu_order'            => 0,
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
		)
	);

	/* Inner pages ---------------------------------------------------------- */
	$services = array(
		''                      => __( 'Use the page default', 'incharge' ),
		'Personal Care'         => 'Personal Care',
		'Social Support'        => 'Social Support',
		'Community Access'      => 'Community Access',
		'Cleaning'              => 'Cleaning',
		'Gardening'             => 'Gardening',
		'Maintenance'           => 'Maintenance',
		'Decluttering'          => 'Decluttering',
		'Continence Assessment' => 'Continence Assessment',
		'Not sure yet'          => 'Not sure yet',
	);
	$tri      = array(
		'type'          => 'select',
		'choices'       => array( 'default' => __( 'Page default', 'incharge' ), 'show' => __( 'Show', 'incharge' ), 'hide' => __( 'Hide', 'incharge' ) ),
		'default_value' => 'default',
		'wrapper'       => array( 'width' => 25 ),
	);
	$icons    = array_combine( array( 'heart', 'users', 'user', 'shield', 'clock', 'calendar', 'sparkle', 'leaf', 'tool', 'box', 'home', 'map', 'chat', 'handshake', 'check-circle', 'layers', 'dollar', 'star', 'award' ), array( 'heart', 'users', 'user', 'shield', 'clock', 'calendar', 'sparkle', 'leaf', 'tool', 'box', 'home', 'map', 'chat', 'handshake', 'check-circle', 'layers', 'dollar', 'star', 'award' ) );

	acf_add_local_field_group(
		array(
			'key'      => 'group_ics_page',
			'title'    => __( 'Page sections', 'incharge' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ),
					array( 'param' => 'page_type', 'operator' => '!=', 'value' => 'front_page' ),
				),
			),
			'fields'   => array(
				array(
					'key'     => 'field_ics_page_note',
					'label'   => __( 'How this page is built', 'incharge' ),
					'name'    => '',
					'type'    => 'message',
					'message' => __( 'Pages on the main addresses (About Us, Services, each service, Referrals, Careers, Contact Us) use the In Charge layouts automatically. Every field here is optional: leave it empty to keep the approved design copy.', 'incharge' ),
				),
				ics_ft( 'page/banner', __( 'Banner', 'incharge' ) ),
				ics_fg(
					'page_banner',
					__( 'Banner', 'incharge' ),
					array(
						ics_f( 'page_banner/eyebrow', __( 'Label', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 40 ) ) ),
						ics_f( 'page_banner/title', __( 'Headline (H1)', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 60 ), 'instructions' => __( 'Defaults to the page title.', 'incharge' ) ) ),
						ics_f( 'page_banner/lead', __( 'Paragraph', 'incharge' ), 'textarea', array( 'rows' => 3 ) ),
						ics_fi( 'page_banner/image', __( 'Background photo', 'incharge' ) ),
						ics_f( 'page_banner/show_form', __( 'Enquiry form in the banner', 'incharge' ), 'select', array_merge( $tri, array( 'wrapper' => array( 'width' => 50 ), 'instructions' => __( 'Shown by default on every inner page.', 'incharge' ) ) ) ),
						ics_f( 'page_banner/preselect', __( 'Service pre-selected in the form', 'incharge' ), 'select', array( 'choices' => $services, 'allow_null' => 0, 'wrapper' => array( 'width' => 50 ) ) ),
					)
				),
				ics_ft( 'page/intro', __( 'Intro', 'incharge' ) ),
				ics_f( 'page_intro_show', __( 'Show the intro section', 'incharge' ), 'true_false', array( 'ui' => 1, 'default_value' => 1 ) ),
				ics_fg(
					'page_intro',
					__( 'Intro', 'incharge' ),
					array_merge(
						array( ics_f( 'page_intro/eyebrow', __( 'Label', 'incharge' ) ) ),
						ics_ftitle( 'page_intro' ),
						array(
							ics_f( 'page_intro/text', __( 'Text', 'incharge' ), 'wysiwyg', array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ) ),
							ics_fi( 'page_intro/image', __( 'Main photo', 'incharge' ) ),
							ics_fi( 'page_intro/image_small', __( 'Small round photo (optional)', 'incharge' ) ),
						),
						ics_fslots(
							'page_intro',
							'feature',
							4,
							'features',
							function ( $b ) use ( $icons ) {
								return array( ics_f( $b . '/icon', __( 'Icon', 'incharge' ), 'select', array( 'choices' => $icons, 'wrapper' => array( 'width' => 25 ) ) ), ics_f( $b . '/title', __( 'Title', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 35 ) ) ), ics_f( $b . '/text', __( 'Text', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 40 ) ) ) );
							},
							4
						)
					)
				),
				ics_ft( 'page/steps', __( 'Steps', 'incharge' ) ),
				ics_f( 'page_steps_mode', __( 'Getting started steps', 'incharge' ), 'select', array( 'choices' => array( '' => __( 'Page default', 'incharge' ), 'shared' => __( 'Use the homepage steps', 'incharge' ), 'custom' => __( 'Custom steps (below)', 'incharge' ), 'hide' => __( 'Hide', 'incharge' ) ) ) ),
				ics_fg(
					'page_steps',
					__( 'Custom steps', 'incharge' ),
					array_merge(
						array( ics_f( 'page_steps/eyebrow', __( 'Label', 'incharge' ) ) ),
						ics_ftitle( 'page_steps' ),
						array(
							ics_f( 'page_steps/lead', __( 'Paragraph', 'incharge' ), 'textarea', array( 'rows' => 2 ) ),
							ics_f( 'page_steps/button_label', __( 'Button label', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 50 ) ) ),
							ics_f( 'page_steps/button_url', __( 'Button link', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 50 ) ) ),
						),
						ics_fslots( 'page_steps', 'step', 4, 'steps', $tt, 3 )
					),
					array( 'conditional_logic' => array( array( array( 'field' => 'field_ics_page_steps_mode', 'operator' => '==', 'value' => 'custom' ) ) ) )
				),
				ics_ft( 'page/faq', __( 'FAQ', 'incharge' ) ),
				ics_f( 'page_faq_mode', __( 'FAQ section', 'incharge' ), 'select', array( 'choices' => array( '' => __( 'Page default', 'incharge' ), 'shared' => __( 'Use the homepage FAQ', 'incharge' ), 'custom' => __( 'Custom questions (below)', 'incharge' ), 'hide' => __( 'Hide', 'incharge' ) ) ) ),
				ics_fg(
					'page_faq',
					__( 'Custom FAQ', 'incharge' ),
					array_merge(
						array( ics_f( 'page_faq/label', __( 'Handwritten label', 'incharge' ) ) ),
						ics_ftitle( 'page_faq' ),
						array( ics_f( 'page_faq/lead', __( 'Paragraph', 'incharge' ), 'textarea', array( 'rows' => 2 ) ) ),
						ics_fslots( 'page_faq', 'q', 10, 'questions', $qa, 6 )
					),
					array( 'conditional_logic' => array( array( array( 'field' => 'field_ics_page_faq_mode', 'operator' => '==', 'value' => 'custom' ) ) ) )
				),
				ics_ft( 'page/options', __( 'More sections', 'incharge' ) ),
				ics_fg(
					'page_options',
					__( 'More sections', 'incharge' ),
					array(
						ics_f( 'page_options/show_plan_band', __( 'NDIS plan band', 'incharge' ), 'select', $tri ),
						ics_f( 'page_options/show_related', __( 'Related services', 'incharge' ), 'select', $tri ),
						ics_f( 'page_options/show_extras', __( 'Built-in extra sections', 'incharge' ), 'select', $tri ),
						ics_f( 'page_options/show_get_in_touch', __( 'Get in touch', 'incharge' ), 'select', $tri ),
					)
				),
				ics_f(
					'page_service_key',
					__( 'Service content to use', 'incharge' ),
					'select',
					array(
						'choices'      => array( '' => __( 'Automatic (from the page address)', 'incharge' ), 'personal-care' => 'Personal Care', 'social-support' => 'Social Support', 'community-access' => 'Community Access', 'cleaning' => 'Cleaning', 'gardening' => 'Gardening', 'maintenance' => 'Maintenance', 'decluttering' => 'Decluttering', 'continence-assessment' => 'Continence Assessment' ),
						'instructions' => __( 'Only used with the "Service page" template.', 'incharge' ),
					)
				),
			),
			'menu_order' => 0,
		)
	);

	/* About ---------------------------------------------------------------- */
	$about_id = ics_page_id_for_layout( 'about' );
	$about_loc = array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/template-about.php' ) ) );
	if ( $about_id ) {
		$about_loc[] = array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $about_id ) );
	}
	acf_add_local_field_group(
		array(
			'key'      => 'group_ics_about',
			'title'    => __( 'About Us sections', 'incharge' ),
			'position' => 'normal',
			'location' => $about_loc,
			'fields'   => array(
				ics_ft( 'about/intro', __( 'Welcome', 'incharge' ) ),
				ics_fg( 'about_intro', __( 'Welcome', 'incharge' ), array_merge( array( ics_f( 'about_intro/label', __( 'Handwritten label', 'incharge' ) ) ), ics_ftitle( 'about_intro' ), array( ics_f( 'about_intro/text', __( 'Text', 'incharge' ), 'textarea', array( 'rows' => 4 ) ), ics_fi( 'about_intro/image', __( 'Photo', 'incharge' ) ) ) ) ),
				ics_ft( 'about/mission', __( 'Mission & vision', 'incharge' ) ),
				ics_fg( 'about_mission', __( 'Mission & vision', 'incharge' ), array_merge( array( ics_f( 'about_mission/eyebrow', __( 'Label', 'incharge' ) ) ), ics_ftitle( 'about_mission' ), array( ics_f( 'about_mission/mission', __( 'Mission', 'incharge' ), 'textarea', array( 'rows' => 3 ) ), ics_f( 'about_mission/vision', __( 'Vision', 'incharge' ), 'textarea', array( 'rows' => 3 ) ), ics_fi( 'about_mission/image', __( 'Photo', 'incharge' ) ) ) ) ),
				ics_ft( 'about/values', __( 'Values', 'incharge' ) ),
				ics_fg( 'about_values', __( 'Values', 'incharge' ), array_merge( array( ics_f( 'about_values/label', __( 'Handwritten label', 'incharge' ) ) ), ics_ftitle( 'about_values' ), ics_fslots( 'about_values', 'value', 6, 'values', $tt, 5 ) ) ),
				ics_ft( 'about/team', __( 'Team', 'incharge' ) ),
				ics_fg(
					'about_team',
					__( 'Meet the team', 'incharge' ),
					array_merge(
						array( ics_f( 'about_team/eyebrow', __( 'Label', 'incharge' ) ) ),
						ics_ftitle( 'about_team' ),
						array( ics_f( 'about_team/lead', __( 'Paragraph', 'incharge' ) ) ),
						ics_fslots(
							'about_team',
							'member',
							12,
							'members',
							function ( $b ) {
								return array( ics_f( $b . '/name', __( 'Name', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 33 ) ) ), ics_f( $b . '/role', __( 'Role', 'incharge' ), 'text', array( 'wrapper' => array( 'width' => 33 ) ) ), ics_fi( $b . '/photo', __( 'Photo (at least 400 × 400 px)', 'incharge' ) ) );
							},
							7
						)
					)
				),
			),
		)
	);
}
add_action( 'acf/init', 'ics_register_fields' );

/**
 * First page whose address maps to a layout.
 *
 * @param string $layout Layout key.
 * @return int
 */
function ics_page_id_for_layout( $layout ) {
	foreach ( ics_slug_layouts() as $slug => $l ) {
		if ( $l === $layout ) {
			$page = get_page_by_path( $slug );
			if ( $page ) {
				return (int) $page->ID;
			}
		}
	}
	return 0;
}
