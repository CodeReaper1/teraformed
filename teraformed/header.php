<?php
// Loco Translate scan start
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head >
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php bloginfo('name'); ?> | <?php wp_title(); ?></title>

    <?php wp_head(); ?>
</head>

<body>

    <!-- wrapper -->
    <div class="mil-wrapper" id="top">

        <!-- cursor -->
        <div class="mil-ball">
            <span class="mil-icon-1">
                <svg viewBox="0 0 128 128">
                    <path d="M106.1,41.9c-1.2-1.2-3.1-1.2-4.2,0c-1.2,1.2-1.2,3.1,0,4.2L116.8,61H11.2l14.9-14.9c1.2-1.2,1.2-3.1,0-4.2	c-1.2-1.2-3.1-1.2-4.2,0l-20,20c-1.2,1.2-1.2,3.1,0,4.2l20,20c0.6,0.6,1.4,0.9,2.1,0.9s1.5-0.3,2.1-0.9c1.2-1.2,1.2-3.1,0-4.2	L11.2,67h105.5l-14.9,14.9c-1.2,1.2-1.2,3.1,0,4.2c0.6,0.6,1.4,0.9,2.1,0.9s1.5-0.3,2.1-0.9l20-20c1.2-1.2,1.2-3.1,0-4.2L106.1,41.9	z" />
                </svg>
            </span>
            <div class="mil-more-text"><?php echo esc_html__('More', 'teraformed'); ?></div>
            <div class="mil-choose-text"><?php echo esc_html__('Сhoose', 'teraformed'); ?></div>
        </div>
        <!-- cursor end -->

        <!-- preloader -->
        <div class="mil-preloader">
            <div class="mil-preloader-animation">
                <div class="mil-pos-abs mil-animation-1">
                    <p class="mil-h3 mil-muted mil-thin"><?php echo esc_html__('Pioneering', 'teraformed'); ?></p>
                    <p class="mil-h3 mil-muted"><?php echo esc_html__('Creative', 'teraformed'); ?></p>
                    <p class="mil-h3 mil-muted mil-thin"><?php echo esc_html__('Excellence', 'teraformed'); ?></p>
                </div>
                <div class="mil-pos-abs mil-animation-2">
                    <div class="mil-reveal-frame">
                        <p class="mil-reveal-box"></p>
                        <p class="mil-h3 mil-muted mil-thin"><?php echo esc_html__('APEX DIGITAL', 'teraformed'); ?></p>
                    </div>
                </div>
            </div>
        </div>
        <!-- preloader end -->

        <!-- scrollbar progress -->
        <div class="mil-progress-track">
            <div class="mil-progress"></div>
        </div>
        <!-- scrollbar progress end -->

        <!-- menu -->
        <div class="mil-menu-frame">
            <!-- frame clone -->
            <div class="mil-frame-top">
                <a href="https://apexdigital.dev/" class="mil-logo">A.</a>
                <div class="mil-menu-btn">
                    <span></span>
                </div>
            </div>
            <!-- frame clone end -->
            <div class="container">
                <div class="mil-menu-content">
                    <div class="row">
                        <div class="col-xl-5">
                            <nav class="mil-main-menu" id="swupMenu">
                                <ul>
                                    <li class="mil-has-children mil-active">
                                        <a href="https://apexdigital.dev/"><?php echo esc_html__('Homepage', 'teraformed'); ?></a>
                                    </li>
                                    <li class="mil-has-children">
                                        <a href="<?php echo get_permalink( get_page_by_path( 'our-portfolio' ) ); ?>"><?php echo esc_html__('Portfolio', 'teraformed'); ?></a>
                                    </li>
                                    <li class="mil-has-children">
                                        <a href="<?php echo get_permalink( get_page_by_path( 'services' ) ); ?>"><?php echo esc_html__('Services', 'teraformed'); ?></a>
                                    </li>
                                    <li class="mil-has-children">
                                        <a href="<?php echo get_permalink( get_page_by_path( 'blog' ) ); ?>"><?php echo esc_html__('Blog', 'teraformed'); ?></a>
                                    </li>
                                    <li class="mil-has-children">
                                        <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>"><?php echo esc_html__('Start Now', 'teraformed'); ?></a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <div class="col-xl-7">
                            <div class="mil-menu-right-frame">
                                <div class="mil-animation-in">
                                    <div class="mil-animation-frame">
                                        <div class="mil-animation mil-position-1 mil-scale" data-value-1="2" data-value-2="2"></div>
                                    </div>
                                </div>
                                <div class="mil-menu-right">
                                    <div class="row">
                                        <div class="col-lg-8 mil-mb-60">
                                            <h6 class="mil-muted mil-mb-30"><?php echo esc_html__('Проекти', 'teraformed'); ?></h6>
                                            <ul class="mil-menu-list">
                                            <?php
                                            $args = array(
                                                'post_type' => 'portfolio',
                                                'posts_per_page' => 6,
                                                'orderby' => 'date',
                                                'order' => 'DESC'
                                            );
                                            $portfolio_query = new WP_Query($args);
                                            
                                            if ($portfolio_query->have_posts()) :
                                                while ($portfolio_query->have_posts()) : $portfolio_query->the_post();
                                            ?>
                                                <li>
                                                    <a href="<?php the_permalink(); ?>" class="mil-light-soft">
                                                        <?php the_title(); ?>
                                                    </a>
                                                </li>
                                            <?php
                                                endwhile;
                                                wp_reset_postdata();
                                            else :
                                            ?>
                                                <li><a href="#" class="mil-light-soft"><?php echo esc_html__('No projects found', 'teraformed'); ?></a></li>
                                            <?php endif; ?>
                                            </ul>
                                        </div>
                                        <div class="col-lg-4 mil-mb-60">
                                            <h6 class="mil-muted mil-mb-30"><?php echo esc_html__('Helpful information', 'teraformed'); ?></h6>
                                            <ul class="mil-menu-list">
                                                <?php
                                                $args = array(
                                                    'post_type' => 'post',
                                                    'posts_per_page' => 4,
                                                    'orderby' => 'date',
                                                    'order' => 'DESC'
                                                );
                                                $recent_posts_query = new WP_Query($args);
                                                
                                                if ($recent_posts_query->have_posts()) :
                                                    while ($recent_posts_query->have_posts()) : $recent_posts_query->the_post();
                                                ?>
                                                    <li>
                                                        <a href="<?php the_permalink(); ?>" class="mil-light-soft">
                                                            <?php the_title(); ?>
                                                        </a>
                                                    </li>
                                                <?php
                                                    endwhile;
                                                    wp_reset_postdata();
                                                else :
                                                ?>
                                                    <li><a href="#" class="mil-light-soft"><?php echo esc_html__('No recent posts found', 'teraformed'); ?></a></li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- menu -->

        <!-- curtain -->
        <div class="mil-curtain"></div>
        <!-- curtain end -->

        <!-- frame -->
        <div class="mil-frame">
            <div class="mil-frame-top">
                <a href="https://apexdigital.dev/" class="mil-logo">A.</a>
                <div class="mil-menu-btn">
                    <span></span>
                </div>
            </div>
            <div class="mil-frame-bottom">
                <div class="mil-current-page"></div>
                <div class="mil-back-to-top">
                    <a href="#top" class="mil-link mil-dark mil-arrow-place">
                        <span><?php echo esc_html__('Към начало', 'teraformed'); ?></span>
                    </a>
                </div>
            </div>
        </div>
        <!-- frame end -->