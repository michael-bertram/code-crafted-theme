<?php
/**
 * Title: Home: learning site
 * Slug: code-crafted/home-learning-site
 * Categories: code-crafted-landing
 * Keywords: home, landing, hero, tutorials, workshops, insights
 * Description: One-page home: dark hero with an animated editor, then numbered Tutorials, Workshops and Insights sections that the header links jump to.
 * Viewport Width: 1360
 */
?>
<!-- wp:group {"tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group"><!-- wp:group {"tagName":"section","align":"full","anchor":"home","className":"cc-hero cc-dark","layout":{"type":"constrained"}} -->
<section id="home" class="wp-block-group alignfull cc-hero cc-dark"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"56%"} -->
<div class="wp-block-column" style="flex-basis:56%"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">Tutorials · Workshops · Insights</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"has-stop","fontSize":"huge"} -->
<h1 class="wp-block-heading has-stop has-huge-font-size">Build a learning site that people finish</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"cc-lede","textColor":"muted","fontSize":"large"} -->
<p class="cc-lede has-muted-color has-text-color has-large-font-size">Code Crafted is a block theme for tutorials, workshops and insights, with companion plugins for structured lessons, AI help in code blocks and an ask box that jumps to the right section.</p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#tutorials">Start with a tutorial</a></div>
<!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#workshops">See workshops</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"cc-hero-meta"} -->
<p class="cc-hero-meta"><span>Block theme</span><span>Structured lessons</span><span>Readable by AI agents</span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --><!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%"><!-- wp:html -->
<div class="cc-editor" aria-hidden="true"><div class="cc-editor__bar"><i></i><i></i><i></i><b>lesson.json</b></div><ol><li><span class="m">{</span></li><li>  <span class="k">"type"</span>: <span class="s">"tutorial"</span>,</li><li>  <span class="k">"title"</span>: <span class="s">"Add an ask box"</span>,</li><li>  <span class="k">"level"</span>: <span class="s">"beginner"</span>,</li><li>  <span class="k">"minutes"</span>: <span class="a">15</span>,</li><li>  <span class="k">"steps"</span>: [</li><li>    <span class="s">"Install the plugin"</span>,</li><li>    <span class="s">"Add the block"</span>,</li><li class="is-current">    <span class="s">"Ask the page"</span><span class="caret"></span></li><li>  ]</li><li><span class="m">}</span></li></ol></div>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","anchor":"tutorials","className":"cc-section cc-section--tutorials","layout":{"type":"constrained"}} -->
<section id="tutorials" class="wp-block-group alignfull cc-section cc-section--tutorials"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"cc-marker"} -->
<p class="cc-marker"><span>01</span>Tutorials</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"cc-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group cc-section-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Set up and use the toolkit</h2>
<!-- /wp:heading --><!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">Four short lessons, in order. Each one ends with something working on your site.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"cc-more"} -->
<p class="cc-more"><a href="/tutorials/">All tutorials</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:query {"queryId":11,"query":{"perPage":4,"pages":0,"offset":0,"postType":"tutorial","order":"asc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"cc-card-grid","layout":{"type":"grid","columnCount":2}} --><!-- wp:template-part {"slug":"card-tutorial"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","anchor":"workshops","className":"cc-section cc-section--workshops cc-dark","layout":{"type":"constrained"}} -->
<section id="workshops" class="wp-block-group alignfull cc-section cc-section--workshops cc-dark"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"cc-marker"} -->
<p class="cc-marker"><span>02</span>Workshops</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"cc-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group cc-section-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Learn it live</h2>
<!-- /wp:heading --><!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">Hands-on sessions with a facilitator, soonest first.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"cc-more"} -->
<p class="cc-more"><a href="/workshops/">All workshops</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:query {"queryId":13,"query":{"perPage":3,"pages":0,"offset":0,"postType":"workshop","order":"asc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"is-upcoming-workshops"} -->
<div class="wp-block-query is-upcoming-workshops"><!-- wp:post-template {"className":"cc-card-grid is-upcoming-workshops","layout":{"type":"grid","columnCount":3}} --><!-- wp:template-part {"slug":"card-workshop"} /-->
<!-- /wp:post-template --><!-- wp:query-no-results -->
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">No workshops are scheduled right now.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","anchor":"insights","className":"cc-section cc-section--insights","layout":{"type":"constrained"}} -->
<section id="insights" class="wp-block-group alignfull cc-section cc-section--insights"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"cc-marker"} -->
<p class="cc-marker"><span>03</span>Insights</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"cc-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group cc-section-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Why it is built this way</h2>
<!-- /wp:heading --><!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">Essays on the decisions behind the theme and plugins.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"cc-more"} -->
<p class="cc-more"><a href="/insights/">All insights</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:query {"queryId":12,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"cc-post-list","layout":{"type":"default"}} --><!-- wp:template-part {"slug":"card-post"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
