<?php
/**
 * Teraformed Theme Functions
 *
 * This file enqueues scripts, styles, handles various functionality,
 * and integrates a debug console (visible only to logged-in administrators)
 * with custom logging, IP-based language switching, and MO file loading from wp-content/languages.
 *
 * @package Teraformed
 */

// Include our custom debug console functions.
// Make sure debug-console.php defines both debug_log() and enqueue_debug_console().


/**
 * Enqueue custom styles and scripts.
 */
 
 require_once get_template_directory() . '/calculator-functions.php';
 
function enqueue_custom_styles_and_scripts() {
    error_log('Theme directory URI: ' . get_template_directory_uri() . '/js/plugins/swiper.min.js');
    error_log('Theme file URI: ' . get_theme_file_uri('/js/plugins/swiper.min.js'));
    
    wp_enqueue_style('bootstrap-grid', get_theme_file_uri('/css/plugins/bootstrap-grid.css'));
    wp_enqueue_style('font-awesome', get_theme_file_uri('/css/plugins/font-awesome.min.css'));
    wp_enqueue_style('swiper', get_theme_file_uri('/css/plugins/swiper.min.css'));
    wp_enqueue_style('fancybox', get_theme_file_uri('/css/plugins/fancybox.min.css'));
    wp_enqueue_style('main-style', get_theme_file_uri('/css/style.css'));

    if ( ! file_exists( get_theme_file_path('/css/style.css') ) ) {
        error_log('CSS file does not exist: ' . get_theme_file_path('/css/style.css'));
    }
    
    wp_enqueue_script('jquery');
    
    wp_enqueue_script('main-js', get_theme_file_uri('/js/main.js'), array('jquery'), null, true);
    wp_enqueue_script('swup', get_theme_file_uri('/js/plugins/swup.min.js'), array('jquery'), null, true);
    wp_enqueue_script('swiper', get_theme_file_uri('/js/plugins/swiper.min.js'), array('jquery'), null, true);
    wp_enqueue_script('fancybox', get_theme_file_uri('/js/plugins/fancybox.min.js'), array('jquery'), null, true);
    wp_enqueue_script('gsap', get_theme_file_uri('/js/plugins/gsap.min.js'), array('jquery'), null, true);
    wp_enqueue_script('smooth-scroll', get_theme_file_uri('/js/plugins/smooth-scroll.js'), array('jquery'), null, true);
    wp_enqueue_script('scroll-trigger', get_theme_file_uri('/js/plugins/ScrollTrigger.min.js'), array('jquery'), null, true);
    wp_enqueue_script('scroll-to', get_theme_file_uri('/js/plugins/ScrollTo.min.js'), array('jquery'), null, true);
    
    if ( ! file_exists( get_theme_file_path('/js/main.js') ) ) {
        error_log('JS file does not exist: ' . get_theme_file_path('/js/main.js'));
    }
}
add_action('wp_enqueue_scripts', 'enqueue_custom_styles_and_scripts');

/**
 * Check if a child theme is active.
 */
// function check_if_child_theme() {
//     if ( is_child_theme() ) {
//         error_log('A child theme is active.');
//     } else {
//         error_log('No child theme is active. Using the parent theme.');
//     }
// }
// add_action('after_setup_theme', 'check_if_child_theme');

/**
 * Add SVG support.
 */
function add_svg_support($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'add_svg_support');

// Add featured image support.
add_theme_support('post-thumbnails');

/**
 * Register Custom Post Type for Portfolio.
 */
 error_log("Hello");
