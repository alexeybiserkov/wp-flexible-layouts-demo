<?php
/**
 * Fallback template required by WordPress for every theme. Plain post/page
 * loop — no template hierarchy beyond this and the two page-* templates.
 */

get_header();
?>

<main class="container">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p><?php esc_html_e('Nothing found.', 'acf-demo-theme'); ?></p>
    <?php endif; ?>
</main>

<?php
get_footer();
