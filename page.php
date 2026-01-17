<?php
/**
 * Page Template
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

        <article id="post-<?php the_ID(); ?>" <?php post_class('page-content section'); ?>>
            <div class="container">
                <header class="entry-header text-center mb-32">
                    <h1><?php the_title(); ?></h1>
                </header>

                <div class="entry-content">
                    <?php
                    the_content();

                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'colorist'),
                        'after' => '</div>',
                    ));
                    ?>
                </div>

                <?php
                // If it's the contact page, show the contact form
                if (is_page('contact') || get_post_field('post_name') === 'contact') {
                    get_template_part('template-parts/contact-form');
                }

                // If it's the sign-up page, show the sign-up form
                if (is_page('sign-up') || get_post_field('post_name') === 'sign-up') {
                    get_template_part('template-parts/signup-form');
                }
                ?>
            </div>
        </article>

        <?php
    }
    ?>
</main>

<?php
get_footer();

