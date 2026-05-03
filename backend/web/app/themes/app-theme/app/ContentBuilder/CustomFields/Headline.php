<?php

namespace App\ContentBuilder\CustomFields;

use Carbon_Fields\Field;

class Headline
{
    public static function make($keyName = 'headline_size', $label = 'Headline size')
    {
        $headlineOptions = [];
        foreach (config('theme.headlines') as $styleIndex => $style) {
            $headlineOptions[$styleIndex] = $style['name'];
        }

        return Field::make('select', $keyName, $label)->add_options($headlineOptions);
    }
}
