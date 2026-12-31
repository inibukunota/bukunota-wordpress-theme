<?php
/**
 * Main template.
 */

get_header();
?>

<?php if ( have_posts() ) : ?>

    <?php while ( have_posts() ) : the_post(); ?>

        <article <?php post_class( 'entry' ); ?>>
            <?php if ( is_singular() ) : ?>
                <h1 class="entry-title"><?php the_title(); ?></h1>
            <?php else : ?>
                <h2 class="entry-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
            <?php endif; ?>

            <div class="entry-meta">
                <?php echo esc_html( get_the_date() ); ?>
            </div>

            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'large' ); ?>
            <?php endif; ?>

            <div class="entry-content">
                <?php
                if ( is_singular() ) {
                    the_content();
                } else {
                    the_excerpt();
                }
                ?>
            </div>
        </article>

    <?php endwhile; ?>

    <?php if ( ! is_singular() ) : ?>
        <nav class="pagination" aria-label="<?php esc_attr_e( 'Posts navigation', 'bukunota-basic' ); ?>">
            <?php the_posts_pagination(); ?>
        </nav>
    <?php endif; ?>

<?php else : ?>

    <article class="entry">
        <h1 class="entry-title"><?php esc_html_e( 'Nothing found', 'bukunota-basic' ); ?></h1>
        <p><?php esc_html_e( 'There are no posts to display.', 'bukunota-basic' ); ?></p>
    </article>

<?php endif; ?>

<?php get_footer(); ?>
