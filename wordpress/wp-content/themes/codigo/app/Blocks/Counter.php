<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;
use stdClass;

class Counter extends Block
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Counter';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'Displays a simple Counter block. The editor can set the start and end numbers and the background colour.';

    /**
     * The block category.
     *
     * @var string
     */
    public $category = 'formatting';

    /**
     * The block icon.
     * @see https://wphelpers.dev/icons
     * @see https://iconduck.com/sets/wordpress-gutenberg-icons
     * @see https://developer.wordpress.org/resource/dashicons/
     *
     * @var string|array
     */
    public $icon = 'backup';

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
    public $styles = ['light', 'dark'];

    /**
     * The block preview example data.
     *
     * @var array
     */
    public $example = [
        'items' => [
            ['item' => 'Item one'],
            ['item' => 'Item two'],
            ['item' => 'Item three'],
        ],
    ];

    /**
     * The block template.
     *
     * @var array
     */
    public $template = [
        'core/heading' => ['placeholder' => 'Hello World'],
        'core/paragraph' => ['placeholder' => 'Welcome to the Counter block.'],
    ];

    /**
     * Data to be passed to the block before rendering.
     */
    public function with(): array
    {
        return [
            'counter' => $this->counter(),
        ];
    }

    /**
     * The block field group.
     * @see https://github.com/Log1x/acf-builder-cheatsheet?tab=readme-ov-file
     */
    public function fields(): array
    {
        $counter = Builder::make('counter');

        $counter
            ->addNumber('start_number', [
                'label' => 'Start Number',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '50%',
                    'class' => '',
                    'id' => '',
                ],
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'min' => '',
                'max' => '',
                'step' => '',
            ])->addNumber('end_number', [
                'label' => 'End Number',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '50%',
                    'class' => '',
                    'id' => '',
                ],
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'min' => '',
                'max' => '',
                'step' => '',
            ])->addNumber('increment', [
                'label' => 'Increment',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => [],
                'wrapper' => [
                    'width' => '50%',
                    'class' => '',
                    'id' => '',
                ],
                'default_value' => '1',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'min' => '1',
                'max' => '',
                'step' => '',
            ])->addText('speed', [
                'label' => 'Speed (in ms.)',
                'instructions' => '',
                'required' => 0,
                'wrapper' => [
                    'width' => '50%',
                    'class' => '',
                    'id' => '',
                ],
                'default_value' => '100',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ])->addText('symbol', [
                'label' => 'Symbol',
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
            ])->addText('label', [
                'label' => 'Label',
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

        return $counter->build();
    }

    /**
     * Retrieve the counter.
     *
     * @return array
     */
    public function counter()
    {
        $counter = new stdClass();
        $counter->start_number = get_field('start_number');
        $counter->end_number   = get_field('end_number');
        $counter->symbol       = get_field('symbol');
        $counter->speed        = get_field('speed');
        $counter->increment    = get_field('increment');
        $counter->label        = get_field('label');
        $counter->id           = 'cntr' . time();

        return $counter;

        //return get_field('items') ?: $this->example['items'];
    }

    /**
     * Assets enqueued when rendering the block.
     */
    public function assets(array $block): void
    {
        //
    }
}
