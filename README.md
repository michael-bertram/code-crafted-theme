# Code Crafted (block theme)

A technical block theme for learning platforms: tutorials, workshops, learning paths and insights, plus a one-page home navigated by anchor links. Light pages with dark, code-patterned heroes, a dark header and footer, and a violet accent for workshops. Built from the Code Crafted mockups. The home page is the `code-crafted/home-learning-site` pattern (hero with an animated editor, then numbered Tutorials, Workshops and Insights sections). A Dark style variation brings back the all-dark look (Site Editor → Styles → Browse styles).

**Requires** WordPress 6.7+, PHP 7.4+. Pair it with the **Learning Resources** plugin (0.3.0+, `feature/theme-foundation` branch until merged) for content types and fields. Without the plugin the theme works as a normal blog theme: menu items and buttons that point at tutorials or workshops are hidden, the front page's workshops section is hidden, and admins who can manage plugins see one dismissible notice suggesting it.

## The idea: one-page sites

Code Crafted is built mainly for one-page sites. The home page is a stack of anchored sections (patterns), the menu links to them (`/#tutorials`), and visitors jump between sections instead of loading new pages. Single tutorials, workshops and insights open as full pages for detail.

[Page Jump Assistant](https://github.com/michael-bertram/page-jump-assistant) completes this: an ask box in the header that takes visitors to the section answering their question, smooth jumps, and a Page Jump keywords field on Group blocks. Without it, anchor links still jump with normal browser scrolling and the ask box is not shown. The theme also works as a regular multi-page site.

## Division of labour

| Concern | Lives in |
| --- | --- |
| Presentation: templates, parts, patterns, `theme.json`, block styles | this theme |
| Content model, fields, JSON-LD, read-only abilities, optional `/llms.txt` | Learning Resources plugin |
| Smooth scroll and AI search over anchors | your anchor-link plugin (standalone, works on any theme) |
| Code blocks with AI assistance and reader insights | WP Intelligent Code Assistant (separate, optional) |

## What is included

**Templates**: front page (one-page), Insights home (`home`), generic archive, `archive-tutorial`, `archive-workshop` (upcoming first), `archive-learning_resource`, `taxonomy-learning_module` (a learning path: lessons in `menu_order` plus the next workshop), `single` (Insight), `single-tutorial`, `single-workshop` (booking card), `single-learning_resource`, `page`, `page-wide`, `search`, `404`.

**Parts**: `header` (sticky, search, CSS-only reading progress on tutorials), `footer`, `cta-strip`, and query cards `card-tutorial`, `card-workshop`, `card-post`, `card-lesson`.

**Patterns** (categories "Code Crafted: …"): `home-learning-site` (the front page and a guided tour of the theme: anchors `home`, `one-page`, `tutorials`, `workshops`, `insights`, `ai`, `customise`, each with Page Jump keywords; the header links jump to `home`, `tutorials`, `workshops` and `insights`; each section carries a "How this works" note), `theme-guide` (a full reference for site owners, offered when creating a page; on a page with the slug `theme-guide` it is linked from the footer and the home tour), plus section patterns `hero-cta`, `learning-paths`, `upcoming-workshops`, `testimonials`, `team`, `pricing`, `faq`, `newsletter` for building other pages (anchors `home`, `paths`, `workshops`, `stories`, `team`, `pricing`, `faq`, `newsletter`). Use each anchored section once per page, or the ids will clash.

**Block styles**: Group (Card, Callout, Section band), Paragraph (Eyebrow, Chip, Chip workshop, Monospace, Handwritten note), Post terms (Chips).

**Self-documenting defaults**: patterns use labelled placeholders ("Instructor name", "Your price") and explanatory answers, never invented names, quotes, prices or claims. Empty states say how to add content. Without Learning Resources, tutorial and workshop links, buttons, "All …" links and the home Workshops section are hidden.

## Showing plugin fields

- **Single values** (dates, venue, seats, price, status, duration): a Paragraph or Button bound to the `code-crafted/fmt` source with `key` and `format` args. Formats: `text`, `label`, `date`, `time`, `datetime`, `seats`, `status`, `minutes`, `url`. Zero minutes and zero total seats render nothing. Dates use the workshop's own time zone. Bound blocks with no value render empty and are hidden by CSS.
- **List fields** (key takeaways, outcomes, prerequisites, workshop sessions and materials): the theme's **Field list** block (`code-crafted/meta-list`). It prints nothing when the field is empty.
- **Tutorial steps**: the plugin's `learning-resources/tutorial-steps` block, placed after the content in `single-tutorial`.
- Only published, non-password-protected posts expose fields, and only keys starting `tutorial_`, `workshop_` or `learning_resource_`.

Upcoming-workshop lists use a Query Loop with the class `is-upcoming-workshops` (future only, soonest first). The workshop archive does the same via `pre_get_posts`.

## Sample content

The separate **Code Crafted Sample Content** plugin imports clearly labelled sample tutorials, workshops, insights and pages (Tools → Code Crafted sample content) and removes them again. It is not part of the theme, so switching themes never leaves demo content behind.

## Fonts

Space Grotesk, Inter and JetBrains Mono (SIL OFL) and Saved By Zero (CC0) are bundled in `assets/fonts` with `fontFace` entries in `theme.json`, so no third-party font request is made.

## Setup

1. Activate the theme and the Learning Resources plugin.
2. Settings → Reading: set your Insights page as the posts page (the nav assumes `/insights/`), and use the front page template for the home page (a static page or latest posts both work).
3. Set the site logo (Site Editor → header). The header and footer are dark, so use the white-text logo.
4. Replace the text of the home tour, and the labelled placeholders in the testimonials, team, pricing, learning paths and FAQ patterns; add your newsletter form block.
5. Optional: add a page called Theme guide (slug `theme-guide`) and choose the Theme guide pattern. It is linked from the footer and the home tour.
6. Check the navigation links in the header and footer match your permalinks.

## AI-ready conventions

- Semantic landmarks (`header`, `main`, `section`, `footer`), one H1 per page, headings in order.
- Content is structured data first: JSON-LD comes from the plugin, so the theme does not duplicate it.
- Any AI-generated text shown to readers should be labelled, cite sources and work without JavaScript. `.cc-ai-label` is provided for the label.
- `AGENTS.md` is for coding agents working on this repository, not for site visitors.

## Not done / known limits

- Not run inside WordPress yet. Block markup was validated for balance and JSON only. Open the Site Editor and look for "attempt recovery" prompts and blocks that render differently from the mockups.
- No screenshots, fonts, logo files or translations (`.pot`) are bundled.
- The mockups' "Ask about this page" and AI search summary are not in the templates; they belong to the anchor-link plugin and the code assistant.
- Learning-path lesson numbers use a CSS counter, so they follow list order, not `menu_order` values.
- Pattern text is not wrapped in translation functions.

## Brand assets

- **Logo:** `patterns/logo.php` (hand-written, not generated) shows `assets/images/code-crafted-logo-on-dark.png` (the header and footer are always dark); the on-light version is kept for light surfaces. Used in the header and footer. Replace the two PNGs to rebrand.
- **Font:** "Saved By Zero" (CC0) is bundled as `assets/fonts/SavedByZero-Regular.woff` and available as the *Accent* font preset and the paragraph style *Handwritten note*. Use it sparingly.
- **Licence note:** the code is GPL-2.0-or-later; the name and logo are brand assets, not GPL. Originals live in `brand/`. See `brand/README.md`. For a WordPress.org theme-directory build, exclude `brand/` and the logo (`.distignore`).
