<?php

/*
|--------------------------------------------------------------------------
| Frontend assets (Vite manifest)
|--------------------------------------------------------------------------
*/

function frontend_assets(?string $type = null) {
    $manifest = frontend_manifest();
    $assets = null;
    $output = [];

    // Multi-page builds: a shared chunk like _main-DPjXFNIp.js.
    foreach ($manifest as $assetName => $entry) {
        if (strpos($assetName, 'main') !== false && strpos($assetName, '~') === false) {
            $assets = $entry;
            break;
        }
    }

    // Single-page builds: fall back to the first entry with isEntry: true
    // (e.g. an "index.html" entry that carries the JS file + CSS array directly).
    if (empty($assets)) {
        foreach ($manifest as $entry) {
            if (!empty($entry->isEntry)) {
                $assets = $entry;
                break;
            }
        }
    }

    if (empty($assets)) {
        return $output;
    }

    if ($type === 'css' && !empty($assets->css)) {
        foreach ($assets->css as $css) {
            $output[] = '/' . $css;
        }
    } elseif ($type === 'js') {
        if (!empty($assets->imports)) {
            foreach ($assets->imports as $js) {
                $output[] = '/assets/' . str_replace('_', '', $js);
            }
        }

        if (!empty($assets->file)) {
            $output[] = '/' . $assets->file;
        }
    }

    return $output;
}

function frontend_manifest() {
    $cacheKey = 'frontend-manifest';

    if ($cached = wp_cache_get($cacheKey)) {
        return $cached;
    }

    $manifestFilePath = __DIR__ . '/../../../../../../frontend/dist/.vite/manifest.json';
    $assets = (object) [];

    if (file_exists($manifestFilePath)) {
        $assets = json_decode(file_get_contents($manifestFilePath));
    }

    wp_cache_set($cacheKey, $assets);

    return $assets;
}

function frontend_asset(string $fileName) {
    $manifest = frontend_manifest();

    if (empty($manifest->{$fileName}->file)) {
        return '';
    }

    return '/' . $manifest->{$fileName}->file;
}

/*
|--------------------------------------------------------------------------
| Blade helpers (section markup)
|--------------------------------------------------------------------------
*/

function rich_text(array|string $data, string $settingIndex = '') {
    $content = empty($settingIndex) ? $data : ($data[$settingIndex] ?? '');
    $html = apply_filters('the_content', $content);

    // Lazy loading dla obrazow i iframe.
    $html = preg_replace('/<img(.*?)src="(.*?)"(.*?)>/', '<img$1src="$2" loading="lazy"$3>', $html);
    $html = preg_replace('/<iframe(.*?)src="(.*?)"(.*?)>/', '<iframe$1src="$2" loading="lazy"$3>', $html);

    return $html;
}

function buttons(array $data, string $settingIndex) {
    $buttons = $data[$settingIndex] ?? [];
    return App\ContentBuilder\CustomFields\Buttons::render($buttons);
}

function responsive_image(array $options = []) {
    if (empty($options['id'])) {
        return '';
    }

    $altText = $options['alt_text'] ?? get_post_meta($options['id'], '_wp_attachment_image_alt', true);
    $isLazyLoading = $options['lazy_loading'] ?? true;
    $url = wp_get_attachment_image_url($options['id'], $options['size'] ?? 'full');
    $loading = $isLazyLoading ? 'lazy' : 'eager';

    return sprintf(
        '<img src="%s" alt="%s" loading="%s">',
        esc_url($url),
        esc_attr($altText),
        $loading
    );
}

/*
|--------------------------------------------------------------------------
| Theme settings (contract with config/theme.php)
|--------------------------------------------------------------------------
*/

function background_colour(array $data, string $settingIndex) {
    if (empty($data[$settingIndex])) {
        return '';
    }

    $theme = config('theme');
    return 'bg-' . $theme['colours'][$data[$settingIndex] ?? 0]['css_class'] . ' ';
}

function colour(array $data, string $settingIndex) {
    $theme = config('theme');
    return 'text-' . $theme['colours'][$data[$settingIndex] ?? 0]['css_class'] . ' ';
}

function section_padding_top(array $data) {
    $theme = config('theme');
    return $theme['padding_top'][$data['section_padding_top'] ?? 0]['css_class'] . ' ';
}

function section_padding_bottom(array $data) {
    $theme = config('theme');
    return $theme['padding_bottom'][$data['section_padding_bottom'] ?? 0]['css_class'] . ' ';
}

function section_container_size(array $data) {
    $theme = config('theme');
    return $theme['container_size'][$data['section_container_size'] ?? 0]['css_class'] . ' ';
}

function section_font_size(array $data) {
    $theme = config('theme');
    return $theme['font_sizes'][$data['section_font_size'] ?? 0]['css_class'] . ' ';
}

function section_text_alignment(array $data) {
    $theme = config('theme');
    return $theme['text_alignment'][$data['section_text_alignment'] ?? 0]['css_class'] . ' ';
}

function headline(array $data, string $settingIndex) {
    $theme = config('theme');
    return $theme['headlines'][$data[$settingIndex] ?? 0]['css_class'] . ' ';
}

/*
|--------------------------------------------------------------------------
| Page content (reads sections from Carbon Fields)
|--------------------------------------------------------------------------
*/

function get_page_content(): array {
    $postId = get_the_ID();

    if (!$postId) {
        global $wp_query;
        if (!empty($wp_query->post->ID)) {
            $postId = $wp_query->post->ID;
        } elseif (!empty($wp_query->posts[0]->ID)) {
            $postId = $wp_query->posts[0]->ID;
        }
    }

    if (!$postId) {
        return ['headers' => [], 'sections' => []];
    }

    return [
        'headers'  => carbon_get_post_meta($postId, 'content_header')  ?: [],
        'sections' => carbon_get_post_meta($postId, 'content_sections') ?: [],
    ];
}
