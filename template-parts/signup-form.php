<?php
/**
 * Sign Up Form Template Part
 *
 * @package Colorist
 */
?>

<div class="cta-section section-sm" style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);">
    <div class="container-narrow">
        <h2 class="section-title" style="color: white;">Get Started with Colorist</h2>
        <p class="section-subtitle" style="color: rgba(255, 255, 255, 0.9);">Create your free account and start organizing your colors today</p>

        <div style="max-width: 400px; margin: var(--spacing-48) auto 0; background: white; padding: var(--spacing-32); border-radius: var(--border-radius-lg); box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);">
            <p style="text-align: center; color: var(--color-text); margin-bottom: var(--spacing-24);">
                Ready to join? Click the button below to register for your Colorist account.
            </p>
            <div style="text-align: center;">
                <a href="<?php echo esc_url(home_url('/register')); ?>" class="btn btn-primary" style="width: 100%;">Sign Up Now</a>
            </div>
            <p style="text-align: center; margin-top: var(--spacing-16); font-size: 0.875rem; color: var(--color-text-light);">
                Already have an account? <a href="<?php echo esc_url(home_url('/login')); ?>" style="color: var(--color-primary);">Log in here</a>
            </p>
        </div>

        <div style="margin-top: var(--spacing-64); padding: var(--spacing-32); background: rgba(255, 255, 255, 0.1); border-radius: var(--border-radius-lg);">
            <h3 style="color: white; margin-bottom: var(--spacing-16);">What you'll get:</h3>
            <ul style="color: rgba(255, 255, 255, 0.9); list-style: none; padding: 0;">
                <li style="padding: var(--spacing-8) 0; padding-left: var(--spacing-24); position: relative;">✓ Unlimited pencil sets and palettes</li>
                <li style="padding: var(--spacing-8) 0; padding-left: var(--spacing-24); position: relative;">✓ Access to all color tools</li>
                <li style="padding: var(--spacing-8) 0; padding-left: var(--spacing-24); position: relative;">✓ Color matching and conversion features</li>
                <li style="padding: var(--spacing-8) 0; padding-left: var(--spacing-24); position: relative;">✓ Inspiration library management</li>
                <li style="padding: var(--spacing-8) 0; padding-left: var(--spacing-24); position: relative;">✓ Colorist journal for tracking projects</li>
            </ul>
        </div>
    </div>
</div>

