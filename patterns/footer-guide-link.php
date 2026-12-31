<?php
/**
 * Title: Footer theme guide link
 * Slug: code-crafted/footer-guide-link
 * Inserter: no
 * Description: A "Theme guide" link for the footer, shown only when a published page with the slug "theme-guide" exists.
 */

$code_crafted_guide = get_page_by_path( 'theme-guide' );
if ( $code_crafted_guide && 'publish' === $code_crafted_guide->post_status ) :
	?>
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( get_permalink( $code_crafted_guide ) ); ?>">Theme guide</a></p>
<!-- /wp:paragraph -->
	<?php
endif;
