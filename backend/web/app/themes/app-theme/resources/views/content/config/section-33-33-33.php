<?php

use Carbon_Fields\Field;
use App\ContentBuilder\CustomFields\SectionSettings;

return [
    'name' => 'Section 3x33%',
    'fields' => [
        ...SectionSettings::make(),
        Field::make('rich_text', 'column1_text', 'Column 1')->set_width(33),
        Field::make('rich_text', 'column2_text', 'Column 2')->set_width(33),
        Field::make('rich_text', 'column3_text', 'Column 3')->set_width(33),
    ]
];
