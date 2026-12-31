<?php
/**
 * Search results template.
 *
 * @package bukunota-basic
 */

get_header();
?>

<header class="archive-header">
	<div class="kicker"><?php esc_html_e( 'Carian Arkib', 'bukunota-basic' ); ?></div>
	<h1 class="archive-title">
		<?php
		printf(
			/* translators: %s: search query */
			esc_html__( 'Keputusan carian: "%s"', 'bukunota-basic' ),
			esc_html( get_search_query() )
		);
		?>
	</h1>
	<div style="margin-block-start: 1rem;">
		<?php get_search_form(); ?>
	</div>
</header>

<?php if ( have_posts() ) : ?>
	<div class="archive-grid">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'archive-card' ); ?>>
				<a href="<?php the_permalink(); ?>" class="story-link">
					<?php bukunota_the_kicker( get_the_ID(), false ); ?>
					<h2 class="story-headline"><?php the_title(); ?></h2>
					<p class="story-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<div class="dateline" style="margin-block-start: 0.45rem;">
						<?php echo esc_html( get_the_date() ); ?>
					</div>
				</a>
			</article>
		<?php endwhile; ?>
	</div>

	<nav class="pagination" aria-label="<?php esc_attr_e( 'Posts navigation', 'bukunota-basic' ); ?>">
		<?php
		the_posts_pagination(
			array(
				'prev_text' => '&larr; ' . __( 'Sebelumnya', 'bukunota-basic' ),
				'next_text' => __( 'Seterusnya', 'bukunota-basic' ) . ' &rarr;',
			)
		);
		?>
	</nav>
<?php else : ?>
	<p><?php esc_html_e( 'Maaf, tiada artikel sepadan dengan carian anda. Sila cuba kata kunci lain.', 'bukunota-basic' ); ?></p>
<?php endif; ?>

<?php get_footer(); ?>
