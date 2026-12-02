<?php
/**
 * Search form.
 */
$uid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $uid ); ?>">
		<?php esc_html_e( 'Search', 'neon-slug' ); ?>
		<input type="search" id="<?php echo esc_attr( $uid ); ?>" class="search-field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
	</label>
	<input type="submit" class="search-submit" value="<?php esc_attr_e( 'Search', 'neon-slug' ); ?>">
</form>
