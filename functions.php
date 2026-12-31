<?php
/**
 * Theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function bukunota_basic_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'bukunota-basic' ),
        )
    );
}
add_action( 'after_setup_theme', 'bukunota_basic_setup' );

function bukunota_basic_assets() {
    wp_enqueue_style(
        'bukunota-basic-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'bukunota_basic_assets' );
