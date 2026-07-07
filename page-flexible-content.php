<?php
/**
 * Template Name: Flexible Content
 *
 * Demonstrates the "sections" flexible-content field group (fields:
 * /acf-json/group_story_block.json) assigned directly to this page
 * template — no block involved. Editors pick "Flexible Content" as the
 * page template and get the flexible-content editor UI right on the page.
 */

get_header();

$sections = get_field('sections') ?: array();
?>

<main>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <header class="container">
            <h1><?php the_title(); ?></h1>
        </header>

        <section class="flexible-content">
            <div class="container">
                <?php render_story_sections($sections); ?>
            </div>
        </section>
    <?php endwhile; endif; ?>
</main>

<?php
get_footer();
