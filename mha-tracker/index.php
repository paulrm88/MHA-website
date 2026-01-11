<?php
/**
 * The main template file (fallback)
 *
 * @package MHA_Tracker
 */

get_header();
?>

<div class="container section">
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div class="blog-meta">
                    <?php echo get_the_date(); ?> | By <?php the_author(); ?>
                </div>
                <div class="entry-content">
                    <?php the_excerpt(); ?>
                </div>
                <a href="<?php the_permalink(); ?>" class="btn btn-gradient">Read More</a>
            </article>
            <?php
        endwhile;

        the_posts_navigation();
    else :
        ?>
        <p>No content found.</p>
        <?php
    endif;
    ?>
</div>

<?php
get_footer();
