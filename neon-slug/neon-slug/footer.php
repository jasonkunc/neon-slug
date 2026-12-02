<?php
/**
 * Site footer.
 */
?>
	</div><!-- .wrap -->
</main>

<footer class="site-footer">
	<div class="wrap">
		<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
			<div class="footer-widgets"><?php dynamic_sidebar( 'footer-1' ); ?></div>
		<?php endif; ?>
		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Footer', 'neon-slug' ); ?>">
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-menu', 'depth' => 1 ) ); ?>
			</nav>
		<?php endif; ?>
		<p class="site-info">
			&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
			<a href="<?php echo esc_url( __( 'https://wordpress.org/', 'neon-slug' ) ); ?>"><?php esc_html_e( 'Powered by WordPress', 'neon-slug' ); ?></a>
		</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
