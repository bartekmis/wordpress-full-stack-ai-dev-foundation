<?php

/*
|--------------------------------------------------------------------------
| Composer autoloader
|--------------------------------------------------------------------------
*/

if (! file_exists($composer = __DIR__.'/vendor/autoload.php')) {
    wp_die(__('Autoloader missing. Run <code>composer install</code> inside the theme folder.', 'app-theme'));
}

require $composer;

/*
|--------------------------------------------------------------------------
| Acorn (Sage) bootloader
|--------------------------------------------------------------------------
*/

try {
    \Roots\bootloader()->boot();
} catch (Throwable $e) {
    wp_die(
        __('Acorn is missing. See: https://docs.roots.io/acorn/', 'app-theme')
    );
}

/*
|--------------------------------------------------------------------------
| Theme files
|--------------------------------------------------------------------------
*/

collect(['setup', 'project', 'project-functions'])
    ->each(function ($file) {
        if (! locate_template($file = "app/{$file}.php", true, true)) {
            wp_die(
                sprintf(__('Could not locate <code>%s</code>.', 'app-theme'), $file)
            );
        }
    });

