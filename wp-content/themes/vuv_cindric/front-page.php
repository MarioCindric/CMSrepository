<?php
/* Template Name: Naslovnica */
get_header();
?>

<div class="container mt-4">
    <div class="row">
        
        <div class="col-md-8">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) :
                    the_post();
                    the_title('<h1>', '</h1>');
                    the_content();
                endwhile;
            endif;
            ?>
        </div>

        <div class="col-md-4">
            <?php
            if ( is_active_sidebar('glavni-sidebar') ) {
                dynamic_sidebar('glavni-sidebar');
            }
            ?>
        </div>

    </div>
</div>

<?php get_footer(); ?>
