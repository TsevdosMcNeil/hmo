<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class ProjectLocationFields extends Field
{
    /**
     * The field group.
     * @see https://github.com/Log1x/acf-builder-cheatsheet?tab=readme-ov-file
     * @see https://log1x.github.io/sage-directives-docs/usage/acf.html
     */
    public function fields(): array
    {
        $projectLocationFields = Builder::make('project_location_fields', [
            'title' => 'Project Location Fields',
        ]);

        $projectLocationFields
            ->setLocation('taxonomy', '==', 'project_location');

        $projectLocationFields
            ->addText('location_title', [
                'label' => 'Title',
                'instructions' => '',
                'required' => 0,
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
        ]);

        return $projectLocationFields->build();
    }
}
