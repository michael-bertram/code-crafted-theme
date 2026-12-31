<?php
/**
 * Title: Theme guide
 * Slug: code-crafted/theme-guide
 * Categories: code-crafted-guide
 * Keywords: guide, documentation, help, reference, features
 * Post Types: page
 * Block Types: core/post-content
 * Description: A complete reference to the theme for site owners: companion plugins, templates, patterns, styles, helper classes and AI features. Add it to a page called Theme guide; the footer then links to it.
 * Viewport Width: 1200
 */

/**
 * Build a table block from a header row and body rows.
 *
 * @param string[]   $head Header cells.
 * @param string[][] $rows Body rows. Cells are plain text; `code` spans are allowed.
 */
$code_crafted_table = static function ( $head, $rows ) {
	$cell = static function ( $text ) {
		return wp_kses( $text, array( 'code' => array() ) );
	};
	$html = '<thead><tr>';
	foreach ( $head as $h ) {
		$html .= '<th>' . esc_html( $h ) . '</th>';
	}
	$html .= '</tr></thead><tbody>';
	foreach ( $rows as $row ) {
		$html .= '<tr>';
		foreach ( $row as $c ) {
			$html .= '<td>' . $cell( $c ) . '</td>';
		}
		$html .= '</tr>';
	}
	$html .= '</tbody>';
	return '<!-- wp:table {"className":"cc-guide-table"} --><figure class="wp-block-table cc-guide-table"><table>' . $html . '</table></figure><!-- /wp:table -->';
};

/**
 * Open a numbered guide section: a <section> with the anchor (so Page Jump Assistant
 * can index it), marker, heading and lede. Close it with $code_crafted_end.
 */
$code_crafted_head = static function ( $num, $id, $title, $lede ) {
	$attrs = wp_json_encode( array( 'tagName' => 'section', 'anchor' => $id, 'className' => 'cc-guide-section', 'layout' => array( 'type' => 'default' ) ) );
	return '<!-- wp:group ' . $attrs . ' --><section id="' . esc_attr( $id ) . '" class="wp-block-group cc-guide-section"><!-- wp:paragraph {"className":"cc-marker"} --><p class="cc-marker"><span>' . esc_html( $num ) . '</span>' . esc_html( $title ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( $title ) . '</h2><!-- /wp:heading --><!-- wp:paragraph {"textColor":"muted"} --><p class="has-muted-color has-text-color">' . esc_html( $lede ) . '</p><!-- /wp:paragraph -->';
};
$code_crafted_end = '</section><!-- /wp:group -->';

/**
 * A live example of a pattern, framed and labelled. The copy has its anchors
 * removed, so it cannot clash with the page's own sections or the ask box.
 */
$code_crafted_example = static function ( $slug, $title, $note ) {
	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );
	if ( ! $pattern ) {
		return '';
	}
	$content = preg_replace( '/,?"anchor":"[^"]*"/', '', $pattern['content'] );
	$content = preg_replace( '/(<section[^>]*?) id="[^"]*"/', '$1', $content );
	return '<!-- wp:group {"className":"cc-guide-example","layout":{"type":"default"}} --><div class="wp-block-group cc-guide-example"><!-- wp:paragraph {"className":"cc-guide-example__label"} --><p class="cc-guide-example__label"><strong>' . esc_html( $title ) . '</strong> ' . esc_html( $note ) . '</p><!-- /wp:paragraph --><!-- wp:group {"className":"cc-guide-example__frame","layout":{"type":"default"}} --><div class="wp-block-group cc-guide-example__frame">' . $content . '</div><!-- /wp:group --></div><!-- /wp:group -->';
};

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape their input.
?>
<!-- wp:group {"className":"cc-guide","layout":{"type":"constrained","contentSize":"880px"}} -->
<div class="wp-block-group cc-guide"><!-- wp:paragraph {"className":"cc-lede","fontSize":"large"} -->
<p class="cc-lede has-large-font-size">Code Crafted is made for one-page sites: stacked sections that visitors reach with a click or a question. This guide covers how that works, what each companion plugin adds, and where to change things. Keep this page as a reference, or delete it once your site is set up.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"cc-guide-toc","layout":{"type":"default"}} -->
<div class="wp-block-group cc-guide-toc"><!-- wp:paragraph {"className":"cc-note__title"} -->
<p class="cc-note__title">On this page</p>
<!-- /wp:paragraph --><!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item --><li><a href="#one-page">Building a one-page site</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#getting-started">Getting started</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#plugins">Companion plugins</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#templates">Templates and parts</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#patterns">Patterns</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#styles">Styles, colours and fonts</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#fields">Fields and the Field list block</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#ai">AI and agents</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#accessibility">Accessibility and privacy</a></li><!-- /wp:list-item --><!-- wp:list-item --><li><a href="#credits">Credits</a></li><!-- /wp:list-item --></ol>
<!-- /wp:list --></div>
<!-- /wp:group -->

