<?php

namespace App\ContentBuilder\CustomFields;

use Carbon_Fields\Field;

class SectionSettings
{
    public const DEFAULT_FIELDS = [
        'section_background_colour',
        'section_padding_top',
        'section_padding_bottom',
        'section_container_size',
        'section_font_size',
        'section_text_alignment',
    ];

    public static function make(array $fields = [])
    {
        $theme = config('theme');
        $fields = empty($fields) ? self::DEFAULT_FIELDS : $fields;
        $fieldsList = [];

        if (in_array('section_background_colour', $fields)) {
            $fieldsList[] = Field::make('select', 'section_background_colour', 'Background')
                ->add_options(self::optionsFrom($theme['colours']));
        }

        if (in_array('section_padding_top', $fields)) {
            $fieldsList[] = Field::make('select', 'section_padding_top', 'Padding top')
                ->add_options(self::optionsFrom($theme['padding_top']));
        }

        if (in_array('section_padding_bottom', $fields)) {
            $fieldsList[] = Field::make('select', 'section_padding_bottom', 'Padding bottom')
                ->add_options(self::optionsFrom($theme['padding_bottom']));
        }

        if (in_array('section_container_size', $fields)) {
            $fieldsList[] = Field::make('select', 'section_container_size', 'Container size')
                ->add_options(self::optionsFrom($theme['container_size']));
        }

        if (in_array('section_font_size', $fields)) {
            $fieldsList[] = Field::make('select', 'section_font_size', 'Font size')
                ->add_options(self::optionsFrom($theme['font_sizes']));
        }

        if (in_array('section_text_alignment', $fields)) {
            $fieldsList[] = Field::make('select', 'section_text_alignment', 'Text alignment')
                ->add_options(self::optionsFrom($theme['text_alignment']));
        }

        $fieldWidth = 100 / max(count($fieldsList), 1);

        return array_map(fn($field) => $field->set_width($fieldWidth), $fieldsList);
    }

    private static function optionsFrom(array $items): array
    {
        $options = [];
        foreach ($items as $index => $item) {
            $options[$index] = $item['name'];
        }
        return $options;
    }
}
