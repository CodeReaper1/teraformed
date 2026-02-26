<?php
/**
 * Template Name: SEO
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
                            <h1 class="mil-mb-60"><?php esc_html_e("Search ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("Engine", 'teraformed'); ?></span><br><span class="mil-thin"><?php esc_html_e("Optimization", 'teraformed'); ?></span></h1>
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

                                <h4 class="mil-up mil-mb-30"><?php esc_html_e("Don't ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("Let Your Competitors", 'teraformed'); ?></span><?php esc_html_e(" ", 'teraformed'); ?><br><?php esc_html_e("To ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e(" Outrank Your Presence", 'teraformed'); ?></span></h4>
                                <p class="mil-up mil-mb-30"><?php esc_html_e("At our agency, we have a unique approach towards the search engine optimization. We believe in optimizing not only to look great on paper, but to bring results and growth as well.", 'teraformed'); ?></p>
                                <div class="mil-up">
                                    <a href="<?php echo get_permalink( get_page_by_path( 'our-portfolio' ) ); ?>" class="mil-link mil-dark mil-arrow-place">
                                        <span><?php esc_html_e("View Our Portfolio", 'teraformed'); ?></span>
                                    </a>
                                </div>

                            </div>
                            <div class="col-lg-6">

                                <div class="mil-accordion-group mil-up">
                                    <div class="mil-accordion-menu">

                                        <p class="mil-accordion-head"><?php esc_html_e("Organic Traffic", 'teraformed'); ?></p>

                                        <div class="mil-symbol mil-h3">
                                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                                        </div>

                                    </div>
                                    <div class="mil-accordion-content">
                                        <p class="mil-mb-30"><?php esc_html_e("Organic traffic is often a person that actively searches for something specific, which means they are further along in the buying process. These visitors are more likely to convert if the content they find matches their needs.", 'teraformed'); ?></p>

                                        <p class="mil-mb-30"><?php esc_html_e("Unlike the paid traffic, which stops when the budget is cut, organic traffic builds over time and offers sustainable growth. SEO strategies, though slower to show results, often result in long-term benefits with ongoing visibility.", 'teraformed'); ?></p>

                                        <p class="mil-mb-30"><?php esc_html_e("Ranking high gives your site credibility. Users often trust organic search results more than sponsored ads, especially when your site appears consistently throughout different keywords and topics.", 'teraformed'); ?></p>

                                    </div>
                                </div>

                                <div class="mil-accordion-group mil-up">
                                    <div class="mil-accordion-menu">

                                        <p class="mil-accordion-head"><?php esc_html_e("Conversions", 'teraformed'); ?></p>

                                        <div class="mil-symbol mil-h3">
                                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                                        </div>

                                    </div>
                                    <div class="mil-accordion-content">
                                        <p class="mil-mb-30"><?php esc_html_e("The key factors in improving conversions is ensuring that the landing pages are well-designed, fast, and relevant.", 'teraformed'); ?></p>
                                        <p class="mil-mb-30"><?php esc_html_e("A crucial part of conversions through SEO is matching your content with the intent behind the user’s search, which leads to increasing the chances of turning visitors into customers.", 'teraformed'); ?></p>
                                    </div>
                                </div>

                                <div class="mil-accordion-group mil-up">
                                    <div class="mil-accordion-menu">

                                        <p class="mil-accordion-head"><?php esc_html_e("Expertise & Authority", 'teraformed'); ?></p>

                                        <div class="mil-symbol mil-h3">
                                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                                        </div>

                                    </div>
                                    <div class="mil-accordion-content">
                                        <p class="mil-mb-30"><?php esc_html_e("Websites with deep understanding of their subject matter are going to rank higher. This means creating content by experts, showcasing credentials, and providing in-depth, accurate information.", 'teraformed'); ?></p>
                                        <p class="mil-mb-30"><?php esc_html_e("Authority is about how reputable your website is within your industry. This can be established through quality backlinks from authoritative sites, mentions from recognized industry leaders, and producing content that is widely shared and cited.", 'teraformed'); ?></p>
                                        <p class="mil-mb-30"><?php esc_html_e("Trust comes from having transparent business practices, clear contact information, secure websites (SSL certificates), and positive reviews. User trust is an increasingly important ranking factor.", 'teraformed'); ?></p>
                                    </div>
                                </div>

                                <div class="mil-accordion-group mil-up">
                                    <div class="mil-accordion-menu">

                                        <p class="mil-accordion-head"><?php esc_html_e("Functionality & Speed", 'teraformed'); ?></p>

                                        <div class="mil-symbol mil-h3">
                                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                                        </div>

                                    </div>
                                    <div class="mil-accordion-content">
                                        <p class="mil-mb-30"><?php esc_html_e("Page load time is a major factor in SEO. A slow website can negatively impact user experience, leading to higher bounce rates and lower rankings. Speed is a direct ranking factor in Google’s algorithm, particularly for mobile searches.", 'teraformed'); ?></p>
                                        <p class="mil-mb-30"><?php esc_html_e("The mobile version of your site is what’s primarily used for ranking and indexing. Ensuring that your site is fully optimized for mobile is crucial.", 'teraformed'); ?></p>
                                        <p class="mil-mb-30"><?php esc_html_e("Your website’s functionality plays a major role in the SEO success. Search engines reward sites that are easy to navigate, completely functional, and free of errors.", 'teraformed'); ?></p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </section>
                <!-- service end -->

                <!-- prices -->
                <!-- prices -->
                <section class="mil-dark-bg">
    <div class="mi-invert-fix">
        <div class="container mil-p-120-120">
            <div class="mil-center">
                <h2 class="mil-muted mil-up mil-mb-30"><?php esc_html_e("Reasonable ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("prices", 'teraformed'); ?></span><?php esc_html_e(" ", 'teraformed'); ?><br><?php esc_html_e("for innovative ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("SEO solutions", 'teraformed'); ?></span></h2>
                <p class="mil-light-soft mil-up mil-mb-120"><?php esc_html_e("At our agency, we take a results-driven approach to SEO. ", 'teraformed'); ?><br><?php esc_html_e("We believe in boosting your online presence and improving search rankings with targeted, effective strategies.", 'teraformed'); ?></p>
            </div>

            <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>" class="mil-price-card mil-choose mil-accent-cursor mil-up">
                <div class="row align-items-center">
                    <div class="col-lg-2">
                        <div class="mil-price-number mil-mb-30"><span class="mil-muted mil-thin"><?php esc_html_e("1st", 'teraformed'); ?></span><span class="mil-accent"><?php esc_html_e("step", 'teraformed'); ?></span></div>
                    </div>
                    <div class="col-lg-4">
                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("SEO Audit & Analysis", 'teraformed'); ?></h5>
                    </div>
                    <div class="col-lg-4">
                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("We start with an in-depth audit of your website’s current SEO performance, identifying strengths, weaknesses, and opportunities for improvement.", 'teraformed'); ?></p>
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
                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("Keyword Research & Strategy", 'teraformed'); ?></h5>
                    </div>
                    <div class="col-lg-4">
                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("We identify the most relevant and high-traffic keywords for your business, developing a customized SEO strategy that targets your specific audience.", 'teraformed'); ?></p>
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
                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("On-Page Optimization", 'teraformed'); ?></h5>
                    </div>
                    <div class="col-lg-4">
                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("We optimize your website’s on-page elements such as meta tags, content, internal linking, and image optimization to boost its visibility in search engines.", 'teraformed'); ?></p>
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
                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("Link Building & Off-Page SEO", 'teraformed'); ?></h5>
                    </div>
                    <div class="col-lg-4">
                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("We build high-quality backlinks and implement off-page SEO strategies that increase your website’s authority and credibility in the eyes of search engines.", 'teraformed'); ?></p>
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