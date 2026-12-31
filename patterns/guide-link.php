<?php
/**
 * Title: Theme guide link
 * Slug: code-crafted/guide-link
 * Inserter: no
 * Description: Links to the Theme guide page when one exists (slug "theme-guide"); otherwise explains how to add it.
 */

$code_crafted_guide = get_page_by_path( 'theme-guide' );
if ( $code_crafted_guide && 'publish' === $code_crafted_guide->post_status ) :
	?>
<!-- wp:paragraph {"className":"cc-more cc-guide-link"} -->
<p class="cc-more cc-guide-link"><a href="<?php echo esc_url( get_permalink( $code_crafted_guide ) ); ?>">Read the full theme guide</a></p>
<!-- /wp:paragraph -->
	<?php
else :
	?>
<!-- wp:paragraph {"className":"cc-empty cc-guide-link"} -->
<p class="cc-empty cc-guide-link">For the full reference, add a page called Theme guide and choose the Theme guide pattern when WordPress offers starter content.</p>
<!-- /wp:paragraph -->
	<?php
endif;
