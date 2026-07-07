<?php
/**
 * ACF Local JSON save/load paths. Saving field groups as JSON alongside
 * the theme means field definitions are versioned in git and travel with
 * the code instead of living only in the wp_options table of one
 * environment.
 */

add_filter('acf/settings/save_json', function () {
    return get_template_directory() . '/acf-json';
});

add_filter('acf/settings/load_json', function ($paths) {
    unset($paths[0]);
    $paths[] = get_template_directory() . '/acf-json';
    return $paths;
});
