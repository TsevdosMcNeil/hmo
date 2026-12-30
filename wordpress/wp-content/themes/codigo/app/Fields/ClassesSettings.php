<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class ClassesSettings extends Field
{
    /**
     * The field group.
     */
    public function fields(): array
    {
        $classesSettings = Builder::make('classes_settings');

        $classesSettings
            ->setLocation('taxonomy', '==', 'class');

        $classesSettings
            ->addColorPicker('primary_color', [
                'label' => 'Primary Color',
                'instructions' => 'This color will be used for hover in the filters and other elements.',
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

        return $classesSettings->build();
    }
}
