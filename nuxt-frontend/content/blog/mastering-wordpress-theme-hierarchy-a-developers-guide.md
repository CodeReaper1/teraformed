---
title: "Mastering WordPress Theme Hierarchy: A Developer's Guide"
slug: "mastering-wordpress-theme-hierarchy-a-developers-guide"
excerpt: "The WordPress template hierarchy is the decision engine behind which PHP file gets loaded for every URL on your site. Understanding it deeply means you can control exactly how any content type is rendered without hacking core files."
category: "WordPress"
date: "2026-03-25"
wordCount: 1198
---

The WordPress template hierarchy is one of those things that feels abstract until the moment it clicks — and then you can't imagine not knowing it. It's the algorithm WordPress uses to determine which template file to load for any given request. Master it, and you'll never again wonder why your template changes aren't showing up, or resort to messy conditionals inside `index.php` to handle different content types.

## How the Hierarchy Works

When a visitor requests a URL on your WordPress site, WordPress resolves what type of content is being requested — a single post, a page, a category archive, a search result, a 404 — and then walks down a prioritized list of template files, loading the first one it finds in your theme directory.

The hierarchy is best understood as a series of increasingly specific to increasingly generic fallbacks. The more specific template file always wins. If WordPress can't find the specific one, it tries a more generic version. The absolute fallback for almost everything is `index.php`.

## Single Posts

For a single post of post type `post`, WordPress looks for template files in this order:

1. `single-post-{post-slug}.php` — e.g., `single-post-hello-world.php`
2. `single-post.php`
3. `single.php`
4. `singular.php`
5. `index.php`

For a custom post type (say, `portfolio`), the hierarchy is:

1. `single-portfolio-{post-slug}.php`
2. `single-portfolio.php`
3. `single.php`
4. `singular.php`
5. `index.php`

This gives you very granular control. If you need one specific post to look completely different from the rest, you can target it by slug without touching any other templates.

## Pages

WordPress pages follow a slightly different hierarchy:

1. Custom Page Template (assigned in the editor)
2. `page-{slug}.php` — e.g., `page-about.php`
3. `page-{ID}.php` — e.g., `page-42.php`
4. `page.php`
5. `singular.php`
6. `index.php`

The custom page template is declared with a comment in the PHP file header:

```php
<?php
/*
 * Template Name: Full Width Page
 */
```

Any PHP file in your theme directory (or in a `page-templates/` subdirectory) with this comment will appear in the "Page Attributes" panel in the editor.

## Archive Pages

Archive templates control category, tag, taxonomy term, date, and author pages:

**Category archives:**
1. `category-{slug}.php` — e.g., `category-tutorials.php`
2. `category-{ID}.php` — e.g., `category-5.php`
3. `category.php`
4. `archive.php`
5. `index.php`

**Custom taxonomy archives:**
1. `taxonomy-{taxonomy}-{term}.php`
2. `taxonomy-{taxonomy}.php`
3. `taxonomy.php`
4. `archive.php`
5. `index.php`

**Author archives:**
1. `author-{nicename}.php`
2. `author-{ID}.php`
3. `author.php`
4. `archive.php`
5. `index.php`

Notice the consistent pattern: most specific first, then progressively generic, landing on `archive.php` before `index.php`.

## The Front Page and Blog Index

The front page and blog index hierarchy trips up a lot of developers because it depends on the **Settings → Reading** configuration:

**Front page (static):**
1. `front-page.php`
2. `home.php` (only if front page is set to "Your latest posts")
3. `page.php` (if a static page is selected as front page)
4. `index.php`

**Blog posts index:**
1. `home.php`
2. `index.php`

The `front-page.php` template always takes precedence for the site's root URL, regardless of whether you've set a static front page or not. If you want your homepage to use the normal page template, don't create `front-page.php`.

## Search and 404

**Search results:**
1. `search.php`
2. `index.php`

**404 Not Found:**
1. `404.php`
2. `index.php`

These are simple — just create `search.php` and `404.php` in your theme and they'll be used automatically.

## Attachment and Embeds

Attachment pages for media files follow their own hierarchy based on MIME type:

1. `{MIME-type}.php` — e.g., `image.php`, `video.php`
2. `{MIME-subtype}.php` — e.g., `jpeg.php`, `mp4.php`
3. `attachment.php`
4. `single.php`
5. `singular.php`
6. `index.php`

Most themes don't need to style attachment pages separately, but if you're building a portfolio or media-heavy site, these templates let you create custom viewing experiences for images and documents.

## Using `template_include` to Override Hierarchy Programmatically

The hierarchy operates at the file system level, but you can override it programmatically using the `template_include` filter. This is useful when you need logic that can't be expressed through file naming alone:

```php
add_filter('template_include', function($template) {
    if (is_singular('portfolio') && has_term('featured', 'portfolio-category')) {
        $featured_template = get_template_directory() . '/single-portfolio-featured.php';
        if (file_exists($featured_template)) {
            return $featured_template;
        }
    }
    return $template;
});
```

This filter receives the resolved template path and lets you swap it for any other file path. It runs after WordPress has already walked the hierarchy, so you're making a final override decision.

## Child Themes and the Hierarchy

When using a child theme, WordPress first looks for template files in the child theme directory before checking the parent theme. This means you can override any parent theme template by creating a file with the same name in your child theme, without modifying the parent at all.

The exception is `functions.php` — both the child and parent `functions.php` files are loaded, with the child's loading first.

## Practical Tip: Use the WordPress Template Hierarchy Poster

The official WordPress.org site publishes a visual template hierarchy chart. Bookmark it. When debugging why the wrong template is loading, trace through the chart for the content type you're working with and check which files exist in your theme directory. In nearly every case, you'll find either a missing file or a more specific file you forgot you'd created.

Understanding the hierarchy is not just about knowing which file loads — it's about thinking architecturally. When you structure your templates around the hierarchy rather than against it, your themes become easier to maintain, easier to explain to other developers, and significantly easier to debug.
