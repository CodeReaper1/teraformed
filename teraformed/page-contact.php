<?php
/**
 * Template Name: Contact Page Template
 */
?>

<?php get_header();?>

        <!-- content -->
        <div class="mil-content">
            <div id="swupMain" class="mil-main-transition">

                <!-- banner -->
                <div class="mil-inner-banner mil-p-0-120">
                    <div class="mil-banner-content mil-center mil-up">
                        <div class="container">
                            <ul class="mil-breadcrumbs mil-center mil-mb-60">
                                <li><a href="https://apexdigital.dev"><?php esc_html_e("Homepage", 'teraformed'); ?></a></li>
                                <li><a href="<?php echo get_permalink( get_page_by_path( 'contact' ) ); ?>"><?php esc_html_e("Contact", 'teraformed'); ?></a></li>
                            </ul>
                            
                        </div>
                    </div>
                </div>
                <!-- banner end -->

                <!-- contact form -->
                <section id="contact">
                    <div class="container mil-p-120-90">
                        <h3 class="mil-center mil-up mil-mb-120"><?php esc_html_e("Let's ", 'teraformed'); ?><span class="mil-thin"><?php esc_html_e("Talk", 'teraformed'); ?></span></h3>
                        
                        <?php echo do_shortcode('[contact-form-7 id="13da736" title="Untitled"]'); ?>
                    </div>
                </section>
                <!-- contact form end -->

            </div>
        </div>

<?php get_footer();?>
	</html>