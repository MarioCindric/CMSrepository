<?php

if ( ! function_exists( 'inicijaliziraj_temu' ) ) {
    function inicijaliziraj_temu() {

        add_theme_support( 'post-thumbnails' );

        register_nav_menus( array(
            'glavni-menu'   => "Glavni navigacijski izbornik",
            'sporedni-menu' => "Izbornik u podnožju",
        ) );

        add_theme_support(
            'custom-background',
            apply_filters(
                'test_custom_background_args',
                array(
                    'default-color' => 'ffffff',
                    'default-image' => '',
                )
            )
        );

        add_theme_support( 'customize-selective-refresh-widgets' );
    }
}
add_action( 'after_setup_theme', 'inicijaliziraj_temu' );

function aktiviraj_sidebar() {
    register_sidebar(
        array(
            'name'          => "Glavni sidebar",
            'id'            => 'glavni-sidebar',
            'description'   => "Glavni sidebar",
            'before_widget' => '<div class="widget-content">',
            'after_widget'  => "</div>",
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        )
    );
}
function vuv_footer_sidebars() {

    register_sidebar(array(
        'name' => 'Footer sidebar 1',
        'id' => 'footer-sidebar1',
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => 'Footer sidebar 2',
        'id' => 'footer-sidebar2',
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => 'Footer sidebar 3',
        'id' => 'footer-sidebar3',
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ));

    register_sidebar(array(
        'name' => 'Footer sidebar 4',
        'id' => 'footer-sidebar4',
        'before_widget' => '<div class="footer-widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ));
}

add_action('widgets_init', 'vuv_footer_sidebars');


add_action( 'widgets_init', 'aktiviraj_sidebar' );

function ucitaj_glavni_css() {
    wp_enqueue_style( 'glavni-css', get_template_directory_uri() . '/style.css' );
}
add_action( 'wp_enqueue_scripts', 'ucitaj_glavni_css' );

function ucitaj_glavni_js() {
    wp_enqueue_script( 'glavni-js', get_template_directory_uri().'/js/skripta.js', array( 'jquery' ), true );
}
add_action( 'wp_enqueue_scripts', 'ucitaj_glavni_js', 1 );

require_once get_template_directory() . '/class-wp-bootstrap-navwalker.php';



?>
