<?php
/**
 * 404 Error Template
 *
 * @package Colorist
 */

get_header();
?>

<main id="main" class="site-main">
    <section class="section text-center">
        <div class="container">
            <h1 style="font-size: 8rem; color: var(--color-primary); margin-bottom: var(--spacing-16);">404</h1>
            <h2 style="margin-bottom: var(--spacing-24);">Page Not Found</h2>
            <p style="font-size: 1.125rem; margin-bottom: var(--spacing-32);">Sorry, the page you're looking for doesn't exist.</p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">Go Home</a>
        </div>
    </section>
</main>

<?php
get_footer();

