<?php
/**
 * Single post.
 */
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/content', 'single' );
	the_post_navigation( array(
		'prev_text' => __( 'Previous: %title', 'neon-slug' ),
		'next_text' => __( 'Next: %title', 'neon-slug' ),
	) );
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
endwhile;
get_footer();