<?php
echo $code_crafted_head( '01', 'one-page', 'Building a one-page site', 'The theme\'s main idea. Your home page is a stack of sections, the menu links to each one, and visitors jump between them instead of loading new pages.' );
?>
<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item --><li><strong>Stack sections.</strong> Build the page from Code Crafted patterns. Each pattern is a section with a ready-made anchor (below).</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Link the menu.</strong> Point header links at the anchors, such as <code>/#workshops</code>. On the page they jump to the section; from any other page they bring the visitor back to it.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Install Page Jump Assistant (recommended).</strong> It adds the ask box in the header, so visitors can type a question and glide to the section that answers it, and it smooths every jump between sections. Without it, links still jump with the browser's normal scroll and the ask box is not shown.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Help the ask box choose.</strong> Select a section's Group and fill in Page Jump keywords in its settings, for example "pricing, plans, cost". It works with keyword matching alone, and uses AI when a connector is set up.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Link out for detail.</strong> Sections give the overview. A single tutorial, workshop or insight opens on its own page with its own template.</li><!-- /wp:list-item --></ol>
<!-- /wp:list -->
<?php
echo $code_crafted_table(
	array( 'Section', 'Anchor', 'Pattern' ),
	array(
		array( 'Hero', '<code>#home</code>', 'Hero with call to action, or the hero of the home tour' ),
		array( 'How one-page works', '<code>#one-page</code>', 'Home: learning site tour' ),
		array( 'Tutorials', '<code>#tutorials</code>', 'Home: learning site tour' ),
		array( 'Learning paths', '<code>#paths</code>', 'Learning paths grid' ),
		array( 'Workshops', '<code>#workshops</code>', 'Upcoming workshops and schedule, or the home tour' ),
		array( 'Insights', '<code>#insights</code>', 'Home: learning site tour' ),
		array( 'Team', '<code>#team</code>', 'Team' ),
		array( 'Learner stories', '<code>#stories</code>', 'Testimonials' ),
		array( 'Pricing', '<code>#pricing</code>', 'Pricing tiers' ),
		array( 'Questions', '<code>#faq</code>', 'FAQ' ),
		array( 'Newsletter', '<code>#newsletter</code>', 'Newsletter signup' ),
	)
);
?>
<!-- wp:paragraph {"className":"cc-empty"} -->
<p class="cc-empty">Each anchor must appear once per page. The home tour already uses #home and #workshops, so add the Hero and Upcoming workshops patterns to other pages, or change their anchors in Block settings &gt; Advanced &gt; HTML anchor. The theme leaves room under the sticky header, so a heading is never hidden after a jump.</p>
<!-- /wp:paragraph -->

<?php echo $code_crafted_end; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<?php echo $code_crafted_head( '02', 'getting-started', 'Getting started', 'Code Crafted is a block theme. Everything you see is made of blocks that you edit in Appearance > Editor, with no code and no build step.' ); ?>
<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item --><li>Activate the theme. It works on its own, as a one-page site or a regular blog: posts appear as Insights.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Install Page Jump Assistant for the full one-page experience: the ask box and smooth jumps.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Install Learning Resources if you want tutorials and workshops. Links and sections for them stay hidden until it is active.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Edit the front page in Appearance > Editor > Templates > Front page. It is built from the Home: learning site tour pattern, which explains each section as you go.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Set your colours and fonts in Appearance > Editor > Styles, and your menus in the Header and Footer template parts.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Replace the example text. Patterns use labelled placeholders, never invented names, quotes or prices.</li><!-- /wp:list-item --></ol>
<!-- /wp:list -->

