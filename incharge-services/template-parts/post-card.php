<?php
/**
 * Post card. The whole card is a single link.
 *
 * @package incharge
 */

$i = isset( $args['i'] ) ? (int) $args['i'] : 0;
?>
<a class="post-card" href="<?php the_permalink(); ?>" data-reveal style="--d:<?php echo esc_attr( ( $i % 3 ) * 0.08 ); ?>s">
	<span class="post-card__media">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'ics-card', array( 'loading' => 'lazy' ) );
		} else {
			echo '<img src="' . esc_url( ics_img( '2024/01/Untitled-design-70-1024x922.png' ) ) . '" alt="" loading="lazy" width="1024" height="922">';
		}
		?>
	</span>
	<span class="post-card__body">
		<span class="post-card__date"><?php ics_the_icon( 'calendar' ); ?><?php echo esc_html( get_the_date() ); ?></span>
		<span class="post-card__title"><?php the_title(); ?></span>
		<span class="post-card__excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></span>
		<span class="service-card__more">Read article<?php ics_the_icon( 'arrow' ); ?></span>
	</span>
</a>
