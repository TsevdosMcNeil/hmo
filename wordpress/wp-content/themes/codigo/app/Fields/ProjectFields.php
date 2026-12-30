<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class ProjectFields extends Field
{
    /**
     * The field group.
     * @see https://github.com/Log1x/acf-builder-cheatsheet?tab=readme-ov-file
     * @see https://log1x.github.io/sage-directives-docs/usage/acf.html
     */
    public function fields(): array
    {
        $projectFields = Builder::make(
            'project_fields',
            ['position' => 'side']
        );

        $projectFields
            ->setLocation('post_type', '==', 'project');

        $projectFields
            ->addButtonGroup('navigation_style', [
                'label' => 'Navigation Style',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'choices' => [
                    'navigation-light' => 'Light',
                    'navigation-dark' => 'Dark'
                ],
                'allow_null' => 0,
                'default_value' => 'navigation-dark',
                'layout' => 'horizontal',
                'return_format' => 'value',
            ])
            ->addRadio('miniature_size', [
                'label' => 'Miniature Size',
                'choices' => [
                    'normal' => 'Normal',
                    'large' => 'Large',
                ],
                'default_value' => 'normal',
                'layout' => 'horizontal',
            ])
            ->addTaxonomy('project_acf_category', [
                'label' => 'Categories',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'taxonomy' => 'project_category',
                'field_type' => 'radio',
                'allow_null' => 0,
                'add_term' => 0,
                'save_terms' => 1,
                'load_terms' => 1,
                'return_format' => 'id',
                'multiple' => 0,
            ])
            ->addTaxonomy('project_acf_resident', [
                'label' => 'Resident',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'taxonomy' => 'project_resident',
                'field_type' => 'checkbox',
                'allow_null' => 0,
                'add_term' => 0,
                'save_terms' => 1,
                'load_terms' => 1,
                'return_format' => 'id',
                'multiple' => 0,
            ])
            ->addTaxonomy('project_acf_strategy', [
                'label' => 'Strategies',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'taxonomy' => 'project_tag',
                'field_type' => 'radio',
                'allow_null' => 0,
                'add_term' => 0,
                'save_terms' => 1,
                'load_terms' => 1,
                'return_format' => 'id',
                'multiple' => 0,
            ])
            ->addTaxonomy('project_acf_location', [
                'label' => 'Location',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'taxonomy' => 'project_location',
                'field_type' => 'radio',
                'allow_null' => 0,
                'add_term' => 0,
                'save_terms' => 1,
                'load_terms' => 1,
                'return_format' => 'id',
                'multiple' => 0,
            ])
            ->addTaxonomy('project_acf_service', [
                'label' => 'Services',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'taxonomy' => 'project_service',
                'field_type' => 'checkbox',
                'allow_null' => 0,
                'add_term' => 1,
                'save_terms' => 1,
                'load_terms' => 1,
                'return_format' => 'id',
                'multiple' => 0,
            ])
            ->addTaxonomy('project_acf_unit', [
                'label' => 'Units',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'taxonomy' => 'project_unit',
                'field_type' => 'select',
                'allow_null' => 0,
                'add_term' => 1,
                'save_terms' => 1,
                'load_terms' => 1,
                'return_format' => 'id',
                'multiple' => 0,
            ])
            ->addText('value', [
                'label' => 'Value',
                'default_value' => '',
            ])
            ->addText('rental', [
                'label' => 'Rental',
                'default_value' => '',
            ])
            ->addText('timeline', [
                'label' => 'Timeline',
                'default_value' => '',
            ])
            ->addText('use', [
                'label' => 'Use',
                'default_value' => '',
            ])
            ->addPostObject('member', [
                'label' => 'Member',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'post_type' => [0 => 'member'],
                'taxonomy' => [],
                'allow_null' => 0,
                'multiple' => 0,
                'return_format' => 'id',
                'ui' => 1,
            ]);

        return $projectFields->build();
    }
}
