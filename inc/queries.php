<?php
/**
 * Query adjustments for learning content. All guarded so the theme works
 * without the Learning Resources plugin.
 *
 * @package code-crafted
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Query Loop blocks with the `is-upcoming-workshops` class show only future
 * workshops, soonest first. Needs the workshop_start meta from the plugin.
 */
function code_crafted_query_loop_vars( $query, $block ) {
	$class = isset( $block->parsed_block['attrs']['className'] ) ? $block->parsed_block['attrs']['className'] : '';
	if ( false === strpos( $class, 'is-upcoming-workshops' ) ) {
		return $query;
	}
	$query['post_type']  = 'workshop';
	$query['meta_key']   = 'workshop_start';
	$query['orderby']    = 'meta_value';
	$query['order']      = 'ASC';
	$query['meta_query'] = array(
		array(
			'key'     => 'workshop_start',
			'value'   => wp_date( 'Y-m-d\TH:i' ),
			'compare' => '>=',
			'type'    => 'CHAR',
		),
	);
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'code_crafted_query_loop_vars', 10, 2 );

/**
 * Main-query ordering:
 * - Workshop archive: upcoming first, soonest first.
 * - Learning path (learning_module): lessons in menu_order.
 */
function code_crafted_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'workshop' ) ) {
		$query->set( 'meta_key', 'workshop_start' );
		$query->set( 'orderby', 'meta_value' );
		$query->set( 'order', 'ASC' );
		$query->set(
			'meta_query',
			array(
				array(
					'key'     => 'workshop_start',
					'value'   => wp_date( 'Y-m-d\TH:i' ),
					'compare' => '>=',
					'type'    => 'CHAR',
				),
			)
		);
	}
	if ( $query->is_tax( 'learning_module' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'ASC' ) );
		$query->set( 'posts_per_page', 100 );
	}
}
add_action( 'pre_get_posts', 'code_crafted_pre_get_posts' );
