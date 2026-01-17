<?php
/**
 * Default Content Template Part
 *
 * @package Colorist
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('section'); ?>>
    <div class="container-narrow">
        <header class="entry-header text-center mb-32">
            <?php
            if (is_singular()) {
                the_title('<h1>', '</h1>');
            } else {
                the_title('<h2><a href="' . esc_url(get_permalink()) . '">', '</a></h2>');
            }
            ?>
            <div class="entry-meta" style="color: var(--color-text-light); margin-top: var(--spacing-16);">
                <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                <?php if (get_the_author()): ?>
                    <span> by <?php the_author(); ?></span>
                <?php endif; ?>
            </div>
        </header>

        <?php if (has_post_thumbnail() && !is_singular()): ?>
            <div class="post-thumbnail" style="margin-bottom: var(--spacing-32);">
                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('large', array('style' => 'width: 100%; height: auto; border-radius: var(--border-radius);')); ?>
                </a>
            </div>
        <?php endif; ?>

        <div class="entry-content">
            <?php
            if (is_singular()) {
                the_content();
            } else {
                the_excerpt();
            }

            wp_link_pages(array(
                'before' => '<div class="page-links">' . esc_html__('Pages:', 'colorist'),
                'after' => '</div>',
            ));
            ?>
        </div>

        <?php if (!is_singular()): ?>
            <footer class="entry-footer" style="margin-top: var(--spacing-16);">
                <a href="<?php the_permalink(); ?>" class="btn btn-outline">Read More</a>
            </footer>
        <?php endif; ?>
    </div>
</article>

