<?php
/**
 * Template Name: Contact Page
 * Description: Template for the Contact page with form
 *
 * @package MHA_Tracker
 */

get_header();
?>

<!-- Page Hero -->
<section class="hero">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p>Get in Touch - We're Here to Help</p>
    </div>
</section>

<!-- Contact Content -->
<section class="section">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto;">
            <?php
            while (have_posts()) : the_post();
                the_content();
            endwhile;
            ?>

            <p class="text-center" style="font-size: 1.1rem; margin-bottom: 2rem;">
                Have questions about housing allowances? Need help with calculations or compliance?
                Fill out the form below and we'll get back to you promptly.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin-top: 3rem;">
            <!-- Contact Form -->
            <div>
                <h2>Send Us a Message</h2>

                <?php
                $contact_success = get_transient('mha_contact_success');
                $contact_error = get_transient('mha_contact_error');

                if ($contact_success) {
                    echo '<div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">' . esc_html($contact_success) . '</div>';
                    delete_transient('mha_contact_success');
                }

                if ($contact_error) {
                    echo '<div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">' . esc_html($contact_error) . '</div>';
                    delete_transient('mha_contact_error');
                }
                ?>

                <form method="post" action="">
                    <?php wp_nonce_field('mha_contact_form', 'mha_contact_nonce'); ?>

                    <div class="form-group">
                        <label for="contact_name">Full Name *</label>
                        <input type="text" id="contact_name" name="contact_name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="contact_email">Email Address *</label>
                        <input type="email" id="contact_email" name="contact_email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="contact_phone">Phone Number</label>
                        <input type="tel" id="contact_phone" name="contact_phone" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="contact_subject">Subject *</label>
                        <select id="contact_subject" name="contact_subject" class="form-control" required>
                            <option value="">Select a subject...</option>
                            <option value="General Inquiry">General Inquiry</option>
                            <option value="Housing Allowance Calculation">Housing Allowance Calculation</option>
                            <option value="Consultation Request">Consultation Request</option>
                            <option value="Tax Compliance Question">Tax Compliance Question</option>
                            <option value="Church Services">Church Services</option>
                            <option value="Technical Support">Technical Support</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="contact_message">Message *</label>
                        <textarea id="contact_message" name="contact_message" class="form-control" required></textarea>
                    </div>

                    <button type="submit" name="mha_contact_submit" class="btn btn-gradient">Send Message</button>
                </form>
            </div>

            <!-- Contact Information -->
            <div>
                <h2>Contact Information</h2>

                <?php
                $phone = get_theme_mod('mha_tracker_phone');
                $email = get_theme_mod('mha_tracker_email');
                $address = get_theme_mod('mha_tracker_address');
                ?>

                <div class="feature-card">
                    <h3>📞 Phone</h3>
                    <?php if ($phone): ?>
                        <p><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a></p>
                    <?php else: ?>
                        <p>(555) 123-4567</p>
                    <?php endif; ?>
                </div>

                <div class="feature-card">
                    <h3>📧 Email</h3>
                    <?php if ($email): ?>
                        <p><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p>
                    <?php else: ?>
                        <p><a href="mailto:info@mhatracker.com">info@mhatracker.com</a></p>
                    <?php endif; ?>
                </div>

                <?php if ($address): ?>
                <div class="feature-card">
                    <h3>📍 Address</h3>
                    <p><?php echo nl2br(esc_html($address)); ?></p>
                </div>
                <?php endif; ?>

                <div class="feature-card">
                    <h3>🕐 Office Hours</h3>
                    <p>
                        Monday - Friday: 9:00 AM - 5:00 PM<br>
                        Saturday - Sunday: Closed
                    </p>
                </div>

                <div class="feature-card">
                    <h3>💬 Response Time</h3>
                    <p>
                        We typically respond to inquiries within 24 hours during business days.
                        For urgent matters, please call us directly.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Additional Help Section -->
<section class="section section-gray">
    <div class="container">
        <h2 class="text-center mb-3">Other Ways to Get Help</h2>

        <div class="features-grid">
            <div class="feature-card">
                <h3>📚 Resources & FAQ</h3>
                <p>Find answers to common questions about housing allowances in our comprehensive FAQ section.</p>
                <a href="<?php echo esc_url(home_url('/resources')); ?>" class="btn btn-gradient mt-2">View Resources</a>
            </div>

            <div class="feature-card">
                <h3>🧮 Use Our Calculator</h3>
                <p>Get an instant estimate of your housing allowance with our free online calculator.</p>
                <a href="<?php echo esc_url(home_url('/calculator')); ?>" class="btn btn-gradient mt-2">Calculate Now</a>
            </div>

            <div class="feature-card">
                <h3>📖 Read Our Blog</h3>
                <p>Stay updated with the latest articles, tips, and news about ministerial housing allowances.</p>
                <a href="<?php echo esc_url(home_url('/blog')); ?>" class="btn btn-gradient mt-2">Visit Blog</a>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
