<?php
/**
 * Template Name: Blocks
 *
 * Demonstrates the block-based path: content is whatever the editor
 * stacked in the Gutenberg editor (Timeline block, core blocks, ...) and
 * comes out through the standard the_content() filter chain, as opposed
 * to page-flexible-content.php's direct get_field() read.
 */

get_header();
?>

<main>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <header class="container">
            <h1><?php the_title(); ?></h1>
        </header>

        <?php the_content(); ?>
    <?php endwhile; endif; ?>
</main>

<?php
get_footer();
