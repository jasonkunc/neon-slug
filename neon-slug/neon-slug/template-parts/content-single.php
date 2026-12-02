<?php
/**
 * Full post / page content.
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
	<header class="entry-header">
		<h1 class="entry-title"><?php the_title(); ?></h1>
		<?php if ( 'post' === get_post_type() ) : ?>
			<div class="entry-meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<span><?php the_author_posts_link(); ?></span>
			</div>
		<?php endif; ?>
	</header>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="post-thumbnail"><?php the_post_thumbnail( 'large' ); ?></div>
	<?php endif; ?>
	<div class="entry-content">
		<?php
		the_content();
		wp_link_pages( array(
			'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'neon-slug' ) . '">',
			'after'  => '</nav>',
		) );
		?>
	</div>
	<?php if ( 'post' === get_post_type() && ( has_category() || has_tag() ) ) : ?>
		<footer class="entry-footer">
			<?php if ( has_category() ) : ?><p><?php esc_html_e( 'Categories:', 'neon-slug' ); ?> <?php the_category( ', ' ); ?></p><?php endif; ?>
			<?php if ( has_tag() ) : ?><p><?php the_tags( esc_html__( 'Tags: ', 'neon-slug' ), ', ' ); ?></p><?php endif; ?>
		</footer>
	<?php endif; ?>
</article>
