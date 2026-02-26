# AGENTS.md

## Project Overview

This repository contains the **Teraformed Theme**, a custom WordPress theme for a digital agency called "Apex Digital" (`apexdigital.dev`). It is a pure PHP/HTML/CSS/JS WordPress theme with no build tools, no package manager, and no bundler.

## Cursor Cloud specific instructions

### Services

| Service | How to start | Notes |
|---------|-------------|-------|
| MariaDB | `sudo service mariadb start` | WordPress database backend |
| Apache | `sudo apache2ctl start` | Serves WordPress at `http://localhost` |

Both services must be running before the site is accessible.

### WordPress Installation

- WordPress is installed at `/var/www/html` with the Teraformed theme symlinked from `/workspace/teraformed` into `/var/www/html/wp-content/themes/teraformed`.
- Admin login: `http://localhost/wp-admin/` with username `admin` and password `admin`.
- Database: MariaDB, database name `wordpress`, user `wpuser`, password `wppassword`.

### Running / Testing the Theme

- **View site**: `http://localhost` (after starting MariaDB + Apache)
- **PHP lint**: `find /workspace/teraformed -name "*.php" -exec php -l {} \;`
  - Note: `page-privacy-policy.php` has a pre-existing syntax error that is in the repo.
- **WP-CLI** is available at `/usr/local/bin/wp`. Always use `--allow-root` when running from the workspace. WordPress root is `/var/www/html`.

### Gotchas

- The theme's IP-based language switching (`functions.php`) calls `ip-api.com` for geolocation. On localhost this returns a "reserved range" failure, which is expected and handled gracefully — the theme defaults to `en_US`.
- The theme symlink means edits in `/workspace/teraformed/` are immediately reflected on the site (Apache serves them live). No restart needed for PHP changes.
- Contact Form 7 plugin is required for the contact page. It is installed and activated at `/var/www/html/wp-content/plugins/contact-form-7/`.
- The theme has no automated test suite, build step, or package manager. PHP syntax checking (`php -l`) is the primary lint check.
