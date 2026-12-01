<?php
/**
 * Search form.
 *
 * @package incharge
 */

$uid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>"><?php esc_html_e( 'Search for:', 'incharge' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $uid ); ?>" class="search-form__input" placeholder="<?php esc_attr_e( 'Search the site', 'incharge' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
	<button type="submit" class="btn btn--dark"><?php ics_the_icon( 'search' ); ?><span><?php esc_html_e( 'Search', 'incharge' ); ?></span></button>
</form>
