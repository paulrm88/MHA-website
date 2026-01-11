<?php
/**
 * MHA Tracker Theme Functions
 *
 * @package MHA_Tracker
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function mha_tracker_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(1200, 630, true);

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'mha-tracker'),
        'footer' => __('Footer Menu', 'mha-tracker'),
    ));

    // Switch default core markup to output valid HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'mha_tracker_setup');

/**
 * Register Widget Areas
 */
function mha_tracker_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'mha-tracker'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'mha-tracker'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Area 1', 'mha-tracker'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets here to appear in footer column 1.', 'mha-tracker'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Area 2', 'mha-tracker'),
        'id'            => 'footer-2',
        'description'   => __('Add widgets here to appear in footer column 2.', 'mha-tracker'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Area 3', 'mha-tracker'),
        'id'            => 'footer-3',
        'description'   => __('Add widgets here to appear in footer column 3.', 'mha-tracker'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'mha_tracker_widgets_init');

/**
 * Enqueue Scripts and Styles
 */
function mha_tracker_scripts() {
    // Main stylesheet
    wp_enqueue_style('mha-tracker-style', get_stylesheet_uri(), array(), '1.0.0');

    // Custom JavaScript
    wp_enqueue_script('mha-tracker-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), '1.0.0', true);
    wp_enqueue_script('mha-tracker-calculator', get_template_directory_uri() . '/assets/js/calculator.js', array(), '1.0.0', true);

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'mha_tracker_scripts');

/**
 * Custom Excerpt Length
 */
function mha_tracker_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'mha_tracker_excerpt_length');

/**
 * Custom Excerpt More
 */
function mha_tracker_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'mha_tracker_excerpt_more');

/**
 * Contact Form Handler
 */
function mha_tracker_handle_contact_form() {
    if (isset($_POST['mha_contact_submit'])) {
        // Verify nonce
        if (!isset($_POST['mha_contact_nonce']) || !wp_verify_nonce($_POST['mha_contact_nonce'], 'mha_contact_form')) {
            wp_die('Security check failed');
        }

        // Sanitize input
        $name = sanitize_text_field($_POST['contact_name']);
        $email = sanitize_email($_POST['contact_email']);
        $phone = sanitize_text_field($_POST['contact_phone']);
        $subject = sanitize_text_field($_POST['contact_subject']);
        $message = sanitize_textarea_field($_POST['contact_message']);

        // Validate
        if (empty($name) || empty($email) || empty($message)) {
            set_transient('mha_contact_error', 'Please fill in all required fields.', 30);
            return;
        }

        if (!is_email($email)) {
            set_transient('mha_contact_error', 'Please enter a valid email address.', 30);
            return;
        }

        // Send email
        $to = get_option('admin_email');
        $email_subject = 'New Contact Form Submission: ' . $subject;
        $email_body = "Name: $name\n";
        $email_body .= "Email: $email\n";
        $email_body .= "Phone: $phone\n\n";
        $email_body .= "Message:\n$message";

        $headers = array(
            'Content-Type: text/plain; charset=UTF-8',
            'From: ' . $name . ' <' . $email . '>',
            'Reply-To: ' . $email
        );

        if (wp_mail($to, $email_subject, $email_body, $headers)) {
            set_transient('mha_contact_success', 'Thank you for your message! We will get back to you soon.', 30);
        } else {
            set_transient('mha_contact_error', 'There was an error sending your message. Please try again.', 30);
        }
    }
}
add_action('template_redirect', 'mha_tracker_handle_contact_form');

/**
 * Newsletter Signup Handler
 */
