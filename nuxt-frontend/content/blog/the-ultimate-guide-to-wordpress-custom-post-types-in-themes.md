---
title: "The Ultimate Guide to WordPress Custom Post Types in Themes"
slug: "the-ultimate-guide-to-wordpress-custom-post-types-in-themes"
excerpt: "Custom post types are how WordPress scales beyond blogs. Whether you're building a portfolio, a real estate listing system, or a product catalog, understanding how to register, template, and query custom post types in your theme is foundational knowledge for any WordPress developer."
category: "WordPress"
date: "2026-03-25"
wordCount: 1402
---

Every WordPress site starts with posts and pages. But the moment a client says "I need a section for our team members" or "can we add a portfolio?", you've outgrown the defaults. Custom post types (CPTs) are the answer — and knowing how to implement them correctly in a theme is one of the highest-leverage skills in WordPress development.

## What a Custom Post Type Is

A custom post type is just a content type with its own admin menu, its own archive URL, its own template hierarchy, and its own set of capabilities. WordPress ships with several built-in post types: `post`, `page`, `attachment`, `revision`, `nav_menu_item`. Everything else you create is a custom post type.

Custom post types use the same underlying database tables as regular posts — there's no new table, just a `post_type` column value that differs.

## Registering a Custom Post Type

Custom post types are registered in `functions.php` (or a file it includes) using `register_post_type()`. Here's a complete example for a portfolio CPT:

```php
function mytheme_register_post_types() {
    $labels = [
        'name'               => _x('Portfolio', 'Post type general name', 'mytheme'),
        'singular_name'      => _x('Portfolio Item', 'Post type singular name', 'mytheme'),
        'menu_name'          => _x('Portfolio', 'Admin Menu text', 'mytheme'),
        'add_new'            => __('Add New', 'mytheme'),
        'add_new_item'       => __('Add New Portfolio Item', 'mytheme'),
        'edit_item'          => __('Edit Portfolio Item', 'mytheme'),
        'new_item'           => __('New Portfolio Item', 'mytheme'),
        'view_item'          => __('View Portfolio Item', 'mytheme'),
        'search_items'       => __('Search Portfolio', 'mytheme'),
        'not_found'          => __('No portfolio items found', 'mytheme'),
        'not_found_in_trash' => __('No portfolio items found in Trash', 'mytheme'),
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => ['slug' => 'portfolio'],
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-portfolio',
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'show_in_rest'       => true,
    ];

    register_post_type('portfolio', $args);
}
add_action('init', 'mytheme_register_post_types');
```

### Key Arguments Explained

**`has_archive`** — Set to `true` to create an archive URL (e.g., `/portfolio/`). Set to a string to use a custom archive slug.

**`rewrite`** — Controls the URL structure. `['slug' => 'portfolio']` creates URLs like `/portfolio/my-project/`.

**`show_in_rest`** — Set to `true` to enable Gutenberg support and REST API access. Always set this to `true` for modern themes.

**`supports`** — Defines which meta boxes appear in the editor. Common values: `title`, `editor`, `thumbnail`, `excerpt`, `author`, `comments`, `revisions`, `custom-fields`, `page-attributes`.

**`hierarchical`** — Set to `true` if you want the post type to work like pages (with parent/child relationships). Set to `false` for flat structures like standard posts.

## Registering Custom Taxonomies

Almost every custom post type benefits from at least one taxonomy for categorization. Register taxonomies with `register_taxonomy()`:

```php
function mytheme_register_taxonomies() {
    $labels = [
        'name'          => _x('Portfolio Categories', 'taxonomy general name', 'mytheme'),
        'singular_name' => _x('Portfolio Category', 'taxonomy singular name', 'mytheme'),
        'search_items'  => __('Search Portfolio Categories', 'mytheme'),
        'all_items'     => __('All Categories', 'mytheme'),
        'edit_item'     => __('Edit Category', 'mytheme'),
        'add_new_item'  => __('Add New Category', 'mytheme'),
    ];

    register_taxonomy('portfolio_category', ['portfolio'], [
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'rewrite'           => ['slug' => 'portfolio-category'],
        'show_in_rest'      => true,
        'show_admin_column' => true,
    ]);
}
add_action('init', 'mytheme_register_taxonomies');
```

