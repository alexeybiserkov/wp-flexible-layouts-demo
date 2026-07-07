<?php
/**
 * Basic theme supports + the global (non-block-specific) stylesheet.
 * Per-block CSS/JS is not enqueued here — see inc/acf/blocks.php, where
 * each block wires its own assets so they only load on pages that use it.
 */

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'acf-demo-theme-base',
        get_theme_file_uri('assets/css/base.css'),
        array(),
        wp_get_theme()->get('Version')
    );
});
