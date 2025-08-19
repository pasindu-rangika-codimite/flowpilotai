<?php
/**
 * Template for Single Blog Posts
 */

get_header(); ?>

<div class="container single-blog">
    <div class="row">
        <div class="col-12 col-lg-8">
            <?php
            while (have_posts()):
                the_post(); ?>

                <h1 class="blog-title"><?php the_title(); ?></h1>
                <p class="blog-meta">Published on <?php echo get_the_date(); ?> | In <?php the_category(', '); ?></p>

                <div class="blog-content">
                    <?php the_content(); ?>
                </div>

            <?php endwhile; ?>
        </div>

        <div class="col-12 col-lg-4">
            <?php get_sidebar(); ?>
        </div>
    </div>

    <?php
    // 🔹 Related Blogs Section
    $current_post_id = get_the_ID();
    $categories = wp_get_post_categories($current_post_id);

    if ($categories) {
        $related_args = array(
            'category__in' => $categories,
            'post__not_in' => array($current_post_id),
            'posts_per_page' => 3,
        );
        $related = new WP_Query($related_args);

        if ($related->have_posts()): ?>
            <div class="related-posts mt-5">
                <h2>Related Blogs</h2>
                <div class="row">
                    <?php while ($related->have_posts()):
                        $related->the_post(); ?>
                        <div class="col-md-4 related-item">
                            <a href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()): ?>
                                    <?php the_post_thumbnail('medium'); ?>
                                <?php endif; ?>
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>
                            </a>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        <?php endif;
        wp_reset_postdata();
    }
    ?>
</div>

<?php get_footer(); ?>