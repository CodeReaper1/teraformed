<?php
/**
 * Debug Console Functions
 *
 * @package Teraformed
 */

function register_service_post_type() {
    $labels = array(
        'name'                  => _x('Services', 'Post Type General Name', 'teraformed'),
        'singular_name'         => _x('Service', 'Post Type Singular Name', 'teraformed'),
        'menu_name'             => __('Services', 'teraformed'),
        'add_new'              => __('Add New Service', 'teraformed'),
        'add_new_item'         => __('Add New Service', 'teraformed'),
        'edit_item'            => __('Edit Service', 'teraformed'),
        'view_item'            => __('View Service', 'teraformed'),
        'search_items'         => __('Search Services', 'teraformed'),
    );

    $args = array(
        'labels'              => $labels,
        'public'              => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-store',
        'menu_position'       => 30,
        'supports'            => array('title'),
        'hierarchical'        => false,
        'show_in_rest'        => true,
        'has_archive'         => false,
        'publicly_queryable'  => false,
    );

    register_post_type('service', $args);

    // Register Service Category Taxonomy
    register_taxonomy(
        'service_category',
        'service',
        array(
            'labels' => array(
                'name'              => __('Service Categories', 'teraformed'),
                'singular_name'     => __('Service Category', 'teraformed'),
                'add_new_item'     => __('Add New Service Category', 'teraformed'),
            ),
            'hierarchical'      => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'show_in_rest'      => true,
        )
    );
}
add_action('init', 'register_service_post_type');

function add_service_meta_boxes() {
    add_meta_box(
        'service_details',           // Unique ID
        __('Service Details', 'teraformed'),  // Box title
        'render_service_meta_box',   // Content callback, must be of type callable
        'service',                   // Post type
        'normal',                    // Context
        'high'                       // Priority
    );
}
add_action('add_meta_boxes', 'add_service_meta_boxes');

