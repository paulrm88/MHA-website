<?php
/**
 * Single Post Template
 *
 * @package MHA_Tracker
 */

get_header();
?>

<?php
while (have_posts()) : the_post();
?>

<!-- Post Header -->
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="hero">
        <div class="container">
            <div style="max-width: 900px; margin: 0 auto;">
                <div class="blog-meta" style="color: var(--color-blue-lighter); margin-bottom: 1rem;">
                    <?php echo get_the_date(); ?> | By <?php the_author(); ?>
                    <?php
                    $categories = get_the_category();
                    if ($categories) {
                        echo ' | <a href="' . esc_url(get_category_link($categories[0]->term_id)) . '" style="color: var(--color-blue-lighter);">' . esc_html($categories[0]->name) . '</a>';
                    }
                    ?>
                </div>
                <h1><?php the_title(); ?></h1>
            </div>
        </div>
    </header>

    <!-- Featured Image -->
    <?php if (has_post_thumbnail()) : ?>
        <div class="section" style="padding-top: 2rem; padding-bottom: 0;">
            <div class="container">
                <div style="max-width: 900px; margin: 0 auto;">
                    <?php the_post_thumbnail('large', array('style' => 'width: 100%; height: auto; border-radius: 10px;')); ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Post Content -->
    <section class="section">
        <div class="container">
            <div class="entry-content" style="max-width: 900px; margin: 0 auto; font-size: 1.1rem; line-height: 1.8;">
                <?php the_content(); ?>
            </div>

            <!-- Tags -->
            <?php if (has_tag()) : ?>
                <div style="max-width: 900px; margin: 2rem auto 0; padding-top: 2rem; border-top: 1px solid var(--color-gray-medium);">
                    <strong>Tags:</strong>
                    <?php the_tags('', ', ', ''); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Author Bio -->
    <section class="section section-gray">
        <div class="container">
            <div class="feature-card" style="max-width: 900px; margin: 0 auto;">
                <h3>About the Author</h3>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="flex-shrink: 0;">
                        <?php echo get_avatar(get_the_author_meta('ID'), 80, '', '', array('style' => 'border-radius: 50%;')); ?>
                    </div>
                    <div>
                        <h4 style="margin: 0;"><?php the_author(); ?></h4>
                        <?php if (get_the_author_meta('description')) : ?>
                            <p style="margin: 0.5rem 0 0;"><?php the_author_meta('description'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Posts or Navigation -->
    <section class="section">
        <div class="container">
            <div style="max-width: 900px; margin: 0 auto;">
                <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <?php
                        $prev_post = get_previous_post();
                        if ($prev_post) :
                        ?>
                            <a href="<?php echo get_permalink($prev_post); ?>" class="btn btn-primary">
                                ← <?php echo esc_html($prev_post->post_title); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div>
                        <?php
                        $next_post = get_next_post();
                        if ($next_post) :
                        ?>
                            <a href="<?php echo get_permalink($next_post); ?>" class="btn btn-primary">
                                <?php echo esc_html($next_post->post_title); ?> →
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Comments -->
    <?php
    if (comments_open() || get_comments_number()) :
    ?>
        <section class="section section-gray">
            <div class="container">
                <div style="max-width: 900px; margin: 0 auto;">
                    <?php comments_template(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</article>

<?php endwhile; ?>

<!-- CTA Section -->
<section class="section">
    <div class="container text-center">
        <h2>Ready to Optimize Your Housing Allowance?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem;">
            Use our free calculator or contact us for personalized guidance.
        </p>
        <div class="hero-buttons">
            <a href="<?php echo esc_url(home_url('/calculator')); ?>" class="btn btn-gradient">Try Our Calculator</a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-primary">Contact Us</a>
        </div>
    </div>
</section>

<?php
get_footer();
