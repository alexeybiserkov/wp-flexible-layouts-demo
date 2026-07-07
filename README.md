# ACF Component Demo

Minimal WordPress theme scaffold, adapted from a real production project down to just
the parts relevant to demonstrating ACF field architecture and editor-facing
component design. Styling and unrelated features were stripped out; the CSS
here is intentionally bare-bones, just enough to see the structure.

## What this is meant to show

**Three different ways to give editors structured content in WordPress,
built with ACF, and when to reach for which:**

1. **A Gutenberg block with repeater fields** — [Timeline block](template-parts/blocks/timeline-block.php),
   fields in [inc/acf/fields-timeline.php](inc/acf/fields-timeline.php). One
   repeater (`steps`) rendered three different ways depending on an
   editor-facing "Design Variant" toggle — the branching happens once, on
   output, instead of as three near-duplicate templates.

2. **A page template with a flexible-content field, no block involved** —
   [page-flexible-content.php](page-flexible-content.php), fields in
   [acf-json/group_story_block.json](acf-json/group_story_block.json).
   Editors pick this template on a page and get a flexible-content editor
   (stack "Quote" and "Numbered Feature List" sections in any order) without
   a block wrapping it. Each layout has its own render function in
   [inc/story-layouts.php](inc/story-layouts.php), dispatched by name —
   adding a third layout means writing one function and adding one line,
   without touching the existing branches.

   [page-blocks.php](page-blocks.php) shows the block-based path for
   comparison: a plain template that outputs `the_content()`, i.e. whatever
   blocks the editor stacked in Gutenberg — the counterpart to the
   direct-`get_field()` read in `page-flexible-content.php`.

3. **A block with relationship fields driving a dynamic query** —
   [News Slider block](template-parts/blocks/news-slider-block.php), fields
   in [inc/acf/fields-news-slider.php](inc/acf/fields-news-slider.php).
   Adapted from a real project's "Posts Section" block: a `relationship`
   field lets an editor hand-pick and order specific posts, with
   `conditional_logic` hiding it in favor of a `taxonomy` field when they'd
   rather filter by category, and a plain "latest posts" `WP_Query` as the
   last fallback if neither is set — the block never renders empty just
   because nothing was configured. Slider behavior (prev/next) is a small
   vanilla-JS enhancement over a CSS scroll-snap track that already works
   without it.

## Two ways to register fields, on purpose

- **PHP** (`acf_add_local_field_group`, [inc/acf/fields-timeline.php](inc/acf/fields-timeline.php),
  [inc/acf/fields-news-slider.php](inc/acf/fields-news-slider.php)) — used
  for Timeline and News Slider. Reach for this when a field group is simple
  enough to read as code and you want it in the same file/PR as the block
  that consumes it.
- **Local JSON** ([acf-json/](acf-json/)) — used for the flexible-content
  group. Reach for this when a non-dev is expected to tweak choices from the
  ACF admin UI and you want `acf-json` to pick the change back up into
  version control.

Both are valid ACF "local" field storage; this repo deliberately uses both so
the tradeoff is visible side by side instead of asserted in a doc. All PHP-side
ACF registration (fields and blocks alike) lives under `/inc/acf` so it's
obvious at a glance which files are "ACF surface area" versus general theme
plumbing.

## CSS/JS: global vs per-block

- `assets/css/base.css` — body, `.container`, `.btn`, and the flexible-content
  section styles (no block to hang a per-block enqueue off of, since that
  content isn't rendered through `acf_register_block_type`). Enqueued
  globally in [inc/setup.php](inc/setup.php).
- `assets/css/blocks/*.css` + `assets/js/blocks/*.js` — one file per block,
  enqueued from inside that block's own `acf_register_block_type()` call in
  [inc/acf/blocks.php](inc/acf/blocks.php) via the `enqueue_style` /
  `enqueue_script` args. ACF only loads a given block's assets on
  requests where that block is actually present (front end and editor) —
  a page with only Timeline never pulls in the slider JS, and vice versa.
- `style.css` itself carries only the theme header WordPress requires to
  recognize the theme; it has no rules of its own.

## File map

```
functions.php                       theme bootstrap, just requires the /inc files
inc/setup.php                        theme supports + global stylesheet enqueue
inc/acf/local-json.php               ACF local JSON save/load paths
inc/acf/blocks.php                   registers blocks, wires each one's CSS/JS
inc/acf/fields-timeline.php          Timeline's fields (PHP)
inc/acf/fields-news-slider.php       News Slider's fields (PHP, relationship + taxonomy fallback)
inc/story-layouts.php                render functions for the flexible-content layouts
acf-json/                            flexible-content field group (JSON)
assets/css/base.css                  global preview styles
assets/css/blocks/*.css              per-block styles, enqueued conditionally
assets/js/blocks/*.js                per-block scripts, enqueued conditionally
template-parts/blocks/               block render templates
header.php / footer.php              shared markup
index.php                            fallback template
page-blocks.php                      page template: block-based content (the_content)
page-flexible-content.php            page template: flexible-content, no block
style.css                            theme header metadata only, no rules
```

## Not included

No build step (assets are hand-written, not compiled/bundled), no tests, no
`block.json` (blocks are registered the pre-`block.json` way via
`acf_register_block_type`). This is a structure demo, not a starter kit.
