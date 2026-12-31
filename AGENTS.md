# AGENTS.md: Code Crafted block theme

Guidance for coding agents working on this repository.

## Rules
- The theme is one-page first: sections are patterns with a unique HTML anchor, inside `main` as `<section id>` so Page Jump Assistant can index them. Keep anchors unique per page and add `pjaKeywords` to new home sections.
- Presentation only. Content types, fields, JSON-LD and AI abilities belong in the Learning Resources plugin. Do not add post types or schema output here.
- No build step. Templates, parts and patterns are hand-editable HTML and PHP files.
- Design tokens live in `theme.json`. Do not hard-code colours or font sizes in templates; use palette slugs (`base`, `surface`, `deep`, `border`, `border-strong`, `contrast`, `muted`, `body`, `link`, `primary`, `on-primary`, `amber`). `styles/dark.json` overrides the same slugs.
- Plugin-dependent code must degrade without the plugin (`post_type_exists`, `function_exists`, empty output).
- Never expose unpublished or password-protected content, and never display meta keys outside `tutorial_*`, `workshop_*`, `learning_resource_*`.
- Escape on output. Bindings and block render files use `esc_html`, `esc_url` and `wp_kses_post`.
- Keep third-party requests off by default (fonts, CDNs).
- Default content must be honest: labelled placeholders and explanations of how the theme works, never invented names, quotes, prices, dates or feature claims. If you add a feature, update the home tour notes and `patterns/theme-guide.php`.

## Checks before committing
- `php -l` on every PHP file; `node --check blocks/meta-list/editor.js`.
- `theme.json` and `styles/*.json` must parse.
- Every `<!-- wp:x -->` has a matching close and valid JSON attributes.
- In the Site Editor, open each template and confirm no "attempt recovery" prompts.

## Layout
`templates/` page templates, `parts/` header, footer and cards, `patterns/` registered patterns, `inc/` PHP modules (block styles, field bindings, query tweaks), `blocks/meta-list/` the Field list block.

Note: `patterns/logo.php` is hand-written. When regenerating, remove generated patterns only (`ls patterns | grep -v '^logo.php$'`), never `rm -rf patterns`.
