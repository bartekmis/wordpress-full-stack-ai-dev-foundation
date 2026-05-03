# Custom WordPress theme - project foundation

A reusable starting point for any WordPress project that wants a lightweight, custom theme. Two folders, one bridge, no page builder.

- **Backend:** WordPress on [Bedrock](https://roots.io/bedrock/) + [Sage](https://roots.io/sage/) theme + [Carbon Fields](https://docs.carbonfields.net/) for content modeling.
- **Frontend:** [Vite](https://vitejs.dev/) + [Tailwind](https://tailwindcss.com/) + Handlebars partials, static HTML first.
- **Bridge:** a Vite manifest read by the theme, plus one symlink so WordPress serves built assets without a copy step.

Working with an AI assistant? Start with [AGENTS.md](./AGENTS.md). It is the contract for where everything lives. Each subfolder (`frontend/`, `backend/`, `backend/web/app/themes/app-theme/`) has its own `AGENTS.md` with the local rules.

## Requirements

- PHP 8.1+
- Composer 2
- Node 18+ and npm
- MySQL/MariaDB
- A local web server pointed at `backend/web` (XAMPP, Valet, Lando, Local, nginx, etc.)

## Quick start

```bash
# 1. Backend (WordPress via Bedrock)
cd backend
composer install
cp .env.example .env   # set DB credentials, WP_HOME, and salts (https://roots.io/salts.html)

# 2. Theme (Sage + Carbon Fields)
cd web/app/themes/app-theme
composer install

# 3. Frontend (Vite + Tailwind)
cd ../../../../../frontend
npm install
npm run build

# 4. Symlink so WordPress serves assets from frontend/dist
cd ../backend/web
ln -s ../../frontend/dist/assets assets
```

Point your vhost at `backend/web`, open the project URL, and run through the WordPress installer. Then in wp-admin: **Appearance -> Themes** activate `app-theme`, and **Settings -> Permalinks** set to "Post name".

## Daily workflow

```bash
# Frontend (in ./frontend)
npm run dev       # Vite dev server with HMR (http://localhost:5173)
npm run build     # production build into dist/ + dist/.vite/manifest.json
npm run preview   # preview the production build

# Backend (in ./backend)
composer install  # after pulling changes that touch composer.lock
composer update   # bump dependencies (do NOT update plugins from wp-admin)
```

The flow for a new section:

1. Generate the HTML + Tailwind in `frontend/src/` (use AI, iterate in `npm run dev`).
2. Build it: `npm run build`.
3. Wire it into WordPress in `backend/web/app/themes/app-theme/` as a pair of files: a Carbon Fields config + a Blade template, registered in `config/content-templates.php`.
4. Add the section to a page in wp-admin and check it.

`section-50-50` is the smallest example to copy: one Carbon Fields file, one Blade template, one entry in `config/content-templates.php`.

## Structure

```
.
|-- AGENTS.md                       <- map of the project (read first)
|-- frontend/                       <- Vite + Tailwind, static HTML
|   |-- AGENTS.md
|   |-- src/
|   |   |-- *.html                  <- one page = one entry point
|   |   |-- partials/               <- header, footer, sections
|   |   |-- css/                    <- Tailwind + variables
|   |   |-- js/
|   |   `-- images/
|   |-- vite.config.js
|   `-- package.json
`-- backend/                        <- WordPress via Bedrock
    |-- AGENTS.md
    |-- composer.json
    |-- .env.example
    `-- web/
        |-- assets -> ../../frontend/dist/assets   (symlink, generated locally)
        |-- wp/                     <- WordPress core (Composer-managed, gitignored)
        `-- app/
            |-- mu-plugins/
            |-- plugins/
            |-- uploads/
            `-- themes/app-theme/
                |-- AGENTS.md       <- section convention: config + Blade + registration
                |-- composer.json
                |-- functions.php
                |-- style.css
                |-- app/            <- ContentBuilder, helpers, setup
                |-- config/         <- theme.php, content-templates.php
                `-- resources/views/  <- Blade templates
```

## Conventions worth knowing

- **Two worlds, no mixing.** No `wp_*` calls in `frontend/`. No CSS frameworks pulled from PHP - Tailwind is built on the Vite side and shipped through the manifest.
- **One section = one config + one Blade template.** Carbon Fields define the data, Blade renders it with Tailwind classes. Helpers (`responsive_image`, `frontend_assets`, padding/color/container helpers) live in `app/project-functions.php`.
- **Plugins are managed by Composer, not wp-admin.** Updating from wp-admin drifts away from `composer.lock`. Use `composer update`.
- **What is not committed:** `vendor/`, `node_modules/`, `dist/`, `web/wp/`, `web/app/uploads/`, `web/app/cache/`, the `assets` symlink, and `.env`.

## Performance defaults

- Single CSS + JS bundle per entry point, content-hashed via Vite manifest. Year-long cache, automatic busting.
- Conditional enqueue per template (e.g. only the home page loads `home.js`).
- LCP image preloaded from the manifest in `wp_head`.
- Below-the-fold images use `loading="lazy"`; `responsive_image()` handles `srcset` + dimensions.
- Fonts: local `.woff2`, `font-display: swap`, preload one weight.
- Carbon Fields complex fields: `set_autoload(false)` for large fields so they do not bloat `wp_options`.
- Object cache (Redis) is expected in production - the manifest helpers rely on `wp_cache_get/set`.

## Troubleshooting

- **404 on built assets in WordPress.** The symlink is missing. From `backend/web` run `ln -s ../../frontend/dist/assets assets` and confirm `frontend/dist/.vite/manifest.json` exists (run `npm run build`).
- **`Class not found` after `composer install`.** Theme dependencies are separate. Run `composer install` inside `backend/web/app/themes/app-theme/` too.
- **WordPress installer cannot connect to the DB.** Recheck `backend/.env` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`) and that the database exists.
- **Login loop or "wp-admin not found".** Permalinks must be set to "Post name" so Bedrock's `/wp/` rewrite works.
- **Stale assets after deploy.** Make sure `npm run build` ran and the symlink resolves. Vite changes hashes on every build - clear the page cache (W3 Total Cache, Cloudflare) and check the manifest file.

## Useful links

- Bedrock: https://roots.io/bedrock/
- Sage: https://roots.io/sage/
- Acorn: https://docs.roots.io/acorn/
- Carbon Fields: https://docs.carbonfields.net/
- Blade: https://laravel.com/docs/blade
- Vite: https://vitejs.dev/
- Tailwind: https://tailwindcss.com/
- WP salts generator: https://roots.io/salts.html
