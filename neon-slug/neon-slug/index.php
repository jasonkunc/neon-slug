<?php
/**
 * Main template: blog / front page grid.
 */
get_header();

if ( have_posts() ) :
	if ( is_home() && ! is_front_page() ) : ?>
		<header class="page-header"><h1><?php single_post_title(); ?></h1></header>
	<?php endif; ?>
	<div class="post-grid">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content', 'card' );
		endwhile;
		?>
	</div>
	<?php
	the_posts_pagination( array( 'class' => 'pagination', 'screen_reader_text' => __( 'Posts navigation', 'neon-slug' ) ) );
else :
	get_template_part( 'template-parts/content', 'none' );
endif;

get_footer();
