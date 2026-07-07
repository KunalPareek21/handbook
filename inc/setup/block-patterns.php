<?php
/**
 * Block Patterns Registration
 *
 * Registers the Handbook theme's block pattern categories and patterns.
 *
 * @package Handbook
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers custom block pattern categories.
 */
function handbook_register_pattern_categories() {
	register_block_pattern_category(
		'handbook',
		array(
			'label'       => esc_html__( 'Handbook', 'handbook' ),
			'description' => esc_html__( 'Patterns for team handbooks and documentation sites.', 'handbook' ),
		)
	);

	register_block_pattern_category(
		'handbook-onboarding',
		array(
			'label'       => esc_html__( 'Onboarding', 'handbook' ),
			'description' => esc_html__( 'Patterns for employee onboarding and orientation content.', 'handbook' ),
		)
	);

	register_block_pattern_category(
		'handbook-policy',
		array(
			'label'       => esc_html__( 'Policy', 'handbook' ),
			'description' => esc_html__( 'Patterns for policy and procedure documentation.', 'handbook' ),
		)
	);

	register_block_pattern_category(
		'handbook-process',
		array(
			'label'       => esc_html__( 'Process', 'handbook' ),
			'description' => esc_html__( 'Patterns for documenting workflows and processes.', 'handbook' ),
		)
	);
}
add_action( 'init', 'handbook_register_pattern_categories' );
