<?php
/**
 * Newspaper article sidebar column.
 *
 * @package bukunota-basic
 */

$bn_exclude = is_singular() ? array( get_the_ID() ) : array();
$bn_recent  = new WP_Query(
	array(
		'posts_per_page'      => 5,
		'post__not_in'        => $bn_exclude,
		'ignore_sticky_posts' => 1,
		'post_status'         => 'publish',
	)
);
?>
<aside class="article-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'bukunota-basic' ); ?>">
	<div class="sidebar-box">
		<div class="kicker" style="margin-block-end: 0.5rem;"><?php esc_html_e( 'Cari Arkib', 'bukunota-basic' ); ?></div>
		<?php get_search_form(); ?>
	</div>

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php endif; ?>

	<?php if ( $bn_recent->have_posts() ) : ?>
		<section class="widget">
			<h2 class="widget-title"><?php esc_html_e( 'Bacaan Seterusnya', 'bukunota-basic' ); ?></h2>
			<ul class="sidebar-list">
				<?php while ( $bn_recent->have_posts() ) : $bn_recent->the_post(); ?>
					<li>
						<a href="<?php the_permalink(); ?>" class="story-link">
							<div class="story-headline"><?php the_title(); ?></div>
							<div class="dateline" style="margin-block-start: 0.2rem;">
								<?php
								$c = bukunota_get_primary_category();
								echo esc_html( ( $c ? $c->name . ' · ' : '' ) . get_the_date() );
								?>
							</div>
						</a>
					</li>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			</ul>
		</section>
	<?php endif; ?>
</aside>