function render_service_meta_box($post) {
    wp_nonce_field('service_meta_box', 'service_meta_box_nonce');

    $price_min = get_post_meta($post->ID, '_price_min', true);
    $price_max = get_post_meta($post->ID, '_price_max', true);
    $is_inquiry = get_post_meta($post->ID, '_is_inquiry', true);
    $is_percentage = get_post_meta($post->ID, '_is_percentage', true);
    $percentage_value = get_post_meta($post->ID, '_percentage_value', true);
    $description = get_post_meta($post->ID, '_service_description', true);
    $tips = get_post_meta($post->ID, '_service_tips', true);
    ?>
    <div class="service-meta-box">
        <style>
            .service-meta-box .form-row { margin-bottom: 15px; }
            .service-meta-box label { display: block; margin-bottom: 5px; font-weight: bold; }
            .service-meta-box input[type="number"] { width: 150px; }
            .service-meta-box textarea { width: 100%; min-height: 150px; margin-top: 5px; }
            .service-meta-box .description { font-style: italic; color: #666; margin-top: 2px; }
            .service-meta-box .price-type { margin-bottom: 15px; padding: 10px; background: #f9f9f9; }
        </style>

        <div class="price-type">
            <label>
                <input type="radio" 
                       name="price_type" 
                       value="fixed" 
                       <?php checked($is_percentage !== 'yes', true); ?>>
                <?php _e('Fixed Price', 'teraformed'); ?>
            </label>
            <label style="margin-left: 15px;">
                <input type="radio" 
                       name="price_type" 
                       value="percentage" 
                       <?php checked($is_percentage, 'yes'); ?>>
                <?php _e('Percentage of Total', 'teraformed'); ?>
            </label>
        </div>

        <div class="fixed-price-fields" style="display: <?php echo $is_percentage === 'yes' ? 'none' : 'block'; ?>">
            <div class="form-row">
                <label for="price_min"><?php _e('Minimum Price (лв)', 'teraformed'); ?></label>
                <input type="number" 
                       id="price_min" 
                       name="price_min" 
                       value="<?php echo esc_attr($price_min); ?>"
                       min="0"
                       step="0.01">
            </div>

            <div class="form-row">
                <label for="price_max"><?php _e('Maximum Price (лв)', 'teraformed'); ?></label>
                <input type="number" 
                       id="price_max" 
                       name="price_max" 
                       value="<?php echo esc_attr($price_max); ?>"
                       min="0"
                       step="0.01">
            </div>
        </div>

        <div class="percentage-fields" style="display: <?php echo $is_percentage === 'yes' ? 'block' : 'none'; ?>">
            <div class="form-row">
                <label for="percentage_value"><?php _e('Percentage Value (%)', 'teraformed'); ?></label>
                <input type="number" 
                       id="percentage_value" 
                       name="percentage_value" 
                       value="<?php echo esc_attr($percentage_value); ?>"
                       min="0"
                       max="100"
                       step="0.1">
            </div>
        </div>

        <div class="form-row">
            <label>
                <input type="checkbox" 
                       name="is_inquiry" 
                       <?php checked($is_inquiry, 'yes'); ?>>
                <?php _e('Price by Inquiry', 'teraformed'); ?>
            </label>
        </div>

        <div class="form-row">
            <label for="service_description"><?php _e('Description', 'teraformed'); ?></label>
            <textarea id="service_description" 
                      name="service_description"
                      rows="5"><?php echo esc_textarea($description); ?></textarea>
        </div>

        <div class="form-row">
            <label for="service_tips"><?php _e('Tips', 'teraformed'); ?></label>
            <textarea id="service_tips" 
                      name="service_tips"
                      rows="5"><?php echo esc_textarea($tips); ?></textarea>
        </div>
    </div>

    <script>
    jQuery(document).ready(function($) {
        function togglePriceFields() {
            var selectedType = $('input[name="price_type"]:checked').val();
            if (selectedType === 'fixed') {
                $('.fixed-price-fields').show();
                $('.percentage-fields').hide();
            } else {
                $('.fixed-price-fields').hide();
                $('.percentage-fields').show();
            }
        }

        $('input[name="price_type"]').change(togglePriceFields);
        togglePriceFields(); // Run on page load
    });
    </script>
    <?php
}

function save_service_meta($post_id) {
    if (!isset($_POST['service_meta_box_nonce']) || 
        !wp_verify_nonce($_POST['service_meta_box_nonce'], 'service_meta_box')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save price type (fixed or percentage)
    $is_percentage = isset($_POST['price_type']) && $_POST['price_type'] === 'percentage' ? 'yes' : 'no';
    update_post_meta($post_id, '_is_percentage', $is_percentage);

    // Save percentage value if it's a percentage type
    if ($is_percentage === 'yes') {
        if (isset($_POST['percentage_value'])) {
            update_post_meta($post_id, '_percentage_value', 
                sanitize_text_field($_POST['percentage_value']));
        }
        // Clear fixed price fields when switching to percentage
        delete_post_meta($post_id, '_price_min');
        delete_post_meta($post_id, '_price_max');
    } else {
        // Save fixed price fields
        if (isset($_POST['price_min'])) {
            update_post_meta($post_id, '_price_min', 
                sanitize_text_field($_POST['price_min']));
        }
        if (isset($_POST['price_max'])) {
            update_post_meta($post_id, '_price_max', 
                sanitize_text_field($_POST['price_max']));
        }
        // Clear percentage value when switching to fixed price
        delete_post_meta($post_id, '_percentage_value');
    }

    // Save inquiry status
    $is_inquiry = isset($_POST['is_inquiry']) ? 'yes' : 'no';
    update_post_meta($post_id, '_is_inquiry', $is_inquiry);

    // Save description and tips
    if (isset($_POST['service_description'])) {
        update_post_meta($post_id, '_service_description', 
            wp_kses_post($_POST['service_description']));
    }

    if (isset($_POST['service_tips'])) {
        update_post_meta($post_id, '_service_tips', 
            wp_kses_post($_POST['service_tips']));
    }
}
add_action('save_post_service', 'save_service_meta');

// Function to get services data in the original format
function get_services_data() {
    $services = array();
    
    $categories = get_terms(array(
        'taxonomy' => 'service_category',
        'hide_empty' => false,
    ));

    foreach ($categories as $category) {
        $service_posts = get_posts(array(
            'post_type' => 'service',
            'numberposts' => -1,
            'tax_query' => array(
                array(
                    'taxonomy' => 'service_category',
                    'field' => 'term_id',
                    'terms' => $category->term_id,
                ),
            ),
        ));

        $category_services = array();
        foreach ($service_posts as $service_post) {
            $is_percentage = get_post_meta($service_post->ID, '_is_percentage', true);
            $service_data = array(
                'name' => $service_post->post_title,
                'description' => get_post_meta($service_post->ID, '_service_description', true),
                'tips' => get_post_meta($service_post->ID, '_service_tips', true)
            );

            if ($is_percentage === 'yes') {
                $percentage_value = get_post_meta($service_post->ID, '_percentage_value', true);
                $service_data['is_percentage'] = true;
                $service_data['percentage_value'] = floatval($percentage_value);
            } else {
                $price_min = get_post_meta($service_post->ID, '_price_min', true);
                $price_max = get_post_meta($service_post->ID, '_price_max', true);
                $service_data['price_min'] = $price_min ? floatval($price_min) : null;
                $service_data['price_max'] = $price_max ? floatval($price_max) : null;
            }

            if (get_post_meta($service_post->ID, '_is_inquiry', true) === 'yes') {
                $service_data['inquiry'] = true;
            }

            $category_services[] = $service_data;
        }

        if (!empty($category_services)) {
            $services[$category->name] = $category_services;
        }
    }

    return $services;
}

// Optional: Add this function to migrate existing data from data.php to CPT
function migrate_services_to_cpt() {
    if (!isset($_GET['migrate_services']) || !current_user_can('manage_options')) {
        return;
    }

    include_once(get_template_directory() . '/test/data.php');
    
    if (!isset($services) || !is_array($services)) {
        wp_die('No services data found to migrate.');
    }

    foreach ($services as $category_name => $items) {
        // Create category if it doesn't exist
        $category = term_exists($category_name, 'service_category');
        if (!$category) {
            $category = wp_insert_term($category_name, 'service_category');
        }
        
        if (is_wp_error($category)) {
            continue;
        }

        foreach ($items as $service) {
            // Create service post
            $post_data = array(
                'post_title'  => $service['name'],
                'post_status' => 'publish',
                'post_type'   => 'service',
            );

            $post_id = wp_insert_post($post_data);

            if (!is_wp_error($post_id)) {
                // Set category
                wp_set_object_terms($post_id, $category['term_id'], 'service_category');

                // Set meta data
                update_post_meta($post_id, '_price_min', $service['price_min']);
                update_post_meta($post_id, '_price_max', $service['price_max']);
                update_post_meta($post_id, '_is_inquiry', isset($service['inquiry']) && $service['inquiry'] ? 'yes' : 'no');
            }
        }
    }

    wp_redirect(admin_url('edit.php?post_type=service'));
    exit;
}
add_action('admin_init', 'migrate_services_to_cpt');