Register taxonomies in the same `init` hook as your post types, but make sure the post types are registered first — or register them in a separate function that's hooked at `init` with a lower priority number (higher priority).

## Template Hierarchy for Custom Post Types

Once your CPT is registered, WordPress automatically extends the template hierarchy for it. For a CPT with the slug `portfolio`:

**Single item:**
1. `single-portfolio-{post-slug}.php`
2. `single-portfolio.php`
3. `single.php`
4. `singular.php`
5. `index.php`

**Archive:**
1. `archive-portfolio.php`
2. `archive.php`
3. `index.php`

**Taxonomy archive:**
1. `taxonomy-portfolio_category-{term-slug}.php`
2. `taxonomy-portfolio_category.php`
3. `taxonomy.php`
4. `archive.php`
5. `index.php`

Create these files in your theme root and WordPress will use them automatically.

## Querying Custom Post Types

The standard WordPress Loop only returns `post` type items. To query your custom post type in a template (outside of its archive), use `WP_Query`:

```php
$portfolio_query = new WP_Query([
    'post_type'      => 'portfolio',
    'posts_per_page' => 9,
    'tax_query'      => [
        [
            'taxonomy' => 'portfolio_category',
            'field'    => 'slug',
            'terms'    => 'web-design',
        ],
    ],
    'orderby' => 'menu_order',
    'order'   => 'ASC',
]);

if ($portfolio_query->have_posts()) :
    while ($portfolio_query->have_posts()) : $portfolio_query->the_post();
        get_template_part('template-parts/portfolio/card');
    endwhile;
    wp_reset_postdata();
endif;
```

Always call `wp_reset_postdata()` after a custom query to restore the global `$post` object to the current page's post.

## Including CPTs in the Main Query

By default, custom post types don't appear in the main blog feed or search results. To include them, use the `pre_get_posts` hook:

```php
add_action('pre_get_posts', function($query) {
    if (!is_admin() && $query->is_main_query()) {
        if ($query->is_search()) {
            $query->set('post_type', ['post', 'portfolio', 'service']);
        }
    }
});
```

Use `pre_get_posts` instead of WP_Query for the main query — it modifies the primary query rather than running a second query, which is more efficient.

## Flushing Rewrite Rules

After registering a CPT, WordPress needs to rebuild its rewrite rules to handle the new URLs. During development, you can flush them by visiting **Settings → Permalinks** and clicking Save. In a plugin or theme activation hook, use `flush_rewrite_rules()`:

```php
function mytheme_activate() {
    mytheme_register_post_types();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'mytheme_activate');
```

Don't call `flush_rewrite_rules()` on every page load — it's an expensive operation that clears and rebuilds the entire rewrite rule set.

## Should CPTs Live in the Theme or a Plugin?

There's a longstanding debate about whether custom post types should be registered in a theme or a plugin. The argument for plugins: if a user switches themes, they lose access to their CPT data. The argument for themes: CPTs that are integral to the theme's purpose (a portfolio CPT for a portfolio theme) make sense to bundle.

The practical answer for theme developers: if the CPT is a core part of your theme's purpose and wouldn't make sense without the theme, bundle it. If the CPT is general enough that users might want it regardless of theme, build it as a companion plugin.

Either way, document clearly where the CPT lives and what happens to content if the theme is deactivated.

## Practical Patterns

Some patterns that work consistently well in production: use `menu_order` for ordering CPT items, giving clients a familiar drag-to-order interface with plugins like Simple Page Ordering. Use `post_status` creatively — registering custom statuses like `featured` or `archived` gives you filtering capabilities beyond just publish/draft. And always set `show_in_rest => true` even if you're not using the block editor — the REST API exposure is valuable for headless setups and JavaScript-driven filtering.

Custom post types are one of the features that make WordPress genuinely extensible. Done well, they give your theme a structured content model that's easy for clients to manage and robust enough for complex publishing workflows.
