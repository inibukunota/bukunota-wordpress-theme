<?php
/**
 * BukuNota Newspaper Block Theme functions.
 *
 * @package bukunota-basic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets up minimal theme supports required by the Block Theme.
 */
function bukunota_basic_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'bukunota_basic_setup' );

/**
 * Enqueues the theme stylesheet on the front end.
 */
function bukunota_basic_assets() {
	wp_enqueue_style(
		'bukunota-basic-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'bukunota_basic_assets' );
