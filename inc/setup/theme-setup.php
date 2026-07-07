<?php
/**
 * Theme Setup
 *
 * Core theme setup: supports, image sizes, menus, widgets.
 *
 * @package Handbook
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function handbook_setup() {

	// Make theme available for translation.
	load_theme_textdomain( 'handbook', HANDBOOK_DIR . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails.
	add_theme_support( 'post-thumbnails' );

	// Enable support for custom logo.
	add_theme_support(
		'custom-logo',
		array(
			'height'               => 60,
			'width'                => 200,
			'flex-height'          => true,
			'flex-width'           => true,
			'header-text'          => array( 'site-title', 'site-description' ),
			'unlink-homepage-logo' => false,
		)
	);

	// Register navigation menus.
	register_nav_menus(
		array(
			'primary'          => esc_html__( 'Primary Navigation', 'handbook' ),
			'handbook-sidebar' => esc_html__( 'Handbook Sidebar', 'handbook' ),
			'footer'           => esc_html__( 'Footer Navigation', 'handbook' ),
			'social'           => esc_html__( 'Social Links', 'handbook' ),
		)
	);

	// Switch default core markup for various elements to output valid HTML5.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Add support for editor styles.
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	// Add support for responsive embedded content.
	add_theme_support( 'responsive-embeds' );

	// Add support for wide alignment.
	add_theme_support( 'align-wide' );

	// Add support for block templates (FSE).
	add_theme_support( 'block-templates' );

	// Add support for appearance tools in theme.json.
	add_theme_support( 'appearance-tools' );

	// Add support for link color.
	add_theme_support( 'link-color' );

	// Add support for border in blocks.
	add_theme_support( 'border' );

	// Add support for shadow preset in blocks.
	add_theme_support( 'shadow' );

	// Register custom image sizes.
	add_image_size( 'handbook-featured', 1280, 600, true );
	add_image_size( 'handbook-thumbnail', 400, 250, true );
	add_image_size( 'handbook-avatar', 80, 80, true );
}
add_action( 'after_setup_theme', 'handbook_setup' );

/**
 * Add custom body classes.
 *
 * @param array $classes Existing body classes.
 * @return array Modified body classes.
 */
function handbook_body_classes( $classes ) {
	// Add a class for RTL support.
	if ( is_rtl() ) {
		$classes[] = 'rtl';
	}

	// Add class for single page/post.
	if ( is_singular() ) {
		$classes[] = 'is-singular';
	}

	// Add class if post has featured image.
	if ( is_singular() && has_post_thumbnail() ) {
		$classes[] = 'has-featured-image';
	}

	// Add class for handbook template.
	if ( is_page_template( 'templates/page-handbook.html' ) ) {
		$classes[] = 'template-handbook';
	}

	// Add class for policy template.
	if ( is_page_template( 'templates/page-policy.html' ) ) {
		$classes[] = 'template-policy';
	}

	return $classes;
}
add_filter( 'body_class', 'handbook_body_classes' );

/**
 * Filters the excerpt length.
 *
 * @param int $length Default excerpt length.
 * @return int Modified excerpt length.
 */
function handbook_excerpt_length( $length ) {
	return 30;
}
add_filter( 'excerpt_length', 'handbook_excerpt_length', 999 );

/**
 * Replaces "[...]" in excerpt with a proper read more link.
 *
 * @param string $more Default "more" string.
 * @return string Modified "more" string.
 */
function handbook_excerpt_more( $more ) {
	if ( ! is_admin() ) {
		return '&hellip;';
	}
	return $more;
}
add_filter( 'excerpt_more', 'handbook_excerpt_more' );

/**
 * Adds reading time to post meta.
 *
 * @param int $post_id Post ID.
 * @return string Reading time string.
 */
function handbook_reading_time( $post_id = 0 ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	$content    = get_post_field( 'post_content', $post_id );
	$word_count = str_word_count( wp_strip_all_tags( $content ) );
	$minutes    = (int) ceil( $word_count / 200 );

	if ( $minutes < 1 ) {
		$minutes = 1;
	}

	return sprintf(
		/* translators: %d: reading time in minutes */
		esc_html( _n( '%d min read', '%d min read', $minutes, 'handbook' ) ),
		absint( $minutes )
	);
}
