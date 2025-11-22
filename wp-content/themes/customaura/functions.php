<?php
//enqueing css and js
function mytheme_assets() {
    wp_enqueue_style('main-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'mytheme_assets');

//custom logo
function customauralogo_theme_setup() {

    add_theme_support('custom-logo', [
        'height'      => 120,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}

add_action('after_setup_theme', 'customauralogo_theme_setup');

//menus
function customauramenu_theme_setup() {

    // Enable menu support
    add_theme_support('menus');

    // Register theme menus
    register_nav_menus([
        'main_menu' => __('Main Menu', 'customaura'),
        'footer_menu' => __('Footer Menu', 'customaura'),
    ]);

    // existing theme supports
    add_theme_support('custom-logo');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'customauramenu_theme_setup');

// Customize the login logo
function custom_login_logo() {
    echo '<style type="text/css">
        #login h1 a {
            background-image: url(' . get_stylesheet_directory_uri() . '/assets/images/black-logo.png) !important;
            background-size: contain;
            width: 100%;
            height: 100px; /* adjust the height as necessary */
        }
    </style>';
}
add_action('login_head', 'custom_login_logo');