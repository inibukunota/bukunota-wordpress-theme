<?php
/**
 * Header template with traditional broadsheet masthead.
 *
 * @package bukunota-basic
 */

$bn_edition     = get_theme_mod( 'bn_edition_label', 'EDISI MALAYSIA' );
$bn_left_kick   = get_theme_mod( 'bn_ear_left_kicker', 'Edisi Digital' );
$bn_left_title  = get_theme_mod( 'bn_ear_left_title', 'Info Terkini' );
$bn_right_kick  = get_theme_mod( 'bn_ear_right_kicker', 'Sisipan Khas' );
$bn_right_title = get_theme_mod( 'bn_ear_right_title', 'Panduan & Arkib' );
$bn_domain      = wp_parse_url( home_url(), PHP_URL_HOST );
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

<a class="skip-link screen-reader-text" href="#primary">
	<?php esc_html_e( 'Skip to content', 'bukunota-basic' ); ?>
</a>

<div class="newspaper-shell">
	<div class="utility-strip">
		<span><strong><?php echo esc_html( $bn_edition ); ?></strong></span>
		<span><?php echo esc_html( wp_date( 'l, j F Y' ) ); ?></span>
		<span><?php echo esc_html( $bn_domain ? strtoupper( $bn_domain ) : get_bloginfo( 'name' ) ); ?></span>
	</div>

	<header class="site-header" role="banner">
		<div class="masthead-grid">
			<div class="masthead-ear masthead-ear-left" aria-hidden="true">
				<div class="masthead-ear-kicker"><?php echo esc_html( $bn_left_kick ); ?></div>
				<div class="masthead-ear-title"><?php echo esc_html( $bn_left_title ); ?></div>
				<div class="masthead-ear-meta"><?php echo esc_html( wp_date( 'j M Y' ) ); ?></div>
			</div>

			<div class="masthead-center">
				<?php if ( has_custom_logo() ) : ?>
					<div class="site-logo-link"><?php the_custom_logo(); ?></div>
				<?php endif; ?>

				<?php if ( is_front_page() && is_home() ) : ?>
					<h1 class="site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</h1>
				<?php else : ?>
					<p class="site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</p>
				<?php endif; ?>

				<div class="masthead-ornament" aria-hidden="true">
					<span>&#10022;</span>
					<span><?php echo esc_html( $bn_edition ); ?></span>
					<span>&#10022;</span>
				</div>

				<?php if ( get_bloginfo( 'description' ) ) : ?>
					<p class="site-description"><?php bloginfo( 'description' ); ?></p>
				<?php endif; ?>
			</div>

			<div class="masthead-ear masthead-ear-right" aria-hidden="true">
				<div class="masthead-ear-kicker"><?php echo esc_html( $bn_right_kick ); ?></div>
				<div class="masthead-ear-title"><?php echo esc_html( $bn_right_title ); ?></div>
				<div class="masthead-ear-meta"><?php echo esc_html( number_format_i18n( wp_count_posts()->publish ) . ' ' . __( 'artikel', 'bukunota-basic' ) ); ?></div>
			</div>
		</div>

		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary Menu', 'bukunota-basic' ); ?>">
			<div class="nav-bar-inner">
				<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="primary-menu">
					<span aria-hidden="true">&#9776;</span>
					<span><?php esc_html_e( 'Menu', 'bukunota-basic' ); ?></span>
				</button>
			</div>

			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => 'bukunota_fallback_primary_menu',
				)
			);
			?>
		</nav>
	</header>

	<main id="primary" class="site-main" role="main">
<?php
/**
 * Fallback menu listing top categories if no Primary Menu is assigned yet.
 */
function bukunota_fallback_primary_menu() {
	echo '<ul id="primary-menu" class="primary-menu">';
	echo '<li' . ( is_front_page() ? ' class="current-menu-item"' : '' ) . '><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Utama', 'bukunota-basic' ) . '</a></li>';
	$categories = get_categories(
		array(
			'orderby' => 'count',
			'order'   => 'DESC',
			'number'  => 6,
		)
	);
	foreach ( $categories as $cat ) {
		echo '<li><a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
	}
	echo '</ul>';
}
