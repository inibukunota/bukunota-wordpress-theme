<?php
/**
 * Theme functions and definitions.
 *
 * @package bukunota-basic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function bukunota_basic_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'bukunota-basic' ),
			'footer'  => __( 'Footer Menu', 'bukunota-basic' ),
		)
	);
}
add_action( 'after_setup_theme', 'bukunota_basic_setup' );

/**
 * Registers sidebar widget area.
 */
function bukunota_basic_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Article Sidebar', 'bukunota-basic' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Widgets displayed in the newspaper article sidebar.', 'bukunota-basic' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'bukunota_basic_widgets_init' );

/**
 * Enqueues theme stylesheet and navigation script.
 */
function bukunota_basic_assets() {
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'bukunota-basic-style',
		get_stylesheet_uri(),
		array(),
		$version
	);

	wp_enqueue_script(
		'bukunota-basic-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		$version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'bukunota_basic_assets' );

/**
 * Adds Customizer controls for masthead style, accent ink, paper tone, and Sisipan Khas.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function bukunota_basic_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'bukunota_newspaper_options',
		array(
			'title'       => __( 'BukuNota Newspaper', 'bukunota-basic' ),
			'priority'    => 30,
			'description' => __( 'Configure the traditional broadsheet masthead, ink, paper tone, and Sisipan Khas band.', 'bukunota-basic' ),
		)
	);

	$wp_customize->add_setting(
		'bn_masthead_style',
		array(
			'default'           => 'classic',
			'sanitize_callback' => 'bukunota_sanitize_masthead_style',
		)
	);
	$wp_customize->add_control(
		'bn_masthead_style',
		array(
			'label'   => __( 'Masthead Style', 'bukunota-basic' ),
			'section' => 'bukunota_newspaper_options',
			'type'    => 'select',
			'choices' => array(
				'classic'    => __( 'Klasik Serif', 'bukunota-basic' ),
				'broadsheet' => __( 'Old Broadsheet', 'bukunota-basic' ),
				'modern'     => __( 'Moden Editorial', 'bukunota-basic' ),
			),
		)
	);

	$wp_customize->add_setting(
		'bn_accent_color',
		array(
			'default'           => 'crimson',
			'sanitize_callback' => 'bukunota_sanitize_accent_color',
		)
	);
	$wp_customize->add_control(
		'bn_accent_color',
		array(
			'label'   => __( 'Accent Ink', 'bukunota-basic' ),
			'section' => 'bukunota_newspaper_options',
			'type'    => 'select',
			'choices' => array(
				'crimson' => __( 'Merah Editorial (Crimson)', 'bukunota-basic' ),
				'forest'  => __( 'Hijau Nusantara (Forest Green)', 'bukunota-basic' ),
				'ink'     => __( 'Hitam Klasik (B&W)', 'bukunota-basic' ),
			),
		)
	);

	$wp_customize->add_setting(
		'bn_paper_tone',
		array(
			'default'           => 'newsprint',
			'sanitize_callback' => 'bukunota_sanitize_paper_tone',
		)
	);
	$wp_customize->add_control(
		'bn_paper_tone',
		array(
			'label'   => __( 'Paper Tone', 'bukunota-basic' ),
			'section' => 'bukunota_newspaper_options',
			'type'    => 'select',
			'choices' => array(
				'newsprint' => __( 'Kertas Akhbar (Warm Newsprint)', 'bukunota-basic' ),
				'white'     => __( 'Putih Bersih (Clean White)', 'bukunota-basic' ),
			),
		)
	);

	$wp_customize->add_setting(
		'bn_edition_label',
		array(
			'default'           => 'EDISI MALAYSIA',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'bn_edition_label',
		array(
			'label'   => __( 'Edition Label (Top Left)', 'bukunota-basic' ),
			'section' => 'bukunota_newspaper_options',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'bn_ear_left_kicker',
		array(
			'default'           => 'Edisi Digital',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'bn_ear_left_kicker',
		array(
			'label'   => __( 'Left Ear Kicker', 'bukunota-basic' ),
			'section' => 'bukunota_newspaper_options',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'bn_ear_left_title',
		array(
			'default'           => 'Info Terkini',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'bn_ear_left_title',
		array(
			'label'   => __( 'Left Ear Title', 'bukunota-basic' ),
			'section' => 'bukunota_newspaper_options',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'bn_ear_right_kicker',
		array(
			'default'           => 'Sisipan Khas',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'bn_ear_right_kicker',
		array(
			'label'   => __( 'Right Ear Kicker', 'bukunota-basic' ),
			'section' => 'bukunota_newspaper_options',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'bn_ear_right_title',
		array(
			'default'           => 'Panduan & Arkib',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'bn_ear_right_title',
		array(
			'label'   => __( 'Right Ear Title', 'bukunota-basic' ),
			'section' => 'bukunota_newspaper_options',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'bn_sisipan_heading',
		array(
			'default'           => 'Sisipan Khas · Panduan Pilihan',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'bn_sisipan_heading',
		array(
			'label'   => __( 'Sisipan Khas Band Heading', 'bukunota-basic' ),
			'section' => 'bukunota_newspaper_options',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'bn_sisipan_category',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_title',
		)
	);
	$wp_customize->add_control(
		'bn_sisipan_category',
		array(
			'label'       => __( 'Sisipan Khas Category Slug (optional)', 'bukunota-basic' ),
			'description' => __( 'Enter a category slug (e.g. haji or panduan) to highlight evergreen posts in the boxed band. Leave blank to show recent posts.', 'bukunota-basic' ),
			'section'     => 'bukunota_newspaper_options',
			'type'        => 'text',
		)
	);
}
add_action( 'customize_register', 'bukunota_basic_customize_register' );

function bukunota_sanitize_masthead_style( $value ) {
	return in_array( $value, array( 'classic', 'broadsheet', 'modern' ), true ) ? $value : 'classic';
}

function bukunota_sanitize_accent_color( $value ) {
	return in_array( $value, array( 'crimson', 'forest', 'ink' ), true ) ? $value : 'crimson';
}

function bukunota_sanitize_paper_tone( $value ) {
	return in_array( $value, array( 'newsprint', 'white' ), true ) ? $value : 'newsprint';
}

/**
 * Adds selected newspaper variant classes to <body>.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function bukunota_basic_body_classes( $classes ) {
	$classes[] = 'bn-masthead-' . bukunota_sanitize_masthead_style( get_theme_mod( 'bn_masthead_style', 'classic' ) );
	$classes[] = 'bn-accent-' . bukunota_sanitize_accent_color( get_theme_mod( 'bn_accent_color', 'crimson' ) );
	$classes[] = 'bn-paper-' . bukunota_sanitize_paper_tone( get_theme_mod( 'bn_paper_tone', 'newsprint' ) );
	return $classes;
}
add_filter( 'body_class', 'bukunota_basic_body_classes' );

/**
 * Trims excerpt length to fit broadsheet columns cleanly.
 *
 * @param int $length Default length.
 * @return int
 */
function bukunota_basic_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}
	return 22;
}
add_filter( 'excerpt_length', 'bukunota_basic_excerpt_length', 20 );

