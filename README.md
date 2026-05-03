# Custom WordPress theme - project foundation

A reusable starting point for any WordPress project that wants a lightweight, custom theme: **Bedrock + Sage + Carbon Fields** on the backend, **Vite + Tailwind** on the frontend. Two folders, one bridge, no page builder.

Working with an AI assistant? Start with [AGENTS.md](./AGENTS.md). That's the contract for where everything lives.

## Quick start

```bash
# 1. Backend (WordPress via Bedrock)
cd backend
composer install
cp .env.example .env   # fill in DB credentials and salts (https://roots.io/salts.html)

# 2. Theme (Sage + Carbon Fields)
cd web/app/themes/app-theme
composer install

# 3. Frontend (Vite + Tailwind)
cd ../../../../../frontend
npm install
npm run build

# 4. Symlink so WordPress can serve assets from frontend/dist
cd ../backend/web
ln -s ../../frontend/dist/assets assets
```

After that, open the project URL and run through the WordPress installer.

## Structure

```
.
|-- AGENTS.md              <- map of the project for AI
|-- frontend/              <- Vite + Tailwind, static HTML
|   |-- AGENTS.md
|   |-- src/               <- HTML, CSS, JS, partials
|   |-- vite.config.js
|   |-- tailwind.config.js
|   `-- package.json
`-- backend/               <- Bedrock = WordPress installed via Composer
    |-- AGENTS.md
    |-- composer.json
    |-- .env.example
    `-- web/app/themes/app-theme/
        |-- AGENTS.md      <- content builder section convention
        |-- composer.json
        |-- functions.php
        |-- index.php
        |-- style.css
        |-- app/           <- ContentBuilder, helpers, setup
        |-- config/        <- theme.php, content-templates.php
        `-- resources/views/  <- Blade templates
```

## How to use

This is a starter you can drop into a new repository, rename to your project, and grow from there. The conventions inside (sections as `config + blade + registration`, helpers for padding, color, container size, etc.) come from a real production project - they scale, but they are not load-bearing. Adapt freely.

If you want a single example to copy, look at `section-50-50` (config + Blade): one Carbon Fields file, one Blade template, one entry in `config/content-templates.php`. That is the unit of work.
