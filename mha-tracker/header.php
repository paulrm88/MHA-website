<?php
/**
 * The header for MHA Tracker theme
 *
 * @package MHA_Tracker
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="header-container">
        <div class="site-logo">
            <?php
            if (has_custom_logo()) {
                the_custom_logo();
            } else {
                ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/mha-logo.png" alt="<?php bloginfo('name'); ?>">
                </a>
                <?php
            }
            ?>
        </div>

        <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
            ☰
        </button>

        <nav class="main-navigation" id="primary-menu">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'container'      => false,
                'fallback_cb'    => function() {
                    // Default menu if none is set
                    echo '<a href="' . esc_url(home_url('/')) . '">Home</a>';
                    echo '<a href="' . esc_url(home_url('/about')) . '">About</a>';
                    echo '<a href="' . esc_url(home_url('/services')) . '">Services</a>';
                    echo '<a href="' . esc_url(home_url('/resources')) . '">Resources</a>';
                    echo '<a href="' . esc_url(home_url('/blog')) . '">Blog</a>';
                    echo '<a href="' . esc_url(home_url('/contact')) . '" class="nav-cta">Contact Us</a>';
                },
            ));
            ?>
        </nav>
    </div>
</header>

<main id="main-content" class="site-main">
