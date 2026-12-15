<?php
/**
 * Title: Code Crafted logo
 * Slug: code-crafted/logo
 * Inserter: no
 *
 * Wordmark that swaps for the light style variation. Brand assets are not GPL: see brand/README.md.
 *
 * @package code-crafted
 */

$code_crafted_home = esc_url( home_url( '/' ) );
$code_crafted_dark = esc_url( get_theme_file_uri( 'assets/images/code-crafted-logo-on-dark.png' ) );
$code_crafted_lite = esc_url( get_theme_file_uri( 'assets/images/code-crafted-logo-on-light.png' ) );
$code_crafted_alt  = esc_attr__( 'Code Crafted', 'code-crafted' );
?>
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"cc-logo cc-logo--on-dark"} -->
<figure class="wp-block-image size-full cc-logo cc-logo--on-dark"><a href="<?php echo $code_crafted_home; ?>"><img src="<?php echo $code_crafted_dark; ?>" alt="<?php echo $code_crafted_alt; ?>" width="1224" height="144"/></a></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"cc-logo cc-logo--on-light"} -->
<figure class="wp-block-image size-full cc-logo cc-logo--on-light"><a href="<?php echo $code_crafted_home; ?>"><img src="<?php echo $code_crafted_lite; ?>" alt="<?php echo $code_crafted_alt; ?>" width="1224" height="144"/></a></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
