<?php
/**
 * Title: Home: learning site tour
 * Slug: code-crafted/home-learning-site
 * Categories: code-crafted-landing
 * Keywords: home, landing, hero, tour, tutorials, workshops, insights
 * Description: The default front page. A dark hero, then numbered sections that show each feature (tutorials, workshops, insights, AI readiness, customising) with a short "How this works" note. Replace the text with your own.
 * Viewport Width: 1360
 */

/**
 * A "How this works" note: what powers a section and where to change it.
 *
 * @param array $rows Label => text pairs.
 */
$code_crafted_note = static function ( $rows ) {
	$items = '';
	foreach ( $rows as $label => $text ) {
		$items .= '<!-- wp:list-item --><li><strong>' . esc_html( $label ) . '</strong> ' . esc_html( $text ) . '</li><!-- /wp:list-item -->';
	}
	return '<!-- wp:group {"className":"cc-note","layout":{"type":"default"}} --><div class="wp-block-group cc-note"><!-- wp:paragraph {"className":"cc-note__title"} --><p class="cc-note__title">How this works</p><!-- /wp:paragraph --><!-- wp:list {"className":"cc-note__list"} --><ul class="wp-block-list cc-note__list">' . $items . '</ul><!-- /wp:list --></div><!-- /wp:group -->';
};

/**
 * A feature card for the grids in sections 04 and 05.
 */
