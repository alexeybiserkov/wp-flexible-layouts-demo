<?php
/**
 * Fields registered directly in PHP (acf_add_local_field_group), as
 * opposed to the JSON approach used for the flexible-content group. Both
 * are valid ACF "local" field storage — I reach for PHP when a field
 * group is simple enough to read as code and I want it in the same
 * file/PR as the block that consumes it; I reach for JSON (see
 * /acf-json) when a non-dev is expected to tweak choices from the ACF
 * admin UI and I want `acf-json` to pick the change back up into
 * version control.
 *
 * This one backs the Timeline block: a single repeater rendered three
 * different ways depending on an editor-facing "Design Variant" toggle.
 */

add_action('acf/init', function () {
    acf_add_local_field_group(array(
        'key' => 'group_timeline_block',
        'title' => 'Timeline Block',
        'fields' => array(
            array(
                'key' => 'field_timeline_title',
                'label' => 'Title',
                'name' => 'title',
                'type' => 'wysiwyg',
                'tabs' => 'visual',
                'toolbar' => 'basic',
            ),
            array(
                'key' => 'field_timeline_variant',
                'label' => 'Design Variant',
                'name' => 'variant',
                'type' => 'button_group',
                'instructions' => 'Controls layout only — content below is shared across all three.',
                'choices' => array(
                    'sticky_scroll' => 'Sticky scroll',
                    'stacked_cards' => 'Stacked cards',
                    'accented_headline' => 'Accented headline',
                ),
                'default_value' => 'sticky_scroll',
                'return_format' => 'value',
            ),
            array(
                'key' => 'field_timeline_steps',
                'label' => 'Steps',
                'name' => 'steps',
                'type' => 'repeater',
                'layout' => 'row',
                'min' => 1,
                'button_label' => 'Add Step',
                'sub_fields' => array(
                    array(
                        'key' => 'field_timeline_step_number',
                        'label' => 'Number',
                        'name' => 'number',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_timeline_step_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_timeline_step_text',
                        'label' => 'Text',
                        'name' => 'text',
                        'type' => 'wysiwyg',
                        'tabs' => 'visual',
                        'toolbar' => 'basic',
                    ),
                    array(
                        'key' => 'field_timeline_step_color',
                        'label' => 'Accent Color',
                        'name' => 'accent_color',
                        'type' => 'color_picker',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/timeline-block',
                ),
            ),
        ),
    ));
});
