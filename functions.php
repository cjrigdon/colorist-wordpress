<?php
/**
 * Colorist Marketing Theme Functions
 *
 * @package Colorist
 */

/**
 * Theme Setup
 */
function colorist_theme_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'colorist'),
        'footer' => __('Footer Menu', 'colorist'),
    ));
}
add_action('after_setup_theme', 'colorist_theme_setup');

/**
 * Enqueue Styles and Scripts
 */
function colorist_enqueue_assets() {
    // Enqueue theme stylesheet
    wp_enqueue_style('colorist-style', get_stylesheet_uri(), array(), '1.0.0');

    // Enqueue theme JavaScript for mobile menu
    wp_enqueue_script('colorist-script', get_template_directory_uri() . '/js/theme.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'colorist_enqueue_assets');

/**
 * Register Widget Areas
 */
function colorist_widgets_init() {
    register_sidebar(array(
        'name' => __('Sidebar', 'colorist'),
        'id' => 'sidebar-1',
        'description' => __('Add widgets here.', 'colorist'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));

    register_sidebar(array(
        'name' => __('Footer Widget Area', 'colorist'),
        'id' => 'footer-1',
        'description' => __('Add widgets here for the footer.', 'colorist'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'colorist_widgets_init');

/**
 * Custom Excerpt Length
 */
function colorist_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'colorist_excerpt_length');

/**
 * Custom Excerpt More
 */
function colorist_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'colorist_excerpt_more');

/**
 * Contact Form Handler
 * This handles the contact form submission
 */
function colorist_handle_contact_form() {
    if (isset($_POST['colorist_contact_submit']) && wp_verify_nonce($_POST['colorist_contact_nonce'], 'colorist_contact_action')) {
        $name = sanitize_text_field($_POST['contact_name']);
        $email = sanitize_email($_POST['contact_email']);
        $subject = sanitize_text_field($_POST['contact_subject']);
        $message = sanitize_textarea_field($_POST['contact_message']);

        // Validate inputs
        if (empty($name) || empty($email) || empty($message)) {
            wp_redirect(add_query_arg('contact', 'error', wp_get_referer()));
            exit;
        }

        // Email to admin
        $to = get_option('admin_email');
        $email_subject = sprintf(__('Contact Form: %s', 'colorist'), $subject);
        $email_message = sprintf(
            __("Name: %s\nEmail: %s\nSubject: %s\n\nMessage:\n%s", 'colorist'),
            $name,
            $email,
            $subject,
            $message
        );
        $headers = array('Content-Type: text/plain; charset=UTF-8', 'From: ' . $name . ' <' . $email . '>');

        $sent = wp_mail($to, $email_subject, $email_message, $headers);

        if ($sent) {
            wp_redirect(add_query_arg('contact', 'success', wp_get_referer()));
        } else {
            wp_redirect(add_query_arg('contact', 'error', wp_get_referer()));
        }
        exit;
    }
}
add_action('admin_post_nopriv_colorist_contact', 'colorist_handle_contact_form');
add_action('admin_post_colorist_contact', 'colorist_handle_contact_form');

/**
 * Add custom body classes
 */
function colorist_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'home-page';
    }
    return $classes;
}
add_filter('body_class', 'colorist_body_classes');

