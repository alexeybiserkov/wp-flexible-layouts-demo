<?php
/**
 * Block registration lives separately from field registration so the
 * two can be reviewed and changed independently — renaming a block's
 * icon shouldn't touch the same file as adding a field.
 *
 * Each block's CSS/JS is wired right here via 'enqueue_style' /
 * 'enqueue_script', instead of loading everything globally through
 * style.css. ACF only enqueues a given block's assets on requests where
 * that block is actually present (front end and editor) — a page with
 * only Timeline never pulls in the slider CSS/JS, and vice versa.
 */

add_action('init', function () {
    if (!function_exists('acf_register_block_type')) {
        return;
    }

    acf_register_block_type(array(
        'name' => 'timeline-block',
        'title' => __('Timeline Block', 'acf-demo-theme'),
        'description' => __('A repeater-driven timeline with three selectable design variants.', 'acf-demo-theme'),
        'render_template' => 'template-parts/blocks/timeline-block.php',
        'category' => 'text',
        'icon' => 'list-view',
        'keywords' => array('timeline', 'steps', 'process'),
        'supports' => array('align' => false),
        'enqueue_style' => get_theme_file_uri('assets/css/blocks/timeline-block.css'),
    ));

    acf_register_block_type(array(
        'name' => 'news-slider-block',
        'title' => __('News Slider Block', 'acf-demo-theme'),
        'description' => __('Manually curated posts via a relationship field, falling back to a category filter or the latest posts.', 'acf-demo-theme'),
        'render_template' => 'template-parts/blocks/news-slider-block.php',
        'category' => 'text',
        'icon' => 'slides',
        'keywords' => array('news', 'slider', 'posts', 'relationship'),
        'supports' => array('align' => false),
        'enqueue_style' => get_theme_file_uri('assets/css/blocks/news-slider-block.css'),
        'enqueue_script' => get_theme_file_uri('assets/js/blocks/news-slider-block.js'),
    ));
});
