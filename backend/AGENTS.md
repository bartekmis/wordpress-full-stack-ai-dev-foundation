# backend/ - contract for AI

This is a **WordPress backend built on [Bedrock](https://roots.io/bedrock/)**. A regular WordPress install does not fit here - Bedrock changes the folder layout, dependencies are managed by Composer, and secrets live in `.env`.

## Commands

```bash
composer install      # pulls WP core, mu-plugins, theme, plugins
cp .env.example .env  # fill in DB credentials and salts (https://roots.io/salts.html)
```

Inside the theme:

```bash
cd web/app/themes/app-theme
composer install      # pulls Acorn + Carbon Fields
```

## What Bedrock changes compared to a "regular" WordPress

- The public root is `web/`, not the project root (vhost points at `backend/web`).
- WordPress core lives in `web/wp/` (core does not mix with project code).
- `wp-content` is moved to `web/app/` (cleaner, easier to cache at the edge).
- All plugins and themes are installed via Composer (`wpackagist.org`).
- Secrets, passwords, keys live in `.env`, never in git.
- `mu-plugins/` acts as an auto-loader for system plugins.

## Installing from scratch

1. **In this repo** you already have a `composer.json` with Bedrock dependencies and the theme placed in `web/app/themes/app-theme/`.
2. `composer install` pulls WordPress core + helper packages.
3. Copy `.env.example` to `.env`, fill in: DB, `WP_HOME`, `WP_SITEURL` (`${WP_HOME}/wp`), and salts from https://roots.io/salts.html.
4. Create an empty database. Point your vhost at `backend/web`.
5. Open the project URL - WordPress walks you through the installer.
6. After installation: wp-admin -> Appearance -> Themes -> activate **app-theme**.
7. Settings -> Permalinks -> Post name (so Bedrock does not break `/wp/index.php`).

## Wiring the frontend in

```bash
cd backend
npm --prefix ../frontend run build
cd web && ln -s ../../frontend/dist/assets assets
```

The symlink is a one-off. From then on, every frontend build is immediately reachable via the URL with no copying.

## Plugins commonly enabled in real projects

- **W3 Total Cache** - cache in production, *inactive* locally.
- **Yoast SEO** or RankMath - sitemap, meta, OG tags.
- **WPS Hide Login** - hides `/wp-admin` from bots.
- **WP Mail SMTP** - reliable mail delivery.
- **Classic Editor** - because the content builder lives in Carbon Fields, not in blocks.

Do not update plugins from wp-admin. Use `composer update` (or Renovate / Dependabot), otherwise `composer.lock` drifts away from the production state.

## The theme lives in `web/app/themes/app-theme/`

That folder is where you spend 95% of your time. It has its own `AGENTS.md` with the section convention (config + Blade + registration). Read it before creating a new section.

## What we do not do

- We do not commit `vendor/`, `web/wp/`, `web/app/uploads/`, `web/app/cache/` - they are in `.gitignore`.
- We do not keep passwords or keys in `wp-config.php` - that's `.env`'s job.
- We do not install a plugin that duplicates a helper that already exists in the theme (e.g. a lazy-load plugin - we have it in `responsive_image()`).
