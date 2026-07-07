<?php
/**
 * Accessibility: Skip Links and Focus Management
 *
 * @package Handbook
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Outputs accessible skip navigation links.
 */
function handbook_skip_links() {
	?>
	<a class="skip-link screen-reader-text" href="#primary-content">
		<?php esc_html_e( 'Skip to main content', 'handbook' ); ?>
	</a>
	<a class="skip-link screen-reader-text" href="#primary-navigation">
		<?php esc_html_e( 'Skip to primary navigation', 'handbook' ); ?>
	</a>
	<a class="skip-link screen-reader-text" href="#site-search">
		<?php esc_html_e( 'Skip to search', 'handbook' ); ?>
	</a>
	<?php
}
add_action( 'wp_body_open', 'handbook_skip_links' );

/**
 * Adds aria-label to the post content area.
 *
 * @param array $attr Current block attributes.
 * @return array Modified block attributes.
 */
function handbook_add_content_aria_label( $attr ) {
	if ( ! isset( $attr['aria-label'] ) ) {
		$attr['aria-label'] = esc_attr__( 'Main content', 'handbook' );
	}
	return $attr;
}
