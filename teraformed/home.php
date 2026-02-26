<?php get_header(); ?>

<!-- content -->
<div class="mil-content">
    <div id="swupMain" class="mil-main-transition">
        <!-- banner -->
        <div class="mil-inner-banner mil-p-0-120">
            <div class="mil-banner-content mil-up">
                <div class="mil-animation-frame">
                    <div class="mil-animation mil-position-4 mil-dark mil-scale" data-value-1="6" data-value-2="1.4"></div>
                </div>
                <div class="container">
                    <ul class="mil-breadcrumbs mil-mb-60">
                        <li>
                            <a href="<?php echo home_url(); ?>">
                                <?php esc_html_e('Homepage', 'teraformed'); ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>">
                                <?php esc_html_e('Blog', 'teraformed'); ?>
                            </a>
                        </li>
                        <?php if ( is_category() ) : ?>
                            <li><?php single_cat_title(); ?></li>
                        <?php endif; ?>
                    </ul>
                    <h1 class="mil-mb-60">
                        <?php if ( is_category() ) : ?>
                            <?php single_cat_title(); ?> <span class="mil-thin"><?php esc_html_e('Posts', 'teraformed'); ?></span>
                        <?php else : ?>
                            <?php esc_html_e('Exploring', 'teraformed'); ?> <span class="mil-thin"><?php esc_html_e('the World', 'teraformed'); ?></span> <br>
                            <?php esc_html_e('Through Our', 'teraformed'); ?> <span class="mil-thin"><?php esc_html_e('Blog', 'teraformed'); ?></span>
                        <?php endif; ?>
                    </h1>
                    <a href="#blog" class="mil-link mil-dark mil-arrow-place mil-down-arrow">
                        <span><?php esc_html_e('Publications', 'teraformed'); ?></span>
                    </a>
                </div>
            </div>
        </div>
        <!-- banner end -->

        <!-- popular -->
        <?php if ( ! is_category() ) : // Only show popular section on main blog page ?>
        <section class="mil-soft-bg" id="blog">
            <div class="container mil-p-120-60">
                <div class="row align-items-center mil-mb-30">
                    <div class="col-lg-6 mil-mb-30">
                        <h3 class="mil-up"><?php esc_html_e('Popular Publications:', 'teraformed'); ?></h3>
                    </div>
                    <div class="col-lg-6 mil-mb-30">
                        <div class="mil-adaptive-right mil-up">
                            <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="mil-link mil-dark mil-arrow-place">
                                <span><?php esc_html_e('View all', 'teraformed'); ?></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php
                    // Query for posts with 'popular-publication' tag
                    $popular_posts = new WP_Query( array(
                        'posts_per_page' => 2,
                        'tag'            => 'popular-publication'
                    ) );

                    if ( $popular_posts->have_posts() ) :
                        while ( $popular_posts->have_posts() ) : $popular_posts->the_post();
                    ?>
                            <div class="col-lg-6">
                                <a href="<?php the_permalink(); ?>" class="mil-blog-card mil-mb-60">
                                    <div class="mil-cover-frame mil-up">
                                        <?php
                                        if ( has_post_thumbnail() ) {
                                            the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) );
                                        }
                                        ?>
                                    </div>
                                    <div class="mil-post-descr">
                                        <div class="mil-labels mil-up mil-mb-30">
                                            <?php
                                            $categories = get_the_category();
                                            if ( $categories ) {
                                                foreach ( $categories as $category ) {
                                                    echo '<div class="mil-label mil-upper mil-accent">' . esc_html( $category->name ) . '</div>';
                                                }
                                            }
                                            ?>
                                            <div class="mil-label mil-upper"><?php echo get_the_date( 'F j Y' ); ?></div>
                                        </div>
                                        <h4 class="mil-up mil-mb-30"><?php the_title(); ?></h4>
                                        <p class="mil-post-text mil-up mil-mb-30"><?php echo wp_trim_words( get_the_excerpt(), 30 ); ?></p>
                                        <div class="mil-link mil-dark mil-arrow-place mil-up">
                                            <span><?php esc_html_e('Read more', 'teraformed'); ?></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </div>
        </section>
        <?php endif; ?>
        <!-- popular end -->

        <!-- blog -->
        <section>
            <div class="container mil-p-120-120">
                <?php
                // For the shortcode, we pass the translated title.
                $ajax_filter_shortcode = sprintf( '[ajax_category_filter title="%s" container_class="row align-items-center mil-mb-30"]', esc_attr__( 'Categories:', 'teraformed' ) );
                echo do_shortcode( $ajax_filter_shortcode );
                ?>
            </div>
        </section>
        <!-- blog end -->

        <!-- call to action -->
        <section class="mil-soft-bg">
            <div class="container mil-p-120-120">
                <div class="row">
                    <div class="col-lg-10">
                        <span class="mil-suptitle mil-suptitle-right mil-suptitle-dark mil-up">
                            <?php esc_html_e("Looking to make your mark? We'll help you turn your project into a success story.", 'teraformed'); ?>
                        </span>
                    </div>
                </div>
                <div class="mil-center">
                    <h2 class="mil-up mil-mb-60">
                        <?php
                        /* You can either wrap the entire string in a translation function
                           or split it into parts if needed. */
                        echo wp_kses_post( __( 'Stay up-to-date <span class="mil-thin">with the</span><br> latest news by <span class="mil-thin">subscribing</span><br> to our <span class="mil-thin">newsletter!</span>', 'teraformed' ) );
                        ?>
                    </h2>
                    <div class="row justify-content-center mil-up">
                        <div class="col-lg-4">
                            <?php
                            if ( shortcode_exists( 'newsletter_form' ) ) {
                                echo do_shortcode( '[newsletter_form]' );
                            } else {
                            ?>
                                <form class="mil-subscribe-form mil-subscribe-form-2 mil-up">
                                    <input type="text" placeholder="<?php esc_attr_e( 'Enter your email', 'teraformed' ); ?>">
                                    <button type="submit" class="mil-button mil-icon-button-sm mil-arrow-place"></button>
                                </form>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- call to action end -->
    </div>
    <!-- content end -->

<?php get_footer(); ?>