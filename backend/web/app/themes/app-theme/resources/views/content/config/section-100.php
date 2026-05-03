<?php

use Carbon_Fields\Field;
use App\ContentBuilder\CustomFields\Buttons;
use App\ContentBuilder\CustomFields\Colour;
use App\ContentBuilder\CustomFields\Headline;
use App\ContentBuilder\CustomFields\SectionSettings;

return [
    'name' => 'Section 100%',
    'fields' => [
        ...SectionSettings::make(),

        Field::make('text', 'pre_headline', 'Pre-headline')->set_width(80),
        Colour::make('pre_headline_colour', 'Pre-headline colour')->set_width(20),

        Field::make('text', 'headline', 'Headline')->set_width(60),
        Headline::make('headline_size', 'Headline size')->set_width(20),
        Colour::make('headline_colour', 'Colour')->set_width(20),

        Field::make('rich_text', 'text', 'Text'),

        Buttons::make(),
    ]
];
