<?php
/**
 * Single article reading template.
 *
 * @package bukunota-basic
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
	<?php $bn_cat = bukunota_get_primary_category(); ?>

	<div class="article-topbar">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="back-link">
			&larr; <?php esc_html_e( 'Kembali ke Muka Hadapan', 'bukunota-basic' ); ?>
		</a>
		<?php if ( $bn_cat ) : ?>
			<span class="dateline">
				<?php esc_html_e( 'Bahagian:', 'bukunota-basic' ); ?>
				<a href="<?php echo esc_url( get_category_link( $bn_cat->term_id ) ); ?>" style="color: var(--paper-ink); font-weight: 700; text-decoration: none;">
					<?php echo esc_html( $bn_cat->name ); ?>
				</a>
			</span>
		<?php endif; ?>
	</div>

	<div class="article-layout">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'article-main' ); ?>>
			<?php bukunota_the_kicker( get_the_ID(), true ); ?>

			<h1 class="entry-title"><?php the_title(); ?></h1>

			<?php if ( has_excerpt() ) : ?>
				<p class="entry-deck"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>

			<div class="entry-meta">
				<span>
					<?php esc_html_e( 'Oleh', 'bukunota-basic' ); ?>
					<strong><?php the_author(); ?></strong>
				</span>
				<span>
					<?php echo esc_html( get_the_date() ); ?>
					&middot;
					<?php echo esc_html( sprintf( __( '%d min bacaan', 'bukunota-basic' ), bukunota_reading_time() ) ); ?>
				</span>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="story-figure">
					<?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?>
					<?php if ( get_the_post_thumbnail_caption() ) : ?>
						<figcaption class="story-caption"><?php echo esc_html( get_the_post_thumbnail_caption() ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<div class="entry-content has-dropcap">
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
			$tags_list = get_the_tag_list( '', ' ' );
			if ( $tags_list ) :
				?>
				<div class="entry-tags">
					<strong><?php esc_html_e( 'Topik:', 'bukunota-basic' ); ?></strong>
					<?php echo $tags_list; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>

			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span class="post-nav-label">&larr; ' . esc_html__( 'Artikel Sebelumnya', 'bukunota-basic' ) . '</span>%title',
					'next_text' => '<span class="post-nav-label">' . esc_html__( 'Artikel Seterusnya', 'bukunota-basic' ) . ' &rarr;</span>%title',
				)
			);
			?>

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
