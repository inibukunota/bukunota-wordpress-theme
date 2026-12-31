<?php
/**
 * Front page broadsheet newspaper layout.
 *
 * @package bukunota-basic
 */

get_header();

$shown_ids = array();

// 1. Lead Story (sticky post if available, otherwise latest published post).
$sticky_posts = get_option( 'sticky_posts' );
$lead_args    = array(
	'posts_per_page'      => 1,
	'ignore_sticky_posts' => 1,
	'post_status'         => 'publish',
);
if ( ! empty( $sticky_posts ) && is_array( $sticky_posts ) ) {
	$lead_args['post__in'] = $sticky_posts;
}
$lead_query = new WP_Query( $lead_args );

if ( ! $lead_query->have_posts() ) {
	$lead_query = new WP_Query(
		array(
			'posts_per_page'      => 1,
			'ignore_sticky_posts' => 1,
			'post_status'         => 'publish',
		)
	);
}

$lead_post = null;
if ( $lead_query->have_posts() ) {
	$lead_query->the_post();
	$lead_post   = get_the_ID();
	$shown_ids[] = $lead_post;
	$lead_cat    = bukunota_get_primary_category( $lead_post );
	$lead_data   = array(
		'id'       => $lead_post,
		'title'    => get_the_title(),
		'link'     => get_permalink(),
		'excerpt'  => get_the_excerpt(),
		'date'     => get_the_date(),
		'author'   => get_the_author(),
		'cat'      => $lead_cat,
		'caption'  => get_the_post_thumbnail_caption(),
		'has_img'  => has_post_thumbnail(),
		'img_html' => get_the_post_thumbnail( $lead_post, 'large', array( 'loading' => 'eager' ) ),
		'readtime' => bukunota_reading_time( $lead_post ),
	);
	wp_reset_postdata();
}

// 2. Remaining recent posts for Briefs (left) & Reviews/Featured (right) & Archive row (bottom).
$recent_query = new WP_Query(
	array(
		'posts_per_page'      => 11,
		'post__not_in'        => $shown_ids,
		'ignore_sticky_posts' => 1,
		'post_status'         => 'publish',
	)
);

$recent_posts = array();
if ( $recent_query->have_posts() ) {
	while ( $recent_query->have_posts() ) {
		$recent_query->the_post();
		$pid            = get_the_ID();
		$shown_ids[]    = $pid;
		$recent_posts[] = array(
			'id'       => $pid,
			'title'    => get_the_title(),
			'link'     => get_permalink(),
			'excerpt'  => get_the_excerpt(),
			'date'     => get_the_date(),
			'readtime' => bukunota_reading_time( $pid ),
			'cat'      => bukunota_get_primary_category( $pid ),
			'has_img'  => has_post_thumbnail(),
			'img_html' => get_the_post_thumbnail( $pid, 'medium_large' ),
		);
	}
	wp_reset_postdata();
}

$brief_posts  = array_slice( $recent_posts, 0, 4 );
$right_posts  = array_slice( $recent_posts, 4, 3 );
$bottom_posts = array_slice( $recent_posts, 7, 4 );

// 3. Related bullet links under the Lead Story (same category if possible).
$related_posts = array();
if ( ! empty( $lead_data['cat'] ) ) {
	$rel_query = new WP_Query(
		array(
			'posts_per_page'      => 3,
			'cat'                 => $lead_data['cat']->term_id,
			'post__not_in'        => array( $lead_data['id'] ),
			'ignore_sticky_posts' => 1,
			'post_status'         => 'publish',
		)
	);
	if ( $rel_query->have_posts() ) {
		while ( $rel_query->have_posts() ) {
			$rel_query->the_post();
			$related_posts[] = array(
				'title' => get_the_title(),
				'link'  => get_permalink(),
			);
		}
		wp_reset_postdata();
	}
}

// 4. Sisipan Khas (Evergreen Supplement Band).
$sisipan_heading  = get_theme_mod( 'bn_sisipan_heading', 'Sisipan Khas · Panduan Pilihan' );
$sisipan_cat_slug = get_theme_mod( 'bn_sisipan_category', '' );
$sisipan_args     = array(
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => 1,
	'post_status'         => 'publish',
);
if ( ! empty( $sisipan_cat_slug ) ) {
	$sisipan_args['category_name'] = $sisipan_cat_slug;
} else {
	$sisipan_args['post__not_in'] = array_slice( $shown_ids, 0, 8 );
}
$sisipan_query = new WP_Query( $sisipan_args );
?>

