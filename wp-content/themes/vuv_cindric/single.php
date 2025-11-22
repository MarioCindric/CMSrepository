<?php get_header(); ?>

<main class="single-wrapper">

<?php
if ( have_posts() ) {
    while ( have_posts() ) {
        the_post();
        ?>

        <article class="single-post">

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="single-thumb">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>

            <h1><?php the_title(); ?></h1>

            <div class="single-content">
                <?php the_content(); ?>
            </div>

        </article>

        <?php
    }
}
?>

</main>

<?php get_footer(); ?>
