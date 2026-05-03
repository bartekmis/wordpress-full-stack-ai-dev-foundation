<?php

namespace App\ContentBuilder\CustomFields;

use Carbon_Fields\Field;

class Buttons
{
    public static function make($keyName = 'btns', $label = 'Buttons')
    {
        $buttonStyleOptions = [];
        foreach (config('theme.buttons') as $styleIndex => $style) {
            $buttonStyleOptions[$styleIndex] = $style['name'];
        }

        return Field::make('complex', $keyName, $label)
            ->add_fields([
                Field::make('text', 'title', 'Title')->set_width(50),
                Field::make('text', 'url', 'URL')->set_width(50),
                Field::make('select', 'style', 'Style')
                    ->add_options($buttonStyleOptions)
                    ->set_width(50),
                Field::make('select', 'is_open_in', 'Open in')
                    ->add_options([
                        0 => 'Same tab',
                        1 => 'New tab',
                    ])
                    ->set_width(50),
            ])
            ->set_header_template('
                <% if (title) { %>
                    <%- title %>
                <% } %>
            ')
            ->set_collapsed(true)
            ->setup_labels([
                'plural_name' => 'Buttons',
                'singular_name' => 'Button',
            ]);
    }

    public static function render($buttons = [])
    {
        $theme = config('theme');
        return view('content.components.buttons', compact('theme', 'buttons'));
    }
}
