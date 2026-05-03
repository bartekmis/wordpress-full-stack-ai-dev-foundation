<?php

namespace App\ContentBuilder;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class Page
{
    const POST_TYPE = 'page';
    const CONTENT_HEADER_KEY = 'content_header';
    const CONTENT_SECTIONS_KEY = 'content_sections';

    public static function initContentBuilder()
    {
        $contentTemplates = config('content-templates.page');
        $idAnchorField = Field::make('text', 'id', 'ID anchor');

        // Headers (max 1).
        $headers = Field::make('complex', self::CONTENT_HEADER_KEY, 'Header')
            ->set_max(1)
            ->setup_labels([
                'plural_name' => 'Headers',
                'singular_name' => 'Header',
            ]);

        foreach ($contentTemplates['headers'] ?? [] as $header) {
            $config = require get_template_directory() . "/resources/views/content/config/{$header}.php";
            $fields = array_merge($config['fields'], [$idAnchorField]);
            $headers->add_fields($header, $config['name'], $fields);
        }

        Container::make('post_meta', __('Header', 'app-theme'))
            ->where('post_type', '=', self::POST_TYPE)
            ->add_fields([$headers]);

        // Sections (repeatable).
        $sections = Field::make('complex', self::CONTENT_SECTIONS_KEY, 'Sections')
            ->setup_labels([
                'plural_name' => 'Sections',
                'singular_name' => 'Section',
            ])
            ->set_layout('tabbed-vertical');

        foreach ($contentTemplates['sections'] ?? [] as $section) {
            $config = require get_template_directory() . "/resources/views/content/config/{$section}.php";
            $fields = array_merge($config['fields'], [$idAnchorField]);
            $sections->add_fields($section, $config['name'], $fields);
        }

        Container::make('post_meta', __('Sections', 'app-theme'))
            ->where('post_type', '=', self::POST_TYPE)
            ->add_fields([$sections]);
    }
}
