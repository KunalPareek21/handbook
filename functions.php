<?php
/**
 * Handbook Theme Functions
 *
 * @package Handbook
 * @author  Kunal Pareek
 * @link    https://kunalpareek.in
 * @since   1.0.0
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define theme version constant.
define( 'HANDBOOK_VERSION', '1.0.0' );
define( 'HANDBOOK_DIR', get_template_directory() );
define( 'HANDBOOK_URI', get_template_directory_uri() );

/**
 * Load required theme files.
 */
require_once HANDBOOK_DIR . '/inc/setup/theme-setup.php';
require_once HANDBOOK_DIR . '/inc/setup/enqueue.php';
require_once HANDBOOK_DIR . '/inc/setup/block-patterns.php';
require_once HANDBOOK_DIR . '/inc/navigation/breadcrumbs.php';
require_once HANDBOOK_DIR . '/inc/navigation/walker-nav.php';
require_once HANDBOOK_DIR . '/inc/accessibility/skip-links.php';
require_once HANDBOOK_DIR . '/inc/search/search-functions.php';
require_once HANDBOOK_DIR . '/inc/schema/structured-data.php';
require_once HANDBOOK_DIR . '/inc/performance/performance.php';
