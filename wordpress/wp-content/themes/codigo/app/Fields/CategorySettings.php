<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class CategorySettings extends Field
{
    /**
     * The field group.
     */
    public function fields(): array
    {
        $categorySettings = Builder::make('category_settings');

        $categorySettings
            ->setLocation('taxonomy', '==', 'category');

        $categorySettings
            ->addColorPicker('primary_color', [
                'label' => 'Primary Color',
                'instructions' => 'This color will be used for the category badge and other elements.',
                'required' => 0,
                'conditional_logic' => [],
                'enable_opacity' => 0,
                'return_format' => 'string',
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'default_value' => '',
            ]);

        return $categorySettings->build();
    }
}
