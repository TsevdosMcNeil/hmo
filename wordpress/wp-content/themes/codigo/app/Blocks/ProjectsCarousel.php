<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;

class ProjectsCarousel extends Block
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Projects Carousel';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'A simple Projects Carousel block.';

    /**
     * The block category.
     *
     * @var string
     */
    public $category = 'theme';

    /**
     * The block icon.
     *
     * @var string|array
     */
    public $icon = 'slides';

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
        return [
            'tagProjects' => $this->projectsByTags(),
            'speed' => get_field('speed') ?: '6000',
        ];
    }

    /**
     * Get projects by tag.
     */
    public function projectsByTags(): array
    {
        $tags = get_terms([
            'taxonomy' => 'project_tag',
            'hide_empty' => false,
            'orderby' => 'id',
            'order' => 'ASC',
        ]);

        $projectsByTags = [];
        $badgePosition = 0;

        foreach ($tags as $tag) {
            // Add custom fields to tag
            $tag->icon = get_field('icon', $tag);
            $tag->background_color = get_field('color', $tag);

            // Get projects by tag
            $projects = get_posts([
                'post_type' => 'project',
                'numberposts' => -1,
                'tax_query' => [
                    [
                        'taxonomy' => 'project_tag',
                        'field' => 'slug',
                        'terms' => $tag->slug,
                    ],
                ],
            ]);

            if (!empty($projects)) {
                // Taxonomies to get first term
                $taxonomies = [
                    'project_location',
                    'project_category',
                    'project_service'
                ];

                // Get all featured images
                foreach ($projects as $project) {
                    $project->featured_image = get_the_post_thumbnail_url($project->ID, 'full');
                    $project->terms = [];

                    // Get first terms of all taxonomies
                    foreach ($taxonomies as $taxonomy) {
                        $terms = get_the_terms($project->ID, $taxonomy);

                        if (!empty($terms)) {
                            $project->terms[] = $terms[0]->name;
                        }
                    }
                }

                // Insert null position to add badge every 4 projects from index $badgePosition
                $finalProjects = [];
                $internalBadgePosition = $badgePosition++;
                foreach ($projects as $index => $project) {
                    $finalProjects[] = $project;

                    if ($index === $internalBadgePosition) {
                        $finalProjects[] = null;
                        $internalBadgePosition += 3;
                    }
                }

                // Add new object to array
                $projectByTag = new \stdClass();
                $projectByTag->tag = $tag;

                // If is in admin editor, show all projects
                if (is_admin()) {
                    // Just 4 projects
                    $projectByTag->projects = array_slice($finalProjects, 0, 4);
                } else {
                    // Add projects array twice to loop carousel
                    $projectByTag->projects = array_merge($finalProjects, $finalProjects);
                }

                $projectsByTags[] = $projectByTag;

                if ($badgePosition === 4) {
                    $badgePosition = 0;
                }
            }
        }

        return $projectsByTags;
    }

    /**
     * The block field group.
     */
    public function fields(): array
    {
        $projectsCarousel = Builder::make('projects_carousel');

        $projectsCarousel
            ->addNumber('speed', [
                'label' => 'Speed',
                'instructions' => 'The speed of the carousel in milliseconds.',
                'default_value' => 6000,
                'required' => 0,
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'min' => 0,
                'max' => 10000,
                'step' => 100,
            ]);

        return $projectsCarousel->build();
    }

    /**
     * Assets enqueued when rendering the block.
     */
    public function assets(array $block): void
    {
        //
    }
}
