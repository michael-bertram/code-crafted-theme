<?php
/**
 * Render: Field list.
 *
 * Outputs nothing when the field is empty, so templates can include it
 * without leaving empty cards behind.
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : (int) get_the_ID();
$key     = isset( $attributes['metaKey'] ) ? $attributes['metaKey'] : '';

if ( ! $post_id || ! function_exists( 'code_crafted_is_displayable_key' ) || ! code_crafted_is_displayable_key( $key ) || ! code_crafted_post_is_public( $post_id ) ) {
	return;
}

$items = get_post_meta( $post_id, $key, true );
if ( ! is_array( $items ) || ! $items ) {
	return;
}

$rows = array();
foreach ( $items as $item ) {
	if ( is_string( $item ) && '' !== trim( $item ) ) {
		$rows[] = esc_html( $item );
	} elseif ( is_array( $item ) && ! empty( $item['title'] ) ) {
		$label = esc_html( $item['title'] );
		if ( ! empty( $item['url'] ) ) {
			$label = '<a href="' . esc_url( $item['url'] ) . '">' . $label . '</a>';
		}
		if ( ! empty( $item['duration_minutes'] ) ) {
			/* translators: %d: minutes */
			$label .= ' <span class="cc-meta-list__aside">' . esc_html( sprintf( __( '%d min', 'code-crafted' ), (int) $item['duration_minutes'] ) ) . '</span>';
		}
		if ( ! empty( $item['description'] ) ) {
			$label .= '<br><span class="cc-meta-list__aside">' . esc_html( $item['description'] ) . '</span>';
		}
		$rows[] = $label;
	}
}
if ( ! $rows ) {
	return;
}

$ordered = ! empty( $attributes['ordered'] );
$tag     = $ordered ? 'ol' : 'ul';
$wrapper = get_block_wrapper_attributes( array( 'class' => 'cc-meta-block' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( ! empty( $attributes['title'] ) ) : ?>
		<p class="cc-meta-block__title"><?php echo esc_html( $attributes['title'] ); ?></p>
	<?php endif; ?>
	<<?php echo $tag; // phpcs:ignore ?> class="cc-meta-list<?php echo $ordered ? ' cc-meta-list--ordered' : ''; ?>">
		<?php foreach ( $rows as $row ) : ?>
			<li><?php echo wp_kses_post( $row ); ?></li>
		<?php endforeach; ?>
	</<?php echo $tag; // phpcs:ignore ?>>
</div>
