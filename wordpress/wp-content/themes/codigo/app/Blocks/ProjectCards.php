<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class ProjectCards extends Block
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Project Cards';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'It displays a number of projects in a card with them main features';

    /**
     * The block category.
     *
     * @var string
     */
    public $category = 'formatting';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'list-view';

    /**
     * The block keywords.
     *
     * @var array
     */
    public $keywords = [];

    /**
     * The block post type allow list.
     *
     * @var array
     */
    public $post_types = [];

    /**
     * The parent block type allow list.
     *
     * @var array
     */
    public $parent = [];

    /**
     * The ancestor block type allow list.
     *
     * @var array
     */
    public $ancestor = [];

    /**
     * The default block mode.
     *
     * @var string
     */
    public $mode = 'preview';

    /**
     * The default block alignment.
     *
     * @var string
     */
    public $align = '';

    /**
     * The default block text alignment.
     *
     * @var string
     */
    public $align_text = '';

    /**
     * The default block content alignment.
     *
     * @var string
     */
    public $align_content = '';

    /**
     * The supported block features.
     *
     * @var array
     */
    public $supports = [
        'align' => true,
        'align_text' => false,
        'align_content' => false,
        'full_height' => false,
        'anchor' => false,
        'mode' => false,
        'multiple' => true,
        'jsx' => true,
        'color' => [
            'background' => true,
            'text' => true,
            'gradient' => true,
        ],
    ];

    /**
     * The block styles.
     *
     * @var array
     */
    public $styles = [];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        return [
            'projects' => $this->projectObjects(),
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $projectCards = Builder::make('project_cards');

        $projectCards->addSelect('query_type', [
            'label' => 'Query Type',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => [],
            'wrapper' => [
                'width' => '',
                'class' => '',
                'id' => '',
            ],
            'choices' => [
                'default' => 'Default',
                'manual' => 'Manual',
                'taxonomy' => 'Taxonomy',
            ],
            'default_value' => ["carousel"],
            'allow_null' => 0,
            'multiple' => 0,
            'ui' => 0,
            'ajax' => 0,
            'return_format' => 'value',
            'placeholder' => '',
        ]);

        $projectCards->addRepeater('projects', [
            'label' => 'Projects',
            'conditional_logic' => [
                [
                    [
                        'field' => 'query_type',
                        'operator' => '==',
                        'value' => 'manual',
                    ],
                ],
            ],
            'min' => 1,
            'max' => 3,
            'layout' => 'block',
            'button_label' => 'Add project',
        ])
            ->addPostObject('project_object', [
                'label' => 'Project',
                'instructions' => 'Select project to display on card',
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

        $taxonomies = [
            'project_unit' => 'Unit',
            'project_category' => 'Category',
            'project_location' => 'Location',
            'project_service' => 'Service',
            'project_resident' => 'Resident',
        ];

        $projectCards->addSelect('taxonomy', [
            'label' => 'Taxonomy',
            'instructions' => '',
            'required' => 0,
            'conditional_logic' => [
                [
                    'field' => 'query_type',
                    'operator' => '==',
                    'value' => 'taxonomy',
                ],
            ],
            'wrapper' => [
                'width' => '',
                'class' => '',
                'id' => '',
            ],
            'choices' => $taxonomies,
            'default_value' => ['project_unit'],
            'allow_null' => 0,
            'multiple' => 0,
            'ui' => 0,
            'ajax' => 0,
            'return_format' => 'value',
            'placeholder' => '',
        ]);


        foreach ($taxonomies as $taxonomy => $label) {
            $projectCards->addTaxonomy($taxonomy, [
                'label' => $label,
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [
                    [
                        'field' => 'taxonomy',
                        'operator' => '==',
                        'value' => $taxonomy,
                    ],
                ],
                'wrapper' => [
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ],
                'taxonomy' => $taxonomy,
                'field_type' => 'select',
                'allow_null' => 0,
                'add_term' => 0,
                'save_terms' => 0,
                'load_terms' => 0,
                'return_format' => 'id',
                'multiple' => 1,
            ]);
        }

        return $projectCards->build();
    }

    /**
     * Retrieve the items.
     *
     * @return array
     */
    public function projectObjects()
    {
        $query_type = get_field('query_type');

        switch ($query_type) {
            case 'manual':
                $projects = get_field('projects');
                $projects = array_map(function ($project) {
                    return $project['project_object'];
                }, $projects);
                break;
            case 'taxonomy':
                $taxonomy = get_field('taxonomy');

                // Get term id from taxonomy field
                $term_id = get_field($taxonomy);

                $projects = get_posts([
                    'post_type' => 'project',
                    'tax_query' => [
                        [
                            'taxonomy' => $taxonomy,
                            'field' => 'term_id',
                            'terms' => $term_id,
                        ],
                    ],
                    'posts_per_page' => 3,
                ]);
                break;
            default:
                $projects = get_posts([
                    'post_type' => 'project',
                    'posts_per_page' => 3,
                ]);
                break;
        }

        return $projects ?? [];
    }

    /**
     * Assets enqueued when rendering the block.
     */
    public function assets(array $block): void
    {
        //
    }
}
