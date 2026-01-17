<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="header-content">
        <div class="site-logo">
            <?php
            if (has_custom_logo()) {
                the_custom_logo();
            } else {
                ?>
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <span>Colorist</span>
                </a>
                <?php
            }
            ?>
        </div>

        <nav class="main-navigation" id="main-navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_id' => 'primary-menu',
                'container' => false,
                'fallback_cb' => 'colorist_default_menu',
            ));
            ?>
        </nav>

        <button class="menu-toggle" id="menu-toggle" aria-label="Toggle Menu">
            ☰
        </button>
    </div>
</header>

<?php
// Default menu fallback
function colorist_default_menu() {
    ?>
    <ul>
        <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
        <li><a href="<?php echo esc_url(home_url('/features/')); ?>">Features</a></li>
        <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
        <li><a href="<?php echo esc_url(home_url('/sign-up/')); ?>" class="cta-button">Sign Up</a></li>
    </ul>
    <?php
}
?>