function create_portfolio_post_type() {
    $labels = array(
        'name'                  => _x( 'Portfolios', 'Post Type General Name', 'teraformed' ),
        'singular_name'         => _x( 'Portfolio', 'Post Type Singular Name', 'teraformed' ),
        'menu_name'             => __( 'Portfolio', 'teraformed' ),
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-portfolio',
    );
    $args = array(
        'label'                 => __( 'Portfolio', 'teraformed' ),
        'description'           => __( 'Portfolio projects', 'teraformed' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,                                                                           
        'show_in_menu'          => true,
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'page',
    );
    register_post_type( 'portfolio', $args );
}
add_action('init', 'create_portfolio_post_type', 0);

/**
 * Add meta box for portfolio images.
 */
function add_portfolio_images_meta_box() {
    add_meta_box(
        'portfolio_images_meta_box',
        'Portfolio Images',
        'portfolio_images_meta_box_callback',
        'portfolio',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_portfolio_images_meta_box');

/**
 * Callback function for portfolio images meta box.
 */
function portfolio_images_meta_box_callback($post) {
    wp_nonce_field(basename(__FILE__), 'portfolio_images_nonce');
    $portfolio_images = get_post_meta($post->ID, '_portfolio_images', true);
    ?>
    <div id="portfolio_images_container">
        <ul class="portfolio_images_list">
            <?php if ($portfolio_images) : ?>
                <?php foreach ($portfolio_images as $image_id) : 
                    $image = wp_get_attachment_image_src($image_id, 'thumbnail'); ?>
                    <li>
                        <img src="<?php echo $image[0]; ?>" alt="" />
                        <a href="#" class="remove_image">Remove</a>
                        <input type="hidden" name="portfolio_images[]" value="<?php echo $image_id; ?>" />
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
    <p><a href="#" class="button" id="add_portfolio_image">Add Image</a></p>
    <script>
        jQuery(document).ready(function($) {
            var file_frame;
            $('#add_portfolio_image').on('click', function(event) {
                event.preventDefault();
                if (file_frame) {
                    file_frame.open();
                    return;
                }
                file_frame = wp.media.frames.file_frame = wp.media({
                    title: 'Select Images',
                    button: {
                        text: 'Use these images'
                    },
                    multiple: true
                });
                file_frame.on('select', function() {
                    var attachments = file_frame.state().get('selection').map(function(attachment) {
                        attachment.toJSON();
                        return attachment;
                    });
                    var html = '';
                    attachments.forEach(function(attachment) {
                        html += '<li><img src="' + attachment.attributes.sizes.thumbnail.url + '" />';
                        html += '<a href="#" class="remove_image">Remove</a>';
                        html += '<input type="hidden" name="portfolio_images[]" value="' + attachment.id + '" /></li>';
                    });
                    $('.portfolio_images_list').append(html);
                });
                file_frame.open();
            });

            $('.portfolio_images_list').on('click', '.remove_image', function(event) {
                event.preventDefault();
                $(this).parent().remove();
            });
        });
    </script>
    <?php
}

/**
 * Save portfolio images meta box data.
 */
function save_portfolio_images_meta_box($post_id) {
    if ( ! isset($_POST['portfolio_images_nonce']) || ! wp_verify_nonce($_POST['portfolio_images_nonce'], basename(__FILE__)) ) {
        return;
    }
    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can('edit_post', $post_id) ) {
        return;
    }
    if ( isset($_POST['portfolio_images']) ) {
        update_post_meta($post_id, '_portfolio_images', $_POST['portfolio_images']);
    } else {
        delete_post_meta($post_id, '_portfolio_images');
    }
}
add_action('save_post', 'save_portfolio_images_meta_box');

/**
 * Add custom fields for portfolio items.
 */
function add_portfolio_custom_fields() {
    add_meta_box(
        'portfolio_custom_fields',
        'Portfolio Details',
        'portfolio_custom_fields_callback',
        'portfolio',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_portfolio_custom_fields');

/**
 * Callback for custom portfolio fields.
 */
function portfolio_custom_fields_callback($post) {
    wp_nonce_field(basename(__FILE__), 'portfolio_custom_fields_nonce');

    $client           = get_post_meta($post->ID, '_portfolio_client', true);
    $client_logo      = get_post_meta($post->ID, '_portfolio_client_logo', true);
    $description      = get_post_meta($post->ID, '_portfolio_description', true);
    $description2     = get_post_meta($post->ID, '_portfolio_description2', true);
    $description3     = get_post_meta($post->ID, '_portfolio_description3', true);
    $additional_info  = get_post_meta($post->ID, '_portfolio_additional_info', true);
    $website          = get_post_meta($post->ID, '_portfolio_website', true);
    ?>
    <p>
        <label for="portfolio_client">Client:</label>
        <input type="text" name="portfolio_client" id="portfolio_client" value="<?php echo esc_attr($client); ?>" />
    </p>
    
    <p>
        <label for="portfolio_client_logo">Client Logo:</label>
        <input type="text" name="portfolio_client_logo" id="portfolio_client_logo" value="<?php echo esc_url($client_logo); ?>" class="regular-text" />
        <input type="button" class="button button-secondary" value="Select Image" id="upload_client_logo_button" />
    </p>
    <div id="client_logo_preview" style="margin-top: 10px;">
        <?php if ( $client_logo ) : ?>
            <img src="<?php echo esc_url($client_logo); ?>" style="max-width: 200px;" />
        <?php endif; ?>
    </div>

    <p>
        <label for="portfolio_description">Description of Business:</label>
        <textarea name="portfolio_description" id="portfolio_description" rows="5"><?php echo esc_textarea($description); ?></textarea>
    </p>
    
    <p>
        <label for="portfolio_description2">Goals of Project:</label>
        <textarea name="portfolio_description2" id="portfolio_description2" rows="5"><?php echo esc_textarea($description2); ?></textarea>
    </p>

    <p>
        <label for="portfolio_description3">Steps Taken:</label>
        <textarea name="portfolio_description3" id="portfolio_description3" rows="5"><?php echo esc_textarea($description3); ?></textarea>
    </p>

    <p>
        <label for="portfolio_additional_info">Results:</label>
        <textarea name="portfolio_additional_info" id="portfolio_additional_info" rows="5"><?php echo esc_textarea($additional_info); ?></textarea>
    </p>
    <p>
        <label for="portfolio_website">Website link:</label>
        <input type="url" name="portfolio_website" id="portfolio_website" value="<?php echo esc_url($website); ?>" />
    </p>

    <script>
    jQuery(document).ready(function($) {
        $('#upload_client_logo_button').click(function(e) {
            e.preventDefault();
            var custom_uploader = wp.media({
                title: 'Select Client Logo',
                button: {
                    text: 'Use this image'
                },
                multiple: false
            });

            custom_uploader.on('select', function() {
                var attachment = custom_uploader.state().get('selection').first().toJSON();
                $('#portfolio_client_logo').val(attachment.url);
                $('#client_logo_preview').html('<img src="' + attachment.url + '" style="max-width: 200px;" />');
            });

            custom_uploader.open();
        });
    });
    </script>
    <?php
}

/**
 * Save custom portfolio fields.
 */
function save_portfolio_custom_fields($post_id) {
    if ( ! isset($_POST['portfolio_custom_fields_nonce']) || ! wp_verify_nonce($_POST['portfolio_custom_fields_nonce'], basename(__FILE__)) ) {
        return;
    }
    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can('edit_post', $post_id) ) {
        return;
    }

    if ( isset($_POST['portfolio_client']) ) {
        update_post_meta($post_id, '_portfolio_client', sanitize_text_field($_POST['portfolio_client']));
    }
    
    if ( isset($_POST['portfolio_client_logo']) ) {
        update_post_meta($post_id, '_portfolio_client_logo', esc_url_raw($_POST['portfolio_client_logo']));
    }

    if ( isset($_POST['portfolio_description']) ) {
        update_post_meta($post_id, '_portfolio_description', wp_kses_post($_POST['portfolio_description']));
    }
    if ( isset($_POST['portfolio_description2']) ) {
        update_post_meta($post_id, '_portfolio_description2', wp_kses_post($_POST['portfolio_description2']));
    }

    if ( isset($_POST['portfolio_description3']) ) {
        update_post_meta($post_id, '_portfolio_description3', wp_kses_post($_POST['portfolio_description3']));
    }

    if ( isset($_POST['portfolio_additional_info']) ) {
        update_post_meta($post_id, '_portfolio_additional_info', wp_kses_post($_POST['portfolio_additional_info']));
    }
    if ( isset($_POST['portfolio_website']) ) {
        update_post_meta($post_id, '_portfolio_website', esc_url_raw($_POST['portfolio_website']));
    }
}
add_action('save_post', 'save_portfolio_custom_fields');

// Register additional image sizes.
add_image_size('portfolio-slider', 1200, 800, true);

/**
 * Function to store debug messages for console output
 */
function add_debug_message($message, $type = 'log') {
    if (!isset($GLOBALS['language_debug_messages'])) {
        $GLOBALS['language_debug_messages'] = array();
    }
    $GLOBALS['language_debug_messages'][] = array(
        'message' => $message,
        'type' => $type
    );
}

/**
 * Output debug messages to console
 */
function output_debug_messages() {
    if (!isset($GLOBALS['language_debug_messages']) || empty($GLOBALS['language_debug_messages'])) {
        return;
    }
    
    echo "<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.group('Language Switching Debug:');";
    
    foreach ($GLOBALS['language_debug_messages'] as $debug) {
        if (is_array($debug['message'])) {
            $message = json_encode($debug['message']);
        } else {
            $message = '"' . esc_js($debug['message']) . '"';
        }
        echo "console.{$debug['type']}({$message});";
    }
    
    echo "console.groupEnd();
    });
    </script>";
}
add_action('wp_footer', 'output_debug_messages', 999);

/**
 * Switch language based on IP geolocation.
 *
 * Hooked on 'setup_theme' (priority 1) so it runs before theme setup and locale determination.
 */
function switch_language_by_ip() {
    add_debug_message('Language switching functionality initialized');
    
    // Avoid repeated attempts if language cookie exists
    if (isset($_COOKIE['wp-language'])) {
        add_debug_message('Existing language cookie found: ' . $_COOKIE['wp-language']);
        return;
    }
    
    // Get client IP address
    $ip = '';
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    
    add_debug_message('Detected IP: ' . $ip);
    
    // Skip local/development IPs
    $excluded_ips = ['127.0.0.1', '::1'];
    if (in_array($ip, $excluded_ips)) {
        add_debug_message('Local IP detected, skipping language switch');
        return;
    }
    
    // Use HTTPS and add error handling
    $response = wp_remote_get('https://ip-api.com/json/' . $ip, [
        'timeout' => 5,
        'sslverify' => true
    ]);
    
    if (is_wp_error($response)) {
        add_debug_message('Geolocation API Error: ' . $response->get_error_message(), 'error');
        return;
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    // Check for valid response
    if (!$data || !isset($data['status']) || $data['status'] !== 'success') {
        add_debug_message('Invalid geolocation response: ' . $body, 'error');
        return;
    }
    
    add_debug_message('Geolocation data: ' . print_r($data, true));
    
    // Language switching logic
    if (isset($data['countryCode'])) {
        if ($data['countryCode'] === 'BG') {
            add_filter('locale', function() {
                return 'bg_BG';
            });
            
            setcookie('wp-language', 'bg_BG', [
                'expires' => time() + (86400 * 30),
                'path' => '/',
                'secure' => true,
                'httponly' => true,
                'samesite' => 'Strict'
            ]);
            
            add_debug_message('Switching language to: bg_BG');
        } else {
            add_filter('locale', function() {
                return 'en_US';
            });
            
            setcookie('wp-language', 'en_US', [
                'expires' => time() + (86400 * 30),
                'path' => '/',
                'secure' => true,
                'httponly' => true,
                'samesite' => 'Strict'
            ]);
            
            add_debug_message('Switching language to: en_US');
        }
    }
}
add_action('setup_theme', 'switch_language_by_ip', 1);

/**
 * Clear the language cookie if requested.
 */
function clear_language_cookie() {
    if ( isset($_GET['switch_lang']) ) {
        setcookie('wp-language', '', time() - 3600, '/');
        error_log('Language cookie cleared.');
    }
}
add_action('init', 'clear_language_cookie');

/**
 * Load theme textdomain.
 *
 * Checks if a language cookie exists and loads the corresponding MO file;
 * otherwise, falls back to determine_locale().
 * This version uses the WP_LANG_DIR so that the MO files are loaded from:
 * wp-content/languages/loco/themes/
 */
function custom_load_theme_textdomain() {
    $domain = 'teraformed';
    if ( isset($_COOKIE['wp-language']) ) {
        $locale = $_COOKIE['wp-language'];
    } else {
        $locale = 'en_US';
        $ip = $_SERVER['REMOTE_ADDR'];
        $response = wp_remote_get('http://ip-api.com/json/' . $ip, [
            'timeout' => 5 // 5-second timeout
        ]);
        if($response){
            error_log('Geolocation API Response: ' . print_r($response, true));
        }
        if ( is_wp_error($response) ) {
            error_log('Geolocation API Error: ' . $response->get_error_message());
        } else {
            $body = wp_remote_retrieve_body($response);
            $data = json_decode($body, true);
            if ( !$data || !isset($data['status']) || $data['status'] !== 'success' ) {
                error_log('Invalid geolocation response: ' . print_r($body, true));
            } else {
                if ( isset($data['countryCode']) && $data['countryCode'] === 'BG' ) {
                    $locale = 'bg_BG';
                }
            }
        }
    }
    
    // Define the correct paths for WordPress language files
    $wp_lang_dir = WP_CONTENT_DIR . '/languages';
    $loco_themes_dir = $wp_lang_dir . '/loco/themes';
    
    // Path to the MO file
    $mofile = $loco_themes_dir . "/{$domain}-{$locale}.mo";
    
    // Debug logging
    error_log("Loading language file for locale: " . $locale);
    error_log("Looking for MO file: " . $mofile);
    error_log("MO file exists: " . (file_exists($mofile) ? 'Yes' : 'No'));
    
    // Try to load the MO file
    $loaded = load_textdomain($domain, $mofile);
    
    error_log("Language file loaded successfully: " . ($loaded ? 'Yes' : 'No'));
    
    return $loaded;
}
add_action('after_setup_theme', 'custom_load_theme_textdomain');

/**
 * Output the debug console UI only for logged-in administrators.
 */


 function translate_string($text) {
    // Translation array for Bulgarian strings
    static $translations = [
        'Helpful information' => 'Полезна информация',
        'Start Now' => 'Свържи се с нас',
        'Contact' => 'Контакти',
        // Add more translations as needed
    ];
    
    // Get current locale
    $locale = get_locale();
    
    // If locale is Bulgarian and translation exists, return it
    if ($locale === 'bg_BG' && isset($translations[$text])) {
        return $translations[$text];
    }
    
    // Return original text if no translation or different locale
    return $text;
   }
   add_action('after_setup_theme', 'translate_string');