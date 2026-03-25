---
title: "How to Submit Your WordPress Theme to the Official Directory"
slug: "how-to-submit-your-wordpress-theme-to-the-official-directory"
excerpt: "The WordPress.org theme directory is the most trusted distribution channel for free themes, with millions of active installations available to site owners. Getting your theme accepted requires meeting strict review standards, but the process is transparent and well-documented."
category: "WordPress"
date: "2026-03-25"
wordCount: 612
---

Having a theme in the WordPress.org directory carries significant credibility. It's the default place WordPress users look for themes, it provides automatic updates through the admin panel, and it generates ongoing exposure for your work. Here's how to navigate the submission process successfully.

## Before You Submit: Run the Theme Check Plugin

The Theme Check plugin is the official automated checking tool used by the WordPress theme review team. Install it on your development site, activate your theme, and run the check through **Appearance → Theme Check**.

Theme Check validates hundreds of requirements: correct function prefixing, proper use of WordPress APIs for loading scripts and styles, presence of required template tags like `wp_head()` and `wp_footer()`, escaping of output, internationalization of all user-facing strings, and more.

Resolve every error and warning before submitting. The theme review team will catch everything Theme Check catches and more — submitting with known automated check failures wastes everyone's time.

## Required and Recommended Standards

The WordPress.org theme review handbook documents everything required. The most commonly failed requirements are:

**Escaping all output** — Every variable echoed to the browser must pass through an appropriate escaping function: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()`, or `absint()`. No exceptions.

**Prefixing all functions, classes, and global variables** — Every function your theme defines must be prefixed with your theme's unique slug to avoid collisions with plugins. `function my_enqueue_scripts()` is wrong. `function mytheme_enqueue_scripts()` is correct.

**No options stored without sanitization** — If your theme saves any options (via the Customizer, options API, etc.), every value must be sanitized on save and escaped on output.

**Using `wp_enqueue_scripts`** — Scripts and styles must be loaded through the WordPress enqueue system, not via hardcoded tags in templates.

**Correct license** — The theme and all assets must be GPL v2 or later compatible. Images, fonts, and JavaScript libraries all need to have compatible licenses with proper attribution.

## The Submission Process

Themes are submitted at `wordpress.org/themes/getting-started/`. You'll upload a zip file of your theme directory. After submission, your theme enters a queue reviewed by volunteer members of the themes team.

Wait times vary considerably — anywhere from a few weeks to several months depending on the team's current volume. You can check the status of your submission in the ticket created on `themes.trac.wordpress.org`.

When a reviewer looks at your theme, they'll post required changes as comments on the ticket. You then fix the issues, upload an updated zip, and comment on the ticket. This cycle continues until the theme meets all requirements.

## Common Reasons for Rejection

The most frequent reasons themes are sent back for revision: improperly escaped output, missing `wp_head()` or `wp_footer()` calls, hardcoded links (use `home_url()` and `get_stylesheet_directory_uri()` instead), untranslated strings, and inclusion of JavaScript libraries that WordPress already bundles.

Review the handbook thoroughly at `developer.wordpress.org/themes/release/`. Spend time looking at recently approved themes in the directory to understand current standards — the bar has risen significantly over the years.

## After Acceptance

Once accepted, your theme is published in the directory and assigned a page at `wordpress.org/themes/your-theme-slug/`. WordPress.org provides download statistics, active installation counts, and a support forum for each theme. Maintaining your listing means responding to support questions and releasing updates when WordPress core updates affect your theme's compatibility.

The submission process is rigorous, but the standards it enforces are genuinely good for the ecosystem. A theme that passes review is a theme users can trust.
