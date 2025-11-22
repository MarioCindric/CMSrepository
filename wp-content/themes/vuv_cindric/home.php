<?php
get_header();
?>

<main class="container mt-4">

    <h1><?php single_post_title(); ?></h1>

    <?php
    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post();
            ?>

            <article class="post-preview mb-4">

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumb">
                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>" alt="">
                    </div>
                <?php endif; ?>

                <h2>
                    <a href="<?php echo get_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h2>

                <div class="meta">
                    <span><?php echo get_the_date(); ?></span> —
                    <span><?php echo get_the_author_link(); ?></span>
                </div>

                <p><?php echo get_the_excerpt(); ?></p>

            </article>

            <hr>

            <?php
        endwhile;
    endif;
    ?>

    <div class="pagination">
        <?php posts_nav_link(' | ', '« Prethodne objave', 'Sljedeće objave »'); ?>
    </div>

</main>

<?php get_footer(); ?>
