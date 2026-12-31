<?php
/**
 * Static page template.
 *
 * @package bukunota-basic
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
	<div class="article-layout">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'article-main' ); ?>>
			<div class="kicker"><?php bloginfo( 'name' ); ?></div>
			<h1 class="entry-title"><?php the_title(); ?></h1>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="story-figure">
					<?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?>
					<?php if ( get_the_post_thumbnail_caption() ) : ?>
						<figcaption class="story-caption"><?php echo esc_html( get_the_post_thumbnail_caption() ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<div class="entry-content">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . esc_html__( 'Halaman:', 'bukunota-basic' ),
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</article>

		<?php get_sidebar(); ?>
	</div>
<?php endwhile; ?>

<?php get_footer(); ?>
