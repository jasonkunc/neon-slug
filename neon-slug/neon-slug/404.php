<?php
/**
 * 404 page.
 */
get_header(); ?>
<section class="no-results">
	<h1><?php esc_html_e( 'Page not found', 'neon-slug' ); ?></h1>
	<p><?php esc_html_e( 'That page does not exist or has moved. Search for it, or go back home.', 'neon-slug' ); ?></p>
	<?php get_search_form(); ?>
	<p><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'neon-slug' ); ?></a></p>
</section>
<?php get_footer();
