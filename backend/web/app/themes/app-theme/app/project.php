<?php

namespace App;

use App\ContentBuilder\Page;

// Boot Carbon Fields and register the page content builder.
add_action('after_setup_theme', function () {
    \Carbon_Fields\Carbon_Fields::boot();
});

add_action('carbon_fields_register_fields', function () {
    Page::initContentBuilder();
});

// Frontend assets from the Vite manifest.
add_action('wp_head', function () {
    foreach (frontend_assets('js') as $javascript) {
        echo '<script type="module" crossorigin src="' . esc_url($javascript) . '"></script>';
    }

    foreach (frontend_assets('css') as $stylesheet) {
        echo '<link rel="stylesheet" href="' . esc_url($stylesheet) . '">';
    }
});

// 103 Priority Hints - early hints for CSS.
add_action('send_headers', function () {
    foreach (frontend_assets('css') as $stylesheet) {
        header('Link: <' . $stylesheet . '>; rel=preload; as=style;');
    }
});

/*
|--------------------------------------------------------------------------
| Blade template loader (inlined)
|--------------------------------------------------------------------------
| Captures every template name WP would consider, then in template_include
| picks the highest-priority Blade view that exists in resources/views/.
| Inlined here (rather than as an Acorn ServiceProvider) so it's guaranteed
| to be active without depending on extra.acorn.providers being re-read.
*/
$GLOBALS['__sage_candidates'] = [];

(function () {
    $types = [
        '404', 'archive', 'attachment', 'author', 'category', 'date',
        'embed', 'frontpage', 'home', 'index', 'page', 'paged',
        'privacypolicy', 'search', 'single', 'singular', 'tag', 'taxonomy',
    ];

    foreach ($types as $type) {
        add_filter("{$type}_template_hierarchy", function ($templates) {
            $expanded = [];
            foreach ($templates as $template) {
                $base = preg_replace('%(\.blade)?\.php$%', '', $template);
                $expanded[] = "{$base}.blade.php";
                $expanded[] = $template;
                if (!in_array($base, $GLOBALS['__sage_candidates'], true)) {
                    $GLOBALS['__sage_candidates'][] = $base;
                }
            }
            return $expanded;
        });
    }
})();

add_filter('template_include', function ($template) {
    if (!function_exists('view')) {
        return $template;
    }

    $view = null;
    foreach ($GLOBALS['__sage_candidates'] ?? [] as $name) {
        if (view()->exists($name)) {
            $view = $name;
            break;
        }
    }

    if (!$view && $template) {
        $base = preg_replace('%(\.blade)?\.php$%', '', basename($template));
        if (view()->exists($base)) {
            $view = $base;
        }
    }

    if (!$view) {
        return $template;
    }

    if (is_singular() && have_posts()) {
        the_post();
    }

    $data = collect(get_body_class())->reduce(function ($data, $class) use ($view) {
        return apply_filters("sage/template/{$class}/data", $data, $view);
    }, []);

    echo view($view, $data)->render();

    $stub = get_temp_dir() . 'sage-rendered-stub.php';
    if (!file_exists($stub)) {
        file_put_contents($stub, '<?php // rendered by app/project.php' . PHP_EOL);
    }
    return $stub;
}, PHP_INT_MAX);
