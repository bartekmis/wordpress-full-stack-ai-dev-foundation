# frontend/ - contract for AI

Static frontend built on **Vite + Tailwind**. This is where the "AI design" layer lives: AI-generated HTML lands here first, gets iterated in the browser, and only then gets wired into WordPress.

## What lives here, and what does not

- **Here:** HTML, CSS, JS, partials, images, fonts, build manifest.
- **Not here:** PHP code, WordPress contact, plugins.
- The two worlds must not mix. If you feel the urge to write `wp_*` anything in this folder, stop.

## Commands

```bash
npm install          # once, after cloning
npm run dev          # Vite dev server with HMR (port 5173)
npm run build        # production build: dist/ + dist/.vite/manifest.json
npm run preview      # preview the production build
```

## File conventions

- `src/*.html` - each file is a **separate entry point** (Vite treats them independently). One page = one HTML file.
- `src/partials/` - reusable chunks (header, footer, card, etc.). Include them in HTML through `vite-plugin-handlebars`: `{{> header }}`.
- `src/css/main.scss` - root of the styles. Tailwind via PostCSS, plus variables, font-faces, and project-specific component classes (e.g. `headline-1`, `btn`, `container`).
- `src/js/main.js` - root of the frontend logic. Once it grows, split into `src/js/modules/...`.
- `src/images/` - originals used by the static HTML. After wiring into WordPress the client will upload their own through wp-admin anyway.

## Tailwind - colors and spacing

See `tailwind.config.js`. Three rules:

1. Colors come from CSS variables (`--white`, `--black`, `--primary`, etc.) defined in `src/css/_variables.scss`. AI does not hardcode hexes in classes.
2. Spacing is extended; breakpoints (sm/md/lg/xl/2xl) reflect real needs. If something does not fit, add it to the config rather than reaching for `[12px]`.
3. `corePlugins.container = false` - we ship our own `.container` class with paddings and `max-width`. Same for `.container-large`, `.container-small`, etc.

## Adding a new section

1. AI generates HTML + Tailwind for the section.
2. The output goes to `src/partials/sections/section-name.html` as a partial.
3. Pull the partial into a page, e.g. `src/index.html` -> `{{> sections/section-name }}`.
4. `npm run dev`, look at it, iterate.
5. Once it looks right, switch to `backend/web/app/themes/app-theme/` (read its `AGENTS.md`).

## Manifest = bridge to WordPress

- `npm run build` produces `dist/.vite/manifest.json` with content hashes (`main.123abc.css`, `main.456def.js`).
- The backend theme reads that manifest (`frontend_assets()` in `app/project-functions.php`) and enqueues files with the right URLs.
- Cache busting for free: a new build means new hashes, so browsers fetch fresh files.
- The symlink `backend/web/assets -> ../../frontend/dist/assets` lets WordPress serve those files without copying.

## Performance - what AI should keep in mind

- Multiple entry points: home, single, archive as separate bundles (conditional enqueue on the backend).
- LCP image (hero) - we know its URL from the manifest, the theme issues a `preload` in `wp_head`.
- Lazy load below-the-fold images: `loading="lazy"` directly in static HTML; WP's `responsive_image` helper does the same later.
- Fonts: `font-display: swap`, local `.woff2`, preload only one weight.
- Zero third-party plugins loading their own styles and scripts on every page.

## What we do not do

- We do not pull jQuery "just in case".
- We do not add a global CSS reset beyond what Tailwind preflight provides.
- We do not commit `dist/`.
- We do not iterate design inside `backend/`. Frontend first, WordPress second.
