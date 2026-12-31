<?php
/**
 * Category, tag, author, and date archive template.
 *
 * @package bukunota-basic
 */

get_header();
?>

<header class="archive-header">
	<div class="kicker"><?php esc_html_e( 'Bahagian Arkib', 'bukunota-basic' ); ?></div>
	<h1 class="archive-title"><?php the_archive_title(); ?></h1>
	<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
</header>

<?php if ( have_posts() ) : ?>
	<div class="archive-grid">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'archive-card' ); ?>>
				<a href="<?php the_permalink(); ?>" class="story-link">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'medium_large' ); ?>
					<?php endif; ?>
					<?php bukunota_the_kicker( get_the_ID(), false ); ?>
					<h2 class="story-headline"><?php the_title(); ?></h2>
					<p class="story-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<div class="dateline" style="margin-block-start: 0.45rem;">
						<?php echo esc_html( get_the_date() ); ?> &middot; <?php echo esc_html( sprintf( __( '%d min bacaan', 'bukunota-basic' ), bukunota_reading_time() ) ); ?>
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
	<p><?php esc_html_e( 'Tiada artikel ditemui dalam bahagian ini.', 'bukunota-basic' ); ?></p>
	<?php get_search_form(); ?>
<?php endif; ?>

<?php get_footer(); ?>
