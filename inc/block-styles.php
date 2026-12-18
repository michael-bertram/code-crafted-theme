<?php
/**
 * Block style variations. The CSS lives in style.css.
 *
 * @package code-crafted
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function code_crafted_register_block_styles() {
	$styles = array(
		'core/group'      => array(
			'card'         => __( 'Card', 'code-crafted' ),
			'callout'      => __( 'Callout', 'code-crafted' ),
			'section-band' => __( 'Section band', 'code-crafted' ),
		),
		'core/paragraph'  => array(
			'eyebrow'    => __( 'Eyebrow', 'code-crafted' ),
			'chip'       => __( 'Chip', 'code-crafted' ),
			'chip-amber' => __( 'Chip (workshop)', 'code-crafted' ),
			'mono'       => __( 'Monospace', 'code-crafted' ),
			'note'       => __( 'Handwritten note', 'code-crafted' ),
		),
		'core/post-terms' => array(
			'chips' => __( 'Chips', 'code-crafted' ),
		),
	);
	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style( $block, array( 'name' => $name, 'label' => $label ) );
		}
	}
}
add_action( 'init', 'code_crafted_register_block_styles' );
