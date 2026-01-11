<?php
/**
 * The footer for MHA Tracker theme
 *
 * @package MHA_Tracker
 */
?>

</main>

<!-- Newsletter Section -->
<section class="newsletter-section">
    <div class="container">
        <h2>Stay Updated on Housing Allowance Changes</h2>
        <p>Get the latest tax tips and housing allowance updates delivered to your inbox.</p>

        <?php
        $newsletter_success = get_transient('mha_newsletter_success');
        $newsletter_error = get_transient('mha_newsletter_error');

        if ($newsletter_success) {
            echo '<p style="color: white; font-weight: bold;">' . esc_html($newsletter_success) . '</p>';
            delete_transient('mha_newsletter_success');
        }

        if ($newsletter_error) {
            echo '<p style="color: #ff6b6b; font-weight: bold;">' . esc_html($newsletter_error) . '</p>';
            delete_transient('mha_newsletter_error');
        }
        ?>

        <form method="post" class="newsletter-form">
            <?php wp_nonce_field('mha_newsletter_form', 'mha_newsletter_nonce'); ?>
            <input type="email" name="newsletter_email" class="form-control" placeholder="Enter your email address" required>
            <button type="submit" name="mha_newsletter_submit" class="btn btn-primary">Subscribe</button>
        </form>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>About MHA Tracker</h3>
                <p>Helping ministry workers maximize their housing allowance benefits and navigate tax compliance with confidence.</p>
            </div>

            <div class="footer-section">
                <h3>Quick Links</h3>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'menu_id'        => 'footer-menu',
                    'container'      => false,
                    'fallback_cb'    => function() {
                        echo '<a href="' . esc_url(home_url('/about')) . '">About Us</a>';
                        echo '<a href="' . esc_url(home_url('/services')) . '">Services</a>';
                        echo '<a href="' . esc_url(home_url('/resources')) . '">Resources</a>';
                        echo '<a href="' . esc_url(home_url('/blog')) . '">Blog</a>';
                        echo '<a href="' . esc_url(home_url('/contact')) . '">Contact</a>';
                        echo '<a href="' . esc_url(home_url('/privacy-policy')) . '">Privacy Policy</a>';
                    },
                ));
                ?>
            </div>

            <div class="footer-section">
                <h3>Contact Info</h3>
                <?php
                $phone = get_theme_mod('mha_tracker_phone');
                $email = get_theme_mod('mha_tracker_email');
                $address = get_theme_mod('mha_tracker_address');

                if ($phone) {
                    echo '<p>Phone: <a href="tel:' . esc_attr(preg_replace('/[^0-9]/', '', $phone)) . '">' . esc_html($phone) . '</a></p>';
                }

                if ($email) {
                    echo '<p>Email: <a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a></p>';
                }

                if ($address) {
                    echo '<p>' . nl2br(esc_html($address)) . '</p>';
                }
                ?>
            </div>

            <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3')): ?>
                <?php if (is_active_sidebar('footer-1')): ?>
                    <div class="footer-section">
                        <?php dynamic_sidebar('footer-1'); ?>
                    </div>
                <?php endif; ?>

                <?php if (is_active_sidebar('footer-2')): ?>
                    <div class="footer-section">
                        <?php dynamic_sidebar('footer-2'); ?>
                    </div>
                <?php endif; ?>

                <?php if (is_active_sidebar('footer-3')): ?>
                    <div class="footer-section">
                        <?php dynamic_sidebar('footer-3'); ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
            <p>Empowering ministry workers with smart housing allowance solutions.</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
