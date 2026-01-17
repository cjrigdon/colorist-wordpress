<?php
/**
 * Single Post Template
 *
 * @package Colorist
 */

get_header();
?>

<main id="main" class="site-main">
    <?php
    while (have_posts()) {
        the_post();
        ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class('section'); ?>>
            <div class="container-narrow">
                <header class="entry-header text-center mb-32">
                    <h1><?php the_title(); ?></h1>
                    <div class="entry-meta" style="color: var(--color-text-light); margin-top: var(--spacing-16);">
                        <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                        <?php if (get_the_author()): ?>
                            <span> by <?php the_author(); ?></span>
                        <?php endif; ?>
                    </div>
                </header>

                <?php if (has_post_thumbnail()): ?>
                    <div class="post-thumbnail" style="margin-bottom: var(--spacing-32);">
                        <?php the_post_thumbnail('large', array('style' => 'width: 100%; height: auto; border-radius: var(--border-radius);')); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php
                    the_content();

                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'colorist'),
                        'after' => '</div>',
                    ));
                    ?>
                </div>

                <footer class="entry-footer" style="margin-top: var(--spacing-32); padding-top: var(--spacing-32); border-top: 1px solid var(--color-bg-gray);">
                    <?php
                    $categories = get_the_category_list(', ');
                    $tags = get_the_tag_list('', ', ');
                    if ($categories) {
                        echo '<div style="margin-bottom: var(--spacing-8);"><strong>Categories:</strong> ' . $categories . '</div>';
                    }
                    if ($tags) {
                        echo '<div><strong>Tags:</strong> ' . $tags . '</div>';
                    }
                    ?>
                </footer>
            </div>
        </article>

        <?php
        // Previous/Next post navigation
        the_post_navigation(array(
            'prev_text' => '<span class="nav-subtitle">Previous:</span> <span class="nav-title">%title</span>',
            'next_text' => '<span class="nav-subtitle">Next:</span> <span class="nav-title">%title</span>',
        ));
    }
    ?>
</main>

<?php
get_footer();

