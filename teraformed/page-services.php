<?php
/**
 * Template Name: Services Template
 */
?>

<?php get_header();?>

        <!-- content -->
        <div class="mil-content">
            <div id="swupMain" class="mil-main-transition">

                <!-- banner -->
                <div class="mil-dark-bg">
                    <div class="mil-inner-banner">
                        <div class="mi-invert-fix">
                            <div class="mil-banner-content mil-up">
                                <div class="mil-animation-frame">
                                    <div class="mil-animation mil-position-4 mil-scale" data-value-1="6" data-value-2="1.4"></div>
                                </div>
                                <div class="container">
                                    <ul class="mil-breadcrumbs mil-light mil-mb-60">
                                        <li><a href="https://apexdigital.dev/"><?php esc_html_e("Homepage", 'teraformed'); ?></a></li>
                                        <li><a href="<?php echo get_permalink( get_page_by_path( 'services' ) ); ?>"><?php esc_html_e("Services", 'teraformed'); ?></a></li>
                                    </ul>
                                    <h1 class="mil-muted mil-mb-60"><?php esc_html_e("This is ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("what", 'teraformed'); ?></span><br><?php esc_html_e(" we do ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("best", 'teraformed'); ?></span></h1>
                                    <a href="#services" class="mil-link mil-accent mil-arrow-place mil-down-arrow">
                                        <span><?php esc_html_e("Our services", 'teraformed'); ?></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- banner end -->

                    <!-- services -->
                    <section id="services">
                        <div class="mi-invert-fix">
                            <div class="container mil-p-120-60">
                                <div class="row">
                                    <div class="col-lg-5">

                                        <div class="mil-lines-place mil-light"></div>

                                    </div>
                                    <div class="col-lg-7">
                                        <div class="row">
                                            <div class="col-md-6 col-lg-6">
                                                <a href="<?php echo get_permalink( get_page_by_path( 'web-development' ) ); ?>" class="mil-service-card-lg mil-more mil-accent-cursor mil-offset">
                                                    <h4 class="mil-muted mil-up mil-mb-30"><?php esc_html_e("Web ", 'teraformed'); ?><br><?php esc_html_e("Development", 'teraformed'); ?></h4>
                                                    <p class="mil-descr mil-light-soft mil-up mil-mb-30"><?php esc_html_e("We believe that your website is the heart of your online presence.", 'teraformed'); ?></p>
                                                    <ul class="mil-service-list mil-light mil-mb-30">
                                                        <li class="mil-up"><?php esc_html_e("Competitive Rates", 'teraformed'); ?></li>
                                                        <li class="mil-up"><?php esc_html_e("Custom Development", 'teraformed'); ?></li>
                                                        <li class="mil-up"><?php esc_html_e("Accessibility & SEO First", 'teraformed'); ?></li>
                                                        <li class="mil-up"><?php esc_html_e("Dedicated Hosting & Support", 'teraformed'); ?></li>
                                                    </ul>
                                                    <div class="mil-link mil-accent mil-arrow-place mil-up">
                                                        <span><?php esc_html_e("Read more", 'teraformed'); ?></span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-md-6 col-lg-6">
                                                <a href="<?php echo get_permalink( get_page_by_path( 'seo' ) ); ?>" class="mil-service-card-lg mil-more mil-accent-cursor">
                                                    <h4 class="mil-muted mil-up mil-mb-30"><?php esc_html_e("Search Engine ", 'teraformed'); ?><br><?php esc_html_e("Optimization", 'teraformed'); ?></h4>
                                                    <p class="mil-descr mil-light-soft mil-up mil-mb-30"><?php esc_html_e("We believe in optimizing not only to look great on paper, but to bring results and growth as well.", 'teraformed'); ?></p>
                                                    <ul class="mil-service-list mil-light mil-mb-30">
                                                        <li class="mil-up"><?php esc_html_e("Organic Traffic", 'teraformed'); ?></li>
                                                        <li class="mil-up"><?php esc_html_e("Conversions", 'teraformed'); ?></li>
                                                        <li class="mil-up"><?php esc_html_e("Expertise & Authority", 'teraformed'); ?></li>
                                                        <li class="mil-up"><?php esc_html_e("Functionality Speed", 'teraformed'); ?></li>
                                                    </ul>
                                                    <div class="mil-link mil-accent mil-arrow-place mil-up">
                                                        <span><?php esc_html_e("Read more", 'teraformed'); ?></span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-md-6 col-lg-6">
                                                <a href="<?php echo get_permalink( get_page_by_path( 'digital-marketing-and-content-moderation' ) ); ?>" class="mil-service-card-lg mil-more mil-accent-cursor mil-offset">
                                                    <h4 class="mil-muted mil-up mil-mb-30"><?php esc_html_e("Digital Marketing ", 'teraformed'); ?><br><?php esc_html_e("and Content Management", 'teraformed'); ?></h4>
                                                    <p class="mil-descr mil-light-soft mil-up mil-mb-30"><?php esc_html_e("Let us handle everything concerning digital marketing for you.", 'teraformed'); ?></p>
                                                    <ul class="mil-service-list mil-light mil-mb-30">
                                                        <li class="mil-up"><?php esc_html_e("PPC", 'teraformed'); ?></li>
                                                        <li class="mil-up"><?php esc_html_e("AD Creation", 'teraformed'); ?></li>
                                                        <li class="mil-up"><?php esc_html_e("Social Media Management", 'teraformed'); ?></li>
                                                        <li class="mil-up"><?php esc_html_e("Budget Optimization", 'teraformed'); ?></li>
                                                    </ul>
                                                    <div class="mil-link mil-accent mil-arrow-place mil-up">
                                                        <span><?php esc_html_e("Read more", 'teraformed'); ?></span>
                                                    </div>
                                                </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <!-- services end -->

                <!-- call to action -->
                <section class="mil-soft-bg">
                    <div class="container mil-p-120-120">
                        <div class="row">
                            <div class="col-lg-10">

                                <span class="mil-suptitle mil-suptitle-right mil-suptitle-dark mil-up"><?php esc_html_e("Looking to make your mark? We'll help you turn ", 'teraformed'); ?><br><?php esc_html_e(" your project into a success story.", 'teraformed'); ?></span>

                            </div>
                        </div>
                        <div class="mil-center">
                            <h2 class="mil-up mil-mb-60"><?php esc_html_e("Let’s make an ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("impact", 'teraformed'); ?></span><br><?php esc_html_e(" together. Ready ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("when you are", 'teraformed'); ?></span></h2>
                            <div class="mil-up"><a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>" class="mil-button mil-arrow-place"><span><?php esc_html_e("Contact us", 'teraformed'); ?></span></a></div>
                        </div>
                    </div>
                </section>
                <!-- call to action end -->
                <?php get_footer();?>
                </html>