/**
 * Clean ellipsis for trimmed excerpts.
 *
 * @param string $more Default more string.
 * @return string
 */
function bukunota_basic_excerpt_more( $more ) {
	if ( is_admin() ) {
		return $more;
	}
	return '&hellip;';
}
add_filter( 'excerpt_more', 'bukunota_basic_excerpt_more' );

/**
 * Returns the primary category object for a post.
 *
 * @param int|null $post_id Optional post ID.
 * @return WP_Term|null
 */
function bukunota_get_primary_category( $post_id = null ) {
	$categories = get_the_category( $post_id );
	if ( empty( $categories ) || is_wp_error( $categories ) ) {
		return null;
	}
	return $categories[0];
}

/**
 * Outputs a category kicker label for a post.
 *
 * @param int|null $post_id Optional post ID.
 * @param bool     $linked  Whether to link to the category archive.
 */
function bukunota_the_kicker( $post_id = null, $linked = false ) {
	$category = bukunota_get_primary_category( $post_id );
	if ( ! $category ) {
		return;
	}
	echo '<div class="kicker">';
	if ( $linked ) {
		echo '<a href="' . esc_url( get_category_link( $category->term_id ) ) . '">' . esc_html( $category->name ) . '</a>';
	} else {
		echo esc_html( $category->name );
	}
	echo '</div>';
}

/**
 * Estimates reading time in minutes.
 *
 * @param int|null $post_id Optional post ID.
 * @return int
 */
function bukunota_reading_time( $post_id = null ) {
	$content    = get_post_field( 'post_content', $post_id );
	$word_count = str_word_count( wp_strip_all_tags( (string) $content ) );
	return max( 1, (int) ceil( $word_count / 200 ) );
}
