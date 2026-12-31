<?php
/**
 * 404 Not Found template.
 *
 * @package bukunota-basic
 */

get_header();
?>

<div class="article-layout">
	<section class="article-main">
		<div class="kicker"><?php esc_html_e( 'Ralat 404', 'bukunota-basic' ); ?></div>
		<h1 class="entry-title"><?php esc_html_e( 'Halaman tidak ditemui', 'bukunota-basic' ); ?></h1>
		<p class="entry-deck">
			<?php esc_html_e( 'Pautan yang anda cari mungkin telah dipindahkan atau dipadam. Cuba cari dalam arkib kami atau kembali ke muka hadapan.', 'bukunota-basic' ); ?>
		</p>

		<div style="margin-block: 1.5rem;">
			<?php get_search_form(); ?>
		</div>

		<p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="back-link">
				&larr; <?php esc_html_e( 'Kembali ke Muka Hadapan', 'bukunota-basic' ); ?>
			</a>
		</p>
	</section>

	<?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
