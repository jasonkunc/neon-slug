<?php
/**
 * Post card used in lists.
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card ' . neonslug_card_class() ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'neon-slug-card', array( 'alt' => '' ) ); ?>
		</a>
	<?php endif; ?>
	<header class="entry-header">
		<h2 class="entry-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
	</header>
	<div class="entry-meta">
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		<span><?php the_author(); ?></span>
	</div>
	<div class="entry-summary"><?php the_excerpt(); ?></div>
	<a class="button" href="<?php the_permalink(); ?>">
		<?php esc_html_e( 'Read', 'neon-slug' ); ?><span class="screen-reader-text"> <?php the_title(); ?></span>
	</a>
</article>
