<?php
/**
 * Template Name: Portfolio Page Main Template
 */

get_header();
?>

<!-- content -->
<div class="mil-content">
    <div id="swupMain" class="mil-main-transition">
        <!-- portfolio -->
        <section class="mil-portfolio-slider-frame">
            <div class="mil-animation-frame">
                <div class="mil-animation mil-position-4 mil-dark mil-scale" data-value-1="1" data-value-2="2" style="top: -60px; right: -4px;"></div>
            </div>
            <div class="container">
                <div class="row align-items-end">
                    <div class="col-lg-9">
                        <div class="swiper-container mil-portfolio-slider mil-up">
                            <div class="swiper-wrapper">
                                <?php
$args = array(
    'post_type' => 'portfolio',
    'posts_per_page' => -1,
    'post_status' => 'publish'
);

$portfolio_query = new WP_Query($args);

if ($portfolio_query->have_posts()):
    while ($portfolio_query->have_posts()):
        $portfolio_query->the_post();
?>
                                        <div class="swiper-slide">
                                            <div class="mil-portfolio-item mil-slider-item" data-swiper-parallax="-30">
                                                <div class="mil-cover-frame mil-drag">
                                                    <div class="mil-cover" data-swiper-parallax-scale="1.3">
                                                        <?php
        if (has_post_thumbnail()) {
            the_post_thumbnail('full', array(
                'alt' => get_the_title(),
                'class' => 'mil-cover-img'
            ));
        }
?>
                                                        <div class="mil-gradient-overlay"></div>
                                                    </div>
                                                </div>
                                                <div class="mil-descr glass-panel" data-swiper-parallax-x="104%" data-swiper-parallax-opacity="0">
                                                    <div class="mil-descr-text" data-swiper-parallax-y="100%" data-swiper-parallax-opacity="0">
                                                        <div class="mil-labels-modern mil-mb-20">
                                                            <div class="mil-label-modern mil-accent-modern">
                                                                <span class="mil-label-icon">💼</span>
                                                                <?php echo esc_html(get_post_meta(get_the_ID(), '_portfolio_client', true)); ?>
                                                            </div>
                                                            <div class="mil-label-modern">
                                                                <span class="mil-label-icon">🗓️</span>
                                                                <?php echo get_the_date('M d, Y'); ?>
                                                            </div>
                                                        </div>
                                                        <h3 class="mil-modern-title"><?php the_title(); ?></h3>
                                                    </div>
                                                    <div data-swiper-parallax-y="120" data-swiper-parallax-opacity="0">
                                                        <a href="<?php the_permalink(); ?>" class="mil-button mil-modern-btn mil-arrow-place">
                                                            <span><?php esc_html_e("View Project", 'teraformed'); ?></span>
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mil-custom-arrow"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                <?php
    endwhile;
    wp_reset_postdata();
endif;
?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 mil-relative">
                        <div class="mil-portfolio-nav">
                            <div class="mil-portfolio-btns-frame">
                                <div class="swiper-portfolio-pagination"></div>
                                <div class="mil-slider-nav">
                                    <div class="mil-slider-arrow mil-prev mil-portfolio-prev mil-arrow-place"></div>
                                    <div class="mil-slider-arrow mil-portfolio-next mil-arrow-place"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- portfolio end -->

<?php get_footer(); ?>