function mha_tracker_handle_newsletter() {
    if (isset($_POST['mha_newsletter_submit'])) {
        // Verify nonce
        if (!isset($_POST['mha_newsletter_nonce']) || !wp_verify_nonce($_POST['mha_newsletter_nonce'], 'mha_newsletter_form')) {
            wp_die('Security check failed');
        }

        $email = sanitize_email($_POST['newsletter_email']);

        if (!is_email($email)) {
            set_transient('mha_newsletter_error', 'Please enter a valid email address.', 30);
            return;
        }

        // Store in options (you can later integrate with email marketing service)
        $subscribers = get_option('mha_newsletter_subscribers', array());

        if (!in_array($email, $subscribers)) {
            $subscribers[] = $email;
            update_option('mha_newsletter_subscribers', $subscribers);

            // Send notification to admin
            $to = get_option('admin_email');
            $subject = 'New Newsletter Subscriber';
            $message = "New subscriber: $email";
            wp_mail($to, $subject, $message);

            set_transient('mha_newsletter_success', 'Thank you for subscribing!', 30);
        } else {
            set_transient('mha_newsletter_error', 'This email is already subscribed.', 30);
        }
    }
}
add_action('template_redirect', 'mha_tracker_handle_newsletter');

/**
 * Housing Allowance Calculator Shortcode
 */
function mha_tracker_calculator_shortcode() {
    ob_start();
    ?>
    <div class="calculator-container">
        <h2>Housing Allowance Calculator</h2>
        <p>Calculate your estimated housing allowance based on your expenses.</p>

        <form id="mha-calculator" class="calculator-form">
            <div class="form-group">
                <label for="calc-rent">Monthly Rent/Mortgage:</label>
                <input type="number" id="calc-rent" class="form-control" placeholder="0" step="0.01" min="0">
            </div>

            <div class="form-group">
                <label for="calc-utilities">Monthly Utilities (Electric, Gas, Water):</label>
                <input type="number" id="calc-utilities" class="form-control" placeholder="0" step="0.01" min="0">
            </div>

            <div class="form-group">
                <label for="calc-insurance">Annual Homeowners/Renters Insurance:</label>
                <input type="number" id="calc-insurance" class="form-control" placeholder="0" step="0.01" min="0">
            </div>

            <div class="form-group">
                <label for="calc-taxes">Annual Property Taxes:</label>
                <input type="number" id="calc-taxes" class="form-control" placeholder="0" step="0.01" min="0">
            </div>

            <div class="form-group">
                <label for="calc-maintenance">Monthly Maintenance/Repairs:</label>
                <input type="number" id="calc-maintenance" class="form-control" placeholder="0" step="0.01" min="0">
            </div>

            <div class="form-group">
                <label for="calc-furnishings">Annual Furnishings/Appliances:</label>
                <input type="number" id="calc-furnishings" class="form-control" placeholder="0" step="0.01" min="0">
            </div>

            <button type="button" class="btn btn-gradient" onclick="calculateHousingAllowance()">Calculate</button>
        </form>

        <div id="calculator-result" class="calculator-result hidden">
            <h3>Estimated Annual Housing Allowance</h3>
            <p class="result-amount" style="font-size: 2.5rem; font-weight: bold; margin: 1rem 0;">$<span id="result-value">0</span></p>
            <p style="font-size: 0.9rem; opacity: 0.9;">This is an estimate. Consult with a tax professional for your specific situation.</p>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('mha_calculator', 'mha_tracker_calculator_shortcode');

/**
 * Add Custom Page Templates
 */
function mha_tracker_custom_template_meta() {
    return array(
        'page-templates/template-calculator.php' => 'Housing Allowance Calculator',
        'page-templates/template-resources.php' => 'Resources & FAQ',
    );
}

/**
 * Customize Login Page
 */
function mha_tracker_login_logo() {
    if (has_custom_logo()) {
        $custom_logo_id = get_theme_mod('custom_logo');
        $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
        ?>
        <style type="text/css">
            #login h1 a, .login h1 a {
                background-image: url(<?php echo esc_url($logo[0]); ?>);
                height: 80px;
                width: 320px;
                background-size: contain;
                background-repeat: no-repeat;
                padding-bottom: 30px;
            }
        </style>
        <?php
    }
}
add_action('login_enqueue_scripts', 'mha_tracker_login_logo');

/**
 * Change login logo URL
 */
