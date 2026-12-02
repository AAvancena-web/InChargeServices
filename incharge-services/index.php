<?php
/**
 * Blog index, archives and search results.
 *
 * @package incharge
 */

get_header();

$news_id   = (int) get_option( 'page_for_posts' );
$news_url  = $news_id ? get_permalink( $news_id ) : home_url( '/' );
$news_name = $news_id ? wp_strip_all_tags( get_the_title( $news_id ) ) : __( 'Latest News', 'incharge' );
$banner    = array(
	'post_id' => $news_id,
	'title'   => $news_name,
	'lead'    => __( 'News, stories and helpful updates from the In Charge Services team.', 'incharge' ),
);
if ( is_search() ) {
	/* translators: %s search query */
	$banner['title']   = sprintf( __( 'Results for "%s"', 'incharge' ), get_search_query() );
	$banner['lead']    = '';
	$banner['crumbs']  = array( array( $news_url, $news_name ) );
	$banner['current'] = __( 'Search', 'incharge' );
} elseif ( is_archive() ) {
	$banner['title']   = wp_strip_all_tags( get_the_archive_title() );
	$banner['lead']    = get_the_archive_description();
	$banner['crumbs']  = array( array( $news_url, $news_name ) );
	$banner['current'] = $banner['title'];
} elseif ( $news_id && has_excerpt( $news_id ) ) {
	$banner['lead'] = get_the_excerpt( $news_id );
}

get_template_part( 'template-parts/h3/page-banner', null, $banner );
?>
<section class="section section--content news-list" aria-labelledby="news-title">
	<div class="container">
		<header class="section-head" data-reveal>
			<span class="eyebrow"><span class="eyebrow__mark" aria-hidden="true"></span><?php esc_html_e( 'From our community', 'incharge' ); ?></span>
			<h2 id="news-title" class="section-title"><?php esc_html_e( 'Stories, News &', 'incharge' ); ?> <span class="hl"><?php esc_html_e( 'Helpful Updates.', 'incharge' ); ?></span></h2>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				$i = 0;
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/post-card', null, array( 'i' => $i++ ) );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => ics_icon( 'arrow', 'flip' ) . '<span class="screen-reader-text">Previous</span>',
					'next_text' => '<span class="screen-reader-text">Next</span>' . ics_icon( 'arrow' ),
				)
			);
			?>
		<?php else : ?>
			<div class="empty-state">
				<h2>Nothing found</h2>
				<p>Try a different search or get in touch and we'll point you in the right direction.</p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
