<?php
/**
 * Page template. Elementor-built pages render full width with their own design;
 * regular pages get the branded banner and refined content typography.
 *
 * @package incharge
 */

get_header();

while ( have_posts() ) :
	the_post();

	if ( ics_is_elementor_page() ) :
		?>
		<div class="builder-content">
			<?php the_content(); ?>
		</div>
		<?php
	else :
		get_template_part( 'template-parts/page-hero', null, array( 'lead' => has_excerpt() ? get_the_excerpt() : '' ) );
		?>
		<div class="section section--content">
			<div class="container">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="entry__media"><?php the_post_thumbnail( 'large' ); ?></figure>
					<?php endif; ?>
					<div class="prose">
						<?php
						the_content();
						wp_link_pages(
							array(
								'before' => '<nav class="page-links">',
								'after'  => '</nav>',
							)
						);
						?>
					</div>
				</article>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</div>
		<?php
	endif;
endwhile;

get_footer();
