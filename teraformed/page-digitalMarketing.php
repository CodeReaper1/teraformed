<?php
/**
 * Template Name: Digital Marketing
 */
?>
<?php get_header();?>

    <div class="mil-content">
            <div id="swupMain" class="mil-main-transition">

                <!-- banner -->
                <div class="mil-inner-banner">
                    <div class="mil-animation-frame">
                        <div class="mil-animation mil-position-4 mil-dark mil-scale" data-value-1="6" data-value-2="1.4"></div>
                    </div>
                    <div class="mil-banner-content mil-up">
                        <div class="container">
                            <ul class="mil-breadcrumbs mil-mb-60">
                                <li><a href="https://apexdigital.dev/"><?php esc_html_e("Homepage", 'teraformed'); ?></a></li>
                                <li><a href="<?php echo get_permalink( get_page_by_path( 'services' ) ); ?>"><?php esc_html_e("Services", 'teraformed'); ?></a></li>
                                <li><a href="<?php echo get_permalink( get_the_ID() ); ?>"><?php esc_html_e("Service", 'teraformed'); ?></a></li>
                            </ul>
                            <h1 class="mil-mb-60"><?php esc_html_e("Digital ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("Marketing", 'teraformed'); ?></span><br><?php esc_html_e(" and ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("Content Management", 'teraformed'); ?></span></h1>
                            <a href="#service" class="mil-link mil-dark mil-arrow-place mil-down-arrow">
                                <span><?php esc_html_e("About service", 'teraformed'); ?></span>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- banner end -->

                <!-- service -->
                <section id="service">
                    <div class="container mil-p-120-90">
                        <div class="row justify-content-between">
                            <div class="col-lg-4 mil-relative mil-mb-90">

                                <h4 class="mil-up mil-mb-30"><?php esc_html_e("Our ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("Approach", 'teraformed'); ?></span><?php esc_html_e(" ", 'teraformed'); ?><br><?php esc_html_e("and ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("Work Specifics", 'teraformed'); ?></span></h4>
                                <p class="mil-up mil-mb-30"><?php esc_html_e("Let us handle everything concerning digital marketing for you. We help you figure out the right platforms, types of ads, content, and audience to build a winning ads strategy.", 'teraformed'); ?></p>
                                <div class="mil-up">
                                    <a href="<?php echo get_permalink( get_page_by_path( 'our-portfolio' ) ); ?>" class="mil-link mil-dark mil-arrow-place">
                                        <span><?php esc_html_e("View works", 'teraformed'); ?></span>
                                    </a>
                                </div>

                            </div>
                            <div class="col-lg-6">

                                <div class="mil-accordion-group mil-up">
                                    <div class="mil-accordion-menu">

                                        <p class="mil-accordion-head"><?php esc_html_e("PPC", 'teraformed'); ?></p>

                                        <div class="mil-symbol mil-h3">
                                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                                        </div>

                                    </div>
                                    <div class="mil-accordion-content">
                                        <p class="mil-mb-30"><?php esc_html_e("Pay Per Click is the essential for successful business. We can do the tests to determine exactly what type of content, audience, and platforms convert best.", 'teraformed'); ?></p>
                                    </div>
                                </div>

                                <div class="mil-accordion-group mil-up">
                                    <div class="mil-accordion-menu">

                                        <p class="mil-accordion-head"><?php esc_html_e("AD Creation", 'teraformed'); ?></p>

                                        <div class="mil-symbol mil-h3">
                                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                                        </div>

                                    </div>
                                    <div class="mil-accordion-content">
                                        <p class="mil-mb-30"><?php esc_html_e("We will create compelling ads that leverage current trends. We'll help you with the copy and all creatives.", 'teraformed'); ?></p>
                                    </div>
                                </div>

                                <div class="mil-accordion-group mil-up">
                                    <div class="mil-accordion-menu">

                                        <p class="mil-accordion-head"><?php esc_html_e("Social Media Management", 'teraformed'); ?></p>

                                        <div class="mil-symbol mil-h3">
                                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                                        </div>

                                    </div>
                                    <div class="mil-accordion-content">
                                        <p class="mil-mb-30"><?php esc_html_e("Our professionals will handle all social media content and help you grow your business", 'teraformed'); ?></p>
                                    </div>
                                </div>

                                <div class="mil-accordion-group mil-up">
                                    <div class="mil-accordion-menu">

                                        <p class="mil-accordion-head"><?php esc_html_e("Budget Optimization", 'teraformed'); ?></p>

                                        <div class="mil-symbol mil-h3">
                                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                                        </div>

                                    </div>
                                    <div class="mil-accordion-content">
                                        <p class="mil-mb-30"><?php esc_html_e("Wheter you just started your business or you are already have high budget, We at Apex Digital are here to help out businesses of any size.", 'teraformed'); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- service end -->

                <!-- prices -->
                <section class="mil-dark-bg">
                    <div class="mi-invert-fix">
                        <div class="container mil-p-120-120">
                            <div class="mil-center">
                                <h2 class="mil-muted mil-up mil-mb-30"><?php esc_html_e("Reasonable ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("prices", 'teraformed'); ?></span><?php esc_html_e(" ", 'teraformed'); ?><br><?php esc_html_e("for innovative ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("solutions", 'teraformed'); ?></span></h2>
                                <p class="mil-light-soft mil-up mil-mb-120"><?php esc_html_e("From Website copywriting to blog posts ", 'teraformed'); ?><br><?php esc_html_e(" Let Us get this done for you.", 'teraformed'); ?></p>
                            </div>

                            <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>" class="mil-price-card mil-choose mil-accent-cursor mil-up">
                                <div class="row align-items-center">
                                    <div class="col-lg-2">
                                        <div class="mil-price-number mil-mb-30"><span class="mil-muted mil-thin"><?php esc_html_e("1st", 'teraformed'); ?></span><span class="mil-accent"><?php esc_html_e("Step", 'teraformed'); ?></span></div>
                                    </div>
                                    <div class="col-lg-4">
                                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("Creating a ", 'teraformed'); ?><br><?php esc_html_e(" Strategy", 'teraformed'); ?></h5>
                                    </div>
                                    <div class="col-lg-4">
                                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("We listen & learn about your business & goals as we plan the outcome of your project together.", 'teraformed'); ?></p>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="mil-adaptive-right mil-mb-30">
                                            <div class="mil-button mil-icon-button-sm mil-arrow-place"></div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>" class="mil-price-card mil-choose mil-accent-cursor mil-up">
                                <div class="row align-items-center">
                                    <div class="col-lg-2">
                                        <div class="mil-price-number mil-mb-30"><span class="mil-muted mil-thin"><?php esc_html_e("2nd", 'teraformed'); ?></span><span class="mil-accent"><?php esc_html_e("Step", 'teraformed'); ?></span></div>
                                    </div>
                                    <div class="col-lg-4">
                                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("We Then ", 'teraformed'); ?><br><?php esc_html_e("Choose a Plan", 'teraformed'); ?></h5>
                                    </div>
                                    <div class="col-lg-4">
                                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("Likes, Followers, & Interaction is key when it comes to growing your brand on social media.", 'teraformed'); ?></p>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="mil-adaptive-right mil-mb-30">
                                            <div class="mil-button mil-icon-button-sm mil-arrow-place"></div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>" class="mil-price-card mil-choose mil-accent-cursor mil-up">
                                <div class="row align-items-center">
                                    <div class="col-lg-2">
                                        <div class="mil-price-number mil-mb-30"><span class="mil-muted mil-thin"><?php esc_html_e("3rd", 'teraformed'); ?></span><span class="mil-accent"><?php esc_html_e("Step", 'teraformed'); ?></span></div>
                                    </div>
                                    <div class="col-lg-4">
                                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("Initiate", 'teraformed'); ?><br><?php esc_html_e("Content & Copy", 'teraformed'); ?></h5>
                                    </div>
                                    <div class="col-lg-4">
                                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("Once the media & copy is approved, we'll get everything schedule & posted to your social media pages.", 'teraformed'); ?></p>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="mil-adaptive-right mil-mb-30">
                                            <div class="mil-button mil-icon-button-sm mil-arrow-place"></div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <div class="mil-center">
                                <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>" class="mil-button  mil-arrow-place">
                                    <span><?php esc_html_e("individual Meeting", 'teraformed'); ?></span>
                                </a>
                            </div>

                        </div>
                    </div>
                </section>
                <!-- prices end -->

                <!-- other services -->
                <section>
                    <div class="container mil-p-120-90">
                        <div class="row align-items-center mil-mb-30">
                            <div class="col-lg-6 mil-mb-30">
                                <h3 class="mil-up"><?php esc_html_e("Web Development Portfolio", 'teraformed'); ?></h3>
                            </div>
                            <div class="col-lg-6 mil-mb-30">
                                <div class="mil-adaptive-right mil-up">
                                    <a href="<?php echo get_permalink( get_page_by_path( 'services' ) ); ?>" class="mil-link mil-dark mil-arrow-place">
                                        <span><?php esc_html_e("View all", 'teraformed'); ?></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4">

                                <a href="https://apexdigital.dev/portfolio/titlea/" class="mil-service-card-lg mil-other-card mil-more mil-mb-30">
                                    <h4 class="mil-up mil-mb-30"><?php esc_html_e("Phyto Life", 'teraformed'); ?></h4>
                                    <p class="mil-descr mil-up mil-mb-30"><?php esc_html_e("Online Pharmacy", 'teraformed'); ?></p>
                                    <ul class="mil-service-list mil-dark mil-mb-30">
                                        <li class="mil-up"><?php esc_html_e("37x Return on Investment", 'teraformed'); ?></li>
                                        <li class="mil-up"><?php esc_html_e("130% Increase in Conversions", 'teraformed'); ?></li>
                                    </ul>

                                </a>

                            </div>
                            <div class="col-lg-4">

                                <a href="https://apexdigital.dev/portfolio/robin-ruth/" class="mil-service-card-lg mil-other-card mil-more mil-mb-30">
                                    <h4 class="mil-up mil-mb-30"><?php esc_html_e("Robin Ruth", 'teraformed'); ?></h4>
                                    <p class="mil-descr mil-up mil-mb-30"><?php esc_html_e("Accessories Store", 'teraformed'); ?></p>
                                    <ul class="mil-service-list mil-dark mil-mb-30">
                                        <li class="mil-up"><?php esc_html_e("47x Return on Investment", 'teraformed'); ?></li>
                                        <li class="mil-up"><?php esc_html_e("220% Increase in Conversions", 'teraformed'); ?></li>
                                    </ul>

                                </a>

                            </div>
                            <div class="col-lg-4">

                                <a href="https://apexdigital.dev/portfolio/manekin/" class="mil-service-card-lg mil-other-card mil-more mil-mb-30">
                                    <h4 class="mil-up mil-mb-30"><?php esc_html_e("Manekin", 'teraformed'); ?></h4>
                                    <p class="mil-descr mil-up mil-mb-30"><?php esc_html_e("Restaurant Chain", 'teraformed'); ?></p>
                                    <ul class="mil-service-list mil-dark mil-mb-30">
                                        <li class="mil-up"><?php esc_html_e("30x Return on Investment", 'teraformed'); ?></li>
                                        <li class="mil-up"><?php esc_html_e("180% Increase in Conversions", 'teraformed'); ?></li>
                                    </ul>

                                </a>

                            </div>
                        </div>
                    </div>
                </section>                <!-- other services end -->

                <?php get_footer();?>
                </html>