<?php
/**
 * Default Page Template
 *
 * @package MHA_Tracker
 */

get_header();
?>

<?php
while (have_posts()) : the_post();
?>

<!-- Page Header -->
<section class="hero">
    <div class="container">
        <h1><?php the_title(); ?></h1>
    </div>
</section>

<!-- Page Content -->
<section class="section">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto;">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <div class="entry-content">
                    <?php
                    the_content();

                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'mha-tracker'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
            </article>

            <?php
            // If comments are open or there are comments, load the comment template.
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            ?>
        </div>
    </div>
</section>

<?php endwhile; ?>

<?php
get_footer();
