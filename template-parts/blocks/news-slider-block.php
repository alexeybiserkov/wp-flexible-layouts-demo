<?php
/**
 * Renders the News Slider block (fields: inc/acf/fields-news-slider.php).
 *
 * The point being demonstrated: a relationship field driving the query,
 * with two progressively looser fallbacks so the block never renders
 * empty just because an editor didn't fill anything in.
 *
 *   1. manual pick   -> WP_Query post__in, order preserved as picked
 *   2. category pick -> WP_Query category__in, newest first
 *   3. nothing set   -> WP_Query latest posts site-wide
 *
 * Slider behavior (prev/next buttons) is wired in
 * assets/js/blocks/news-slider-block.js, enqueued only when this block is
 * present — see the 'enqueue_script' entry in inc/acf/blocks.php.
 */

$title = get_field('title') ?: '';
$use_selected = (bool) get_field('use_selected_posts');
$selected_posts = get_field('selected_posts') ?: array();
$selected_categories = get_field('selected_categories') ?: array();
$posts_count = (int) (get_field('posts_count') ?: 6);

if ($use_selected && !empty($selected_posts)) {
    $query_args = array(
        'post_type' => 'post',
        'post__in' => $selected_posts,
        'orderby' => 'post__in',
        'posts_per_page' => -1,
    );
} elseif (!empty($selected_categories)) {
    $query_args = array(
        'post_type' => 'post',
        'category__in' => $selected_categories,
        'orderby' => 'date',
        'order' => 'DESC',
        'posts_per_page' => $posts_count,
    );
} else {
    $query_args = array(
        'post_type' => 'post',
        'orderby' => 'date',
        'order' => 'DESC',
        'posts_per_page' => $posts_count,
    );
}

$query = new WP_Query($query_args);
$block_id = 'news-slider-' . wp_unique_id();
?>
<section class="news-slider-block" id="<?php echo esc_attr($block_id); ?>">
    <div class="container">
        <div class="news-slider-block__header">
            <?php if ($title) : ?>
                <h2 class="news-slider-block__title"><?php echo esc_html($title); ?></h2>
            <?php endif; ?>
            <?php if ($query->have_posts()) : ?>
                <div class="news-slider-block__ctrls">
                    <button type="button" class="news-slider-block__ctrl" data-slider-prev aria-label="<?php esc_attr_e('Previous', 'acf-demo-theme'); ?>">&lsaquo;</button>
                    <button type="button" class="news-slider-block__ctrl" data-slider-next aria-label="<?php esc_attr_e('Next', 'acf-demo-theme'); ?>">&rsaquo;</button>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($query->have_posts()) : ?>
            <div class="news-slider-block__track js-news-slider" data-source="<?php echo esc_attr($use_selected && !empty($selected_posts) ? 'selected' : 'query'); ?>">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <article class="news-slider-block__card">
                        <?php if (has_post_thumbnail()) : ?>
                            <a class="news-slider-block__thumb" href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium'); ?>
                            </a>
                        <?php endif; ?>
                        <h3 class="news-slider-block__card-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <time class="news-slider-block__card-date"><?php echo esc_html(get_the_date()); ?></time>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <p class="news-slider-block__empty"><?php esc_html_e('No posts to show yet.', 'acf-demo-theme'); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php
wp_reset_postdata();
