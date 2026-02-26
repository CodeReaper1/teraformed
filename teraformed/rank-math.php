<?php
/**
 * Rank Math SEO Compatibility
 *
 * This file is automatically loaded by Rank Math when the plugin is active.
 * It contains all Rank Math-specific integrations for the Teraformed theme.
 *
 * @package Teraformed
 * @see https://rankmath.com/kb/make-theme-rank-math-compatible/
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Only run if Rank Math is active
if ( ! class_exists( 'RankMath' ) ) {
    return;
}

/**
 * =============================================================================
 * BREADCRUMBS SUPPORT
 * =============================================================================
 */

// Register theme support for Rank Math breadcrumbs
add_theme_support( 'rank-math-breadcrumbs' );

/**
 * Customize breadcrumb arguments to match theme styling (.mil-breadcrumbs)
 * Dynamically adds CSS classes based on the current page context
 */
add_filter( 'rank_math/frontend/breadcrumb/args', function( $args ) {
    // Base classes
    $classes = 'mil-breadcrumbs mil-mb-60';
    
    // Add centered class for specific pages
    if ( is_page_template( 'page-contact.php' ) || 
         is_page_template( 'page-privacy-policy.php' ) ||
         is_singular( 'post' ) ) {
        $classes .= ' mil-center';
    }
    
    // Add light class for dark background pages
    if ( is_page_template( 'page-services.php' ) ) {
        $classes .= ' mil-light';
    }
    
    $args = array(
        'delimiter'   => '',
        'wrap_before' => '<ul class="' . esc_attr( $classes ) . '">',
        'wrap_after'  => '</ul>',
        'before'      => '<li>',
        'after'       => '</li>',
    );
    return $args;
});

/**
 * Customize breadcrumb settings
 */
add_filter( 'rank_math/frontend/breadcrumb/settings', function( $settings ) {
    $settings = array(
        'home'            => true,  // Show Homepage Link
        'separator'       => '',    // We use CSS ::after for separators
        'remove_title'    => false, // Show Post Title
        'hide_tax_name'   => false, // Show Taxonomy Name
        'show_ancestors'  => true,  // Show Category(s)
        'show_blog'       => false, // Hide Blog Page
        'show_pagination' => true,
    );
    return $settings;
});

/**
 * =============================================================================
 * CUSTOM POST TYPE CONFIGURATION
 * =============================================================================
 */

/**
 * Set default Schema types for custom post types
 */
add_filter( 'rank_math/settings/snippet/type', function( $type, $post_type ) {
    // Portfolio items - use Article schema
    if ( 'portfolio' === $post_type ) {
        $type = 'article';
    }
    
    // Services - use Service schema
    if ( 'service' === $post_type ) {
        $type = 'service';
    }
    
    return $type;
}, 10, 2 );

/**
 * Set default Titles & Meta settings for custom post types
 */
add_filter( 'rank_math/settings/defaults/titles', function( $settings ) {
    // Portfolio defaults
    $settings['pt_portfolio_title']         = '%title% %sep% %sitename%';
    $settings['pt_portfolio_description']   = '%excerpt%';
    $settings['pt_portfolio_robots']        = array( 'index' );
    $settings['pt_portfolio_custom_robots'] = 'on';
    
    // Service defaults (not publicly queryable, so noindex)
    $settings['pt_service_robots']          = array( 'noindex' );
    
    return $settings;
});

/**
 * =============================================================================
 * SITEMAP CONFIGURATION
 * =============================================================================
 */

/**
 * Configure sitemap defaults
 */
add_filter( 'rank_math/settings/defaults/sitemap', function( $settings ) {
    // Include portfolio in sitemap
    $settings['pt_portfolio_sitemap'] = 'on';
    
    // Exclude services from sitemap (not publicly queryable)
    $settings['pt_service_sitemap'] = 'off';
    
    return $settings;
});

/**
 * Exclude service post type from sitemap
 */
add_filter( 'rank_math/sitemap/exclude_post_type', function( $exclude, $type ) {
    if ( 'service' === $type ) {
        $exclude = true;
    }
    return $exclude;
}, 10, 2 );

