<?php
/**
 * Search Functions
 *
 * Custom search handling optimized for documentation content.
 *
 * @package Handbook
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Modifies the search query to prioritize documentation content.
 *
 * @param WP_Query $query The WP_Query instance.
 */
function handbook_modify_search_query( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
		$query->set( 'post_type', array( 'page', 'post' ) );
		$query->set( 'posts_per_page', 20 );
		$query->set( 'orderby', 'relevance' );
	}
}
add_action( 'pre_get_posts', 'handbook_modify_search_query' );

/**
 * Handles AJAX search requests for the documentation search overlay.
 */
function handbook_ajax_search() {
	check_ajax_referer( 'handbook_search_nonce', 'nonce' );

	$search_query = isset( $_POST['query'] ) ? sanitize_text_field( wp_unslash( $_POST['query'] ) ) : '';

	if ( empty( $search_query ) || strlen( $search_query ) < 2 ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Query too short.', 'handbook' ) ) );
	}

	$args = array(
		's'              => $search_query,
		'post_type'      => array( 'page', 'post' ),
		'post_status'    => 'publish',
		'posts_per_page' => 10,
		'no_found_rows'  => true,
	);

	$search_results = new WP_Query( $args );
	$results        = array();

	if ( $search_results->have_posts() ) {
		while ( $search_results->have_posts() ) {
			$search_results->the_post();
			$results[] = array(
				'id'      => get_the_ID(),
				'title'   => esc_html( get_the_title() ),
				'excerpt' => esc_html( wp_trim_words( get_the_excerpt(), 15, '...' ) ),
				'url'     => esc_url( get_permalink() ),
				'type'    => esc_html( get_post_type() ),
			);
		}
		wp_reset_postdata();
	}

	wp_send_json_success( array( 'results' => $results ) );
}
add_action( 'wp_ajax_handbook_search', 'handbook_ajax_search' );
add_action( 'wp_ajax_nopriv_handbook_search', 'handbook_ajax_search' );

/**
 * Highlights search terms in content.
 *
 * @param string $text Content to search within.
 * @param string $search Search term.
 * @return string Content with highlighted search terms.
 */
function handbook_highlight_search_terms( $text, $search ) {
	if ( empty( $search ) ) {
		return $text;
	}

	$search   = preg_quote( $search, '/' );
	$replaced = preg_replace(
		'/(' . $search . ')/i',
		'<mark class="search-highlight">$1</mark>',
		esc_html( $text )
	);

	return $replaced ? $replaced : esc_html( $text );
}
