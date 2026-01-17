<?php
/**
 * Contact Form Template Part
 *
 * @package Colorist
 */

// Handle form messages
$contact_message = '';
$message_type = '';

if (isset($_GET['contact'])) {
    if ($_GET['contact'] === 'success') {
        $contact_message = 'Thank you for your message! We\'ll get back to you soon.';
        $message_type = 'success';
    } elseif ($_GET['contact'] === 'error') {
        $contact_message = 'There was an error sending your message. Please try again.';
        $message_type = 'error';
    }
}
?>

<div class="contact-section section-sm">
    <div class="container">
        <h2 class="section-title">Get in Touch</h2>
        <p class="section-subtitle">Have questions or feedback? We'd love to hear from you!</p>

        <?php if ($contact_message): ?>
            <div class="form-message <?php echo esc_attr($message_type); ?>" style="padding: var(--spacing-16); margin-bottom: var(--spacing-24); border-radius: var(--border-radius); background-color: <?php echo $message_type === 'success' ? 'var(--color-accent-light)' : 'var(--color-secondary-light)'; ?>; color: <?php echo $message_type === 'success' ? 'var(--color-accent-dark)' : 'var(--color-secondary-dark)'; ?>;">
                <?php echo esc_html($contact_message); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="contact-form">
            <?php wp_nonce_field('colorist_contact_action', 'colorist_contact_nonce'); ?>
            <input type="hidden" name="action" value="colorist_contact">

            <div class="form-group">
                <label for="contact_name">Name *</label>
                <input type="text" id="contact_name" name="contact_name" required>
            </div>

            <div class="form-group">
                <label for="contact_email">Email *</label>
                <input type="email" id="contact_email" name="contact_email" required>
            </div>

            <div class="form-group">
                <label for="contact_subject">Subject</label>
                <input type="text" id="contact_subject" name="contact_subject">
            </div>

            <div class="form-group">
                <label for="contact_message">Message *</label>
                <textarea id="contact_message" name="contact_message" required></textarea>
            </div>

            <div class="form-group">
                <button type="submit" name="colorist_contact_submit" class="btn btn-primary">Send Message</button>
            </div>
        </form>
    </div>
</div>

