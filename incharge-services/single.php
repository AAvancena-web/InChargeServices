<?php
/**
 * Single post.
 *
 * @package incharge
 */

get_header();

while ( have_posts() ) :
	the_post();

	if ( ics_is_elementor_page() ) :
		echo '<div class="builder-content">';
		the_content();
		echo '</div>';
		continue;
	endif;

	$cats = get_the_category_list( ', ' );
	$meta = '<span>' . ics_icon( 'calendar' ) . esc_html( get_the_date() ) . '</span>';
	if ( $cats ) {
		$meta .= '<span>' . ics_icon( 'layers' ) . $cats . '</span>';
	}
	$meta .= '<span>' . ics_icon( 'clock' ) . esc_html( max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) ) ) . ' min read</span>';

	$news_id = (int) get_option( 'page_for_posts' );
	$crumbs  = $news_id ? array( array( get_permalink( $news_id ), wp_strip_all_tags( get_the_title( $news_id ) ) ) ) : array();
	$banner  = array(
		'post_id'   => $news_id,
		'eyebrow'   => __( 'Latest news', 'incharge' ),
		'title'     => wp_strip_all_tags( get_the_title() ),
		'lead'      => has_excerpt() ? get_the_excerpt() : '',
		'crumbs'    => $crumbs,
		'meta_html' => $meta,
	);
	if ( has_post_thumbnail() ) {
		$banner['image'] = get_the_post_thumbnail_url( null, 'full' );
	}
	get_template_part( 'template-parts/h3/page-banner', null, $banner );
	?>
	<div class="section section--content">
		<div class="container">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry__media"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>
				<div class="prose">
					<?php the_content(); ?>
				</div>
				<?php
				$tags = get_the_tag_list( '<div class="entry__tags">', '', '</div>' );
				if ( $tags ) {
					echo wp_kses_post( $tags );
				}
				?>
				<nav class="post-nav" aria-label="<?php esc_attr_e( 'More articles', 'incharge' ); ?>">
					<?php
					$prev = get_previous_post();
					$next = get_next_post();
					if ( $prev ) {
						printf( '<a class="post-nav__link post-nav__link--prev" href="%s"><span class="post-nav__label">Previous article</span><span class="post-nav__title">%s</span></a>', esc_url( get_permalink( $prev ) ), esc_html( get_the_title( $prev ) ) );
					}
					if ( $next ) {
						printf( '<a class="post-nav__link post-nav__link--next" href="%s"><span class="post-nav__label">Next article</span><span class="post-nav__title">%s</span></a>', esc_url( get_permalink( $next ) ), esc_html( get_the_title( $next ) ) );
					}
					?>
				</nav>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