<?php
echo $code_crafted_end;
echo $code_crafted_head( '03', 'plugins', 'Companion plugins', 'All of these are optional, though Page Jump Assistant is what makes the one-page experience complete. The theme checks for each one and shows nothing broken when it is missing.' );
echo $code_crafted_table(
	array( 'Plugin', 'What it adds', 'Without it' ),
	array(
		array( 'Learning Resources (recommended)', 'Tutorial and Workshop post types, Modules (learning paths), Levels and Topics, lesson fields, workshop registration with a waitlist, Learning reports, structured data, an optional llms.txt and read-only abilities for AI agents.', 'The theme works as a blog. Tutorial and workshop links, buttons and the home Workshops section are hidden, and the home Tutorials section explains how to add them.' ),
		array( 'Intelligent Code Assistant (optional)', 'AI help inside code examples: explain the code, explain a line, knowledge checks and suggested questions, plus Reader Insights on where readers get stuck.', 'Code blocks are ordinary code blocks.' ),
		array( 'Page Jump Assistant (recommended for one-page sites)', 'Smooth jumps between sections, and the ask box in the header that takes visitors to the section that answers their question. For navigation only.', 'Anchor links still jump to their sections with the browser\'s normal scroll. The ask box is not shown.' ),
		array( 'An AI connector (optional)', 'The AI features above use the WordPress AI Client. Connect a provider once under Settings > Connectors, for example the WP Engine AI Connector.', 'Intelligent Code Assistant\'s AI features need a connector. Page Jump Assistant falls back to keyword matching.' ),
	)
);
echo $code_crafted_end;
echo $code_crafted_head( '04', 'templates', 'Templates and parts', 'Each kind of page has its own template. Edit them in Appearance > Editor > Templates.' );
echo $code_crafted_table(
	array( 'Template', 'Used for' ),
	array(
		array( 'Front page', 'The home page. Built from the Home: learning site tour pattern.' ),
		array( 'Single Tutorial', 'One lesson: hero, what you need and will learn, steps, and next and previous lessons in the Module.' ),
		array( 'Single Workshop', 'One live session: date and format, agenda, seats and the Register form.' ),
		array( 'Single', 'One insight (post), with an editorial layout.' ),
		array( 'Tutorial archive, Workshop archive', 'The /tutorials/ and /workshops/ listings. Upcoming workshops come first.' ),
		array( 'Learning path (Module)', 'All lessons in one Module, in their set order.' ),
		array( 'Blog home, Archive, Search, 404, Index', 'Post listings, categories and tags, search results, not found, and the fallback.' ),
		array( 'Page, Wide page', 'Pages. Choose Wide page in the page settings for content that needs more room, such as this guide.' ),
	)
);
echo $code_crafted_table(
	array( 'Template part', 'What it holds' ),
	array(
		array( 'Header', 'Logo, main menu and search. It stays at the top as you scroll.' ),
		array( 'Footer', 'Call to action, menus, a note for AI tools and the theme guide link.' ),
		array( 'Call to action strip', 'A band with buttons, for the end of pages.' ),
		array( 'Card parts', 'How tutorials, workshops, lessons and posts appear in lists. Change a card once and every list follows.' ),
	)
);
echo $code_crafted_end;
echo $code_crafted_head( '05', 'patterns', 'Patterns', 'Ready-made sections in the block inserter under the Code Crafted categories. Insert one, then replace the placeholder text.' );
echo $code_crafted_table(
	array( 'Pattern', 'Category', 'Notes' ),
	array(
		array( 'Home: learning site tour', 'Landing', 'The default front page, with a "How this works" note in each section.' ),
		array( 'Hero with call to action', 'Landing', 'A dark opening section with a heading and buttons.' ),
		array( 'Learning paths grid', 'Learning', 'Cards that link to your Modules.' ),
		array( 'Upcoming workshops and schedule', 'Learning', 'A live list of upcoming workshops. Needs Learning Resources.' ),
		array( 'Team', 'Community', 'People cards for instructors or authors.' ),
		array( 'Testimonials', 'Community', 'Quotes from real learners. Only publish quotes you have permission to use.' ),
		array( 'Pricing tiers', 'Conversion', 'Three plans. Add your own names, prices and features.' ),
		array( 'FAQ', 'Conversion', 'Questions that open and close, ready for your own answers.' ),
		array( 'Newsletter signup', 'Conversion', 'A signup band. Connect it to your email service.' ),
		array( 'Theme guide', 'Guide', 'This page.' ),
	)
);
echo '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html__( 'Pattern examples', 'code-crafted' ) . '</h3><!-- /wp:heading --><!-- wp:paragraph {"textColor":"muted"} --><p class="has-muted-color has-text-color">' . esc_html__( 'Three of the patterns as they look on a page. Insert any of them from the block inserter and replace the placeholder text.', 'code-crafted' ) . '</p><!-- /wp:paragraph -->';
echo $code_crafted_example( 'code-crafted/hero-cta', __( 'Hero with call to action.', 'code-crafted' ), __( 'Landing category, anchor #home.', 'code-crafted' ) );
echo $code_crafted_example( 'code-crafted/learning-paths', __( 'Learning paths grid.', 'code-crafted' ), __( 'Learning category, anchor #paths.', 'code-crafted' ) );
echo $code_crafted_example( 'code-crafted/faq', __( 'FAQ.', 'code-crafted' ), __( 'Conversion category, anchor #faq.', 'code-crafted' ) );
echo $code_crafted_end;
echo $code_crafted_head( '06', 'styles', 'Styles, colours and fonts', 'Design settings live in theme.json, so the Styles panel controls them all.' );
echo $code_crafted_table(
	array( 'Setting', 'Details' ),
	array(
		array( 'Style variations', 'Light (default) and Dark. Switch in Appearance > Editor > Styles.' ),
		array( 'Colours', 'Base, Surface, Deep, Border, Contrast, Muted, Body, Link, Primary and Workshop. Change one and the whole site follows.' ),
		array( 'Fonts', 'Space Grotesk for headings, Inter for text, JetBrains Mono for code and labels, and Saved By Zero as an accent. All are bundled with the theme.' ),
		array( 'Block styles', 'Group: Card, Callout, Section band. Paragraph: Eyebrow, Chip, Chip (workshop), Monospace, Handwritten note. Post terms: Chips.' ),
	)
);
echo $code_crafted_table(
	array( 'Helper class', 'Effect' ),
	array(
		array( '<code>cc-dark</code>', 'Gives a group the dark palette and code-grid background, as on the home hero and Workshops band.' ),
		array( '<code>has-stop</code>', 'Adds the coloured full stop after a heading.' ),
		array( '<code>cc-marker</code>', 'A numbered section label. Put the number in its own span, as in the home page sections.' ),
		array( '<code>cc-note</code>', 'A "How this works" box, like the ones on the home page.' ),
		array( '<code>cc-card-grid</code>', 'Even card grid for query loops.' ),
	)
);
?>
<!-- wp:paragraph {"className":"cc-empty"} -->
<p class="cc-empty">Add a class in Block settings &gt; Advanced &gt; Additional CSS class(es).</p>
<!-- /wp:paragraph -->

