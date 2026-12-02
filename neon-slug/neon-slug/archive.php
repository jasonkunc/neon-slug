<?php
/**
 * Archives (category, tag, author, date).
 */
get_header();
if ( have_posts() ) : ?>
	<header class="page-header">
		<?php the_archive_title( '<h1>', '</h1>' ); ?>
		<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
	</header>
	<div class="post-grid">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content', 'card' );
		endwhile;
		?>
	</div>
	<?php the_posts_pagination( array( 'class' => 'pagination', 'screen_reader_text' => __( 'Posts navigation', 'neon-slug' ) ) );
else :
	get_template_part( 'template-parts/content', 'none' );
endif;
get_footer();
