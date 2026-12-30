<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class ProjectTagFields extends Field
{


    /**
     * The field group.
     * @see https://github.com/Log1x/acf-builder-cheatsheet?tab=readme-ov-file
     * @see https://log1x.github.io/sage-directives-docs/usage/acf.html
     */
    public function fields(): array
    {


        $projectTagFields = Builder::make('project_tag_fields', [
            'title' => 'Project Strategy Fields',
        ]);

        $projectTagFields
            ->setLocation('taxonomy', '==', 'project_tag');

        $projectTagFields
            ->addImage('icon', [
                'label' => 'Icon',
                'instructions' => 'This icon will be used for the project strategy badge.',
                'required' => 0,
                'conditional_logic' => [],
                'return_format' => 'url',
                'preview_size' => 'thumbnail',
                'library' => 'all',
                'min_width' => 0,
                'min_height' => 0,
                'min_size' => 0,
                'max_width' => 0,
                'max_height' => 0,
                'max_size' => 0,
                'mime_types' => '',
            ])
            ->addColorPicker('color', [
                'label' => 'Color',
                'instructions' => 'This color will be used for the project strategy badge.',
                'default_value' => '#000000',
            ]);

        return $projectTagFields->build();
    }
}