<?php if ( ! empty( $lead_data ) ) : ?>
	<section class="frontpage-grid" aria-label="<?php esc_attr_e( 'Berita Utama', 'bukunota-basic' ); ?>">

		<!-- LEFT COLUMN: TERKINI / BRIEFS -->
		<div class="col-briefs">
			<div class="section-bar-heading">
				<span class="kicker"><?php esc_html_e( 'Terkini · Ringkas', 'bukunota-basic' ); ?></span>
				<span class="dateline"><?php esc_html_e( 'Muka 1', 'bukunota-basic' ); ?></span>
			</div>

			<?php foreach ( $brief_posts as $item ) : ?>
				<article class="brief-item">
					<a href="<?php echo esc_url( $item['link'] ); ?>" class="story-link">
						<?php if ( $item['cat'] ) : ?>
							<div class="kicker"><?php echo esc_html( $item['cat']->name ); ?></div>
						<?php endif; ?>
						<h2 class="story-headline"><?php echo esc_html( $item['title'] ); ?></h2>
						<p class="story-excerpt"><?php echo esc_html( $item['excerpt'] ); ?></p>
						<div class="dateline" style="margin-block-start: 0.35rem;">
							<?php echo esc_html( $item['date'] ); ?> &middot; <?php echo esc_html( sprintf( __( '%d min bacaan', 'bukunota-basic' ), $item['readtime'] ) ); ?>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>

		<!-- CENTER COLUMN: LEAD STORY -->
		<div class="col-lead">
			<article class="lead-story">
				<a href="<?php echo esc_url( $lead_data['link'] ); ?>" class="story-link">
					<div class="section-bar-heading" style="border-block-start: 0; padding-block-start: 0;">
						<span class="kicker">
							<?php
							echo esc_html(
								$lead_data['cat']
									? $lead_data['cat']->name . ' · ' . __( 'Laporan Utama', 'bukunota-basic' )
									: __( 'Laporan Utama', 'bukunota-basic' )
							);
							?>
						</span>
						<span class="dateline"><?php echo esc_html( $lead_data['date'] ); ?></span>
					</div>

					<h2 class="story-headline"><?php echo esc_html( $lead_data['title'] ); ?></h2>

					<p class="lead-deck"><?php echo esc_html( $lead_data['excerpt'] ); ?></p>

					<?php if ( $lead_data['has_img'] ) : ?>
						<figure class="story-figure">
							<?php echo $lead_data['img_html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php if ( $lead_data['caption'] ) : ?>
								<figcaption class="story-caption"><?php echo esc_html( $lead_data['caption'] ); ?></figcaption>
							<?php endif; ?>
						</figure>
					<?php endif; ?>
				</a>

				<div class="dateline lead-byline">
					<?php esc_html_e( 'Oleh', 'bukunota-basic' ); ?>
					<strong><?php echo esc_html( $lead_data['author'] ); ?></strong>
					&middot; <?php echo esc_html( $lead_data['date'] ); ?>
					&middot; <?php echo esc_html( sprintf( __( '%d min bacaan', 'bukunota-basic' ), $lead_data['readtime'] ) ); ?>
				</div>

				<?php if ( ! empty( $related_posts ) ) : ?>
					<div>
						<div class="kicker"><?php esc_html_e( 'Liputan Berkaitan', 'bukunota-basic' ); ?></div>
						<ul class="related-briefs">
							<?php foreach ( $related_posts as $rel ) : ?>
								<li>
									<a href="<?php echo esc_url( $rel['link'] ); ?>"><?php echo esc_html( $rel['title'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</article>
		</div>

		<!-- RIGHT COLUMN: PILIHAN & ULASAN -->
		<div class="col-reviews">
			<div class="section-bar-heading">
				<span class="kicker"><?php esc_html_e( 'Pilihan & Ulasan', 'bukunota-basic' ); ?></span>
				<span class="dateline"><?php esc_html_e( 'Seterusnya', 'bukunota-basic' ); ?></span>
			</div>

			<?php foreach ( $right_posts as $idx => $item ) : ?>
				<article class="brief-item">
					<a href="<?php echo esc_url( $item['link'] ); ?>" class="story-link">
						<?php if ( 0 === $idx && $item['has_img'] ) : ?>
							<figure class="story-figure" style="margin-block-end: 0.65rem;">
								<?php echo $item['img_html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</figure>
						<?php endif; ?>
						<?php if ( $item['cat'] ) : ?>
							<div class="kicker"><?php echo esc_html( $item['cat']->name ); ?></div>
						<?php endif; ?>
						<h2 class="story-headline"><?php echo esc_html( $item['title'] ); ?></h2>
						<p class="story-excerpt"><?php echo esc_html( $item['excerpt'] ); ?></p>
						<div class="dateline" style="margin-block-start: 0.35rem;"><?php echo esc_html( $item['date'] ); ?></div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- SISIPAN KHAS (EVERGREEN SUPPLEMENT BOX) -->
	<?php if ( $sisipan_query->have_posts() ) : ?>
		<section class="sisipan-band" aria-label="<?php echo esc_attr( $sisipan_heading ); ?>">
			<div class="sisipan-header">
				<div>
					<div class="kicker"><?php esc_html_e( 'Sisipan Khas · Arkib Evergreen', 'bukunota-basic' ); ?></div>
					<h2 class="sisipan-title"><?php echo esc_html( $sisipan_heading ); ?></h2>
				</div>
				<?php if ( ! empty( $sisipan_cat_slug ) ) : ?>
					<?php $sisipan_term = get_category_by_slug( $sisipan_cat_slug ); ?>
					<?php if ( $sisipan_term ) : ?>
						<a class="dateline" href="<?php echo esc_url( get_category_link( $sisipan_term->term_id ) ); ?>" style="font-weight: 700; text-decoration: none;">
							<?php esc_html_e( 'Lihat semua', 'bukunota-basic' ); ?> &rarr;
						</a>
					<?php endif; ?>
				<?php endif; ?>
			</div>

			<div class="sisipan-grid">
				<?php while ( $sisipan_query->have_posts() ) : $sisipan_query->the_post(); ?>
					<article class="sisipan-item">
						<a href="<?php the_permalink(); ?>" class="story-link">
							<?php bukunota_the_kicker( get_the_ID(), false ); ?>
							<h3 class="story-headline"><?php the_title(); ?></h3>
							<p class="story-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						</a>
					</article>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- LOWER 4-COLUMN ARCHIVE ROW -->
	<?php if ( ! empty( $bottom_posts ) ) : ?>
		<section aria-label="<?php esc_attr_e( 'Lebih Banyak Di BukuNota', 'bukunota-basic' ); ?>">
			<div class="section-bar-heading">
				<span class="kicker"><?php esc_html_e( 'Lebih Banyak Di BukuNota', 'bukunota-basic' ); ?></span>
				<span class="dateline"><?php esc_html_e( 'Arkib Terkini', 'bukunota-basic' ); ?></span>
			</div>

			<div class="secondary-grid">
				<?php foreach ( $bottom_posts as $item ) : ?>
					<article class="secondary-item">
						<a href="<?php echo esc_url( $item['link'] ); ?>" class="story-link">
							<?php if ( $item['cat'] ) : ?>
								<div class="kicker"><?php echo esc_html( $item['cat']->name ); ?></div>
							<?php endif; ?>
							<h3 class="story-headline" style="font-size: 1.05rem; margin-block-start: 0.25rem;"><?php echo esc_html( $item['title'] ); ?></h3>
							<div class="dateline" style="margin-block-start: 0.4rem;"><?php echo esc_html( $item['date'] ); ?></div>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

<?php else : ?>
	<article class="entry">
		<h1 class="entry-title"><?php esc_html_e( 'Nothing found', 'bukunota-basic' ); ?></h1>
		<p><?php esc_html_e( 'There are no posts to display yet.', 'bukunota-basic' ); ?></p>
	</article>
<?php endif; ?>

<?php get_footer(); ?>
