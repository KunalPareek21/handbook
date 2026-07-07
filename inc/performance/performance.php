<?php
/**
 * Performance Optimizations
 *
 * @package Handbook
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Removes unnecessary WordPress head output.
 */
function handbook_clean_wp_head() {
	// Remove RSD link.
	remove_action( 'wp_head', 'rsd_link' );

	// Remove Windows Live Writer manifest link.
	remove_action( 'wp_head', 'wlwmanifest_link' );

	// Remove WordPress generator meta tag.
	remove_action( 'wp_head', 'wp_generator' );

	// Remove shortlink.
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );

	// Remove adjacent posts link.
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );

	// Remove REST API link (still accessible).
	remove_action( 'wp_head', 'rest_output_link_wp_head' );

	// Remove oEmbed discovery links.
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
}
add_action( 'init', 'handbook_clean_wp_head' );

/**
 * Dequeues Gutenberg block library CSS on the front-end when not needed.
 *
 * Note: This is conservative - only remove if you are sure blocks are not used
 * on non-block pages. Kept here for reference/documentation.
 */
// add_action( 'wp_enqueue_scripts', 'handbook_dequeue_block_library', 100 );
// function handbook_dequeue_block_library() {
// 	if ( ! is_singular() || ! has_blocks() ) {
// 		wp_dequeue_style( 'wp-block-library' );
// 	}
// }

/**
 * Adds defer/async to script tags.
 *
 * @param string $tag    HTML script tag.
 * @param string $handle Script handle.
 * @return string Modified script tag.
 */
function handbook_add_script_attributes( $tag, $handle ) {
	$deferred_scripts = array(
		'handbook-navigation',
		'handbook-toc',
		'handbook-search',
		'handbook-collapsible-nav',
	);

	if ( in_array( $handle, $deferred_scripts, true ) ) {
		// WordPress 6.3+ handles strategy natively; this is a fallback.
		if ( false === strpos( $tag, 'defer' ) ) {
			return str_replace( ' src', ' defer src', $tag );
		}
	}

	return $tag;
}
add_filter( 'script_loader_tag', 'handbook_add_script_attributes', 10, 2 );

/**
 * Adds resource hints to browsers for faster page loading.
 *
 * @param array  $urls          Prefetch URLs.
 * @param string $relation_type Relation type.
 * @return array Modified URLs.
 */
function handbook_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		// No external font CDN - fonts are self-hosted.
		// Add any third-party preconnects here.
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'handbook_resource_hints', 10, 2 );

/**
 * Sets default image compression quality.
 *
 * @param int $quality Image quality.
 * @return int Modified quality.
 */
function handbook_jpeg_quality( $quality ) {
	return 85;
}
add_filter( 'jpeg_quality', 'handbook_jpeg_quality' );

/**
 * Removes emoji scripts and styles.
 */
function handbook_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'tiny_mce_plugins', 'handbook_disable_emojis_tinymce' );
	add_filter( 'wp_resource_hints', 'handbook_disable_emojis_remove_dns_prefetch', 10, 2 );
}
add_action( 'init', 'handbook_disable_emojis' );

/**
 * Removes emoji from TinyMCE.
 *
 * @param array $plugins TinyMCE plugins.
 * @return array Modified plugins.
 */
function handbook_disable_emojis_tinymce( $plugins ) {
	return is_array( $plugins ) ? array_diff( $plugins, array( 'wpemoji' ) ) : array();
}

/**
 * Removes emoji DNS prefetch.
 *
 * @param array  $urls          Resource URLs.
 * @param string $relation_type Relation type.
 * @return array Modified URLs.
 */
function handbook_disable_emojis_remove_dns_prefetch( $urls, $relation_type ) {
	if ( 'dns-prefetch' === $relation_type ) {
		$urls = array_diff( $urls, array( apply_filters( 'emoji_svg_url', 'https://s.w.org/images/core/emoji/2/svg/' ) ) );
	}
	return $urls;
}
