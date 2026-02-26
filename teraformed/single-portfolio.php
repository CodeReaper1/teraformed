<?php
/**
 * Template Name: Single Portfolio
 * Template Post Type: portfolio
 */

get_header();


?>



 
<!-- content -->
<div class="mil-content">
    <div id="swupMain" class="mil-main-transition">
 <!-- banner -->
         <div class="mil-inner-banner">
            <div class="mil-banner-content mil-up">
                <div class="mil-animation-frame">
                    <div class="mil-animation mil-position-4 mil-dark mil-scale" data-value-1="6" data-value-2="1.4"></div>
                </div>
                <div class="container">
                    <ul class="mil-breadcrumbs mil-mb-60">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>" ><?php esc_html_e("Homepage", 'teraformed'); ?></a></li>
                                                <li><a href="<?php echo esc_url(home_url('/our-portfolio')); ?>"><?php esc_html_e("Portfolio", 'teraformed'); ?></a></li>

                        <li class="mil-current"><?php the_title(); ?></li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- banner end -->
      
        <!-- project -->
        <section>
            <div class="container mil-p-120-120" id="project">
                <div class="row justify-content-between">
                    <div class="col-lg-4">
                        <div class="mil-p-0-120">
                            <ul class="mil-service-list mil-dark mil-mb-60">
                                <li class="mil-up d-flex justify-content-flex-start align-items-center align-content-center">
    <h1 style="font-size:1.3rem"><?php esc_html_e("Client: &nbsp;", 'teraformed'); ?><span class="mil-dark"><?php echo esc_html(get_post_meta(get_the_ID(), '_portfolio_client', true)); ?></span></h1>
    <?php 
    $client_logo = get_post_meta(get_the_ID(), '_portfolio_client_logo', true);
    if ($client_logo) : ?>
        <span><img src="<?php echo esc_url($client_logo); ?>" alt="Client Logo"></span>
    <?php endif; ?>
</li>
                            </ul>

                            <h5 class="mil-up mil-mb-30"><?php esc_html_e("За проекта", 'teraformed'); ?></h5>
                            <div class="mil-up mil-mb-30">
                                <?php echo wp_kses_post(wpautop(get_post_meta(get_the_ID(), '_portfolio_description', true))); ?>
                            </div>


                            <h5 class="mil-up mil-mb-10"><?php esc_html_e("Project Goal", 'teraformed'); ?></h5>
                            <div class="mil-up mil-mb-30">
                                <?php echo wp_kses_post(wpautop(get_post_meta(get_the_ID(), '_portfolio_description2', true))); ?>
                            </div>


                            <h5 class="mil-up mil-mb-10"><?php esc_html_e("Steps Taken", 'teraformed'); ?></h5>
                            <div class="mil-up mil-mb-30">
                                <?php echo wp_kses_post(wpautop(get_post_meta(get_the_ID(), '_portfolio_description3', true))); ?>
                            </div>


                            <h5 class="mil-up mil-mb-10"><?php esc_html_e("Results", 'teraformed'); ?></h5>
                            <div class="mil-up mil-mb-60">
                                <?php echo wp_kses_post(wpautop(get_post_meta(get_the_ID(), '_portfolio_additional_info', true))); ?>
                            </div>


                            <?php if (get_post_meta(get_the_ID(), '_portfolio_website', true)) : ?>
                                <a data-no-swup href="<?php echo esc_url(get_post_meta(get_the_ID(), '_portfolio_website', true)); ?>" target="_blank" class="mil-link mil-dark mil-up mil-arrow-place">
                                    <span><?php esc_html_e("Visit website", 'teraformed'); ?></span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <?php
                        $portfolio_images = get_post_meta(get_the_ID(), '_portfolio_images', true);
                        if (!empty($portfolio_images)) :
                            foreach ($portfolio_images as $image_id) :
                                $image = wp_get_attachment_image_src($image_id, 'full');
                                if ($image) :
                        ?>
                                <div class="mil-image-frame mil-horizontal mil-up mil-mb-30">
                                    <img src="<?php echo esc_url($image[0]); ?>" alt="<?php echo esc_attr(get_post_meta($image_id, '_wp_attachment_image_alt', true)); ?>">
                                    <a data-fancybox="gallery" data-no-swup href="<?php echo esc_url($image[0]); ?>" class="mil-zoom-btn">
                                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/icons/zoom.svg" alt="zoom">
                                    </a>
                                </div>
                        <?php
                                endif;
                            endforeach;
                        endif;
                        ?>
                    </div>
                </div>

                <!-- Navigation to next/previous projects -->
                <div class="mil-works-nav mil-up">
                    <?php
                    $prev_post = get_previous_post();
                    $next_post = get_next_post();
                    ?>
                    <?php if ($prev_post) : ?>
                        <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>" class="mil-link mil-dark mil-arrow-place mil-icon-left">
                            <span><?php esc_html_e("Prev project", 'teraformed'); ?></span>
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo esc_url(get_post_type_archive_link('portfolio')); ?>" class="mil-link mil-dark">
                        <span><?php esc_html_e("All projects", 'teraformed'); ?></span>
                    </a>
                    <?php if ($next_post) : ?>
                        <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>" class="mil-link mil-dark mil-arrow-place">
                            <span><?php esc_html_e("Next project", 'teraformed'); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <!-- project end -->
    </div>
</div>
<!-- content end -->

<?php
get_footer();
?>