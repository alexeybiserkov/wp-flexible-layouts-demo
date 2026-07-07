<?php
/**
 * Render functions for the "sections" flexible-content layouts (fields:
 * /acf-json/group_story_block.json), used by the page-flexible-content.php
 * page template.
 */

function render_story_layout_quote(array $row): void {
    $image_url = $row['image'] ? wp_get_attachment_image_url($row['image'], 'medium') : null;
    ?>
    <div class="story-block__quote">
        <?php if ($image_url) : ?>
            <img class="story-block__quote-image" src="<?php echo esc_url($image_url); ?>" alt="">
        <?php endif; ?>
        <blockquote class="story-block__quote-text"><?php echo wp_kses_post($row['text']); ?></blockquote>
        <?php if ($row['author'] instanceof WP_User) : ?>
            <cite class="story-block__quote-author"><?php echo esc_html($row['author']->display_name); ?></cite>
        <?php endif; ?>
    </div>
    <?php
}

function render_story_layout_feature_list(array $row): void {
    ?>
    <div class="story-block__features">
        <div class="story-block__features-title"><?php echo wp_kses_post($row['title']); ?></div>
        <?php if (!empty($row['items'])) : ?>
            <ol class="story-block__features-list">
                <?php foreach ($row['items'] as $item) : ?>
                    <li><?php echo esc_html($item['text']); ?></li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
        <?php if (!empty($row['cta_button']) && !empty($row['cta_button']['url'])) : ?>
            <a class="btn" href="<?php echo esc_url($row['cta_button']['url']); ?>">
                <?php echo esc_html($row['cta_button']['title']); ?>
            </a>
        <?php endif; ?>
    </div>
    <?php
}

function render_story_sections(array $sections): void {
    $renderers = array(
        'quote' => 'render_story_layout_quote',
        'feature_list' => 'render_story_layout_feature_list',
    );

    foreach ($sections as $row) {
        $layout = $row['acf_fc_layout'];
        $renderer = $renderers[$layout] ?? null;
        if ($renderer) {
            $renderer($row);
        }
    }
}
