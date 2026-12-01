<?php
/**
 * Blog index, archives and search results.
 *
 * @package incharge
 */

get_header();

if ( is_home() && get_option( 'page_for_posts' ) ) {
	$title = get_the_title( get_option( 'page_for_posts' ) );
	$lead  = 'News, stories and helpful updates from the In Charge Services team.';
} elseif ( is_search() ) {
	/* translators: %s search query */
	$title = sprintf( __( 'Results for "%s"', 'incharge' ), get_search_query() );
	$lead  = '';
} elseif ( is_archive() ) {
	$title = get_the_archive_title();
	$lead  = get_the_archive_description();
} else {
	$title = __( 'Latest News', 'incharge' );
	$lead  = '';
}

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'title' => $title,
		'lead'  => $lead,
	)
);
?>
<div class="section section--content">
	<div class="container">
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
</div>
<?php
get_footer();
