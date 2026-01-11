<?php
/**
 * Archive Template (Blog Listing)
 *
 * @package MHA_Tracker
 */

get_header();
?>

<!-- Page Hero -->
<section class="hero">
    <div class="container">
        <h1>
            <?php
            if (is_category()) {
                single_cat_title();
            } elseif (is_tag()) {
                single_tag_title();
            } elseif (is_author()) {
                the_author();
            } elseif (is_date()) {
                echo get_the_date('F Y');
            } else {
                echo 'Blog';
            }
            ?>
        </h1>
        <p>Tips, News, and Updates on Ministerial Housing Allowances</p>
    </div>
</section>

<!-- Blog Posts -->
<section class="section">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="blog-grid">
                <?php
                while (have_posts()) : the_post();
                    ?>
                    <article class="blog-card">
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('large', array('class' => 'blog-card-image')); ?>
                            </a>
                        <?php else : ?>
                            <div class="blog-card-image" style="background: var(--gradient-primary); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                                📰
                            </div>
                        <?php endif; ?>

                        <div class="blog-card-content">
                            <div class="blog-meta">
                                <?php echo get_the_date(); ?> | By <?php the_author(); ?>
                                <?php
                                $categories = get_the_category();
                                if ($categories) {
                                    echo ' | ' . esc_html($categories[0]->name);
                                }
                                ?>
                            </div>

                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

                            <div class="entry-excerpt">
                                <?php the_excerpt(); ?>
                            </div>

                            <a href="<?php the_permalink(); ?>" class="btn btn-gradient">Read More</a>
                        </div>
                    </article>
                    <?php
                endwhile;
                ?>
            </div>

            <!-- Pagination -->
            <div style="margin-top: 3rem; text-align: center;">
                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => '← Previous',
                    'next_text' => 'Next →',
                ));
                ?>
            </div>
        <?php else : ?>
            <div class="text-center">
                <h2>No Posts Found</h2>
                <p>Check back soon for new articles and updates!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Newsletter CTA -->
<section class="section section-gray">
    <div class="container text-center">
        <h2>Don't Miss New Articles</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem;">
            Subscribe to our newsletter to get the latest housing allowance tips and updates delivered to your inbox.
        </p>
        <a href="<?php echo esc_url(home_url('/#newsletter')); ?>" class="btn btn-gradient">Subscribe Now</a>
    </div>
</section>

<?php
get_footer();
