<?php

namespace App\ContentBuilder\CustomFields;

use Carbon_Fields\Field;

class Colour
{
    public static function make($keyName = 'colour', $label = 'Colour')
    {
        $colourOptions = [];
        foreach (config('theme.colours') as $styleIndex => $style) {
            $colourOptions[$styleIndex] = $style['name'];
        }

        return Field::make('select', $keyName, $label)->add_options($colourOptions);
    }
}
