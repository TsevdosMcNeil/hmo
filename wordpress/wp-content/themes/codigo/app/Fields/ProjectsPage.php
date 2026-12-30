<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class ProjectsPage extends Field
{
    /**
     * The field group.
     * @see https://github.com/Log1x/acf-builder-cheatsheet?tab=readme-ov-file
     * @see https://log1x.github.io/sage-directives-docs/usage/acf.html
     */
    public function fields(): array
    {
        $page = get_page_by_path('projects');

        if (!$page) return [];

        $projectsPage = Builder::make('projects_page');

        $projectsPage
            ->setLocation('page', '==', $page->ID);

        $projectsPage
            ->addSelect('sort_by', [
                'label' => 'Sort By',
                'instructions' => 'Select the way you want to sort the projects',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'choices' => [
                    'menu_order' => 'Manual',
                    'date_desc'  => 'Date Descending',
                    'date_asc'   => 'Date Ascending',
                    'title_asc'  => 'Title A-Z',
                    'title_desc' => 'Title Z-A',
                ],
                'default_value' => ['menu_order'],
                'allow_null'    => 0,
                'multiple'      => 0,
                'ui'            => 0,
                'ajax'          => 0,
                'return_format' => 'value',
                'placeholder'   => '',
            ])
            ->addTrueFalse('priority', [
                'label' => 'Select the projects to be loaded first',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'message' => '',
                'default_value' => 0,
                'ui' => 1,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ]);

        $projectsPage
            ->addRepeater('priority_projects', [
                'label' => 'Projects',
                'conditional_logic' => [
                    [
                        [
                            'field' => 'priority',
                            'operator' => '==',
						    'value' => '1',
                        ],
                    ],
                ],
                'min' => 1,
                'max' => 4,
                'layout' => 'block',
                'button_label' => 'Add project',
            ])
            ->addPostObject('project_object', [
                'label' => 'Project',
                'instructions' => '',
                'required' => 0,
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'post_type' => ['project'],
                'taxonomy' => [],
                'allow_null' => 0,
                'multiple' => 0,
                'return_format' => 'object',
                'ui' => 1,
            ])
            ->endRepeater();

        return $projectsPage->build();
    }
}
