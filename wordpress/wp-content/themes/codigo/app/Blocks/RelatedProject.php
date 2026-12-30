<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class RelatedProject extends Block
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Related Project';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'A simple Related Project block.';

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
    public $icon = 'admin-links';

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
    public $post_types = ['project'];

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
        'align' => false,
        'styles' => false,
        'align_text' => false,
        'align_content' => false,
        'full_height' => false,
        'anchor' => false,
        'mode' => false,
        'multiple' => true,
        'jsx' => false,
        'dimensions' => false,
        'color' => false,
    ];

    /**
     * The block styles.
     *
     * @var array
     */
    public $styles = [];

    /**
     * The block preview example data.
     *
     * @var array
     */
    public $example = [];

    /**
     * The block template.
     *
     * @var array
     */
    public $template = [];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        $project = $this->getRelatedProject();
        $tag = get_the_terms($project->ID, 'project_tag')[0] ?? null;

        return [
            'project' => $project,
            'tag' => $tag,
        ];
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $relatedProjectBlock = Builder::make('related_project_object');

        $relatedProjectBlock->addPostObject('related_project_object', [
            'label' => 'Project',
            'instructions' => 'Select one project to display on card',
            'required' => 0,
            'wrapper' => [
                'width' => '',
                'class' => '',
                'id' => '',
            ],
            'post_type' => ['project'],
            'taxonomy' => [],
            'allow_null' => true,
            'multiple' => 0,
            'return_format' => 'object',
            'ui' => 1,
        ]);

        return $relatedProjectBlock->build();
    }

    /**
     * Get the related project.
     */
    public function getRelatedProject(): \WP_Post | null
    {
        // Return selected project
        $related_project = get_field('related_project_object');

        if ($related_project) {
            return $related_project;
        }

        // Get current project
        $current_post_id = get_the_ID();

        if (is_admin()) {
            $current_post_id = $_GET['post'] ?? null;
        }

        // Get related project by tag
        $tags = get_the_terms($current_post_id, 'project_tag');

        return get_posts([
            'post_type' => 'project',
            'tax_query' => [
                [
                    'taxonomy' => 'project_tag',
                    'field' => 'term_id',
                    'terms' => $tags ? array_map(fn ($tag) => $tag->term_id, $tags) : [],
                ],
            ],
            'exclude' => $current_post_id,
            'orderby' => 'rand',
            'numberposts' => 1,
        ])[0] ?? null;
    }

    /**
     * Assets enqueued when rendering the block.
     */
    public function assets(array $block): void
    {
        //
    }
}
