# app-theme/ - contract for AI

A theme built on **Sage** (Acorn + Blade) and **Carbon Fields**. The whole philosophy: every page section = three files plus one config entry.

## Three files per section (the golden rule)

1. **`config/section-X.php`** - Carbon Fields field definition. What the client edits in wp-admin.
2. **`resources/views/content/templates/section-X.blade.php`** - markup. Your frontend HTML, but with `{{ $data['key'] }}` in place of content.
3. **An entry in `config/content-templates.php`** - add `'section-X'` under `page.sections`. Without this the section will not appear in wp-admin.

`app/ContentBuilder/Page.php` runs a loop over the list in `config/content-templates.php` and registers each section in wp-admin.

## What you already have (templates to copy)

- `section-100` - full width, headline + text + buttons.
- `section-50-50` - two columns of rich text.
- `section-33-33-33` - three columns of rich text.
- Helpers in `app/project-functions.php` - `rich_text()`, `responsive_image()`, `buttons()`, `background_colour()`, `section_padding_top/bottom()`, `section_container_size()`, `section_font_size()`, `section_text_alignment()`, `colour()`, `headline()`.
- `app/ContentBuilder/CustomFields/SectionSettings.php` - bundle of "section settings" fields (bg, padding, container, font size, alignment).
- `app/ContentBuilder/CustomFields/Buttons.php` - repeater field for buttons (title, url, style, target).
- `app/ContentBuilder/CustomFields/Colour.php`, `BackgroundColour.php`, `Headline.php` - selects backed by `config/theme.php`.

## Creating a new section - step by step

1. Copy `section-50-50.php` (config) and `section-50-50.blade.php` (template) as your starting point.
2. Rename the file and update the `'name'` field in the config.
3. Add or remove Carbon Fields (see https://docs.carbonfields.net/).
4. Adjust the markup in the Blade template. Keep the outer `<section>` with the helper classes (`background_colour`, `section_padding_top`, etc.).
5. Add the section name to `config/content-templates.php` under `page.sections`.
6. Check in wp-admin: Pages -> Edit -> Sections -> "+ Add". Your section is on the list.

## Section markup pattern (helper contract)

```blade
<section
    @include('content.components.id')
    class="
        section
        {{ background_colour($data, 'section_background_colour') }}
        {{ section_padding_top($data) }}
        {{ section_padding_bottom($data) }}
        {{ section_text_alignment($data) }}
    ">
    <div class="{{ section_container_size($data) }} content {{ section_font_size($data) }}">
        {{-- Your content here --}}
    </div>
</section>
```

`@include('content.components.id')` is the "ID anchor" field (Page.php attaches it to every section automatically, so any section can carry an `id="..."` for anchor scrolling).

## Theme settings (project palette)

Colors, paddings, containers, font sizes, alignment - everything sits in `config/theme.php`. To add a new value (e.g. a new container size), edit only that file. Every section that uses `SectionSettings::make()` will see it in wp-admin automatically.

## Bridge between frontend and theme

- `frontend_assets('css'|'js')` in `app/project-functions.php` reads `frontend/dist/.vite/manifest.json`.
- `wp_head` enqueues CSS/JS with the right hashes.
- The symlink `web/assets -> ../../frontend/dist/assets` exposes the files at the URL.

## Carbon Fields gotchas

- **Reserved field names inside Complex (repeater) fields:** `value` and `_type`. Picking either one as a sub-field name throws `"value" is a reserved keyword for Complex fields...` on theme activation. Use synonyms like `number`, `amount`, `figure` instead of `value`.
- The reserved list lives in `vendor/htmlburger/carbon-fields/core/Field/Complex_Field.php` (the `$reserved_names` array near `add_fields()`). Check there before naming a new sub-field if you suspect a clash.
- These restrictions apply only to **sub-fields of complex repeaters**. Top-level fields can still be named `value` or `_type`.

## Carbon Fields performance traps

- Carbon Fields stores section fields as post_meta - tens of rows per page on a section-heavy layout.
- Complex (repeatable) fields = serialized JSON in `wp_postmeta`. Expensive at scale.
- `theme_options` go to `wp_options` with `autoload=yes` - for large fields call `set_autoload(false)`.
- Measure with Query Monitor: how much meta does a 30-section page actually load?
- For hundreds of records (locations, products, documents) - use a custom table, not meta.

## What we do not do

- We do not write logic in Blade. Logic -> a helper in `app/project-functions.php`. Blade only renders.
- We do not hardcode hexes in Blade. CSS classes come from `config/theme.php`.
- We do not register global scripts in `wp_head` "just in case". Conditional enqueue: home, single, archive - separately.
- We do not commit `vendor/`. Run `composer install` inside `app-theme/` after cloning.
