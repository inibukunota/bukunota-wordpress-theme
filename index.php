<?php
/**
 * Main fallback template / blog archive grid.
 *
 * @package bukunota-basic
 */

get_header();
?>

<?php if ( have_posts() ) : ?>

	<header class="archive-header">
		<div class="kicker"><?php esc_html_e( 'Arkib Berita', 'bukunota-basic' ); ?></div>
		<h1 class="archive-title">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} else {
				bloginfo( 'name' );
			}
			?>
		</h1>
	</header>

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
	<article class="entry">
		<h1 class="entry-title"><?php esc_html_e( 'Nothing found', 'bukunota-basic' ); ?></h1>
		<p><?php esc_html_e( 'There are no posts to display.', 'bukunota-basic' ); ?></p>
		<?php get_search_form(); ?>
	</article>
<?php endif; ?>

<?php get_footer(); ?>
