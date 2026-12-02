<?php
/**
 * Search results.
 */
get_header();
if ( have_posts() ) : ?>
	<header class="page-header">
		<h1>
			<?php
			/* translators: %s: search query */
			printf( esc_html__( 'Search: %s', 'neon-slug' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
			?>
		</h1>
	</header>
	<div class="post-grid">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content', 'card' );
		endwhile;
		?>
	</div>
	<?php the_posts_pagination( array( 'class' => 'pagination', 'screen_reader_text' => __( 'Results navigation', 'neon-slug' ) ) );
else :
	get_template_part( 'template-parts/content', 'none' );
endif;
get_footer();
