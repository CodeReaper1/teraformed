---
title: "How to Create a Portfolio Theme with WPBakery Support"
slug: "how-to-create-a-portfolio-theme-with-wpbakery-support"
excerpt: "WPBakery Page Builder is still used on hundreds of thousands of sites, and portfolio themes are among its most common use cases. Building proper WPBakery support into your custom theme avoids layout conflicts and gives your users a reliable drag-and-drop experience."
category: "WordPress"
date: "2026-03-25"
wordCount: 908
---

WPBakery (formerly Visual Composer) may not be the newest page builder on the market, but it's deeply embedded in the premium theme ecosystem and still ships with countless ThemeForest themes. If you're building a portfolio theme intended for a broad audience, WPBakery support is a practical necessity. Here's how to do it right.

## Understanding WPBakery's Two Modes

WPBakery operates in two editing modes: the **Frontend Editor** (an inline visual editor) and the **Backend Editor** (a drag-and-drop interface in the WordPress admin). Both modes generate the same shortcode output, which is then rendered on the front end.

This is key: WPBakery content is fundamentally shortcodes stored in post content. Your theme doesn't need to do much to support WPBakery output — WordPress's `do_shortcode()` function, called automatically via the content filter, handles that. What you need to support is WPBakery's CSS and the interaction between its layout containers and your theme's structural CSS.

## Declaring WPBakery Compatibility

WPBakery has a compatibility declaration system. Add the following to your `functions.php` to prevent WPBakery from displaying "This theme is not fully compatible" notices:

```php
add_action('vc_before_init', function() {
    vc_set_as_theme();
});
```

Calling `vc_set_as_theme()` declares that your theme manages WPBakery integration and suppresses the default WPBakery "activate" admin notices. It also gives you control over which WPBakery features are available.

## Handling the Row and Column Layout System

WPBakery's core layout primitive is the row-and-column system. It generates HTML like this:

```html
<div class="vc_row wpb_row vc_row-fluid">
    <div class="wpb_column vc_column_container vc_col-sm-6">
        <div class="vc_column-inner">
            <!-- content -->
        </div>
    </div>
</div>
```

The most common conflict between WPBakery and custom themes is around container max-widths and box-model resets. Make sure your theme's CSS reset doesn't conflict with WPBakery's `box-sizing` assumptions. WPBakery uses `border-box` sizing — if your theme uses a different model in certain contexts, columns will break.

Add this targeted reset as a safeguard:

```css
.vc_row *, .vc_row *::before, .vc_row *::after {
    box-sizing: border-box;
}
```

## Portfolio-Specific Shortcodes and Elements

For a portfolio theme, you'll likely want to register custom WPBakery elements that display your portfolio post type. WPBakery provides an API for this:

```php
add_action('vc_after_init', function() {
    vc_map([
        'name'     => __('Portfolio Grid', 'mytheme'),
        'base'     => 'mytheme_portfolio_grid',
        'category' => __('My Theme', 'mytheme'),
        'params'   => [
            [
                'type'        => 'textfield',
                'heading'     => __('Number of Items', 'mytheme'),
                'param_name'  => 'count',
                'value'       => '9',
                'description' => __('How many portfolio items to display', 'mytheme'),
            ],
            [
                'type'        => 'dropdown',
                'heading'     => __('Layout', 'mytheme'),
                'param_name'  => 'layout',
                'value'       => [
                    __('Grid', 'mytheme')    => 'grid',
                    __('Masonry', 'mytheme') => 'masonry',
                ],
            ],
        ],
    ]);
});
```

Then register the shortcode handler:

```php
add_shortcode('mytheme_portfolio_grid', function($atts) {
    $atts = shortcode_atts([
        'count'  => 9,
        'layout' => 'grid',
    ], $atts);

    ob_start();
    get_template_part('template-parts/portfolio/grid', null, $atts);
    return ob_get_clean();
});
```

This workflow lets WPBakery users add a portfolio grid anywhere on a page via the visual editor, with layout options exposed in the WPBakery interface.

## Handling WPBakery's Page Templates

WPBakery works best when your theme provides a full-width page template that removes sidebars and content width restrictions. Create `page-templates/full-width.php`:

```php
<?php
/*
 * Template Name: Full Width
 * Template Post Type: page, portfolio
 */

get_header();
?>
<main id="main" class="site-main full-width-content">
    <?php
    while (have_posts()) : the_post();
        the_content();
    endwhile;
    ?>
</main>
<?php
get_footer();
```

Add corresponding CSS to remove the sidebar gutter:

```css
.full-width-content {
    max-width: 100%;
    padding: 0;
    margin: 0;
}
```

## Enqueuing WPBakery Styles Without Conflicts

WPBakery loads its own stylesheet (`js_composer.min.css`). If your theme's styles override WPBakery's utility classes (`.vc_hidden`, `.vc_btn`, etc.), you'll get visual inconsistencies. The safest approach is to namespace your own utility classes to avoid collisions and test with WPBakery's stylesheet loaded.

To check which stylesheets WPBakery loads, use the browser's network inspector with WPBakery active and note the file names. Any utility class names that match your own should be renamed in your theme.

## Testing Your Portfolio Theme with WPBakery

Testing should cover: creating a new page and building with WPBakery's frontend editor, verifying that your custom portfolio grid element appears in the WPBakery element library, testing at all three column widths (full, half, thirds), and checking that the edit button in the frontend editor appears correctly positioned.

If WPBakery's frontend editor toolbar is partially hidden behind your theme's fixed header, add this CSS adjustment:

```css
body.vc_editor .vc_toolbar {
    top: var(--admin-bar-height, 32px);
}
```

WPBakery support done right means users can build anything they need without fighting your theme — which is exactly the expectation for a portfolio theme targeting the premium marketplace.
