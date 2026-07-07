<?php
/**
 * Structured Data / Schema Markup
 *
 * Outputs JSON-LD structured data for documentation content.
 *
 * @package Handbook
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Outputs JSON-LD structured data in the document head.
 */
function handbook_output_structured_data() {
	$schema = array();

	if ( is_front_page() ) {
		$schema = handbook_get_website_schema();
	} elseif ( is_singular() ) {
		$schema = handbook_get_article_schema();
	} elseif ( is_search() ) {
		$schema = handbook_get_search_schema();
	}

	if ( empty( $schema ) ) {
		return;
	}

	echo '<script type="application/ld+json">' . "\n";
	echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo "\n" . '</script>' . "\n";
}
add_action( 'wp_head', 'handbook_output_structured_data' );

/**
 * Builds WebSite schema for the homepage.
 *
 * @return array Schema data.
 */
function handbook_get_website_schema() {
	$site_name = get_bloginfo( 'name' );
	$site_url  = home_url( '/' );

	$schema = array(
		'@context' => 'https://schema.org',
		'@type'    => 'WebSite',
		'@id'      => esc_url( $site_url ) . '#website',
		'url'      => esc_url( $site_url ),
		'name'     => esc_html( $site_name ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => esc_url( $site_url ) . '?s={search_term_string}',
			),
			'query-input' => 'required name=search_term_string',
		),
	);

	// Add Organization if site description present.
	$description = get_bloginfo( 'description' );
	if ( $description ) {
		$schema['description'] = esc_html( $description );
	}

	return $schema;
}

/**
 * Builds Article schema for singular pages/posts.
 *
 * @return array Schema data.
 */
function handbook_get_article_schema() {
	$post          = get_queried_object();
	$site_url      = home_url( '/' );
	$permalink     = get_permalink( $post->ID );
	$modified_date = get_the_modified_date( 'c', $post->ID );
	$published_date = get_the_date( 'c', $post->ID );

	$schema = array(
		'@context'         => 'https://schema.org',
		'@type'            => 'Article',
		'@id'              => esc_url( $permalink ) . '#article',
		'url'              => esc_url( $permalink ),
		'name'             => esc_html( get_the_title( $post->ID ) ),
		'headline'         => esc_html( wp_trim_words( get_the_title( $post->ID ), 12, '' ) ),
		'datePublished'    => esc_attr( $published_date ),
		'dateModified'     => esc_attr( $modified_date ),
		'isPartOf'         => array(
			'@id' => esc_url( $site_url ) . '#website',
		),
		'breadcrumb'       => handbook_get_breadcrumb_schema( $post->ID ),
	);

	// Author.
	$author_id = get_post_field( 'post_author', $post->ID );
	if ( $author_id ) {
		$schema['author'] = array(
			'@type' => 'Person',
			'name'  => esc_html( get_the_author_meta( 'display_name', $author_id ) ),
		);
	}

	// Featured image.
	if ( has_post_thumbnail( $post->ID ) ) {
		$image_id  = get_post_thumbnail_id( $post->ID );
		$image_src = wp_get_attachment_image_src( $image_id, 'full' );
		if ( $image_src ) {
			$schema['image'] = array(
				'@type'  => 'ImageObject',
				'url'    => esc_url( $image_src[0] ),
				'width'  => absint( $image_src[1] ),
				'height' => absint( $image_src[2] ),
			);
		}
	}

	return $schema;
}

/**
 * Builds BreadcrumbList schema for a post.
 *
 * @param int $post_id Post ID.
 * @return array BreadcrumbList schema.
 */
function handbook_get_breadcrumb_schema( $post_id ) {
	$items    = array();
	$position = 1;

	// Home.
	$items[] = array(
		'@type'    => 'ListItem',
		'position' => $position,
		'name'     => esc_html__( 'Home', 'handbook' ),
		'item'     => esc_url( home_url( '/' ) ),
	);
	++$position;

	// Ancestors for pages.
	$post = get_post( $post_id );
	if ( $post && 'page' === $post->post_type && $post->post_parent ) {
		$ancestors = array_reverse( get_post_ancestors( $post_id ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $position,
				'name'     => esc_html( get_the_title( $ancestor_id ) ),
				'item'     => esc_url( get_permalink( $ancestor_id ) ),
			);
			++$position;
		}
	}

	// Current page.
	$items[] = array(
		'@type'    => 'ListItem',
		'position' => $position,
		'name'     => esc_html( get_the_title( $post_id ) ),
		'item'     => esc_url( get_permalink( $post_id ) ),
	);

	return array(
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $items,
	);
}

/**
 * Builds SearchResultsPage schema for search results.
 *
 * @return array Schema data.
 */
function handbook_get_search_schema() {
	return array(
		'@context' => 'https://schema.org',
		'@type'    => 'SearchResultsPage',
		'url'      => esc_url( get_search_link() ),
		'name'     => sprintf(
			/* translators: %s: search query */
			esc_html__( 'Search results for: %s', 'handbook' ),
			esc_html( get_search_query() )
		),
	);
}
