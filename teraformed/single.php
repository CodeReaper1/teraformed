<?php
// Get the WordPress header
get_header();
?>

<!-- Custom CSS to handle text overflow, layout, and removing unwanted styles -->
<style>
    p {
        word-wrap: break-word;
        overflow-wrap: break-word;
        word-break: break-all;
        white-space: normal;
    }

    p {
        max-width: 100%;
        overflow: hidden;
    }

    /* Ensure that any inline transform styles are ignored */
    .mil-post-text {
        transform: none !important;
    }

    /* Add padding and margin to ensure text doesn't touch edges */
    .mil-content p {
        margin: 15px 0;
        padding: 0;
    }

    /* Ensure no overflow on any container */
    .container, .mil-content {
        overflow: hidden;
    }

</style>

<!-- content -->
<div class="mil-content">
    <div id="swupMain" class="mil-main-transition">

        <!-- banner -->
        <div class="mil-inner-banner">
            <div class="mil-banner-content mil-center mil-up">
                <div class="container">
                    <!-- Breadcrumbs -->
                    <ul class="mil-breadcrumbs mil-center mil-mb-60">
                        <li><a href="<?php echo home_url(); ?>"><?php esc_html_e("Homepage", 'teraformed'); ?></a></li>
                        <li><a href="<?php echo get_permalink(get_option('page_for_posts')); ?>"><?php esc_html_e("Blog", 'teraformed'); ?></a></li>
                        <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                    </ul>
                    <!-- Post Title -->
                    <h2><?php the_title(); ?></h2>
                </div>
            </div>
        </div>
        <!-- banner end -->

        <!-- publication -->
        <section id="blog">
            <div class="container mil-p-120-90">
                <div class="row justify-content-center">
                    <div class="col-lg-12">

                        <!-- Post Thumbnail -->
                        <div class="mil-image-frame mil-horizontal mil-up">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('full', ['class' => 'mil-scale']); ?>
                            <?php endif; ?>
                        </div>

                        <!-- Post Info -->
                        <div class="mil-info mil-up mil-mb-90">
                            <div><?php esc_html_e("Category: &nbsp;", 'teraformed'); ?><span class="mil-dark"><?php the_category(', '); ?></span></div>
                            <div><?php esc_html_e("Date: &nbsp;", 'teraformed'); ?><span class="mil-dark"><?php echo get_the_date(); ?></span></div>
                            <div><?php esc_html_e("Author: &nbsp;", 'teraformed'); ?><span class="mil-dark"><?php the_author(); ?></span></div>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <!-- Post Content -->
                        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                            <div class="mil-text-xl mil-dark mil-up mil-mb-60">
                                <?php the_content(); ?>
                            </div>
                        <?php endwhile; endif; ?>

                        <!-- You can dynamically generate additional sections based on custom fields or post meta here -->
                    </div>
                </div>
            </div>
        </section>
        <!-- publication end -->
<!-- similar (Related posts logic can be added here) -->
<section class="mil-soft-bg">
    <div class="container mil-p-120-60">
        <div class="row align-items-center mil-mb-30">
            <div class="col-lg-6 mil-mb-30">
                <h3 class="mil-up"><?php esc_html_e("Similar Publications:", 'teraformed'); ?></h3>
            </div>
            <div class="col-lg-6 mil-mb-30">
                <div class="mil-adaptive-right mil-up">
                    <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="mil-link mil-dark mil-arrow-place">
                        <span><?php esc_html_e("View all", 'teraformed'); ?></span>
                    </a>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- Related Posts Loop -->
            <?php
            $related = new WP_Query(array(
                'posts_per_page' => 2,
                'post__not_in'   => array($post->ID),
                'category__in'   => wp_get_post_categories($post->ID),
            ));

            if ($related->have_posts()) : while ($related->have_posts()) : $related->the_post(); ?>
                <div class="col-lg-6">
                    <a href="<?php the_permalink(); ?>" class="mil-blog-card mil-mb-60">
                        <div class="mil-cover-frame mil-up">
                            <!-- Display the Featured Image of the Related Post -->
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('full'); ?>
                            <?php endif; ?>
                        </div>
                        <div class="mil-post-descr">
                            <div class="mil-labels mil-up mil-mb-30">
                                <div class="mil-label mil-upper mil-accent"><?php echo get_the_category_list(', '); ?></div>
                                <div class="mil-label mil-upper"><?php echo get_the_date(); ?></div>
                            </div>
                            <h4 class="mil-up mil-mb-30"><?php the_title(); ?></h4>
                            <p class="mil-post-text mil-up mil-mb-30"><?php the_excerpt(); ?></p>
                            <div class="mil-link mil-dark mil-arrow-place mil-up">
                                <span><?php esc_html_e("Read more", 'teraformed'); ?></span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endwhile; endif; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<!-- similar end -->



    </div>
</div>

<?php
// Get the WordPress footer
get_footer();
?>