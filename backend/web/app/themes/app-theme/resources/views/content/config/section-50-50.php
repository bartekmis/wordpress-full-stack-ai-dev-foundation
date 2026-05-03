<?php

use Carbon_Fields\Field;
use App\ContentBuilder\CustomFields\SectionSettings;

return [
    'name' => 'Section 2x50%',
    'fields' => [
        ...SectionSettings::make(),
        Field::make('rich_text', 'column1_text', 'Column 1')->set_width(50),
        Field::make('rich_text', 'column2_text', 'Column 2')->set_width(50),
    ]
];
