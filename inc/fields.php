<?php
/**
 * Field presentation: a block bindings source that formats Learning Resources
 * meta for display, and shared helpers for reading it safely.
 *
 * @package code-crafted
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a meta key is one this theme may display.
 */
function code_crafted_is_displayable_key( $key ) {
	return is_string( $key ) && (bool) preg_match( '/^(tutorial|workshop|learning_resource)_[a-z0-9_]+$/', $key );
}

/**
 * Only expose meta of published, non-password-protected posts.
 */
function code_crafted_post_is_public( $post_id ) {
	$post = get_post( $post_id );
	return $post && 'publish' === $post->post_status && ! post_password_required( $post );
}

/**
 * Build a DateTimeImmutable for a post's workshop_start/end value.
 */
function code_crafted_workshop_datetime( $post_id, $key ) {
	$value = get_post_meta( $post_id, $key, true );
	if ( ! is_string( $value ) || '' === $value ) {
		return null;
	}
	$tz_name = get_post_meta( $post_id, 'workshop_timezone', true );
	try {
		$tz = $tz_name ? new DateTimeZone( $tz_name ) : wp_timezone();
		return new DateTimeImmutable( $value, $tz );
	} catch ( Exception $e ) {
		return null;
	}
}

/**
 * Format callback for the `code-crafted/fmt` binding source.
 *
 * Usage in block markup:
 * "bindings":{"content":{"source":"code-crafted/fmt","args":{"key":"workshop_start","format":"date"}}}
 */
function code_crafted_binding_value( $args, $block ) {
	$key    = isset( $args['key'] ) ? $args['key'] : '';
	$format = isset( $args['format'] ) ? $args['format'] : 'text';
	$id     = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : (int) get_the_ID();

	if ( ! $id || ! code_crafted_is_displayable_key( $key ) || ! code_crafted_post_is_public( $id ) ) {
		return null;
	}

	if ( 'seats' === $format ) {
		$left  = get_post_meta( $id, 'workshop_seats_remaining', true );
		$total = get_post_meta( $id, 'workshop_seats_total', true );
		if ( '' === $left || '' === $total || (int) $total <= 0 ) {
			return null;
		}
		/* translators: 1: seats left, 2: total seats */
		return esc_html( sprintf( __( '%1$d of %2$d seats left', 'code-crafted' ), (int) $left, (int) $total ) );
	}

	if ( in_array( $format, array( 'date', 'time', 'datetime' ), true ) ) {
		$dt = code_crafted_workshop_datetime( $id, $key );
		if ( ! $dt ) {
			return null;
		}
		$patterns = array(
			'date'     => 'j M Y',
			'time'     => 'H:i T',
			'datetime' => 'j M Y, H:i T',
		);
		return esc_html( $dt->format( $patterns[ $format ] ) );
	}

	$value = get_post_meta( $id, $key, true );
	if ( ! is_scalar( $value ) || '' === (string) $value ) {
		return null;
	}

	if ( 'status' === $format ) {
		$labels = array(
			'open'      => __( 'Open', 'code-crafted' ),
			'waitlist'  => __( 'Waitlist', 'code-crafted' ),
			'closed'    => __( 'Closed', 'code-crafted' ),
			'cancelled' => __( 'Cancelled', 'code-crafted' ),
		);
		return esc_html( isset( $labels[ $value ] ) ? $labels[ $value ] : $value );
	}

	if ( 'url' === $format ) {
		return esc_url_raw( (string) $value );
	}

	if ( 'label' === $format ) {
		return esc_html( ucfirst( str_replace( array( '_', '-' ), ' ', (string) $value ) ) );
	}

	if ( 'minutes' === $format ) {
		if ( (int) $value <= 0 ) {
			return null;
		}
		/* translators: %d: minutes */
		return esc_html( sprintf( __( '%d min', 'code-crafted' ), (int) $value ) );
	}

	return esc_html( (string) $value );
}

function code_crafted_register_binding_source() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'code-crafted/fmt',
		array(
			'label'              => __( 'Learning field (formatted)', 'code-crafted' ),
			'get_value_callback' => 'code_crafted_binding_value',
			'uses_context'       => array( 'postId', 'postType' ),
		)
	);
}
add_action( 'init', 'code_crafted_register_binding_source' );
