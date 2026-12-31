<?php
/**
 * Header.
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <h1 class="site-title"><?php bloginfo( 'name' ); ?></h1>
    </a>

    <?php if ( get_bloginfo( 'description' ) ) : ?>
        <p class="site-description"><?php bloginfo( 'description' ); ?></p>
    <?php endif; ?>

    <?php
    wp_nav_menu(
        array(
            'theme_location' => 'primary',
            'fallback_cb'    => false,
        )
    );
    ?>
</header>

<main class="site-main">
