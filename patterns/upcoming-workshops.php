<?php
/**
 * Title: Upcoming workshops and schedule
 * Slug: code-crafted/upcoming-workshops
 * Categories: code-crafted-learning
 * Keywords: workshops, events, schedule
 * Description: A one-page section with the anchor #workshops. Lists the next three workshops from the Learning Resources plugin.
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"anchor":"workshops","tagName":"section"} -->
<section id="workshops" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Workshops</p>
<!-- /wp:paragraph --><!-- wp:heading -->
<h2 class="wp-block-heading">Upcoming workshops</h2>
<!-- /wp:heading --><!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size">Live, hands-on sessions. Soonest first.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"workshop","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"is-upcoming-workshops"} -->
<div class="wp-block-query is-upcoming-workshops"><!-- wp:post-template {"className":"cc-card-grid","layout":{"type":"grid","columnCount":3}} --><!-- wp:template-part {"slug":"card-workshop"} /-->
<!-- /wp:post-template --><!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Nothing here yet. Check back soon.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/workshops/">All workshops</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
