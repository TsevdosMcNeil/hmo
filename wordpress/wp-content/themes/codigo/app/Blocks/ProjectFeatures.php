<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;
use stdClass;

class ProjectFeatures extends Block
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Project Features';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'A table displaying the project features.';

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
        'align' => true,
        'align_text' => false,
        'align_content' => false,
        'full_height' => false,
        'anchor' => false,
        'mode' => false,
        'multiple' => true,
        'jsx' => true,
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
    public $template = [
        'core/heading' => ['placeholder' => 'Project Details'],
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {

        global $post;

        $location = null;
        if ( $terms = get_the_terms(
                $post->ID,
                'project_location'
        ) ) {
            if( isset($terms[0])) {
                $location = $terms[0]->name;
            }
        }

        $uniTerms = get_the_terms($post->ID, 'project_unit') ?: [];

        // Deprecated: This is returning the units in groups of intervals
        // $uniTerms =  getProjectUnitsGrouped($post->ID);

        $units = '';
        if( is_iterable($uniTerms) ) {
            foreach($uniTerms as $term) {
                $units .= $term->name.', ';
            }
            //Delete last comma
            $units = substr($units, 0, -2);
        }

        /*
        $strategyTerms = get_terms([
            'taxonomy' => 'project_tag',
            'hide_empty' => false,
            'orderby' => 'ID',
        ]);
        */
        $strategyTerms = get_the_terms(
            $post->ID,
            'project_tag'
        ) ?: [];
        $strategy = '';
        if( is_iterable($strategyTerms) ) {
            foreach($strategyTerms as $term) {
                $strategy .= $term->name.', ';
            }
            //Delete last comma
            $strategy = substr($strategy, 0, -2);
        }


        /* $residenTerms = get_terms([
            'taxonomy' => 'project_resident',
            'hide_empty' => false,
            'orderby' => 'ID',
        ]);
        */
        $residenTerms = get_the_terms(
            $post->ID,
            'project_resident'
        ) ?: [];
        $residents = '';
        if( is_iterable($residenTerms) ) {
            foreach($residenTerms as $term) {
                $residents .= $term->name.', ';
            }
            //Delete last comma
            $residents = substr($residents, 0, -2);
        }


       //error_log('Location: ' . print_r($location, true));
        return [
            'location'  =>  $location,
            'value'     =>  get_field('value', $post->ID)?? null,
            'rental'    =>  get_field('rental', $post->ID)?? null,
            'timeline'  =>  get_field('timeline',$post->ID)?? null,
            'use'       =>  get_field('use',$post->ID)?? null,
            'units'     =>  $units,
            'strategy'  =>  $strategy,
            'residents' =>  $residents,
            'features'  => $this->features(),
        ];
    }

    /**
     * The block field group.
     * @see https://github.com/Log1x/acf-builder-cheatsheet?tab=readme-ov-file
     * @see https://log1x.github.io/sage-directives-docs/usage/acf.html
     */
    public function fields(): array
    {
        $projectFeatures = Builder::make('project_features');

        $projectFeatures
            ->addTrueFalse('project_feature_location', [
                'label' => 'Location',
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
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ])->addTrueFalse('project_feature_value', [
                'label' => 'Value',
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
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ])->addTrueFalse('project_feature_rental', [
                'label' => 'Rental',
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
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ])->addTrueFalse('project_feature_timeline', [
                'label' => 'Timeline',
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
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ])->addTrueFalse('project_feature_use', [
                'label' => 'Use',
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
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ])->addTrueFalse('project_feature_units', [
                'label' => 'Units',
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
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ])->addTrueFalse('project_feature_strategy', [
                'label' => 'Strategy',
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
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ])->addTrueFalse('project_feature_residents', [
                'label' => 'Residents',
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
                'ui' => 0,
                'ui_on_text' => '',
                'ui_off_text' => '',
            ]);

        return $projectFeatures->build();
    }

    /**
     * Retrieve the true/false values from the block fields.
     *
     *
     * @return array
     */
    public function features()
    {
        $features = new stdClass();
        $features->location  = get_field('project_feature_location');
        $features->value     = get_field('project_feature_value');
        $features->rental    = get_field('project_feature_rental');
        $features->timeline  = get_field('project_feature_timeline');
        $features->use       = get_field('project_feature_use');
        $features->units     = get_field('project_feature_units');
        $features->strategy  = get_field('project_feature_strategy');
        $features->residents = get_field('project_feature_residents');
        $features->id        = 'ftr' . time();

        return $features;
    }

    /**
     * Assets enqueued when rendering the block.
     */
    public function assets(array $block): void
    {
        //
    }
}
