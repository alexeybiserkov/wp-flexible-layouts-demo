<?php
/**
 * Fields for the News Slider block: a relationship field for manually
 * curated posts, with a taxonomy filter and a "latest posts" query as
 * progressively looser fallbacks. Adapted from a real project's
 * "Posts Section" block, trimmed of the parts that only made sense there
 * (page/term-specific ACF context, tiny-slider JS init) so the field
 * relationships stay the focus.
 *
 * The three sources are mutually exclusive by conditional_logic so an
 * editor is never looking at fields that don't apply to their choice:
 * flip "Pick posts manually" on and the relationship field appears, the
 * category field disappears (and vice versa).
 */

add_action('acf/init', function () {
    acf_add_local_field_group(array(
        'key' => 'group_news_slider_block',
        'title' => 'News Slider Block',
        'fields' => array(
            array(
                'key' => 'field_news_slider_title',
                'label' => 'Title',
                'name' => 'title',
                'type' => 'text',
                'default_value' => 'Latest News',
            ),
            array(
                'key' => 'field_news_slider_use_selected',
                'label' => 'Pick posts manually',
                'name' => 'use_selected_posts',
                'type' => 'true_false',
                'instructions' => 'Off: posts come from the category filter below, or the site\'s latest posts if that\'s empty too.',
                'ui' => 1,
            ),
            array(
                'key' => 'field_news_slider_selected_posts',
                'label' => 'Selected Posts',
                'name' => 'selected_posts',
                'type' => 'relationship',
                'instructions' => 'Order here is the display order (drag to reorder).',
                'post_type' => array('post'),
                'filters' => array('search', 'post_type'),
                'return_format' => 'id',
                'conditional_logic' => array(
                    array(
                        array(
                            'field' => 'field_news_slider_use_selected',
                            'operator' => '==',
                            'value' => '1',
                        ),
                    ),
                ),
            ),
            array(
                'key' => 'field_news_slider_categories',
                'label' => 'Categories',
                'name' => 'selected_categories',
                'type' => 'taxonomy',
                'instructions' => 'Leave empty to fall back to the latest posts site-wide.',
                'taxonomy' => 'category',
                'field_type' => 'multi_select',
                'return_format' => 'id',
                'add_term' => 0,
                'save_terms' => 0,
                'load_terms' => 0,
                'conditional_logic' => array(
                    array(
                        array(
                            'field' => 'field_news_slider_use_selected',
                            'operator' => '!=',
                            'value' => '1',
                        ),
                    ),
                ),
            ),
            array(
                'key' => 'field_news_slider_count',
                'label' => 'Number of posts',
                'name' => 'posts_count',
                'type' => 'number',
                'instructions' => 'Only applies to the category / latest-posts fallbacks — manual selection shows exactly what you picked.',
                'default_value' => 6,
                'min' => 1,
                'max' => 12,
                'conditional_logic' => array(
                    array(
                        array(
                            'field' => 'field_news_slider_use_selected',
                            'operator' => '!=',
                            'value' => '1',
                        ),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/news-slider-block',
                ),
            ),
        ),
    ));
});