$code_crafted_card = static function ( $label, $title, $text ) {
	return '<!-- wp:group {"className":"cc-feature","layout":{"type":"default"}} --><div class="wp-block-group cc-feature"><!-- wp:paragraph {"className":"cc-feature__label"} --><p class="cc-feature__label">' . esc_html( $label ) . '</p><!-- /wp:paragraph --><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html( $title ) . '</h3><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html( $text ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group -->';
};
?>
<!-- wp:group {"tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group"><!-- wp:group {"tagName":"section","align":"full","anchor":"home","className":"cc-hero cc-dark","layout":{"type":"constrained"}} -->
<section id="home" class="wp-block-group alignfull cc-hero cc-dark"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"56%"} -->
<div class="wp-block-column" style="flex-basis:56%"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow">A block theme for learning sites</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"has-stop","fontSize":"huge"} -->
<h1 class="wp-block-heading has-stop has-huge-font-size">Build a learning site that people finish</h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"cc-lede","textColor":"muted","fontSize":"large"} -->
<p class="cc-lede has-muted-color has-text-color has-large-font-size">Code Crafted gives you tutorials, workshops and insights with a clear, technical look. This page doubles as a tour: each section shows a feature and how to change it.</p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#tutorials">Start the tour</a></div>
<!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#customise">Make it yours</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"cc-hero-meta"} -->
<p class="cc-hero-meta"><span>Block theme</span><span>Works without plugins</span><span>Ready for AI agents</span></p>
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
<h2 class="wp-block-heading">Step-by-step lessons</h2>
<!-- /wp:heading --><!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">Each tutorial has an intro, numbered steps with code, what you need and what you will learn. Tutorials in the same Module become a learning path.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"cc-more"} -->
<p class="cc-more"><a href="/tutorials/">All tutorials</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php echo $code_crafted_note( array( 'Powered by' => 'the free Learning Resources plugin (Tutorials, Modules, Levels and Topics).', 'Change it' => 'add lessons under Tutorials > Add New. The page layout is the Single Tutorial template in Appearance > Editor.', 'Shown here' => 'the first four tutorials, oldest first.' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><!-- wp:query {"queryId":11,"query":{"perPage":4,"pages":0,"offset":0,"postType":"tutorial","order":"asc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"cc-card-grid","layout":{"type":"grid","columnCount":2}} --><!-- wp:template-part {"slug":"card-tutorial"} /-->
<!-- /wp:post-template --><!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"cc-empty"} -->
<p class="cc-empty">No tutorials yet. Install the Learning Resources plugin, then add your first lesson under Tutorials &gt; Add New.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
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
<h2 class="wp-block-heading">Live sessions with registration</h2>
<!-- /wp:heading --><!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">Workshops have a date, format, seats and an agenda. The Register form on each workshop fills the seats first, then a waitlist.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"cc-more"} -->
<p class="cc-more"><a href="/workshops/">All workshops</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php echo $code_crafted_note( array( 'Powered by' => 'Learning Resources: workshops, registration, check-in and reports.', 'Change it' => 'add sessions under Workshops > Add New. See who is coming in Learning reports > Registrations.', 'Shown here' => 'upcoming workshops, soonest first.' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><!-- wp:query {"queryId":13,"query":{"perPage":3,"pages":0,"offset":0,"postType":"workshop","order":"asc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"is-upcoming-workshops"} -->
<div class="wp-block-query is-upcoming-workshops"><!-- wp:post-template {"className":"cc-card-grid is-upcoming-workshops","layout":{"type":"grid","columnCount":3}} --><!-- wp:template-part {"slug":"card-workshop"} /-->
<!-- /wp:post-template --><!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"cc-empty"} -->
<p class="cc-empty">No upcoming workshops. With Learning Resources installed, add one under Workshops &gt; Add New and it appears here.</p>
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
<h2 class="wp-block-heading">Articles and notes</h2>
<!-- /wp:heading --><!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">Insights are ordinary WordPress posts with an editorial layout, so this section works with or without any plugins.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><?php echo $code_crafted_note( array( 'Powered by' => 'WordPress posts. No plugin needed.', 'Change it' => 'write under Posts > Add New. To give insights their own page, create a page called Insights and choose it as the Posts page in Settings > Reading.', 'Shown here' => 'the three latest posts.' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><!-- wp:query {"queryId":12,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"cc-post-list","layout":{"type":"default"}} --><!-- wp:template-part {"slug":"card-post"} /-->
<!-- /wp:post-template --><!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"cc-empty"} -->
<p class="cc-empty">No posts yet. Publish one under Posts &gt; Add New.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","anchor":"ai","className":"cc-section cc-section--ai cc-dark","layout":{"type":"constrained"}} -->
<section id="ai" class="wp-block-group alignfull cc-section cc-section--ai cc-dark"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"cc-marker"} -->
<p class="cc-marker"><span>04</span>AI and agents</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"cc-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group cc-section-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Ready for AI and agents</h2>
<!-- /wp:heading --><!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">Built so people, search engines and AI tools can all understand the content. Everything here is optional; the theme works without it.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"cc-feature-grid","layout":{"type":"default"}} -->
<div class="wp-block-group cc-feature-grid"><?php
echo $code_crafted_card( 'Learning Resources', 'Structured data', 'Tutorials, workshops and posts describe themselves to search engines and AI tools with schema.org data.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $code_crafted_card( 'Learning Resources', 'llms.txt and abilities', 'An optional llms.txt index, and read-only abilities that AI agents can call through the WordPress Abilities API, and over MCP when an MCP adapter is installed.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $code_crafted_card( 'Theme', 'AGENTS.md', 'The theme ships instructions for AI coding agents, so tools that edit it follow the same rules a developer would.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $code_crafted_card( 'Intelligent Code Assistant', 'Help inside code examples', 'Readers can ask for an explanation of a code block or a single line, and Reader Insights show you where they struggle.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $code_crafted_card( 'Page Jump Assistant', 'Ask and jump', 'An ask box on long pages that takes visitors to the right section, with a smooth scroll.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $code_crafted_card( 'AI connector', 'Your AI provider', 'The AI features use the WordPress AI Client, so they work with WP Engine AI or another connector. Without one, Page Jump Assistant falls back to keyword matching.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","anchor":"customise","className":"cc-section cc-section--customise","layout":{"type":"constrained"}} -->
<section id="customise" class="wp-block-group alignfull cc-section cc-section--customise"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"cc-marker"} -->
<p class="cc-marker"><span>05</span>Make it yours</p>
<!-- /wp:paragraph --><!-- wp:group {"className":"cc-section-head","layout":{"type":"default"}} -->
<div class="wp-block-group cc-section-head"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Make it yours</h2>
<!-- /wp:heading --><!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color">Everything is made of blocks, so you can change it in the Site Editor without code. Start by replacing the text on this page: it is the Home: learning site tour pattern.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"cc-feature-grid","layout":{"type":"default"}} -->
<div class="wp-block-group cc-feature-grid"><?php
echo $code_crafted_card( 'Styles', 'Light or dark', 'Appearance > Editor > Styles. Light is the default; the Dark variation switches every page to the dark palette.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $code_crafted_card( 'Patterns', 'Ready-made sections', 'Every section is a pattern under the Code Crafted categories in the block inserter: hero, learning paths, workshops, team, pricing, testimonials, FAQ and newsletter.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $code_crafted_card( 'Templates', 'A layout for each kind of page', 'Tutorials, workshops, insights, archives, search and 404 each have their own template in Appearance > Editor > Templates.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $code_crafted_card( 'Dark sections', 'Contrast where you want it', 'Add the class cc-dark to any group (Block settings > Advanced > Additional CSS classes) to give it the dark, code-grid treatment.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $code_crafted_card( 'Navigation', 'Links that jump', 'The header links point to sections of this page, such as /#tutorials. Each section has an anchor, so keep one of each per page.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $code_crafted_card( 'Type and colour', 'Bundled fonts', 'Space Grotesk, Inter and JetBrains Mono ship with the theme, so pages make no requests to font services. Change them in Styles.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?></div>
<!-- /wp:group --><!-- wp:pattern {"slug":"code-crafted/guide-link"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
