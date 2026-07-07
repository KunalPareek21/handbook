<?php
/**
 * Breadcrumbs
 *
 * Generates accessible, schema-ready breadcrumb navigation.
 *
 * @package Handbook
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Outputs breadcrumb navigation with schema markup.
 *
 * @return void
 */
function handbook_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$breadcrumbs = array();
	$separator   = '<span class="breadcrumb-separator" aria-hidden="true">/</span>';

	// Home breadcrumb.
	$breadcrumbs[] = array(
		'title' => esc_html__( 'Home', 'handbook' ),
		'url'   => esc_url( home_url( '/' ) ),
	);

	if ( is_singular() ) {
		$post = get_queried_object();

		if ( $post instanceof WP_Post ) {
			// Handle page hierarchy.
			if ( 'page' === $post->post_type && $post->post_parent ) {
				$ancestors = array_reverse( get_post_ancestors( $post->ID ) );

				foreach ( $ancestors as $ancestor_id ) {
					$breadcrumbs[] = array(
						'title' => esc_html( get_the_title( $ancestor_id ) ),
						'url'   => esc_url( get_permalink( $ancestor_id ) ),
					);
				}
			}

			// Handle posts with categories.
			if ( 'post' === $post->post_type ) {
				$categories = get_the_category( $post->ID );
				if ( $categories ) {
					$category      = $categories[0];
					$breadcrumbs[] = array(
						'title' => esc_html( $category->name ),
						'url'   => esc_url( get_category_link( $category->term_id ) ),
					);
				}
			}

			// Handle custom post types.
			$post_type_obj = get_post_type_object( $post->post_type );
			if ( $post_type_obj && 'post' !== $post->post_type && 'page' !== $post->post_type ) {
				$archive_link = get_post_type_archive_link( $post->post_type );
				if ( $archive_link ) {
					$breadcrumbs[] = array(
						'title' => esc_html( $post_type_obj->labels->name ),
						'url'   => esc_url( $archive_link ),
					);
				}
			}

			// Current page (no URL).
			$breadcrumbs[] = array(
				'title' => esc_html( get_the_title( $post->ID ) ),
				'url'   => '',
			);
		}
	} elseif ( is_archive() ) {
		if ( is_category() ) {
			$breadcrumbs[] = array(
				'title' => esc_html( single_cat_title( '', false ) ),
				'url'   => '',
			);
		} elseif ( is_tag() ) {
			$breadcrumbs[] = array(
				'title' => esc_html( single_tag_title( '', false ) ),
				'url'   => '',
			);
		} elseif ( is_post_type_archive() ) {
			$breadcrumbs[] = array(
				'title' => esc_html( post_type_archive_title( '', false ) ),
				'url'   => '',
			);
		}
	} elseif ( is_search() ) {
		$breadcrumbs[] = array(
			'title' => sprintf(
				/* translators: %s: search query */
				esc_html__( 'Search: %s', 'handbook' ),
				esc_html( get_search_query() )
			),
			'url'   => '',
		);
	} elseif ( is_404() ) {
		$breadcrumbs[] = array(
			'title' => esc_html__( 'Page Not Found', 'handbook' ),
			'url'   => '',
		);
	}

	if ( count( $breadcrumbs ) <= 1 ) {
		return;
	}

	echo '<nav class="handbook-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'handbook' ) . '">';
	echo '<ol class="breadcrumb-list" itemscope itemtype="https://schema.org/BreadcrumbList">';

	$position = 1;
	$total    = count( $breadcrumbs );

	foreach ( $breadcrumbs as $index => $crumb ) {
		$is_last  = ( $index === $total - 1 );
		$item_class = 'breadcrumb-item' . ( $is_last ? ' breadcrumb-item--current' : '' );

		echo '<li class="' . esc_attr( $item_class ) . '" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';

		if ( ! empty( $crumb['url'] ) && ! $is_last ) {
			echo '<a href="' . esc_url( $crumb['url'] ) . '" itemprop="item">';
			echo '<span itemprop="name">' . esc_html( $crumb['title'] ) . '</span>';
			echo '</a>';
		} else {
			echo '<span itemprop="name" aria-current="page">' . esc_html( $crumb['title'] ) . '</span>';
		}

		echo '<meta itemprop="position" content="' . absint( $position ) . '">';
		echo '</li>';

		if ( ! $is_last ) {
			echo $separator; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
		}

		++$position;
	}

	echo '</ol>';
	echo '</nav>';
}
