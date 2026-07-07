<?php
/**
 * Renders the Timeline block (fields: /inc/acf/fields-timeline.php,
 * styles: /assets/css/blocks/timeline-block.css).
 *
 * All three design variants share the same data — only the wrapper
 * class and a couple of conditionals change — so branching happens
 * once, on output, instead of as three near-duplicate template files.
 * All three are pure CSS (no JS) — the "sticky scroll" variant relies on
 * `position: sticky`, not a scroll listener.
 */

$title = get_field('title') ?: '';
$variant = get_field('variant') ?: 'sticky_scroll';
$steps = get_field('steps') ?: array();
$block_id = 'timeline-' . wp_unique_id();
?>
<section
    class="timeline-block timeline-block--<?php echo esc_attr($variant); ?>"
    id="<?php echo esc_attr($block_id); ?>"
    style="--steps-count: <?php echo count($steps); ?>;"
>
    <?php if ($title) : ?>
        <div class="timeline-block__title <?php echo $variant === 'accented_headline' ? 'timeline-block__title--accent' : ''; ?>">
            <?php echo wp_kses_post($title); ?>
        </div>
    <?php endif; ?>

    <div class="timeline-block__steps js-timeline-steps" data-variant="<?php echo esc_attr($variant); ?>">
        <?php foreach ($steps as $step) : ?>
            <div
                class="timeline-block__step"
                <?php if ($step['accent_color']) : ?>style="--accent: <?php echo esc_attr($step['accent_color']); ?>;"<?php endif; ?>
            >
                <span class="timeline-block__step-number"><?php echo esc_html($step['number']); ?></span>
                <h3 class="timeline-block__step-title"><?php echo esc_html($step['title']); ?></h3>
                <div class="timeline-block__step-text"><?php echo wp_kses_post($step['text']); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
