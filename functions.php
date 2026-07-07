<?php
/**
 * Theme bootstrap. Each concern lives in its own file under /inc so a
 * reviewer (or future me) can find "where blocks get registered" or
 * "where fields get registered" without grepping one giant functions.php.
 * All ACF PHP registration (fields + blocks) lives under /inc/acf.
 */

require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/acf/local-json.php';
require_once get_template_directory() . '/inc/acf/fields-timeline.php';
require_once get_template_directory() . '/inc/acf/fields-news-slider.php';
require_once get_template_directory() . '/inc/acf/blocks.php';
require_once get_template_directory() . '/inc/story-layouts.php'; // flexible-content layout renderers, used by page-flexible-content.php
