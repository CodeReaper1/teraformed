<?php
/**
 * Template Name: Web Development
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
                                <li><a href="<?php echo get_permalink( get_the_ID() ); ?>
"><?php esc_html_e("Service", 'teraformed'); ?></a></li>
                            </ul>
                            <h1 class="mil-mb-60"><?php esc_html_e("Website ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("Design", 'teraformed'); ?></span><br><?php esc_html_e(" and ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("Development", 'teraformed'); ?></span></h1>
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

                                <h4 class="mil-up mil-mb-30"><?php esc_html_e("Experience ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("the power of ", 'teraformed'); ?></span><?php esc_html_e(" ", 'teraformed'); ?><br><?php esc_html_e("Professional ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("web design", 'teraformed'); ?></span></h4>
                                <p class="mil-up mil-mb-30"><?php esc_html_e("We believe that your website is the heart of your online presence. That’s why we offer professional website design services that are will be made into your specific needs and goals.", 'teraformed'); ?></p>
                                <div class="mil-up">
                                    <a href="<?php echo get_permalink( get_page_by_path( 'our-portfolio' ) ); ?>" class="mil-link mil-dark mil-arrow-place">
                                        <span><?php esc_html_e("View works", 'teraformed'); ?></span>
                                    </a>
                                </div>

                            </div>
                            <div class="col-lg-6">

                                <div class="mil-accordion-group mil-up">
                                    <div class="mil-accordion-menu">

                                        <p class="mil-accordion-head"><?php esc_html_e("Competitive Rates", 'teraformed'); ?></p>

                                        <div class="mil-symbol mil-h3">
                                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                                        </div>

                                    </div>
                                    <div class="mil-accordion-content">
                                        <p class="mil-mb-30"><?php esc_html_e("We at Apex Digital offer transparent pricing with custom digital solutions that meet your objective and budget.", 'teraformed'); ?></p>

                                        <p class="mil-mb-30"><?php esc_html_e("Keeping the standard high while keeping it affordable.", 'teraformed'); ?></p>

                                    </div>
                                </div>

                                <div class="mil-accordion-group mil-up">
                                    <div class="mil-accordion-menu">

                                        <p class="mil-accordion-head"><?php esc_html_e("Custom Development", 'teraformed'); ?></p>

                                        <div class="mil-symbol mil-h3">
                                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                                        </div>

                                    </div>
                                    <div class="mil-accordion-content">
                                        <p class="mil-mb-30"><?php esc_html_e("No templates, only complete websites and asset designs created to your liking and targeted audience.", 'teraformed'); ?></p>
                                    </div>
                                </div>

                                <div class="mil-accordion-group mil-up">
                                    <div class="mil-accordion-menu">

                                        <p class="mil-accordion-head"><?php esc_html_e("Accessibility & SEO First", 'teraformed'); ?></p>

                                        <div class="mil-symbol mil-h3">
                                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                                        </div>

                                    </div>
                                    <div class="mil-accordion-content">
                                        <p class="mil-mb-30"><?php esc_html_e("Our websites don’t rely on templates – we approach all projects with an SEO-first perspective focused on driving conversions.", 'teraformed'); ?></p>
                                    </div>
                                </div>

                                <div class="mil-accordion-group mil-up">
                                    <div class="mil-accordion-menu">

                                        <p class="mil-accordion-head"><?php esc_html_e("Dedicated Hosting & Support", 'teraformed'); ?></p>

                                        <div class="mil-symbol mil-h3">
                                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                                        </div>

                                    </div>
                                    <div class="mil-accordion-content">
                                        <p class="mil-mb-30"><?php esc_html_e("We provide secured hosting backed by SSDs, content delivery networks, and automated updates for faster load times. 24/7 Support ready to assist you at any given time.", 'teraformed'); ?></p>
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
                <p class="mil-light-soft mil-up mil-mb-120"><?php esc_html_e("At our agency, we have a unique approach to web design and development. ", 'teraformed'); ?><br><?php esc_html_e("We believe in creating in terms of user experience, functionality, and long-term value.", 'teraformed'); ?></p>
            </div>

            <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>" class="mil-price-card mil-choose mil-accent-cursor mil-up">
                <div class="row align-items-center">
                    <div class="col-lg-2">
                        <div class="mil-price-number mil-mb-30"><span class="mil-muted mil-thin"><?php esc_html_e("1st", 'teraformed'); ?></span><span class="mil-accent"><?php esc_html_e("step", 'teraformed'); ?></span></div>
                    </div>
                    <div class="col-lg-4">
                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("Discovery & Planning", 'teraformed'); ?></h5>
                    </div>
                    <div class="col-lg-4">
                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("We start with a deep understanding of your goals and requirements, ensuring we align with your business vision and objectives.", 'teraformed'); ?></p>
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
                        <div class="mil-price-number mil-mb-30"><span class="mil-muted mil-thin"><?php esc_html_e("2nd", 'teraformed'); ?></span><span class="mil-accent"><?php esc_html_e("step", 'teraformed'); ?></span></div>
                    </div>
                    <div class="col-lg-4">
                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("Wireframing & Prototyping", 'teraformed'); ?></h5>
                    </div>
                    <div class="col-lg-4">
                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("Next, we create wireframes and prototypes to visualize your website's structure, ensuring a seamless user experience.", 'teraformed'); ?></p>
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
                        <div class="mil-price-number mil-mb-30"><span class="mil-muted mil-thin"><?php esc_html_e("3rd", 'teraformed'); ?></span><span class="mil-accent"><?php esc_html_e("step", 'teraformed'); ?></span></div>
                    </div>
                    <div class="col-lg-4">
                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("Development & Testing", 'teraformed'); ?></h5>
                    </div>
                    <div class="col-lg-4">
                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("We build the website using the latest technologies, ensuring it’s fully functional, secure, and tested across devices and browsers.", 'teraformed'); ?></p>
                    </div>
                    <div class="col-lg-2">
                        <div class="mil-adaptive-right mil-mb-30">
                            <div class="mil-button mil-icon-button-sm mil-arrow-place"></div>
                        </div>
                    </div>
                </div>
            </a>
            <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>" class="mil-price-card mil-choose mil-accent-cursor mil-up mil-mb-60">
                <div class="row align-items-center">
                    <div class="col-lg-2">
                        <div class="mil-price-number mil-mb-30"><span class="mil-muted mil-thin"><?php esc_html_e("4th", 'teraformed'); ?></span><span class="mil-accent"><?php esc_html_e("step", 'teraformed'); ?></span></div>
                    </div>
                    <div class="col-lg-4">
                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("Launch & Support", 'teraformed'); ?></h5>
                    </div>
                    <div class="col-lg-4">
                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("We launch your site and offer ongoing support, including hosting, updates, and maintenance, to ensure it continues to perform at its best.", 'teraformed'); ?></p>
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
                    <span><?php esc_html_e("individual solution", 'teraformed'); ?></span>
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