<?php
echo $code_crafted_end;
echo $code_crafted_head( '07', 'fields', 'Fields and the Field list block', 'Tutorial and workshop details come from Learning Resources fields. The theme displays them; it never stores content itself.' );
?>
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item --><li><strong>Field list block.</strong> Shows a list field from the current post, such as key takeaways, prerequisites, outcomes, workshop sessions or materials. Choose the field in the block settings.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Learning field (formatted).</strong> A block bindings source that formats single fields for display, such as dates, durations and levels. The single templates use it in paragraphs and headings.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Only fields that start with <code>tutorial_</code>, <code>workshop_</code> or <code>learning_resource_</code> can be shown, and only for published posts without a password.</li><!-- /wp:list-item --></ul>
<!-- /wp:list -->

<?php echo $code_crafted_end; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<?php echo $code_crafted_head( '08', 'ai', 'AI and agents', 'The site is readable by people, search engines and AI tools. All of it is optional.' ); ?>
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item --><li><strong>Structured data.</strong> Learning Resources adds schema.org data to tutorials, workshops and posts.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>llms.txt.</strong> Learning Resources can publish <code>/llms.txt</code>, a plain list of your key pages for AI tools. Turn it on in its settings.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Abilities.</strong> Learning Resources registers read-only abilities with the WordPress Abilities API. With an MCP adapter, AI agents can call them over MCP.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>AGENTS.md.</strong> The theme folder includes instructions for AI coding agents, so tools that edit the theme follow its rules.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Help for readers.</strong> Intelligent Code Assistant and Page Jump Assistant use the WordPress AI Client and whichever provider you connect.</li><!-- /wp:list-item --></ul>
<!-- /wp:list -->

<?php echo $code_crafted_end; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<?php echo $code_crafted_head( '09', 'accessibility', 'Accessibility and privacy', 'Built to be calm, readable and private by default.' ); ?>
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item --><li>Animations and smooth scrolling are turned off for visitors who ask their device to reduce motion.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Fonts are served from your own site, so pages make no requests to font services.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Labels are written as plain text rather than colour alone, and headings follow a clear order.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Learning Resources adds its own text to the privacy policy guide and supports personal data export and erasure for registrations.</li><!-- /wp:list-item --></ul>
<!-- /wp:list -->

<?php echo $code_crafted_end; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<?php echo $code_crafted_head( '10', 'credits', 'Credits', 'Code Crafted is licensed under the GPL.' ); ?>
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item --><li>Space Grotesk, Inter and JetBrains Mono are used under the SIL Open Font License. The licence files are in the theme's assets/fonts folder.</li><!-- /wp:list-item --><!-- wp:list-item --><li>Saved By Zero is in the public domain (CC0).</li><!-- /wp:list-item --></ul>
<!-- /wp:list --><?php echo $code_crafted_end; ?></div>
<!-- /wp:group -->
