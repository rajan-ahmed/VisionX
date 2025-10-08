<?php
/**
 * The template for displaying all pages
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php
    while ( have_posts() ) :
        the_post();

        the_content(); // ✅ Must have this for Elementor
    endwhile;
    ?>
</main>

<?php
get_footer();
