<?php
/**
 * Code Crafted theme setup.
 *
 * Presentation only. Content types, fields, structured data and AI abilities
 * live in the Learning Resources plugin so content survives a theme switch.
 * Everything here that touches that plugin degrades gracefully without it.
 *
 * @package code-crafted
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CODE_CRAFTED_VERSION', '0.1.16' );

require_once get_template_directory() . '/inc/block-styles.php';
require_once get_template_directory() . '/inc/fields.php';
require_once get_template_directory() . '/inc/queries.php';
require_once get_template_directory() . '/inc/compat.php';

/**
 * Pattern categories.
 */
function code_crafted_pattern_categories() {
	$categories = array(
		'code-crafted-landing'    => __( 'Code Crafted: Landing', 'code-crafted' ),
		'code-crafted-learning'   => __( 'Code Crafted: Learning', 'code-crafted' ),
		'code-crafted-community'  => __( 'Code Crafted: Community', 'code-crafted' ),
		'code-crafted-conversion' => __( 'Code Crafted: Conversion', 'code-crafted' ),
		'code-crafted-guide'      => __( 'Code Crafted: Guide', 'code-crafted' ),
	);
	foreach ( $categories as $slug => $label ) {
		register_block_pattern_category( $slug, array( 'label' => $label ) );
	}
}
add_action( 'init', 'code_crafted_pattern_categories' );

/**
 * Optional web fonts.
 *
 * Off by default so the theme makes no third-party requests. To self-host,
 * add font files and @font-face rules (or fontFace entries in theme.json).
 * To use Google Fonts instead: add_filter( 'code_crafted_google_fonts', '__return_true' );
 */
function code_crafted_fonts() {
	if ( ! apply_filters( 'code_crafted_google_fonts', false ) ) {
		return;
	}
	wp_enqueue_style(
		'code-crafted-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Space+Grotesk:wght@500;600;700&display=swap',
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'code_crafted_fonts' );
add_action( 'enqueue_block_assets', 'code_crafted_fonts' );

/**
 * Front-end stylesheet (style.css carries the theme header and the CSS).
 */
function code_crafted_styles() {
	wp_enqueue_style( 'code-crafted', get_stylesheet_uri(), array(), CODE_CRAFTED_VERSION );
}
add_action( 'wp_enqueue_scripts', 'code_crafted_styles' );
add_action( 'enqueue_block_editor_assets', 'code_crafted_styles' );

/**
 * Small front-end script: header scroll state and the search keyboard shortcut.
 */
function code_crafted_scripts() {
	wp_enqueue_script( 'code-crafted-ui', get_theme_file_uri( 'assets/js/ui.js' ), array(), CODE_CRAFTED_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'code_crafted_scripts' );

/**
 * Register the theme's dynamic block.
 */
function code_crafted_register_blocks() {
	register_block_type( get_theme_file_path( 'blocks/meta-list' ) );
}
add_action( 'init', 'code_crafted_register_blocks' );
