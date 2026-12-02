<?php
/**
 * Neon Slug theme functions.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NEONSLUG_VERSION', '1.0.1' );

function neonslug_setup() {
	load_theme_textdomain( 'neon-slug', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_image_size( 'neon-slug-card', 800, 450, true );
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'neon-slug' ),
		'footer'  => __( 'Footer Menu', 'neon-slug' ),
	) );
}
add_action( 'after_setup_theme', 'neonslug_setup' );

function neonslug_content_width() {
	$GLOBALS['content_width'] = 1000;
}
add_action( 'after_setup_theme', 'neonslug_content_width', 0 );

function neonslug_scripts() {
	wp_enqueue_style( 'neon-slug-style', get_stylesheet_uri(), array(), NEONSLUG_VERSION );
	wp_enqueue_script( 'neon-slug-nav', get_template_directory_uri() . '/js/nav.js', array(), NEONSLUG_VERSION, true );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'neonslug_scripts' );

/* Mark the page as JS-capable so the mobile menu degrades gracefully. */
function neonslug_js_class() {
	echo "<script>document.documentElement.className+=' js';</script>\n";
}
add_action( 'wp_head', 'neonslug_js_class', 1 );

function neonslug_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Footer Widgets', 'neon-slug' ),
		'id'            => 'footer-1',
		'description'   => __( 'Widgets shown above the footer credits.', 'neon-slug' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'neonslug_widgets_init' );

/* Rotating card colour class (1-5), used on the post grid. */
function neonslug_card_class() {
	global $wp_query;
	return 'card--' . ( ( (int) $wp_query->current_post % 5 ) + 1 );
}

function neonslug_excerpt_length() {
	return 28;
}
add_filter( 'excerpt_length', 'neonslug_excerpt_length' );

function neonslug_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'neonslug_excerpt_more' );

function neonslug_pagination_args( $args ) {
	$args['prev_text'] = __( 'Previous', 'neon-slug' );
	$args['next_text'] = __( 'Next', 'neon-slug' );
	return $args;
}
add_filter( 'the_posts_pagination_args', 'neonslug_pagination_args' );
