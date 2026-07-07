<?php
/**
 * Asset Enqueue
 *
 * Handles loading of stylesheets and scripts.
 *
 * @package Handbook
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueues scripts and styles.
 */
function handbook_enqueue_assets() {
	$ver = HANDBOOK_VERSION;

	// Main theme stylesheet.
	wp_enqueue_style(
		'handbook-style',
		HANDBOOK_URI . '/assets/css/style.css',
		array(),
		$ver
	);

	// Documentation-specific styles.
	wp_enqueue_style(
		'handbook-docs',
		HANDBOOK_URI . '/assets/css/docs.css',
		array( 'handbook-style' ),
		$ver
	);

	// Print stylesheet.
	wp_enqueue_style(
		'handbook-print',
		HANDBOOK_URI . '/assets/css/print.css',
		array( 'handbook-style' ),
		$ver,
		'print'
	);

	// Navigation JavaScript.
	wp_enqueue_script(
		'handbook-navigation',
		HANDBOOK_URI . '/assets/js/navigation.js',
		array(),
		$ver,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Collapsible navigation.
	wp_enqueue_script(
		'handbook-collapsible-nav',
		HANDBOOK_URI . '/assets/js/collapsible-nav.js',
		array(),
		$ver,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Table of contents script (only on singular pages).
	if ( is_singular() ) {
		wp_enqueue_script(
			'handbook-toc',
			HANDBOOK_URI . '/assets/js/toc.js',
			array(),
			$ver,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	// Search script.
	wp_enqueue_script(
		'handbook-search',
		HANDBOOK_URI . '/assets/js/search.js',
		array(),
		$ver,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Localize script data for search.
	wp_localize_script(
		'handbook-search',
		'handbookSearch',
		array(
			'ajaxUrl' => esc_url( admin_url( 'admin-ajax.php' ) ),
			'nonce'   => wp_create_nonce( 'handbook_search_nonce' ),
			'strings' => array(
				'search_placeholder' => esc_html__( 'Search documentation...', 'handbook' ),
				'no_results'         => esc_html__( 'No results found.', 'handbook' ),
				'searching'          => esc_html__( 'Searching...', 'handbook' ),
				'results_found'      => esc_html__( 'Results found', 'handbook' ),
			),
		)
	);

	// Comment reply script.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'handbook_enqueue_assets' );

/**
 * Enqueues editor-specific styles.
 */
function handbook_enqueue_editor_styles() {
	wp_enqueue_style(
		'handbook-editor',
		HANDBOOK_URI . '/assets/css/editor.css',
		array(),
		HANDBOOK_VERSION
	);
}
add_action( 'enqueue_block_editor_assets', 'handbook_enqueue_editor_styles' );

/**
 * Preloads fonts for performance.
 */
function handbook_preload_fonts() {
	$fonts = array(
		array(
			'href' => HANDBOOK_URI . '/assets/fonts/inter-variable.woff2',
			'type' => 'font/woff2',
		),
		array(
			'href' => HANDBOOK_URI . '/assets/fonts/source-serif-4-variable.woff2',
			'type' => 'font/woff2',
		),
		array(
			'href' => HANDBOOK_URI . '/assets/fonts/jetbrains-mono-variable.woff2',
			'type' => 'font/woff2',
		),
	);

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="%s" crossorigin="anonymous">' . "\n",
			esc_url( $font['href'] ),
			esc_attr( $font['type'] )
		);
	}
}
add_action( 'wp_head', 'handbook_preload_fonts', 1 );
