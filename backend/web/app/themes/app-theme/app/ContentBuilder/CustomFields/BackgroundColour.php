<?php

namespace App\ContentBuilder\CustomFields;

use Carbon_Fields\Field;

class BackgroundColour
{
    public static function make($keyName = 'bg_colour', $label = 'Background')
    {
        $colourOptions = [];
        foreach (config('theme.colours') as $styleIndex => $style) {
            $colourOptions[$styleIndex] = $style['name'];
        }

        return Field::make('select', $keyName, $label)->add_options($colourOptions);
    }
}
