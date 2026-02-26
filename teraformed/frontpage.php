<?php
/**
 * Template Name: Front Page Template
 */
?>
<?php get_header();?>

        <!-- content -->
        <div class="mil-content">
            <div id="swupMain" class="mil-main-transition">

                <!-- banner -->
                <section class="mil-banner mil-dark-bg">
                    
                    
                       <div id="the-modal-custom-plugin-debug">
                <?php echo do_shortcode('[phpinfo_modal]');?>
                </div>
                    
                    <div class="mi-invert-fix">
                        <div class="mil-animation-frame">
                            <div class="mil-animation mil-position-1 mil-scale" data-value-1="7" data-value-2="1.6"></div>
                            <div class="mil-animation mil-position-2 mil-scale" data-value-1="4" data-value-2="1"></div>
                            <div class="mil-animation mil-position-3 mil-scale" data-value-1="1.2" data-value-2=".1"></div>
                        </div>

                        <div class="mil-gradient"></div>

                        <div class="container">
                            <div class="mil-banner-content mil-up">

                                <h1 class="mil-muted mil-mb-60">APEX DIGITAL <br><span class="mil-thin"><?php esc_html_e("The Agency that meets", 'teraformed'); ?></span><?php esc_html_e(" ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e(" all digital needs.", 'teraformed'); ?></span></h1>
                                <div class="row">
                                    <div class="col-md-7 col-lg-5">

                                        <p style="color:white; margin-bottom: 2rem; will-change: transform;"><?php esc_html_e("We at Apex Digital are honored to partake in the success of every business we have worked with.", 'teraformed'); ?></p>

                                    </div>
                                </div>

                                <a href="<?php echo get_permalink( get_page_by_path( 'services' ) ); ?>" class="mil-button mil-arrow-place mil-btn-space">
                                    <span><?php esc_html_e("Our Services", 'teraformed'); ?></span>
                                </a>

                                <a href="<?php echo get_permalink( get_page_by_path( 'our-portfolio' ) ); ?>" class="mil-link mil-muted mil-arrow-place">
                                    <span><?php esc_html_e("Portfolio", 'teraformed'); ?></span>
                                </a>

                                <div class="mil-circle-text">
                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 300 300" enable-background="new 0 0 300 300" xml:space="preserve" class="mil-ct-svg mil-rotate" data-value="360">
                                        <defs>
                                            <path id="circlePath" d="M 150, 150 m -60, 0 a 60,60 0 0,1 120,0 a 60,60 0 0,1 -120,0 " />
                                        </defs>
                                        <circle cx="150" cy="100" r="75" fill="none" />
                                        <g>
                                            <use xlink:href="#circlePath" fill="none" />
                                            <text style="letter-spacing: 6.5px">
                                                <!-- circle text -->
                                                <textPath xlink:href="#circlePath"><?php esc_html_e("Scroll down - Scroll down - ", 'teraformed'); ?></textPath>
                                            </text>
                                        </g>
                                    </svg>
                                    <a href="#about" class="mil-button mil-arrow-place mil-icon-button mil-arrow-down"></a>
                                </div>

                            </div>
                        </div>
                    </div>
                </section>
                <!-- banner end -->
            
                <!-- about --> 
                <section id="about">
                    <div class="container mil-p-120-30">
                        <div class="row justify-content-between align-items-center">
                            <div class="col-lg-6 col-xl-5">

                            <div class="mil-mb-90">
    <h2 class="mil-up mil-mb-60"><?php esc_html_e("Search Engine Optimization", 'teraformed'); ?><br><span class="mil-thin"></span></h2>
    <p class="mil-up mil-mb-30"><?php esc_html_e("We know the feeling when you were promised something and not delivered, but what we could always deliver is transparency.", 'teraformed'); ?></p>

    <h4 class="mil-up mil-mb-60"><?php esc_html_e("We take care of all your SEO needs.", 'teraformed'); ?><br><span class="mil-thin"></span></h4>
    <p class="mil-up mil-mb-30"><?php esc_html_e("Our team will select the right keywords for your business allowing you to attract the right audience and rank higher.", 'teraformed'); ?></p>

    <ul class="mil-up mil-mb-30 bullets-container">
        <li class="mil-up mil-mb-30 bullets"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/Group-11.png" alt="icon" class="icon icons-homepage"><?php esc_html_e("Keyword & Competitor Research", 'teraformed'); ?></li>
        <li class="mil-up mil-mb-30 bullets"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/Group-12.png" alt="icon" class="icon icons-homepage"><?php esc_html_e("On-Page Optimization", 'teraformed'); ?></li>
        <li class="mil-up mil-mb-30 bullets"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/Group-13.png" alt="icon" class="icon icons-homepage"><?php esc_html_e("Technical SEO Improvements", 'teraformed'); ?></li>
        <li class="mil-up mil-mb-30 bullets"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/Group-14.png" alt="icon" class="icon icons-homepage"><?php esc_html_e("Link Building & Outreach", 'teraformed'); ?></li>
        <li class="mil-up mil-mb-30 bullets"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/Group-15.png" alt="icon" class="icon icons-homepage"><?php esc_html_e("Local SEO for Targeted Growth", 'teraformed'); ?></li>
        <li class="mil-up mil-mb-30 bullets"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/Group-16.png" alt="icon" class="icon icons-homepage"><?php esc_html_e("Content Strategy & Optimization", 'teraformed'); ?></li>
    </ul>
    <a id = "marketing-button-home" href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>" class="mil-services-button mil-button mil-arrow-place"><span><?php esc_html_e("Free SEO audit + strategy", 'teraformed'); ?></span></a>
</div>



                            </div>
                            <div class="col-lg-5">

                                <div class="mil-about-photo mil-mb-90">
                                    <div class="mil-lines-place"></div>
                                    <div class="mil-up mil-img-frame" style="padding-bottom: 160%;" id="img-to-edit-container1">
                                        <img src="https://apexdigital.dev/wp-content/uploads/2024/12/SEOPic1-1-scaled.webp" alt="img" class="mil-scale" data-value-1="1" data-value-2="1.2" id="imgtoedit1">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </section>
                <!-- about end -->
             
                <!-- services -->
                <section class="mil-dark-bg">
                    <div class="mi-invert-fix">
                        <div class="mil-animation-frame">
                            <div class="mil-animation mil-position-1 mil-scale" data-value-1="2.4" data-value-2="1.4" style="top: 300px; right: -100px"></div>
                            <div class="mil-animation mil-position-2 mil-scale" data-value-1="2" data-value-2="1" style="left: 150px"></div>
                        </div>
                        <div class="container mil-p-120-0">

                            <div class="mil-mb-120">
                                <div class="row">
                                    <div class="col-lg-10">

                                        <span class="mil-suptitle mil-light-soft mil-suptitle-right mil-up"><?php esc_html_e("Professionals focused on growing your brand.", 'teraformed'); ?></span>

                                    </div>
                                </div>

                                <div class="mil-complex-text justify-content-center mil-up mil-mb-15">

                     <!--               <span class="mil-text-image"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/1-scaled.jpg" alt="team"></span> -->
                                    <h2 class="mil-h1 mil-muted mil-center"><?php esc_html_e("WE Handle", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e(" The", 'teraformed'); ?></span></h2>

                                </div>
                                <div class="mil-complex-text justify-content-center mil-up">

                                    <h2 class="mil-h1 mil-muted mil-center"><?php esc_html_e("Web Design ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("for you.", 'teraformed'); ?></span></h2>
                                    <a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>" class="mil-services-button mil-button mil-arrow-place"><span><?php esc_html_e("Get a free AUDIT!", 'teraformed'); ?></span></a>

                                </div>
                            </div>

                            <div class="row mil-services-grid m-0 justify-content-center align-items-stretch">
                                <div class="col-md-6 col-lg-4 mil-services-grid-item p-0"> 

                                    <a href="<?php echo get_permalink( get_page_by_path( 'web-development' ) ); ?>" class="mil-service-card-sm mil-up">
                                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("Understanding ", 'teraformed'); ?><br><?php esc_html_e(" Your Vision", 'teraformed'); ?></h5>
                                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("We will hop on a call where we can freely discuss the vision that you have and let us know your targeted audience. This will allow us to form a solid plan for your goals.", 'teraformed'); ?></p>
                                        <div class="mil-button mil-icon-button-sm mil-arrow-place"></div>
                                    </a>

                                </div>
                                <div class="col-md-6 col-lg-4 mil-services-grid-item p-0">

                                    <a href="<?php echo get_permalink( get_page_by_path( 'web-development' ) ); ?>" class="mil-service-card-sm mil-up">
                                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("Designing and Building", 'teraformed'); ?></h5>
                                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("Once the plan is formed, our wonderful team will construct a solid and well-responsive website. You will receive updates as we align your expectations.", 'teraformed'); ?></p>
                                        <div class="mil-button mil-icon-button-sm mil-arrow-place"></div>
                                    </a>

                                </div>
                                <div class="col-md-6 col-lg-4 mil-services-grid-item p-0">

                                    <a href="<?php echo get_permalink( get_page_by_path( 'web-development' ) ); ?>" class="mil-service-card-sm mil-up">
                                        <h5 class="mil-muted mil-mb-30"><?php esc_html_e("Launch and Growth", 'teraformed'); ?></h5>
                                        <p class="mil-light-soft mil-mb-30"><?php esc_html_e("We’ll launch your website and ensure it’s optimized for search engines. Plus, we’ll provide guidance on digital marketing and content management so your business continues to grow.", 'teraformed'); ?></p>
                                        <div class="mil-button mil-icon-button-sm mil-arrow-place"></div>
                                    </a>

                                </div>
                              
                            </div>
                        </div>
                    </div>
                </section>
                <!-- services end -->

                <!-- team -->
                <section>
                    <div class="container mil-p-120-30">
                        <div class="row justify-content-between align-items-center">
                            <div id = "marketing-column"  class="col-lg-5 col-xl-4" style = "width: 50%">

                                <div class="mil-mb-90">
                                    <h2 class="mil-up mil-mb-60"><?php esc_html_e("Digital Marketing & Content Moderation", 'teraformed'); ?></h2>
                                    <p class="mil-up mil-mb-30"><?php esc_html_e("We will handle all the things related to PPC for you and help you devise a winning strategy for your ads.", 'teraformed'); ?></p>

                                    <p class="mil-up mil-mb-60"><?php esc_html_e("Everything is delivered based on the scale and the goals. PPC strategies vary in size and industry. We help you make sense of it all.", 'teraformed'); ?></p>
<!-- here are the bulletpoints with the icons-->

                                    <ul class="bullets-container">
                                    <li class="mil-up mil-mb-30 bullets"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/Group-1.png" alt="icon" class="icon icons-homepage"><?php esc_html_e("Audience + Competitor Research", 'teraformed'); ?></li>
                                    <li class="mil-up mil-mb-30 bullets"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/Group-2.png" alt="icon" class="icon icons-homepage"><?php esc_html_e("Ad Creation", 'teraformed'); ?></li>
                                    <li class="mil-up mil-mb-30 bullets"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/Group-3.png" alt="icon" class="icon icons-homepage"><?php esc_html_e("A/B Testing implementation", 'teraformed'); ?></li>
                                    <li class="mil-up mil-mb-30 bullets"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/Group-4.png" alt="icon" class="icon icons-homepage"><?php esc_html_e("Budget Optimization", 'teraformed'); ?></li>
                                    <li class="mil-up mil-mb-30 bullets"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/Group-5.png" alt="icon" class="icon icons-homepage"><?php esc_html_e("Reporting +Tracking", 'teraformed'); ?></li>
                                    </ul>
<!-- here are the bulletpoints with the icons-->

                                    <div class="mil-up"><a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>" class="mil-button mil-arrow-place mil-mb-60"><span><?php esc_html_e("Read more", 'teraformed'); ?></span></a></div>

                                    <h4 class="mil-up"><span class="mil-thin"><?php esc_html_e("We", 'teraformed'); ?></span><?php esc_html_e(" deliver ", 'teraformed'); ?><br><span class="mil-thin"><?php esc_html_e("exceptional", 'teraformed'); ?></span><?php esc_html_e(" results.", 'teraformed'); ?></h4>
                                </div>

                            </div>
                            <div class="col-lg-5">

<div class="mil-about-photo mil-mb-90">
    <div class="mil-lines-place"></div>
    <div class="mil-up mil-img-frame img-to-edit-container" id= "img-to-edit-container" style="padding-bottom: 160%;">
        <img src="https://apexdigital.dev/wp-content/uploads/2024/12/digitalmarketing-min.webp" alt="img" class="mil-scale img-to-edit" id="imgtoedit2" data-value-1="1" data-value-2="1.2">
    </div>
</div>

</div>
                        </div>
                    </div>
                </section>
                <!-- team end -->

                <!-- FAQ -->
                <section class="mil-soft-bg">
    <div class="container mil-p-120-120">
        <div class="row">
            <div class="col-lg-10">
                <span class="mil-suptitle mil-suptitle-right mil-suptitle-dark mil-up"><?php esc_html_e("FAQ", 'teraformed'); ?></span>
            </div>
        </div>

        <h2 class="mil-center mil-up mil-mb-60"><?php esc_html_e("  F", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("requently", 'teraformed'); ?></span><?php esc_html_e(" ", 'teraformed'); ?><br><?php esc_html_e("A", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("sked", 'teraformed'); ?></span><br><?php esc_html_e("Q", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("uestions", 'teraformed'); ?></span></h2>
        
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="mil-accordion-group mil-up">
                    <div class="mil-accordion-menu">
                        <p class="mil-accordion-head"><?php esc_html_e("What are web design and development services?", 'teraformed'); ?></p>
                        <div class="mil-symbol mil-h3">
                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                        </div>
                    </div>
                    <div class="mil-accordion-content">
                        <p class="mil-mb-30"><?php esc_html_e("Web design and development mainly includes building a wireframe, customer, and market research to finalize a website that matches the brand's vision and identity.", 'teraformed'); ?></p>
                    </div>
                </div>

                <div class="mil-accordion-group mil-up">
                    <div class="mil-accordion-menu">
                        <p class="mil-accordion-head"><?php esc_html_e("How much does a web development agency charge?", 'teraformed'); ?></p>
                        <div class="mil-symbol mil-h3">
                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                        </div>
                    </div>
                    <div class="mil-accordion-content">
                        <p class="mil-mb-30"><?php esc_html_e("The cost may range anywhere from $3,000 to $100,000 depending on the complexity of the design, amount of unique pages, the products, and the designer's functionality. Naturally, websites that are cost efficient tend to be more simplistic and straightforward.", 'teraformed'); ?></p>
                    </div>
                </div>

                <div class="mil-accordion-group mil-up">
                    <div class="mil-accordion-menu">
                        <p class="mil-accordion-head"><?php esc_html_e("Are SEO services worth the cost?", 'teraformed'); ?></p>
                        <div class="mil-symbol mil-h3">
                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                        </div>
                    </div>
                    <div class="mil-accordion-content">
                        <p class="mil-mb-30"><?php esc_html_e("The main goal of SEO is to grow your business organically, which in long term results in inevitable success.", 'teraformed'); ?></p>
                    </div>
                </div>

                <div class="mil-accordion-group mil-up">
                    <div class="mil-accordion-menu">
                        <p class="mil-accordion-head"><?php esc_html_e("Does SEO really work for small businesses?", 'teraformed'); ?></p>
                        <div class="mil-symbol mil-h3">
                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                        </div>
                    </div>
                    <div class="mil-accordion-content">
                        <p class="mil-mb-30"><?php esc_html_e("A larger SEO budget affects speed optimization, building backlinks, and ranking. Simply said, it is worth it on a lower budget, it may just take several additional months to see significant results.", 'teraformed'); ?></p>
                    </div>
                </div>

                <div class="mil-accordion-group mil-up">
                    <div class="mil-accordion-menu">
                        <p class="mil-accordion-head"><?php esc_html_e("What is PPC and how does it work?", 'teraformed'); ?></p>
                        <div class="mil-symbol mil-h3">
                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                        </div>
                    </div>
                    <div class="mil-accordion-content">
                        <p class="mil-mb-30"><?php esc_html_e("PPC, also known as pay-per-click is a process of running online advertisements, most common, and hence the term pay-per-click involves paying an online platform every time a user sees or clicks on your ad.", 'teraformed'); ?></p>
                    </div>
                </div>

                <div class="mil-accordion-group mil-up">
                    <div class="mil-accordion-menu">
                        <p class="mil-accordion-head"><?php esc_html_e("Why do you need PPC services?", 'teraformed'); ?></p>
                        <div class="mil-symbol mil-h3">
                            <div class="mil-plus"><?php esc_html_e("+", 'teraformed'); ?></div>
                            <div class="mil-minus"><?php esc_html_e("-", 'teraformed'); ?></div>
                        </div>
                    </div>
                    <div class="mil-accordion-content">
                        <p class="mil-mb-30"><?php esc_html_e("PPC is  essential element if you're looking to build brand awareness. PPC makes it possible to target a specific audience that may include age,country,gender e.t.c.", 'teraformed'); ?></p>
                    </div>
                </div>
</section>

                <!-- FAQ end -->

                <!-- partners -->
                <div class="mil-soft-bg">
                    <div class="container mil-p-0-120">

                        <div class="swiper-container mil-infinite-show mil-up">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/robinruth.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/simonhegele.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/phytolife.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/memoriez.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/mustijamirri.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/manekin.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/fili.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/juliusspital.png" alt="logo"></a>
                                </div>

                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/businessgarden.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/demium.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/expensepoint.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/auge.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/bainandcompany.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/10/accountor.png" alt="logo"></a>
                                </div>
                               
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/euphoria_resized.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/fit-residence_resized.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/goldsmith.png" alt="logo"></a>
                                </div>
                                <div class="swiper-slide">
                                    <a href="#." class="mil-partner-frame" style="width: 100px;"><img src="https://apexdigital.dev/wp-content/uploads/2024/12/goodys_resized.png" alt="logo"></a>
                                </div>


                            </div>
                        </div>

                    </div>
                </div>
                <!-- partners end -->

                <!-- blog -->
                        <section id = "blogs">
                        <div class="container mil-p-120-60">
                            <div class="row align-items-center mil-mb-30">
                                <div class="col-lg-6 mil-mb-30">
                                    <h3 class="mil-up"><?php esc_html_e("Recent Blogposts:", 'teraformed'); ?></h3>
                                </div>
                                <div class="col-lg-6 mil-mb-30">
                                    <div class="mil-adaptive-right mil-up">
                                        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="mil-link mil-dark mil-arrow-place">
                                            <span><?php esc_html_e("View all", 'teraformed'); ?></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <?php
                                $args = array(
                                    'post_type' => 'post',
                                    'posts_per_page' => 2,
                                    'post_status' => 'publish'
                                );
                                
                                $recent_posts = new WP_Query($args);
                                
                                if ($recent_posts->have_posts()) :
                                    while ($recent_posts->have_posts()) : $recent_posts->the_post();
                                ?>
                                    <div class="col-lg-6">
                                        <a href="<?php the_permalink(); ?>" class="mil-blog-card mil-mb-60">
                                            <div class="mil-cover-frame mil-up">
                                                <?php 
                                                if (has_post_thumbnail()) {
                                                    the_post_thumbnail('full', array('alt' => get_the_title()));
                                                }
                                                ?>
                                            </div>
                                            <div class="mil-post-descr">
                                                <div class="mil-labels mil-up mil-mb-30">
                                                    <?php
                                                    $categories = get_the_category();
                                                    if (!empty($categories)) {
                                                        echo '<div class="mil-label mil-upper mil-accent">' . esc_html($categories[0]->name) . '</div>';
                                                    }
                                                    ?>
                                                    <div class="mil-label mil-upper"><?php echo get_the_date('F d Y'); ?></div>
                                                </div>
                                                <h4 class="mil-up mil-mb-30"><?php the_title(); ?></h4>
                                                <p class="mil-post-text mil-up mil-mb-30">
                                                    <?php
                                                    if (has_excerpt()) {
                                                        echo wp_trim_words(get_the_excerpt(), 30);
                                                    } else {
                                                        echo wp_trim_words(get_the_content(), 30);
                                                    }
                                                    ?>
                                                </p>
                                                <div class="mil-link mil-dark mil-arrow-place mil-up">
                                                    <span><?php esc_html_e("Read more", 'teraformed'); ?></span>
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
                <!-- blog end -->

                <?php get_footer();?>

                </html>