/**
 * =============================================================================
 * CONTENT ANALYSIS API
 * =============================================================================
 */

/**
 * Add custom fields to content analysis for Portfolio post type
 * This helps Rank Math analyze all your content, not just the main editor
 */
add_filter( 'rank_math/content_ai/content', function( $content ) {
    global $post;
    
    if ( ! $post || 'portfolio' !== $post->post_type ) {
        return $content;
    }
    
    // Add portfolio custom fields to content analysis
    $custom_fields = array(
        '_portfolio_description',
        '_portfolio_description2',
        '_portfolio_description3',
        '_portfolio_additional_info',
    );
    
    foreach ( $custom_fields as $field ) {
        $value = get_post_meta( $post->ID, $field, true );
        if ( $value ) {
            $content .= ' ' . wp_strip_all_tags( $value );
        }
    }
    
    return $content;
});

/**
 * Disable certain content tests for Service post type
 * (Services have minimal content, so some tests don't apply)
 */
add_filter( 'rank_math/researches/tests', function( $tests, $type ) {
    global $post;
    
    if ( $post && 'service' === $post->post_type ) {
        unset(
            $tests['contentHasTOC'],
            $tests['lengthContent'],
            $tests['contentHasShortParagraphs']
        );
    }
    
    return $tests;
}, 10, 2 );

/**
 * =============================================================================
 * SCHEMA ENHANCEMENTS
 * =============================================================================
 */

/**
 * Enhance Portfolio Schema with custom field data
 */
add_filter( 'rank_math/json_ld', function( $data, $jsonld ) {
    global $post;
    
    if ( ! $post || 'portfolio' !== $post->post_type ) {
        return $data;
    }
    
    // Add client information if available
    $client  = get_post_meta( $post->ID, '_portfolio_client', true );
    $website = get_post_meta( $post->ID, '_portfolio_website', true );
    
    if ( isset( $data['richSnippet'] ) ) {
        if ( $client ) {
            $data['richSnippet']['about'] = array(
                '@type' => 'Organization',
                'name'  => $client,
            );
            
            if ( $website ) {
                $data['richSnippet']['about']['url'] = $website;
            }
        }
    }
    
    return $data;
}, 99, 2 );

/**
 * =============================================================================
 * GENERAL SETTINGS DEFAULTS
 * =============================================================================
 */

/**
 * Set default general settings
 */
add_filter( 'rank_math/settings/defaults/general', function( $settings ) {
    $settings['nofollow_external_links'] = 'on';
    $settings['nofollow_image_links']    = 'on';
    
    return $settings;
});

/**
 * =============================================================================
 * OPENGRAPH CUSTOMIZATIONS
 * =============================================================================
 */

/**
 * Set OpenGraph type for portfolio items
 */
add_filter( 'rank_math/opengraph/type', function( $type ) {
    if ( is_singular( 'portfolio' ) ) {
        $type = 'article';
    }
    return $type;
});

/**
 * Add portfolio featured image as OG image if set
 */
add_filter( 'rank_math/opengraph/facebook/og_image', function( $image ) {
    global $post;
    
    if ( $post && 'portfolio' === $post->post_type && has_post_thumbnail( $post->ID ) ) {
        $image = get_the_post_thumbnail_url( $post->ID, 'large' );
    }
    
    return $image;
});

/**
 * =============================================================================
 * CUSTOM VARIABLES
 * =============================================================================
 */

/**
 * Register custom variables for Portfolio
 */
add_action( 'rank_math/vars/register_extra_replacements', function() {
    rank_math_register_var_replacement(
        'portfolio_client',
        array(
            'name'        => esc_html__( 'Portfolio Client', 'teraformed' ),
            'description' => esc_html__( 'The client name for this portfolio item', 'teraformed' ),
            'variable'    => 'portfolio_client',
            'example'     => 'Client Name',
        ),
        'teraformed_get_portfolio_client'
    );
});

/**
 * Callback function for portfolio_client variable
 */
function teraformed_get_portfolio_client() {
    global $post;
    if ( $post && 'portfolio' === $post->post_type ) {
        return get_post_meta( $post->ID, '_portfolio_client', true );
    }
    return '';
}