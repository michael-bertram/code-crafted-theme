<?php
/**
 * Graceful behaviour when the Learning Resources plugin is not active.
 *
 * - Hides menu items and buttons that point at tutorials or workshops, and the
 *   upcoming-workshops section, so visitors never meet a dead link.
 * - Shows a dismissible admin notice to people who can manage plugins.
 *
 * @package code-crafted
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL fragments that need a content type, mapped to that type.
 */
function code_crafted_url_requirements() {
	return array(
		'/tutorials' => 'tutorial',
		'/workshops' => 'workshop',
		'#workshops' => 'workshop',
	);
}

/**
 * Whether a URL points at content that is not available on this site.
 */
function code_crafted_url_unavailable( $url ) {
	if ( ! is_string( $url ) || '' === $url ) {
		return false;
	}
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( $host && wp_parse_url( home_url(), PHP_URL_HOST ) !== $host ) {
		return false; // External links are never ours to hide.
	}
	foreach ( code_crafted_url_requirements() as $needle => $type ) {
		$path = wp_parse_url( $url, PHP_URL_PATH );
		$frag = wp_parse_url( $url, PHP_URL_FRAGMENT );
		$hit  = ( '#' === $needle[0] ) ? ( $frag === ltrim( $needle, '#' ) ) : ( is_string( $path ) && 0 === strpos( untrailingslashit( $path ), $needle ) );
		if ( $hit && ! post_type_exists( $type ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Drop navigation links and buttons that would lead nowhere.
 */
function code_crafted_filter_dead_links( $content, $block ) {
	$url = '';
	if ( isset( $block['attrs']['url'] ) ) {
		$url = $block['attrs']['url'];
	} elseif ( preg_match( '/href="([^"]*)"/', (string) $content, $m ) ) {
		$url = html_entity_decode( $m[1] );
	}
	return code_crafted_url_unavailable( $url ) ? '' : $content;
}
add_filter( 'render_block_core/navigation-link', 'code_crafted_filter_dead_links', 10, 2 );
add_filter( 'render_block_core/button', 'code_crafted_filter_dead_links', 10, 2 );

/**
 * Drop "All ..." links (paragraphs with the cc-more class) that would lead nowhere.
 */
function code_crafted_filter_dead_more_links( $content, $block ) {
	if ( empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'cc-more' ) ) {
		return $content;
	}
	return code_crafted_filter_dead_links( $content, $block );
}
add_filter( 'render_block_core/paragraph', 'code_crafted_filter_dead_more_links', 10, 2 );

/**
 * Hide the front-page workshops section when workshops do not exist.
 */
function code_crafted_filter_workshops_section( $content, $block ) {
	if ( isset( $block['attrs']['anchor'] ) && 'workshops' === $block['attrs']['anchor'] && ! post_type_exists( 'workshop' ) ) {
		return '';
	}
	return $content;
}
add_filter( 'render_block_core/group', 'code_crafted_filter_workshops_section', 10, 2 );

/**
 * Admin notice: suggest the companion plugin.
 */
function code_crafted_missing_plugin_notice() {
	if ( post_type_exists( 'tutorial' ) && post_type_exists( 'workshop' ) ) {
		return;
	}
	if ( ! current_user_can( 'install_plugins' ) || get_user_meta( get_current_user_id(), 'code_crafted_notice_dismissed', true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes', 'plugins' ), true ) ) {
		return;
	}
	$dismiss = wp_nonce_url( add_query_arg( 'code_crafted_dismiss', '1' ), 'code_crafted_dismiss' );
	printf(
		'<div class="notice notice-info"><p><strong>%1$s</strong> %2$s <a href="%3$s">%4$s</a></p></div>',
		esc_html__( 'Code Crafted works best with the Learning Resources plugin.', 'code-crafted' ),
		esc_html__( 'It adds tutorials, workshops and learning paths. Until it is active, the theme hides links to them and works as a regular blog theme.', 'code-crafted' ),
		esc_url( $dismiss ),
		esc_html__( 'Dismiss', 'code-crafted' )
	);
}
add_action( 'admin_notices', 'code_crafted_missing_plugin_notice' );

function code_crafted_dismiss_notice() {
	if ( isset( $_GET['code_crafted_dismiss'] ) && current_user_can( 'install_plugins' ) && check_admin_referer( 'code_crafted_dismiss' ) ) {
		update_user_meta( get_current_user_id(), 'code_crafted_notice_dismissed', 1 );
		wp_safe_redirect( remove_query_arg( array( 'code_crafted_dismiss', '_wpnonce' ) ) );
		exit;
	}
}
add_action( 'admin_init', 'code_crafted_dismiss_notice' );
