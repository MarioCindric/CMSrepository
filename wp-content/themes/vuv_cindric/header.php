<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">

        
            <?php bloginfo('name'); ?>
      

        

        <?php
        wp_nav_menu(array(
            'theme_location'    => 'glavni-menu',
            'depth'             => 2,
            'container'         => 'div',
            'container_class'   => 'collapse navbar-collapse',
            'container_id'      => 'mainNav',
            'menu_class'        => 'navbar-nav ms-auto',
            'fallback_cb'       => 'WP_Bootstrap_Navwalker::fallback',
            'walker'            => new WP_Bootstrap_Navwalker(),
        ));
        ?>

    </div>
</nav>
</header>