function mha_tracker_login_logo_url() {
    return home_url();
}
add_filter('login_headerurl', 'mha_tracker_login_logo_url');

/**
 * Change login logo title
 */
function mha_tracker_login_logo_url_title() {
    return 'MHA Tracker';
}
add_filter('login_headertext', 'mha_tracker_login_logo_url_title');

/**
 * Add custom body classes
 */
function mha_tracker_body_classes($classes) {
    // Add class for page templates
    if (is_page_template()) {
        $template_name = get_page_template_slug();
        $template_name = str_replace('.php', '', $template_name);
        $template_name = str_replace('/', '-', $template_name);
        $classes[] = 'page-template-' . $template_name;
    }

    return $classes;
}
add_filter('body_class', 'mha_tracker_body_classes');

/**
 * Customize TinyMCE Editor
 */
function mha_tracker_mce_buttons_2($buttons) {
    array_unshift($buttons, 'styleselect');
    return $buttons;
}
add_filter('mce_buttons_2', 'mha_tracker_mce_buttons_2');

/**
 * Add custom styles to TinyMCE
 */
function mha_tracker_mce_before_init($settings) {
    $style_formats = array(
        array(
            'title' => 'Button Primary',
            'selector' => 'a',
            'classes' => 'btn btn-primary'
        ),
        array(
            'title' => 'Button Gradient',
            'selector' => 'a',
            'classes' => 'btn btn-gradient'
        ),
    );

    $settings['style_formats'] = json_encode($style_formats);
    return $settings;
}
add_filter('tiny_mce_before_init', 'mha_tracker_mce_before_init');

/**
 * Add theme customizer options
 */
function mha_tracker_customize_register($wp_customize) {
    // Contact Information Section
    $wp_customize->add_section('mha_tracker_contact_info', array(
        'title'    => __('Contact Information', 'mha-tracker'),
        'priority' => 30,
    ));

    // Phone
    $wp_customize->add_setting('mha_tracker_phone', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('mha_tracker_phone', array(
        'label'    => __('Phone Number', 'mha-tracker'),
        'section'  => 'mha_tracker_contact_info',
        'type'     => 'text',
    ));

    // Email
    $wp_customize->add_setting('mha_tracker_email', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('mha_tracker_email', array(
        'label'    => __('Email Address', 'mha-tracker'),
        'section'  => 'mha_tracker_contact_info',
        'type'     => 'email',
    ));

    // Address
    $wp_customize->add_setting('mha_tracker_address', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('mha_tracker_address', array(
        'label'    => __('Address', 'mha-tracker'),
        'section'  => 'mha_tracker_contact_info',
        'type'     => 'textarea',
    ));
}
add_action('customize_register', 'mha_tracker_customize_register');

/**
 * Custom comment callback
 */
function mha_tracker_comment_callback($comment, $args, $depth) {
    ?>
    <li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">
        <article class="comment-body" style="background: var(--color-gray-light); padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem;">
            <footer class="comment-meta" style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div class="comment-author vcard">
                    <?php echo get_avatar($comment, 60, '', '', array('style' => 'border-radius: 50%;')); ?>
                </div>
                <div>
                    <b class="fn"><?php comment_author_link(); ?></b>
                    <div class="comment-metadata">
                        <a href="<?php echo esc_url(get_comment_link($comment, $args)); ?>" style="color: var(--color-gray-dark); font-size: 0.9rem;">
                            <time datetime="<?php comment_time('c'); ?>">
                                <?php printf(__('%1$s at %2$s', 'mha-tracker'), get_comment_date('', $comment), get_comment_time()); ?>
                            </time>
                        </a>
                    </div>
                </div>
            </footer>

            <div class="comment-content">
                <?php comment_text(); ?>
            </div>

            <?php
            comment_reply_link(array_merge($args, array(
                'add_below' => 'comment',
                'depth'     => $depth,
                'max_depth' => $args['max_depth'],
                'before'    => '<div class="reply" style="margin-top: 1rem;">',
                'after'     => '</div>',
            )));
            ?>
        </article>
    <?php
}
