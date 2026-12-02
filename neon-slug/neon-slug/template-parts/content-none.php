<?php
/**
 * Nothing found.
 */
?>
<section class="no-results">
	<h1><?php esc_html_e( 'Nothing here yet', 'neon-slug' ); ?></h1>
	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'No results matched that search. Try different words.', 'neon-slug' ); ?></p>
	<?php else : ?>
		<p><?php esc_html_e( 'There are no posts to show. Try searching instead.', 'neon-slug' ); ?></p>
	<?php endif; ?>
	<?php get_search_form(); ?>
</section>
