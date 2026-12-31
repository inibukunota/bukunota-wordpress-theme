<?php
/**
 * Footer colophon template.
 *
 * @package bukunota-basic
 */

?>
	</main>

	<footer class="site-footer" role="contentinfo">
		<div>
			<strong><?php bloginfo( 'name' ); ?></strong>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				&middot; <?php bloginfo( 'description' ); ?>
			<?php endif; ?>
			<br>
			&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>
		</div>

		<?php
		if ( has_nav_menu( 'footer' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'menu_class'     => 'footer-menu',
					'container'      => false,
					'depth'          => 1,
				)
			);
		}
		?>
	</footer>
</div><!-- .newspaper-shell -->

<?php wp_footer(); ?>
</body>
</html>
